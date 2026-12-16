<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') | Gudang Bersih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <style>
        :root { --ink:#35445e; --muted:#78899b; --teal:#27bdae; --canvas:#f1f1f5; --line:#e9edf0; }
        * { box-sizing:border-box; }
        body { background:var(--canvas); color:var(--ink); font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif; }
        .admin-shell { min-height:100vh; display:flex; }
        .sidebar { width:242px; flex:0 0 242px; background:#fff; display:flex; flex-direction:column; border-right:1px solid #e7e9ed; }
        .brand { height:72px; display:flex; align-items:center; gap:9px; padding:0 24px; color:var(--ink); text-decoration:none; font-size:22px; font-weight:750; letter-spacing:-.8px; }
        .brand-mark { display:inline-grid; place-items:center; width:27px; height:27px; border:5px solid var(--teal); border-right-color:#8adbd1; border-radius:50%; }
        .side-nav { padding:8px 0 20px; }
        .side-link { display:flex; align-items:center; gap:13px; min-height:48px; padding:0 24px; color:#718294; text-decoration:none; font-size:14px; border-left:4px solid transparent; }
        .side-link i { width:16px; font-size:17px; }
        .side-link:hover,.side-link.active { background:#f0f1f3; color:var(--ink); }
        .side-link.active { border-left-color:var(--teal); }
        .side-bottom { margin-top:auto; border-top:1px solid var(--line); padding:10px 0 14px; }
        .admin-main { min-width:0; flex:1; padding:22px 28px 30px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:18px; }
        .page-heading { font-size:19px; font-weight:700; margin:0; }
        .top-actions { display:flex; align-items:center; gap:23px; color:var(--teal); font-size:20px; }
        .top-actions .user-name { color:var(--muted); font-size:13px; }
        .admin-tabs { display:flex; overflow:auto; background:#fff; border-bottom:1px solid var(--line); }
        .admin-tab { min-width:120px; padding:14px 17px; text-align:center; color:#20aeb4; text-decoration:none; font-size:14px; font-weight:650; border-right:2px solid #f0f1f3; white-space:nowrap; }
        .admin-tab.active { color:var(--ink); background:#fff; box-shadow:inset 0 -3px var(--teal); }
        .content-card { background:#fff; border-radius:0 0 6px 6px; box-shadow:0 3px 9px rgba(42,54,70,.12); }
        .metric { background:#fff; border:1px solid var(--line); border-radius:7px; }
        .metric-number { font-size:1.8rem; font-weight:750; line-height:1; }
        .tool-thumb { width:42px; height:42px; padding:3px; object-fit:contain; border-radius:7px; background:#f1f8f7; }
        .tool-detail-photo { width:100%; height:360px; padding:20px; border-radius:10px; background:#f5f7f8; object-fit:contain; }
        .tool-form-preview { width:120px; height:90px; padding:5px; object-fit:contain; background:#f5f7f8; }
        .tool-placeholder { display:grid; place-items:center; font-size:22px; }
        .btn-success,.btn-teal { background:var(--teal); border-color:var(--teal); color:#fff; }
        .btn-success:hover,.btn-teal:hover { background:#1da99c; border-color:#1da99c; color:#fff; }
        .form-label { font-weight:600; }
        .required-mark { color:#c0392b; }
        .table thead th { background:#f4f5f7; color:var(--ink); font-size:13px; font-weight:700; border:0; white-space:nowrap; }
        .table tbody td { color:#53627b; font-size:13px; border-color:#f1f2f4; }
        .table tbody tr:last-child td { border-bottom:0; }
        .dataTables_wrapper .dt-search input { border:1px solid #d8dde1; border-radius:4px; padding:7px 10px; }
        .dataTables_wrapper .dt-length select { border:1px solid #d8dde1; border-radius:4px; padding:5px 22px 5px 8px; }
        @media(max-width:800px) { .sidebar { width:66px; flex-basis:66px; } .brand { padding:0 19px; } .brand-name,.side-label { display:none; } .side-link { justify-content:center; padding:0; } .side-link i { width:auto; font-size:19px; } .admin-main { padding:18px 14px; } .admin-tab { min-width:105px; padding:12px; } }
        @media(max-width:520px) { .sidebar { width:54px; flex-basis:54px; } .brand { padding:0 14px; } .admin-main { padding:14px 10px; } .top-actions { gap:12px; } }
    </style>
    @stack('head')
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark"></span><span class="brand-name">Gudang<span style="color:var(--teal)">Bersih</span></span></a>
        <nav class="side-nav">
            <a class="side-link active" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2-fill"></i><span class="side-label">Dashboard</span></a>
            <a class="side-link" href="{{ route('home') }}" target="_blank"><i class="bi bi-globe2"></i><span class="side-label">Lihat situs</span></a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="topbar">
            <h1 class="page-heading">@yield('title', 'Panel Admin')</h1>
            <div class="top-actions">
                <i class="bi bi-question-circle-fill" title="Bantuan"></i>
                <i class="bi bi-bell-fill" title="Notifikasi"></i>
                <i class="bi bi-chat-square-dots-fill" title="Pesan"></i>
                <span class="user-name d-none d-sm-inline">{{ auth()->user()->username }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Keluar</button></form>
            </div>
        </header>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
        @endif
        <div class="pt-3">@yield('content')</div>
        <footer class="pt-4 text-center small text-secondary">Ivan Hilmi Hersony · 251011701273 · 03SIFE001</footer>
    </main>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>
@stack('scripts')
</body>
</html>
