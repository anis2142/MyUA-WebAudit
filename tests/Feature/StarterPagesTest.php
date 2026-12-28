<?php

namespace Tests\Feature;

use App\Models\Audit;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StarterPagesTest extends TestCase
{
    use RefreshDatabase;

    private function payload(University $u, string $date, int $score = 4): array
    {
        return ['university_id'=>$u->id,'audit_date'=>$date,'scores'=>collect(array_keys(config('audit.criteria')))->mapWithKeys(fn($key)=>[$key=>['score_1'=>$score,'score_2'=>$score,'score_3'=>$score,'notes'=>'Private observation']])->all()];
    }

    public function test_public_pages_and_authenticated_routes(): void
    {
        $this->seed(\Database\Seeders\UniversitySeeder::class);
        $this->assertDatabaseCount('universities',20);
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('universities', 'cluster'));
        foreach(['/dashboard','/results','/universities','/comparison','/analysis','/benchmarking','/login','/register'] as $path) $this->get($path)->assertOk();
        foreach(['/rankings','/audits','/universities/create','/users'] as $path) $this->get($path)->assertRedirect(route('login'));
        $this->get('/')->assertRedirect(route('dashboard.index'));
        $this->get('/results')->assertOk()->assertSeeText('Results')->assertDontSee('Public Audit Results');
        $user=User::factory()->create();
        $this->actingAs($user)->get('/')->assertRedirect(route('dashboard.index'));
        foreach(['/dashboard','/rankings','/audits','/audits/create','/profile'] as $path) $this->get($path)->assertOk();
        $this->get('/users')->assertForbidden();
        $this->get('/universities/create')->assertForbidden();
    }

    public function test_audit_session_scoring_publication_and_permissions(): void
    {
        $this->seed(\Database\Seeders\UniversitySeeder::class);
        $u=University::firstOrFail();
        $auditor=User::factory()->create();
        $other=User::factory()->create();
        $admin=User::factory()->create();
        $admin->role='admin'; $admin->save();
        $this->actingAs($auditor)->post('/audits',$this->payload($u,'2026-02-01',3))->assertRedirect();
        $audit=Audit::firstOrFail();
        $this->assertEquals(3,$audit->overall_score);
        $this->assertSame(5,$audit->scores()->count());
        $this->assertEquals(60,$audit->percentage);
        $this->assertSame('Satisfactory',$audit->performance_tier);
        $this->get(route('audits.show',$audit))->assertOk();
        $this->get(route('audits.edit',$audit))->assertOk();
        $this->post(route('audits.publication',$audit),['publish'=>1])->assertForbidden();
        $this->actingAs($other)->get(route('audits.show',$audit))->assertForbidden();
        $this->get(route('reports.audits.pdf',$audit))->assertForbidden();
        $this->actingAs($admin)->post(route('audits.publication',$audit),['publish'=>1])->assertRedirect();
        $this->assertNotNull($audit->fresh()->published_at);
        $this->actingAs($auditor)->post('/audits',$this->payload($u,'2026-08-01',5))->assertRedirect();
        auth()->logout();
        $this->get('/results?year=2026&session=1')->assertOk()->assertViewHas('rows',fn($rows)=>$rows->count()===1)->assertDontSee('Private observation');
        $this->get('/results?year=2026&session=2')->assertOk()->assertViewHas('rows',fn($rows)=>$rows->isEmpty());
        $this->actingAs($auditor)->get('/rankings?year=2026&session=2')->assertOk()->assertViewHas('rows',fn($rows)=>$rows->count()===1 && (float)$rows->first()['audit']->overall_score===5.0);
        $this->get('/analysis?year=2026&session=2')->assertOk();
        $u2=University::where('id','!=',$u->id)->firstOrFail();
        $this->get(route('comparison.index',['year'=>2026,'session'=>2,'universities'=>[$u->id,$u2->id]]))->assertOk()->assertViewHas('selected',fn($items)=>$items->isEmpty());
        $this->post('/audits',$this->payload($u2,'2026-08-02',4))->assertRedirect();
        $this->get(route('comparison.index',['year'=>2026,'session'=>2,'universities'=>[$u->id,$u2->id]]))->assertOk()->assertViewHas('selected',fn($items)=>$items->count()===2);
        $this->put(route('audits.update',$audit),$this->payload($u,'2026-02-01',4))->assertRedirect();
        $this->assertNull($audit->fresh()->published_at);
        $this->assertEquals(4,$audit->fresh()->overall_score);
        $this->delete(route('audits.destroy',$audit))->assertRedirect();
        $this->assertModelMissing($audit);
    }

    public function test_invalid_scores_are_rejected_and_admin_can_manage_universities(): void
    {
        $this->seed(\Database\Seeders\UniversitySeeder::class);
        $user=User::factory()->create();
        $data=$this->payload(University::firstOrFail(),'2026-08-01',6);
        $this->actingAs($user)->post('/audits',$data)->assertSessionHasErrors('scores.ui_ux.score_1');
        $this->assertDatabaseCount('audits',0);
        $university=['name'=>'New university','acronym'=>'NEW','location'=>'Malaysia','website_url'=>'https://example.com'];
        $this->post('/universities',$university)->assertForbidden();
        $user->role='admin'; $user->save();
        $this->actingAs($user)->post('/universities',$university)->assertRedirect();
        $record=University::where('acronym','NEW')->firstOrFail();
        $this->put(route('universities.update',$record),array_merge($university,['name'=>'Updated university']))->assertRedirect();
        $this->assertSame('Updated university',$record->fresh()->name);
        $this->delete(route('universities.destroy',$record))->assertRedirect();
        $this->assertModelMissing($record);
    }

    public function test_pdf_exports_when_dependency_installed(): void
    {
        if (!class_exists(\Dompdf\Dompdf::class)) $this->markTestSkipped('Install dompdf/dompdf to test PDF generation.');
        $this->seed(\Database\Seeders\UniversitySeeder::class);
        $this->actingAs(User::factory()->create())->post('/audits',$this->payload(University::firstOrFail(),'2026-08-01'))->assertRedirect();
        $this->get(route('reports.audits.pdf',Audit::firstOrFail()))->assertOk()->assertHeader('Content-Type','application/pdf');
        $this->get(route('reports.benchmarking.pdf',['year'=>2026,'session'=>2]))->assertOk()->assertHeader('Content-Type','application/pdf');
    }
}
