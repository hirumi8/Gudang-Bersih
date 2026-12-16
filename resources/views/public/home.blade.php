@extends('layouts.public')

@section('title', 'Beranda')

@push('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .landing-screen { min-height:calc(100vh - 94px); padding:22px 3vw 34px; display:flex; flex-direction:column; background:#25b9aa; }
    .landing-brand { min-height:53px; padding:6px 24px; display:flex; align-items:center; gap:11px; border-radius:999px; background:#fff; color:#1f2d50; text-decoration:none; font-size:21px; font-weight:750; letter-spacing:-.5px; }
    .landing-brand .brand-mark { width:28px; height:28px; border:5px solid #25b9aa; border-left-color:#a3e4dc; border-radius:50%; background:#fff; }
    .landing-brand-accent { color:#108f83; }
    .landing-content { flex:1; display:flex; align-items:center; padding:28px 0 42px; }
    .landing-grid { display:grid; grid-template-columns:1fr 1fr; align-items:center; gap:24px; width:100%; max-width:1000px; margin:auto; }
    .landing-title { color:#1f2d50; font-size:clamp(3.2rem,6.8vw,5.2rem); font-weight:800; line-height:.91; letter-spacing:-3.5px; margin:0 0 24px; }
    .landing-title span { color:#fff; text-shadow:0 4px 0 rgba(31,45,80,.48); }
    .landing-copy { max-width:425px; color:#102b4b; font-size:clamp(1rem,1.5vw,1.2rem); line-height:1.55; margin-bottom:26px; }
    .landing-button { display:inline-flex; align-items:center; gap:9px; border:0; border-radius:999px; padding:16px 28px; background:#1f2d50; color:#fff; text-decoration:none; font-size:14px; font-weight:700; transition:transform .18s,background .18s; }
    .landing-button:hover { background:#15213f; color:#fff; transform:translateY(-2px); }
    .landing-button-secondary { display:inline-flex; align-items:center; gap:9px; border:2px solid #1f2d50; border-radius:999px; padding:14px 25px; color:#1f2d50; text-decoration:none; font-size:14px; font-weight:700; transition:background .18s,color .18s; }
    .landing-button-secondary:hover { background:#1f2d50; color:#fff; }
    .landing-art { display:block; width:min(100%,420px); height:auto; margin:auto; }
    .landing-footer { min-height:94px; display:flex; align-items:center; justify-content:center; padding:22px; background:#fff; color:#64728c; text-align:center; font-size:13px; }
    @media(max-width:600px) {
        .landing-screen { min-height:auto; padding:16px 16px 26px; }
        .landing-brand { min-height:49px; padding:5px 16px; font-size:19px; }
        .landing-content { padding:55px 4px 35px; }
        .landing-grid { grid-template-columns:1fr; gap:14px; }
        .landing-title { font-size:clamp(3rem,14vw,4.2rem); letter-spacing:-2.5px; }
        .landing-art { width:min(80%,330px); margin:24px auto 0; }
    }
</style>
@endpush

@section('content')
<section class="landing-screen">
    <a href="{{ route('home') }}" class="landing-brand" aria-label="Gudang Bersih, beranda">
        <span class="brand-mark"></span><span>Gudang<span class="landing-brand-accent">Bersih</span></span>
    </a>

    <div class="landing-content">
        <div class="container-fluid px-0">
            <div class="landing-grid">
                <div>
                    <h1 class="landing-title">Gudang<br>rapi,<br><span>kerja<br>bersih.</span></h1>
                    <p class="landing-copy">Semua sapu, pel, lap, dan penyedot debu tercatat. Tahu kondisinya, tahu tempatnya.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="landing-button">{{ auth()->check() ? 'Buka Dashboard' : 'Masuk Admin' }} <i class="bi bi-arrow-right"></i></a>
                        <a href="{{ route('inventaris') }}" class="landing-button-secondary">Lihat Inventaris <i class="bi bi-box-seam"></i></a>
                    </div>
                </div>
                <div>
                    <svg class="landing-art" viewBox="0 0 440 390" role="img" aria-label="Ilustrasi alat kebersihan">
                        <circle cx="220" cy="195" r="164" fill="#55c9bd"/>
                        <circle cx="220" cy="195" r="125" fill="#202d51"/>
                        <path d="M112 267h216v23H112z" fill="#17213f" opacity=".75"/>
                        <g transform="rotate(20 157 174)">
                            <rect x="151" y="73" width="16" height="140" rx="8" fill="#c98c50"/>
                            <path d="M132 200h55l13 68-40-18-40 18z" fill="#f8bd36"/>
                            <path d="M139 207l-12 45m25-45-9 52m25-52-5 53m19-51 1 42" stroke="#d58d16" stroke-width="4" stroke-linecap="round"/>
                            <rect x="137" y="196" width="50" height="15" rx="7" fill="#62cfc2"/>
                        </g>
                        <g transform="rotate(19 275 165)">
                            <rect x="267" y="67" width="18" height="155" rx="9" fill="#e5e9f4"/>
                            <rect x="264" y="66" width="24" height="34" rx="11" fill="#ff805f"/>
                            <path d="M243 211q35-19 73 0l-7 19q-13 22-26 0-14 22-27 0z" fill="#fff"/>
                            <path d="M244 212h73" stroke="#78d7cb" stroke-width="9" stroke-linecap="round"/>
                        </g>
                        <g transform="translate(260 202)">
                            <path d="M25 72V40q0-27 30-30h23q28 3 31 31v31z" fill="#22b9aa"/>
                            <path d="M50 39a12 12 0 1 0 24 0 12 12 0 0 0-24 0" fill="#fff"/>
                            <circle cx="62" cy="39" r="5" fill="#202d51"/>
                            <rect x="14" y="67" width="109" height="16" rx="8" fill="#556993"/>
                            <circle cx="37" cy="86" r="12" fill="#101a35"/><circle cx="103" cy="86" r="12" fill="#101a35"/>
                        </g>
                        <g transform="rotate(-18 337 91)">
                            <rect x="331" y="80" width="9" height="59" rx="4" fill="#bd8549"/>
                            <path d="M320 51q21-26 43-3l-4 43q-20 18-40-1z" fill="#7779e9"/>
                            <path d="M328 56l8 20 18-7m-19 19 16-5" fill="none" stroke="#c8cbff" stroke-width="3" stroke-linecap="round"/>
                        </g>
                        <path d="M215 45l6 15 15 5-15 6-6 15-6-15-15-6 15-5zM377 234l4 11 12 4-12 4-4 12-5-12-11-4 11-4z" fill="#fff"/>
                        <g transform="rotate(8 111 290)">
                            <path d="M70 282q0-13 13-13h31q13 0 13 13v39q0 12-13 12H97l-15 12v-13q-12-2-12-14z" fill="#ffb852"/>
                            <path d="M99 300h22m-22 10h18" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
                        </g>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>
<footer class="landing-footer">Ivan Hilmi Hersony · 251011701273 · 03SIFE001</footer>
@endsection
