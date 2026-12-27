<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title') · SmartCafe</title><link rel="stylesheet" href="{{ asset('css/smartcafe-wireframe.css') }}">
<style>
:root{--coffee:#6b4935}body{background:#faf6f2;color:#382619}.cashier-nav{display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding:14px 24px;background:#382619;color:white}.cashier-nav a{color:white;text-decoration:none;padding:9px 12px;border-radius:8px}.cashier-nav a.active,.cashier-nav a:hover{background:#875f48}.cashier-nav form{margin-left:auto}.cashier-main{max-width:1500px;margin:auto;padding:24px}.cashier-card{background:#fff;border:1px solid #e2d8ce;border-radius:12px;padding:18px;margin:0 0 16px}.cashier-grid{display:grid;grid-template-columns:minmax(250px,1fr) minmax(0,2fr);gap:18px}.cashier-table{width:100%;border-collapse:collapse}.cashier-table th,.cashier-table td{padding:10px;text-align:left;border-bottom:1px solid #eee}.cashier-table th{background:#f8f1eb}.cashier-field{padding:10px;border:1px solid #cfc1b6;border-radius:8px;background:#fff;max-width:100%}.cashier-alert{background:#fef2f2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:12px}.cashier-success{background:#dcfce7;color:#166534;padding:12px;border-radius:8px;margin-bottom:12px}.cashier-scroll{overflow:auto}.cashier-pager nav svg{width:20px}.cashier-pager nav{display:block}.cashier-pager nav a,.cashier-pager nav span{padding:4px}.cashier-pager nav p{display:none}
@media(max-width:800px){.cashier-grid{grid-template-columns:1fr}.cashier-main{padding:12px}}
@media print{.cashier-nav,.no-print,.cashier-pager{display:none!important}.cashier-grid{display:block}.cashier-card{border:0}.cashier-main{padding:0}}
</style></head><body>
<header class="cashier-nav"><strong>☕ SmartCafe POS</strong>
<a class="{{ request()->routeIs('cashier.pos')?'active':'' }}" href="{{ route('cashier.pos') }}">Bán hàng POS</a>
<a class="{{ request()->routeIs('cashier.orders')?'active':'' }}" href="{{ route('cashier.orders') }}">Đơn hàng</a>
<a class="{{ request()->routeIs('cashier.payment')?'active':'' }}" href="{{ route('cashier.payment') }}">Thanh toán</a>
<a href="{{ route('cashier.dashboard') }}">Sơ đồ bàn / POS cũ</a>
@can('access-admin')<a href="{{ route('admin.dashboard') }}">Quản trị</a>@endcan
<span>{{ Auth::user()->name }}</span><form action="{{ route('logout') }}" method="POST">@csrf<button class="btn secondary" type="submit">Đăng xuất</button></form></header>
<main class="cashier-main">
@if(session('success'))<div class="cashier-success">{{ session('success') }}</div>@endif
@if($errors->any())<div role="alert" class="cashier-alert">{{ $errors->first() }}</div>@endif
@yield('content')
</main>@stack('scripts')</body></html>
