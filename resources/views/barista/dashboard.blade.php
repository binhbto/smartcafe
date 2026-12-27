<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mộc Cà Phê POS - Màn Hình Pha Chế Barista KDS</title>

    <!-- Google Fonts: Plus Jakarta Sans & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Cấu hình bảng màu ấm áp Mộc Cà Phê POS -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        espresso: '#1E130C',
                        roast: '#3E2723',
                        caramel: '#C87D32',
                        cream: '#FAF6F0',
                        latte: '#EFE6DA',
                    },
                    boxShadow: {
                        'warm': '0 10px 28px -8px rgba(30, 19, 12, 0.16)',
                        'card': '0 3px 12px -2px rgba(30, 19, 12, 0.09)',
                    }
                }
            }
        }
    </script>

    <style>
        .custom-scroll::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background: #cbb6a4;
            border-radius: 9999px;
        }
        .custom-scroll::-webkit-scrollbar-thumb:hover {
            background: #C87D32;
        }

        /* Hiệu ứng nhấp nháy cảnh báo đơn trễ > 5 phút */
        @keyframes pulseDangerBorder {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.45);
                border-color: #dc2626;
            }
            50% {
                box-shadow: 0 0 0 6px rgba(220, 38, 38, 0);
                border-color: #ef4444;
            }
        }
        .sla-danger-pulse {
            animation: pulseDangerBorder 1.5s infinite;
        }

        .fade-in {
            animation: fadeIn 0.18s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
<style>@media print { body > :not(#sticker-modal) { display:none!important } #sticker-modal {position:static!important;display:block!important;background:white!important} #sticker-modal > div {box-shadow:none!important;border:0!important;max-width:none!important} #sticker-modal-grid {display:block!important;overflow:visible!important} #sticker-modal-grid > div {break-after:page;width:50mm;height:30mm;padding:2mm!important;box-shadow:none!important;border:0!important;font-size:9px!important} #sticker-modal button {display:none!important} @page {size:50mm 30mm;margin:0} }</style></head>
<body class="bg-cream text-espresso font-sans antialiased selection:bg-caramel/25 selection:text-espresso lg:h-screen lg:overflow-hidden flex flex-col">

    <!-- Container Thông báo Toast -->
    <div id="toast-container" class="fixed bottom-4 right-4 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    <!-- ==================== 1. THANH HEADER QUẦY BARISTA (h-14) ==================== -->
    <header class="h-14 shrink-0 bg-espresso text-cream border-b border-roast px-3 sm:px-4 flex items-center justify-between gap-2 z-30 shadow-md">

        <!-- Trái: Logo Mộc Cà Phê POS • Khu vực Pha chế (KDS) • Quán -->
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-caramel to-amber-500 flex items-center justify-center text-espresso shadow-xs shrink-0">
                <i data-lucide="flame" class="w-5 h-5 stroke-[2.4]"></i>
            </div>
            <div class="flex items-center gap-2 min-w-0">
                <span class="font-serif font-bold text-sm sm:text-base tracking-tight text-cream truncate">Mộc Cà Phê POS</span>
                <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-extrabold bg-caramel text-espresso shrink-0">
                    Khu vực Pha chế (KDS)
                </span>
                <span class="hidden xl:inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-roast text-amber-300 border border-amber-500/30 shrink-0">
                    SmartCafe
                </span>
            </div>
        </div>

        <!-- Giữa: Thống kê nhanh -->
        <div class="hidden md:flex items-center bg-roast/90 px-3 py-1 rounded-xl border border-latte/15 gap-4 shrink-0">
            <div class="flex items-center gap-1.5 text-xs">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                <span class="text-latte/80">Chờ pha:</span>
                <strong id="stat-queue-orders" class="font-mono font-extrabold text-amber-400 text-sm">0</strong>
            </div>
            <div class="h-3.5 w-px bg-latte/20"></div>
            <div class="flex items-center gap-1.5 text-xs">
                <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                <span class="text-latte/80">Ly đang làm:</span>
                <strong id="stat-brewing-cups" class="font-mono font-extrabold text-sky-300 text-sm">0</strong>
            </div>
            <div class="h-3.5 w-px bg-latte/20"></div>
            <div class="flex items-center gap-1.5 text-xs">
                <i data-lucide="timer" class="w-3.5 h-3.5 text-emerald-400"></i>
                <span class="text-latte/80">TB pha:</span>
                <strong id="stat-avg-prep-time" class="font-mono font-extrabold text-emerald-400 text-sm">2p 45s</strong>
            </div>
        </div>

        <!-- Phải: Giả lập đơn mới, Báo hết món (86 Menu), Chuông, Đồng hồ -->
        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <button type="button" onclick="refreshKds()" class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 bg-gradient-to-r from-caramel to-amber-500 hover:brightness-105 text-espresso rounded-xl text-xs font-extrabold shadow-xs transition-all">
                <i data-lucide="plus-circle" class="w-3.5 h-3.5 stroke-[2.5]"></i>
                <span class="hidden sm:inline">Làm mới</span>
                <span class="sm:hidden">Làm mới</span>
            </button>

            <button type="button" onclick="openOutOfStockModal()" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-red-950 hover:bg-red-900 text-red-200 border border-red-500/40 rounded-xl text-xs font-extrabold transition-all">
                <i data-lucide="ban" class="w-3.5 h-3.5 text-red-400"></i>
                <span class="hidden lg:inline">Báo hết món</span>
                <span id="out-of-stock-count-badge" class="px-1.5 py-0.2 rounded-full bg-red-500 text-white font-mono text-[10px] font-extrabold">2</span>
            </button>

            <button type="button" onclick="toggleSoundAlert()" id="btn-sound-toggle" title="Bật/Tắt chuông báo đơn mới" class="inline-flex items-center justify-center w-8 h-8 sm:w-auto sm:px-2.5 sm:py-1.5 bg-roast hover:bg-roast/80 text-amber-300 border border-latte/15 rounded-xl text-xs font-bold transition-all">
                <i id="sound-icon" data-lucide="volume-2" class="w-4 h-4"></i>
                <span id="sound-label" class="hidden xl:inline ml-1.5">Chuông: Bật</span>
            </button>

            <div class="hidden sm:flex items-center gap-1.5 px-2.5 py-1 bg-roast/80 rounded-xl border border-latte/15 font-mono text-xs font-extrabold text-cream">
                <i data-lucide="clock" class="w-3.5 h-3.5 text-caramel"></i>
                <span id="live-clock">16:34:00</span>
            </div>
        </div>
    <form method="POST" action="{{ route('logout') }}" class="shrink-0">@csrf<button title="Đăng xuất" type="submit" class="text-xs font-bold bg-roast px-2 py-2 rounded-lg">Đăng xuất</button></form></header>

    <!-- ==================== 2. THANH TỔNG HỢP MẺ PHA CHẾ THÔNG MINH (FIFO SMART BATCH BAR) ==================== -->
    <section class="shrink-0 bg-latte border-b-2 border-roast/15 px-3 sm:px-4 py-2.5 shadow-2xs z-20">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-espresso text-amber-400 text-xs font-extrabold">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                    <span>Gom Mẻ FIFO Đang Pha</span>
                </span>
                <span class="text-xs font-semibold text-roast hidden sm:inline">
                    Ưu tiên đơn cũ nhất trên cùng • Tối đa 3 ly/mẻ • Tách riêng thẻ đỏ cho ghi chú đặc biệt
                </span>
            </div>
            <div class="flex items-center gap-2 text-[11px] font-bold text-roast">
                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-white border border-caramel"></span> Mẻ chuẩn (Gom chung)</span>
                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-red-50 border border-red-400"></span> Tách riêng (Ghi chú đặc biệt)</span>
            </div>
        </div>

        <div id="batch-summary-container" class="flex items-stretch gap-2.5 overflow-x-auto custom-scroll pb-1"></div>
    </section>

    <!-- ==================== 3. BẢNG ĐIỀU PHỐI ĐƠN HÀNG 3 CỘT KANBAN KDS (STRICT TOP-DOWN FIFO) ==================== -->
    <main class="flex-1 grid grid-cols-1 lg:grid-cols-12 gap-3 p-3 sm:p-4 lg:overflow-hidden bg-cream">

        <!-- ==================== CỘT 1: CHỜ PHA CHẾ (QUEUE) ==================== -->
        <section class="lg:col-span-4 flex flex-col lg:h-full lg:overflow-hidden bg-latte/55 rounded-2xl border border-roast/15">
            <div class="p-3 bg-white rounded-t-2xl border-b border-roast/10 space-y-2.5 shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <h2 class="font-extrabold text-sm sm:text-base text-espresso uppercase tracking-tight">1. Chờ pha chế</h2>
                        <span id="col-queue-count" class="px-2 py-0.5 rounded-full bg-amber-100 text-espresso font-mono font-extrabold text-xs">0</span>
                    </div>
                    <span class="text-[11px] font-extrabold text-red-700 bg-red-50 px-2 py-0.5 rounded-md border border-red-200">
                        ↑ Đơn cũ nhất ở trên cùng
                    </span>
                </div>

                <button type="button" onclick="acceptNextFifoBatch()" id="btn-accept-batch" class="w-full py-2.5 px-3 bg-espresso hover:bg-roast text-amber-400 rounded-xl text-xs sm:text-sm font-extrabold shadow-sm flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="arrow-right-circle" class="w-4 h-4"></i>
                    <span>Nhận Đợt Mới (Tối đa 3 đơn cũ nhất)</span>
                </button>
            </div>

            <div id="queue-orders-list" class="flex-1 overflow-y-auto custom-scroll p-3 space-y-3"></div>
        </section>

        <!-- ==================== CỘT 2: ĐANG PHA CHẾ (IN PROGRESS) ==================== -->
        <section class="lg:col-span-5 flex flex-col lg:h-full lg:overflow-hidden bg-amber-50/45 rounded-2xl border-2 border-caramel/35">
            <div class="p-3 bg-white rounded-t-2xl border-b border-caramel/25 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-caramel animate-ping"></span>
                    <h2 class="font-extrabold text-sm sm:text-base text-espresso uppercase tracking-tight">2. Đang pha chế</h2>
                    <span id="col-brewing-count" class="px-2 py-0.5 rounded-full bg-caramel text-espresso font-mono font-extrabold text-xs">0</span>
                </div>
                <span class="text-[11px] font-bold text-caramel">↑ Đỏ/Vàng ưu tiên đầu cột</span>
            </div>

            <div id="brewing-orders-list" class="flex-1 overflow-y-auto custom-scroll p-3 space-y-3"></div>
        </section>

        <!-- ==================== CỘT 3: HOÀN TẤT / CHỜ TRẢ ĐỒ (READY) ==================== -->
        <section class="lg:col-span-3 flex flex-col lg:h-full lg:overflow-hidden bg-emerald-50/40 rounded-2xl border border-emerald-600/25">
            <div class="p-3 bg-white rounded-t-2xl border-b border-emerald-600/20 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <h2 class="font-extrabold text-sm sm:text-base text-espresso uppercase tracking-tight">3. Hoàn tất</h2>
                    <span id="col-ready-count" class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-mono font-extrabold text-xs">0</span>
                </div>
                <span class="text-[11px] font-bold text-emerald-700">Chờ trả đồ</span>
            </div>

            <div id="ready-orders-list" class="flex-1 overflow-y-auto custom-scroll p-3 space-y-3"></div>
        </section>

    </main>

    <!-- ==================== MODAL 1: IN TEM DÁN CỐC NHIỆT (STICKER 50x30mm - TÁCH RIÊNG 1/N) ==================== -->
    <div id="sticker-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-espresso/75 backdrop-blur-xs p-3 sm:p-4">
        <div class="bg-cream rounded-2xl max-w-2xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-roast/20 fade-in overflow-hidden">
            <div class="p-4 bg-espresso text-cream flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-caramel text-espresso flex items-center justify-center">
                        <i data-lucide="tag" class="w-5 h-5 stroke-[2.3]"></i>
                    </div>
                    <div>
                        <h3 id="sticker-modal-title" class="font-bold text-sm sm:text-base">In Tem Dán Cốc Nhiệt (50x30mm) • #ORD-1041</h3>
                        <p class="text-xs text-latte/80">Dán sẵn tem lên cốc rỗng theo thứ tự trước khi rót nước từ mẻ pha chung.</p>
                    </div>
                </div>
                <button type="button" onclick="closeStickerModal()" class="p-1.5 rounded-lg bg-roast text-latte hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div id="sticker-modal-grid" class="p-4 sm:p-5 overflow-y-auto custom-scroll grid grid-cols-1 sm:grid-cols-2 gap-3.5"></div>

            <div class="p-3.5 bg-latte border-t border-roast/15 flex items-center justify-between gap-2">
                <span class="text-xs font-bold text-roast">Khổ giấy tem nhiệt tiêu chuẩn: 50mm × 30mm</span>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="printStickersNow()" class="px-4 py-2 bg-caramel hover:bg-amber-500 text-espresso text-xs font-extrabold rounded-xl inline-flex items-center gap-1.5 shadow-xs">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Gửi Lệnh In Tem Ngay</span>
                    </button>
                    <button type="button" onclick="closeStickerModal()" class="px-4 py-2 bg-espresso text-cream text-xs font-bold rounded-xl">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL 2: BÁO HẾT MÓN / NGUYÊN LIỆU (86 MENU) ==================== -->
    <div id="out-of-stock-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-espresso/75 backdrop-blur-xs p-3 sm:p-4">
        <div class="bg-cream rounded-2xl max-w-xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-roast/20 fade-in overflow-hidden">
            <div class="p-4 bg-espresso text-cream flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-red-600 text-white flex items-center justify-center">
                        <i data-lucide="ban" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-sm sm:text-base">Báo Hết Món & Nguyên Liệu (86 Menu)</h3>
                        <p class="text-xs text-latte/80">Gạt tắt để khóa gọi món ngay lập tức trên màn hình Thu ngân & QR Menu bàn.</p>
                    </div>
                </div>
                <button type="button" onclick="closeOutOfStockModal()" class="p-1.5 rounded-lg bg-roast text-latte hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-3 bg-white border-b border-roast/10">
                <input type="text" id="stock-search-input" oninput="renderOutOfStockList()" placeholder="Tìm món nước, bánh hoặc topping..." class="w-full px-3.5 py-2 bg-latte/70 border border-roast/15 rounded-xl text-xs font-medium text-espresso focus:outline-none focus:border-caramel">
            </div>

            <div id="out-of-stock-list" class="p-4 overflow-y-auto custom-scroll space-y-2 flex-1"></div>

            <div class="p-3.5 bg-latte border-t border-roast/15 flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span>Đang đồng bộ thời gian thực với Thu ngân POS</span>
                </span>
                <button type="button" onclick="closeOutOfStockModal()" class="px-4 py-2 bg-espresso text-cream text-xs font-extrabold rounded-xl">
                    Xong
                </button>
            </div>
        </div>
    </div>

    <!-- ==================== JAVASCRIPT LOGIC BARISTA KDS + STRICT TOP-DOWN FIFO ==================== -->
    <script>
        // 1. DANH SÁCH MÓN & NGUYÊN LIỆU BÁO HẾT (86 MENU)
        let stockItems = [];

        // 2. DỮ LIỆU ĐƠN HÀNG KDS (CỐ TÌNH ĐẶT LỘN XỘN THỨ TỰ ĐỂ KIỂM CHỨNG AUTO-SORT FIFO LUÔN ĐƯA ĐỎ/VÀNG LÊN ĐẦU)
        let kdsOrders = [];

        const kdsState = {
            soundEnabled: true,
            nextOrderSeq: 1046,
            completedPrepTimes: []
        };

        // Hàm chuẩn hóa sắp xếp FIFO: Thời gian chờ lâu nhất (elapsedSeconds lớn nhất) luôn đứng ĐẦU TIÊN
        function sortOrdersFifo(ordersList) {
            return [...ordersList].sort((a, b) => {
                if (b.elapsedSeconds !== a.elapsedSeconds) {
                    return b.elapsedSeconds - a.elapsedSeconds;
                }
                return a.seq - b.seq;
            });
        }

        // 3. KHỞI TẠO MÀN HÌNH
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            renderAllKdsViews();
            updateOutOfStockBadge();
            startLiveTimers();
        });

        function formatDuration(sec) {
            const m = Math.floor(sec / 60);
            const s = sec % 60;
            return `${m}p ${String(s).padStart(2, '0')}s`;
        }

        // 4. ĐỒNG HỒ THỜI GIAN THỰC & SLA TIMER TỪNG GIÂY (TỰ ĐỘNG RE-SORT KHI VƯỢT NGƯỠNG HOẶC LỆCH THỨ TỰ)
        function startLiveTimers() {
            updateClockText();
            setInterval(() => {
                updateClockText();
                let needFullRerender = false;

                kdsOrders.forEach(order => {
                    if (order.status === 'queue' || order.status === 'brewing') {
                        order.elapsedSeconds += 1;
                        // Tự động render lại toàn cột đúng khoảnh khắc chạm ngưỡng 3 phút (180s) hoặc 5 phút (300s)
                        if (order.elapsedSeconds === 180 || order.elapsedSeconds === 300) {
                            needFullRerender = true;
                        }
                    }
                });

                if (needFullRerender) {
                    renderAllKdsViews();
                } else {
                    updateOrderTimersInPlace();
                }
            }, 1000);
        }

        function updateClockText() {
            const now = new Date();
            const hh = String(now.getHours()).padStart(2, '0');
            const mm = String(now.getMinutes()).padStart(2, '0');
            const ss = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('live-clock').textContent = `${hh}:${mm}:${ss}`;
        }

        function updateOrderTimersInPlace() {
            kdsOrders.forEach(order => {
                if (order.status !== 'queue' && order.status !== 'brewing') return;
                const timerEl = document.getElementById(`timer-${order.id}`);
                if (timerEl) {
                    timerEl.textContent = formatDuration(order.elapsedSeconds);
                }
            });
        }

        // 5. ÂM THANH CHUÔNG BÁO ĐƠN MỚI (WEB AUDIO API)
        function playNewOrderChime() {
            if (!kdsState.soundEnabled) return;
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                const ctx = new AudioCtx();
                const now = ctx.currentTime;

                [880, 1174.66].forEach((freq, idx) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, now + idx * 0.14);
                    gain.gain.setValueAtTime(0.001, now + idx * 0.14);
                    gain.gain.exponentialRampToValueAtTime(0.22, now + idx * 0.14 + 0.03);
                    gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.14 + 0.45);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now + idx * 0.14);
                    osc.stop(now + idx * 0.14 + 0.46);
                });
            } catch (e) {}
        }

        function toggleSoundAlert() {
            kdsState.soundEnabled = !kdsState.soundEnabled;
            const icon = document.getElementById('sound-icon');
            const label = document.getElementById('sound-label');
            const btn = document.getElementById('btn-sound-toggle');

            if (kdsState.soundEnabled) {
                icon.setAttribute('data-lucide', 'volume-2');
                label.textContent = 'Chuông: Bật';
                btn.className = 'inline-flex items-center justify-center w-8 h-8 sm:w-auto sm:px-2.5 sm:py-1.5 bg-roast hover:bg-roast/80 text-amber-300 border border-latte/15 rounded-xl text-xs font-bold transition-all';
                playNewOrderChime();
                showToast('Đã bật chuông báo đơn mới', 'info');
            } else {
                icon.setAttribute('data-lucide', 'volume-x');
                label.textContent = 'Chuông: Tắt';
                btn.className = 'inline-flex items-center justify-center w-8 h-8 sm:w-auto sm:px-2.5 sm:py-1.5 bg-roast/50 text-latte/50 border border-latte/10 rounded-xl text-xs font-bold transition-all';
                showToast('Đã tắt chuông báo đơn mới', 'info');
            }
            lucide.createIcons();
        }

        // 6. RENDER TOÀN BỘ MÀN HÌNH KDS
        function renderAllKdsViews() {
            renderFifoBatchBar();
            renderKanbanColumns();
            updateHeaderStats();
            lucide.createIcons();
        }

        function updateHeaderStats() {
            const queueCount = kdsOrders.filter(o => o.status === 'queue').length;
            const brewingCups = kdsOrders.filter(o => o.status === 'brewing').length;

            const avgSec = Math.round(
                (kdsState.completedPrepTimes.length ? kdsState.completedPrepTimes.reduce((a, b) => a + b, 0) / kdsState.completedPrepTimes.length : 0)
            );

            document.getElementById('stat-queue-orders').textContent = queueCount;
            document.getElementById('stat-brewing-cups').textContent = brewingCups;
            document.getElementById('stat-avg-prep-time').textContent = formatDuration(avgSec);
        }

        // 7. THANH TỔNG HỢP MẺ PHA CHẾ THÔNG MINH (FIFO SMART BATCH BAR)
        function renderFifoBatchBar() {
            const container = document.getElementById('batch-summary-container');
            const orders = sortOrdersFifo(kdsOrders.filter(o => o.status === 'brewing'));
            if (!orders.length) {
                container.innerHTML = '<div class="w-full bg-white/85 rounded-xl border border-dashed border-roast/20 py-3 px-4 text-xs text-roast/75">Chưa có đơn đang pha chế. Nhận tối đa 3 đơn theo FIFO từ cột Chờ pha chế.</div>';
                return;
            }
            container.innerHTML = orders.map(o => `<div class="min-w-[260px] max-w-[290px] bg-white rounded-xl border-2 border-caramel/65 p-2.5 shadow-2xs shrink-0">
                <div class="flex items-center justify-between gap-2"><span class="font-mono font-extrabold text-xs text-espresso">ĐƠN #${o.id}</span><span class="text-xs font-bold text-caramel">${formatDuration(o.elapsedSeconds)}</span></div>
                <p class="text-[11px] font-semibold text-roast/80 mt-1">${o.channel} • ${o.items.reduce((n,i)=>n+(i.quantity||1),0)} món</p>
                <button type="button" onclick="completeEntireOrder('${o.id}')" class="mt-2 w-full py-1.5 px-2.5 bg-espresso hover:bg-roast text-amber-400 rounded-lg text-xs font-extrabold">Hoàn tất đơn</button>
            </div>`).join('');
        }

        function renderKanbanColumns() {
            const queueOrders = sortOrdersFifo(kdsOrders.filter(o => o.status === 'queue'));
            const brewingOrders = sortOrdersFifo(kdsOrders.filter(o => o.status === 'brewing'));
            const readyOrders = sortOrdersFifo(kdsOrders.filter(o => o.status === 'ready'));

            document.getElementById('col-queue-count').textContent = queueOrders.length;
            document.getElementById('col-brewing-count').textContent = brewingOrders.length;
            document.getElementById('col-ready-count').textContent = readyOrders.length;

            const queueContainer = document.getElementById('queue-orders-list');
            queueContainer.innerHTML = queueOrders.length === 0
                ? `<div class="py-10 text-center text-xs font-bold text-roast/60">Không còn đơn đang chờ trong hàng đợi.</div>`
                : queueOrders.map((order, idx) => buildOrderCardHtml(order, 'queue', idx)).join('');

            const brewingContainer = document.getElementById('brewing-orders-list');
            brewingContainer.innerHTML = brewingOrders.length === 0
                ? `<div class="py-10 text-center text-xs font-bold text-roast/60">Chưa có đơn nào đang pha. Hãy nhận đơn từ Cột 1!</div>`
                : brewingOrders.map((order, idx) => buildOrderCardHtml(order, 'brewing', idx)).join('');

            const readyContainer = document.getElementById('ready-orders-list');
            readyContainer.innerHTML = readyOrders.length === 0
                ? `<div class="py-10 text-center text-xs font-bold text-emerald-800/60">Chưa có đơn hoàn tất chờ trả.</div>`
                : readyOrders.map((order, idx) => buildOrderCardHtml(order, 'ready', idx)).join('');
        }

        function buildOrderCardHtml(order, columnType, positionIndex) {
            const isOver5Min = (columnType === 'queue' || columnType === 'brewing') && order.elapsedSeconds >= 300;
            const isOver3Min = (columnType === 'queue' || columnType === 'brewing') && order.elapsedSeconds >= 180 && order.elapsedSeconds < 300;

            let cardClasses = 'bg-white border-roast/15';
            let timerBadgeClasses = 'bg-latte text-espresso';
            let priorityPill = `<span class="px-1.5 py-0.2 rounded bg-latte text-roast font-mono text-[10px] font-extrabold">#${positionIndex + 1} FIFO</span>`;

            if (columnType === 'ready') {
                cardClasses = 'bg-white border-emerald-300';
                timerBadgeClasses = 'bg-emerald-100 text-emerald-800';
                priorityPill = `<span class="px-1.5 py-0.2 rounded bg-emerald-100 text-emerald-800 text-[10px] font-extrabold">Sẵn sàng</span>`;
            } else if (isOver5Min) {
                cardClasses = 'bg-red-50/80 border-2 border-red-600 sla-danger-pulse';
                timerBadgeClasses = 'bg-red-600 text-white';
                priorityPill = `<span class="px-1.5 py-0.2 rounded bg-red-600 text-white text-[10px] font-extrabold">ƯU TIÊN #${positionIndex + 1} • TRỄ >5P</span>`;
            } else if (isOver3Min) {
                cardClasses = 'bg-amber-50/90 border-2 border-amber-500';
                timerBadgeClasses = 'bg-amber-500 text-espresso';
                priorityPill = `<span class="px-1.5 py-0.2 rounded bg-amber-500 text-espresso text-[10px] font-extrabold">ƯU TIÊN #${positionIndex + 1} • >3P</span>`;
            }

            const doneCount = order.status === 'ready' ? 1 : 0;
            const totalCups = order.items.reduce((sum, i) => sum + (i.quantity || 1), 0);

            return `
                <article id="order-card-${order.id}" class="rounded-2xl border ${cardClasses} p-3 shadow-card space-y-2.5 transition-all">

                    <!-- Header Phiếu Order -->
                    <div class="flex items-start justify-between gap-2 border-b border-roast/10 pb-2">
                        <div>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="px-2 py-0.5 rounded-lg bg-espresso text-amber-400 font-mono font-extrabold text-xs sm:text-sm">${order.id}</span>
                                ${priorityPill}
                            </div>
                            <span class="block text-xs font-extrabold text-espresso mt-1">${order.channel} • <span class="font-semibold text-roast/75">${order.status === 'ready' ? 'Đã pha xong' : (order.status === 'brewing' ? 'Đang pha' : 'Chờ pha')}</span></span>
                        </div>

                        <!-- Bộ đếm SLA Timer -->
                        <div class="flex items-center gap-1 px-2 py-1 rounded-lg font-mono text-xs font-extrabold ${timerBadgeClasses} shrink-0">
                            <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                            <span id="timer-${order.id}">${formatDuration(order.elapsedSeconds)}</span>
                        </div>
                    </div>

                    <!-- Danh sách món trong đơn (chỉ hiển thị, không checklist) -->
                    <div class="space-y-1.5">
                        ${order.items.map((item, idx) => {
                            const hasSpecialNote = Boolean(item.note && item.note.trim() !== '') || item.ice === 'Không đá' || item.ice === 'Đá riêng';
                            return `
                                <div class="p-2 rounded-xl border transition-all ${hasSpecialNote ? 'bg-red-50/75 border-red-200' : 'bg-cream border-roast/10'}">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-start gap-2 min-w-0">
                                            <div class="min-w-0">
                                                <p class="text-xs sm:text-sm font-extrabold text-espresso leading-snug">
                                                    ${item.name} <span class="text-caramel">[${item.size}]</span>
                                                </p>
                                                <p class="text-[11px] font-semibold text-roast/80 mt-0.5">
                                                    Đường ${item.sugar} • ${item.ice}${item.toppings.length ? ' • +' + item.toppings.join(', ') : ''}
                                                </p>
                                                ${item.note ? `<p class="text-[11px] font-extrabold text-red-700 mt-0.5">* ${item.note}</p>` : ''}
                                            </div>
                                        </div>
                                        <span class="font-mono text-[10px] font-bold text-roast/60 shrink-0">×${item.quantity || 1}</span>
                                    </div>
                                </div>
                            `;
                        }).join('')}
                    </div>

                    <!-- Thanh nút hành động dưới chân phiếu -->
                    <div class="pt-1.5 border-t border-roast/10 flex items-center gap-1.5">
                        <button type="button" onclick="openStickerModal('${order.id}')" title="In tem theo số lượng món" class="px-2.5 py-2 rounded-xl bg-latte hover:bg-amber-200/70 text-espresso text-xs font-extrabold inline-flex items-center gap-1 shrink-0 transition-colors">
                            <i data-lucide="tag" class="w-3.5 h-3.5 text-caramel"></i>
                            <span>In tem</span>
                        </button>

                        ${columnType === 'queue' ? `
                            <button type="button" onclick="acceptSingleOrder('${order.id}')" class="flex-1 py-2 px-3 bg-espresso hover:bg-roast text-amber-400 rounded-xl text-xs font-extrabold inline-flex items-center justify-center gap-1.5 transition-colors">
                                <i data-lucide="play" class="w-3.5 h-3.5"></i>
                                <span>Nhận đơn pha</span>
                            </button>
                        ` : ''}

                        ${columnType === 'brewing' ? `
                            <button type="button" onclick="completeEntireOrder('${order.id}')" class="flex-1 py-2 px-3 bg-gradient-to-r from-caramel to-amber-500 hover:brightness-105 text-espresso rounded-xl text-xs font-extrabold inline-flex items-center justify-center gap-1.5 shadow-2xs transition-all">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                <span>Hoàn tất cả đơn</span>
                            </button>
                        ` : ''}

                        ${columnType === 'ready' ? `
                            <button type="button" onclick="notifyCashierOrderReady('${order.id}')" class="flex-1 py-2 px-2.5 ${order.notifiedCashier ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-500 text-espresso animate-pulse'} rounded-xl text-xs font-extrabold inline-flex items-center justify-center gap-1 transition-all">
                                <i data-lucide="bell-ring" class="w-3.5 h-3.5"></i>
                                <span>${order.notifiedCashier ? 'Đã thông báo' : 'Thông báo sẵn sàng'}</span>
                            </button>
                            <button type="button" onclick="archiveServedOrder('${order.id}')" class="py-2 px-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-extrabold inline-flex items-center justify-center gap-1 shrink-0 transition-colors">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                <span>Đã trả đồ</span>
                            </button>
                        ` : ''}
                    </div>

                </article>
            `;
        }

        // 9. NGHIỆP VỤ CHUYỂN TRẠNG THÁI ĐƠN & FIFO
        // Actions are implemented by the Laravel API adapter in public/barista/kds.js.
        function openStickerModal(orderId) {
            const order = kdsOrders.find(o => o.id === orderId);
            if (!order) return;

            document.getElementById('sticker-modal-title').textContent = `In Tem Dán Cốc Nhiệt (50x30mm) • ${order.id}`;
            const grid = document.getElementById('sticker-modal-grid');
            const totalCups = order.items.length;

            grid.innerHTML = order.items.map((cup, idx) => `
                <div class="bg-white p-3.5 rounded-xl border-2 border-dashed border-espresso/50 font-mono text-xs space-y-1.5 shadow-2xs">
                    <div class="flex items-center justify-between border-b border-roast/15 pb-1">
                        <span class="font-extrabold text-espresso text-sm">${order.id} (${idx + 1}/${totalCups})</span>
                        <span class="px-2 py-0.5 rounded bg-espresso text-amber-400 text-[10px] font-extrabold">${order.channel}</span>
                    </div>
                    <p class="font-sans font-extrabold text-sm text-espresso pt-0.5">${cup.name} [Size ${cup.size}]</p>
                    <p class="text-[11px] font-bold text-roast">Đường: ${cup.sugar} | Đá: ${cup.ice}</p>
                    ${cup.toppings.length ? `<p class="text-[11px] font-bold text-caramel">+ ${cup.toppings.join(', ')}</p>` : ''}
                    ${cup.note ? `<p class="text-[11px] bg-amber-100 text-espresso px-2 py-0.5 rounded font-extrabold">LƯU Ý: ${cup.note}</p>` : ''}
                    <div class="pt-1 text-[10px] text-roast/60 flex justify-between">
                        <span>Mộc Cà Phê</span>
                        <span>Tem #${idx + 1}/${totalCups}</span>
                    </div>
                </div>
            `).join('');

            const modal = document.getElementById('sticker-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            lucide.createIcons();
        }

        function closeStickerModal() {
            const modal = document.getElementById('sticker-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function printStickersNow() {
            closeStickerModal();
            showToast('Đang mở hộp thoại in tem. Chọn máy in tem và khổ 50×30 mm.', 'info'); window.print();
        }

        // 12. MODAL BÁO HẾT MÓN / NGUYÊN LIỆU (86 MENU)
        function updateOutOfStockBadge() {
            const count = stockItems.filter(s => s.outOfStock).length;
            document.getElementById('out-of-stock-count-badge').textContent = count;
        }

        function openOutOfStockModal() {
            renderOutOfStockList();
            const modal = document.getElementById('out-of-stock-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            lucide.createIcons();
        }

        function closeOutOfStockModal() {
            const modal = document.getElementById('out-of-stock-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function renderOutOfStockList() {
            const kw = (document.getElementById('stock-search-input').value || '').trim().toLowerCase();
            const list = document.getElementById('out-of-stock-list');

            const filtered = stockItems.filter(s => !kw || s.name.toLowerCase().includes(kw) || s.group.toLowerCase().includes(kw));
            list.innerHTML = filtered.map(item => `
                <div class="bg-white p-3 rounded-xl border ${item.outOfStock ? 'border-red-300 bg-red-50/40' : 'border-roast/10'} flex items-center justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-caramel">${item.group}</span>
                        <h4 class="font-extrabold text-xs sm:text-sm text-espresso">${item.name}</h4>
                    </div>
                    <button type="button" onclick="toggleStockItem('${item.id}')" class="px-3 py-1.5 rounded-xl text-xs font-extrabold transition-all ${item.outOfStock ? 'bg-red-600 text-white' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200'}">
                        ${item.outOfStock ? 'Đang báo hết (Khóa POS)' : 'Còn hàng (Đang bán)'}
                    </button>
                </div>
            `).join('');
        }

        function toggleStockItem(id) {
            const item = stockItems.find(s => s.id === id);
            if (!item) return;
            item.outOfStock = !item.outOfStock;
            updateOutOfStockBadge();
            renderOutOfStockList();
            showToast(
                item.outOfStock
                    ? `Đã báo HẾT "${item.name}" — Tự động khóa trên Thu ngân POS!`
                    : `Đã mở bán lại "${item.name}" trên Thu ngân POS!`,
                item.outOfStock ? 'error' : 'success'
            );
        }

        // 13. TOAST THÔNG BÁO
        function showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const styles = {
                success: 'bg-emerald-900 text-emerald-50 border-emerald-700',
                error: 'bg-red-900 text-red-50 border-red-700',
                info: 'bg-espresso text-cream border-amber-500/40'
            };
            toast.className = `pointer-events-auto flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl border shadow-xl text-xs font-semibold transform transition-all duration-300 translate-y-4 opacity-0 ${styles[type] || styles.info}`;
            toast.innerHTML = `<span class="w-2 h-2 rounded-full ${type === 'success' ? 'bg-emerald-400' : (type === 'error' ? 'bg-red-400' : 'bg-amber-400')} shrink-0"></span><span>${message}</span>`;
            container.appendChild(toast);
            requestAnimationFrame(() => toast.classList.remove('translate-y-4', 'opacity-0'));
            setTimeout(() => {
                toast.classList.add('translate-y-4', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 2800);
        }
    </script>
<meta name="csrf-token" content="{{ csrf_token() }}"><script>window.BARISTA_API_BASE = @json(url('/barista/api'));</script><script src="{{ asset('js/kds.js') }}" defer></script></body>
</html>
