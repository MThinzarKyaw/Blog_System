<?php

namespace App\Http\Controllers;

use App\Repositories\PostRepositoryInterface;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postRepository;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,avif|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => auth()->id(),
        ];

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/posts'), $imageName);
            $data['image'] = $imageName;
        }

        $this->postRepository->storePost($data);

        return redirect()->route('dashboard')->with('success', 'Post created successfully!');
    }

    public function index()
    {
        $posts = $this->postRepository->getAllPosts();

        return view('dashboard', compact('posts'));
    }
}
