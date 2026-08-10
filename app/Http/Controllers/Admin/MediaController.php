<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMediaRequest;
use App\Models\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(): View
    {
        $media = Media::latest()->paginate(24);

        return view('admin.media.index', ['media' => $media]);
    }

    public function store(StoreMediaRequest $request): RedirectResponse
    {
        $file = $request->file('file');
        // Store on the public disk under media/; needs `php artisan storage:link`.
        $path = $file->store('media', 'public');

        Media::create([
            'path' => $path,
            'disk' => 'public',
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'alt_text' => $request->string('alt_text')->value() ?: null,
        ]);

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'Image uploaded.');
    }

    public function update(Request $request, Media $medium): RedirectResponse
    {
        $validated = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $medium->update($validated);

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'Alt text saved.');
    }

    public function destroy(Media $medium): RedirectResponse
    {
        Storage::disk($medium->disk)->delete($medium->path);
        $medium->delete();

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'Image deleted.');
    }
}
