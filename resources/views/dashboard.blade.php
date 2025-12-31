@extends('layouts.blog')

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Create New Post</h5>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Post Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">What's on your mind?</label>
                            <textarea name="content" class="form-control" rows="10" placeholder="Content" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Publish Post</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <h5 class="fw-bold mb-3">Recent Posts</h5>
            @forelse ($posts as $post)
                <div class="card mb-4 shadow-sm border-0">
                    @if ($post->image)
                        <img src="{{ asset('uploads/posts/' . $post->image) }}" class="card-img-top"
                            style="max-height: 400px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h2 class="card-title h5 fw-bold">{{ $post->title }}</h2>
                        <p class="text-muted small d-flex align-items-center">
                            @if ($post->user->profile_image)
                                <img src="{{ asset('uploads/profiles/' . $post->user->profile_image) }}"
                                    class="rounded-circle me-2"
                                    style="width: 32px; height: 32px; object-fit: cover; border: 1px solid #ddd;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random&color=fff"
                                    class="rounded-circle me-2" style="width: 32px; height: 32px;">
                            @endif
                            <span>
                                By <strong>{{ $post->user->name }}</strong> | {{ $post->created_at->diffForHumans() }}
                            </span>
                        </p>
                        <p class="card-text">{{ $post->content }}</p>

                        <hr>
                        <div class="comments-section">
                            <p class="small fw-bold">Comments ({{ $post->comments->count() }})</p>
                            @foreach ($post->comments as $comment)
                                <div class="bg-light p-2 rounded mb-2 d-flex justify-content-between align-items-center">
                                    <div class="small d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name) }}&size=24"
                                            class="rounded-circle me-2" style="width: 24px; height: 24px;">
                                        <strong>{{ $comment->user->name }}:</strong>
                                        <span class="ms-1">{{ $comment->comment_text }} </span>
                                    </div>
                                    @can('delete', $comment)
                                        <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm text-danger"
                                                onclick="return confirm('Are you sure to delete?')">&times;</button>
                                        </form>
                                    @endcan
                                </div>
                            @endforeach

                            <form action="{{ route('comments.store', $post->id) }}" method="POST" class="mt-3">
                                @csrf
                                <div class="input-group input-group-sm">
                                    <input type="text" name="comment_text" class="form-control"
                                        placeholder="Write a comment..." required>
                                    <button class="btn btn-outline-primary">Post</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">No post yet.</div>
            @endforelse
        </div>
    </div>
@endsection
