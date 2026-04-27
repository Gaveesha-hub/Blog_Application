@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">

        {{-- Header --}}
        <div class="auth-header">
            <div class="auth-icon">
                <i class="bi bi-journal-code"></i>
            </div>
            <h2 class="fw-bold mb-1">Welcome Back</h2>
            <p class="text-muted mb-0">Sign in to your SE Blog account</p>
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
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-floating mb-3">
                    <input type="email" name="email" id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Email Address"
                           value="{{ old('email') }}" required autofocus>
                    <label for="email"><i class="bi bi-envelope me-2"></i>Email Address</label>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-floating mb-3">
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Password" required>
                    <label for="password"><i class="bi bi-lock me-2"></i>Password</label>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label text-muted" for="remember">Remember me</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-lg auth-btn">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>
        </div>

        {{-- Footer --}}
        <div class="auth-footer">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Sign Up Free</a>
        </div>
    </div>
</div>
@endsection