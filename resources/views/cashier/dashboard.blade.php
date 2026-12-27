<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Mộc Cà Phê POS · Thu ngân</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script><script src="https://unpkg.com/lucide@latest"></script>
<script>tailwind.config={theme:{extend:{fontFamily:{sans:['Plus Jakarta Sans','sans-serif'],serif:['Playfair Display','serif']},colors:{espresso:'#2C1A12',roast:'#4A2E20',caramel:'#C87D4B',cream:'#FAF6F2',latte:'#EFE6DD'}}}}</script>
<style>.scroll::-webkit-scrollbar{width:5px;height:5px}.scroll::-webkit-scrollbar-thumb{background:#d5c2b2;border-radius:8px}.selected{border-color:#C87D4B!important;background:#fff6ee!important}</style>
</head>
<body class="bg-cream text-espresso font-sans h-screen flex flex-col overflow-hidden">
<header class="h-14 shrink-0 bg-espresso text-cream flex items-center justify-between px-4 gap-3">
  <div class="flex items-center gap-2"><div class="rounded-xl bg-caramel p-2 text-espresso"><i data-lucide="coffee" class="w-5 h-5"></i></div><strong class="font-serif text-lg">Mộc Cà Phê POS</strong></div>
  <div class="flex gap-2 text-xs font-bold"><a class="bg-caramel text-espresso px-3 py-2 rounded-lg" href="{{ route('cashier.pos') }}">POS mới</a><a class="bg-roast px-3 py-2 rounded-lg" href="{{ route('cashier.orders') }}">Đơn hàng</a><a class="bg-roast px-3 py-2 rounded-lg" href="{{ route('cashier.payment') }}">VietQR</a><button id="tab-menu" class="bg-caramel text-espresso px-3 py-2 rounded-lg">Thực đơn</button><button id="tab-invoices" class="bg-roast px-3 py-2 rounded-lg">Hóa đơn</button><button id="tab-tables" class="bg-roast px-3 py-2 rounded-lg">Sơ đồ bàn</button></div>
  <div class="text-xs text-latte hidden sm:block">Thu ngân · Dữ liệu trực tiếp</div>
<form method="POST" action="{{ route('logout') }}" class="shrink-0">@csrf<button title="Đăng xuất" type="submit" class="text-xs font-bold bg-roast px-2 py-2 rounded-lg">Đăng xuất</button></form></header>
<main class="flex-1 grid grid-cols-1 lg:grid-cols-12 min-h-0 overflow-y-auto lg:overflow-hidden">
<section class="lg:col-span-6 flex flex-col min-h-0 border-r border-roast/10">
  <div id="menu-panel" class="flex flex-col min-h-0 h-full">
    <div class="p-3 bg-white border-b border-roast/10 space-y-2"><input id="search" class="w-full border rounded-xl px-4 py-2 text-sm bg-cream" placeholder="Tìm tên món..."><div id="categories" class="flex gap-2 overflow-x-auto pb-1"></div></div>
    <div id="products" class="scroll overflow-y-auto p-3 grid grid-cols-2 sm:grid-cols-3 gap-3 content-start"></div>
  </div>
  <div id="tables-panel" class="hidden flex-col min-h-0 h-full"><div class="p-4 bg-white border-b font-bold">Sơ đồ bàn · chọn bàn để xem các hóa đơn</div><div id="tables" class="scroll overflow-y-auto p-3 grid grid-cols-2 sm:grid-cols-3 gap-3 content-start"></div></div>
</section>
<section class="lg:col-span-6 bg-white flex flex-col min-h-0">
  <div class="px-3 py-2 bg-latte/70 border-b border-roast/10 space-y-1 shrink-0">
    <div class="flex items-center justify-between gap-2"><div><div class="text-xs text-roast/70">Bàn đang phục vụ</div><strong id="table-label" class="text-lg">Chưa chọn bàn</strong></div><button id="choose-table" class="bg-espresso text-white text-xs rounded-xl px-4 py-2 font-bold">Chọn bàn</button></div>
    <div id="order-chips" class="flex gap-2 overflow-x-auto py-1"></div>
    <div id="order-label" class="text-xs text-roast/70">Món đã chọn được lưu và gửi Barista khi thanh toán.</div>
  </div>
  <div class="scroll flex-1 min-h-0 overflow-y-auto px-3 py-3 space-y-3">
    <div class="flex justify-between items-center"><h2 class="font-bold">Món trong hóa đơn</h2><span id="order-status" class="text-xs bg-cream rounded-lg px-2 py-1">Chưa có hóa đơn</span></div>
    <div id="saved-items" class="space-y-2 text-sm text-roast/70 min-h-[200px]">Chưa có món.</div>
    <details id="new-order-details" class="bg-cream rounded-xl p-2"><summary class="cursor-pointer text-xs font-bold">Tạo hóa đơn mới · thông tin khách</summary><div id="new-order-box" class="pt-2 space-y-2"><input id="customer-name" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Tên khách"><select id="customer-type" class="w-full border rounded-lg px-3 py-2 text-sm"><option value="solo">Đi một mình · hóa đơn riêng</option><option value="group">Đi theo nhóm · tạo mã nhóm</option></select></div></details>
  </div>
  <div class="px-3 py-2 border-t border-roast/10 bg-cream space-y-1 shrink-0">
    <div class="flex justify-between text-sm"><span>Tổng hóa đơn</span><strong id="total">0đ</strong></div><div class="flex justify-between text-sm"><span>Đã thu</span><strong id="paid">0đ</strong></div><div class="flex justify-between font-extrabold text-lg"><span>Còn phải thu</span><strong id="due" class="text-caramel">0đ</strong></div>
    <div class="flex gap-2"><input id="received" type="number" min="1" step="1000" class="w-full border rounded-xl px-3 py-1.5 text-sm" placeholder="Tiền khách đưa"></div>
    <button id="pay-cash" class="w-full bg-caramel text-espresso font-bold rounded-xl py-3">Thanh toán</button>

  </div>
</section>
</main>
<div id="customize-modal" class="hidden fixed inset-0 z-40 bg-black/50 flex items-center justify-center p-3"><div class="bg-white w-full max-w-lg rounded-2xl shadow-xl max-h-[90vh] overflow-y-auto p-5 space-y-4"><div class="flex justify-between items-start"><div><h2 id="customize-title" class="font-bold text-lg">Tùy chỉnh món</h2><p id="customize-base" class="text-sm text-roast/60"></p></div><button id="customize-close" type="button" class="text-2xl" aria-label="Đóng">×</button></div><div id="customize-options" class="space-y-4"></div><div class="flex items-center gap-3"><label class="text-sm">Số lượng</label><input id="customize-quantity" type="number" min="1" max="99" value="1" class="border rounded-lg p-2 w-20"></div><div class="flex justify-between font-bold"><span>Tạm tính</span><span id="customize-total">0đ</span></div><button id="customize-add" class="w-full bg-caramel rounded-xl py-3 font-bold">Thêm vào hóa đơn</button></div></div>
<div id="invoices-modal" class="hidden fixed inset-0 z-40 bg-black/50 flex items-center justify-center p-3">
  <div class="bg-white rounded-2xl shadow-xl w-full max-w-5xl h-[88vh] flex flex-col overflow-hidden">
    <div class="flex items-center justify-between p-4 border-b"><h2 class="font-serif text-xl font-bold">Danh sách hóa đơn</h2><button id="invoices-close" class="text-2xl px-2" aria-label="Đóng">×</button></div>
    <div class="p-3 grid grid-cols-2 md:grid-cols-5 gap-2 bg-cream">
      <input id="invoice-search" placeholder="Mã đơn, khách, nhóm, bàn" class="border rounded-lg p-2 text-sm col-span-2">
      <select id="invoice-status" class="border rounded-lg p-2 text-sm"><option value="all">Tất cả trạng thái</option><option value="completed">Đã thanh toán</option><option value="pending">Chờ xử lý</option><option value="confirmed">Đã xác nhận</option><option value="preparing">Đang pha chế</option><option value="ready">Sẵn sàng</option><option value="cancelled">Đã hủy</option></select>
      <input id="invoice-from" type="date" aria-label="Từ ngày" class="border rounded-lg p-2 text-sm"><input id="invoice-to" type="date" aria-label="Đến ngày" class="border rounded-lg p-2 text-sm">
    </div>
    <div class="flex-1 min-h-0 overflow-y-auto p-3"><div id="invoice-list" class="space-y-2"></div></div>
    <div class="border-t p-3 flex items-center justify-between"><span id="invoice-page-label" class="text-sm text-roast/70"></span><div class="flex gap-2"><button id="invoice-prev" class="border rounded-lg px-4 py-2 text-sm">Trước</button><button id="invoice-next" class="border rounded-lg px-4 py-2 text-sm">Sau</button></div></div>
  </div>
</div>
<div id="invoice-detail-modal" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-3"><div class="bg-white w-full max-w-2xl max-h-[88vh] flex flex-col rounded-2xl overflow-hidden"><div class="flex justify-between p-4 border-b"><h2 id="invoice-detail-title" class="font-bold text-lg">Chi tiết hóa đơn</h2><button id="invoice-detail-close" class="text-2xl px-2" aria-label="Đóng">×</button></div><div id="invoice-detail-body" class="overflow-y-auto p-4 space-y-3 text-sm"></div></div></div>
<div id="toast" role="status" class="hidden fixed bottom-5 left-5 max-w-sm bg-espresso text-white rounded-xl px-4 py-3 shadow-xl text-sm z-50"></div>
<script>window.CASHIER_API_BASE = @json(url('/cashier/api'));</script>
<script src="{{ asset('js/pos.js') }}" defer></script>
</body></html>
