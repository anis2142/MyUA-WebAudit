<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Services\RankingService;
use App\Services\AuditPeriod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class UniversityController extends Controller
{
    private function admin(Request $request): void { abort_unless($request->user()?->role === 'admin', 403); }
    public function index(Request $request, RankingService $ranking)
    {
        $period = AuditPeriod::fromRequest($request, !$request->user());
        $universities = University::orderBy('name')->get();
        $ratings = $ranking->rankedUniversities($period, !$request->user())->keyBy('university.id');
        $clusters = config('audit.clusters');
        return view('universities.index', compact('universities','clusters','ratings','period'));
    }
    public function show(Request $request, University $university, RankingService $ranking)
    {
        $period = AuditPeriod::fromRequest($request, !$request->user());
        $rating = $ranking->rankedUniversities($period, !$request->user())->firstWhere('university.id', $university->id);
        return view('universities.show', compact('university','rating','period'));
    }
    public function create(Request $request) {
        $this->admin($request);
        return view('universities.create', ['university'=>new University]);
    }
    public function edit(Request $request, University $university) {
        $this->admin($request);
        return view('universities.edit', compact('university'));
    }
    private function data(Request $request, ?University $university = null): array
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'acronym'=>['required','string','max:20', Rule::unique('universities','acronym')->ignore($university?->id)],
            'cluster'=>['required', Rule::in(config('audit.clusters'))],
            'location'=>'required|string|max:255',
            'website_url'=>'required|url:http,https|max:255',
            'logo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($data['logo']);
        if ($request->hasFile('logo')) $data['logo'] = $request->file('logo')->store('university-logos','public');
        return $data;
    }
    public function store(Request $request) {
        $this->admin($request);
        $university = University::create($this->data($request));
        return redirect()->route('universities.show', $university)->with('success','University added.');
    }
    public function update(Request $request, University $university) {
        $this->admin($request);
        $old = $university->logo;
        $data = $this->data($request, $university);
        $university->update($data);
        if (isset($data['logo']) && $old && str_starts_with($old,'university-logos/')) Storage::disk('public')->delete($old);
        return redirect()->route('universities.show', $university)->with('success','University updated.');
    }
    public function destroy(Request $request, University $university) {
        $this->admin($request);
        $deleted = DB::transaction(function () use ($university) {
            $locked = University::query()->lockForUpdate()->findOrFail($university->id);
            if ($locked->audits()->exists()) return false;
            $locked->delete();
            return true;
        });
        if (!$deleted) return back()->withErrors(['university'=>'University with audit history cannot be deleted.']);
        $logo = $university->logo;
        if ($logo && str_starts_with($logo,'university-logos/')) Storage::disk('public')->delete($logo);
        return redirect()->route('universities.index')->with('success','University removed.');
    }
}
