<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\{PostCreateRequest, PostUpdateRequest};
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return response()->json([
            'status'=>'success',
            'posts'=> $posts
        ]);
    }

    public function store(PostCreateRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $post = Post::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Post created successfully.',
            'post' => $post,
        ], 201);
    }

    /**
     * عرض بوست واحد
     */
    public function show($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'status' => 'error',
                'message' => 'Post not found.'
            ], 404);
        }

        // تحقق من أن المستخدم هو صاحب البوست
        if ($post->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized to view this post.'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'post' => $post
        ]);
    }

    /**
     * تعديل بوست
     */
    public function update(PostUpdateRequest $request, $id)
    {
        $post = Post::find($id);
        // تحقق من أن المستخدم هو صاحب البوست
        if ($post->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized to update this post.'
            ], 403);
        }

        $post->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Post updated successfully.',
            'post' => $post,
        ]);
    }

    /**
     * حذف بوست
     */
    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'status' => 'error',
                'message' => 'Post not found.'
            ], 404);
        }

        // تحقق من أن المستخدم هو صاحب البوست
        if ($post->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized to delete this post.'
            ], 403);
        }

        $post->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Post deleted successfully.'
        ]);
    }
}
