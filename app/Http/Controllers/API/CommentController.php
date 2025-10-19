<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\CommentRequest;
use App\Models\{Comment, Post};
use App\Services\BrevoMailService;
use Illuminate\Support\Facades\Log;

class CommentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $comments = Comment::where("user_id", $user->id)->get();

        return response()->json([
            'status' => 'success',
            'comments' => $comments
        ]);
    }

    public function store(CommentRequest $request, BrevoMailService $brevo)
    {
        $user = auth()->user();

        // التحقق من أن البوست موجود ومش بتاع مستخدم تاني
        $post = Post::find($request->post_id);
        if (!$post) {
            return response()->json([
                'status' => 'error',
                'message' => 'Post not found.'
            ], 404);
        }

        // إنشاء الكومنت وربطه بالمستخدم الحالي
        $comment = Comment::create(array_merge(
            $request->validated(),
            ['user_id' => $user->id]
        ));

        // إرسال الإيميل لصاحب البوست
        if ($post->user) {
            $brevo->send(
                $post->user->email,
                $post->user->name,
                1,
                [
                    'post_title' => $post->title,
                    'comment_author' => $user->name,
                    'comment_content' => $comment->content
                ]
            );
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Comment added successfully.',
            'comment' => $comment
        ], 201);
    }

    public function show($id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json([
                'status' => 'error',
                'message' => 'This comment does not exist.'
            ], 404);
        }

        // السماح فقط لصاحب التعليق بمشاهدته
        if ($comment->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized to view this comment.'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Comment retrieved successfully.',
            'data' => $comment
        ]);
    }

    public function delete($id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Comment not found.'
            ], 404);
        }

        // السماح فقط لصاحب التعليق بالحذف
        if ($comment->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are not authorized to delete this comment.'
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Comment deleted successfully.'
        ]);
    }
}