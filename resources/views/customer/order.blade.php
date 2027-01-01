<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mộc Cà Phê · Đặt món tại bàn</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --dark: #1e130c;
            --roast: #3e2723;
            --accent: #c87d32;
            --bg: #faf6f0;
            --latte: #efe6da
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--dark);
            font: 14px 'Plus Jakarta Sans', sans-serif
        }

        button,
        input,
        textarea {
            font: inherit
        }

        button {
            cursor: pointer
        }

        button:disabled {
            opacity: .45;
            cursor: not-allowed
        }

        .serif {
            font-family: 'Playfair Display', serif
        }

        .header {
            background: var(--dark);
            color: #fff7ec;
            padding: 20px max(18px, env(safe-area-inset-left));
            position: sticky;
            top: 0;
            z-index: 10
        }

        .header-inner {
            max-width: 1100px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px
        }

        .brand {
            font-size: 25px;
            font-weight: 700
        }

        .muted {
            opacity: .7;
            font-size: 12px
        }

        .layout {
            max-width: 1100px;
            margin: 22px auto;
            padding: 0 16px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 22px
        }

        .panel {
            background: white;
            border: 1px solid #e9ded0;
            border-radius: 20px;
            padding: 18px;
            box-shadow: 0 4px 18px #1e130c09
        }

        .categories {
            display: flex;
            gap: 8px;
            overflow: auto;
            padding: 4px 0 15px
        }

        .cat {
            border: 1px solid #e5d7c7;
            border-radius: 999px;
            background: white;
            padding: 9px 13px;
            white-space: nowrap
        }

        .cat.active {
            background: var(--dark);
            color: #f9d08b
        }

        .products {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px
        }

        .product {
            border: 1px solid #e9ded0;
            border-radius: 16px;
            padding: 14px;
            background: white;
            text-align: left;
            min-height: 126px
        }

        .product:hover {
            border-color: var(--accent)
        }

        .product h3 {
            font-size: 15px;
            margin: 0 0 7px
        }

        .product p {
            font-size: 12px;
            color: #6e5d51;
            line-height: 1.5;
            margin: 0 0 14px
        }

        .price {
            font-weight: 800;
            color: #aa6321
        }

        .btn {
            background: var(--dark);
            color: #f5bc68;
            border: 0;
            border-radius: 13px;
            padding: 13px 16px;
            font-weight: 800
        }

        .btn.secondary {
            background: var(--latte);
            color: var(--dark)
        }

        .btn.full {
            width: 100%
        }

        .field {
            width: 100%;
            padding: 12px;
            border: 1px solid #d9c9b7;
            border-radius: 12px;
            background: white;
            margin: 6px 0 14px
        }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px
        }

        .small {
            font-size: 12px;
            color: #796657
        }

        .line {
            border-bottom: 1px solid #eee3d6;
            padding: 12px 0
        }

        .chip {
            display: inline-block;
            background: var(--latte);
            border-radius: 10px;
            padding: 7px 10px;
            margin: 4px;
            border: 1px solid transparent
        }

        .chip.on {
            background: var(--dark);
            color: #f7c87c
        }

        .modal {
            position: fixed;
            inset: 0;
            background: #1e130caa;
            z-index: 30;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 12px
        }

        .modal.show {
            display: flex
        }

        .dialog {
            background: var(--bg);
            width: min(550px, 100%);
            max-height: 90dvh;
            overflow: auto;
            border-radius: 22px;
            padding: 20px
        }

        .hidden {
            display: none !important
        }

        .status {
            padding: 12px;
            border-radius: 12px;
            background: #fff4d9;
            color: #65400b;
            margin: 12px 0
        }

        .error {
            color: #b42318;
            font-size: 12px
        }

        .cart-mobile {
            display: none
        }

        .search {
            width: 100%;
            border: 1px solid #dfd0c1;
            border-radius: 13px;
            padding: 12px;
            margin-bottom: 14px
        }

        .note {
            background: #fff7e7;
            border: 1px solid #f1d8a9;
            padding: 12px;
            border-radius: 12px;
            font-size: 12px;
            line-height: 1.6
        }

        #toast {
            position: fixed;
            top: 12px;
            left: 50%;
            transform: translateX(-50%);
            background: #291a10;
            color: white;
            padding: 12px 16px;
            border-radius: 14px;
            z-index: 80;
            display: none;
            max-width: 90vw
        }

        h1,
        h2 {
            margin-top: 0
        }

        h2 {
            font-size: 18px
        }

        .cart-total {
            font-size: 20px;
            font-weight: 800;
            color: var(--accent)
        }

        @media(max-width:760px) {
            .layout {
                display: block;
                margin: 12px auto;
                padding: 0 12px 100px
            }

            .products {
                grid-template-columns: 1fr
            }

            .product {
                min-height: 100px
            }

            .desktop-cart {
                display: none
            }

            .cart-mobile {
                display: block;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: var(--dark);
                padding: 12px 16px calc(12px + env(safe-area-inset-bottom));
                z-index: 15
            }

            .cart-mobile .btn {
                background: var(--accent);
                color: var(--dark)
            }

            .dialog {
                align-self: flex-end;
                max-height: 90dvh;
                border-radius: 24px 24px 0 0
            }

            .modal {
                padding: 0
            }

            .header {
                padding: 15px
            }

            .brand {
                font-size: 21px
            }
        }

        .promotion-tag {
            display: inline-block;
            background: #dc2626;
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .old-price {
            display: block;
            color: #94a3b8;
            text-decoration: line-through;
            font-size: 12px;
        }

        .sale-price {
            color: #dc2626;
            font-size: 16px;
            font-weight: 800;
        }

        .promotion-summary {
            color: #16a34a;
            font-size: 12px;
            margin-top: 6px;
        }

        /* Căn giữa màn hình chào mừng và thanh toán */
        .layout:has(#menuSection.hidden) {
            display: block;
            max-width: 600px;
            margin: 24px auto;
        }

        /* Chỉ hiện giỏ hàng khi khách đang chọn món */
        .layout:has(#menuSection.hidden) .desktop-cart {
            display: none;
        }

        body:has(#menuSection.hidden) #mobileCart {
            display: none !important;
        }

        /* Căn giữa mã QR */
        #customerQrBox img {
            display: block;
            margin: 16px auto;
        }

        @media (max-width: 760px) {
            .layout:has(#menuSection.hidden) {
                margin: 12px auto;
                padding: 0 12px 24px;
            }
        }
        .customer-order-card {
    border: 1px solid #e9ded0;
    border-radius: 16px;
    padding: 16px;
    margin-bottom: 16px;
    background: white;
}

.customer-order-code {
    font-weight: 800;
    overflow-wrap: anywhere;
}

.customer-order-card .status {
    margin: 10px 0;
}

.customer-order-card .status.paid {
    background: #ecfdf5;
    color: #047857;
}

.customer-order-card .status.cancelled {
    background: #fef2f2;
    color: #b91c1c;
}

.customer-qr-box {
    text-align: center;
    margin-top: 15px;
    padding: 16px;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
}

.customer-qr-box img {
    display: block;
    width: 100%;
    max-width: 280px;
    height: auto;
    margin: 16px auto;
}

.customer-qr-box strong {
    overflow-wrap: anywhere;
}

#customerOrdersList {
    display: flex;
    flex-direction: column;
}
.loading-spinner {
    width: 32px;
    height: 32px;
    border: 3px solid #efe6da;
    border-top-color: #79513b;
    border-radius: 50%;
    margin: 0 auto 15px;
    animation: customerSpin 0.8s linear infinite;
}
.layout:has(#orderSection:not(.hidden)) {
    display: block;
    max-width: 1100px;
    margin: 28px auto;
    padding: 0 20px 30px;
}

#orderSection {
    background: transparent;
}

.customer-orders-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 24px;
}

.customer-orders-header h2 {
    font-size: 25px;
    margin: 0 0 5px;
    color: #39271b;
}

.customer-orders-header .btn {
    background: #79513b;
    color: white;
    white-space: nowrap;
}

#customerOrdersList {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    align-items: start;
    gap: 20px;
    margin: 0;
}

.customer-order-card {
    background: #ffffff;
    border: 1px solid #e9e1d6;
    border-radius: 20px;
    padding: 22px;
    margin: 0;
    box-shadow: 0 4px 16px rgba(62, 39, 35, 0.04);
}

.customer-order-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
}

.customer-order-code {
    font-size: 16px;
    font-weight: 800;
    color: #39271b;
    overflow-wrap: anywhere;
}

.customer-order-time {
    color: #8c8177;
    font-size: 12px;
    margin-top: 5px;
}

.order-state {
    display: inline-flex;
    align-items: center;
    padding: 6px 11px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    background: #fff3d7;
    color: #a16207;
}

.order-state.paid {
    background: #ecfdf5;
    color: #047857;
}

.order-state.cancelled {
    background: #fef2f2;
    color: #b91c1c;
}

.order-state.brewing {
    background: #eff6ff;
    color: #1d4ed8;
}

.customer-item {
    padding: 12px 0;
    border-bottom: 1px solid #f1ece6;
}

.customer-item-name {
    font-weight: 700;
    font-size: 14px;
}

.customer-summary {
    display: flex;
    flex-direction: column;
    gap: 9px;
    padding: 16px 0;
    font-size: 13px;
}

.customer-total-box {
    background: #f5efe6;
    padding: 14px;
    border-radius: 12px;
    margin-bottom: 14px;
}

.customer-total-box .cart-total {
    font-size: 23px;
    color: #79513b;
}

.customer-total-box.paid {
    background: #ecfdf5;
}

.customer-total-box.paid .cart-total {
    color: #047857;
}

.customer-order-card .note {
    background: transparent;
    border: none;
    padding: 4px 0;
    color: #84766a;
    font-size: 12px;
    text-align: center;
}

@media (max-width: 768px) {

    .layout:has(#orderSection:not(.hidden)) {
        margin: 16px auto;
        padding: 0 12px 24px;
    }

    #customerOrdersList {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .customer-orders-header h2 {
        font-size: 20px;
    }

    .customer-orders-header .btn {
        font-size: 12px;
        padding: 10px 12px;
    }

    .customer-order-card {
        padding: 16px;
        border-radius: 16px;
    }
}
.customer-order-filters {
    display: flex;
    gap: 5px;
    padding: 5px;
    background: #eee8df;
    border: 1px solid #e7ded2;
    border-radius: 14px;
    width: fit-content;
    margin-bottom: 24px;
}

.order-filter-btn {
    border: none;
    background: transparent;
    padding: 11px 18px;
    border-radius: 10px;
    color: #84766a;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.order-filter-btn:hover {
    color: #79513b;
}

.order-filter-btn.active {
    background: #ffffff;
    color: #79513b;
    font-weight: 800;
    box-shadow: 0 2px 6px rgba(62, 39, 35, 0.07);
}

.customer-orders-empty {
    grid-column: 1 / -1;
    padding: 45px 20px;
    text-align: center;
    color: #9a8b7c;
    background: white;
    border: 1px dashed #e6dbce;
    border-radius: 16px;
}

#customerOrdersList:has(> .customer-order-card:only-child) {
    grid-template-columns: minmax(0, 650px);
    justify-content: center;
}

@media (max-width: 768px) {

    .customer-order-filters {
        width: 100%;
        margin-bottom: 16px;
    }

    .order-filter-btn {
        flex: 1;
        padding: 10px 5px;
        font-size: 11px;
        white-space: normal;
    }
}
@keyframes customerSpin {
    to {
        transform: rotate(360deg);
    }
}
    </style>
</head>

<body>
    <div id="toast" role="alert"></div>
    <header class="header">
        <div class="header-inner">
            <div>
                <div class="brand serif">☕ BDD Cà Phê</div>
            </div>
            <div style="text-align:right"><strong id="table">Bàn</strong>

            </div>
        </div>
    </header>
    <main class="layout">
        <section>
            <div class="panel" id="customerLoading"
     style="text-align:center;padding:40px;">

    <div class="loading-spinner"></div>

    <p class="small">
        ...
    </p>

</div>
            <div class="panel hidden" id="welcome">
                <h2>Chào mừng bạn!</h2>
                <p class="small">Nhập tên để nhân viên dễ phục vụ. Bàn được nhận diện từ mã QR.</p><label>Tên khách
                    hàng</label><input id="customerName" class="field" maxlength="100" placeholder="Ví dụ: Minh Anh"
                    autocomplete="name"><button class="btn full" onclick="begin()">Bắt đầu gọi món</button>
            </div>
            <div id="menuSection" class="hidden">
                <div class="panel" style="margin-bottom:14px">
                    <div class="row">
                        <h2 style="margin:0">Thực đơn</h2><span class="small" id="hello"></span>
                    </div><input id="search" class="search" placeholder="Tìm đồ uống, món ăn..."
                        oninput="renderMenu()" style="margin-top:14px;margin-bottom:0">
                </div>
                <div class="categories" id="categories"></div>
                <div class="products" id="products"></div>
            </div>

           <div class="hidden" id="orderSection">

    <div class="customer-orders-header">

        <div>
            <h2>Đơn hàng của bạn</h2>

            <span class="small"
                  id="customerOrderCount">
            </span>
        </div>

        <button
            class="btn"
            id="customerNewOrder"
            onclick="newOrder()">

            + Gọi thêm món

        </button>

    </div>
<div class="customer-order-filters">

    <button
        id="customerFilterAll"
        class="order-filter-btn active"
        onclick="setCustomerOrderFilter('all')">

        Tất cả

    </button>

    <button
        id="customerFilterUnpaid"
        class="order-filter-btn"
        onclick="setCustomerOrderFilter('unpaid')">

        Chưa thanh toán

    </button>

    <button
        id="customerFilterPaid"
        class="order-filter-btn"
        onclick="setCustomerOrderFilter('paid')">

        Đã thanh toán

    </button>

</div>
    <div id="customerOrdersList"></div>

</div>

    <div id="customerOrdersList"
         style="margin-top:15px;">
    </div>



</div>
        </section>

        <aside class="desktop-cart">

            <div class="panel" style="position:sticky;top:100px">

                <h2>Giỏ hàng</h2>
                <div id="cartDesktop"></div>
                <div class="line">
                    <div class="row">
                        <span>Tạm tính</span>
                        <strong id="customerSubtotalDesktop">0 đ</strong>
                    </div>

                    <div class="row" style="color: #16a34a; margin-top: 8px;">
                        <span>Khuyến mãi</span>
                        <strong id="customerDiscountDesktop">0 đ</strong>
                    </div>

                    <div id="customerPromoDesktop" class="promotion-summary"></div>
                </div>

                <div class="row" style="margin:18px 0"><strong>Tổng cộng</strong>

                    <span class="cart-total"
                        id="totalDesktop">0 ₫</span></div>
                          <button
    id="customerViewOrders"
    class="btn secondary full hidden"
    style="margin-top:12px;"
    onclick="showCustomerOrders()">

    Xem đơn hàng đã đặt

</button>
                        <button class="btn full" onclick="openCart()">Xem giỏ & xác
                    nhận</button>
            </div>
        </aside>
    </main>
    <div id="mobileCart" class="cart-mobile hidden"><button class="btn full row" onclick="openCart()"><span
                id="mobileCount">0 món · Xem giỏ hàng</span><span id="mobileTotal">0 ₫</span></button></div>
    <div class="modal" id="customModal">
        <div class="dialog">
            <div class="row">
                <h2 id="customTitle">Tùy chỉnh món</h2><button class="btn secondary"
                    onclick="closeModal('customModal')">✕</button>
            </div>
            <div id="customBody"></div><label>Ghi chú cho Barista</label>
            <textarea id="itemNote" class="field" rows="2" maxlength="500" placeholder="Ví dụ: ít ngọt..."></textarea>
            <div class="row" style="margin-bottom:14px"><strong>Số lượng</strong>
                <div><button class="chip" onclick="quantity(-1)">−</button><strong id="qty">1</strong><button
                        class="chip" onclick="quantity(1)">+</button></div>
            </div><button class="btn full" onclick="addToCart()">Thêm vào giỏ · <span
                    id="customPrice"></span></button>
        </div>
    </div>
    <div class="modal" id="cartModal">
        <div class="dialog">
            <div class="row">
                <h2>Giỏ hàng của bạn</h2><button class="btn secondary" onclick="closeModal('cartModal')">✕</button>
            </div>
            <div id="cartFull"></div>
            <div class="line">
                <div class="row">
                    <span>Tạm tính</span>
                    <strong id="customerSubtotalFull">0 đ</strong>
                </div>

                <div class="row" style="color: #16a34a; margin-top: 8px;">
                    <span>Khuyến mãi</span>
                    <strong id="customerDiscountFull">0 đ</strong>
                </div>

                <div id="customerPromoFull" class="promotion-summary"></div>
            </div>
            <div class="row" style="margin:20px 0"><strong>Tổng cộng</strong><span class="cart-total"
                    id="totalFull"></span></div>
            <p class="note">Sau khi xác nhận, bạn có thể thanh toán tại quầy
                hoặc chuyển khoản VietQR nếu quán đang hỗ trợ.</p><button id="submitBtn" class="btn full"
                onclick="submitOrder()">Xác nhận đặt món</button>
        </div>
    </div>
    <script>
        window.CUSTOMER_CONFIG = {
            token: @json($token),
            csrf: @json(csrf_token())
        };
    </script>
    <script src="{{ asset('js/order.js') }}"></script>
</body>

</html>
