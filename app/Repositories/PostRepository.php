<?php
namespace App\Repositories;

use App\Models\Post;
Use App\Repositories\PostRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PostRepository implements PostRepositoryInterface {
    public function getAllPosts() {
        return DB::select('SELECT * FROM posts ORDER BY created_at DESC');
    }

    public function storePost(array $data) {
        return Post::create($data);
    }

    public function findPostById(int $id) {
        return Post::findOrFail($id);
    }
}
