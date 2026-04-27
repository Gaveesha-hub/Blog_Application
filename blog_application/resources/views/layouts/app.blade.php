<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SE Project Blog')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --dark: #0f172a;
            --light-bg: #f8fafc;
        }

        /* ── Base ─────────────────────────── */
        body { background: var(--light-bg); font-family: 'Segoe UI', sans-serif; }

        /* ── Navbar ───────────────────────── */
        .navbar { background: var(--dark) !important; }
        .navbar-brand { font-weight: 700; font-size: 1.4rem; color: #60a5fa !important; }
        .navbar .nav-link { color: #cbd5e1 !important; transition: color .2s; }
        .navbar .nav-link:hover, .navbar .nav-link.active { color: #fff !important; }
        .navbar .nav-link.active { font-weight: 600; }

        /* ── User dropdown ────────────────── */
        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white; font-weight: 700; font-size: 0.85rem;
            display: flex; align-items: center; justify-content: center;
        }
        .dropdown-menu { border: none; box-shadow: 0 8px 30px rgba(0,0,0,.12); border-radius: 12px; }
        .dropdown-item:hover { background: #f1f5f9; border-radius: 6px; }

        /* ── Cards ────────────────────────── */
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.08); transition: transform .2s; }
        .card:hover { transform: translateY(-3px); }

        /* ── Tags ─────────────────────────── */
        .badge-tag {
            background: #dbeafe; color: #1d4ed8; border-radius: 20px;
            font-size: .78rem; padding: 4px 10px;
            text-decoration: none; display: inline-block; margin: 2px;
        }
        .badge-tag:hover { background: #bfdbfe; }

        /* ── Misc ─────────────────────────── */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .hero { background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%); color: white; padding: 80px 0; }
        .post-content { line-height: 1.9; font-size: 1.05rem; }
        .sidebar-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,.06); margin-bottom: 20px; }
        .author-badge { background: #f0fdf4; color: #166534; border-radius: 20px; padding: 3px 12px; font-size: .82rem; }
        footer { background: var(--dark); color: #94a3b8; padding: 30px 0; margin-top: 80px; }

        /* ── Auth Pages ───────────────────── */
        .auth-wrapper {
            min-height: calc(100vh - 160px);
            display: flex; align-items: center; justify-content: center;
            padding: 40px 16px;
        }
        .auth-card {
            width: 100%; max-width: 460px;
            background: white; border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,.12); overflow: hidden;
        }
        .auth-header {
            background: linear-gradient(135deg, #0f172a, #1e3a5f);
            color: white; text-align: center; padding: 40px 24px 32px;
        }
        .auth-icon {
            width: 64px; height: 64px; border-radius: 50%;
            background: rgba(255,255,255,.15); font-size: 1.8rem;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }
        .auth-body { padding: 32px 32px 16px; }
        .auth-footer {
            text-align: center; padding: 20px 32px 28px;
            color: #64748b; font-size: .92rem;
            border-top: 1px solid #f1f5f9;
        }
        .auth-btn { border-radius: 10px; padding: 12px; font-weight: 600; }
        .form-floating .form-control { border-radius: 10px; }
        .form-floating .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,.15); }
    </style>
</head>
<body>

{{-- ── Navbar ──────────────────────────────────────── --}}
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-journal-code me-2"></i>SE Project Blog
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('posts.index') ? 'active' : '' }}"
                       href="{{ route('posts.index') }}">All Posts</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">

                {{-- ✅ Only show New Post when logged in --}}
                @auth
                    <a href="{{ route('posts.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>New Post
                    </a>

                    {{-- User Avatar Dropdown --}}
                    <div class="dropdown">
                        <button class="btn p-0 border-0 d-flex align-items-center gap-2 dropdown-toggle"
                                data-bs-toggle="dropdown" style="background:none;">
                            <div class="user-avatar">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="text-white d-none d-lg-inline small">{{ Auth::user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end mt-2">
                            <li>
                                <div class="px-3 py-2 border-bottom">
                                    <div class="fw-semibold">{{ Auth::user()->name }}</div>
                                    <div class="text-muted small">{{ Auth::user()->email }}</div>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('posts.create') }}">
                                    <i class="bi bi-plus-circle me-2 text-primary"></i>New Post
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('posts.index') }}">
                                    <i class="bi bi-grid me-2 text-primary"></i>All Posts
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth

                {{-- ✅ Show Login/Register when NOT logged in --}}
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-person-plus me-1"></i>Sign Up
                    </a>
                @endguest
            </div>
        </div>
    </div>
</nav>

{{-- ── Flash Messages ──────────────────────────────── --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible m-0 rounded-0" role="alert">
    <div class="container">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
@endif

{{-- ── Page Content ────────────────────────────────── --}}
@yield('content')

{{-- ── Footer ──────────────────────────────────────── --}}
<footer>
    <div class="container text-center">
        <p class="mb-1"><strong style="color:#60a5fa;">SE Project Blog</strong> — Built with Laravel</p>
        <!-- <p class="mb-0 small">Programming Frameworks & Languages — Assessment 2</p> -->
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>