<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin  - SmartCafe</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#090d16',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom scrollbar for sleek UI */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .tab-content { display: none; animation: fadeIn 0.25s ease-out; }
        .tab-content.active { display: block; }
        .subtab-content { display: none; animation: fadeIn 0.2s ease-out; }
        .subtab-content.active { display: block; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-indigo-600 selection:text-white">

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <div class="flex h-screen overflow-hidden">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-30 hidden lg:hidden"></div>

        <!-- SIDEBAR (7 Phân hệ điều hướng chính) -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-72 bg-navy-900 text-slate-300 flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static lg:inset-auto shadow-xl">
            <!-- Brand & Scope Header -->
            <div class="p-5 border-b border-slate-800">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-emerald-500 flex items-center justify-center text-white font-display font-bold text-xl shadow-lg shadow-indigo-500/20">
                            K
                        </div>
                        <div>
                            <span class="font-display font-bold text-white text-lg tracking-tight block leading-none">KAVA CHAIN</span>
                            <span class="text-[11px] uppercase tracking-wider text-indigo-400 font-semibold mt-1 block">Admin Portal</span>
                        </div>
                    </div>
                    <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white p-1">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Permission Scope Indicator Box -->
                <div class="mt-4 p-3 rounded-xl bg-slate-800/80 border border-slate-700/80">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Phạm vi phân quyền</span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Admin
                        </span>
                    </div>
                    <div class="flex items-center gap-2 text-white font-semibold text-sm mt-1.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-indigo-400 shrink-0"></i>
                        <span class="truncate" id="sidebar-store-name">SmartCafe</span>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu (7 Modules) -->
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
                <p class="px-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Quản trị cơ sở (7 Phân hệ)</p>

                <!-- 1. Tổng quan & Doanh thu/KPI -->
                <button onclick="switchTab('overview')" data-tab="overview" class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all bg-indigo-600 text-white shadow-md shadow-indigo-950/50">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Tổng quan & Doanh thu/KPI</span>
                    </div>
                </button>

                <!-- 2. Nhân sự, Ca làm & Bảng lương -->
                <button onclick="switchTab('staff')" data-tab="staff" class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-all">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Nhân sự, Ca làm & Lương</span>
                    </div>
                    <span id="sidebar-staff-count" class="text-xs bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 px-2 py-0.5 rounded-md font-semibold">18</span>
                </button>

                <!-- 3. Sản phẩm & Menu quán -->
                <button onclick="switchTab('products')" data-tab="products" class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-all">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="coffee" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Sản phẩm & Định mức BOM</span>
                    </div>
                    <span id="badge-out-of-stock" class="text-xs bg-rose-500/20 text-rose-400 border border-rose-500/30 px-2 py-0.5 rounded-md font-semibold">2 hết</span>
                </button>

                <!-- 4. Kho hàng (Nhập/Xuất/Tồn) -->
                <button onclick="switchTab('inventory')" data-tab="inventory" class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-all">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="warehouse" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Kho hàng (Nhập/Xuất/Tồn)</span>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                </button>

                <!-- 5. Hóa đơn quán -->
                <button onclick="switchTab('invoices')" data-tab="invoices" class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-all">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="receipt" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Hóa đơn quán</span>
                    </div>
                    <span id="badge-pending-inv" class="text-xs bg-rose-500/20 text-rose-400 border border-rose-500/30 px-2 py-0.5 rounded-md font-semibold">2 duyệt</span>
                </button>

                <!-- 6. Đơn nhập Nhà cung cấp -->
                <button onclick="switchTab('suppliers')" data-tab="suppliers" class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-all">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="truck" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Đơn nhập Nhà cung cấp</span>
                    </div>
                    <span id="badge-pending-po" class="text-xs bg-sky-500/20 text-sky-400 border border-sky-500/30 px-2 py-0.5 rounded-md font-semibold">2</span>
                </button>

                <!-- 7. Báo cáo điều hành ngày -->
                <button onclick="switchTab('reports')" data-tab="reports" class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-all">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="clipboard-check" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Báo cáo điều hành ngày</span>
                    </div>
                </button>
            <a href="{{ route('admin.management') }}" class="block text-slate-300 px-4 py-3 hover:bg-slate-800">Quản trị hệ thống &amp; KPI</a></nav>

            <!-- Footer Profile -->
            <div class="p-4 border-t border-slate-800 bg-navy-950/50">
                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name=Minh+Tran&background=4f46e5&color=fff&bold=true" onerror="this.src='https://placehold.co/40x40/4f46e5/ffffff?text=MT'" alt="Admin" class="w-10 h-10 rounded-full ring-2 ring-indigo-500/40">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">Admin </p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" title="Đăng xuất" class="text-slate-400 hover:text-rose-400 p-1.5"><i data-lucide="log-out" class="w-4 h-4"></i></button></form>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT WRAPPER -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- TOP HEADER -->
            <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-4 z-20 shadow-sm">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 id="header-store-title" class="font-display font-bold text-lg sm:text-xl text-slate-900">SmartCafe</h1>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-indigo-600"></i>
                                Vai trò: Admin
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5 hidden sm:block">Địa chỉ: 24 Hàng Bài, Hoàn Kiếm • Trạng thái: <span class="text-emerald-600 font-semibold">Đang mở cửa (06:30 - 23:00)</span></p>
                    </div>
                </div>

                <!-- Right Controls: Smart BOM Alert Pill + Period Filter -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <button id="header-bom-alert" onclick="switchTab('products')" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition-colors">
                        <i data-lucide="alert-octagon" class="w-3.5 h-3.5 text-rose-600 animate-pulse"></i>
                        <span id="header-bom-alert-text">2 món ngưng bán do hết nguyên liệu</span>
                    </button>

                    <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200" id="period-selector">
                        <button onclick="changePeriod('today', this)" class="period-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-sm transition-all">Hôm nay</button>
                        <button onclick="changePeriod('week', this)" class="period-btn px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all">Tuần này</button>
                        <button onclick="changePeriod('month', this)" class="period-btn px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all">Tháng 11/2026</button>
                    </div>

                    <button onclick="switchTab('invoices')" class="relative p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors" title="Thông báo cần xử lý">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
                    </button>
                </div>
            </header>

            <!-- SCROLLABLE MAIN WORKSPACE -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 space-y-6">

                <!-- ===================================================================== -->
                <!-- TAB 3: SẢN PHẨM & ĐỊNH MỨC NGUYÊN LIỆU (BOM - BILL OF MATERIALS)      -->
                <!-- ===================================================================== -->
                <section id="tab-products" class="tab-content space-y-6">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h2 class="font-display font-bold text-xl text-slate-900">Sản phẩm & Định mức Nguyên liệu (Recipe / BOM)</h2>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">Liên kết tự động với Kho quán</span>
                            </div>
                            <p class="text-sm text-slate-500 mt-1">Hệ thống tự động đối chiếu công thức từng món với tồn kho thực tế để xác định chính xác món nào hết do thiếu nguyên liệu gì.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick="switchTab('inventory')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-sm transition-colors">
                                <i data-lucide="warehouse" class="w-4 h-4 text-indigo-600"></i>
                                <span>Kiểm tra Kho nguyên liệu</span>
                            </button>
                        </div>
                    </div>

                    <!-- Dynamic Smart Alert Box for Affected Products -->
                    <div id="products-bom-banner" class="bg-rose-50 border border-rose-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="package-x" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-rose-950" id="products-bom-banner-title">Phát hiện sản phẩm bị ảnh hưởng do thiếu hụt nguyên liệu trong kho!</h4>
                                <p class="text-xs text-rose-800 mt-0.5" id="products-bom-banner-desc">Khi nhập bổ sung nguyên liệu đủ định mức ở phân hệ Kho hàng, các món này sẽ tự động sẵn sàng mở bán lại.</p>
                            </div>
                        </div>
                        <button onclick="openQuickRestockFromBanner()" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold whitespace-nowrap self-start sm:self-center shadow-sm transition-colors">
                            + Nhập bù nguyên liệu thiếu ngay
                        </button>
                    </div>

                    <!-- Filter Bar -->
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                        <div class="flex flex-wrap items-center gap-2">
                            <button onclick="filterProducts('all', this)" class="prod-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white">Tất cả sản phẩm</button>
                            <button onclick="filterProducts('available', this)" class="prod-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-emerald-50 text-emerald-700 hover:bg-emerald-100">✅ Đang mở bán</button>
                            <button onclick="filterProducts('low', this)" class="prod-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-amber-50 text-amber-700 hover:bg-amber-100">⚠️ Sắp hết (Thiếu nguyên liệu)</button>
                            <button onclick="filterProducts('out', this)" class="prod-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100">🚫 Tạm ngưng / Hết nguyên liệu</button>
                        </div>
                        <div class="relative w-full sm:w-64">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                            <input type="text" id="prod-search" onkeyup="renderProductsTable()" placeholder="Tìm tên món hoặc nguyên liệu..." class="w-full pl-9 pr-3 py-1.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Product BOM Cards Grid -->
                    <div id="products-bom-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                        <!-- Rendered dynamically by JS -->
                    </div>
                </section>

                <!-- ===================================================================== -->
                <!-- TAB 4: KHO HÀNG (NHẬP / XUẤT / TỒN QUÁN)                         -->
                <!-- ===================================================================== -->
                <section id="tab-inventory" class="tab-content space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="font-display font-bold text-xl text-slate-900">Kho hàng quán (Nhập / Xuất / Tồn & Liên kết món)</h2>
                            <p class="text-sm text-slate-500">Kiểm soát tồn kho nguyên vật liệu, xem trước các món bị ảnh hưởng và nhập bổ sung trực tiếp.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <button onclick="openStockIOModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition-colors">
                                <i data-lucide="arrow-left-right" class="w-4 h-4"></i>
                                <span>Tạo phiếu Nhập / Xuất kho</span>
                            </button>
                        </div>
                    </div>

                    <!-- Dynamic Low Stock Warning Banner -->
                    <div id="inventory-warning-banner" class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-amber-900" id="inventory-warning-title">Cảnh báo nguyên vật liệu hết hoặc dưới định mức an toàn</h4>
                                <p class="text-xs text-amber-800 mt-0.5" id="inventory-warning-desc">Bấm nút "+ Nhập nhanh" ngay trên từng dòng nguyên liệu để bổ sung tồn kho và tự động mở bán lại các món liên quan.</p>
                            </div>
                        </div>
                        <button onclick="showToast('Đã gửi yêu cầu cấp bù toàn bộ nguyên liệu thiếu tới Kho Tổng!', 'success')" class="px-3.5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold whitespace-nowrap self-start sm:self-center transition-colors">
                            Gửi yêu cầu Kho Tổng
                        </button>
                    </div>

                    <!-- Inventory Detail Table -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                            <h3 class="font-display font-bold text-base text-slate-900">Bảng cân đối tồn kho quán & Món ăn phụ thuộc</h3>
                            <span class="text-xs text-slate-500">Tiêu hao theo đơn đã thanh toán và giao dịch xuất kho</span>
                        </div>
                        <div class="px-5 py-3 text-xs text-slate-600 bg-indigo-50 border-b border-indigo-100">Số lượng đã bán = lượng xuất kho có liên kết món đã thanh toán. Tồn thực tế là tồn trên hệ thống, chưa phải kết quả kiểm kê. <span id="missing-stock-deductions" class="font-semibold text-amber-700"></span></div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[1120px]">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                        <th class="py-3.5 px-5 font-semibold">Mã & Tên nguyên vật liệu</th>
                                        <th class="py-3.5 px-3 font-semibold text-right">Tồn đầu</th>
                                        <th class="py-3.5 px-3 font-semibold text-right text-emerald-700">+ Nhập</th>
                                        <th class="py-3.5 px-3 font-semibold text-right text-rose-700">- Xuất</th>
                                        <th class="py-3.5 px-3 font-semibold text-right text-indigo-700">Bán hôm nay</th>
                                        <th class="py-3.5 px-3 font-semibold text-right text-indigo-700">Bán tháng này</th>
                                        <th class="py-3.5 px-3 font-semibold text-right">Tồn thực tế</th>
                                        <th class="py-3.5 px-4 font-semibold">Sản phẩm sử dụng (BOM)</th>
                                        <th class="py-3.5 px-4 font-semibold">Tình trạng</th>
                                        <th class="py-3.5 px-5 font-semibold text-right">Thao tác nhanh</th>
                                    </tr>
                                </thead>
                                <tbody id="inventory-table-body" class="divide-y divide-slate-100 text-sm">
                                    <!-- Rendered by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- ===================================================================== -->
                <!-- TAB 1: TỔNG QUAN & DOANH THU / KPI QUÁN                          -->
                <!-- ===================================================================== -->
                <section id="tab-overview" class="tab-content active space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Doanh thu quán</span>
                                <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center"><i data-lucide="wallet" class="w-4 h-4"></i></span>
                            </div>
                            <div class="mt-3 flex items-baseline gap-2">
                                <span id="kpi-revenue" class="font-display font-extrabold text-2xl text-slate-900">28.450.000₫</span>
                                <span id="kpi-revenue-trend" class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">+12.4%</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1.5">So với cùng kỳ ngày hôm qua</p>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tổng số đơn hàng</span>
                                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"><i data-lucide="shopping-bag" class="w-4 h-4"></i></span>
                            </div>
                            <div class="mt-3 flex items-baseline gap-2">
                                <span id="kpi-orders" class="font-display font-extrabold text-2xl text-slate-900">342 đơn</span>
                                <span class="text-xs font-semibold text-slate-600">TB: <strong id="kpi-aov">83.180₫</strong></span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1.5">Theo thanh toán hoàn tất</p>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">KPI được giao</span>
                                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center"><i data-lucide="target" class="w-4 h-4"></i></span>
                            </div>
                            <div class="mt-3 flex items-baseline justify-between">
                                <span class="font-display font-extrabold text-2xl text-slate-900" id="kpi-progress">—</span>
                                <span class="text-xs font-semibold text-amber-700" id="kpi-amount">—</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2 rounded-full mt-2 overflow-hidden">
                                <div class="bg-indigo-600 h-full rounded-full" id="kpi-bar" style="width: 0%"></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Quỹ lương dự kiến tháng</span>
                                <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center"><i data-lucide="users" class="w-4 h-4"></i></span>
                            </div>
                            <div class="mt-3 flex items-baseline gap-2">
                                <span id="overview-labor-ratio" class="font-display font-extrabold text-2xl text-slate-900">—</span>
                            </div>
                            <p id="labor-detail" class="text-xs text-slate-500 mt-1.5">—</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2 bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 id="chart-main-title" class="font-display font-bold text-base text-slate-900">Biểu đồ doanh thu theo khung giờ (Hôm nay)</h3>
                                    <p class="text-xs text-slate-500">Dữ liệu thanh toán của quán</p>
                                </div>
                            </div>
                            <div class="h-64">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                            <div>
                                <h3 class="font-display font-bold text-base text-slate-900">Cơ cấu nhóm sản phẩm</h3>
                                <p class="text-xs text-slate-500">Tỷ trọng giá trị món đã thanh toán (trước giảm giá cấp đơn)</p>
                            </div>
                            <div class="h-44 my-2">
                                <canvas id="categoryChart"></canvas>
                            </div>
                            <div id="category-legend" class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-slate-100"></div>
                        </div>
                    </div>
                    <div class="mt-6 bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                        <h3 class="font-bold text-slate-900">KPI của quán & tiến độ hoàn thành</h3>
                        <p class="text-xs text-slate-500 mt-1">Mục tiêu theo kỳ được giao, không phụ thuộc bộ lọc doanh thu.</p>
                        <div class="overflow-x-auto mt-4"><table class="w-full text-sm text-left"><thead class="bg-slate-50"><tr><th class="p-3">Kỳ KPI</th><th class="p-3">Mục tiêu</th><th class="p-3">Thực đạt</th><th class="p-3">Còn thiếu</th><th class="p-3">Tiến độ</th><th class="p-3">Trạng thái</th></tr></thead><tbody id="target-history"></tbody></table></div>
                    </div>
                </section>

                <!-- ===================================================================== -->
                <!-- TAB 2: NHÂN SỰ, CA LÀM VIỆC & BẢNG LƯƠNG QUÁN                    -->
                <!-- ===================================================================== -->
                <section id="tab-staff" class="tab-content space-y-6">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div>
                            <h2 class="font-display font-bold text-xl text-slate-900">Quản lý Nhân sự, Phân ca & Bảng lương Quán</h2>
                            <p class="text-sm text-slate-500">Quản lý hồ sơ nhân viên cơ sở, xếp lịch ca tuần và tính lương thực lĩnh theo chấm công.</p>
                        </div>
                        <button onclick="openModal('modal-add-staff')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition-colors self-start">
                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                            <span>Thêm nhân viên mới</span>
                        </button>
                    </div>

                    <!-- HR Summary KPIs -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
                            <span class="text-xs font-semibold text-slate-500 uppercase">Tổng nhân sự cơ sở</span>
                            <p id="hr-kpi-total" class="font-display font-bold text-2xl text-slate-900 mt-1">9</p>
                            <p id="hr-kpi-split" class="text-xs text-slate-500 mt-1">25.000đ/giờ</p>
                        </div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
                            <span class="text-xs font-semibold text-slate-500 uppercase">Đang trong ca trực</span>
                            <p id="hr-kpi-onshift" class="font-display font-bold text-2xl text-emerald-600 mt-1">5</p>
                            <p class="text-xs text-slate-500 mt-1">Đảm bảo đủ định mức quầy</p>
                        </div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
                            <span class="text-xs font-semibold text-slate-500 uppercase">Tổng giờ công tuần</span>
                            <p id="hr-kpi-hours" class="font-display font-bold text-2xl text-indigo-600 mt-1">364h</p>
                            <p class="text-xs text-slate-500 mt-1">Tuần 16/11 - 22/11/2026</p>
                        </div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
                            <span class="text-xs font-semibold text-slate-500 uppercase">Tổng quỹ lương kỳ này</span>
                            <p id="hr-kpi-payroll" class="font-display font-bold text-xl text-slate-900 mt-1">68.450.000₫</p>
                            <p class="text-xs text-emerald-600 font-medium mt-1">Tự động tính từ bảng công</p>
                        </div>
                    </div>

                    <!-- Sub-navigation Tabs -->
                    <div class="inline-flex flex-wrap gap-1.5 p-1.5 rounded-2xl bg-slate-200/70 border border-slate-200">
                        <button onclick="switchStaffSubTab('roster', this)" class="staff-subtab-btn flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-white text-indigo-700 shadow-sm transition-all">
                            <i data-lucide="users" class="w-3.5 h-3.5"></i> Hồ sơ nhân viên
                        </button>
                        <button onclick="switchStaffSubTab('schedule', this)" class="staff-subtab-btn flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 transition-all">
                            <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i> Lịch phân ca tuần (7 ngày)
                        </button>
                        <button class="staff-subtab-btn px-4 py-2 text-xs" onclick="switchStaffSubTab('preferences',this);renderPreferences()">Nguyện vọng</button><button onclick="switchStaffSubTab('payroll', this)" class="staff-subtab-btn flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 transition-all">
                            <i data-lucide="banknote" class="w-3.5 h-3.5"></i> Bảng lương & Chấm công
                        </button>
                    </div>

                    <!-- Subtab 2.1: Hồ sơ nhân viên -->
                    <div id="subtab-roster" class="subtab-content active space-y-4">
                        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                            <div class="flex flex-wrap items-center gap-2">
                                <button onclick="filterStaff('all', this)" class="staff-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white">Tất cả</button>
                                <button onclick="filterStaff('Đang trong ca', this)" class="staff-filter-btn px-3 py-1.5 rounded-xl text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200">Đang trong ca</button>
                            </div>
                            <input type="text" id="staff-search" onkeyup="renderStaffTable()" placeholder="Tìm tên, mã NV, vị trí..." class="w-full sm:w-64 px-3.5 py-1.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500">
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[760px]">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                        <th class="py-3.5 px-5 font-semibold">Nhân viên</th>
                                        <th class="py-3.5 px-4 font-semibold">Vị trí</th>
                                        <th class="py-3.5 px-4 font-semibold">Hợp đồng</th>
                                        <th class="py-3.5 px-4 font-semibold text-right">Mức lương định mức</th>
                                        <th class="py-3.5 px-4 font-semibold">Trạng thái hiện tại</th>
                                        <th class="py-3.5 px-5 font-semibold text-right">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="staff-table-body" class="divide-y divide-slate-100 text-sm"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Subtab 2.2: Ma trận lịch phân ca 7 ngày -->
                    <div id="subtab-schedule" class="subtab-content space-y-4">
                        <!-- Sunday End-of-Week Reminder Banner -->
                        <div id="sunday-schedule-reminder" class="bg-gradient-to-r from-indigo-900 via-indigo-800 to-slate-900 text-white rounded-2xl p-4 sm:p-5 shadow-md border border-indigo-700/60 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-amber-400/20 border border-amber-400/40 text-amber-300 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="bell-ring" class="w-5 h-5 animate-bounce"></i>
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-400 text-slate-950">Nhắc nhở cuối Chủ Nhật</span>
                                        <span id="sunday-reminder-status" class="text-xs font-semibold text-amber-200">Hôm nay là Chủ Nhật (22/11) • Hạn chốt lịch tuần sau: 21:00 tối nay</span>
                                    </div>
                                    <h4 id="sunday-reminder-title" class="font-display font-bold text-base text-white mt-1">Chưa chốt lịch phân ca Tuần kế tiếp (23/11 - 29/11/2026)!</h4>
                                    <p id="sunday-reminder-desc" class="text-xs text-indigo-200 mt-0.5">Vui lòng rà soát các ca còn trống/thiếu nhân sự của tuần mới, chỉnh sửa và bấm "Chốt & Gửi lịch tuần mới" để nhân viên nhận thông báo ca trực sáng mai.</p>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <button type="button" onclick="switchScheduleWeek('next')" id="btn-switch-next-week" class="px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/20 text-xs font-semibold transition-colors">
                                    Mở lịch Tuần sau (23/11 - 29/11)
                                </button>
                                <button type="button" onclick="publishNextWeekSchedule()" id="btn-publish-next-week" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold shadow-sm transition-colors">
                                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                    <span>Chốt & Gửi lịch tuần mới</span>
                                </button>
                            </div>
                        </div>

                        <!-- Week Switcher & Controls -->
                        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200">
                                    <button type="button" onclick="switchScheduleWeek('current')" id="week-tab-current" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-sm transition-all">
                                        Tuần này (16/11 - 22/11)
                                    </button>
                                    <button type="button" onclick="switchScheduleWeek('next')" id="week-tab-next" class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all flex items-center gap-1.5">
                                        <span>Tuần sau (23/11 - 29/11)</span>
                                        <span id="next-week-dot" class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                                    </button>
                                </div>

                                <div id="schedule-alert-box" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                    <span id="schedule-alert-text">Cảnh báo: Ca Chiều Thứ 7 mới có 1/2 Pha chế!</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <select id="schedule-role-filter" onchange="renderScheduleMatrix()" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700"><option value="all">Tất cả bộ phận</option></select>
                                <button type="button" onclick="copyCurrentToNextWeek()" class="px-3.5 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-xs font-semibold transition-colors">
                                    Sao chép từ tuần này sang tuần sau
                                </button>
                                <button type="button" onclick="addSchedule()" class="px-3 py-2 bg-indigo-600 text-white rounded-xl text-xs">+ Thêm lịch làm</button>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[980px] text-xs">
                                <thead id="schedule-matrix-head">
                                    <tr class="bg-slate-50 text-slate-600 uppercase tracking-wider border-b border-slate-200">
                                        <th class="py-3.5 px-4 font-bold sticky left-0 bg-slate-50 z-10 border-r border-slate-200 min-w-[180px]">Nhân viên</th>
                                        <th class="py-3 px-2 text-center font-semibold">Thứ 2<br><span class="text-[10px] font-normal text-slate-400">16/11</span></th>
                                        <th class="py-3 px-2 text-center font-semibold">Thứ 3<br><span class="text-[10px] font-normal text-slate-400">17/11</span></th>
                                        <th class="py-3 px-2 text-center font-semibold">Thứ 4<br><span class="text-[10px] font-normal text-slate-400">18/11</span></th>
                                        <th class="py-3 px-2 text-center font-semibold">Thứ 5<br><span class="text-[10px] font-normal text-slate-400">19/11</span></th>
                                        <th class="py-3 px-2 text-center font-semibold">Thứ 6<br><span class="text-[10px] font-normal text-slate-400">20/11</span></th>
                                        <th class="py-3 px-2 text-center font-semibold bg-amber-50/50 text-amber-900">Thứ 7<br><span class="text-[10px] font-normal">21/11</span></th>
                                        <th class="py-3 px-2 text-center font-semibold bg-indigo-50/50 text-indigo-900">Chủ Nhật<br><span class="text-[10px] font-normal">22/11</span></th>
                                        <th class="py-3.5 px-4 text-right font-bold border-l border-slate-200">Tổng tuần</th>
                                    </tr>
                                </thead>
                                <tbody id="schedule-matrix-body" class="divide-y divide-slate-100"></tbody>
                                <tfoot id="schedule-matrix-footer" class="bg-slate-100 font-semibold text-slate-700 border-t border-slate-200"></tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Subtab 2.3: Bảng lương & Chấm công -->
                    <div id="subtab-preferences" class="subtab-content"><div class="bg-white p-5 rounded-2xl border"><h3 class="font-bold">Nguyện vọng đăng ký ca</h3><select id="pref-week" onchange="renderPreferences()" class="border rounded p-2 my-3"><option value="0">Tuần này</option><option value="7">Tuần sau</option></select><div id="preferences-table" class="overflow-x-auto"></div></div></div><div id="subtab-payroll" class="subtab-content space-y-4">
                        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                            <span id="payroll-approval-badge" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span> Trạng thái: Đang rà soát tại quán
                            </span>
                            <button id="btn-submit-payroll" onclick="approveAndSendPayroll()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition-colors">
                                <i data-lucide="send" class="w-4 h-4"></i>
                                <span>Xác nhận & Gửi Kế toán chuỗi</span>
                            </button>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[980px] text-sm">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                        <th class="py-3.5 px-4 font-semibold">Nhân viên</th>
                                        <th class="py-3.5 px-3 font-semibold text-center">Công thực tế</th>
                                        <th class="py-3.5 px-3 font-semibold text-right">Đơn giá lương</th>
                                        <th class="py-3.5 px-3 font-semibold text-right">Phụ cấp</th>
                                        <th class="py-3.5 px-3 font-semibold text-center">Giờ OT (x1.5)</th>
                                        <th class="py-3.5 px-3 font-semibold text-right">Thưởng KPI</th>
                                        <th class="py-3.5 px-3 font-semibold text-right">Khấu trừ</th>
                                        <th class="py-3.5 px-4 font-semibold text-right bg-emerald-50/60 text-emerald-900">Thực lĩnh</th>
                                        <th class="py-3.5 px-4 font-semibold text-right">Phiếu lương</th>
                                    </tr>
                                </thead>
                                <tbody id="payroll-table-body" class="divide-y divide-slate-100"></tbody>
                                <tfoot id="payroll-table-footer" class="bg-slate-900 text-white font-bold text-xs"></tfoot>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- ===================================================================== -->
                <!-- TAB 5: HÓA ĐƠN QUÁN                                              -->
                <!-- ===================================================================== -->
                <section id="tab-invoices" class="tab-content space-y-6">
                    <div>
                        <h2 class="font-display font-bold text-xl text-slate-900">Kiểm tra & Xử lý Hóa đơn quán</h2>
                        <p class="text-sm text-slate-500">Giám sát giao dịch POS, đối soát thanh toán QR/Ví điện tử và phê duyệt yêu cầu hủy/hoàn đơn tại cơ sở.</p>
                    </div>

                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                        <div class="flex flex-wrap items-center gap-2">
                            <button onclick="filterInvoices('all', this)" class="inv-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white">Tất cả hóa đơn</button>
                            <button onclick="filterInvoices('Yêu cầu hoàn/hủy', this)" class="inv-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200">Yêu cầu hoàn/hủy</button>
                            <button onclick="filterInvoices('Chờ xử lý', this)" class="inv-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200">Chờ xử lý</button>
                            <button onclick="filterInvoices('Thành công', this)" class="inv-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200">Thành công</button>
                        </div>
                        <input type="text" id="inv-search" onkeyup="renderInvoicesTable()" placeholder="Tìm mã hóa đơn, thu ngân..." class="w-full sm:w-64 px-3.5 py-1.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500">
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[780px] text-sm">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                    <th class="py-3.5 px-5 font-semibold">Mã HĐ</th>
                                    <th class="py-3.5 px-4 font-semibold">Thời gian</th>
                                    <th class="py-3.5 px-4 font-semibold">Thu ngân</th>
                                    <th class="py-3.5 px-4 font-semibold">Thanh toán</th>
                                    <th class="py-3.5 px-4 font-semibold text-right">Tổng tiền</th>
                                    <th class="py-3.5 px-4 font-semibold">Trạng thái</th>
                                    <th class="py-3.5 px-5 font-semibold text-right">Xử lý</th>
                                </tr>
                            </thead>
                            <tbody id="invoices-table-body" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>
                </section>

                <!-- ===================================================================== -->
                <!-- TAB 6: ĐƠN NHẬP NHÀ CUNG CẤP                                          -->
                <!-- ===================================================================== -->
                <section id="tab-suppliers" class="tab-content space-y-6">
                    <div>
                        <h2 class="font-display font-bold text-xl text-slate-900">Theo dõi Đơn nhập hàng từ Nhà cung cấp</h2>
                        <p class="text-sm text-slate-500">Xác nhận nhận hàng thực tế tại quán để tự động cộng dồn vào tồn kho và mở bán lại các món liên quan.</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[820px] text-sm">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                    <th class="py-3.5 px-5 font-semibold">Mã đơn PO</th>
                                    <th class="py-3.5 px-4 font-semibold">Nhà cung cấp</th>
                                    <th class="py-3.5 px-4 font-semibold">Hàng hóa đặt giao</th>
                                    <th class="py-3.5 px-4 font-semibold">Dự kiến giao</th>
                                    <th class="py-3.5 px-4 font-semibold">Trạng thái</th>
                                    <th class="py-3.5 px-5 font-semibold text-right">Xác nhận kho</th>
                                </tr>
                            </thead>
                            <tbody id="po-table-body" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>
                </section>

                <!-- ===================================================================== -->
                <!-- TAB 7: BÁO CÁO ĐIỀU HÀNH NGÀY                                         -->
                <!-- ===================================================================== -->
                <section id="tab-reports" class="tab-content space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="font-display font-bold text-xl text-slate-900">Báo cáo điều hành & Đối soát cuối ngày</h2>
                            <p class="text-sm text-slate-500">Tổng hợp doanh thu két tiền mặt, chuyển khoản và tình hình vận hành gửi về Tổng công ty.</p>
                        </div>
                        <button onclick="exportDailyReport()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition-colors self-start">
                            <i data-lucide="file-down" class="w-4 h-4"></i>
                            <span>Chốt sổ & Gửi báo cáo ngày</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                            <span class="text-xs font-semibold text-slate-500 uppercase">Tiền mặt tại két cuối ca</span>
                            <p class="font-display font-bold text-2xl text-slate-900 mt-1">11.240.000₫</p>
                            <p class="text-xs text-emerald-600 font-medium mt-1">Khớp 100% với sổ thu ngân</p>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                            <span class="text-xs font-semibold text-slate-500 uppercase">Thanh toán QR / Thẻ POS</span>
                            <p class="font-display font-bold text-2xl text-indigo-600 mt-1">17.210.000₫</p>
                            <p class="text-xs text-slate-500 mt-1">Đã đối soát sao kê ngân hàng</p>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                            <span class="text-xs font-semibold text-slate-500 uppercase">Tỷ lệ hao hụt nguyên liệu</span>
                            <p class="font-display font-bold text-2xl text-emerald-600 mt-1">0.32%</p>
                            <p class="text-xs text-slate-500 mt-1">Trong ngưỡng cho phép (&lt; 0.8%)</p>
                        </div>
                    </div>
                </section>

            </main>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODALS (Thêm NV, Gán/Đổi ca, Payslip, Chi tiết BOM, Kho, Hóa đơn)    -->
    <!-- ===================================================================== -->

    <!-- Modal: Chi tiết Công thức & Tồn kho Nguyên liệu (Recipe / BOM Modal) -->
    <div id="modal-product-bom" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between pb-3.5 border-b border-slate-100 gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 id="bom-modal-title" class="font-display font-bold text-lg text-slate-900">Trà Sữa Trân Châu Đường Đen</h3>
                        <span id="bom-modal-status-badge" class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">Hết hàng (Do hết nguyên liệu)</span>
                    </div>
                    <p id="bom-modal-meta" class="text-xs text-slate-500 mt-1">Mã món: SP-01 • Danh mục: Trà sữa • Giá bán: 55.000₫</p>
                </div>
                <button onclick="closeModal('modal-product-bom')" class="text-slate-400 hover:text-slate-600 p-1"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <!-- Capacity Summary Box -->
            <div id="bom-modal-capacity-box" class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Khả năng phục vụ từ tồn kho hiện tại</p>
                    <p id="bom-modal-max-servings" class="font-display font-bold text-lg text-slate-900 mt-0.5">0 ly có thể pha chế</p>
                </div>
                <div id="bom-modal-bottleneck" class="text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-xl">
                    Nguyên liệu giới hạn: Trân châu đen (0 kg)
                </div>
            </div>

            <!-- BOM Ingredients Table -->
            <div class="mt-4 overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                            <th class="py-2.5 px-3.5 font-semibold">Nguyên liệu cấu thành</th>
                            <th class="py-2.5 px-3 font-semibold text-right">Định lượng / món</th>
                            <th class="py-2.5 px-3 font-semibold text-right">Tồn kho CN</th>
                            <th class="py-2.5 px-3 font-semibold text-center">Làm được tối đa</th>
                            <th class="py-2.5 px-3.5 font-semibold text-right">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody id="bom-modal-tbody" class="divide-y divide-slate-100">
                        <!-- Rendered dynamically -->
                    </tbody>
                </table>
            </div>

            <!-- Footer Actions -->
            <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <button id="bom-modal-manual-toggle" type="button" onclick="toggleManualStopFromModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                    Tạm ngưng bán thủ công
                </button>
                <div class="flex flex-wrap items-center gap-2">
                    <button id="bom-modal-restock-btn" type="button" onclick="requestRestockFromBomModal()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition-colors">
                        <i data-lucide="package-plus" class="w-4 h-4"></i>
                        <span>Tạo yêu cầu nhập nguyên liệu thiếu</span>
                    </button>
                    <button type="button" onclick="closeModal('modal-product-bom')" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 1A: Thêm Nhân Viên Mới Vào  -->
    <div id="modal-add-staff" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-display font-bold text-lg text-slate-900">Thêm nhân viên mới vào quán</h3>
                <button onclick="closeModal('modal-add-staff')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="handleAddNewStaff(event)" class="mt-4 space-y-3.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Họ và tên nhân viên</label>
                    <input type="text" id="new-staff-name" required placeholder="VD: Nguyễn Văn An" class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Vị trí chuyên môn</label>
                        <select id="new-staff-role" class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-indigo-500"><option value="">Chọn chức vụ</option></select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Hình thức tính lương</label>
                        <input value="Theo giờ" readonly class="w-full rounded-xl border border-slate-200 p-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label id="new-staff-rate-label" class="block text-xs font-semibold text-slate-700 mb-1">Đơn giá cố định (VNĐ/giờ)</label>
                    <input type="number" id="new-staff-rate" required value="25000" readonly class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-indigo-500">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-add-staff')" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Lưu hồ sơ nhân viên</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 1B: Gán / Đổi Ca Trong Ma Trận Phân Ca -->
    <div id="modal-staff-profile" class="fixed inset-0 bg-slate-900/60 z-50 hidden items-center justify-center p-4"><section role="dialog" aria-modal="true" aria-labelledby="staff-profile-title" class="bg-white rounded-2xl shadow-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto"><header class="flex items-center justify-between px-6 py-4 border-b border-slate-100"><div><h3 id="staff-profile-title" class="text-lg font-bold text-slate-900">Hồ sơ nhân viên</h3><p class="text-xs text-slate-500 mt-1">Quản lý thông tin nhân sự quán</p></div><button type="button" aria-label="Đóng" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500" onclick="closeModal('modal-staff-profile')"><i data-lucide="x" class="w-5 h-5"></i></button></header><div id="staff-profile-body" class="p-6"></div></section></div><div id="modal-add-schedule" class="fixed inset-0 bg-slate-900/60 z-50 hidden items-center justify-center p-4"><div class="bg-white rounded-2xl p-6 w-full max-w-md"><button class="float-right" onclick="closeModal('modal-add-schedule')">Đóng</button><h3 class="font-bold mb-4">Thêm lịch làm</h3><div id="add-schedule-body" class="space-y-3"></div></div></div><div id="modal-cell-shift" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-display font-bold text-lg text-slate-900">Phân ca / Đổi ca làm việc</h3>
                    <p id="cell-shift-subtitle" class="text-xs text-indigo-600 font-semibold mt-0.5">Nhân viên: Lê Quốc Bảo • Thứ 2 (16/11)</p>
                </div>
                <button onclick="closeModal('modal-cell-shift')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="mt-4 space-y-2.5">
                <p class="text-xs font-semibold text-slate-600 mb-2">Chọn khung ca áp dụng cho ngày này:</p>

                <div id="dynamic-shifts" class="space-y-2"></div>
            </div>
        </div>
    </div>

    <!-- Modal 1C: Phiếu Lương Chi Tiết Nhân Viên (Payslip Modal) -->
    <div id="modal-payslip" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-display font-bold text-lg text-slate-900">Phiếu Lương Chi Tiết (Payslip)</h3>
                        <p id="payslip-period" class="text-xs text-slate-500">Kỳ lương Tháng 11/2026 • CN Hoàn Kiếm</p>
                    </div>
                </div>
                <button onclick="closeModal('modal-payslip')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <div id="payslip-content" class="mt-4 space-y-4 text-sm">
                <!-- Populated by JS -->
            </div>

            <div class="mt-5 pt-3 border-t border-slate-100 flex justify-between items-center">
                <button onclick="showToast('Đã xuất phiếu lương PDF gửi cho nhân viên!', 'success')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i data-lucide="printer" class="w-4 h-4"></i> In / Gửi phiếu lương
                </button>
                <button onclick="closeModal('modal-payslip')" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold">Đóng</button>
            </div>
        </div>
    </div>

    <!-- Modal 2: Tạo phiếu Nhập / Xuất kho nội bộ -->
    <div id="modal-stock-io" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-display font-bold text-lg text-slate-900">Tạo phiếu Nhập / Xuất kho quán</h3>
                <button onclick="closeModal('modal-stock-io')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="handleStockIO(event)" class="mt-4 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Loại phiếu kho</label>
                    <select id="stock-io-type" class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-emerald-500">
                        <option value="in">+ Nhập kho bổ sung tại quán</option>
                        <option value="out">- Xuất kho pha chế / Xuất hủy hỏng</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nguyên vật liệu</label>
                    <select id="stock-io-item" class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-emerald-500">
                        <!-- Populated by JS -->
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Số lượng</label>
                    <input type="number" id="stock-io-qty" min="1" value="5" required class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lý do ghi nhận</label>
                    <input type="text" id="stock-io-note" placeholder="VD: Xuất pha chế ca chiều / Nhập bổ sung..." required class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-stock-io')" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">Đóng</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">Xác nhận ghi sổ kho</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 3: Chi tiết & Xử lý Hóa đơn -->
    <div id="modal-invoice-detail" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-display font-bold text-lg text-slate-900">Chi tiết hóa đơn <span id="modal-inv-id" class="text-emerald-600">#HD-8824</span></h3>
                    <p id="modal-inv-meta" class="text-xs text-slate-500 mt-0.5">22/11/2026 10:42 • Thu ngân: Nguyễn Lan Anh</p>
                </div>
                <button onclick="closeModal('modal-invoice-detail')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <div class="mt-4 space-y-4">
                <div class="bg-slate-50 rounded-xl p-3.5 space-y-2 text-sm" id="modal-inv-items">
                    <!-- Items populated by JS -->
                </div>

                <div class="flex items-center justify-between text-base font-bold text-slate-900 px-1">
                    <span>Tổng thanh toán:</span>
                    <span id="modal-inv-total" class="text-emerald-600">165.000₫</span>
                </div>

                <div id="modal-inv-reason-box" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800">
                    <strong>Lý do yêu cầu hoàn/hủy từ thu ngân:</strong> <span id="modal-inv-reason"></span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ghi chú xử lý của Admin </label>
                    <input type="text" id="modal-inv-admin-note" placeholder="Nhập ghi chú kiểm tra / xác nhận..." class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <div class="pt-2 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100">
                    <button type="button" onclick="showToast('Đang gửi lệnh in lại hóa đơn ra máy in quầy!', 'info')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        <i data-lucide="printer" class="w-4 h-4"></i> In lại hóa đơn
                    </button>
                    <div class="flex items-center gap-2" id="modal-inv-actions">
                        <!-- Action buttons injected by JS -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- JAVASCRIPT APPLICATION LOGIC & MOCK DATA                              -->
    <!-- ===================================================================== -->
    <script>
        // --- 1. MOCK DATA ---
        const periodData = {};

        // Comprehensive Staff + Shift Matrix (7 days: T2 -> CN) + Payroll Data
        let staffList = [];

        const shiftHoursMap = {
            'Sáng': 8,
            'Chiều': 8,
            'Tối/Gãy': 5,
            'Tăng cường': 12,
            'Off': 0
        };

        let currentWeekDates = [];
        let nextWeekDates = [];
        const dayLabelsShort = ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ Nhật'];

        let activeScheduleWeek = 'current'; // 'current' | 'next'
        let isNextWeekPublished = false;
        let editingCell = { staffId: null, dayIndex: null };

        let productList = [];

        let inventoryList = [];

        let purchaseOrders = [];

        let invoiceList = [];

        let currentStaffFilter = 'all';
        let currentProdFilter = 'all';
        let currentInvFilter = 'all';
        let selectedInvoiceId = null;
        let selectedBomProductId = null;
        let revenueChartInstance = null;
        let categoryChartInstance = null;
        // --- 7. TAB 3: PRODUCTS & RECIPE / BOM AUTO-SYNC ENGINE ---
        function getInventoryClosing(item) {
            const values = [item.open, item.inQty, item.outQty].map(Number);
            if (values.some(v => !Number.isFinite(v))) return null;
            return Math.max(0, Number((values[0] + values[1] - values[2]).toFixed(3)));
        }

        function evaluateProductBOM(prod) {
            let maxServings = Infinity;
            let zeroIngredients = [];
            let lowIngredients = [];
            let limitingIngredient = null;

            if (!Array.isArray(prod.bom) || prod.bom.length === 0) {
                return { overallStatus: 'unknown', maxServings: null, zeroIngredients: [], lowIngredients: [], limitingIngredient: null, details: [] };
            }
            const details = prod.bom.map(req => {
                const inv = inventoryList.find(i => i.code === req.code);
                if (!inv) {
                    maxServings = 0;
                    return { code: req.code, name: req.code, unit: '', reqQty: req.qty, stock: 0, min: 0, possibleServings: 0, status: 'out' };
                }
                const stock = getInventoryClosing(inv);
                const possibleServings = stock === null || !Number.isFinite(req.qty) || req.qty <= 0 ? 0 : Math.floor(stock / req.qty);

                if (possibleServings < maxServings) {
                    maxServings = possibleServings;
                    limitingIngredient = { name: inv.name, stock, unit: inv.unit };
                }

                let status = 'ok';
                if (stock === null || stock <= 0 || possibleServings === 0) {
                    status = 'out';
                    zeroIngredients.push({ code: inv.code, name: inv.name, stock, unit: inv.unit });
                } else if (stock < inv.min || possibleServings <= 15) {
                    status = 'low';
                    lowIngredients.push({ code: inv.code, name: inv.name, stock, unit: inv.unit });
                }

                return {
                    code: inv.code,
                    name: inv.name,
                    unit: inv.unit,
                    reqQty: req.qty,
                    stock,
                    min: inv.min,
                    possibleServings,
                    status
                };
            });

            if (maxServings === Infinity) maxServings = 0;

            let overallStatus = 'available'; // 'available' | 'low' | 'out' | 'manual_stop'
            if (zeroIngredients.length > 0 || maxServings === 0) {
                overallStatus = 'out';
            } else if (prod.manualStop) {
                overallStatus = 'manual_stop';
            } else if (lowIngredients.length > 0) {
                overallStatus = 'low';
            }

            return {
                overallStatus,
                maxServings,
                zeroIngredients,
                lowIngredients,
                limitingIngredient,
                details
            };
        }

        function filterProducts(filterType, btn) {
            currentProdFilter = filterType;
            document.querySelectorAll('.prod-filter-btn').forEach(b => {
                b.className = 'prod-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200';
            });
            btn.className = 'prod-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white';
            renderProductsTable();
        }

        function updateGlobalBomAlerts() {
            let outCount = 0;
            let lowCount = 0;
            let unknownCount = 0;
            const affectedNames = [];

            productList.forEach(p => {
                const evalRes = evaluateProductBOM(p);
                if (evalRes.overallStatus === 'out' || evalRes.overallStatus === 'manual_stop') {
                    outCount++;
                    affectedNames.push(p.name);
                } else if (evalRes.overallStatus === 'low') {
                    lowCount++;
                } else if (evalRes.overallStatus === 'unknown') {
                    unknownCount++;
                }
            });

            // Sidebar badge
            const sideBadge = document.getElementById('badge-out-of-stock');
            if (sideBadge) {
                if (outCount > 0) {
                    sideBadge.className = 'text-xs bg-rose-500/20 text-rose-400 border border-rose-500/30 px-2 py-0.5 rounded-md font-semibold';
                    sideBadge.textContent = `${outCount} hết`;
                } else if (lowCount > 0) {
                    sideBadge.className = 'text-xs bg-amber-500/20 text-amber-400 border border-amber-500/30 px-2 py-0.5 rounded-md font-semibold';
                    sideBadge.textContent = `${lowCount} sắp hết`;
                } else if (unknownCount > 0) {
                    sideBadge.className = 'text-xs bg-amber-500/20 text-amber-400 border border-amber-500/30 px-2 py-0.5 rounded-md font-semibold';
                    sideBadge.textContent = `${unknownCount} chưa có công thức`;
                } else {
                    sideBadge.className = 'text-xs bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 px-2 py-0.5 rounded-md font-semibold';
                    sideBadge.textContent = 'Đủ món';
                }
            }

            // Header alert pill
            const headerAlert = document.getElementById('header-bom-alert');
            const headerAlertText = document.getElementById('header-bom-alert-text');
            if (headerAlert && headerAlertText) {
                if (outCount > 0) {
                    headerAlert.classList.remove('hidden');
                    headerAlert.className = 'hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition-colors';
                    headerAlertText.textContent = `${outCount} món ngưng bán do hết nguyên liệu`;
                } else if (lowCount > 0) {
                    headerAlert.classList.remove('hidden');
                    headerAlert.className = 'hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold transition-colors';
                    headerAlertText.textContent = `${lowCount} món sắp thiếu nguyên liệu`;
                } else {
                    headerAlert.classList.add('hidden');
                }
            }

            // Products tab banner
            const banner = document.getElementById('products-bom-banner');
            const bannerTitle = document.getElementById('products-bom-banner-title');
            const bannerDesc = document.getElementById('products-bom-banner-desc');
            if (banner && bannerTitle && bannerDesc) {
                if (outCount > 0) {
                    banner.className = 'bg-rose-50 border border-rose-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
                    bannerTitle.textContent = `Cảnh báo: ${outCount} món đang tạm hết do thiếu nguyên liệu (${affectedNames.join(', ')})`;
                    bannerDesc.textContent = 'Hệ thống tự động khóa mở bán món khi nguyên liệu cấu thành bằng 0. Nhập bổ sung nguyên liệu để mở bán lại tự động.';
                } else if (lowCount > 0) {
                    banner.className = 'bg-amber-50 border border-amber-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
                    bannerTitle.textContent = `Lưu ý: Có ${lowCount} món có nguyên liệu dưới định mức an toàn trong kho quán`;
                    bannerDesc.textContent = 'Vui lòng theo dõi lượng tồn thực tế và tạo phiếu nhập kho bổ sung trước khung giờ cao điểm.';
                } else if (unknownCount > 0) {
                    banner.className = 'bg-amber-50 border border-amber-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
                    bannerTitle.textContent = `${unknownCount} món chưa có công thức định mức hợp lệ`;
                    bannerDesc.textContent = 'Cần kiểm tra công thức trong CSDL trước khi kết luận đủ nguyên liệu.';
                } else {
                    banner.className = 'bg-emerald-50 border border-emerald-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
                    bannerTitle.textContent = 'Tất cả nguyên liệu cấu thành menu đều đầy đủ tại quán!';
                    bannerDesc.textContent = '100% sản phẩm trong danh mục menu quán đang sẵn sàng phục vụ khách hàng.';
                }
            }
        }

        function renderProductsTable() {
            const keyword = document.getElementById('prod-search').value.toLowerCase();
            const grid = document.getElementById('products-bom-grid');
            updateGlobalBomAlerts();

            const filtered = productList.filter(p => {
                const evalRes = evaluateProductBOM(p);
                const ingredientNames = evalRes.details.map(d => d.name.toLowerCase()).join(' ');
                const matchSearch = p.name.toLowerCase().includes(keyword) || p.category.toLowerCase().includes(keyword) || ingredientNames.includes(keyword);
                if (!matchSearch) return false;

                if (currentProdFilter === 'all') return true;
                if (currentProdFilter === 'available') return evalRes.overallStatus === 'available';
                if (currentProdFilter === 'low') return evalRes.overallStatus === 'low';
                if (currentProdFilter === 'out') return evalRes.overallStatus === 'out' || evalRes.overallStatus === 'manual_stop';
                return true;
            });

            grid.innerHTML = filtered.map(p => {
                const evalRes = evaluateProductBOM(p);

                // Status badge & card border styling
                let cardBorder = 'border-slate-200/90';
                let statusBadge = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Đang mở bán</span>`;

                if (evalRes.overallStatus === 'out') {
                    cardBorder = 'border-rose-300 bg-rose-50/20';
                    statusBadge = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200"><span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>Hết hàng (Do hết nguyên liệu)</span>`;
                } else if (evalRes.overallStatus === 'manual_stop') {
                    cardBorder = 'border-slate-300 bg-slate-50/70';
                    statusBadge = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">Tạm ngưng bán thủ công</span>`;
                } else if (evalRes.overallStatus === 'unknown') {
                    cardBorder = 'border-slate-300 bg-slate-50/50';
                    statusBadge = '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">Chưa có công thức</span>';
                } else if (evalRes.overallStatus === 'low') {
                    cardBorder = 'border-amber-300 bg-amber-50/20';
                    statusBadge = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Sắp hết (Thiếu nguyên liệu)</span>`;
                }

                // Missing / Low Ingredient Tags
                let alertTagsHtml = '';
                if (evalRes.zeroIngredients.length > 0 || evalRes.lowIngredients.length > 0) {
                    const zeroTags = evalRes.zeroIngredients.map(z =>
                        `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                            <i data-lucide="x-circle" class="w-3.5 h-3.5 text-rose-600 shrink-0"></i>
                            Hết: ${z.name} (${z.stock} ${z.unit})
                        </span>`
                    ).join('');

                    const lowTags = evalRes.lowIngredients.map(l =>
                        `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                            <i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-amber-600 shrink-0"></i>
                            Sắp hết: ${l.name} (${l.stock} ${l.unit})
                        </span>`
                    ).join('');

                    alertTagsHtml = `
                        <div class="mt-3 pt-3 border-t border-slate-100 space-y-1.5">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nguyên liệu đang thiếu / hết:</p>
                            <div class="flex flex-wrap gap-1.5">${zeroTags}${lowTags}</div>
                        </div>
                    `;
                } else {
                    alertTagsHtml = `
                        <div class="mt-3 pt-3 border-t border-slate-100">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Định mức nguyên liệu (${evalRes.details.length} thành phần):</p>
                            <div class="flex flex-wrap gap-1.5">
                                ${evalRes.details.map(d => `<span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-slate-600">${d.name} (${d.stock} ${d.unit})</span>`).join('')}
                            </div>
                        </div>
                    `;
                }

                return `
                    <div class="bg-white rounded-2xl p-5 border ${cardBorder} shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-indigo-600">${p.category} • ${p.id}</span>
                                    <h3 class="font-display font-bold text-base text-slate-900 mt-0.5">${p.name}</h3>
                                </div>
                                ${statusBadge}
                            </div>

                            <div class="mt-3 flex items-center justify-between text-xs bg-slate-50 px-3 py-2 rounded-xl border border-slate-100">
                                <div>
                                    <span class="text-slate-500">Giá niêm yết: </span>
                                    <span class="font-bold text-slate-900">${p.price}</span>
                                </div>
                                <div>
                                    <span class="text-slate-500">Pha tối đa: </span>
                                    <span class="font-bold ${evalRes.maxServings === 0 ? 'text-rose-600' : (evalRes.maxServings <= 15 ? 'text-amber-600' : 'text-emerald-600')}">${evalRes.maxServings} phần</span>
                                </div>
                            </div>

                            ${alertTagsHtml}
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <button onclick="openProductBomModal('${p.id}')" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white text-xs font-semibold transition-colors">
                                <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                                <span>Xem công thức & Tồn kho</span>
                            </button>
                            ${(evalRes.zeroIngredients.length > 0 || evalRes.lowIngredients.length > 0) ? `
                                <button onclick="quickRestockProductIngredients('${p.id}')" title="Nhập bổ sung nguyên liệu thiếu cho món này" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors">
                                    + Nhập NL
                                </button>
                            ` : ''}
                        </div>
                    </div>
                `;
            }).join('');

            lucide.createIcons();
        }

        function openProductBomModal(prodId) {
            const prod = productList.find(p => p.id === prodId);
            if (!prod) return;
            selectedBomProductId = prodId;
            const evalRes = evaluateProductBOM(prod);

            document.getElementById('bom-modal-title').textContent = prod.name;
            document.getElementById('bom-modal-meta').textContent = `Mã món: ${prod.id} • Danh mục: ${prod.category} • Giá bán niêm yết: ${prod.price} • Đã bán kỳ này: ${prod.sold}`;

            const statusBadge = document.getElementById('bom-modal-status-badge');
            if (evalRes.overallStatus === 'out') {
                statusBadge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200';
                statusBadge.textContent = 'Hết hàng (Do hết nguyên liệu)';
            } else if (evalRes.overallStatus === 'unknown') {
                statusBadge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700';
                statusBadge.textContent = 'Chưa có công thức định mức';
            } else if (evalRes.overallStatus === 'low') {
                statusBadge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200';
                statusBadge.textContent = 'Sắp hết (Thiếu nguyên liệu)';
            } else if (evalRes.overallStatus === 'manual_stop') {
                statusBadge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-700';
                statusBadge.textContent = 'Tạm ngưng bán thủ công';
            } else {
                statusBadge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200';
                statusBadge.textContent = 'Sẵn sàng mở bán';
            }

            document.getElementById('bom-modal-max-servings').textContent = evalRes.maxServings === null ? 'Chưa xác định (thiếu công thức)' : `${evalRes.maxServings} phần / ly có thể phục vụ`;
            const bottleEl = document.getElementById('bom-modal-bottleneck');
            if (evalRes.limitingIngredient) {
                bottleEl.textContent = `Nguyên liệu giới hạn nhất: ${evalRes.limitingIngredient.name} (còn ${evalRes.limitingIngredient.stock} ${evalRes.limitingIngredient.unit})`;
                bottleEl.className = evalRes.maxServings === 0
                    ? 'text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-xl'
                    : 'text-xs font-semibold text-slate-700 bg-white border border-slate-200 px-3 py-1.5 rounded-xl';
            }

            document.getElementById('bom-modal-tbody').innerHTML = evalRes.details.map(d => {
                let rowStatus = `<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Đủ định mức</span>`;
                if (d.status === 'out') {
                    rowStatus = `<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Hết hàng (0)</span>`;
                } else if (d.status === 'low') {
                    rowStatus = `<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Sắp hết (< ${d.min})</span>`;
                }

                return `
                    <tr class="${d.status === 'out' ? 'bg-rose-50/50' : (d.status === 'low' ? 'bg-amber-50/40' : '')}">
                        <td class="py-2.5 px-3.5 font-semibold text-slate-900">${d.name} <span class="text-xs font-normal text-slate-400">(${d.code})</span></td>
                        <td class="py-2.5 px-3 text-right text-slate-700">${d.reqQty} ${d.unit}</td>
                        <td class="py-2.5 px-3 text-right font-bold ${d.status === 'out' ? 'text-rose-600' : (d.status === 'low' ? 'text-amber-600' : 'text-slate-900')}">${d.stock} ${d.unit}</td>
                        <td class="py-2.5 px-3 text-center font-semibold text-slate-800">${d.possibleServings} phần</td>
                        <td class="py-2.5 px-3.5 text-right">${rowStatus}</td>
                    </tr>
                `;
            }).join('');

            const manualBtn = document.getElementById('bom-modal-manual-toggle');
            manualBtn.textContent = prod.manualStop ? 'Mở bán lại thủ công' : 'Tạm ngưng bán thủ công';

            openModal('modal-product-bom');
            lucide.createIcons();
        }

        async function toggleManualStopFromModal(){const p=productList.find(x=>x.id===selectedBomProductId);if(p){await mutate('/products/'+p.id,'PATCH',{is_active:p.manualStop});closeModal('modal-product-bom');}}

        // Dùng lại biểu mẫu nhập kho sẵn có, không thay đổi HTML/CSS.
        function restockFromProduct(prodId) {
            const product = productList.find(p => String(p.id) === String(prodId));
            if (!product) return showToast('Không tìm thấy sản phẩm.', 'warning');
            const result = evaluateProductBOM(product);
            const missing = [...result.zeroIngredients, ...result.lowIngredients];
            if (!missing.length) return showToast('Sản phẩm không có nguyên liệu cần nhập bù.', 'info');
            closeModal('modal-product-bom');
            switchTab('inventory');
            openStockIOModal(missing[0].code, 'in');
        }
        function requestRestockFromBomModal() { restockFromProduct(selectedBomProductId); }
        function quickRestockProductIngredients(prodId) { restockFromProduct(prodId); }
        function openQuickRestockFromBanner() { switchTab('inventory'); }

        // --- 8. TAB 4 & 6: INVENTORY & SUPPLIERS (TWO-WAY SYNC WITH BOM) ---
        function renderInventoryAndPO() {
            const invBody = document.getElementById('inventory-table-body');
            const selectEl = document.getElementById('stock-io-item');

            selectEl.innerHTML = inventoryList.map(i => `<option value="${i.code}">${i.name} (${i.unit}) — Tồn: ${getInventoryClosing(i) ?? 'Chưa xác định'}</option>`).join('');

            let outIngCount = 0;
            let lowIngCount = 0;

            invBody.innerHTML = inventoryList.map(item => {
                const closing = getInventoryClosing(item);
                const isOut = closing !== null && closing <= 0;
                const isLow = closing !== null && !isOut && closing < item.min;
                if (isOut) outIngCount++;
                if (isLow) lowIngCount++;

                // Find all products using this ingredient
                const linkedProducts = productList.filter(p => p.bom.some(b => b.code === item.code));
                const linkedBadges = linkedProducts.map(lp => {
                    const badgeColor = isOut
                        ? 'bg-rose-100 text-rose-800 border-rose-200'
                        : (isLow ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-slate-100 text-slate-700 border-slate-200');
                    return `<span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-medium border ${badgeColor}">${lp.name}</span>`;
                }).join(' ');

                let statusHtml = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">An toàn</span>`;
                if (isOut) {
                    statusHtml = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">Hết hàng (0)</span>`;
                } else if (isLow) {
                    statusHtml = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">Sắp hết</span>`;
                }

                return `
                    <tr class="hover:bg-slate-50/70 transition-colors ${isOut ? 'bg-rose-50/30' : (isLow ? 'bg-amber-50/20' : '')}">
                        <td class="py-3.5 px-5">
                            <p class="font-semibold text-slate-900">${item.name}</p>
                            <p class="text-xs text-slate-400">${item.code} • Định mức tối thiểu: ${item.min} ${item.unit}</p>
                        </td>
                        <td class="py-3.5 px-3 text-right text-slate-600">${item.open} ${item.unit}</td>
                        <td class="py-3.5 px-3 text-right font-medium text-emerald-600">+${item.inQty}</td>
                        <td class="py-3.5 px-3 text-right font-medium text-rose-600">-${item.outQty}</td>
                        <td class="py-3.5 px-3 text-right text-indigo-700 font-medium">${item.soldToday} ${item.unit}</td>
                        <td class="py-3.5 px-3 text-right text-indigo-700 font-medium">${item.soldMonth} ${item.unit}</td>
                        <td class="py-3.5 px-3 text-right font-bold ${isOut ? 'text-rose-600' : (isLow ? 'text-amber-600' : 'text-slate-900')}">${closing ?? 'Chưa xác định'} ${item.unit}</td>
                        <td class="py-3.5 px-4 max-w-[240px]">
                            <div class="flex flex-wrap gap-1">${linkedBadges || '<span class="text-xs text-slate-400">Vật tư chung</span>'}</div>
                        </td>
                        <td class="py-3.5 px-4">${statusHtml}</td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1">
                            <button onclick="openStockIOModal('${item.code}', 'in')" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors">
                                + Nhập
                            </button>
                            <button onclick="openStockIOModal('${item.code}', 'out')" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                                - Xuất
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');

            // Update inventory banner dynamically
            const invTitle = document.getElementById('inventory-warning-title');
            if (invTitle) {
                if (outIngCount > 0 || lowIngCount > 0) {
                    invTitle.textContent = `Cảnh báo: ${outIngCount} nguyên liệu đã hết sạch & ${lowIngCount} nguyên liệu dưới định mức an toàn`;
                } else {
                    invTitle.textContent = 'Tất cả nguyên vật liệu trong kho quán đều đạt định mức an toàn!';
                }
            }

            const pendingPO = purchaseOrders.filter(p => p.status !== 'Đã nhận').length;
            const poBadge = document.getElementById('badge-pending-po');
            if (poBadge) poBadge.textContent = pendingPO;

            const poBody = document.getElementById('po-table-body');
            poBody.innerHTML = purchaseOrders.map(po => {
                let statusHtml = '';
                let actionHtml = '';
                if (po.status === 'Đang giao') {
                    statusHtml = `<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">🚚 Đang giao tới CN</span>`;
                    actionHtml = `<button onclick="confirmPOReceived('${po.id}')" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors">Xác nhận nhận hàng</button>`;
                } else if (po.status === 'Cần đối chiếu') {
                    statusHtml = `<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">⚠️ Cần đối chiếu SL</span>`;
                    actionHtml = `<button onclick="confirmPOReceived('${po.id}')" class="px-3 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold transition-colors">Hoàn tất đối chiếu</button>`;
                } else {
                    statusHtml = `<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">✓ Đã nhập kho CN</span>`;
                    actionHtml = `<span class="text-xs text-slate-400 font-medium">Đã lưu phiếu</span>`;
                }

                return `
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-5 font-semibold text-slate-900">${po.id}</td>
                        <td class="py-3.5 px-4 text-slate-700 font-medium">${po.supplier}</td>
                        <td class="py-3.5 px-4 text-slate-600 text-xs">${po.items}</td>
                        <td class="py-3.5 px-4 text-slate-600 text-xs">${po.date}</td>
                        <td class="py-3.5 px-4">${statusHtml}</td>
                        <td class="py-3.5 px-5 text-right">${actionHtml}</td>
                    </tr>
                `;
            }).join('');
        }

        function openStockIOModal(preselectCode = null, ioType = 'in') {
            renderInventoryAndPO();
            document.getElementById('stock-io-type').value = ioType;
            if (preselectCode !== null && preselectCode !== undefined) {
                const ingredientSelect = document.getElementById('stock-io-item');
                ingredientSelect.value = String(preselectCode);
                if (ingredientSelect.value !== String(preselectCode)) {
                    showToast('Nguyên liệu này chưa có trong danh mục kho của quán.', 'warning');
                    return;
                }
            }
            openModal('modal-stock-io');
        }

        async function handleStockIO(e){e.preventDefault();await mutate('/inventory/transactions','POST',{ingredient_id:Number(document.getElementById('stock-io-item').value),type:document.getElementById('stock-io-type').value,quantity:Number(document.getElementById('stock-io-qty').value),note:document.getElementById('stock-io-note').value.trim()});closeModal('modal-stock-io');}

        async function confirmPOReceived(id){if(confirm('Xác nhận đã nhận đủ hàng?'))await mutate('/purchases/'+id+'/receive','POST',{});}

        // --- 2. NAVIGATION & CURRENCY FORMATTER ---
        function formatVND(amount) {
            return Math.round(amount).toLocaleString('vi-VN') + '₫';
        }

        function switchTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            const target = document.getElementById('tab-' + tabId);
            if (target) target.classList.add('active');

            document.querySelectorAll('.nav-btn').forEach(btn => {
                if (btn.getAttribute('data-tab') === tabId) {
                    btn.className = 'nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all bg-indigo-600 text-white shadow-md shadow-indigo-950/50';
                } else {
                    btn.className = 'nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-all';
                }
            });

            if (window.innerWidth < 1024) {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar.classList.contains('-translate-x-full')) {
                    toggleSidebar();
                }
            }
        }

        function switchStaffSubTab(subId, btnEl) {
            document.querySelectorAll('.subtab-content').forEach(el => el.classList.remove('active'));
            const target = document.getElementById('subtab-' + subId);
            if (target) target.classList.add('active');

            document.querySelectorAll('.staff-subtab-btn').forEach(btn => {
                btn.className = 'staff-subtab-btn flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 transition-all';
            });
            btnEl.className = 'staff-subtab-btn flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-white text-indigo-700 shadow-sm transition-all';
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        // --- 3. PERIOD FILTER & CHARTS ---
        function changePeriod(period, btnEl) {
            document.querySelectorAll('.period-btn').forEach(b => {
                b.className = 'period-btn px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all';
            });
            btnEl.className = 'period-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-sm transition-all';

            const data = periodData[period];
            renderOverview(period);
            document.getElementById('kpi-revenue').textContent = data.revenue;
            document.getElementById('kpi-revenue-trend').textContent = data.trend;
            document.getElementById('kpi-orders').textContent = data.orders;
            document.getElementById('kpi-aov').textContent = data.aov;
            document.getElementById('chart-main-title').textContent = data.chartTitle;

            if (revenueChartInstance) {
                revenueChartInstance.data.labels = data.labels;
                revenueChartInstance.data.datasets[0].data = data.values;
                revenueChartInstance.update();
            }
        }

        function initCharts() {
            const ctxRev = document.getElementById('revenueChart').getContext('2d');
            const gradient = ctxRev.createLinearGradient(0, 0, 0, 260);
            gradient.addColorStop(0, 'rgba(79, 70, 229, 0.25)');
            gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

            revenueChartInstance = new Chart(ctxRev, {
                type: 'line',
                data: {
                    labels: periodData.today.labels,
                    datasets: [{
                        label: 'Doanh thu (Triệu VNĐ)',
                        data: periodData.today.values,
                        borderColor: '#4f46e5',
                        backgroundColor: gradient,
                        borderWidth: 2.5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#4f46e5',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: { label: (ctx) => ` Doanh thu: ${ctx.parsed.y} triệu ₫` }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 11 } } },
                        y: {
                            border: { display: false },
                            grid: { color: '#f1f5f9' },
                            ticks: { color: '#64748b', font: { size: 11 }, callback: (v) => v + 'Tr' }
                        }
                    }
                }
            });

            const ctxCat = document.getElementById('categoryChart').getContext('2d');
            categoryChartInstance = new Chart(ctxCat, {
                type: 'doughnut',
                data: {
                    labels: DB.categories.map(x=>x.name),
                    datasets: [{
                        data: DB.categories.map(x=>Number(x.value)/(DB.categories.reduce((a,b)=>a+Number(b.value),0)||1)*100),
                        backgroundColor: ['#10b981', '#1e293b', '#f59e0b', '#0ea5e9'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            callbacks: { label: (ctx) => ` ${ctx.label}: ${Number(ctx.parsed).toFixed(1)}%` }
                        }
                    }
                }
            });
        }

        // --- 4. TAB 2.1: STAFF ROSTER MANAGEMENT ---
        function filterStaff(filterVal, btn) {
            currentStaffFilter = filterVal;
            document.querySelectorAll('.staff-filter-btn').forEach(b => {
                b.className = 'staff-filter-btn px-3 py-1.5 rounded-xl text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200';
            });
            btn.className = 'staff-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white';
            renderStaffTable();
        }

        function renderStaffTable() {
            const keyword = document.getElementById('staff-search').value.toLowerCase();
            const tbody = document.getElementById('staff-table-body');


            const onShiftCount = staffList.filter(s => s.status === 'Đang trong ca').length;

            document.getElementById('sidebar-staff-count').textContent = staffList.length;
            document.getElementById('hr-kpi-total').textContent = staffList.length;
            document.getElementById('hr-kpi-split').textContent = '25.000đ/giờ';
            document.getElementById('hr-kpi-onshift').textContent = onShiftCount;

            const filtered = staffList.filter(s => {
                const matchFilter = currentStaffFilter === 'all' || s.type === currentStaffFilter || s.status === currentStaffFilter;
                const matchSearch = s.name.toLowerCase().includes(keyword) || s.id.toLowerCase().includes(keyword) || s.role.toLowerCase().includes(keyword);
                return matchFilter && matchSearch;
            });

            tbody.innerHTML = filtered.map(s => {
                const statusBadge = s.status === 'Đang trong ca'
                    ? `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Đang trong ca</span>`
                    : `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">${s.status}</span>`;

                const typeBadge = 'Theo giờ'; const rateText = '25.000₫ / giờ';

                return `
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center">
                                    ${s.name.split(' ').pop().substring(0, 2).toUpperCase()}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">${s.name}</p>
                                    <p class="text-xs text-slate-400">${s.id} • ${s.title}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 font-medium text-slate-700">${s.role}</td>
                        <td class="py-3.5 px-4">${typeBadge}</td>
                        <td class="py-3.5 px-4 text-right font-semibold text-slate-900">${rateText}</td>
                        <td class="py-3.5 px-4">${statusBadge}</td>
                        <td class="py-3.5 px-5 text-right space-x-1.5">
                            <button onclick="showStaffProfile(${s.id})" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold"><i data-lucide="user-round" class="w-4 h-4"></i> Hồ sơ</button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function jumpToStaffSchedule() {
            const scheduleBtn = document.querySelectorAll('.staff-subtab-btn')[1];
            switchStaffSubTab('schedule', scheduleBtn);
        }

        function updateNewStaffRateLabel() {}

        async function handleAddNewStaff(e){e.preventDefault();const role=document.getElementById('new-staff-role').value;if(!role)return showToast('Vui lòng chọn chức vụ','warning');const email=prompt('Email nhân viên');if(!email)return;const password=prompt('Mật khẩu (ít nhất 8 ký tự)');if(!password)return;const pin=prompt('PIN 4 số');if(!pin)return;await mutate('/staff','POST',{name:document.getElementById('new-staff-name').value,role,email,password,pin});closeModal('modal-add-staff');}

        function getShiftBadgeHtml(shiftName) { if(shiftName!=='Off')return `<span class="block rounded-lg bg-indigo-50 p-2 text-indigo-800">${esc(shiftName)}</span>`;
            if (shiftName === 'Sáng') {
                return `<span class="inline-block w-full py-1.5 px-2 rounded-lg bg-sky-100 text-sky-800 border border-sky-200 font-semibold text-center">Ca Sáng<br><span class="text-[10px] font-normal">06:30-14:30</span></span>`;
            }
            if (shiftName === 'Chiều') {
                return `<span class="inline-block w-full py-1.5 px-2 rounded-lg bg-amber-100 text-amber-800 border border-amber-200 font-semibold text-center">Ca Chiều<br><span class="text-[10px] font-normal">14:00-22:00</span></span>`;
            }
            if (shiftName === 'Tối/Gãy') {
                return `<span class="inline-block w-full py-1.5 px-2 rounded-lg bg-violet-100 text-violet-800 border border-violet-200 font-semibold text-center">Tối / Gãy<br><span class="text-[10px] font-normal">18:00-23:00</span></span>`;
            }
            if (shiftName === 'Tăng cường') {
                return `<span class="inline-block w-full py-1.5 px-2 rounded-lg bg-emerald-100 text-emerald-800 border border-emerald-200 font-semibold text-center">Tăng cường<br><span class="text-[10px] font-normal">12h Full</span></span>`;
            }
            return `<span class="inline-block w-full py-2 px-2 rounded-lg bg-slate-100 text-slate-400 border border-slate-200/70 font-medium text-center">Nghỉ (Off)</span>`;
        }

        function switchScheduleWeek(weekKey) {
            activeScheduleWeek = weekKey;
            const btnCurrent = document.getElementById('week-tab-current');
            const btnNext = document.getElementById('week-tab-next');

            if (weekKey === 'current') {
                btnCurrent.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-sm transition-all';
                btnNext.className = 'px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all flex items-center gap-1.5';
            } else {
                btnCurrent.className = 'px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all';
                btnNext.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-indigo-700 shadow-sm transition-all flex items-center gap-1.5';
            }
            renderScheduleMatrix();
        }

        function shiftDuration(name){return name.split(' + ').reduce((sum,n)=>{const s=DB.shifts.find(x=>x.name===n);if(!s)return sum;const mins=t=>Number(t.slice(0,2))*60+Number(t.slice(3,5));return sum+Math.max(0,mins(s.end_time)-mins(s.start_time))/60;},0);}
        function renderScheduleMatrix() {
            const roleFilter = document.getElementById('schedule-role-filter').value;
            const thead = document.getElementById('schedule-matrix-head');
            const tbody = document.getElementById('schedule-matrix-body');
            const tfoot = document.getElementById('schedule-matrix-footer');

            const datesArr = activeScheduleWeek === 'current' ? currentWeekDates : nextWeekDates;
            const shiftKey = activeScheduleWeek === 'current' ? 'shifts' : 'nextShifts';

            // Update Table Header Dates dynamically
            thead.innerHTML = `
                <tr class="bg-slate-50 text-slate-600 uppercase tracking-wider border-b border-slate-200">
                    <th class="py-3.5 px-4 font-bold sticky left-0 bg-slate-50 z-10 border-r border-slate-200 min-w-[180px]">Nhân viên</th>
                    ${dayLabelsShort.map((dName, idx) => {
                        const thBg = idx === 5 ? 'bg-amber-50/50 text-amber-900' : (idx === 6 ? 'bg-indigo-50/50 text-indigo-900' : '');
                        return `<th class="py-3 px-2 text-center font-semibold ${thBg}">${dName}<br><span class="text-[10px] font-normal text-slate-400">${datesArr[idx]}</span></th>`;
                    }).join('')}
                    <th class="py-3.5 px-4 text-right font-bold border-l border-slate-200">Tổng tuần</th>
                </tr>
            `;

            const filteredStaff = staffList.filter(s => roleFilter === 'all' || s.roleCode === roleFilter);
            let totalStoreHoursAll = 0;

            // Calculate total store hours across active week
            staffList.forEach(s => {
                s[shiftKey].forEach(sh => { totalStoreHoursAll += shiftDuration(sh); });
            });
            document.getElementById('hr-kpi-hours').textContent = totalStoreHoursAll + 'h';

            // Check Saturday (index 5) afternoon barista coverage on active week
            const satAfternoonBaristas = staffList.filter(s => s.role === 'Pha chế' && (s[shiftKey][5] === 'Chiều' || s[shiftKey][5] === 'Tăng cường')).length;
            const alertBox = document.getElementById('schedule-alert-box');
            const alertText = document.getElementById('schedule-alert-text');
            if (satAfternoonBaristas < 2) {
                alertBox.className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold';
                alertText.textContent = `Cảnh báo (${activeScheduleWeek === 'current' ? 'Tuần này' : 'Tuần sau'}): Ca Chiều Thứ 7 mới có ${satAfternoonBaristas}/2 Pha chế!`;
            } else {
                alertBox.className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold';
                alertText.textContent = `Định mức nhân sự (${activeScheduleWeek === 'current' ? 'Tuần này' : 'Tuần sau'}) đã đảm bảo an toàn!`;
            }

            tbody.innerHTML = filteredStaff.map(s => {
                let totalShifts = 0;
                let totalHours = 0;

                const dayCells = s[shiftKey].map((sh, dayIdx) => {
                    const hrs = shiftDuration(sh);
                    if (hrs > 0) totalShifts += 1;
                    totalHours += hrs;

                    const highlightCol = dayIdx === 5 ? 'bg-amber-50/30' : (dayIdx === 6 ? 'bg-indigo-50/30' : '');
                    return `
                        <td class="p-1.5 ${highlightCol}">
                            <button type="button" onclick="openCellShiftModal('${s.id}', ${dayIdx})" class="w-full rounded-lg hover:ring-2 hover:ring-indigo-400 transition-all focus:outline-none">
                                ${getShiftBadgeHtml(sh)}
                            </button>
                        </td>
                    `;
                }).join('');

                return `
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3 px-4 sticky left-0 bg-white z-10 border-r border-slate-200">
                            <p class="font-bold text-slate-900">${s.name}</p>
                            <p class="text-[11px] text-slate-500">${s.role} • <span class="text-indigo-600 font-medium">${s.type}</span></p>
                        </td>
                        ${dayCells}
                        <td class="py-3 px-4 text-right border-l border-slate-200 bg-slate-50/50">
                            <p class="font-bold text-slate-900">${totalShifts} ca</p>
                            <p class="text-[11px] font-semibold text-indigo-600">${totalHours} giờ</p>
                        </td>
                    </tr>
                `;
            }).join('');

            // Daily active staff count footer
            const dailyCounts = [0, 1, 2, 3, 4, 5, 6].map(dIdx => {
                const count = staffList.filter(s => s[shiftKey][dIdx] !== 'Off').length;
                return `<td class="py-3 px-2 text-center">${count} nhân sự trực</td>`;
            }).join('');

            tfoot.innerHTML = `
                <tr>
                    <td class="py-3 px-4 sticky left-0 bg-slate-100 z-10 border-r border-slate-200 text-slate-900">Tổng nhân sự trực / ngày</td>
                    ${dailyCounts}
                    <td class="py-3 px-4 text-right border-l border-slate-200 text-indigo-700">${totalStoreHoursAll} giờ/tuần</td>
                </tr>
            `;
        }

        function openCellShiftModal(staffId, dayIndex) {
            const staff = staffList.find(s => s.id === staffId);
            if (!staff) return;
            editingCell = { staffId, dayIndex };
            const datesArr = activeScheduleWeek === 'current' ? currentWeekDates : nextWeekDates;
            const weekName = activeScheduleWeek === 'current' ? 'Tuần này' : 'Tuần sau';
            document.getElementById('cell-shift-subtitle').textContent = `Nhân viên: ${staff.name} (${staff.role}) • ${dayLabelsShort[dayIndex]} (${datesArr[dayIndex]}) [${weekName}]`;
            const groups = [
                {label:'Ca Sáng',color:'sky',match:/sáng/i},
                {label:'Ca Chiều',color:'amber',match:/chiều/i},
                {label:'Ca Tối / Gãy Cao Điểm',color:'violet',match:/tối|gãy/i},
                {label:'Ca Tăng Cường Full',color:'emerald',match:/tăng cường|full/i}
            ];
            const used = new Set();
            const palette = {sky:'border-sky-200 bg-sky-50/70 hover:bg-sky-100 text-sky-900 text-sky-700 bg-sky-600',amber:'border-amber-200 bg-amber-50/70 hover:bg-amber-100 text-amber-900 text-amber-700 bg-amber-600',violet:'border-violet-200 bg-violet-50/70 hover:bg-violet-100 text-violet-900 text-violet-700 bg-violet-600',emerald:'border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-900 text-emerald-700 bg-emerald-600',slate:'border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-slate-500 bg-slate-600'};
            function card(s,label,color,off=false){
                const [border,bg,hover,title,sub,badge]=palette[color].split(' ');
                const enabled=off||!!s;
                const time=s?` (${esc(s.start_time.slice(0,5))} - ${esc(s.end_time.slice(0,5))})`:'';
                const minutes=t=>Number(t.slice(0,2))*60+Number(t.slice(3,5));
                const detail=off?'0 giờ công theo lịch':s?`Thời lượng ca: ${((minutes(s.end_time)-minutes(s.start_time))/60).toFixed(1)} giờ`:'Chưa thiết lập trong CSDL quán';
                return `<button type="button" ${enabled?`onclick="applyCellShift(${off?'null':Number(s.id)})"`:'disabled'} class="w-full flex items-center justify-between p-3 rounded-xl border ${border} ${bg} ${hover} text-left transition-colors ${enabled?'':'opacity-60 cursor-not-allowed'}"><div><p class="text-sm font-bold ${title}">${esc(label)}${time}</p><p class="text-xs ${sub}">${detail}</p></div><span class="px-2.5 py-1 rounded-lg ${badge} text-white text-xs font-semibold">${off?'Bỏ ca':enabled?'Chọn':'Chưa có'}</span></button>`;
            }
            let html='';
            for(const g of groups){const rows=DB.shifts.filter(s=>!used.has(s.id)&&g.match.test(s.name)&&(g.color==='emerald'||!/tăng cường|full/i.test(s.name)));if(!rows.length)html+=card(null,g.label,g.color);else for(const s of rows){used.add(s.id);html+=card(s,s.name,g.color);}}
            for(const s of DB.shifts)if(!used.has(s.id))html+=card(s,s.name,'slate');
            document.getElementById('dynamic-shifts').innerHTML=html+card(null,'Nghỉ / Bỏ phân ca (Off)','slate',true);
            openModal('modal-cell-shift');
        }

        let shiftSaving=false;
        async function applyCellShift(id){
            if(shiftSaving)return;
            shiftSaving=true;
            try{await api('/assignments/replace','POST',{user_id:Number(editingCell.staffId),work_date:weekISO[(activeScheduleWeek==='next'?7:0)+editingCell.dayIndex],shift_id:id});closeModal('modal-cell-shift');showToast(id===null?'Đã bỏ phân ca.':'Đã lưu ca làm việc.');await load();}catch(e){showToast(e.message,'warning');}finally{shiftSaving=false;}
        }


        function copyCurrentToNextWeek(){showToast('Chức năng này chưa có API lưu tương ứng.', 'info');}


        function publishNextWeekSchedule(){showToast('Chức năng này chưa có API lưu tương ứng.', 'info');}

        // --- 6. TAB 2.3: PAYROLL CALCULATION ---
        function calculateEmployeePay(emp) { const baseEarned = Math.round(emp.minutes * 25000 / 60 * 100)/100; return {baseEarned,hourlyRate:25000,otPay:0,netPay:baseEarned+emp.allowance+emp.bonus-emp.deduction}; }

        function renderPayrollTable() {
            const tbody = document.getElementById('payroll-table-body');
            const tfoot = document.getElementById('payroll-table-footer');

            let totalBase = 0;
            let totalAllowance = 0;
            let totalOtPay = 0;
            let totalBonus = 0;
            let totalDeduction = 0;
            let totalNet = 0;

            tbody.innerHTML = staffList.map(emp => {
                const calc = calculateEmployeePay(emp);
                totalBase += calc.baseEarned;
                totalAllowance += emp.allowance;
                totalOtPay += calc.otPay;
                totalBonus += emp.bonus;
                totalDeduction += emp.deduction;
                totalNet += calc.netPay;

                const workUnit = 'giờ';
                const rateDisplay = '25.000₫/h';

                return `
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4">
                            <p class="font-semibold text-slate-900">${emp.name}</p>
                            <p class="text-xs text-slate-500">${emp.id} • ${emp.role} (${emp.type})</p>
                        </td>
                        <td class="py-3.5 px-3 text-center">
                            <span class="font-bold text-slate-900">${emp.actualWork}</span>
                            <span class="text-xs text-slate-400">${workUnit}</span>
                        </td>
                        <td class="py-3.5 px-3 text-right text-slate-700 font-medium">${rateDisplay}</td>
                        <td class="py-3.5 px-3 text-right text-slate-600">${formatVND(emp.allowance)}</td>
                        <td class="py-3.5 px-3 text-center">
                            <div class="inline-flex items-center gap-1">
                                <input type="number" min="0" max="60" value="${emp.otHours}"
                                    onchange="updatePayrollField('${emp.id}', 'otHours', this.value)"
                                    class="w-14 text-center py-1 px-1.5 rounded-lg border border-slate-200 text-xs font-bold text-indigo-700 focus:outline-none focus:border-indigo-500 bg-indigo-50/40">
                                <span class="text-xs text-slate-400">h</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 text-right">
                            <input type="number" step="50000" value="${emp.bonus}"
                                onchange="updatePayrollField('${emp.id}', 'bonus', this.value)"
                                class="w-24 text-right py-1 px-2 rounded-lg border border-slate-200 text-xs font-semibold text-emerald-700 focus:outline-none focus:border-emerald-500 bg-emerald-50/40">
                        </td>
                        <td class="py-3.5 px-3 text-right text-rose-600 font-medium">-${formatVND(emp.deduction)}</td>
                        <td class="py-3.5 px-4 text-right font-display font-bold text-emerald-700 bg-emerald-50/40">
                            ${formatVND(calc.netPay)}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <button onclick="openPayslipModal('${emp.id}')" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-700 text-xs font-semibold transition-colors">
                                Xem phiếu
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');

            document.getElementById('hr-kpi-payroll').textContent = formatVND(totalNet);

            tfoot.innerHTML = `
                <tr>
                    <td class="py-3.5 px-4" colspan="3">TỔNG QUỸ LƯƠNG QUÁN (${staffList.length} NHÂN SỰ)</td>
                    <td class="py-3.5 px-3 text-right text-slate-300 font-medium">${formatVND(totalAllowance)}</td>
                    <td class="py-3.5 px-3 text-center text-indigo-300 font-medium">+${formatVND(totalOtPay)}</td>
                    <td class="py-3.5 px-3 text-right text-emerald-300 font-medium">+${formatVND(totalBonus)}</td>
                    <td class="py-3.5 px-3 text-right text-rose-300 font-medium">-${formatVND(totalDeduction)}</td>
                    <td class="py-3.5 px-4 text-right text-base text-emerald-400">${formatVND(totalNet)}</td>
                    <td class="py-3.5 px-4"></td>
                </tr>
            `;
        }

        function updatePayrollField(){showToast('Số giờ và khoản lương lấy từ dữ liệu đã duyệt; không sửa trực tiếp tại đây.', 'info');renderPayrollTable();}

        function openPayslipModal(empId) {
            const emp = staffList.find(s => s.id === empId);
            if (!emp) return;
            const calc = calculateEmployeePay(emp);
            const workUnit = 'giờ';

            document.getElementById('payslip-content').innerHTML = `
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900 text-base">${emp.name}</p>
                        <p class="text-xs text-slate-500">Mã NV: ${emp.id} • Vị trí: ${emp.role} (${emp.type})</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-indigo-100 text-indigo-800 text-xs font-semibold">${emp.actualWork} ${workUnit}</span>
                </div>

                <div class="space-y-2.5 px-1">
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-600">1. Lương theo ${workUnit} thực tế</span>
                        <span class="font-semibold text-slate-900">${formatVND(calc.baseEarned)}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-600">2. Phụ cấp ăn ca & gửi xe</span>
                        <span class="font-semibold text-slate-900">+${formatVND(emp.allowance)}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-600">3. Lương tăng ca OT (${emp.otHours} giờ (đã gồm trong tổng giờ))</span>
                        <span class="font-semibold text-indigo-600">+${formatVND(calc.otPay)}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-600">4. Thưởng KPI / Doanh thu quán</span>
                        <span class="font-semibold text-emerald-600">+${formatVND(emp.bonus)}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-600">5. Khấu trừ (BHXH / Đi muộn / Tạm ứng)</span>
                        <span class="font-semibold text-rose-600">-${formatVND(emp.deduction)}</span>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                    <span class="font-bold text-emerald-950">THỰC LĨNH CHUYỂN KHOẢN:</span>
                    <span class="font-display font-extrabold text-xl text-emerald-700">${formatVND(calc.netPay)}</span>
                </div>
            `;
            openModal('modal-payslip');
        }

        async function approveAndSendPayroll(){const month=prompt('Nhập kỳ lương đã kết thúc (YYYY-MM)',DB.week.slice(0,7));if(month)await mutate('/payrolls','POST',{month});}

        // --- 9. TAB 5: INVOICES & PROCESSING ---
        function filterInvoices(status, btn) {
            currentInvFilter = status;
            document.querySelectorAll('.inv-filter-btn').forEach(b => {
                b.className = 'inv-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200';
            });
            btn.className = 'inv-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white';
            renderInvoicesTable();
        }

        function renderInvoicesTable() {
            const keyword = document.getElementById('inv-search').value.toLowerCase();
            const tbody = document.getElementById('invoices-table-body');

            const pendingCount = invoiceList.filter(i => i.status !== 'Thành công' && i.status !== 'Đã hoàn/hủy').length;
            const badge = document.getElementById('badge-pending-inv');
            badge.textContent = pendingCount > 0 ? `${pendingCount} duyệt` : '0 chờ';

            const filtered = invoiceList.filter(inv => {
                const matchStatus = currentInvFilter === 'all' || inv.status === currentInvFilter;
                const matchSearch = inv.id.toLowerCase().includes(keyword) || inv.cashier.toLowerCase().includes(keyword);
                return matchStatus && matchSearch;
            });

            tbody.innerHTML = filtered.map(inv => {
                let badgeHtml = `<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Thành công</span>`;
                if (inv.status === 'Chờ xử lý') badgeHtml = `<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Chờ xử lý</span>`;
                if (inv.status === 'Yêu cầu hoàn/hủy') badgeHtml = `<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">Yêu cầu hoàn/hủy</span>`;
                if (inv.status === 'Đã hoàn/hủy') badgeHtml = `<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">Đã hoàn/hủy</span>`;

                return `
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-5 font-bold text-slate-900">${inv.id}</td>
                        <td class="py-3.5 px-4 text-slate-600 text-xs">${inv.time} hôm nay</td>
                        <td class="py-3.5 px-4 text-slate-700">${inv.cashier}</td>
                        <td class="py-3.5 px-4 text-slate-600 text-xs">${inv.method}</td>
                        <td class="py-3.5 px-4 text-right font-bold text-slate-900">${inv.total}</td>
                        <td class="py-3.5 px-4">${badgeHtml}</td>
                        <td class="py-3.5 px-5 text-right">
                            <button onclick="openInvoiceModal('${inv.id}')" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold transition-colors">
                                Xem & Xử lý
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        async function openInvoiceModal(id){try{const inv=invoiceList.find(x=>x.id===id);const d=await api('/orders/'+inv.dbid);document.getElementById('modal-inv-id').textContent=inv.id;document.getElementById('modal-inv-meta').textContent=inv.time+' • '+inv.cashier;document.getElementById('modal-inv-total').textContent=inv.total;document.getElementById('modal-inv-items').innerHTML=d.items.map(i=>`<div>${esc(i.product_name)} × ${Number(i.quantity)} — ${formatVND(i.line_total)}</div>`).join('');document.getElementById('modal-inv-reason-box').classList.add('hidden');document.getElementById('modal-inv-actions').innerHTML='';openModal('modal-invoice-detail');}catch(e){alert(e.message)}}

        function processInvoice(){showToast('Chức năng này chưa có API lưu tương ứng.', 'info');}

        // --- 10. TAB 7: DAILY REPORT EXPORT ---
        function exportDailyReport() {
            showToast('Đang tổng hợp báo cáo vận hành ngày 22/11/2026 (PDF/Excel) & gửi về Tổng công ty...', 'success');
        }

        // --- 11. UTILITIES (MODALS & TOASTS) ---
        function openModal(id) {
            const el = document.getElementById(id);
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            el.classList.add('hidden');
            el.classList.remove('flex');
        }

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            let bgClass = 'bg-slate-900 text-white border-slate-700';
            if (type === 'success') bgClass = 'bg-emerald-900 text-white border-emerald-700';
            if (type === 'warning') bgClass = 'bg-amber-900 text-white border-amber-700';

            toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl border shadow-xl text-xs font-medium transition-all duration-300 transform translate-y-2 opacity-0 ${bgClass}`;
            toast.textContent = message;
            container.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-2', 'opacity-0');
            });

            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 3200);
        }

        // --- 12. INITIALIZE ---
        function roleLabel(code){return ({cashier:'Thu ngân',barista:'Pha chế'})[code]||String(code);}
        function roleOptions(selected){return (DB.staffRoles||[]).map(r=>`<option value="${esc(r.name)}" ${r.name===selected?'selected':''}>${esc(roleLabel(r.name))}</option>`).join('');}
        function syncRoleFilters(){for(const id of ['schedule-role-filter','new-staff-role']){const el=document.getElementById(id), old=el.value;el.innerHTML=(id==='schedule-role-filter'?'<option value="all">Tất cả bộ phận</option>':'<option value="">Chọn chức vụ</option>')+roleOptions(old);if([...el.options].some(o=>o.value===old))el.value=old;}}
        function showStaffProfile(id){const u=DB.staff.find(x=>x.id==id);if(!u)return;const inputClass='mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-200';document.getElementById('staff-profile-body').innerHTML=`<div class="flex items-center gap-4 bg-slate-50 rounded-2xl p-4 mb-5"><div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-700 grid place-items-center font-bold">${esc(u.name.trim().split(/\s+/).slice(-2).map(x=>x[0]).join('').toUpperCase())}</div><div class="flex-1"><p class="font-bold text-slate-900">${esc(u.name)}</p><p class="text-xs text-slate-500 mt-1">Mã NV: ${Number(id)} · ${esc(roleLabel(u.role))}</p></div><span class="rounded-full px-3 py-1 text-xs font-semibold ${u.status==='active'?'bg-emerald-100 text-emerald-700':'bg-slate-200 text-slate-600'}">${u.status==='active'?'Hoạt động':'Ngừng hoạt động'}</span></div><form onsubmit="event.preventDefault();saveStaff(${Number(id)})" class="space-y-4"><label class="block text-xs font-semibold text-slate-700">Họ tên<input required id="edit-name" class="${inputClass}" value="${esc(u.name)}"></label><label class="block text-xs font-semibold text-slate-700">Email<input required type="email" id="edit-email" class="${inputClass}" value="${esc(u.email)}"></label><div class="grid grid-cols-1 sm:grid-cols-2 gap-4"><label class="block text-xs font-semibold text-slate-700">Điện thoại<input type="tel" id="edit-phone" class="${inputClass}" value="${esc(u.phone)}"></label><label class="block text-xs font-semibold text-slate-700">Chức vụ<select required id="edit-role" class="${inputClass}">${roleOptions(u.role)}</select></label></div><div class="flex justify-between items-center text-sm bg-slate-50 rounded-xl p-3"><span class="text-slate-500">Mức lương định mức</span><strong>25.000đ / giờ</strong></div><div class="flex flex-wrap items-center justify-between gap-2 pt-4 border-t border-slate-100"><button type="button" class="text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-xl px-3 py-2 text-xs font-semibold" onclick="deleteStaff(${Number(id)})">Xóa khỏi quán</button><div class="flex gap-2"><button type="button" class="border border-slate-200 rounded-xl px-4 py-2 text-sm" onclick="closeModal('modal-staff-profile')">Hủy</button><button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-4 py-2 text-sm font-semibold">Lưu chỉnh sửa</button></div></div></form>`;openModal('modal-staff-profile');lucide.createIcons();}
async function saveStaff(id){try{await mutate('/staff/'+id,'PATCH',{name:document.getElementById('edit-name').value,email:document.getElementById('edit-email').value,phone:document.getElementById('edit-phone').value,role:document.getElementById('edit-role').value});closeModal('modal-staff-profile');}catch(e){}}
async function deleteStaff(id){if(confirm('Ngừng hoạt động nhân viên và giữ lịch sử?'))try{await mutate('/staff/'+id,'DELETE');closeModal('modal-staff-profile');}catch(e){}}
function addSchedule(){const offset=activeScheduleWeek==='next'?7:0;document.getElementById('add-schedule-body').innerHTML=`<label>Nhân viên<select id="assign-user" class="block border p-2 w-full">${DB.staff.filter(u=>u.status==='active').map(u=>`<option value="${Number(u.id)}">${esc(u.name)}</option>`).join('')}</select></label><label>Ngày<select id="assign-day" class="block border p-2 w-full">${weekISO.slice(offset,offset+7).map((d,i)=>d>=DB.today?`<option value="${i}">${d}</option>`:'').join('')}</select></label><button class="bg-indigo-600 text-white p-2 rounded" onclick="chooseSchedule()">Chọn ca</button>`;openModal('modal-add-schedule');}
function chooseSchedule(){const u=document.getElementById('assign-user').value,d=document.getElementById('assign-day').value;if(!u||d==='')return alert('Không có nhân viên hoặc ngày hợp lệ');closeModal('modal-add-schedule');openCellShiftModal(u,Number(d));}
function renderPreferences(){const offset=Number(document.getElementById('pref-week').value),dates=weekISO.slice(offset,offset+7);document.getElementById('preferences-table').innerHTML='<table class="w-full text-xs"><thead><tr><th>Nhân viên</th>'+dates.map(d=>'<th class="p-2">'+d+'</th>').join('')+'</tr></thead><tbody>'+DB.staff.map(u=>'<tr class="border-t"><td class="p-2">'+esc(u.name)+'</td>'+dates.map(d=>'<td class="p-2">'+(DB.preferences.filter(p=>p.user_id==u.id&&p.work_date===d).map(p=>esc(DB.shifts.find(s=>s.id==p.shift_id)?.name||'Ca không hoạt động')).join(', ')||'Chưa đăng ký')+'</td>').join('')+'</tr>').join('')+'</tbody></table>';}
let DB={},weekISO=[]; const esc=x=>String(x??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
async function api(path,method='GET',data){const r=await fetch(@json(url('/admin'))+path,{method,headers:{Accept:'application/json','Content-Type':'application/json','X-CSRF-TOKEN':@json(csrf_token())},...(data?{body:JSON.stringify(data)}:{})});const j=await r.json();if(!r.ok){const fallback={401:'Phiên đăng nhập đã hết hạn.',403:'Bạn không có quyền thực hiện thao tác này.',404:'Không tìm thấy dữ liệu.',419:'Phiên làm việc đã hết hạn. Vui lòng tải lại trang.',422:'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.',500:'Lỗi máy chủ. Vui lòng thử lại.'};const msg=j.errors?Object.values(j.errors).flat()[0]:j.message;throw Error(msg&&/[à-ỹđ]/i.test(msg)?msg:(fallback[r.status]||'Không thể thực hiện thao tác.'));}return j;}
async function mutate(path,method,data){try{await api(path,method,data);await load();showToast('Đã lưu dữ liệu');}catch(e){showToast(e.message,'warning');throw e;}}
function renderOverview(period){
 const t=DB.target, goal=Number(t?.target_amount||0), actual=Number(DB.targetActual||0), pct=goal>0?actual/goal*100:null;
 document.getElementById('kpi-progress').textContent=pct===null?'Chưa giao':pct.toFixed(2)+'%';
 document.getElementById('kpi-amount').textContent=t?formatVND(actual)+' / '+formatVND(goal):'—';
 document.getElementById('kpi-bar').style.width=Math.min(100,Math.max(0,pct||0))+'%';
 const l=DB.labor, rev=Number(DB.periods.month.revenue);
 document.getElementById('overview-labor-ratio').textContent=formatVND(l.planned_amount);
 document.getElementById('labor-detail').textContent=(l.planned_minutes/60).toFixed(1)+' giờ phân ca × 25.000đ • Lương đã duyệt: '+formatVND(l.actual_amount)+' • Lương/DT tháng: '+(rev>0?(l.actual_amount/rev*100).toFixed(1)+'%':'Chưa xác định');
 document.getElementById('target-history').innerHTML=DB.targets.map(t=>{const g=Number(t.target_amount),a=Number(t.actual_amount),p=g>0?a/g*100:null;return `<tr class="border-b"><td class="p-3">${esc(t.start_date)} – ${esc(t.end_date)}</td><td class="p-3">${formatVND(g)}</td><td class="p-3">${formatVND(a)}</td><td class="p-3">${formatVND(Math.max(0,g-a))}</td><td class="p-3">${p===null?'—':p.toFixed(2)+'%'}<div class="bg-slate-100 h-2 rounded mt-1"><div class="bg-indigo-600 h-2 rounded" style="width:${Math.min(100,Math.max(0,p||0))}%"></div></div></td><td class="p-3">${t.status==='closed'?'Đã đóng':p>=100?'Đạt mục tiêu':'Đang giao'}</td></tr>`}).join('')||'<tr><td colspan="6" class="p-3 text-slate-500">Chưa có KPI được giao</td></tr>';
 const rows=DB.categoryPeriods[period]||[], total=rows.reduce((s,x)=>s+Number(x.value),0), colors=rows.map((_,i)=>`hsl(${(i*137.508+155)%360},65%,45%)`);
 if(categoryChartInstance){categoryChartInstance.data.labels=rows.map(x=>x.name);categoryChartInstance.data.datasets[0].data=rows.map(x=>Number(x.value)/total*100);categoryChartInstance.data.datasets[0].backgroundColor=colors;categoryChartInstance.update();}
 document.getElementById('category-legend').innerHTML=total>0?rows.map((x,i)=>`<div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full shrink-0" style="background:${colors[i]}"></span><span>${esc(x.name)} (${(Number(x.value)/total*100).toFixed(1)}%)</span></div>`).join(''):'<div class="col-span-2 text-center text-slate-500">Chưa có dữ liệu bán hàng trong kỳ</div>';
}
async function load(){DB=await api('/data');syncRoleFilters();for(const [k,v] of Object.entries(DB.periods)){periodData[k]={revenue:formatVND(v.revenue),orders:v.count+' đơn',aov:formatVND(v.aov),trend:'—',chartTitle:'Doanh thu '+({today:'hôm nay',week:'tuần này',month:'tháng này'}[k]),labels:v.series.map(x=>x.label),values:v.series.map(x=>Number(x.value)/1e6)};}
weekISO=Array.from({length:14},(_,i)=>{let d=new Date(DB.week+'T00:00:00Z');d.setUTCDate(d.getUTCDate()+i);return d.toISOString().slice(0,10)});const fmt=x=>x.slice(8)+'/'+x.slice(5,7);currentWeekDates=weekISO.slice(0,7).map(fmt);nextWeekDates=weekISO.slice(7).map(fmt);
staffList=DB.staff.map(u=>{let a=DB.attendance.filter(x=>x.user_id==u.id&&x.status==='approved');let minutes=a.reduce((t,x)=>t+Number(x.approved_minutes||0),0);let shifts=weekISO.map(d=>DB.assignments.filter(x=>x.user_id==u.id&&x.work_date===d).map(x=>DB.shifts.find(y=>y.id==x.shift_id)?.name||'').filter(Boolean).join(' + ')||'Off');return {id:String(u.id),name:esc(u.name),role:roleLabel(u.role),roleCode:u.role,title:esc(u.email),type:'Theo giờ',baseRate:25000,status:u.status==='active'?'Hoạt động':'Ngừng hoạt động',shifts:shifts.slice(0,7),nextShifts:shifts.slice(7),minutes,actualWork:Number((minutes/60).toFixed(2)),stdWork:0,allowance:0,otHours:0,bonus:0,deduction:0};});
inventoryList=DB.inventory.map(i=>({code:String(i.id),name:esc(i.name),unit:esc(i.unit),open:i.opening == null ? null : Number(i.opening),inQty:i.imported == null ? null : Number(i.imported),outQty:i.exported == null ? null : Number(i.exported),min:Number(i.minimum),soldToday:Number(i.sold_today||0),soldMonth:Number(i.sold_month||0)}));document.getElementById('missing-stock-deductions').textContent=Number(DB.missingDeduction||0)>0?`Có ${DB.missingDeduction} dòng món đã thanh toán chưa đánh dấu trừ kho; cần đối soát.`:'';productList=DB.products.map(p=>({id:String(p.id),name:esc(p.name),category:esc(p.category||'Khác'),price:formatVND(p.base_price),sold:Number(DB.sales.find(x=>x.name===p.name)?.quantity||0),trend:'Tháng này',manualStop:!Number(p.local_active)||!Number(p.global_active),bom:Object.values(p.variants||{})[0]?.bom?Object.values(Object.values(p.variants)[0].bom).map(r=>({code:String(r.ingredient_id),qty:Number(r.quantity)})):[]}));purchaseOrders=DB.purchases.map(p=>({id:String(p.id),supplier:esc(p.supplier),items:esc(p.invoice_code),date:esc(p.invoice_date),status:p.status==='received'?'Đã nhận':p.status==='draft'?'Đang giao':'Đã hủy'}));invoiceList=DB.orders.map(o=>({id:esc(o.order_code),dbid:o.id,time:esc(o.created_at),cashier:esc(o.cashier),method:'Xem chi tiết',total:formatVND(o.total_amount),status:o.status==='completed'?'Thành công':o.status==='cancelled'?'Đã hoàn/hủy':'Chờ xử lý',items:[],reason:''}));
if(revenueChartInstance)revenueChartInstance.destroy();if(categoryChartInstance)categoryChartInstance.destroy();initCharts();changePeriod('today',document.querySelector('.period-btn'));renderStaffTable();renderScheduleMatrix();renderPreferences();renderPayrollTable();renderProductsTable();renderInventoryAndPO();renderInvoicesTable();lucide.createIcons();}
window.addEventListener('DOMContentLoaded',()=>load().catch(e=>alert(e.message)));
    </script>
</body>
</html>