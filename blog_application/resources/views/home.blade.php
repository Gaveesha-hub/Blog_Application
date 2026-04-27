@extends('layouts.app')

@section('title', 'SE Project Blog — Home')

@section('content')

{{-- Hero Section --}}
<div class="hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Software Engineering<br>Project Blog</h1>
        <p class="lead mb-4 text-light opacity-75">Explore final year projects from SE students. Share your work, insights, and breakthroughs.</p>
        <!-- <a href="{{ route('posts.create') }}" class="btn btn-primary btn-lg me-3">
            <i class="bi bi-pencil me-2"></i>Write a Post
        </a>
        <a href="{{ route('posts.index') }}" class="btn btn-outline-light btn-lg">
            <i class="bi bi-grid me-2"></i>Browse All Posts
        </a> -->
    </div>
</div>

<div class="container py-5">
    <div class="row">
        {{-- Latest 3 Posts --}}
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Latest Posts</h2>
                <a href="{{ route('posts.index') }}" class="text-primary text-decoration-none small">View All <i class="bi bi-arrow-right"></i></a>
            </div>

            @forelse($latestPosts as $post)
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap gap-1 mb-3">
                        @foreach($post->tags as $tag)
                            <a href="{{ route('posts.by-tag', $tag->slug) }}" class="badge-tag">
                                <i class="bi bi-tag-fill me-1"></i>{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>

                    <h4 class="card-title fw-bold">
                        <a href="{{ route('posts.show', $post) }}" class="text-dark text-decoration-none">
                            {{ $post->title }}
                        </a>
                    </h4>

                    <p class="card-text text-muted">
                        {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 180) }}
                    </p>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <span class="author-badge me-2">
                                <i class="bi bi-person me-1"></i>{{ $post->author }}
                            </span>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>{{ $post->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-primary">
                            Read More <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-journal-x fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">No posts yet. Be the first to share your project!</p>
                    <a href="{{ route('posts.create') }}" class="btn btn-primary">Create First Post</a>
                </div>
            </div>
            @endforelse
        </div>

        {{-- Sidebar --}}
        <!-- <div class="col-lg-4">
            <div class="sidebar-card">
                <h5 class="fw-bold mb-3"><i class="bi bi-tags me-2 text-primary"></i>Browse by Tag</h5>
                @forelse($allTags as $tag)
                    <a href="{{ route('posts.by-tag', $tag->slug) }}" class="badge-tag mb-1">
                        {{ $tag->name }}
                        <span class="ms-1 opacity-75">({{ $tag->posts_count }})</span>
                    </a>
                @empty
                    <p class="text-muted small">No tags yet.</p>
                @endforelse
            </div> -->

            <div class="sidebar-card">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>About This Blog</h5>
                <p class="text-muted small">A platform for Software Engineering students to document, share and showcase their final year projects.</p>
                <a href="{{ route('posts.create') }}" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-plus-lg me-1"></i>Share Your Project
                </a>
            </div>
        </div>
    </div>
</div>
@endsection