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

    public function test_dashboard_requires_login(): void
    {
        $this->get(route('dashboard.index'))->assertRedirect(route('login'));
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
