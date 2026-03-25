<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::where('is_published', true)->orderBy('published_at', 'desc')->get();
        return response()->json(['success' => true, 'data' => $posts]);
    }

    public function show($identifier)
    {
        $query = BlogPost::where('is_published', true);

        if (is_numeric($identifier)) {
            $post = $query->where('id', $identifier)->first();
        } else {
            $post = $query->where('slug', $identifier)->first();
        }

        if (!$post) {
            return response()->json(['success' => false, 'message' => 'Article non trouvé'], 404);
        }

        // Defense in depth: sanitize rich HTML content before returning it.
        $post->content = \App\Services\HtmlSanitizer::clean($post->content);

        return response()->json(['success' => true, 'data' => $post]);
    }
}
