<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // GET /api/posts
    public function index()
    {
        return Post::all();
    }

    // POST /api/posts
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string',
            'content' => 'required|string',
            'user_id' => 'nullable|integer',
        ]);

        $post = Post::create($validated);

        return response()->json($post, 201);
    }

    // GET /api/posts/{id}
    public function show($id)
    {
        return Post::findOrFail($id);
    }

    // PUT /api/posts/{id}
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $validated = $request->validate([
            'title'   => 'sometimes|required|string',
            'content' => 'sometimes|required|string',
            'user_id' => 'nullable|integer',
        ]);

        $post->update($validated);

        return response()->json($post);
    }

    // DELETE /api/posts/{id}
    public function destroy($id)
    {
        Post::destroy($id);

        return response()->json(['message' => 'Post eliminado correctamente']);
    }
}
