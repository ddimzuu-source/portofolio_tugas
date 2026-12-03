<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $data->nama ?? 'Portfolio' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <style>
    :root {
        --bg: #080808;
        --surface: #111;
        --surface2: #181818;
        --border: #2a2a2a;
        --text: #e8e8e8;
        --muted: #666;
        --accent: #ffffff;
    }

    * { box-sizing: border-box; }

    body {
        background: var(--bg);
        color: var(--text);
        font-family: 'Segoe UI', sans-serif;
        min-height: 100vh;
    }

    /* Navbar */
    .navbar {
        background: rgba(8,8,8,0.85) !important;
        backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--border);
    }
    .navbar-brand, .nav-link { color: var(--text) !important; }
    .nav-link { position: relative; padding-bottom: 4px !important; }
    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0;
        width: 0; height: 2px;
        background: var(--accent);
        transition: width 0.25s ease;
    }
    .nav-link:hover::after, .nav-link.active::after { width: 100%; }
    .nav-link.active { color: #fff !important; }

    /* Cards */
    .card {
        background: var(--surface);
        border: 1px solid var(--border);
        color: var(--text);
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        border-radius: 12px;
    }
    .card:hover {
        transform: translateY(-5px);
        border-color: #444;
        box-shadow: 0 12px 40px rgba(0,0,0,0.5);
    }

    /* Buttons */
    .btn-outline-light {
        border-color: #333;
        color: var(--text);
    }
    .btn-outline-light:hover {
        background: var(--accent);
        border-color: var(--accent);
        color: #000;
    }
    .btn-light {
        background: var(--accent);
        border-color: var(--accent);
        color: #000;
        font-weight: 600;
    }
    .btn-light:hover {
        background: #d4ff1a;
        border-color: #d4ff1a;
        color: #000;
    }
    .btn-outline-secondary {
        border-color: #333;
        color: var(--muted);
    }
    .btn-outline-secondary:hover {
        background: #222;
        border-color: #444;
        color: var(--text);
    }

    /* Table */
    .table-dark {
        --bs-table-bg: var(--surface);
        --bs-table-border-color: var(--border);
        --bs-table-striped-bg: var(--surface2);
    }

    /* Badges */
    .badge.bg-secondary { background: #1e1e1e !important; border: 1px solid #333; color: #aaa; }
    .badge.bg-dark { background: #1a1a1a !important; color: #999; }

    /* Form inputs */
    .form-control.bg-dark {
        background: #0e0e0e !important;
        border-color: var(--border) !important;
        color: var(--text) !important;
    }
    .form-control.bg-dark:focus {
        border-color: var(--accent) !important;
        box-shadow: 0 0 0 3px rgba(200,255,0,0.1) !important;
    }

    /* Section title */
    .section-title {
        font-size: 2rem;
        font-weight: 700;
        border-left: 4px solid var(--accent);
        padding-left: 12px;
        margin-bottom: 2rem;
    }

    /* Footer */
    footer {
        background: var(--surface);
        border-top: 1px solid var(--border);
        color: var(--muted);
    }

    /* Animations */
    .fade-in {
        opacity: 0;
        transform: translateY(24px);
        animation: fadeIn 0.6s cubic-bezier(0.16,1,0.3,1) forwards;
    }
    @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
    .fade-in-delay-1 { animation-delay: 0.1s; }
    .fade-in-delay-2 { animation-delay: 0.2s; }
    .fade-in-delay-3 { animation-delay: 0.3s; }
    .fade-in-delay-4 { animation-delay: 0.4s; }

    /* Glow effect for hero name */
    .hero-name {
        background: linear-gradient(135deg, #fff 0%, #aaa 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Scrollbar */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--bg); }
    ::-webkit-scrollbar-thumb { background: #333; border-radius: 3px; }
    ::-webkit-scrollbar-thumb:hover { background: #555; }
</style>
</head>
<!-- Custom cursor -->
<div id="cursor" style="width:8px;height:8px;background:#fff;border-radius:50%;position:fixed;pointer-events:none;z-index:9999;transition:transform 0.1s;mix-blend-mode:difference;"></div>
<div id="cursor-ring" style="width:32px;height:32px;border:1px solid rgba(255,255,255,0.3);border-radius:50%;position:fixed;pointer-events:none;z-index:9998;transition:all 0.12s ease;"></div>

<script>
const dot = document.getElementById('cursor');
const ring = document.getElementById('cursor-ring');
let mx = 0, my = 0;
document.addEventListener('mousemove', e => {
    mx = e.clientX; my = e.clientY;
    dot.style.left = (mx - 4) + 'px';
    dot.style.top = (my - 4) + 'px';
    ring.style.left = (mx - 16) + 'px';
    ring.style.top = (my - 16) + 'px';
});
document.querySelectorAll('a, button').forEach(el => {
    el.addEventListener('mouseenter', () => {
        dot.style.transform = 'scale(2)';
        ring.style.transform = 'scale(1.5)';
        ring.style.borderColor = 'rgba(255,255,255,0.6)';
    });
    el.addEventListener('mouseleave', () => {
        dot.style.transform = 'scale(1)';
        ring.style.transform = 'scale(1)';
        ring.style.borderColor = 'rgba(255,255,255,0.3)';
    });
});
</script>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/" style="text-decoration:none;">
    <div style="width:32px;height:32px;background:#fff;border-radius:8px;display:flex;align-items:center;justify-content:center;">
        <span style="color:#000;font-weight:800;font-size:.85rem;letter-spacing:-.05em;">DD</span>
    </div>
</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="/about">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('projects') ? 'active' : '' }}" href="/projects">Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="/contact">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="text-center py-4 mt-5">
    <small>&copy; {{ date('Y') }} {{ $data->nama ?? '' }} — All rights reserved.</small>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>