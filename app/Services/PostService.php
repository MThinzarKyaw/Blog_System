<?php

namespace App\Services;

use App\Repositories\PostRepositoryInterface;
use Illuminate\Container\Attributes\Auth;

class PostService
{
    protected $postRepo;

    public function __construct(PostRepositoryInterface $postRepo)
    {
        $this->postRepo = $postRepo;
    }

    public function handlePostUpload($request)
    {
        $data = [
            'user_id' => Auth::id(),
            'title'   => $request->title,
            'content' => $request->content,
        ];

        // Image Upload Logic
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/posts'), $fileName);
            $data['image'] = $fileName;
        }

        return $this->postRepo->storePost($data);
    }
}
