@extends('layouts.app')

@section('title', 'Tag: ' . $tag->name)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="mb-4">
                <a href="{{ route('posts.index') }}" class="text-muted text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>All Posts
                </a>
                <h3 class="fw-bold mt-2">
                    <span class="badge-tag fs-5"><i class="bi bi-tag-fill me-2"></i>{{ $tag->name }}</span>
                </h3>
                <p class="text-muted">{{ $posts->total() }} post(s) with this tag</p>
            </div>

            @forelse($posts as $post)
            <div class="card mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold">
                        <a href="{{ route('posts.show', $post) }}" class="text-dark text-decoration-none">{{ $post->title }}</a>
                    </h5>
                    <p class="text-muted small">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="author-badge">{{ $post->author }}</span>
                        <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-primary">Read</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="card">
                <div class="card-body text-center py-4">
                    <p class="text-muted">No posts found for this tag.</p>
                </div>
            </div>
            @endforelse

            {{ $posts->links() }}
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card">
                <h6 class="fw-bold mb-3">All Tags</h6>
                @foreach($allTags as $t)
                    <a href="{{ route('posts.by-tag', $t->slug) }}"
                       class="badge-tag mb-1 {{ $t->id == $tag->id ? 'fw-bold' : '' }}">
                        {{ $t->name }} ({{ $t->posts_count }})
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection