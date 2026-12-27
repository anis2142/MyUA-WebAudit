<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use App\Models\AuditScore;
use App\Models\University;
use App\Services\ScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuditController extends Controller
{
    protected ScoringService $scoringService;

    public function __construct(ScoringService $scoringService)
    {
        $this->scoringService = $scoringService;
    }

    // Display audit records belonging to the logged-in user.
    public function index(Request $request)
    {
        $query = Audit::with(['university', 'user', 'scores'])
            ->where('user_id', auth()->id());

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('university', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('acronym', 'like', "%{$search}%");
            });
        }

        if ($request->filled('cluster')) {
            $query->whereHas('university', function ($q) use ($request) {
                $q->where('cluster', $request->cluster);
            });
        }

        $audits = $query->latest('audit_date')
            ->paginate(10)
            ->withQueryString();

        $clusters = config('audit.clusters', []);

        return view('audits.index', compact('audits', 'clusters'));
    }

    // Display the audit creation form.
    public function create()
    {
        $criteria = config('audit.criteria', []);
        $universities = University::orderBy('name')->get();

        return view('audits.create', compact('criteria', 'universities'));
    }

    // Save a new audit and all five category scores.
    public function store(Request $request)
    {
        $criteria = config('audit.criteria', []);
        $validated = $this->validateAudit($request, $criteria);

        $audit = DB::transaction(function () use ($validated, $criteria) {
            $averages = [];

            foreach ($criteria as $key => $category) {
                $scores = $validated['scores'][$key];

                $averages[$key] = $this->scoringService->categoryAverage(
                    (int) $scores['score_1'],
                    (int) $scores['score_2'],
                    (int) $scores['score_3']
                );
            }

            $overall = $this->scoringService->overallScore(
                array_values($averages)
            );

            $audit = Audit::create([
                'university_id' => $validated['university_id'],
                'user_id' => auth()->id(),
                'audit_date' => $validated['audit_date'],
                'overall_score' => $overall,
                'percentage' => $this->scoringService->percentage($overall),
                'performance_tier' => $this->scoringService->performanceTier($overall),
            ]);

            foreach ($criteria as $key => $category) {
                $scores = $validated['scores'][$key];

                AuditScore::create([
                    'audit_id' => $audit->id,
                    'category' => $key,
                    'score_1' => $scores['score_1'],
                    'score_2' => $scores['score_2'],
                    'score_3' => $scores['score_3'],
                    'average_score' => $averages[$key],
                    'notes' => $scores['notes'] ?? null,
                ]);
            }

            return $audit;
        });

        return redirect()
            ->route('audits.show', $audit)
            ->with('success', 'Audit created successfully.');
    }

    // Display one audit record.
    public function show(Audit $audit)
    {
        $this->checkOwnership($audit);

        $audit->load(['university', 'user', 'scores']);
        $criteria = config('audit.criteria', []);

        return view('audits.show', compact('audit', 'criteria'));
    }

    // Display the edit form.
    public function edit(Audit $audit)
    {
        $this->checkOwnership($audit);

        $audit->load('scores');
        $criteria = config('audit.criteria', []);
        $universities = University::orderBy('name')->get();

        return view('audits.edit', compact(
            'audit',
            'criteria',
            'universities'
        ));
    }

    // Update an audit and its five category scores.
    public function update(Request $request, Audit $audit)
    {
        $this->checkOwnership($audit);

        $criteria = config('audit.criteria', []);
        $validated = $this->validateAudit($request, $criteria);

        DB::transaction(function () use ($validated, $criteria, $audit) {
            $averages = [];

            foreach ($criteria as $key => $category) {
                $scores = $validated['scores'][$key];

                $averages[$key] = $this->scoringService->categoryAverage(
                    (int) $scores['score_1'],
                    (int) $scores['score_2'],
                    (int) $scores['score_3']
                );
            }

            $overall = $this->scoringService->overallScore(
                array_values($averages)
            );

            $audit->update([
                'university_id' => $validated['university_id'],
                'audit_date' => $validated['audit_date'],
                'overall_score' => $overall,
                'percentage' => $this->scoringService->percentage($overall),
                'performance_tier' => $this->scoringService->performanceTier($overall),
            ]);

            foreach ($criteria as $key => $category) {
                $scores = $validated['scores'][$key];

                AuditScore::updateOrCreate(
                    [
                        'audit_id' => $audit->id,
                        'category' => $key,
                    ],
                    [
                        'score_1' => $scores['score_1'],
                        'score_2' => $scores['score_2'],
                        'score_3' => $scores['score_3'],
                        'average_score' => $averages[$key],
                        'notes' => $scores['notes'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('audits.show', $audit)
            ->with('success', 'Audit updated successfully.');
    }

    // Delete an audit record.
    public function destroy(Audit $audit)
    {
        $this->checkOwnership($audit);

        $audit->delete();

        return redirect()
            ->route('audits.index')
            ->with('success', 'Audit deleted successfully.');
    }

    // Validate all five categories and their three scores.
    private function validateAudit(Request $request, array $criteria): array
    {
        if (count($criteria) !== 5) {
            throw ValidationException::withMessages([
                'scores' => 'Exactly five audit categories must be configured.',
            ]);
        }

        $rules = [
            'university_id' => ['required', 'integer', 'exists:universities,id'],
            'audit_date' => ['required', 'date'],
            'scores' => ['required', 'array'],
        ];

        foreach ($criteria as $key => $category) {
            $rules["scores.{$key}"] = ['required', 'array'];
            $rules["scores.{$key}.score_1"] = ['required', 'integer', 'between:1,5'];
            $rules["scores.{$key}.score_2"] = ['required', 'integer', 'between:1,5'];
            $rules["scores.{$key}.score_3"] = ['required', 'integer', 'between:1,5'];
            $rules["scores.{$key}.notes"] = ['nullable', 'string', 'max:5000'];
        }

        return $request->validate($rules);
    }

    // Prevent users from accessing another user's audit.
    private function checkOwnership(Audit $audit): void
    {
        abort_unless(
            auth()->check() && $audit->user_id === auth()->id(),
            403,
            'You are not authorized to access this audit.'
        );
    }
}
