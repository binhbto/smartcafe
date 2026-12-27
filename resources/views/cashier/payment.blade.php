@extends('layouts.cashier')
@section('title','Quầy thanh toán')
@section('content')
<h1>Quầy thanh toán</h1>
<div class="cashier-grid">
<section class="cashier-card no-print">
<h2>Đơn chưa thanh toán</h2>
@forelse($unpaid as $u)
<a href="{{ route('cashier.payment',['order_id'=>$u->id]) }}" style="display:block;text-decoration:none;padding:12px;border-bottom:1px solid #eee;{{ $order && $order->id===$u->id?'background:#f2e6db':'' }}">
<strong>{{ $u->order_code }}</strong> · {{ $u->table_number ? 'Bàn '.$u->table_number : 'Mang đi' }}<br>{{ $u->source==='qr'?'Đặt qua QR':'Tại quầy' }} · Còn {{ number_format($u->total_amount-$u->paid,0,',','.') }} đ
</a>
@empty<p>Không có đơn chờ thu tiền.</p>@endforelse
<div class="cashier-pager">{{ $unpaid->links() }}</div>
</section>
<section>
@if($order)
<div class="cashier-card" id="receipt">
<h2>Đơn {{ $order->order_code }}</h2>
<p>{{ $order->table_number ? 'Bàn '.$order->table_number : 'Mang đi' }} · {{ $order->customer_name }} · {{ $order->created_at }}</p>
<p>{{ $order->note }}</p>
<div class="cashier-scroll"><table class="cashier-table"><thead><tr><th>Món</th><th>SL</th><th>Thành tiền</th><th class="no-print"></th></tr></thead><tbody>
@foreach($items as $item)
<tr><td>{{ $item->product_name }} · {{ $item->variant_name }} @if($item->status==='cancelled') (Đã hủy) @endif<br><small>@foreach($options->get($item->id,collect()) as $opt){{ $opt->option_group_name }}: {{ $opt->option_name }}; @endforeach {{ $item->note }}</small></td><td>{{ $item->quantity }}</td><td>{{ number_format($item->line_total,0,',','.') }} đ</td>
<td class="no-print">@if(in_array($order->status,['pending','confirmed']) && (float)$order->paid===0.0 && $item->status==='pending' && (float)$order->discount_total===0.0)
<form action="{{ route('cashier.orders.cancel',$order->id) }}" method="POST">@csrf<input type="hidden" name="item_id" value="{{ $item->id }}"><input class="cashier-field" name="reason" required maxlength="500" placeholder="Lý do hủy món"><button class="btn small secondary">Hủy món</button></form>@endif</td></tr>
@endforeach</tbody></table></div>
<p>Tạm tính: {{ number_format($order->subtotal,0,',','.') }} đ · Giảm: {{ number_format($order->discount_total,0,',','.') }} đ</p>
<h3>Tổng: {{ number_format($order->total_amount,0,',','.') }} đ</h3>
<p>Đã thu: {{ number_format($order->paid,0,',','.') }} đ</p>
@foreach($payments as $pay)<p>{{ $pay->method==='cash'?'Tiền mặt':'VietQR' }} · {{ number_format($pay->amount,0,',','.') }} đ · {{ $pay->status==='completed'?'Thành công':$pay->status }} @if($pay->cash_received!==null) · Khách đưa {{ number_format($pay->cash_received,0,',','.') }} đ · Thối {{ number_format($pay->change_amount,0,',','.') }} đ @endif</p>@endforeach
@if($order->status==='cancelled')<strong>Đơn đã hủy</strong>
@elseif($due<=0)<strong>Đã thanh toán đầy đủ</strong> <button type="button" class="btn no-print" onclick="window.print()">In hóa đơn</button>
@else<h2>Còn phải thu: {{ number_format($due,0,',','.') }} đ</h2>@endif
</div>
@if($due>0 && in_array($order->status,['pending','confirmed','preparing','ready']))
@if(in_array($order->status,['pending','confirmed']) && (float)$order->paid===0.0 && in_array($order->order_type,['dine_in','takeaway']))
<a class="btn secondary no-print" href="{{ route('cashier.pos',['order_id'=>$order->id]) }}">+ Thêm món vào đơn</a>
@endif
<div class="cashier-card no-print"><h2>Tiền mặt</h2>
<form method="POST" action="{{ route('cashier.payment.process',$order->id) }}">@csrf
<input type="hidden" name="method" value="cash"><input type="hidden" name="expected_due" value="{{ $due }}">
<label>Tiền khách đưa <input class="cashier-field" name="cash_received" type="number" min="{{ $due }}" step=".01" required value="{{ $due }}"></label>
<button class="btn">Xác nhận đã thu tiền</button></form></div>
<div class="cashier-card no-print"><h2>Chuyển khoản VietQR</h2>
@if($qr)
<img src="{{ $qr }}" alt="Mã VietQR thanh toán đơn {{ $order->order_code }}" width="240" height="240" referrerpolicy="no-referrer">
<p>STK: {{ $bank['account_number'] }} · {{ $bank['account_name'] }}</p><p>Nội dung: <strong>{{ $order->order_code }}</strong></p>
<p>Kiểm tra số tiền thực nhận và nội dung giao dịch trong ứng dụng ngân hàng trước khi xác nhận. Hệ thống không tự đối soát.</p>
<form method="POST" action="{{ route('cashier.payment.process',$order->id) }}">@csrf
<input type="hidden" name="method" value="vietqr"><input type="hidden" name="expected_due" value="{{ $due }}">
<label>Mã giao dịch ngân hàng <input class="cashier-field" name="transfer_reference" required maxlength="100"></label>
<p><label><input type="checkbox" required name="confirmed" value="1"> Tôi đã kiểm tra tiền thực nhận đúng đơn.</label></p>
<button class="btn">Xác nhận chuyển khoản</button></form>
@else<p>Chưa cấu hình tài khoản VietQR hoặc số tiền không phù hợp. Có thể thu tiền mặt.</p>@endif
</div>
@if(in_array($order->status,['pending','confirmed']) && (float)$order->paid===0.0)
<div class="cashier-card no-print"><h2>Hủy đơn chưa thanh toán</h2>
<form method="POST" action="{{ route('cashier.orders.cancel',$order->id) }}">@csrf<input name="reason" class="cashier-field" placeholder="Lý do hủy toàn đơn" required maxlength="500"><button class="btn secondary" onclick="return confirm('Hủy toàn bộ đơn này?')">Hủy đơn</button></form></div>
@endif
@endif
@else<div class="cashier-card">Chọn đơn hàng bên trái để thanh toán hoặc vào danh sách đơn để xem hóa đơn.</div>@endif
</section></div>
@endsection
