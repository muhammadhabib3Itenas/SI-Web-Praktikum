<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko') — Manajemen Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream:        #FAF8F4;
            --cream-dark:   #F0EBE3;
            --ink:          #1A1714;
            --ink-soft:     #3D3530;
            --bark:         #5C4033;
            --rust:         #C1440E;
            --rust-hover:   #A83508;
            --rust-light:   #F4E8E2;
            --rust-border:  #E8C4B4;
            --gold:         #C9963A;
            --sage:         #7A8C6E;
            --sage-hover:   #607053;
            --sage-light:   #EBF2E6;
            --border:       #E4DDD5;
            --border-dark:  #D0C8BE;
            --muted:        #9A8F85;
            --card-shadow:  0 1px 4px rgba(26,23,20,0.06), 0 4px 16px rgba(26,23,20,0.08);
            --card-shadow-hover: 0 4px 12px rgba(26,23,20,0.1), 0 12px 36px rgba(26,23,20,0.13);
            --navbar-h:     64px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; }
        button { font-family: inherit; }
        input, textarea, select { font-family: inherit; }

        /* ════════════════════════════════════════
           NAVBAR
        ════════════════════════════════════════ */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 200;
            height: var(--navbar-h);
            background: var(--ink);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        /* Brand */
        .navbar-brand {
            font-family: 'DM Serif Display', serif;
            font-size: 1.45rem;
            color: var(--cream);
            text-decoration: none;
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-shrink: 0;
        }
        .navbar-brand-dot { color: var(--gold); }
        .navbar-brand-sub {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(250,248,244,0.3);
            padding-left: 0.75rem;
            border-left: 1px solid rgba(250,248,244,0.15);
            margin-left: 0.75rem;
        }

        /* Nav links */
        .navbar-links {
            display: flex;
            align-items: center;
            gap: 0.15rem;
        }
        .navbar-links a {
            text-decoration: none;
            color: rgba(250,248,244,0.5);
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.45rem 0.85rem;
            border-radius: 7px;
            transition: color 0.15s, background 0.15s;
            letter-spacing: 0.01em;
            position: relative;
        }
        .navbar-links a:hover {
            color: var(--cream);
            background: rgba(250,248,244,0.08);
        }
        .navbar-links a.active {
            color: var(--cream);
            background: rgba(250,248,244,0.1);
        }
        .navbar-links a.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 50%;
            transform: translateX(-50%);
            width: 18px;
            height: 2px;
            background: var(--gold);
            border-radius: 2px;
        }

        /* Right side */
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }
        .user-pill {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.35rem 0.9rem 0.35rem 0.4rem;
            background: rgba(250,248,244,0.07);
            border: 1px solid rgba(250,248,244,0.1);
            border-radius: 999px;
            cursor: default;
        }
        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold) 0%, #A87828 100%);
            color: var(--ink);
            font-size: 0.72rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            letter-spacing: 0;
        }
        .user-name {
            font-size: 0.83rem;
            font-weight: 500;
            color: rgba(250,248,244,0.75);
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .btn-logout {
            background: transparent;
            border: 1px solid rgba(193,68,14,0.45);
            color: #E07055;
            padding: 0.4rem 0.85rem;
            border-radius: 7px;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.17s;
            letter-spacing: 0.01em;
        }
        .btn-logout:hover {
            background: var(--rust);
            border-color: var(--rust);
            color: #fff;
        }

        /* ════════════════════════════════════════
           SHARED UTILITIES (used across pages)
        ════════════════════════════════════════ */

        /* Alert */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            padding: 0.9rem 1.15rem;
            border-radius: 10px;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
        .alert svg { flex-shrink: 0; width: 18px; height: 18px; margin-top: 1px; }
        .alert-success {
            background: var(--sage-light);
            border: 1px solid #C0D8B4;
            color: #2D5E25;
        }
        .alert-error {
            background: var(--rust-light);
            border: 1px solid var(--rust-border);
            color: #8C2A08;
        }

        /* Page wrapper */
        .page-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2.5rem 2rem 5rem;
        }
        .page-wrap-md {
            max-width: 800px;
            margin: 0 auto;
            padding: 2.5rem 2rem 5rem;
        }

        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.82rem;
            color: var(--muted);
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 0.85rem 2rem;
        }
        .breadcrumb a { color: var(--rust); text-decoration: none; font-weight: 500; }
        .breadcrumb a:hover { text-decoration: underline; }
        .breadcrumb-sep { color: var(--border-dark); }

        /* Section badge */
        .badge-tag {
            display: inline-block;
            padding: 0.28rem 0.75rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            margin-bottom: 0.75rem;
        }
        .badge-rust { background: var(--rust-light); color: var(--rust); }
        .badge-sage { background: var(--sage-light); color: var(--sage-hover); }
        .badge-gold { background: #FFF3DC; color: #8C6018; }

        /* Page title */
        .page-title {
            font-family: 'DM Serif Display', serif;
            font-size: 2.2rem;
            color: var(--ink);
            line-height: 1.1;
            letter-spacing: -0.02em;
        }
        .page-title em { font-style: italic; }
        .page-title .accent { color: var(--rust); }
        .page-title .accent-sage { color: var(--sage); }
        .page-title .accent-gold { color: var(--gold); }

        /* Form card */
        .form-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid var(--border);
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }
        .form-section { padding: 1.75rem 2rem; }
        .form-section + .form-section { border-top: 1px solid var(--border); }
        .form-section-label {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--sage);
            margin-bottom: 1.2rem;
        }

        /* Fields */
        .field { margin-bottom: 1.2rem; }
        .field:last-child { margin-bottom: 0; }
        .field-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--bark);
            margin-bottom: 0.45rem;
        }
        .field-label .req { color: var(--rust); }
        .field-hint { font-size: 0.78rem; color: var(--muted); margin-top: 0.35rem; }

        .field input[type="text"],
        .field input[type="email"],
        .field input[type="number"],
        .field input[type="password"],
        .field textarea,
        .field select {
            width: 100%;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 0.65rem 0.95rem;
            font-size: 0.93rem;
            color: var(--ink);
            background: var(--cream);
            transition: border-color 0.16s, box-shadow 0.16s, background 0.16s;
            outline: none;
            -webkit-appearance: none;
        }
        .field input:focus,
        .field textarea:focus,
        .field select:focus {
            border-color: var(--rust);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(193,68,14,0.1);
        }
        .field input::placeholder,
        .field textarea::placeholder { color: #C0B8AE; }
        .field textarea { resize: vertical; min-height: 108px; line-height: 1.65; }

        /* Price prefix input */
        .input-prefix-wrap { display: flex; }
        .input-prefix {
            display: flex;
            align-items: center;
            padding: 0 0.85rem;
            font-size: 0.88rem;
            font-weight: 500;
            color: #7A7268;
            background: #EDE8E0;
            border: 1.5px solid var(--border);
            border-right: none;
            border-radius: 8px 0 0 8px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .input-prefix-wrap input {
            border-radius: 0 8px 8px 0 !important;
        }

        /* File upload zone */
        .file-zone {
            border: 2px dashed var(--border-dark);
            border-radius: 10px;
            padding: 1.75rem 1.5rem;
            text-align: center;
            cursor: pointer;
            position: relative;
            background: #FDFCFA;
            transition: border-color 0.18s, background 0.18s;
        }
        .file-zone:hover { border-color: var(--rust); background: var(--rust-light); }
        .file-zone input[type="file"] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer;
            width: 100%; height: 100%;
        }
        .file-zone-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            background: var(--cream-dark);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 0.8rem;
        }
        .file-zone-icon svg { width: 20px; height: 20px; color: var(--muted); }
        .file-zone-title { font-size: 0.88rem; font-weight: 500; color: var(--ink-soft); margin-bottom: 0.25rem; }
        .file-zone-hint { font-size: 0.78rem; color: var(--muted); }

        /* Current image thumbnail */
        .current-image-row {
            display: flex;
            align-items: center;
            gap: 1.1rem;
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1rem 1.15rem;
            margin-bottom: 0.85rem;
        }
        .current-image-row img {
            width: 72px; height: 72px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border);
            flex-shrink: 0;
        }
        .current-image-info .ci-label {
            font-size: 0.73rem; font-weight: 600; letter-spacing: 0.07em;
            text-transform: uppercase; color: var(--sage); margin-bottom: 0.2rem;
        }
        .current-image-info .ci-note { font-size: 0.83rem; color: var(--muted); }

        /* Form footer */
        .form-footer {
            padding: 1.25rem 2rem;
            background: #F7F3EE;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.7rem;
        }
        .form-footer-meta {
            flex: 1;
            font-size: 0.8rem;
            color: var(--muted);
        }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            gap: 0.45rem;
            border: none; border-radius: 8px;
            font-size: 0.88rem; font-weight: 600;
            padding: 0.62rem 1.35rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.18s;
            letter-spacing: 0.01em;
            white-space: nowrap;
        }
        .btn svg { width: 15px; height: 15px; flex-shrink: 0; }
        .btn-rust {
            background: var(--rust);
            color: #fff;
            box-shadow: 0 3px 12px rgba(193,68,14,0.28);
        }
        .btn-rust:hover { background: var(--rust-hover); transform: translateY(-1px); box-shadow: 0 5px 16px rgba(193,68,14,0.36); }
        .btn-sage {
            background: var(--sage);
            color: #fff;
            box-shadow: 0 3px 12px rgba(122,140,110,0.28);
        }
        .btn-sage:hover { background: var(--sage-hover); transform: translateY(-1px); box-shadow: 0 5px 16px rgba(122,140,110,0.36); }
        .btn-ghost {
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { background: var(--cream-dark); color: var(--ink-soft); }
        .btn-danger {
            background: transparent;
            color: var(--rust);
            border: 1px solid var(--rust-border);
        }
        .btn-danger:hover { background: var(--rust-light); }
        .btn-ink {
            background: var(--ink);
            color: var(--cream);
            box-shadow: 0 3px 12px rgba(26,23,20,0.2);
        }
        .btn-ink:hover { background: var(--ink-soft); transform: translateY(-1px); }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 2rem 0;
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- ══ NAVBAR ══ -->
<nav class="navbar">
    <div style="display:flex;align-items:center;gap:0">
        <a href="/dashboard" class="navbar-brand">
            Toko<span class="navbar-brand-dot">.</span>
        </a>
        <span class="navbar-brand-sub">Manajemen</span>
    </div>

    <div class="navbar-links">
        <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="/produk" class="{{ request()->is('produk*') ? 'active' : '' }}">Produk</a>
        <a href="/profile" class="{{ request()->is('profile*') ? 'active' : '' }}">Profil</a>
    </div>

    <div class="navbar-right">
        <div class="user-pill">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
            <span class="user-name">{{ Auth::user()->name }}</span>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-logout">Keluar</button>
        </form>
    </div>
</nav>

@hasSection('breadcrumb')
<div class="breadcrumb">
    @yield('breadcrumb')
</div>
@endif

<!-- ══ PAGE HEADER SLOT ══ -->
@if(isset($header))
    <div class="page-wrap page-wrap-md" style="padding-top:1.5rem;">
        {{ $header }}
    </div>
@endif

<!-- ══ PAGE CONTENT ══ -->
{{ $slot }}

@stack('scripts')
</body>
</html>
