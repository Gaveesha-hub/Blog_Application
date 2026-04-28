@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- {{-- Search Bar --}}
            <form action="{{ route('posts.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control form-control-lg"
                           placeholder="Search posts by title, content or author..."
                           value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">Clear</a>
                    @endif
                </div>
            </form> -->

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">
                    @if(request('search'))
                        Results for "{{ request('search') }}"
                    @else
                        All Posts ({{ $posts->total() }})
                    @endif
                </h4>
                <!-- <a href="{{ route('posts.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>New Post
                </a> -->
            </div>

            @forelse($posts as $post)
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap gap-1 mb-2">
                        @foreach($post->tags as $tag)
                            <a href="{{ route('posts.by-tag', $tag->slug) }}" class="badge-tag">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                    <h5 class="fw-bold">
                        <a href="{{ route('posts.show', $post) }}" class="text-dark text-decoration-none">{{ $post->title }}</a>
                    </h5>
                    <p class="text-muted small">
                        {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 150) }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="author-badge me-2">{{ $post->author }}</span>
                            <small class="text-muted">{{ $post->created_at->format('M d, Y') }}</small>
                        </div>
                        <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-primary">Read More</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-search fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">No posts found.</p>
                </div>
            </div>
            @endforelse

            {{ $posts->links() }}
        </div>

        <!-- {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="sidebar-card">
                <h5 class="fw-bold mb-3"><i class="bi bi-tags me-2 text-primary"></i>Tags</h5>
                @foreach($allTags as $tag)
                    <a href="{{ route('posts.by-tag', $tag->slug) }}" class="badge-tag mb-1">
                        {{ $tag->name }} ({{ $tag->posts_count }})
                    </a>
                @endforeach
            </div>
        </div> -->
    </div>
</div>
@endsection