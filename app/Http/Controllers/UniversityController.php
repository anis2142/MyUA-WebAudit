<?php

namespace App\Http\Controllers;

use App\Models\University;
use Illuminate\Http\Request;

// Person 5 — university-management.
class UniversityController extends Controller
{
    // TODO: tambah store/update/destroy; admin authorization, validation URL/logo dan lindungi universiti yang ada audit.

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
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('universities.create');
    }

    public function show(string $university)
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('universities.show', ['recordId' => $university]);
    }

    public function edit(string $university)
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('universities.edit', ['recordId' => $university]);
    }
}