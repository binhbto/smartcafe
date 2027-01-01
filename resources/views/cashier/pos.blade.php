@extends('layouts.cashier')
@section('title', 'Bán hàng POS tại quầy')

@section('content')
@if($editing)<div class="cashier-card">Thêm món vào đơn {{ $editing->order_code }} · Chỉ lưu món mới, chưa thu tiền.</div>@endif
<!-- CSS Riêng cho POS Quầy -->
<style>
@verbatim
.pos-container {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 390px;
    gap: 20px;
    align-items: start;
}
.pos-card-product {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    cursor: pointer;
    transition: all 0.18s ease;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
}
.pos-card-product:hover {
    border-color: #bfa094;
    box-shadow: 0 6px 18px rgba(90, 60, 50, 0.08);
    transform: translateY(-2px);
}
.pos-table-chip {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #475569;
    transition: all 0.15s ease;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.pos-table-chip:hover {
    border-color: var(--coffee);
    color: var(--coffee);
}
.pos-table-chip.active {
    background: var(--coffee) !important;
    color: #fff !important;
    border-color: var(--coffee) !important;
}
.pos-table-chip.occupied {
    background: #fef2f2;
    border-color: #fca5a5;
    color: #b91c1c;
}
.pos-table-chip.occupied.active {
    background: #dc2626 !important;
    color: #fff !important;
    border-color: #dc2626 !important;
}
.pos-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(3px);
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
}
.pos-modal-box {
    background: #fff;
    border-radius: 18px;
    width: 100%;
    max-width: 500px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 24px;
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.3);
    position: relative;
    animation: posFadeIn 0.15s ease-out;
}
@keyframes posFadeIn {
    from { opacity: 0; transform: scale(0.96) translateY(-8px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
@media (max-width: 950px) {
    .pos-container { grid-template-columns: 1fr; }
}
@endverbatim
</style>

<div class="page-heading" style="margin-bottom: 16px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0 0 4px;">Quầy bán hàng POS</h1>
        <p style="margin: 0; color: #64748b; font-size: 13px;">Chọn món nhanh, phân bàn/mang đi, gửi quầy Bar và thanh toán in hóa đơn</p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('cashier.orders') }}" class="btn secondary small">☷ Danh sách đơn</a>
        <a href="{{ route('cashier.payment') }}" class="btn secondary small">▣ Quầy thu tiền</a>
    </div>
</div>

<div class="pos-container">

    <!-- ================= CỘT TRÁI: CHỌN BÀN, TÌM MÓN & LƯỚI SẢN PHẨM ================= -->
    <div>
        <!-- 1. Thanh chọn bàn / Mang đi trực quan (1 click) -->
        <div class="card card-pad" style="padding: 14px 16px; margin-bottom: 14px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <span style="font-size: 12px; font-weight: 800; color: #334155; text-transform: uppercase; letter-spacing: 0.5px;">
                    📍 Chọn vị trí phục vụ:
                </span>
                <span id="selectedLocationText" style="font-size: 12px; font-weight: 800; color: #16a34a; background: #dcfce7; padding: 2px 10px; border-radius: 12px;">
                    🛍 Mang đi (Takeaway)
                </span>
            </div>

            <!-- Các nút bấm chọn bàn dạng chip nhanh -->
            <div style="display: flex; gap: 6px; flex-wrap: wrap;" id="tableChipContainer">
                <button type="button" class="pos-table-chip active" id="chipTakeaway" onclick="selectTable(null, 'Mang đi')">
                    🛍 Mang đi
                </button>
                @foreach($tables as $tbl)
                    <button type="button"
                            class="pos-table-chip {{ $tbl->status === 'occupied' ? 'occupied' : '' }}"
                            id="chipTable_{{ $tbl->id }}"
                            onclick="selectTable({{ $tbl->id }}, this.textContent.trim())" @disabled($editing)>
                        {{ $tbl->table_number }}
                        @if($tbl->status === 'occupied')
                            <small style="font-size: 9px; opacity: 0.8;">(Có khách)</small>
                        @endif
                    </button>
                @endforeach
            </div>

            <!-- Tìm kiếm tên món -->
            <div style="margin-top: 14px; display: flex; gap: 8px;">
                <input type="text" id="posSearchInput" class="search" style="flex: 1; padding: 10px 14px; font-size: 13px;" placeholder="⌕ Tìm tên cà phê, trà, trà sữa, bánh..." oninput="handleSearch()">
                <button type="button" class="btn secondary small" onclick="clearSearch()">Xóa</button>
            </div>
        </div>

        <!-- 2. Bộ lọc danh mục -->
        <div class="filters mb" style="margin-bottom: 14px; overflow-x: auto; white-space: nowrap; padding-bottom: 4px;">
            <button type="button" class="filter-chip active" id="catChip_all" onclick="filterCategory('all')">
                Tất cả ({{ $products->count() }})
            </button>
            @foreach($categories as $cat)
                <button type="button" class="filter-chip" id="catChip_{{ $cat->id }}" onclick="filterCategory({{ $cat->id }})">
                    {{ $cat->name }} ({{ $products->where('category_id', $cat->id)->count() }})
                </button>
            @endforeach
        </div>

        <!-- 3. Lưới sản phẩm -->
        <div class="product-grid" id="posProductGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 14px;">
            @forelse($products as $prod)
                @php
                    $firstVariant = $prod->variants->first();
                    $minPrice = $firstVariant ? (float)$prod->base_price + (float)$firstVariant->extra_price : (float)$prod->base_price;
                    $hasOptions = $prod->variants->count() > 1 || $prod->optionGroups->count() > 0;

                    $emoji = '☕';
                    $lower = mb_strtolower($prod->name);
                    if (str_contains($lower, 'trà sữa')) $emoji = '🧋';
                    elseif (str_contains($lower, 'trà')) $emoji = '🍵';
                    elseif (str_contains($lower, 'đá xay') || str_contains($lower, 'sinh tố')) $emoji = '🥤';
                    elseif (str_contains($lower, 'bánh') || str_contains($lower, 'croissant')) $emoji = '🥐';
                    elseif (str_contains($lower, 'nước ép')) $emoji = '🍹';
                    elseif (str_contains($lower, 'sữa') || str_contains($lower, 'latte') || str_contains($lower, 'bạc xỉu')) $emoji = '🥛';
                @endphp

                <div class="pos-card-product"
                     id="prodCard_{{ $prod->id }}"
                     data-id="{{ $prod->id }}"
                     data-cat="{{ $prod->category_id }}"
                     data-name="{{ mb_strtolower($prod->name) }}"
                     onclick="handleProductClick({{ $prod->id }})">

                 <div>

    <!-- Hình ảnh sản phẩm -->
    <div style="height: 150px;
                position: relative;
                background: #f8fafc;
                border-radius: 10px;
                overflow: hidden;
                margin-bottom: 8px;
                display: flex;
                align-items: center;
                justify-content: center;">

        @if(!empty($prod->image))

            <img src="{{ asset($prod->image) }}"
                 alt="{{ $prod->name }}"
                 loading="lazy"
                 style="width: 100%;
                        height: 100%;
                        object-fit: cover;"
                 onerror="this.style.display='none';
                          this.nextElementSibling.style.display='block';">

            <span style="display: none; font-size: 38px;">
                {{ $emoji }}
            </span>

        @else

            <span style="font-size: 38px;">
                {{ $emoji }}
            </span>

        @endif

        <!-- Nhãn khuyến mãi nằm đè trên ảnh -->
        @if(!empty($prod->promotion['promotion_id']))

            <div style="position: absolute;
                        top: 8px;
                        left: 8px;
                        z-index: 2;
                        background: #dc2626;
                        color: white;
                        padding: 4px 8px;
                        border-radius: 6px;
                        font-size: 11px;
                        font-weight: 800;
                        white-space: nowrap;">

                @if($minPrice >= ($prod->promotion['min_order_amount'] ?? 0))

                    -{{ number_format(
                        $prod->promotion['discount_amount'],
                        0, ',', '.'
                    ) }}đ

                @else

                    Khuyến mãi

                @endif

            </div>

        @endif

    </div>

    <!-- Tên sản phẩm -->
    <h4 style="font-size: 14px;
               font-weight: 800;
               color: #0f172a;
               margin: 0 0 4px;
               line-height: 1.3;">

        {{ $prod->name }}

    </h4>

    <!-- Danh mục -->
    <span class="subtle"
          style="font-size: 11px;
                 display: block;
                 margin-bottom: 8px;">

        {{ $prod->category->name ?? 'Đồ uống' }}

    </span>

</div>

<!-- Giá bán và nút thêm sản phẩm -->
<div style="border-top: 1px dashed #e2e8f0;
            padding-top: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;">

    <div>

        @if(!empty($prod->promotion['promotion_id']) &&
            $minPrice >= ($prod->promotion['min_order_amount'] ?? 0))

            <!-- Giá gốc -->
            <div style="font-size: 11px;
                        color: #94a3b8;
                        text-decoration: line-through;">

                {{ number_format($minPrice, 0, ',', '.') }} đ

            </div>

            <!-- Giá ưu đãi -->
            <div style="font-size: 15px;
                        font-weight: 800;
                        color: #dc2626;"
                 title="Giá ưu đãi dự kiến cho một sản phẩm">

                {{ number_format(
                    $prod->promotion['total_amount'],
                    0, ',', '.'
                ) }} đ

            </div>

        @else

            <span style="font-size: 14px;
                         font-weight: 800;
                         color: var(--coffee);">

                {{ number_format($minPrice, 0, ',', '.') }} đ

            </span>

        @endif

    </div>

    <!-- Nút thêm -->
    <button type="button"
            style="border: 1px solid #bbf7d0;
                   background: #f0fdf4;
                   color: #15803d;
                   font-size: 11px;
                   font-weight: 700;
                   padding: 6px 10px;
                   border-radius: 6px;
                   cursor: pointer;
                   white-space: nowrap;
                   flex-shrink: 0;"
            onclick="quickAddToCart(event, {{ $prod->id }})"
            title="Thêm nhanh vào giỏ">

        + Thêm

    </button>

</div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; padding: 40px; text-align: center; color: #94a3b8; background: white; border-radius: 14px;">
                    Chưa có món nào đang mở bán.
                </div>
            @endforelse
        </div>
    </div>

    <!-- ================= CỘT PHẢI: GIỎ HÀNG / HÓA ĐƠN ================= -->
    <div style="position: sticky; top: 16px;">
        <div class="card" style="border: 2px solid #e2e8f0; border-radius: 16px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.06); overflow: hidden;">
            <!-- Header giỏ hàng -->
            <div style="padding: 14px 18px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 2px;">🧾 Hóa đơn bán hàng</h2>
                    <span id="cartHeaderBadge" style="font-size: 11px; font-weight: 700; color: #92400e; background: #fef3c7; padding: 2px 8px; border-radius: 10px;">
                        🛍 Mang đi
                    </span>
                </div>
                <button type="button" class="btn small secondary" onclick="clearCart()" title="Xóa toàn bộ món trong giỏ">
                    Xóa giỏ
                </button>
            </div>

            <div class="card-pad" style="padding: 16px;">
                <!-- Danh sách món đã chọn -->
                <div id="posCartItemList" style="max-height: 320px; overflow-y: auto; padding-right: 4px; min-height: 120px;">
                    <!-- Render bằng JS -->
                </div>

                <!-- Ghi chú chung của đơn hàng -->
                <div style="margin-top: 14px;">
                    <input type="text" id="posOrderNote" class="search" style="width: 100%; font-size: 12px; padding: 8px 12px;" placeholder="★ Ghi chú đơn (ví dụ: giao cùng lúc, ít ngọt...)">
                </div>

                <!-- Bảng tổng hợp tiền -->
                <div style="border-top: 2px dashed #e2e8f0; margin-top: 14px; padding-top: 12px;">
                    <div style="display: flex; justify-content: space-between; font-size: 13px; color: #64748b; margin-bottom: 6px;">
                        <span>Số lượng món:</span>
                        <strong id="cartTotalQty" style="color: #0f172a;">0 món</strong>
                    </div>
                    <div style="display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 8px;">

    <span>Tạm tính:</span>
    <strong id="cartSubtotal">0 đ</strong>

</div>

<div style="display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #16a34a;
            margin-bottom: 8px;">

    <span>Khuyến mãi:</span>
    <strong id="cartDiscount">0 đ</strong>

</div>

<div id="cartPromotionName"
     style="color: #16a34a;
            font-size: 12px;
            margin-bottom: 8px;">
</div>
                    <div style="display: flex; justify-content: space-between; align-items: baseline;">
                        <span style="font-size: 14px; font-weight: 800; color: #0f172a;">TỔNG THANH TOÁN:</span>
                        <strong id="cartTotalAmount" style="font-size: 20px; font-weight: 900; color: var(--coffee);">0 đ</strong>
                    </div>
                </div>

                <!-- 2 Nút thao tác chính -->
                <div style="display: grid; gap: 8px; margin-top: 16px;">
                    <!-- Nút 1: Lưu đơn (Khách ngồi uống trả tiền sau) -->
                    <button type="button" id="btnSendBarista" class="btn secondary" style="width: 100%; padding: 12px; font-size: 13px; font-weight: 700; border-color: #3b82f6; color: #1d4ed8; background: #eff6ff;" onclick="submitOrder('send_barista')">
                        ▶ Lưu đơn (Trả sau)
                    </button>

                    <!-- Nút 2: Thanh toán ngay tại quầy -->
                    <button type="button" id="btnPayNow" class="btn" style="width: 100%; padding: 13px; font-size: 14px; font-weight: 800; background: #16a34a;" onclick="openPaymentModal()">
                        💳 Thanh toán ngay & In bill
                    </button>
                </div>
            </div>
        </div>

        <!-- 5 đơn mới nhất trong ngày để xem nhanh -->
        @if($recentOrders->isNotEmpty())
            <div style="margin-top: 14px; background: white; border: 1px solid #e2e8f0; border-radius: 14px; padding: 12px 16px;">
                <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">
                    ⏱ Đơn vừa tạo trong ca:
                </span>
                <div style="display: grid; gap: 6px; font-size: 11px;">
                    @foreach($recentOrders as $ro)
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #f1f5f9; padding-bottom: 4px;">
                            <span>
                                <b>#{{ $ro->order_code }}</b>
                                ({{ $ro->table_number ? 'Bàn ' . $ro->table_number : 'Mang đi' }})
                            </span>
                            <span style="font-weight: 700; color: var(--coffee);">
                                {{ number_format($ro->total_amount, 0, ',', '.') }} đ
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

</div>

<!-- ================= MODAL 1: TÙY CHỌN SIZE & TOPPING ================= -->
<div id="modalCustomize" class="pos-modal-overlay">
    <div class="pos-modal-box">
        <button type="button" onclick="closeModal('modalCustomize')" style="position: absolute; top: 16px; right: 16px; background: #f1f5f9; border: none; width: 32px; height: 32px; border-radius: 50%; font-size: 16px; cursor: pointer; color: #64748b;">✕</button>

        <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px;">
            <div id="modalProdEmoji" style="font-size: 38px; background: #f8fafc; width: 56px; height: 56px; border-radius: 12px; display: grid; place-items: center;">☕</div>
            <div>
                <h3 id="modalProdName" style="margin: 0 0 4px; font-size: 17px; font-weight: 800; color: #0f172a;">Tên món</h3>
                <span id="modalProdCategory" class="subtle" style="font-size: 12px;">Danh mục</span>
            </div>
        </div>

        <form id="formCustomize" onsubmit="event.preventDefault(); addCustomItemToCart();">
            <!-- 1. Chọn Size -->
            <div style="margin-bottom: 16px;">
                <label style="font-size: 13px; font-weight: 700; color: #334155; display: block; margin-bottom: 8px;">
                    1. Chọn Kích thước (Size):
                </label>
                <div id="modalVariantContainer" style="display: grid; gap: 8px;">
                    <!-- Render bằng JS -->
                </div>
            </div>

            <!-- 2. Nhóm tùy chọn (Đường, Đá, Topping...) -->
            <div id="modalOptionContainer" style="margin-bottom: 16px;">
                <!-- Render bằng JS -->
            </div>

            <!-- 3. Ghi chú món -->
            <div style="margin-bottom: 20px;">
                <label for="modalItemNote" style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                    Ghi chú riêng cho món này:
                </label>
                <input type="text" id="modalItemNote" class="search" style="width: 100%; font-size: 13px;" placeholder="Ví dụ: ít ngọt, nhiều sữa, không đá...">
            </div>

            <!-- Footer: Số lượng & Nút Thêm -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <button type="button" class="btn secondary small" style="width: 32px; height: 32px; font-weight: 800; font-size: 16px; padding: 0;" onclick="adjustModalQty(-1)">−</button>
                    <span id="modalQtyDisplay" style="font-size: 16px; font-weight: 800; min-width: 24px; text-align: center;">1</span>
                    <button type="button" class="btn secondary small" style="width: 32px; height: 32px; font-weight: 800; font-size: 16px; padding: 0;" onclick="adjustModalQty(1)">＋</button>
                </div>

                <button type="submit" class="btn" style="padding: 12px 20px; font-size: 14px; font-weight: 800; border-radius: 10px;">
                    Thêm vào đơn · <span id="modalPricePreview">0 đ</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL 2: THANH TOÁN TỨC THỜI ================= -->
<div id="modalPayment" class="pos-modal-overlay">
    <div class="pos-modal-box">
        <button type="button" onclick="closeModal('modalPayment')" style="position: absolute; top: 16px; right: 16px; background: #f1f5f9; border: none; width: 32px; height: 32px; border-radius: 50%; font-size: 16px; cursor: pointer; color: #64748b;">✕</button>

        <h3 style="margin: 0 0 4px; font-size: 18px; font-weight: 800; color: #0f172a;">💳 Thanh toán hóa đơn</h3>
        <p style="margin: 0 0 16px; font-size: 13px; color: #64748b;">
            Tổng số tiền: <strong id="payModalAmount" style="font-size: 18px; color: var(--coffee); font-weight: 900;">0 đ</strong>
        </p>

        <!-- Tab chọn hình thức thanh toán -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 18px;">
            <button type="button" id="tabPayCash" class="filter-chip active" style="text-align: center; padding: 12px; font-weight: 800;" onclick="switchPayTab('cash')">
                💵 Tiền mặt
            </button>
            <button type="button"
    id="tabPayQR"
    class="filter-chip"
    style="display: none;
           text-align: center;
           padding: 12px;
           font-weight: 800;"
    onclick="switchPayTab('vietqr')">

    📱 VietQR

</button>
        </div>

        <!-- Khung 1: Tiền mặt -->
        <div id="payContentCash">
            <div class="form-field" style="margin-bottom: 12px;">
                <label for="posCashInput" style="font-weight: 700; color: #1e293b;">Số tiền khách đưa (VNĐ):</label>
                <input type="number" id="posCashInput" class="search" style="font-size: 18px; font-weight: 800; color: var(--coffee); padding: 12px; width: 100%;" oninput="calculateChange()">
            </div>

            <!-- Gợi ý tiền nhanh -->
            <div id="posDenomWrapper" style="display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 16px;"></div>

            <!-- Tiền thừa -->
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 14px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: baseline;">
                <span style="font-size: 13px; font-weight: 700; color: #166534;">Tiền thừa thối lại:</span>
                <span id="posChangeText" style="font-size: 20px; font-weight: 900; color: #15803d;">0 đ</span>
            </div>

            <button type="button" id="btnConfirmPayCash" class="btn" style="width: 100%; padding: 14px; font-size: 14px; border-radius: 10px;" onclick="submitOrder('pay_now', 'cash')">
                ✓ Xác nhận đã thu tiền & In hóa đơn
            </button>
        </div>

        <!-- Khung 2: VietQR -->
        <div id="payContentQR" style="display: none; text-align: center;">
            <div style="background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 14px; padding: 12px; display: inline-block; margin-bottom: 12px;">
                Mã QR xuất hiện ở bước thanh toán.
            </div>
            <p style="font-size: 12px; color: #475569; margin: 0 0 16px;">
                Mã VietQR được tạo sau khi lưu đơn để nội dung chuyển khoản khớp chính xác.
            </p>
            <button type="button" class="btn" style="width: 100%; padding: 14px; font-size: 14px; border-radius: 10px; background: #15803d;" onclick="submitOrder('pay_now', 'vietqr')">
                Tạo đơn & mở mã VietQR
            </button>
        </div>
    </div>
</div>

<!-- ================= MODAL 3: IN HÓA ĐƠN NHIỆT KHỔ 80MM ================= -->
<div id="modalReceipt" class="pos-modal-overlay">
    <div class="pos-modal-box" style="max-width: 380px;">
        <div id="receiptPrintArea" style="font-family: 'Courier New', Courier, monospace; color: #000; font-size: 12px; line-height: 1.4;">
            <div style="text-align: center; margin-bottom: 10px;">
                <h2 style="font-size: 18px; margin: 0 0 2px; font-weight: 900; font-family: sans-serif;">SMARTCAFE POS</h2>
                <p style="margin: 0; font-size: 11px;">Hệ thống Quản lý Quán Cafe</p>
                <div style="border-top: 1px dashed #000; margin: 8px 0;"></div>
                <h3 style="font-size: 14px; margin: 0 0 2px; font-weight: 800;">PHIẾU THANH TOÁN</h3>
                <p style="margin: 0; font-size: 11px;" id="billCode">#DH-XXXXXX</p>
            </div>

            <div style="margin-bottom: 8px; font-size: 11px;">
                <div>Ngày: <span id="billDate">--/--/----</span></div>
                <div>Thu ngân: <span>{{ Auth::user()->name ?? 'Thu ngân' }}</span></div>
                <div>Vị trí: <strong id="billTarget">Mang đi</strong></div>
            </div>

            <div style="border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 6px 0; margin-bottom: 8px;">
                <div style="display: flex; justify-content: space-between; font-weight: bold; margin-bottom: 4px;">
                    <span>Tên món</span>
                    <span>T.Tiền</span>
                </div>
                <div id="billItemList"></div>
            </div>

            <div style="margin-bottom: 12px; font-size: 12px;">
                <div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 900; margin-bottom: 4px;">
                    <span>TỔNG CỘNG:</span>
                    <span id="billTotalAmount">0 đ</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Hình thức:</span>
                    <span id="billPayMethod">Tiền mặt</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Khách đưa:</span>
                    <span id="billCashGiven">0 đ</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Tiền thối:</span>
                    <span id="billChange">0 đ</span>
                </div>
            </div>

            <div style="border-top: 1px dashed #000; padding-top: 8px; text-align: center; font-size: 11px;">
                <p style="margin: 0 0 4px; font-weight: bold;">CẢM ƠN QUÝ KHÁCH & HẸN GẶP LẠI!</p>
                <p style="margin: 0; font-size: 9px; color: #555;"></p>
            </div>
        </div>

        <div style="display: flex; gap: 8px; margin-top: 16px;">
            <button type="button" class="btn" style="flex: 1; padding: 12px; font-size: 13px;" onclick="printReceipt()">
                🖨 In Bill (80mm)
            </button>
            <button type="button" class="btn secondary" style="flex: 1; padding: 12px; font-size: 13px;" onclick="closeModal('modalReceipt'); window.location.reload();">
                + Đơn mới
            </button>
        </div>
    </div>
</div>

<!-- ================= DỮ LIỆU SẢN PHẨM & LOGIC JAVASCRIPT ================= -->
<script>
    window.posProducts = {{ Illuminate\Support\Js::from($products) }};
    window.posTables = {{ Illuminate\Support\Js::from($tables) }};
    window.posEditing = {{ Illuminate\Support\Js::from($editing ? ['id'=>$editing->id,'table_id'=>$editing->table_id] : null) }};
    window.posStoreUrl = "{{ route('cashier.pos.store') }}";
    window.posPaymentSettingsUrl =
    "{{ route('cashier.payment.settings') }}";
    window.posQuoteUrl = "{{ route('cashier.pos.quote') }}";
</script>
<script src="{{ asset('js/cashier-pos.js') }}?v={{ time() }}"></script>
@endsection
