<?php

namespace Tests\Feature;

use App\Models\Audit;
use App\Models\University;
use App\Models\User;
use App\Services\ScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_dashboard_without_private_actions(): void
    {
        $this->get('/')->assertRedirect(route('dashboard.index'));

        $this->get(route('dashboard.index'))
            ->assertOk()
            ->assertViewHas('public', true)
            ->assertViewHas('nationalIndex', null)
            ->assertSee('No published results')
            ->assertSee('View Results')
            ->assertDontSee('My recent audits')
            ->assertDontSee('Publication status')
            ->assertDontSee(route('audits.create'));
    }

    public function test_guest_statistics_and_session_progress_use_only_published_audits(): void
    {
        $auditor = User::factory()->create(['name' => 'Private Auditor']);
        $um = $this->university('UM', 'Research');
        $utm = $this->university('UTM', 'Research');
        $this->university('UMK', 'Focused');

        $published = $this->audit($um, $auditor, '2026-02-01', 3);
        $published->update(['published_at' => now()]);
        $this->audit($um, $auditor, '2026-03-01', 5);
        $private = $this->audit($utm, $auditor, '2026-10-01', 5);

        // The unpublished audit in session two must not determine the public default.
        $response = $this->get(route('dashboard.index'));
        $response->assertOk()
            ->assertViewHas('period', fn ($period) => $period->year === 2026 && $period->session === 1)
            ->assertViewHas('totalAudits', 1)
            ->assertViewHas('auditedUniversities', 1)
            ->assertViewHas('nationalIndex', fn ($value) => (float) $value === 3.0)
            ->assertViewHas('rankings', fn ($rows) => $rows->count() === 1 && $rows->first()['audit']->id === $published->id)
            ->assertViewHas('chartData', fn ($rows) => $rows->count() === 1 && $rows->first()['score'] === 3.0)
            ->assertViewHas('recentAudits', fn ($rows) => $rows->isEmpty())
            ->assertSee('Top universities')
            ->assertSee('3 out of 5 stars')
            ->assertDontSee('Private Auditor')
            ->assertDontSee(route('audits.show', $private))
            ->assertDontSee('New Audit');

        $this->assertSame([1, 0], $response->viewData('sessionProgress')->pluck('completed')->all());
        $this->assertEquals(3, $response->viewData('clusters')->firstWhere('name', 'Research')['average']);

        $this->get(route('dashboard.index', ['year'=>2026, 'session'=>2]))
            ->assertOk()
            ->assertViewHas('totalAudits', 0)
            ->assertViewHas('nationalIndex', null)
            ->assertViewHas('rankings', fn ($rows) => $rows->isEmpty())
            ->assertSee('No published results');
    }

    public function test_admin_sees_publication_status_and_all_recent_audits(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();
        $auditor = User::factory()->create();
        $um = $this->university('UM', 'Research');
        $utm = $this->university('UTM', 'Research');
        $published = $this->audit($um, $auditor, '2026-08-01', 4);
        $published->update(['published_at' => now()]);
        $private = $this->audit($utm, $auditor, '2026-08-02', 5);

        $this->actingAs($admin)
            ->get(route('dashboard.index', ['year'=>2026, 'session'=>2]))
            ->assertOk()
            ->assertViewHas('isAdmin', true)
            ->assertViewHas('publishedLatestCount', 1)
            ->assertViewHas('awaitingPublicationCount', 1)
            ->assertViewHas('recentAudits', fn ($rows) => $rows->contains('id', $private->id))
            ->assertSee('Publication status')
            ->assertSee('Recent audit activity')
            ->assertSee(route('audits.show', $private));

        $this->actingAs($auditor)
            ->get(route('dashboard.index', ['year'=>2026, 'session'=>2]))
            ->assertOk()
            ->assertDontSee('Publication status')
            ->assertSee('My recent audits');
    }

    public function test_logging_out_returns_to_public_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('dashboard.index'));

        $this->assertGuest();
        $this->get(route('dashboard.index'))->assertOk()->assertViewHas('public', true);
    }

    public function test_dashboard_displays_empty_state_without_invented_scores(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('dashboard.index', ['year'=>2026,'session'=>2]));

        $response->assertOk()
            ->assertViewHas('nationalIndex', null)
            ->assertSee('Not audited yet')
            ->assertSee('—')
            ->assertSee('No completed audits')
            ->assertSee('Create an audit')
            ->assertDontSee('N/A')
            ->assertDontSee('New Audit')
            ->assertDontSee('Start an audit')
            ->assertSee('You have not submitted any audits yet.');

        $this->assertSame(1, substr_count($response->getContent(), 'href="' . route('audits.create') . '"'));
    }

    public function test_dashboard_uses_latest_complete_audit_per_university_and_keeps_history_private(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $um = $this->university('UM', 'Research');
        $utm = $this->university('UTM', 'Research');
        $uitm = $this->university('UiTM', 'Comprehensive');
        $this->university('UMK', 'Focused');

        $this->audit($um, $user, '2026-12-20', 5);
        $this->audit($um, $user, '2026-12-22', 3);
        $latest = $this->audit($um, $user, '2026-12-22', 4);
        // A newer but incomplete audit must not replace the latest complete record.
        $this->audit($um, $user, '2026-12-23', 5, false);
        $otherAudit = $this->audit($utm, $otherUser, '2026-12-22', 4);
        $this->audit($uitm, $otherUser, '2026-12-24', 2);

        $response = $this->actingAs($user)->get(route('dashboard.index'));

        $response->assertOk()
            ->assertViewHas('totalUniversities', 4)
            ->assertViewHas('auditedUniversities', 3)
            ->assertViewHas('totalAudits', 6)
            ->assertViewHas('coverage', 75)
            ->assertSee('University performance')
            ->assertSee('My recent audits')
            ->assertSee('New Audit')
            ->assertDontSee('Create an audit')
            ->assertDontSee('Start an audit');

        $this->assertSame(1, substr_count($response->getContent(), 'href="' . route('audits.create') . '"'));

        $this->assertEqualsWithDelta(10 / 3, $response->viewData('nationalIndex'), 0.0001);

        $rankings = $response->viewData('rankings');
        $this->assertSame(['UM', 'UTM', 'UiTM'], $rankings->pluck('university.acronym')->all());
        $this->assertSame($latest->id, $rankings[0]['audit']->id);
        $this->assertSame([1, 2, 3], $rankings->pluck('national_rank')->all());
        $this->assertSame([1, 2, 1], $rankings->pluck('cluster_rank')->all());

        $clusters = $response->viewData('clusters')->keyBy('name');
        $this->assertEquals(4, $clusters['Research']['average']);
        $this->assertEquals(2, $clusters['Comprehensive']['average']);
        $this->assertNull($clusters['Focused']['average']);
        $this->assertFalse($response->viewData('recentAudits')->contains('id', $otherAudit->id));
        $response->assertDontSee(route('audits.show', $otherAudit->id));
    }

    private function university(string $acronym, string $cluster): University
    {
        return University::create([
            'acronym' => $acronym,
            'name' => 'Test University ' . $acronym,
            'cluster' => $cluster,
            'location' => 'Malaysia',
            'website_url' => 'https://example.com',
        ]);
    }

    private function audit(
        University $university,
        User $user,
        string $date,
        int $score,
        bool $complete = true
    ): Audit {
        $scoring = new ScoringService();
        $audit = Audit::create([
            'university_id' => $university->id,
            'user_id' => $user->id,
            'audit_date' => $date,
            'overall_score' => $score,
            'percentage' => $scoring->percentage($score),
            'performance_tier' => $scoring->performanceTier($score),
        ]);

        $categories = array_keys(config('audit.criteria'));
        if (!$complete) {
            array_pop($categories);
        }

        foreach ($categories as $category) {
            $audit->scores()->create([
                'category' => $category,
                'score_1' => $score,
                'score_2' => $score,
                'score_3' => $score,
                'average_score' => $score,
            ]);
        }

        return $audit;
    }
}
