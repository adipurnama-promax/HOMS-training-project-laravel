<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') — HOMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --homs-950:#102a23; --homs-900:#143a30; --homs-800:#1d5142; --homs-700:#246a55;
      --homs-100:#e7f2ec; --homs-50:#f4f8f5; --canvas:#f3f6f4; --ink:#1d2d27;
      --muted:#687a71; --line:#e0e8e3; --card-shadow:0 8px 26px rgba(20,58,48,.055);
      --danger:#b42318; --danger-bg:#fef3f2; --danger-line:#fecdca;
      --warning:#92400e; --warning-bg:#fffaeb; --warning-line:#fedf89;
      --success:#067647; --success-bg:#ecfdf3; --success-line:#abefc6;
    }
    * { box-sizing:border-box; }
    body { background:var(--canvas); color:var(--ink); font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif; -webkit-font-smoothing:antialiased; }
    a { text-underline-offset:3px; }
    .navbar-homs { background:linear-gradient(110deg,var(--homs-950),var(--homs-800)); box-shadow:0 4px 18px rgba(16,42,35,.13); border-bottom:1px solid rgba(255,255,255,.08); position:sticky; top:0; z-index:1030; }
    .app-shell { max-width:1500px; }
    .navbar-brand { display:flex; align-items:center; gap:.7rem; font-weight:800; letter-spacing:.035em; color:#fff!important; }
    .brand-mark { width:38px; height:38px; display:grid; place-items:center; border-radius:12px; color:var(--homs-950); background:#c5efcf; font-weight:900; letter-spacing:-.07em; box-shadow:inset 0 -2px 0 rgba(16,42,35,.1); }
    .brand-copy { display:flex; flex-direction:column; line-height:1.05; }
    .brand-copy small { font-size:.62rem; font-weight:600; letter-spacing:.13em; color:#b8d4c6; margin-top:.27rem; }
    .navbar-toggler { border-color:rgba(255,255,255,.25); }
    .navbar-toggler:focus { box-shadow:0 0 0 .2rem rgba(197,239,207,.2); }
    .navbar-nav { gap:.2rem; }
    .navbar-homs .nav-link { color:#d3e4db; font-size:.88rem; font-weight:600; padding:.62rem .82rem; border-radius:.7rem; transition:background .16s ease,color .16s ease; }
    .navbar-homs .nav-link:hover,.navbar-homs .nav-link.active { color:#fff; background:rgba(255,255,255,.12); }
    .navbar-homs .nav-link.active { box-shadow:inset 0 -2px 0 #c5efcf; }
    .user-chip { display:flex; align-items:center; gap:.65rem; padding:.35rem .7rem .35rem .4rem; border:1px solid rgba(255,255,255,.14); background:rgba(255,255,255,.07); border-radius:999px; color:#fff; }
    .user-avatar { display:grid; place-items:center; width:34px; height:34px; flex:0 0 34px; border-radius:50%; background:#d3f0dc; color:var(--homs-950); font-weight:800; font-size:.83rem; }
    .user-info { line-height:1.15; min-width:0; }
    .user-info strong { display:block; font-size:.79rem; max-width:145px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .user-info span { font-size:.68rem; color:#c2d9cc; }
    .btn-logout { border-color:rgba(255,255,255,.45); color:#fff; border-radius:.7rem; font-weight:650; }
    .btn-logout:hover { color:var(--homs-950); background:#fff; border-color:#fff; }
    main.app-shell { min-height:calc(100vh - 76px); padding-top:2rem!important; padding-bottom:3rem!important; }
    .page-title { font-weight:800; letter-spacing:-.04em; color:#182e25; line-height:1.12; }
    .small-label { font-size:.68rem; letter-spacing:.13em; text-transform:uppercase; font-weight:800; color:#527265; }
    .text-muted { color:var(--muted)!important; }
    .card { border:1px solid var(--line); border-radius:1.1rem; box-shadow:var(--card-shadow); background:#fff; }
    .card h2,.card h3 { letter-spacing:-.02em; }
    .table-responsive { border-radius:.75rem; }
    .table { --bs-table-bg:transparent; --bs-table-hover-bg:#f7faf8; margin-bottom:0; vertical-align:middle; }
    .table thead th { background:#f7faf8; color:#52675d; font-size:.69rem; font-weight:800; text-transform:uppercase; letter-spacing:.065em; border-bottom:1px solid var(--line); white-space:nowrap; }
    .table>:not(caption)>*>* { padding:.9rem .8rem; border-bottom-color:#edf1ee; }
    .table tbody tr:last-child td { border-bottom:0; }
    .table tbody td { font-size:.88rem; }
    .table a:not(.btn) { color:var(--homs-700); }
    .table a:not(.btn):hover { color:var(--homs-950); }
    .form-label { font-size:.83rem; font-weight:700; color:#30473c; margin-bottom:.4rem; }
    .form-control,.form-select { border-color:#d6e1da; border-radius:.72rem; padding:.68rem .82rem; color:var(--ink); background-color:#fff; }
    .form-control:focus,.form-select:focus { border-color:#64a486; box-shadow:0 0 0 .22rem rgba(36,106,85,.12); }
    .form-text { color:#708278; font-size:.75rem; }
    .btn { border-radius:.72rem; font-weight:700; letter-spacing:-.005em; padding:.63rem .95rem; transition:transform .15s ease,box-shadow .15s ease,background-color .15s ease; }
    .btn:hover { transform:translateY(-1px); }
    .btn:active { transform:translateY(0); }
    .btn-primary { background:var(--homs-700); border-color:var(--homs-700); color:#fff; }
    .btn-primary:hover,.btn-primary:focus { background:var(--homs-900); border-color:var(--homs-900); color:#fff; }
    .btn-outline-primary { color:var(--homs-700); border-color:#a7c7b6; }
    .btn-outline-primary:hover { background:var(--homs-700); border-color:var(--homs-700); color:#fff; }
    .btn-success { background:#15803d; border-color:#15803d; }
    .btn-danger { background:#b42318; border-color:#b42318; }
    .btn-back,.btn-cancel { display:inline-flex; align-items:center; justify-content:center; gap:.55rem; color:#33483d; background:#fff; border:1px solid #d6e1da; box-shadow:0 1px 2px rgba(16,42,35,.04); text-decoration:none; }
    .btn-back::before { content:"←"; font-size:1.05rem; line-height:1; color:var(--homs-700); }
    .btn-back:hover,.btn-cancel:hover { color:var(--homs-950); background:#f7faf8; border-color:#aebfb4; }
    .btn-back:focus-visible,.btn-cancel:focus-visible,.btn:focus-visible { outline:3px solid rgba(36,106,85,.22); outline-offset:2px; }
    .btn-sm { border-radius:.58rem; padding:.42rem .68rem; font-size:.77rem; }
    .alert { border-radius:.85rem; border-width:1px; }
    .alert-success { background:#ecfdf3; border-color:#abefc6; color:#05603a; }
    .alert-danger { background:#fef3f2; border-color:#fecdca; color:#912018; }
    .alert-warning { background:#fffaeb; border-color:#fedf89; color:#854a0e; }
    .metric-number { font-size:clamp(1.75rem,3vw,2.3rem); font-weight:850; letter-spacing:-.055em; color:#173c30; line-height:1.1; margin:.5rem 0; }
    .status-badge { display:inline-flex; align-items:center; gap:.43rem; border:1px solid transparent; border-radius:999px; padding:.36rem .64rem; font-size:.73rem; line-height:1.15; font-weight:800; white-space:nowrap; }
    .status-indicator { width:.43rem; height:.43rem; border-radius:50%; flex:0 0 .43rem; background:currentColor; }
    .status-success { color:var(--success); background:var(--success-bg); border-color:var(--success-line); }
    .status-warning { color:var(--warning); background:var(--warning-bg); border-color:var(--warning-line); }
    .status-danger { color:var(--danger); background:var(--danger-bg); border-color:var(--danger-line); }
    .status-neutral { color:#52645a; background:#f2f5f3; border-color:#dfe6e1; }
    .status-badge-lg { font-size:.82rem; padding:.5rem .78rem; }
    .priority-badge { display:inline-flex; align-items:center; border-radius:999px; padding:.34rem .6rem; font-size:.72rem; font-weight:800; white-space:nowrap; }
    .priority-low { color:#067647; background:#ecfdf3; }
    .priority-medium { color:#175cd3; background:#eff8ff; }
    .priority-high { color:#92400e; background:#fffaeb; }
    .priority-critical { color:#b42318; background:#fef3f2; }
    .empty-state { padding:2.4rem 1rem!important; text-align:center; color:#718278; }
    .empty-state::before { content:""; display:block; width:42px; height:42px; margin:0 auto .8rem; border-radius:14px; background:#eef5f0; border:1px solid #dcebe0; }
    .qr-box { background:#fff; border:1px solid var(--line); border-radius:.85rem; padding:.55rem; width:110px; min-height:110px; display:grid; place-items:center; }
    .break-word { overflow-wrap:anywhere; }
    .pagination { gap:.25rem; margin-top:1rem; }
    .page-link { border-radius:.55rem!important; border-color:#dce5df; color:var(--homs-700); }
    .active>.page-link,.page-link.active { background:var(--homs-700); border-color:var(--homs-700); }
    @media(max-width:991.98px) { .navbar-nav { padding-top:.65rem; padding-bottom:.65rem; } .navbar-homs .nav-link { padding:.65rem .8rem; } .user-chip { border-radius:.85rem; } main.app-shell { padding-top:1.3rem!important; } }
    @media(max-width:575.98px) { .brand-mark { width:34px;height:34px; } .brand-copy small { font-size:.55rem; } .page-title { font-size:1.65rem!important; } .card { border-radius:.9rem; } .table>:not(caption)>*>* { padding:.72rem .65rem; } .btn { max-width:100%; } }
    @media(prefers-reduced-motion:reduce) { *,*::before,*::after { transition:none!important; scroll-behavior:auto!important; } }
  </style>
  @stack('head')
</head>
<body>
<nav class="navbar navbar-expand-xl navbar-dark navbar-homs">
  <div class="container-fluid app-shell px-3 px-lg-4">
    <a class="navbar-brand" href="{{ route('dashboard') }}" aria-label="HOMS dashboard">
      <span class="brand-mark">H</span>
      <span class="brand-copy">HOMS <small>HOSPITAL OPERATIONS</small></span>
    </a>
    @auth
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav me-auto my-2 my-xl-0 ms-xl-3">
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('incidents.*') ? 'active' : '' }}" @if(request()->routeIs('incidents.*')) aria-current="page" @endif href="{{ route('incidents.index') }}">Insiden</a></li>
          @if(in_array(auth()->user()->role?->name, ['admin','manager','supervisor','petugas']))
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('work-orders.*') ? 'active' : '' }}" @if(request()->routeIs('work-orders.*')) aria-current="page" @endif href="{{ route('work-orders.index') }}">Work Order</a></li>
          @endif
          @if(in_array(auth()->user()->role?->name, ['admin','manager']))
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}" @if(request()->routeIs('departments.*')) aria-current="page" @endif href="{{ route('departments.index') }}">Departemen</a></li>
          @endif
          @if(in_array(auth()->user()->role?->name, ['admin','manager','supervisor']))
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('areas.*') ? 'active' : '' }}" @if(request()->routeIs('areas.*')) aria-current="page" @endif href="{{ route('areas.index') }}">Area & QR</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" @if(request()->routeIs('categories.*')) aria-current="page" @endif href="{{ route('categories.index') }}">Kategori</a></li>
          @endif
          @if(auth()->user()->role?->name === 'admin')
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" @if(request()->routeIs('users.*')) aria-current="page" @endif href="{{ route('users.index') }}">Pengguna</a></li>
          @endif
        </ul>
        <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 gap-lg-3 py-2 py-xl-0">
          <div class="user-chip">
            <span class="user-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="user-info"><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->role?->label ?? 'Pengguna' }}</span></span>
          </div>
          <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-logout w-100" type="submit">Keluar</button></form>
        </div>
      </div>
    @endauth
  </div>
</nav>
<main class="container-fluid app-shell px-3 px-lg-4">
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger" role="alert"><strong>Periksa kembali data berikut:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
  @endif
  @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
