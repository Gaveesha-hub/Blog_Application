@extends('layouts.app')

@section('title', 'Create Account')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">

        {{-- Header --}}
        <div class="auth-header">
            <div class="auth-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <h2 class="fw-bold mb-1">Create Account</h2>
            <p class="text-muted mb-0">Join the SE Project Blog community</p>
        </div>

        {{-- Errors --}}
        @if($errors->any())
        <div class="alert alert-danger mx-4 mt-3">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Form --}}
        <div class="auth-body">
            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-floating mb-3">
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Full Name"
                           value="{{ old('name') }}" required autofocus>
                    <label for="name"><i class="bi bi-person me-2"></i>Full Name</label>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-floating mb-3">
                    <input type="email" name="email" id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Email Address"
                           value="{{ old('email') }}" required>
                    <label for="email"><i class="bi bi-envelope me-2"></i>Email Address</label>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-floating mb-3">
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Password" required>
                    <label for="password"><i class="bi bi-lock me-2"></i>Password (min 8 chars)</label>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-floating mb-4">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control"
                           placeholder="Confirm Password" required>
                    <label for="password_confirmation"><i class="bi bi-lock-fill me-2"></i>Confirm Password</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-lg auth-btn">
                    <i class="bi bi-person-check me-2"></i>Create My Account
                </button>
            </form>
        </div>

        {{-- Footer --}}
        <div class="auth-footer">
            Already have an account?
            <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Sign In</a>
        </div>
    </div>
</div>
@endsection