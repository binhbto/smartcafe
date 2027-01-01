@extends('layouts.cashier')
@section('title','Quầy thanh toán')
@section('content')
<style>
    .qr-payment-modal {
        position: fixed;
        z-index: 99999;
        inset: 0;
        margin: auto;
        padding: 0;
        width: min(440px, calc(100% - 32px));
        max-height: 92dvh;
        border: none;
        border-radius: 24px;
        background: #ffffff;
        color: #292018;
        overflow-y: auto;
        box-shadow: 0 25px 80px rgba(0, 0, 0, .25);
    }

    .qr-payment-modal::backdrop {
        background: rgba(28, 20, 15, .6);
        backdrop-filter: blur(5px);
    }

    .qr-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px;
        border-bottom: 1px solid #eee7df;
    }

    .qr-modal-header h2 {
        margin: 0;
        font-size: 19px;
        font-weight: 700;
    }

    .qr-modal-close {
        width: 34px;
        height: 34px;
        border: none;
        border-radius: 10px;
        background: #f3eee8;
        color: #79513b;
        font-size: 24px;
        cursor: pointer;
    }

    .qr-modal-body {
        padding: 20px 24px;
    }

    .qr-amount {
        text-align: center;
    }

    .qr-amount span {
        color: #8c8177;
        font-size: 14px;
    }

    .qr-amount h2 {
        font-size: 32px;
        color: #79513b;
        margin: 6px 0 12px;
        font-weight: 800;
    }

    .qr-payment-image {
        display: block;
        width: min(100%, 220px);
        height: auto;
        margin: 10px auto 18px;
    }

    .qr-bank-details {
        background: #faf8f5;
        padding: 10px 16px;
        border-radius: 14px;
        border: 1px solid #eee7df;
    }

    .qr-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        font-size: 13px;
    }

    .qr-info-row:not(:last-child) {
        border-bottom: 1px solid #eee7df;
    }

    .qr-info-row span {
        color: #8c8177;
    }

    .qr-info-row strong {
        text-align: right;
        overflow-wrap: anywhere;
        color: #292018;
    }

    .qr-waiting-status {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px;
        background: #fff6df;
        border: 1px solid #f4dfab;
        color: #a16207;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        margin: 18px 0;
    }

    .qr-spinner {
        width: 15px;
        height: 15px;
        border: 2px solid #f4dfab;
        border-top-color: #a16207;
        border-radius: 50%;
        animation: qrSpin 1s linear infinite;
    }

    @keyframes qrSpin {
        to {
            transform: rotate(360deg);
        }
    }

    .qr-manual-section {
        border-top: 1px solid #eee7df;
        padding-top: 12px;
    }

    .qr-manual-section summary {
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
        color: #8c8177;
        padding: 8px 0;
    }

    .qr-notice {
        font-size: 13px;
        color: #b45309;
        line-height: 1.6;
    }

    .qr-manual-section form {
        margin-top: 16px;
    }

    .qr-manual-section input:not([type="checkbox"]):not([type="hidden"]) {
        display: block;
        box-sizing: border-box;
        width: 100%;
        padding: 12px;
        margin: 8px 0 12px;
        border: 1px solid #ded5cc;
        border-radius: 10px;
    }

    .qr-checkbox {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 14px;
    }

    .qr-checkbox input {
        margin-top: 3px;
        flex-shrink: 0;
    }

    .qr-full-button {
        width: 100%;
        min-height: 44px;
    }

    .qr-divider {
        border: 0;
        border-top: 1px solid #eee7df;
        margin: 20px 0;
    }

    @media print {
        .qr-payment-modal {
            display: none !important;
        }
    }
    .qr-success-content {
    text-align: center;
    padding: 20px 8px 30px;
}

.qr-success-icon {
    width: 80px;
    height: 80px;
    margin: 12px auto 24px;
    border-radius: 50%;
    background: #dcfce7;
    color: #059669;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 44px;
    font-weight: 700;
}

.qr-success-content h2 {
    color: #059669;
    font-size: 23px;
    margin-bottom: 12px;
}

.qr-success-amount {
    font-size: 32px;
    font-weight: 800;
    color: #292018;
    margin: 16px 0;
}

.qr-success-content p {
    font-size: 14px;
    line-height: 1.6;
    color: #8c8177;
}

.qr-success-content .stock-warning {
    color: #b45309;
    background: #fff7ed;
    padding: 12px;
    border-radius: 10px;
}
</style>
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
@if(!empty($order->stock_deduction_error))

    <div style="
        padding:14px;
        margin:12px 0;
        background:#fff7ed;
        border:1px solid #fed7aa;
        border-radius:12px;
        color:#b45309;
    ">

        <strong>
    Đã thanh toán nhưng chưa thể xuất kho
</strong>

<p style="margin:8px 0;">
    {{ $order->stock_deduction_error }}
</p>

<small>
    Đơn hàng chưa được chuyển sang pha chế.
    Vui lòng kiểm tra tồn kho.
</small>

    </div>

@endif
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
<div class="cashier-card no-print">

    <h2>Thanh toán chuyển khoản</h2>

    @if($qrRequest)

        <button type="button"
            class="btn"
            onclick="openQrPaymentModal()">

            Thanh toán VietQR

        </button>

        <dialog id="qrPaymentModal"
    class="qr-payment-modal no-print"
    data-status-url="{{ route('cashier.payment.status', $order->id) }}"
    data-payment-url="{{ route('cashier.payment', ['order_id' => $order->id]) }}"
    data-request-id="{{ $qrRequest->id }}">

            <div class="qr-modal-header">

                <h2>Thanh toán VietQR</h2>

                <button type="submit"
    class="qr-modal-close"
    form="cancelQrForm"
    title="Hủy thanh toán QR"
    aria-label="Hủy thanh toán QR">

    &times;

</button>

            </div>

            <div class="qr-modal-body">

                @if($qr)

                    <div class="qr-amount">

                        <span>Số tiền cần thanh toán</span>

                        <h2>
                            {{ number_format($qrRequest->amount, 0, ',', '.') }} đ
                        </h2>

                    </div>

                    <img src="{{ $qr }}"
                        alt="VietQR"
                        referrerpolicy="no-referrer"
                        class="qr-payment-image">

                    <div class="qr-bank-details">

                        <div class="qr-info-row">
                            <span>Ngân hàng</span>
                            <strong>{{ $qrRequest->bank_name }}</strong>
                        </div>

                        <div class="qr-info-row">
                            <span>Số tài khoản</span>
                            <strong>{{ $qrRequest->account_number }}</strong>
                        </div>

                        <div class="qr-info-row">
                            <span>Chủ tài khoản</span>
                            <strong>{{ $qrRequest->account_name }}</strong>
                        </div>

                        <div class="qr-info-row">
                            <span>Nội dung chuyển khoản</span>
                            <strong>{{ $qrRequest->reference_code }}</strong>
                        </div>

                    </div>

                    <div class="qr-waiting-status"
                        id="qrWaitingStatus">

                        <span class="qr-spinner"></span>

                        Đang chờ thanh toán...

                    </div>

                @else

                    <div class="qr-waiting-status">
                        Yêu cầu QR cần được đối soát.
                    </div>

                @endif

                <form id="cancelQrForm"
    method="POST"
    action="{{ route('cashier.payment.qr.cancel', $order->id) }}">

    @csrf

    <input type="hidden"
        name="payment_request_id"
        value="{{ $qrRequest->id }}">

</form>

            </div>

        </dialog>

    @elseif($qrEnabled)

        <form method="POST"
            action="{{ route('cashier.payment.qr', $order->id) }}">

            @csrf

            <button type="submit" class="btn">

                Tạo QR thanh toán

            </button>

        </form>

    @else

        <p>Thanh toán QR hiện không khả dụng.</p>

    @endif

</div>
@if(in_array($order->status,['pending','confirmed']) && (float)$order->paid===0.0)
<div class="cashier-card no-print"><h2>Hủy đơn chưa thanh toán</h2>
<form method="POST" action="{{ route('cashier.orders.cancel',$order->id) }}">@csrf<input name="reason" class="cashier-field" placeholder="Lý do hủy toàn đơn" required maxlength="500"><button class="btn secondary" onclick="return confirm('Hủy toàn bộ đơn này?')">Hủy đơn</button></form></div>
@endif
@endif
@else<div class="cashier-card">Chọn đơn hàng bên trái để thanh toán hoặc vào danh sách đơn để xem hóa đơn.</div>@endif
</section></div>
<script>
    let qrPolling = null;
    let qrChecking = false;
    let qrFinished = false;

    function openQrPaymentModal() {

        const modal = document.getElementById('qrPaymentModal');

        if (!modal || qrFinished) return;

        if (!modal.open) {
            modal.showModal();
        }

        startQrPolling();
    }

    function closeQrPaymentModal() {

        if (qrFinished) return;

        stopQrPolling();

        const modal = document.getElementById('qrPaymentModal');

        if (modal?.open) {
            modal.close();
        }
    }

    function startQrPolling() {

        stopQrPolling();

        if (qrFinished) return;

        checkQrPayment();

        qrPolling = setInterval(checkQrPayment, 2000);
    }

    function stopQrPolling() {

        if (qrPolling !== null) {

            clearInterval(qrPolling);

            qrPolling = null;
        }
    }

    async function checkQrPayment() {

        const modal = document.getElementById('qrPaymentModal');

        if (
            !modal?.open ||
            qrChecking ||
            qrFinished ||
            document.hidden
        ) {
            return;
        }

        qrChecking = true;

        try {

            const response = await fetch(
                modal.dataset.statusUrl,
                {
                    method: 'GET',
                    credentials: 'same-origin',
                    cache: 'no-store',

                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if ([401, 403, 419].includes(response.status)) {

                stopQrPolling();

                alert('Phiên làm việc đã hết hạn.');

                window.location.reload();

                return;
            }

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const result = await response.json();

            if (!modal.open || qrFinished) return;

            // Đơn hàng đã thanh toán đầy đủ
            if (result.paid === true) {

                showQrSuccess(result);

                return;
            }

            // QR đã bị hủy hoặc thay thế ở thiết bị khác
            if (
                result.order_status === 'cancelled' ||
                String(result.qr_request_id) !==
                    String(modal.dataset.requestId) ||
                result.qr_status !== 'pending'
            ) {

                qrFinished = true;

                stopQrPolling();

                window.location.replace(
                    modal.dataset.paymentUrl
                );

                return;
            }

        } catch (error) {

            console.warn(
                'Không thể kiểm tra thanh toán:',
                error.message
            );

        } finally {

            qrChecking = false;
        }
    }

    function showQrSuccess(result) {

        if (qrFinished) return;

        qrFinished = true;

        stopQrPolling();

        const modal = document.getElementById('qrPaymentModal');

        if (!modal) return;

        const amount = new Intl.NumberFormat('vi-VN')
            .format(Number(result.paid_amount)) + ' đ';

        // Vô hiệu hóa nút hủy QR và xác nhận thủ công
        modal.querySelectorAll('button, input')
            .forEach(element => {
                element.disabled = true;
            });

        modal.querySelector('.qr-modal-body').innerHTML = `
            <div class="qr-success-content">

                <div class="qr-success-icon">
                    &#10003;
                </div>

                <h2>Thanh toán thành công</h2>

                <div class="qr-success-amount">
                    ${amount}
                </div>

                <p id="qrSuccessOrderCode"></p>

                <p>Đã ghi nhận thanh toán.</p>

                ${result.stock_pending
                    ? `<p class="stock-warning">
                        Đã nhận tiền nhưng chưa thể xuất kho.
                        Vui lòng kiểm tra nguyên liệu.
                       </p>`
                    : ''}

                <p>Đang tự động cập nhật hóa đơn...</p>

            </div>
        `;

        document.getElementById('qrSuccessOrderCode')
            .textContent = result.order_code;

        setTimeout(() => {

            if (modal.open) {
                modal.close();
            }

            window.location.replace(
                modal.dataset.paymentUrl
            );

        }, result.stock_pending ? 3000 : 1500);
    }

    document.addEventListener('DOMContentLoaded', function () {

        const modal = document.getElementById('qrPaymentModal');

        if (!modal) return;

        modal.addEventListener('close', stopQrPolling);

        modal.addEventListener('cancel', function (event) {

            if (qrFinished) {
                event.preventDefault();
            }
        });

        const url = new URL(window.location.href);

        if (url.searchParams.get('open_qr') === '1') {

            openQrPaymentModal();

            url.searchParams.delete('open_qr');

            window.history.replaceState(
                {},
                '',
                url.toString()
            );
        }
    });
</script>
@endsection
