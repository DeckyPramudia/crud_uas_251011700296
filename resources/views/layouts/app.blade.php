<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sarana Prasarana')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --navy: #0f172a;
            --ink: #1e293b;
            --muted: #64748b;
            --surface: #ffffff;
            --line: #e5eaf2;
        }
        body {
            color: var(--ink);
            font-family: "Manrope", "Segoe UI", sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at 12% 18%, rgba(37,99,235,.10), transparent 24rem),
                radial-gradient(circle at 88% 12%, rgba(14,165,233,.10), transparent 22rem),
                radial-gradient(circle at 76% 82%, rgba(99,102,241,.08), transparent 20rem),
                linear-gradient(135deg,#f8fafc 0%,#eef6ff 48%,#f7f9fc 100%) !important;
            background-attachment: fixed;
        }
        body::before {
            content:"";
            position:fixed;
            inset:76px 0 0;
            z-index:-1;
            pointer-events:none;
            background-image:
                linear-gradient(rgba(148,163,184,.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148,163,184,.08) 1px, transparent 1px);
            background-size:42px 42px;
            mask-image:linear-gradient(to bottom, rgba(0,0,0,.55), transparent 82%);
        }
        body::after {
            content:"";
            position:fixed;
            width:280px;
            height:280px;
            right:-150px;
            bottom:-150px;
            z-index:-1;
            border-radius:50%;
            border:48px solid rgba(37,99,235,.055);
            box-shadow:0 0 80px rgba(37,99,235,.08);
            pointer-events:none;
        }
        main { position:relative; z-index:1; min-height:calc(100vh - 156px); }
        .navbar {
            height:76px; background:rgba(255,255,255,.88)!important; backdrop-filter:blur(18px);
            border-bottom:1px solid rgba(226,232,240,.9); box-shadow:0 6px 24px rgba(15,23,42,.04);
        }
        .navbar-brand { color:var(--navy)!important; letter-spacing:-.3px; }
        .brand-mark {
            width:38px;height:38px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;
            background:linear-gradient(135deg,#2563eb,#0ea5e9);color:#fff!important;box-shadow:0 8px 18px rgba(37,99,235,.24);
        }
        .navbar .nav-link { color:#526075!important; font-size:.92rem; font-weight:600; padding:.65rem .85rem!important; border-radius:9px; }
        .navbar .nav-link.active { color:var(--primary)!important; background:#eff6ff; }
        .navbar .nav-link:hover { color:var(--primary)!important; }
        .navbar .btn-light { background:#eef4ff!important; border:1px solid #dbe7ff; color:var(--primary)!important; }
        .navbar .btn-outline-light { color:var(--navy)!important;border-color:#dbe3ef!important; }
        .hero {
            position:relative; overflow:hidden;
            background:linear-gradient(135deg,#eff6ff 0%,#f8fafc 58%,#e0f2fe 100%);
            border-bottom:1px solid #edf2f7;
        }
        .hero::after {
            content:"";position:absolute;width:420px;height:420px;border-radius:50%;right:-180px;top:-230px;
            border:80px solid rgba(37,99,235,.055);
        }
        .hero .container { position:relative;z-index:1; }
        .eyebrow { color:var(--primary);font-size:.78rem;font-weight:800;text-transform:uppercase;letter-spacing:.14em; }
        .display-title { color:var(--navy);letter-spacing:-1.8px;line-height:1.08; }
        .hero-lead { color:#667085!important;max-width:610px; }
        .hero-visual {
            min-height: 330px;
            border-radius: 28px;
            background:linear-gradient(145deg,#dbeafe,#bfdbfe 58%,#bae6fd);
            border:1px solid rgba(255,255,255,.85);
            position: relative;
            overflow: hidden;
            box-shadow:0 24px 60px rgba(37,99,235,.16);
        }
        .hero-visual::before, .hero-visual::after {
            content:""; position:absolute; border-radius:50%; background:rgba(255,255,255,.18);
        }
        .hero-visual::before { width: 340px; height:340px; right:-140px; top:-150px; }
        .hero-visual::after { width: 220px; height:220px; left:-90px; bottom:-120px; }
        .hero-building {
            position:absolute; width:300px; height:230px; left:50%; bottom:-2px; transform:translateX(-50%);
            background:#f8fafc; border-radius:16px 16px 0 0; box-shadow:0 24px 60px rgba(30,64,175,.20);
        }
        .hero-building::before {
            content:""; position:absolute; width:220px; height:22px; left:-28px; top:-22px;
            background:#fff; transform:skewX(-35deg); border-radius:5px;
        }
        .building-window {
            display:grid; grid-template-columns:repeat(4,1fr); gap:14px; padding:48px 32px;
        }
        .building-window i { height:48px; background:linear-gradient(145deg,#93c5fd,#60a5fa); border-radius:5px; }
        .stat-card, .asset-card { border:1px solid var(--line); border-radius:18px; background:var(--surface); box-shadow:0 12px 34px rgba(15,23,42,.055); }
        .card { background:rgba(255,255,255,.92); backdrop-filter:blur(12px); }
        footer { background:rgba(255,255,255,.82)!important; backdrop-filter:blur(16px); }
        .stat-card { transition:.2s ease; }
        .stat-card:hover { transform:translateY(-3px); box-shadow:0 16px 38px rgba(15,23,42,.09); }
        .asset-card { transition:.28s ease; overflow:hidden; }
        .asset-card:hover { transform:translateY(-7px); box-shadow:0 20px 44px rgba(15,23,42,.13); border-color:#cbdcf8; }
        .asset-card .card-img-top { transition:.35s ease; }
        .asset-card:hover .card-img-top { transform:scale(1.025); }
        .asset-card .card-body { position:relative;background:#fff; }
        .btn { border-radius:10px;font-weight:700; }
        .btn-primary { background:var(--primary); border-color:var(--primary); box-shadow:0 8px 18px rgba(37,99,235,.16); }
        .btn-primary:hover { background:var(--primary-dark); border-color:var(--primary-dark); transform:translateY(-1px); }
        .btn-danger, .btn-warning, .btn-info, .btn-secondary { border-radius:9px; }
        .admin-shell { min-height:calc(100vh - 73px); }
        .admin-sidebar {
            background:linear-gradient(180deg,#0f172a 0%,#172554 100%);
            min-height:calc(100vh - 76px); border-right:1px solid rgba(255,255,255,.05);
        }
        .admin-sidebar .nav-link { color:#aebbd1!important; border-radius:10px; margin-bottom:7px; padding:.78rem .9rem; font-weight:600; }
        .admin-sidebar .nav-link.active, .admin-sidebar .nav-link:hover { background:linear-gradient(90deg,#2563eb,#1d4ed8); color:#fff!important; box-shadow:0 8px 20px rgba(37,99,235,.20); }
        .table-card { border:1px solid rgba(203,213,225,.72); border-radius:16px; background:rgba(255,255,255,.88); backdrop-filter:blur(12px); box-shadow:0 14px 38px rgba(15,23,42,.08); }
        .table thead th { background:#f8fafc;color:#64748b;font-size:.78rem;text-transform:uppercase;letter-spacing:.04em;border-bottom-width:1px; }
        .table tbody td { font-size:.89rem;vertical-align:middle; }
        .table-striped>tbody>tr:nth-of-type(odd)>* { --bs-table-accent-bg:#fbfcfe; }
        .form-control, .form-select { border-radius:10px;border-color:#dbe3ef;padding:.68rem .78rem; }
        .form-control:focus, .form-select:focus { border-color:#93b4f4;box-shadow:0 0 0 .25rem rgba(37,99,235,.09); }
        .page-section-title { color:var(--navy);letter-spacing:-.6px; }
        @media (max-width: 991.98px) {
            .navbar { height:auto; }
            .navbar-collapse { background:#fff;border-top:1px solid var(--line);margin:10px -12px -8px;padding:10px 12px 14px; }
            .hero-visual { min-height:250px; }
            .hero-building { width:260px;height:200px; }
        }
    </style>
    @yield('head')
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span>Sarana <span class="text-primary">Prasarana</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.data', 'public.show') ? 'active' : '' }}" href="{{ route('public.data') }}">Data Sarana</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}" href="{{ route('public.about') }}">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}" href="{{ route('public.contact') }}">Kontak</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.sarana.index') }}">Kelola Data</a></li>
                        <li class="nav-item ms-lg-2">
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button class="btn btn-outline-light btn-sm" type="submit">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-lg-2"><a class="btn btn-light btn-sm" href="{{ route('login') }}">Login</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    <main>@yield('content')</main>
    <footer class="border-top bg-white py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-secondary">
            <span>&copy; {{ date('Y') }} Sistem Informasi Sarana dan Prasarana</span>
        </div>
    </footer>
    @if(session('success'))
        <div class="toast-container position-fixed bottom-0 end-0 p-3">
            <div class="toast show align-items-center text-bg-success border-0 shadow" role="alert">
                <div class="d-flex">
                    <div class="toast-body"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
