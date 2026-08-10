<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CaseStudyRequest;
use App\Models\CaseStudy;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function index(): View
    {
        $caseStudies = CaseStudy::latest()->paginate(20);

        return view('admin.case-studies.index', ['caseStudies' => $caseStudies]);
    }

    public function create(): View
    {
        return view('admin.case-studies.create', ['caseStudy' => new CaseStudy, 'tagOptions' => $this->tagOptions()]);
    }

    public function store(CaseStudyRequest $request): RedirectResponse
    {
        $caseStudy = CaseStudy::create($this->attributes($request));
        $caseStudy->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.case-studies.index')->with('success', 'Case study created.');
    }

    public function edit(CaseStudy $caseStudy): View
    {
        $caseStudy->load('tags');

        return view('admin.case-studies.edit', ['caseStudy' => $caseStudy, 'tagOptions' => $this->tagOptions()]);
    }

    public function update(CaseStudyRequest $request, CaseStudy $caseStudy): RedirectResponse
    {
        $caseStudy->update($this->attributes($request));
        $caseStudy->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.case-studies.index')->with('success', 'Case study updated.');
    }

    public function destroy(CaseStudy $caseStudy): RedirectResponse
    {
        $caseStudy->delete();

        return redirect()->route('admin.case-studies.index')->with('success', 'Case study deleted.');
    }

    /**
     * Map validated input to columns; decode the metrics JSON (array cast).
     *
     * @return array<string, mixed>
     */
    private function attributes(CaseStudyRequest $request): array
    {
        $data = $request->safe()->except('tags', 'metrics_json');
        $data['metrics_json'] = json_decode($request->input('metrics_json') ?? '', true) ?: [];

        return $data;
    }

    /**
     * @return array<int, string>
     */
    private function tagOptions(): array
    {
        return Tag::orderBy('name')->pluck('name', 'id')->all();
    }
}
