<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>OMS - Open Stock Management System</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Arial,sans-serif; }
  body { display:flex; min-height:100vh; background:#f4f6f8; color:#222; }
  .sidebar { width:220px; background:#1e293b; color:#cbd5e1; padding:20px 0; flex-shrink:0; }
  .sidebar h2 { color:#fff; padding:0 20px 16px; font-size:18px; }
  .sidebar a { display:block; padding:11px 20px; color:#cbd5e1; text-decoration:none; font-size:14px; }
  .sidebar a:hover, .sidebar a.active { background:#334155; color:#fff; }
  main { flex:1; padding:28px; }
  .card { background:#fff; border:1px solid #e2e8f0; border-radius:8px; padding:20px; margin-bottom:20px; }
  table { width:100%; border-collapse:collapse; font-size:14px; }
  th, td { padding:9px 12px; border-bottom:1px solid #e2e8f0; text-align:left; }
  th { background:#f8fafc; }
  input, select, button { padding:8px 10px; border:1px solid #cbd5e1; border-radius:6px; font-size:14px; }
  button, .btn { background:#2563eb; color:#fff; border:none; cursor:pointer; }
  .btn-danger { background:#dc2626; }
  .btn-gray { background:#64748b; }
  .alert { padding:10px 14px; border-radius:6px; margin-bottom:14px; font-size:14px; }
  .alert.success { background:#dcfce7; color:#166534; }
  .alert.error { background:#fee2e2; color:#991b1b; }
  .err { color:#dc2626; font-size:12px; display:block; margin-top:3px; }
  label { font-size:13px; font-weight:600; display:block; margin:10px 0 4px; }
  .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:12px; }
</style>
</head>
<body>
<nav class="sidebar">
  <h2>OMS</h2>
  <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
  <a href="{{ route('produk.index') }}" class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">Produk & Stok</a>
  <a href="{{ route('penjualan.index') }}" class="{{ request()->routeIs('penjualan.*') ? 'active' : '' }}">Penjualan</a>
  <a href="{{ route('karyawan.index') }}" class="{{ request()->routeIs('karyawan.*') ? 'active' : '' }}">Karyawan</a>
  <form method="post" action="{{ route('logout') }}" style="padding:0 20px;margin-top:16px">
    @csrf
    <button class="btn-gray" style="width:100%">Logout</button>
  </form>
</nav>
<main>
  @if(session('success')) <div class="alert success">{{ session('success') }}</div> @endif
  @if(session('error')) <div class="alert error">{{ session('error') }}</div> @endif
  @yield('content')
</main>
</body>
</html>
