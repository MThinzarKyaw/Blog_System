<?php

namespace App\Services;

use App\Repositories\CommentRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class CommentService {
    protected $commentRepo;

    public function __construct(CommentRepositoryInterface $commentRepo)
    {
        $this->commentRepo = $commentRepo;
    }

    public function createComment($request, $postId)
    {
        $data = [
            'post_id' => $postId,
            'user_id' => auth()->id(),
            'comment_text' => $request->comment_text,
        ];

        return $this->commentRepo->storeComment($data);
    }

    public function removeComment($id) {
        return $this->commentRepo->deleteComment($id);
    }
}
