<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | Gudang Bersih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; align-items: center; background: radial-gradient(circle at 15% 15%,#dcefe1,transparent 35%),#f5f7f3; color: #14332c; }
        .login-card { width: min(100% - 2rem, 450px); margin: auto; border: 1px solid #e5ece5; border-radius: 24px; background: white; box-shadow: 0 24px 70px rgba(20,51,44,.1); }
        .brand-mark { display: inline-grid; place-items: center; width: 44px; height: 44px; border-radius: 14px; background: #176b52; color: white; }
        .btn-success { background-color: #176b52; border-color: #176b52; }
        .btn-success:hover { background-color: #12563f; border-color: #12563f; }
    </style>
</head>
<body>
<main class="login-card p-4 p-md-5">
    <a class="text-decoration-none text-dark d-inline-flex align-items-center gap-2 mb-4" href="{{ route('home') }}">
        <span class="brand-mark">✦</span><span class="fw-bold fs-5">Gudang<span class="text-success">Bersih</span></span>
    </a>
    <p class="text-success fw-semibold small text-uppercase mb-2">Area pengelola</p>
    <h1 class="h3 fw-bold mb-2">Selamat datang kembali</h1>
    <p class="text-secondary mb-4">Masuk untuk mengelola inventaris alat kebersihan kantor.</p>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" class="form-control form-control-lg @error('username') is-invalid @enderror" autocomplete="username" required autofocus>
        </div>
        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" autocomplete="current-password" required>
        </div>
        <button class="btn btn-success btn-lg w-100">Masuk ke Dashboard</button>
    </form>
    <a class="d-block text-center mt-4 text-secondary small text-decoration-none" href="{{ route('home') }}">← Kembali ke halaman publik</a>
</main>
    <footer class="py-4 small text-secondary text-center">Ivan Hilmi Hersony · 251011701273 · 03SIFE001</footer>
</body>
</html>
