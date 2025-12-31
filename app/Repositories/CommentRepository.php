<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Repositories\CommentRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CommentRepository implements CommentRepositoryInterface
{
    public function storeComment(array $data)
    {
        return Comment::create($data);
    }

    public function findById(int $id)
    {
        return Comment::findOrFail($id);
    }

    public function deleteComment(int $id)
    {
        // Raw SQL
        return DB::delete('DELETE FROM comments WHERE id = ?', [$id]);
    }
}
