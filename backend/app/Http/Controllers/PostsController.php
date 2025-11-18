<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostsController extends Controller
{
    // Get all posts (paginated)
    public function getAllPosts(Request $request)
    {
        $perPage = (int) $request->query('per_page', 50);
        $perPage = max(1, min(200, $perPage));

        $posts = Post::select(['id','user_id','title','is_sensitive','created_at','updated_at'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json($posts);
    }
    // Get all posts for a user
    public function getUserPosts($id)
    {
        $posts = Post::where('user_id', $id)
            ->select(['id','user_id','title','content','is_sensitive','created_at','updated_at'])
            ->get();

        return response()->json([
            'status' => 'success',
            'user_id' => $id,
            'posts' => $posts
        ]);
    }


    // Add a post
    public function addPost(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'title' => 'required|string|max:200',
            'content' => 'required|string|max:5000',
            'is_sensitive' => 'nullable|boolean'
        ]);

        $post = Post::create($request->only(['user_id','title','content','is_sensitive']));

        return response()->json(['message' => 'Post added.','post' => $post]);
    }

    // Update a post
    public function updatePost(Request $request, $postId)
    {
        $request->validate([
            'title' => 'nullable|string|max:200',
            'content' => 'nullable|string|max:5000',
            'is_sensitive' => 'nullable|boolean'
        ]);

        $post = Post::findOrFail($postId);

        $post->update($request->only(['title','content','is_sensitive']));

        return response()->json(['message' => 'Post updated.']);
    }

    // Delete a post
    public function deletePost($postId)
    {
        $post = Post::findOrFail($postId);

        $post->delete();

        return response()->json(['message' => 'Post deleted.']);
    }

    public function searchUserPosts(Request $request, $id)
    {
        $request->validate([
            'search' => 'required|string|max:200',
        ]);

        $search = $request->input('search');

        $posts = Post::where('user_id', $id)
            ->where('title', 'like', "%{$search}%")
            ->get();

        return response()->json([
            'posts' => $posts
        ]);
    }
}
