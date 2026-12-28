<?php

namespace Tests\Feature;

use App\Models\Audit;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NationalAnalysisTest extends TestCase
{
    use RefreshDatabase;

    private function record(University $university, User $auditor, int $score, bool $published, string $date = '2026-08-01'): Audit
    {
        $scoring = app(\App\Services\ScoringService::class);
        $audit = Audit::create([
            'university_id' => $university->id,
            'user_id' => $auditor->id,
            'audit_date' => $date,
            'overall_score' => $score,
            'percentage' => $scoring->percentage($score),
            'performance_tier' => $scoring->performanceTier($score),
            'published_at' => $published ? now() : null,
        ]);
        foreach (array_keys(config('audit.criteria')) as $key) {
            $audit->scores()->create([
                'category' => $key, 'score_1' => $score, 'score_2' => $score,
                'score_3' => $score, 'average_score' => $score,
            ]);
        }
        return $audit;
    }

    public function test_national_analysis_uses_published_audits_only_for_guests(): void
    {
        $this->seed(\Database\Seeders\UniversitySeeder::class);
        $this->assertFalse(Schema::hasColumn('universities', 'cluster'));
        $this->assertDatabaseCount('universities',20);
        $auditor = User::factory()->create();
        $um = University::where('acronym','UM')->firstOrFail();
        $utm = University::where('acronym','UTM')->firstOrFail();
        $ukm = University::where('acronym','UKM')->firstOrFail();

        $this->record($um,$auditor,4,true);
        $this->record($utm,$auditor,4,true);
        $this->record($ukm,$auditor,5,false);
        $this->record($um,$auditor,5,false,'2026-08-02');

        $response = $this->get('/analysis?year=2026&session=2')
            ->assertOk()->assertSeeText('Criterion performance')
            ->assertDontSee('Cluster')->assertDontSee('Research')
            ->assertViewHas('rows',fn($rows)=>$rows->count()===2);
        $analysis = $response->viewData('analysis');
        $this->assertSame(2,$analysis['evaluated']);
        $this->assertEquals(4,$analysis['average']);
        $this->assertEquals(4,$analysis['criteria']['ui_ux']['average']);
        $this->assertSame(['UM','UTM'],$analysis['criteria']['ui_ux']['leaders']);
        $this->assertEquals(2,$analysis['tiers']->firstWhere('label','Good')['count']);

        $this->get('/results?year=2026&session=2')->assertOk()
            ->assertDontSee('Cluster rank')
            ->assertViewHas('rows',fn($rows)=>$rows->count()===2);
        $this->get(route('comparison.index',['year'=>2026,'session'=>2,'universities'=>[$um->id,$ukm->id]]))
            ->assertOk()->assertViewHas('compared',fn($rows)=>$rows->isEmpty())
            ->assertSeeText('No published result')
            ->assertViewHas('available',fn($items)=>$items->count()===2 && !$items->contains('id',$ukm->id));
        $this->get(route('comparison.index',['year'=>2026,'session'=>2,'universities'=>[$um->id,$utm->id]]))
            ->assertOk()->assertViewHas('compared',fn($rows)=>$rows->count()===2);
        $this->get('/comparison?year=2026&session=1')->assertOk()
            ->assertViewHas('available',fn($items)=>$items->isEmpty());

        $internal = $this->actingAs($auditor)->get('/analysis?year=2026&session=2')->assertOk()->viewData('analysis');
        $this->assertSame(3,$internal['evaluated']);
        $this->assertEquals(4.67,$internal['criteria']['ui_ux']['average']);
        $this->assertSame(['UKM','UM'],$internal['criteria']['ui_ux']['leaders']);
        $this->get(route('comparison.index',['year'=>2026,'session'=>2,'universities'=>[$um->id,$ukm->id]]))
            ->assertOk()->assertViewHas('compared',fn($rows)=>$rows->count()===2)
            ->assertSeeText('Audited');
    }

    public function test_analysis_with_no_scores_does_not_invent_averages(): void
    {
        $this->get('/analysis?year=2026&session=2')->assertOk()
            ->assertSee('No published results')
            ->assertViewHas('analysis',fn($data)=>$data['average']===null && $data['criteria']['security']['average']===null);
    }
}
