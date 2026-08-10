<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageStructureRequest;
use App\Models\PageStructure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageStructureController extends Controller
{
    public function index(Request $request): View
    {
        $pages = PageStructure::query()
            ->when($request->string('search')->trim()->value(), function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('page_identifier', 'like', "%{$search}%");
            })
            ->withCount('layoutBlocks')
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pages.index', ['pages' => $pages]);
    }

    public function create(): View
    {
        return view('admin.pages.create', ['page' => new PageStructure]);
    }

    public function store(PageStructureRequest $request): RedirectResponse
    {
        $page = PageStructure::create($request->validated());

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', "Page “{$page->title}” created. Add blocks below.");
    }

    public function edit(PageStructure $page): View
    {
        $page->load('layoutBlocks');

        return view('admin.pages.edit', ['page' => $page]);
    }

    public function update(PageStructureRequest $request, PageStructure $page): RedirectResponse
    {
        $page->update($request->validated());

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Page updated.');
    }

    public function destroy(PageStructure $page): RedirectResponse
    {
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', "Page “{$page->title}” deleted.");
    }
}
