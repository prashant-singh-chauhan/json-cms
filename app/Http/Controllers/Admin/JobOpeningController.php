<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JobOpeningRequest;
use App\Models\JobOpening;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JobOpeningController extends Controller
{
    public function index(): View
    {
        $jobOpenings = JobOpening::latest()->paginate(20);

        return view('admin.job-openings.index', ['jobOpenings' => $jobOpenings]);
    }

    public function create(): View
    {
        return view('admin.job-openings.create', ['jobOpening' => new JobOpening]);
    }

    public function store(JobOpeningRequest $request): RedirectResponse
    {
        JobOpening::create($request->validated());

        return redirect()->route('admin.job-openings.index')->with('success', 'Opening created.');
    }

    public function edit(JobOpening $jobOpening): View
    {
        return view('admin.job-openings.edit', ['jobOpening' => $jobOpening]);
    }

    public function update(JobOpeningRequest $request, JobOpening $jobOpening): RedirectResponse
    {
        $jobOpening->update($request->validated());

        return redirect()->route('admin.job-openings.index')->with('success', 'Opening updated.');
    }

    public function destroy(JobOpening $jobOpening): RedirectResponse
    {
        $jobOpening->delete();

        return redirect()->route('admin.job-openings.index')->with('success', 'Opening deleted.');
    }
}
