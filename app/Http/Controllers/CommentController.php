<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CommentService;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CommentController extends Controller
{
    use AuthorizesRequests;
    protected $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    public function store(Request $request, $postId)
    {
        $request->validate([
            'comment_text' => 'required|max:500',
        ]);

        $this->commentService->createComment($request, $postId);

        return back()->with('success', 'Comment added Successfully!');
    }

    // Comment delete method
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $this->commentService->removeComment($comment->id);

        return back()->with('success', 'Delete comment');
    }
}
