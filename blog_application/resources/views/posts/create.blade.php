@extends('layouts.app')

@section('title', 'Create New Post')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-5">
                <h2 class="fw-bold mb-1">Create New Post</h2>
                <p class="text-muted mb-4">Share your final year project with the SE community</p>

                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('posts.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Post Title *</label>
                        <input type="text" name="title" class="form-control form-control-lg @error('title') is-invalid @enderror"
                               placeholder="e.g. AI-Powered Attendance System Using Computer Vision"
                               value="{{ old('title') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Author Name *</label>
                        <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                               placeholder="Your full name"
                               value="{{ old('author') }}" required>
                        @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Short Excerpt
                            <span class="text-muted fw-normal">(optional — shown on homepage)</span>
                        </label>
                        <textarea name="excerpt" class="form-control @error('excerpt') is-invalid @enderror"
                                  rows="2" placeholder="A brief summary of your post (max 500 chars)">{{ old('excerpt') }}</textarea>
                        @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Content *</label>
                        <textarea name="content" class="form-control @error('content') is-invalid @enderror"
                                  rows="12" placeholder="Write your full post here..." required>{{ old('content') }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Tags --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Select Existing Tags</label>
                        <div class="d-flex flex-wrap gap-2 p-3 border rounded">
                            @forelse($tags as $tag)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox"
                                           name="tags[]" value="{{ $tag->id }}"
                                           id="tag_{{ $tag->id }}"
                                           {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label badge-tag" for="tag_{{ $tag->id }}">
                                        {{ $tag->name }}
                                    </label>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">No existing tags yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Add New Tags
                            <span class="text-muted fw-normal">(comma separated)</span>
                        </label>
                        <input type="text" name="new_tags" class="form-control"
                               placeholder="e.g. Machine Learning, Web Development, IoT"
                               value="{{ old('new_tags') }}">
                        <div class="form-text">New tags will be created automatically.</div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-send me-2"></i>Publish Post
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection