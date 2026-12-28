<?php

namespace App\Http\Controllers;

use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Person 5 — university-management.
class UniversityController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $cluster = (string) $request->query('cluster');

        $universities = University::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('acronym', 'like', "%{$search}%");
                });
            })
            ->when($cluster !== '', fn ($query) => $query->where('cluster', $cluster))
            ->orderBy('name')
            ->get();

        $clusters = config('audit.clusters');

        return view('universities.index', compact('universities', 'clusters', 'search', 'cluster'));
    }

    public function create()
    {
        return $this->borang(new University());
    }

    public function store(Request $request)
    {
        $university = University::create($this->semak($request));

        return redirect()->route('universities.edit', $university->id)
            ->with('success', 'Universiti berjaya ditambah.');
    }

    public function show(string $university)
    {
        $university = University::findOrFail($university);

        return view('universities.show', compact('university'));
    }

    public function edit(string $university)
    {
        return $this->borang(University::findOrFail($university));
    }

    public function update(Request $request, string $university)
    {
        $university = University::findOrFail($university);
        $university->update($this->semak($request, $university));

        return redirect()->route('universities.edit', $university->id)
            ->with('success', 'Universiti berjaya dikemas kini.');
    }

    private function borang(University $university)
    {
        $clusters = config('audit.clusters');

        return view('universities.create', compact('university', 'clusters'));
    }

    private function semak(Request $request, ?University $university = null): array
    {
        return $request->validate([
            'acronym' => ['required', 'string', 'max:20', Rule::unique('universities', 'acronym')->ignore($university?->id)],
            'name' => ['required', 'string', 'max:255'],
            'cluster' => ['required', Rule::in(config('audit.clusters'))],
            'location' => ['required', 'string', 'max:255'],
            'website_url' => ['required', 'url:http,https', 'max:255'],
        ]);
    }
}