<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title', 'Dashboard') — HOMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{--homs:#12352d;--homs2:#1e5a49;--canvas:#f4f7f6}body{background:var(--canvas);color:#25312d}.navbar-homs{background:var(--homs)}.navbar-brand{font-weight:800;letter-spacing:.08em}.app-shell{max-width:1400px}.card{border:0;box-shadow:0 4px 20px #203b3010;border-radius:1rem}.table>:not(caption)>*>*{padding:.8rem .75rem}.page-title{font-weight:800;letter-spacing:-.03em}.metric-number{font-size:2rem;font-weight:800}.text-muted{color:#718079!important}.badge{font-weight:600}.form-control,.form-select{border-color:#d8e1dc;padding:.7rem .8rem}.btn-primary{background:var(--homs2);border-color:var(--homs2)}.btn-primary:hover{background:#144638;border-color:#144638}.btn-outline-primary{color:var(--homs2);border-color:var(--homs2)}.btn-outline-primary:hover{background:var(--homs2);border-color:var(--homs2)}.nav-link{color:#d7e7df}.nav-link:hover{color:#fff}.small-label{font-size:.75rem;letter-spacing:.06em;text-transform:uppercase;font-weight:700;color:#718079}.qr-box{background:#fff;border:1px solid #dfe6e2;border-radius:.7rem;padding:.5rem;width:110px;min-height:110px;display:grid;place-items:center}.break-word{overflow-wrap:anywhere}
  </style>
  @stack('head')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-homs"><div class="container-fluid app-shell"><a class="navbar-brand" href="{{ route('dashboard') }}">HOMS <span class="opacity-50 fw-normal">/ OPERATIONS</span></a>
  @auth
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav me-auto mb-2 mb-lg-0">
    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('incidents.index') }}">Insiden</a></li>
    @if(in_array(auth()->user()->role?->name, ['admin','manager','supervisor','petugas']))<li class="nav-item"><a class="nav-link" href="{{ route('work-orders.index') }}">Work Order</a></li>@endif
    @if(in_array(auth()->user()->role?->name, ['admin','manager']))<li class="nav-item"><a class="nav-link" href="{{ route('departments.index') }}">Departemen</a></li>@endif
    @if(in_array(auth()->user()->role?->name, ['admin','manager','supervisor']))<li class="nav-item"><a class="nav-link" href="{{ route('areas.index') }}">Area & QR</a></li><li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Kategori</a></li>@endif
    @if(auth()->user()->role?->name === 'admin')<li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Pengguna</a></li>@endif
  </ul><div class="d-flex align-items-center gap-3 text-white"><span class="small text-end d-none d-md-block">{{ auth()->user()->name }}<br><span class="opacity-75">{{ auth()->user()->role?->label }}</span></span><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Keluar</button></form></div></div>
  @endauth
</div></nav>
<main class="container-fluid app-shell py-4 px-3 px-lg-4">
  @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
  @if($errors->any())<div class="alert alert-danger"><strong>Periksa kembali:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>@stack('scripts')
</body></html>
