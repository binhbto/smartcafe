@extends('layouts.cashier')
@section('title','Quản lý đơn hàng')
@section('content')
@php
$statuses=['pending'=>'Chờ xác nhận','confirmed'=>'Đã xác nhận','preparing'=>'Đang pha chế','ready'=>'Sẵn sàng','completed'=>'Đã thanh toán','cancelled'=>'Đã hủy'];
@endphp
<h1>Quản lý đơn hàng</h1>
<div class="cashier-card">
<form method="GET" style="display:flex;gap:10px;flex-wrap:wrap">
<input class="cashier-field" name="q" value="{{ request('q') }}" placeholder="Mã đơn, khách, số bàn">
<select class="cashier-field" name="status"><option value="">Tất cả trạng thái</option>@foreach($statuses as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach</select>
<button class="btn">Tìm kiếm</button><a class="btn secondary" href="{{ route('cashier.pos') }}">+ Đặt hàng mới</a>
</form></div>
<div class="cashier-card cashier-scroll">
<table class="cashier-table"><thead><tr><th>Mã đơn / thời gian</th><th>Vị trí / nguồn</th><th>Trạng thái</th><th>Tổng tiền</th><th>Đã thu</th><th>Thao tác</th></tr></thead><tbody>
@forelse($orders as $o)
<tr><td><strong>{{ $o->order_code }}</strong><br><small>{{ $o->created_at }}</small></td><td>{{ $o->table_number ? 'Bàn '.$o->table_number : 'Mang đi' }}<br><small>{{ $o->source==='qr'?'Khách đặt QR':'Thu ngân' }} · {{ $o->customer_name }}</small></td><td>{{ $statuses[$o->status]??$o->status }}</td><td>{{ number_format($o->total_amount,0,',','.') }} đ</td><td>{{ number_format($o->paid,0,',','.') }} đ</td><td><a class="btn small secondary" href="{{ route('cashier.payment',['order_id'=>$o->id]) }}">{{ $o->paid < $o->total_amount && $o->status!=='cancelled' ? 'Chi tiết / Thu tiền' : 'Chi tiết / Hóa đơn' }}</a></td></tr>
@empty<tr><td colspan="6">Không có đơn hàng.</td></tr>@endforelse
</tbody></table><div class="cashier-pager">{{ $orders->links() }}</div></div>
@endsection
