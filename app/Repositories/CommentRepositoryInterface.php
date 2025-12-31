<?php

namespace App\Repositories;

interface CommentRepositoryInterface
{
    public function storeComment(array $data);
    public function deleteComment(int $id);
    public function findById(int $id);
}