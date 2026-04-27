@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            {{-- Back button --}}
            <a href="{{ route('posts.index') }}" class="text-muted text-decoration-none mb-4 d-inline-block">
                <i class="bi bi-arrow-left me-1"></i>Back to All Posts
            </a>

            <!-- <div class="card p-5 mb-4">
                {{-- Tags --}}
                <div class="mb-3">
                    @foreach($post->tags as $tag)
                        <a href="{{ route('posts.by-tag', $tag->slug) }}" class="badge-tag">
                            <i class="bi bi-tag-fill me-1"></i>{{ $tag->name }}
                        </a>
                    @endforeach
                </div> -->

                <h1 class="fw-bold mb-3">{{ $post->title }}</h1>

                <div class="d-flex align-items-center gap-3 mb-4 text-muted">
                    <span class="author-badge"><i class="bi bi-person me-1"></i>{{ $post->author }}</span>
                    <span><i class="bi bi-calendar me-1"></i>{{ $post->created_at->format('F d, Y') }}</span>
                    <span><i class="bi bi-clock me-1"></i>{{ $post->updated_at->diffForHumans() }}</span>
                </div>

                @if($post->excerpt)
                    <p class="lead text-muted border-start border-4 border-primary ps-3 mb-4">{{ $post->excerpt }}</p>
                @endif

                <div class="post-content">
                    {!! nl2br(e($post->content)) !!}
                </div>

                {{-- Action Buttons --}}
                {{-- Only show Edit/Delete to the post owner --}}
@auth
    @if(!$post->user_id || $post->user_id === Auth::id())
    <hr class="mt-5">
    <div class="d-flex gap-2">
        <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil me-1"></i>Edit Post
        </a>
        <form action="{{ route('posts.destroy', $post) }}" method="POST"
              onsubmit="return confirm('Delete this post?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">
                <i class="bi bi-trash me-1"></i>Delete
            </button>
        </form>
    </div>
    @endif
@endauth
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            @if($relatedPosts->count())
            <div class="sidebar-card">
                <h6 class="fw-bold mb-3"><i class="bi bi-link-45deg me-2 text-primary"></i>Related Posts</h6>
                @foreach($relatedPosts as $related)
                <div class="mb-3 pb-3 border-bottom">
                    <a href="{{ route('posts.show', $related) }}" class="text-dark text-decoration-none fw-semibold d-block small">
                        {{ $related->title }}
                    </a>
                    <small class="text-muted">{{ $related->author }} · {{ $related->created_at->format('M d') }}</small>
                </div>
                @endforeach
            </div>
            @endif

            <div class="sidebar-card">
                <h6 class="fw-bold mb-3"><i class="bi bi-tags me-2 text-primary"></i>Post Tags</h6>
                @forelse($post->tags as $tag)
                    <a href="{{ route('posts.by-tag', $tag->slug) }}" class="badge-tag">{{ $tag->name }}</a>
                @empty
                    <p class="text-muted small">No tags.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection