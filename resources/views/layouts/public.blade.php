<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gudang Bersih') | Gudang Bersih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --ink: #394762; --green: #27bdae; --mint: #e8f7f5; --cream: #f1f1f5; --bs-success: #27bdae; --bs-success-rgb: 39,189,174; }
        body { background: var(--cream); color: var(--ink); font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; }
        .navbar { background: rgba(255,255,255,.96); }
        .brand-mark { display: inline-grid; place-items: center; width: 38px; height: 38px; border-radius: 12px; background: var(--green); color: white; font-size: 19px; }
        .hero { border-radius: 22px; background: radial-gradient(circle at 86% 18%, rgba(39,189,174,.25) 0, transparent 32%), linear-gradient(125deg,#394762,#52647d); color: white; overflow: hidden; }
        .hero h1 { font-size: clamp(2.35rem, 3.8vw, 3.5rem); }
        .hero-art { font-size: clamp(110px, 20vw, 220px); line-height: 1; filter: drop-shadow(0 20px 20px rgba(0,0,0,.2)); }
        .stat-card, .tool-card { border: 1px solid #e5e8ee; border-radius: 14px; background: white; }
        .tool-card { overflow: hidden; transition: transform .2s, box-shadow .2s; }
        .tool-card:hover { transform: translateY(-4px); box-shadow: 0 15px 32px rgba(20,51,44,.1); }
        .tool-photo { height: 205px; padding: 12px; background: var(--mint); object-fit: contain; }
        .tool-detail-photo { width: 100%; height: clamp(300px, 52vw, 520px); padding: 24px; border: 1px solid #e5e8ee; border-radius: 14px; background: white; object-fit: contain; }
        .photo-fallback { display: grid; place-items: center; height: 205px; background: linear-gradient(135deg,#e2f6f3,#f2f4f7); font-size: 70px; }
        .btn-green { background: var(--green); border-color: var(--green); color: #fff; }
        .btn-green:hover { background: #1da99c; border-color: #1da99c; color: #fff; }
        .btn-outline-success { --bs-btn-color: #159f93; --bs-btn-border-color: #27bdae; --bs-btn-hover-bg: #27bdae; --bs-btn-hover-border-color: #27bdae; --bs-btn-hover-color: #fff; }
        .pill { border-radius: 999px; background: #e8f7f5; color: #168f84; }
        footer { color: #78899b; }
        body.landing-page { background:#fff; }
        body.landing-page main { min-height:0; }
    </style>
    @stack('head')
</head>
<body class="{{ request()->routeIs('home') ? 'landing-page' : '' }}">
@unless (request()->routeIs('home'))
<nav class="navbar navbar-expand-lg border-bottom sticky-top">
    <div class="container py-2">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <span class="brand-mark">✦</span><span>Gudang<span class="text-success">Bersih</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <a class="nav-link {{ request()->routeIs('inventaris') ? 'active fw-semibold text-success' : '' }}" href="{{ route('inventaris') }}">Inventaris</a>
                <a class="btn btn-outline-success rounded-pill px-4" href="{{ route('login') }}">Masuk Admin</a>
            </div>
        </div>
    </div>
</nav>
@endunless

<main>
    @yield('content')
</main>

@unless (request()->routeIs('home'))
<footer class="container py-5 text-center small">
    <span>Gudang Bersih · Sistem Inventaris Alat Kebersihan Kantor</span>
    <div class="mt-2">Ivan Hilmi Hersony · 251011701273 · 03SIFE001</div>
</footer>
@endunless
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
