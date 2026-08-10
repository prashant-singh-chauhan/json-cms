<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * A single blog post (/blog/{slug}). Drafts and future-dated posts 404.
     */
    public function show(Post $post): View
    {
        abort_unless($post->is_active && $post->published_at && $post->published_at->isPast(), 404);

        $post->load('tags');

        return view('blog.show', [
            'post' => $post,
            'metaTitle' => $post->meta_title ?: $post->title,
            'metaDescription' => $post->meta_description ?: $post->excerpt,
        ]);
    }
}
