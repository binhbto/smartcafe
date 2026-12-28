<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="csrf-token" content="{{ csrf_token() }}"><title>Mộc Cà Phê · Đặt món tại bàn</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<style>
:root{--dark:#1e130c;--roast:#3e2723;--accent:#c87d32;--bg:#faf6f0;--latte:#efe6da}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--dark);font:14px 'Plus Jakarta Sans',sans-serif}button,input,textarea{font:inherit}button{cursor:pointer}button:disabled{opacity:.45;cursor:not-allowed}.serif{font-family:'Playfair Display',serif}.header{background:var(--dark);color:#fff7ec;padding:20px max(18px,env(safe-area-inset-left));position:sticky;top:0;z-index:10}.header-inner{max-width:1100px;margin:auto;display:flex;align-items:center;justify-content:space-between;gap:14px}.brand{font-size:25px;font-weight:700}.muted{opacity:.7;font-size:12px}.layout{max-width:1100px;margin:22px auto;padding:0 16px;display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:22px}.panel{background:white;border:1px solid #e9ded0;border-radius:20px;padding:18px;box-shadow:0 4px 18px #1e130c09}.categories{display:flex;gap:8px;overflow:auto;padding:4px 0 15px}.cat{border:1px solid #e5d7c7;border-radius:999px;background:white;padding:9px 13px;white-space:nowrap}.cat.active{background:var(--dark);color:#f9d08b}.products{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.product{border:1px solid #e9ded0;border-radius:16px;padding:14px;background:white;text-align:left;min-height:126px}.product:hover{border-color:var(--accent)}.product h3{font-size:15px;margin:0 0 7px}.product p{font-size:12px;color:#6e5d51;line-height:1.5;margin:0 0 14px}.price{font-weight:800;color:#aa6321}.btn{background:var(--dark);color:#f5bc68;border:0;border-radius:13px;padding:13px 16px;font-weight:800}.btn.secondary{background:var(--latte);color:var(--dark)}.btn.full{width:100%}.field{width:100%;padding:12px;border:1px solid #d9c9b7;border-radius:12px;background:white;margin:6px 0 14px}.row{display:flex;align-items:center;justify-content:space-between;gap:10px}.small{font-size:12px;color:#796657}.line{border-bottom:1px solid #eee3d6;padding:12px 0}.chip{display:inline-block;background:var(--latte);border-radius:10px;padding:7px 10px;margin:4px;border:1px solid transparent}.chip.on{background:var(--dark);color:#f7c87c}.modal{position:fixed;inset:0;background:#1e130caa;z-index:30;display:none;align-items:center;justify-content:center;padding:12px}.modal.show{display:flex}.dialog{background:var(--bg);width:min(550px,100%);max-height:90dvh;overflow:auto;border-radius:22px;padding:20px}.hidden{display:none!important}.status{padding:12px;border-radius:12px;background:#fff4d9;color:#65400b;margin:12px 0}.error{color:#b42318;font-size:12px}.cart-mobile{display:none}.search{width:100%;border:1px solid #dfd0c1;border-radius:13px;padding:12px;margin-bottom:14px}.note{background:#fff7e7;border:1px solid #f1d8a9;padding:12px;border-radius:12px;font-size:12px;line-height:1.6}#toast{position:fixed;top:12px;left:50%;transform:translateX(-50%);background:#291a10;color:white;padding:12px 16px;border-radius:14px;z-index:80;display:none;max-width:90vw}h1,h2{margin-top:0}h2{font-size:18px}.cart-total{font-size:20px;font-weight:800;color:var(--accent)}@media(max-width:760px){.layout{display:block;margin:12px auto;padding:0 12px 100px}.products{grid-template-columns:1fr}.product{min-height:100px}.desktop-cart{display:none}.cart-mobile{display:block;position:fixed;bottom:0;left:0;right:0;background:var(--dark);padding:12px 16px calc(12px + env(safe-area-inset-bottom));z-index:15}.cart-mobile .btn{background:var(--accent);color:var(--dark)}.dialog{align-self:flex-end;max-height:90dvh;border-radius:24px 24px 0 0}.modal{padding:0}.header{padding:15px}.brand{font-size:21px}}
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
</style></head><body>
<div id="toast" role="alert"></div><header class="header"><div class="header-inner"><div><div class="brand serif">☕ Mộc Cà Phê</div></div><div style="text-align:right"><strong id="table">Bàn</strong><div class="muted">Đặt món không cần đăng nhập</div></div></div></header>
<main class="layout"><section><div class="panel" id="welcome"><h2>Chào mừng bạn!</h2><p class="small">Nhập tên để nhân viên dễ phục vụ. Bàn được nhận diện từ mã QR.</p><label>Tên khách hàng</label><input id="customerName" class="field" maxlength="100" placeholder="Ví dụ: Minh Anh" autocomplete="name"><button class="btn full" onclick="begin()">Bắt đầu gọi món</button></div>
<div id="menuSection" class="hidden"><div class="panel" style="margin-bottom:14px"><div class="row"><h2 style="margin:0">Thực đơn</h2><span class="small" id="hello"></span></div><input id="search" class="search" placeholder="Tìm đồ uống, món ăn..." oninput="renderMenu()" style="margin-top:14px;margin-bottom:0"></div><div class="categories" id="categories"></div><div class="products" id="products"></div></div>
<div class="panel hidden" id="orderSection"><h2>Đơn hàng đã ghi nhận</h2><div class="status" id="orderStatus">Đang chờ thanh toán</div><div id="orderInfo"></div><p class="note">Thanh toán trực tuyến chưa được tích hợp. Đơn này chưa được coi là đã thanh toán và chưa tự động chuyển đến Barista. Vui lòng liên hệ thu ngân để thanh toán.</p><button class="btn secondary full" onclick="newOrder()">Đặt thêm đơn mới tại bàn</button></div></section>
<aside class="desktop-cart"><div class="panel" style="position:sticky;top:100px"><h2>Giỏ hàng</h2><div id="cartDesktop"></div><div class="line">
    <div class="row">
        <span>Tạm tính</span>
        <strong id="customerSubtotalDesktop">0 đ</strong>
    </div>

    <div class="row" style="color: #16a34a; margin-top: 8px;">
        <span>Khuyến mãi</span>
        <strong id="customerDiscountDesktop">0 đ</strong>
    </div>

    <div id="customerPromoDesktop"
         class="promotion-summary"></div>
</div><div class="row" style="margin:18px 0"><strong>Tổng cộng</strong><span class="cart-total" id="totalDesktop">0 ₫</span></div><button class="btn full" onclick="openCart()">Xem giỏ & xác nhận</button></div></aside></main>
<div id="mobileCart" class="cart-mobile hidden"><button class="btn full row" onclick="openCart()"><span id="mobileCount">0 món · Xem giỏ hàng</span><span id="mobileTotal">0 ₫</span></button></div>
<div class="modal" id="customModal"><div class="dialog"><div class="row"><h2 id="customTitle">Tùy chỉnh món</h2><button class="btn secondary" onclick="closeModal('customModal')">✕</button></div><div id="customBody"></div><label>Ghi chú cho Barista</label><textarea id="itemNote" class="field" rows="2" maxlength="500" placeholder="Ví dụ: ít ngọt..."></textarea><div class="row" style="margin-bottom:14px"><strong>Số lượng</strong><div><button class="chip" onclick="quantity(-1)">−</button><strong id="qty">1</strong><button class="chip" onclick="quantity(1)">+</button></div></div><button class="btn full" onclick="addToCart()">Thêm vào giỏ · <span id="customPrice"></span></button></div></div>
<div class="modal" id="cartModal"><div class="dialog"><div class="row"><h2>Giỏ hàng của bạn</h2><button class="btn secondary" onclick="closeModal('cartModal')">✕</button></div><div id="cartFull"></div><div class="line">
    <div class="row">
        <span>Tạm tính</span>
        <strong id="customerSubtotalFull">0 đ</strong>
    </div>

    <div class="row" style="color: #16a34a; margin-top: 8px;">
        <span>Khuyến mãi</span>
        <strong id="customerDiscountFull">0 đ</strong>
    </div>

    <div id="customerPromoFull"
         class="promotion-summary"></div>
</div><div class="row" style="margin:20px 0"><strong>Tổng cộng</strong><span class="cart-total" id="totalFull"></span></div><p class="note">Sau khi xác nhận, đơn sẽ được lưu và khóa chỉnh sửa. Chưa triển khai thanh toán.</p><button id="submitBtn" class="btn full" onclick="submitOrder()">Xác nhận đặt món</button></div></div>
<script>window.CUSTOMER_CONFIG={token:@json($token),csrf:@json(csrf_token())};</script><script src="{{ asset('js/order.js') }}"></script></body></html>
