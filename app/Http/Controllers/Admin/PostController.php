<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::latest('published_at')->latest()->paginate(20);

        return view('admin.posts.index', ['posts' => $posts]);
    }

    public function create(): View
    {
        return view('admin.posts.create', ['post' => new Post, 'tagOptions' => $this->tagOptions()]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $post = Post::create($request->safe()->except('tags'));
        $post->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.posts.index')->with('success', 'Post created.');
    }

    public function edit(Post $post): View
    {
        $post->load('tags');

        return view('admin.posts.edit', ['post' => $post, 'tagOptions' => $this->tagOptions()]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $post->update($request->safe()->except('tags'));
        $post->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.posts.index')->with('success', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post deleted.');
    }

    /**
     * @return array<int, string>
     */
    private function tagOptions(): array
    {
        return Tag::orderBy('name')->pluck('name', 'id')->all();
    }
}
