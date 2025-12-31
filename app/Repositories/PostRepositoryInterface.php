<?php
namespace App\Repositories;

interface PostRepositoryInterface {
    public function getAllPosts();
    public function storePost(array $data);
    public function findPostById(int $id);
}
