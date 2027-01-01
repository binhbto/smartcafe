<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - SmartCafe</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">
    <!-- Lucide Icons -->

    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="{{ asset('js/qrcode.min.js') }}"></script>
    <script src="{{ asset('js/xlsx.full.min.js') }}"></script>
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
                    800: '#382A22',
                    900: '#271C17',
                    950: '#1C1410',
                },

                indigo: {
                    50:  '#F8F3EE',
                    100: '#F0E5DA',
                    200: '#E5D0BE',
                    300: '#D5B59E',
                    400: '#BB9276',
                    500: '#97694F',
                    600: '#79513D',
                    700: '#633F2E',
                    800: '#503326',
                    900: '#3D281E',
                    950: '#271C17',
                },

                slate: {
                    50:  '#F8F6F2',
                    100: '#F1EDE8',
                    200: '#E7E0D9',
                    300: '#D6CBC1',
                    400: '#A89B90',
                    500: '#77695F',
                    600: '#62564D',
                    700: '#4D423A',
                    800: '#382E27',
                    900: '#271C17',
                    950: '#19120F',
                },

            }
        }
    }
}
    </script>
    <style>
        #tab-management .management-panel.hidden {
    display: none !important;
}
        /* Custom scrollbar for sleek UI */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.25s ease-out;
        }

        .tab-content.active {
            display: block;
        }

        .subtab-content {
            display: none;
            animation: fadeIn 0.2s ease-out;
        }

        .subtab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @media print {

    body:has(#modal-cafe-table-qr:not(.hidden)) * {
        visibility: hidden !important;
    }

    body:has(#modal-cafe-table-qr:not(.hidden))
    #table-qr-print-area,

    body:has(#modal-cafe-table-qr:not(.hidden))
    #table-qr-print-area * {
        visibility: visible !important;
    }

    #table-qr-print-area {
        position: fixed;
        top: 20mm;
        left: 0;
        width: 100%;
        background: white;
        color: black;
    }

}
    </style>
</head>

<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-indigo-600 selection:text-white">

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-[9999] flex flex-col gap-2 pointer-events-none">
    </div>

    <div class="flex h-screen overflow-hidden">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" onclick="toggleSidebar()"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-30 hidden lg:hidden"></div>

        <!-- SIDEBAR (7 Phân hệ điều hướng chính) -->
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-40 w-72 bg-navy-900 text-slate-300 flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static lg:inset-auto shadow-xl">
            <!-- Brand & Scope Header -->
            <div class="p-5 border-b border-slate-800">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-emerald-500 flex items-center justify-center text-white font-display font-bold text-xl shadow-lg shadow-indigo-500/20">
                            K
                        </div>
                        <div>
                            <span
                                class="font-display font-bold text-white text-lg tracking-tight block leading-none">KAVA
                                CHAIN</span>
                            <span
                                class="text-[11px] uppercase tracking-wider text-indigo-400 font-semibold mt-1 block">Admin
                                Portal</span>
                        </div>
                    </div>
                    <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white p-1">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Permission Scope Indicator Box -->
                <div class="mt-4 p-3 rounded-xl bg-slate-800/80 border border-slate-700/80">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Phạm vi phân
                            quyền</span>
                        <span
                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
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
                <p class="px-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Quản trị cơ sở
                </p>

                <!-- 1. Tổng quan & Doanh thu/KPI -->
                <button onclick="switchTab('overview')" data-tab="overview"
                    class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all bg-indigo-600 text-white shadow-md shadow-indigo-950/50">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Tổng quan & Doanh thu/KPI</span>
                    </div>
                </button>

                <!-- 2. Nhân sự, Ca làm & Bảng lương -->
                <button onclick="switchTab('staff')" data-tab="staff"
                    class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-all">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Nhân sự, Ca làm & Lương</span>
                    </div>
                    <span id="sidebar-staff-count"
                        class="text-xs bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 px-2 py-0.5 rounded-md font-semibold">18</span>
                </button>

                <!-- 3. Sản phẩm & Menu quán -->
                <button onclick="switchTab('products')" data-tab="products"
                    class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-all">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="coffee" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Sản phẩm & Định mức BOM</span>
                    </div>
                    <span id="badge-out-of-stock"
                        class="text-xs bg-rose-500/20 text-rose-400 border border-rose-500/30 px-2 py-0.5 rounded-md font-semibold">2
                        hết</span>
                </button>

                <!-- 4. Kho hàng (Nhập/Xuất/Tồn) -->
                <button onclick="switchTab('inventory')" data-tab="inventory"
                    class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-all">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="warehouse" class="w-4 h-4 shrink-0"></i>
                        <span class="truncate">Kho hàng (Nhập/Xuất/Tồn)</span>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                </button>
                <!-- Quản lý Khuyến mãi & KPI -->

                <button onclick="switchTab('campaigns')" data-tab="campaigns"
                    class="nav-btn w-full flex items-center justify-between
           px-3.5 py-2.5 rounded-xl text-sm font-medium
           text-slate-300 hover:bg-slate-800/70 hover:text-white
           transition-all">

                    <div class="flex items-center gap-3 truncate">

                        <i data-lucide="tag" class="w-4 h-4 shrink-0"></i>

                        <span class="truncate">Khuyến mãi & KPI</span>

                    </div>

                </button>

                <button onclick="switchTab('management')"
    data-tab="management"
    class="nav-btn w-full flex items-center justify-between
           px-3.5 py-2.5 rounded-xl text-sm font-medium
           text-slate-300 hover:bg-slate-800/70
           hover:text-white transition-all">

    <div class="flex items-center gap-3 truncate">

        <i data-lucide="settings"
            class="w-4 h-4 shrink-0"></i>

        <span class="truncate">
            Quản trị hệ thống
        </span>

    </div>

</button>
            </nav>

            <!-- Footer Profile -->
            <div class="p-4 border-t border-slate-800 bg-navy-950/50">
                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name=Minh+Tran&background=4f46e5&color=fff&bold=true"
                        onerror="this.src='https://placehold.co/40x40/4f46e5/ffffff?text=MT'" alt="Admin"
                        class="w-10 h-10 rounded-full ring-2 ring-indigo-500/40">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">Admin </p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" title="Đăng xuất"
                            class="text-slate-400 hover:text-rose-400 p-1.5"><i data-lucide="log-out"
                                class="w-4 h-4"></i></button></form>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT WRAPPER -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- TOP HEADER -->
            <header
                class="bg-white border-b border-slate-200 px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-4 z-20 shadow-sm">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()"
                        class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 id="header-store-title"
                                class="font-display font-bold text-lg sm:text-xl text-slate-900">SmartCafe</h1>
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-indigo-600"></i>
                                Vai trò: Admin
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5 hidden sm:block">Địa chỉ: 24 Hàng Bài, Hoàn Kiếm •
                            Trạng thái: <span class="text-emerald-600 font-semibold">Đang mở cửa (06:30 - 23:00)</span>
                        </p>
                    </div>
                </div>

                <!-- Right Controls: Smart BOM Alert Pill + Period Filter -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <button id="header-bom-alert" onclick="switchTab('products')"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition-colors">
                        <i data-lucide="alert-octagon" class="w-3.5 h-3.5 text-rose-600 animate-pulse"></i>
                        <span id="header-bom-alert-text">2 món ngưng bán do hết nguyên liệu</span>
                    </button>

                    <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200" id="period-selector">
                        <button onclick="changePeriod('today', this)"
                            class="period-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-sm transition-all">Hôm
                            nay</button>
                        <button onclick="changePeriod('week', this)"
                            class="period-btn px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all">Tuần
                            này</button>
                        <select id="month-filter"
                            onclick="if (currentKpiPeriod !== 'month') changePeriod('month', this)"
                            onchange="changeReportMonth(this.value)"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 bg-transparent cursor-pointer outline-none">

                            @for ($year = now()->year; $year >= 2020; $year--)
                                @for ($month = 1; $month <= 12; $month++)
                                    @php
                                        $value = sprintf('%04d-%02d', $year, $month);
                                    @endphp

                                    <option value="{{ $value }}" @selected($value === now()->format('Y-m'))>
                                        Tháng {{ $month }}/{{ $year }}
                                    </option>
                                @endfor
                            @endfor

                        </select>
                    </div>

                    <button onclick="switchTab('invoices')"
                        class="relative p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors"
                        title="Thông báo cần xử lý">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        <span
                            class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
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
                                <h2 class="font-display font-bold text-xl text-slate-900">Sản phẩm & Định mức Nguyên
                                    liệu (Recipe / BOM)</h2>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">Liên
                                    kết tự động với Kho quán</span>
                            </div>
                            <p class="text-sm text-slate-500 mt-1">Hệ thống tự động đối chiếu công thức từng món với
                                tồn kho thực tế để xác định chính xác món nào hết do thiếu nguyên liệu gì.</p>
                        </div>
                        <div class="flex items-center gap-2">

                            <button onclick="switchTab('inventory')"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-sm transition-colors">
                                <i data-lucide="warehouse" class="w-4 h-4 text-indigo-600"></i>
                                <span>Kiểm tra Kho nguyên liệu</span>
                            </button>
                        </div>
                    </div>

                    <!-- Dynamic Smart Alert Box for Affected Products -->
                    <div id="products-bom-banner"
                        class="bg-rose-50 border border-rose-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div
                                class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="package-x" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-rose-950" id="products-bom-banner-title">Phát hiện
                                    sản phẩm bị ảnh hưởng do thiếu hụt nguyên liệu trong kho!</h4>
                                <p class="text-xs text-rose-800 mt-0.5" id="products-bom-banner-desc">Khi nhập bổ sung
                                    nguyên liệu đủ định mức ở phân hệ Kho hàng, các món này sẽ tự động sẵn sàng mở bán
                                    lại.</p>
                            </div>
                        </div>
                        <button onclick="openQuickRestockFromBanner()"
                            class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold whitespace-nowrap self-start sm:self-center shadow-sm transition-colors">
                            + Nhập bù nguyên liệu thiếu ngay
                        </button>
                    </div>

                    <!-- Filter Bar -->
                    <div
                        class="bg-white p-4 rounded-2xl border border-slate-200/80 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                        <div class="flex flex-wrap items-center gap-2">
                            <button onclick="filterProducts('all', this)"
                                class="prod-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white">Tất
                                cả sản phẩm</button>
                            <button onclick="filterProducts('available', this)"
                                class="prod-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-emerald-50 text-emerald-700 hover:bg-emerald-100">✅
                                Đang mở bán</button>
                            <button onclick="filterProducts('low', this)"
                                class="prod-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-amber-50 text-amber-700 hover:bg-amber-100">⚠️
                                Sắp hết (Thiếu nguyên liệu)</button>
                            <button onclick="filterProducts('out', this)"
                                class="prod-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100">🚫
                                Tạm ngưng / Hết nguyên liệu</button>
                        </div>
                        <button type="button" onclick="openProductEditor()"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl
                                bg-indigo-600 hover:bg-indigo-700 text-white
                                text-xs font-semibold shadow-sm">

                            <i data-lucide="plus" class="w-4 h-4"></i>
                            Thêm sản phẩm
                        </button>
                        <div class="relative w-full sm:w-64">
                            <i data-lucide="search"
                                class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                            <input type="text" id="prod-search" onkeyup="renderProductsTable()"
                                placeholder="Tìm tên món hoặc nguyên liệu..."
                                class="w-full pl-9 pr-3 py-1.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500">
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
                            <h2 class="font-display font-bold text-xl text-slate-900">Kho hàng quán (Nhập / Xuất / Tồn
                                & Liên kết món)</h2>
                            <p class="text-sm text-slate-500">Kiểm soát tồn kho nguyên vật liệu, xem trước các món bị
                                ảnh hưởng và nhập bổ sung trực tiếp.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <button onclick="openStockIOModal()"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition-colors">
                                <i data-lucide="arrow-left-right" class="w-4 h-4"></i>
                                <span>Tạo phiếu Nhập / Xuất kho</span>
                            </button>
                            <button onclick="openIngredientModal()"
                                class="inline-flex items-center gap-2 px-4 py-2.5
                                    rounded-xl bg-indigo-600 hover:bg-indigo-700
                                    text-white text-sm font-semibold">

                                <i data-lucide="plus" class="w-4 h-4"></i>

                                Thêm nguyên liệu
                            </button>
                        </div>
                    </div>

                    <!-- Dynamic Low Stock Warning Banner -->
                    <div id="inventory-warning-banner"
                        class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div
                                class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-amber-900" id="inventory-warning-title">Cảnh báo
                                    nguyên vật liệu hết hoặc dưới định mức an toàn</h4>
                                <p class="text-xs text-amber-800 mt-0.5" id="inventory-warning-desc">Bấm nút "+ Nhập
                                    nhanh" ngay trên từng dòng nguyên liệu để bổ sung tồn kho và tự động mở bán lại các
                                    món liên quan.</p>
                            </div>
                        </div>

                    </div>

                    <!-- Inventory Detail Table -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <div
                            class="p-4 sm:p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                            <h3 class="font-display font-bold text-base text-slate-900">Bảng cân đối tồn kho quán & Món
                                ăn phụ thuộc</h3>
                            <span class="text-xs text-slate-500">Tiêu hao theo đơn đã thanh toán và giao dịch xuất
                                kho</span>
                        </div>
                        <div class="px-5 py-3 text-xs text-slate-600 bg-indigo-50 border-b border-indigo-100">Số lượng
                            đã bán = lượng xuất kho có liên kết món đã thanh toán. Tồn thực tế là tồn trên hệ thống,
                            chưa phải kết quả kiểm kê. <span id="missing-stock-deductions"
                                class="font-semibold text-amber-700"></span></div>
                        <div class="overflow-x-auto">
                            <div class="flex flex-wrap gap-3 p-4">

                                <input type="text" id="ingredient-search" oninput="renderInventory()"
                                    placeholder="Tìm mã hoặc tên nguyên liệu..."
                                    class="flex-1 min-w-[220px] border border-slate-200
                                            rounded-xl px-3 py-2.5 text-sm">

                                <select id="ingredient-status-filter" onchange="renderInventory()"
                                    class="border border-slate-200 rounded-xl px-3 py-2.5 text-sm">

                                    <option value="all">Tất cả tình trạng</option>
                                    <option value="safe">An toàn</option>
                                    <option value="low">Sắp hết</option>
                                    <option value="out">Hết hàng</option>
                                </select>

                                <select id="ingredient-unit-filter" onchange="renderInventory()"
                                    class="border border-slate-200 rounded-xl px-3 py-2.5 text-sm">

                                    <option value="all">Tất cả đơn vị</option>
                                    <option value="g">Gram (g)</option>
                                    <option value="ml">Mililít (ml)</option>
                                    <option value="cái">Cái</option>
                                </select>

                            </div>
                            <table class="w-full text-left border-collapse min-w-[1120px]">
                                <thead>
                                    <tr
                                        class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                        <th class="py-3.5 px-5 font-semibold">Mã & Tên nguyên vật liệu</th>
                                        <th class="py-3.5 px-3 font-semibold text-right">Tồn đầu</th>
                                        <th class="py-3.5 px-3 font-semibold text-right text-emerald-700">+ Nhập</th>
                                        <th class="py-3.5 px-3 font-semibold text-right text-rose-700">- Xuất</th>
                                        <th class="py-3.5 px-3 font-semibold text-right text-indigo-700">Bán hôm nay
                                        </th>
                                        <th class="py-3.5 px-3 font-semibold text-right text-indigo-700">Bán tháng này
                                        </th>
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
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Doanh thu
                                    quán</span>
                                <span
                                    class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center"><i
                                        data-lucide="wallet" class="w-4 h-4"></i></span>
                            </div>
                            <div class="mt-3 flex items-baseline gap-2">
                                <span id="kpi-revenue"
                                    class="font-display font-extrabold text-2xl text-slate-900">-</span>
                                <span id="kpi-revenue-trend"
                                    class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">-</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1.5">So với cùng kỳ ngày hôm qua</p>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tổng số đơn
                                    hàng</span>
                                <span
                                    class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"><i
                                        data-lucide="shopping-bag" class="w-4 h-4"></i></span>
                            </div>
                            <div class="mt-3 flex items-baseline gap-2">
                                <span id="kpi-orders"
                                    class="font-display font-extrabold text-2xl text-slate-900">-</span>
                                <span class="text-xs font-semibold text-slate-600">TB: <strong
                                        id="kpi-aov">-</strong></span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1.5">Theo thanh toán hoàn tất</p>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">KPI được
                                    giao</span>
                                <span
                                    class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center"><i
                                        data-lucide="target" class="w-4 h-4"></i></span>
                            </div>
                            <div class="mt-3 flex items-baseline justify-between">
                                <span class="font-display font-extrabold text-2xl text-slate-900"
                                    id="kpi-progress">—</span>
                                <span class="text-xs font-semibold text-amber-700" id="kpi-amount">—</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2 rounded-full mt-2 overflow-hidden">
                                <div class="bg-indigo-600 h-full rounded-full" id="kpi-bar" style="width: 0%">
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between">
                                <span id="labor-title"
                                    class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Quỹ lương dự kiến tháng
                                </span>
                                <span
                                    class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center"><i
                                        data-lucide="users" class="w-4 h-4"></i></span>
                            </div>
                            <div class="mt-3 flex items-baseline gap-2">
                                <span id="overview-labor-ratio"
                                    class="font-display font-extrabold text-2xl text-slate-900">—</span>
                            </div>
                            <p id="labor-detail" class="text-xs text-slate-500 mt-1.5">—</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2 bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 id="chart-main-title" class="font-display font-bold text-base text-slate-900">
                                        Biểu đồ doanh thu theo khung giờ (Hôm nay)</h3>
                                    <p class="text-xs text-slate-500">Dữ liệu thanh toán của quán</p>
                                </div>
                            </div>
                            <div class="h-64">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>

                        <div
                            class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                            <div>
                                <h3 class="font-display font-bold text-base text-slate-900">Cơ cấu nhóm sản phẩm</h3>
                                <p class="text-xs text-slate-500">Tỷ trọng giá trị món đã thanh toán (trước giảm giá
                                    cấp đơn)</p>
                            </div>
                            <div class="h-44 my-2">
                                <canvas id="categoryChart"></canvas>
                            </div>
                            <div id="category-legend"
                                class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-slate-100"></div>
                        </div>
                    </div>
                    <!-- ===================================================================== -->
                    <!-- TAB 7: BÁO CÁO ĐIỀU HÀNH NGÀY                                         -->
                    <!-- ===================================================================== -->
                    <section id="dashboard-reports" class="space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h2 class="font-display font-bold text-xl text-slate-900"> Báo cáo điều hành ngày
                                    <span id="daily-report-date">—</span>
                                </h2>
                                <p class="text-sm text-slate-500">Tổng hợp doanh thu két tiền mặt, chuyển khoản và tình
                                    hình vận hành gửi về Tổng công ty.</p>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">

                                <span class="text-xs font-semibold text-slate-500 uppercase">
                                    Doanh thu tiền mặt
                                </span>

                                <p id="report-cash" class="font-display font-bold text-2xl text-slate-900 mt-1">
                                    —
                                </p>

                                <p id="report-cash-count" class="text-xs text-emerald-600 font-medium mt-1">
                                    —
                                </p>

                            </div>
                            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">

                                <span class="text-xs font-semibold text-slate-500 uppercase">
                                    Thanh toán QR
                                </span>

                                <p id="report-qr" class="font-display font-bold text-2xl text-indigo-600 mt-1">
                                    —
                                </p>

                                <p id="report-qr-count" class="text-xs text-slate-500 mt-1">
                                    —
                                </p>

                            </div>

                        </div>
                    </section>
                    <div class="mt-6 bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-bold text-slate-900">
                                KPI của quán & tiến độ hoàn thành
                            </h3>

                            <select id="kpi-filter" onchange="renderOverview(currentKpiPeriod)"
                                class="border border-slate-200 rounded-lg px-3 py-2 text-sm">

                                <option value="all">Tất cả KPI</option>
                                <option value="period">Theo bộ lọc chính</option>

                            </select>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Mục tiêu theo kỳ được giao, không phụ thuộc bộ lọc doanh
                            thu.</p>
                        <div class="overflow-x-auto mt-4">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="p-3">Kỳ KPI</th>
                                        <th class="p-3">Mục tiêu</th>
                                        <th class="p-3">Thực đạt</th>
                                        <th class="p-3">Còn thiếu</th>
                                        <th class="p-3">Tiến độ</th>
                                        <th class="p-3">Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody id="target-history"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- ===================================================================== -->
                <!-- TAB 2: NHÂN SỰ, CA LÀM VIỆC & BẢNG LƯƠNG QUÁN                    -->
                <!-- ===================================================================== -->
                <section id="tab-staff" class="tab-content space-y-6">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div>
                            <h2 class="font-display font-bold text-xl text-slate-900">Quản lý Nhân sự, Phân ca & Bảng
                                lương Quán</h2>
                            <p class="text-sm text-slate-500">Quản lý hồ sơ nhân viên cơ sở, xếp lịch ca tuần và tính
                                lương thực lĩnh theo chấm công.</p>
                        </div>
                        <button onclick="openModal('modal-add-staff')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition-colors self-start">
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
                            <p id="hr-kpi-payroll" class="font-display font-bold text-xl text-slate-900 mt-1">
                                68.450.000₫</p>
                            <p class="text-xs text-emerald-600 font-medium mt-1">Tự động tính từ bảng công</p>
                        </div>
                    </div>

                    <!-- Sub-navigation Tabs -->
                    <div
                        class="inline-flex flex-wrap gap-1.5 p-1.5 rounded-2xl bg-slate-200/70 border border-slate-200">
                        <button onclick="switchStaffSubTab('roster', this)"
                            class="staff-subtab-btn flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-white text-indigo-700 shadow-sm transition-all">
                            <i data-lucide="users" class="w-3.5 h-3.5"></i> Hồ sơ nhân viên
                        </button>
                        <button onclick="switchStaffSubTab('schedule', this)"
                            class="staff-subtab-btn flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 transition-all">
                            <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i> Lịch phân ca tuần (7 ngày)
                        </button>
                        <button onclick="switchStaffSubTab('payroll', this)"
                            class="staff-subtab-btn flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 transition-all">

                            <i data-lucide="banknote" class="w-3.5 h-3.5"></i>
                            Bảng lương & Chấm công

                        </button>
                    </div>

                    <!-- Subtab 2.1: Hồ sơ nhân viên -->
                    <div id="subtab-roster" class="subtab-content active space-y-4">
                        <div
                            class="bg-white p-4 rounded-2xl border border-slate-200/80 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                            <div class="flex flex-wrap items-center gap-2">
                                <button onclick="filterStaff('all', this)"
                                    class="staff-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white">Tất
                                    cả</button>
                                <button onclick="filterStaff('Đang trong ca', this)"
                                    class="staff-filter-btn px-3 py-1.5 rounded-xl text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200">Đang
                                    trong ca</button>
                            </div>
                            <input type="text" id="staff-search" onkeyup="renderStaffTable()"
                                placeholder="Tìm tên, mã NV, vị trí..."
                                class="w-full sm:w-64 px-3.5 py-1.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500">
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[760px]">
                                <thead>
                                    <tr
                                        class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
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
                        <div id="sunday-schedule-reminder"
                            class="bg-gradient-to-r from-indigo-900 via-indigo-800 to-slate-900 text-white rounded-2xl p-4 sm:p-5 shadow-md border border-indigo-700/60 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div
                                    class="w-10 h-10 rounded-xl bg-amber-400/20 border border-amber-400/40 text-amber-300 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="bell-ring" class="w-5 h-5 animate-bounce"></i>
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span
                                            class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-400 text-slate-950">Nhắc
                                            nhở cuối Chủ Nhật</span>
                                        <span id="sunday-reminder-status"
                                            class="text-xs font-semibold text-amber-200">Hôm nay là Chủ Nhật (22/11) •
                                            Hạn chốt lịch tuần sau: 21:00 tối nay</span>
                                    </div>
                                    <h4 id="sunday-reminder-title"
                                        class="font-display font-bold text-base text-white mt-1">Chưa chốt lịch phân ca
                                        Tuần kế tiếp (23/11 - 29/11/2026)!</h4>
                                    <p id="sunday-reminder-desc" class="text-xs text-indigo-200 mt-0.5">Vui lòng rà
                                        soát các ca còn trống/thiếu nhân sự của tuần mới, chỉnh sửa và bấm "Chốt & Gửi
                                        lịch tuần mới" để nhân viên nhận thông báo ca trực sáng mai.</p>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <button type="button" onclick="switchScheduleWeek('next')" id="btn-switch-next-week"
                                    class="px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/20 text-xs font-semibold transition-colors">
                                    Mở lịch Tuần sau (23/11 - 29/11)
                                </button>
                                <button type="button" onclick="publishNextWeekSchedule()" id="btn-publish-next-week"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold shadow-sm transition-colors">
                                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                    <span>Chốt & Gửi lịch tuần mới</span>
                                </button>
                            </div>
                        </div>

                        <!-- Week Switcher & Controls -->
                        <div
                            class="bg-white p-4 rounded-2xl border border-slate-200/80 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200">
                                    <button type="button" onclick="switchScheduleWeek('current')"
                                        id="week-tab-current"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-sm transition-all">
                                        Tuần này (16/11 - 22/11)
                                    </button>
                                    <button type="button" onclick="switchScheduleWeek('next')" id="week-tab-next"
                                        class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all flex items-center gap-1.5">
                                        <span>Tuần sau (23/11 - 29/11)</span>
                                        <span id="next-week-dot"
                                            class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                                    </button>
                                </div>

                                <div id="schedule-alert-box"
                                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                    <span id="schedule-alert-text">Cảnh báo: Ca Chiều Thứ 7 mới có 1/2 Pha chế!</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <select id="schedule-role-filter" onchange="renderScheduleMatrix()"
                                    class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700">
                                    <option value="all">Tất cả bộ phận</option>
                                </select>
                                <button type="button" onclick="copyCurrentToNextWeek()"
                                    class="px-3.5 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-xs font-semibold transition-colors">
                                    Sao chép từ tuần này sang tuần sau
                                </button>
                                <button type="button" onclick="downloadScheduleTemplate()"
                                    class="px-3 py-2 rounded-xl border border-slate-200
           text-slate-700 text-xs font-semibold">
                                    Tải Excel mẫu
                                </button>

                                <button type="button" onclick="document.getElementById('schedule-excel').click()"
                                    class="px-3 py-2 rounded-xl bg-emerald-600
           text-white text-xs font-semibold">
                                    Import Excel
                                </button>
                                <button type="button" onclick="exportScheduleExcel()"
                                    class="px-3 py-2 rounded-xl bg-green-600 hover:bg-green-700
           text-white text-xs font-semibold">
                                    Xuất Excel
                                </button>
                                <input type="file" id="schedule-excel" accept=".xlsx"
                                    onchange="importScheduleExcel(this)" hidden>
                                <button type="button" onclick="addSchedule()"
                                    class="px-3 py-2 bg-indigo-600 text-white rounded-xl text-xs">+ Thêm lịch
                                    làm</button>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[980px] text-xs">
                                <thead id="schedule-matrix-head">
                                    <tr
                                        class="bg-slate-50 text-slate-600 uppercase tracking-wider border-b border-slate-200">
                                        <th
                                            class="py-3.5 px-4 font-bold sticky left-0 bg-slate-50 z-10 border-r border-slate-200 min-w-[180px]">
                                            Nhân viên</th>
                                        <th class="py-3 px-2 text-center font-semibold">Thứ 2<br><span
                                                class="text-[10px] font-normal text-slate-400">16/11</span></th>
                                        <th class="py-3 px-2 text-center font-semibold">Thứ 3<br><span
                                                class="text-[10px] font-normal text-slate-400">17/11</span></th>
                                        <th class="py-3 px-2 text-center font-semibold">Thứ 4<br><span
                                                class="text-[10px] font-normal text-slate-400">18/11</span></th>
                                        <th class="py-3 px-2 text-center font-semibold">Thứ 5<br><span
                                                class="text-[10px] font-normal text-slate-400">19/11</span></th>
                                        <th class="py-3 px-2 text-center font-semibold">Thứ 6<br><span
                                                class="text-[10px] font-normal text-slate-400">20/11</span></th>
                                        <th class="py-3 px-2 text-center font-semibold bg-amber-50/50 text-amber-900">
                                            Thứ 7<br><span class="text-[10px] font-normal">21/11</span></th>
                                        <th
                                            class="py-3 px-2 text-center font-semibold bg-indigo-50/50 text-indigo-900">
                                            Chủ Nhật<br><span class="text-[10px] font-normal">22/11</span></th>
                                        <th class="py-3.5 px-4 text-right font-bold border-l border-slate-200">Tổng
                                            tuần</th>
                                    </tr>
                                </thead>
                                <tbody id="schedule-matrix-body" class="divide-y divide-slate-100"></tbody>
                                <tfoot id="schedule-matrix-footer"
                                    class="bg-slate-100 font-semibold text-slate-700 border-t border-slate-200">
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Subtab 2.3: Bảng lương & Chấm công -->
                    <div id="subtab-payroll" class="subtab-content space-y-4">
                        <div
                            class="bg-white p-4 rounded-2xl border border-slate-200/80 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                            <span id="payroll-approval-badge"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span> Trạng thái: Đang rà soát tại
                                quán
                            </span>
                            <button id="btn-submit-payroll" onclick="approveAndSendPayroll()"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition-colors">
                                <i data-lucide="send" class="w-4 h-4"></i>
                                <span>Xác nhận & Gửi Kế toán chuỗi</span>
                            </button>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[980px] text-sm">
                                <thead>
                                    <tr
                                        class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                        <th class="py-3.5 px-4 font-semibold">Nhân viên</th>
                                        <th class="py-3.5 px-3 font-semibold text-center">Công thực tế</th>
                                        <th class="py-3.5 px-3 font-semibold text-right">Đơn giá lương</th>
                                        <th class="py-3.5 px-3 font-semibold text-right">Phụ cấp</th>
                                        <th class="py-3.5 px-3 font-semibold text-center">Giờ OT (x1.5)</th>
                                        <th class="py-3.5 px-3 font-semibold text-right">Thưởng KPI</th>
                                        <th class="py-3.5 px-3 font-semibold text-right">Khấu trừ</th>
                                        <th
                                            class="py-3.5 px-4 font-semibold text-right bg-emerald-50/60 text-emerald-900">
                                            Thực lĩnh</th>
                                        <th class="py-3.5 px-4 font-semibold text-right">Phiếu lương</th>
                                    </tr>
                                </thead>
                                <tbody id="payroll-table-body" class="divide-y divide-slate-100"></tbody>
                                <tfoot id="payroll-table-footer" class="bg-slate-900 text-white font-bold text-xs">
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </section>
                <!-- TAB: KHUYẾN MÃI & KPI -->

                <section id="tab-campaigns" class="tab-content space-y-6">

                    <div>
                        <h2 class="font-display font-bold text-xl text-slate-900">
                            Quản lý Khuyến mãi & KPI
                        </h2>

                        <p class="text-sm text-slate-500">
                            Thiết lập chương trình ưu đãi và mục tiêu doanh thu của quán.
                        </p>
                    </div>

                    <!-- Thanh chuyển chức năng -->

                    <div class="flex gap-2 border-b border-slate-200 pb-3">

                        <button id="campaign-promotion-btn" onclick="switchCampaignTab('promotion')"
                            class="px-4 py-2 rounded-xl bg-indigo-600
                   text-white text-sm font-semibold">

                            Chương trình khuyến mãi

                        </button>

                        <button id="campaign-kpi-btn" onclick="switchCampaignTab('kpi')"
                            class="px-4 py-2 rounded-xl bg-slate-100
                   text-slate-600 text-sm font-semibold">

                            Chỉ tiêu doanh thu KPI

                        </button>

                    </div>

                    <!-- QUẢN LÝ KHUYẾN MÃI -->

                    <div id="campaign-promotion" class="space-y-5">

                        <div class="bg-white rounded-2xl border
                    border-slate-200 p-5">

                            <div class="flex items-center justify-between gap-3">

                                <h3 class="font-bold text-slate-900">
                                    Danh sách chương trình khuyến mãi
                                </h3>

                                <button onclick="openPromotionModal()"
                                    class="px-4 py-2 rounded-xl bg-indigo-600
               hover:bg-indigo-700 text-white text-sm font-semibold">

                                    + Tạo khuyến mãi

                                </button>

                            </div>

                            <div class="overflow-x-auto mt-4">

                                <table class="w-full text-sm text-left">

                                    <thead class="bg-slate-50 text-slate-500">

                                        <tr>
                                            <th class="p-3">Mã khuyến mãi</th>
                                            <th class="p-3">Tên chương trình</th>
                                            <th class="p-3">Mức giảm</th>
                                            <th class="p-3">Phạm vi áp dụng</th>
                                            <th class="p-3">Thời gian</th>
                                            <th class="p-3">Trạng thái</th>
                                            <th class="p-3">Thao tác</th>
                                        </tr>

                                    </thead>

                                    <tbody id="promotion-table-body">
                                        <tr>
                                            <td colspan="7" class="p-5 text-center text-slate-500">
                                                Chưa tải dữ liệu
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                    <!-- QUẢN LÝ KPI -->

                    <div id="campaign-kpi" class="hidden space-y-5">

                        <div class="bg-white rounded-2xl border
                    border-slate-200 p-5">

                            <div class="flex items-center justify-between gap-3">
                                <h3 class="font-bold text-slate-900">
                                    Danh sách chỉ tiêu doanh thu
                                </h3>

                                <button onclick="openCampaignKpi()"
                                    class="flex items-center gap-2 px-4 py-2 rounded-xl
               bg-indigo-600 hover:bg-indigo-700
               text-white text-sm font-semibold">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                    Tạo KPI
                                </button>
                            </div>

                            <div class="overflow-x-auto mt-4">

                                <table class="w-full text-sm text-left">

                                    <thead class="bg-slate-50 text-slate-500">

                                        <tr>
                                            <th class="p-3">Thời gian</th>
                                            <th class="p-3">Mục tiêu</th>
                                            <th class="p-3">Thực đạt</th>
                                            <th class="p-3">Tiến độ</th>
                                            <th class="p-3">Trạng thái</th>
                                            <th class="p-3">Thao tác</th>
                                        </tr>

                                    </thead>

                                    <tbody id="campaign-kpi-table">
                                        <tr>
                                            <td colspan="6" class="p-5 text-center text-slate-500">
                                                Chưa tải dữ liệu
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </section>

<section id="tab-management" class="tab-content space-y-6">

    <div>

        <h2 class="font-display font-bold text-xl text-slate-900">
            Quản trị hệ thống
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Quản lý thông tin tài khoản và bảo mật hệ thống.
        </p>

    </div>

    @if(session('message'))

        <div class="bg-emerald-50 border border-emerald-200
                    text-emerald-700 p-4 rounded-xl text-sm">

            {{ session('message') }}

        </div>

    @endif

    @if($errors->any())

        <div class="bg-rose-50 border border-rose-200
                    text-rose-700 p-4 rounded-xl text-sm">

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach

        </div>

    @endif
<div class="flex flex-wrap gap-2 bg-slate-100
            p-1.5 rounded-xl w-fit">

    <button type="button"
        data-management="admin"
        onclick="switchManagementTab('admin')"
        class="management-subtab-btn flex items-center gap-2
        px-4 py-2 rounded-lg text-sm font-semibold
        bg-white text-indigo-700 shadow-sm">

        <i data-lucide="user-round" class="w-4 h-4"></i>
        Tài khoản Admin

    </button>

    <button type="button"
        data-management="staff"
        onclick="switchManagementTab('staff')"
        class="management-subtab-btn flex items-center gap-2
        px-4 py-2 rounded-lg text-sm font-semibold text-slate-600">

        <i data-lucide="users" class="w-4 h-4"></i>
        Tài khoản nhân viên

    </button>

    <button type="button"
        data-management="tables"
        onclick="switchManagementTab('tables')"
        class="management-subtab-btn flex items-center gap-2
        px-4 py-2 rounded-lg text-sm font-semibold text-slate-600">

        <i data-lucide="qr-code" class="w-4 h-4"></i>
        Quản lý bàn & QR

    </button>
    <button type="button"
    data-management="payment"
    onclick="switchManagementTab('payment')"
    class="management-subtab-btn flex items-center gap-2
    px-4 py-2 rounded-lg text-sm font-semibold text-slate-600">

    <i data-lucide="wallet" class="w-4 h-4"></i>

    Cấu hình thanh toán

</button>

</div>
    <div id="management-admin"
    class="management-panel grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- Thông tin tài khoản -->
        <div class="xl:col-span-2 bg-white rounded-2xl
                    border border-slate-200 shadow-sm p-6">

            <div class="flex items-center gap-3 mb-6">

                <div class="w-11 h-11 rounded-xl bg-indigo-50
                            text-indigo-600 flex items-center
                            justify-center">

                    <i data-lucide="user-round"
                        class="w-5 h-5"></i>

                </div>

                <div>

                    <h3 class="font-bold text-slate-900">
                        Thông tin tài khoản
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Cập nhật thông tin đăng nhập của Admin
                    </p>

                </div>

            </div>

            <form method="POST"
                action="{{ route('admin.accounts') }}"
                class="space-y-5">

                @csrf

                <input type="hidden" name="id"
                    value="{{ auth()->id() }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>

                        <label class="block text-sm font-medium mb-2">
                            Họ và tên
                        </label>

                        <input type="text"
                            name="name"
                            value="{{ old('name', auth()->user()->name) }}"
                            required
                            class="w-full border border-slate-200
                                   rounded-xl px-4 py-3 text-sm
                                   focus:outline-none focus:border-indigo-500">

                        @error('name')
                            <p class="text-xs text-rose-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <div>

                        <label class="block text-sm font-medium mb-2">
                            Email
                        </label>

                        <input type="email"
                            name="email"
                            value="{{ old('email', auth()->user()->email) }}"
                            required
                            class="w-full border border-slate-200
                                   rounded-xl px-4 py-3 text-sm
                                   focus:outline-none focus:border-indigo-500">

                        @error('email')
                            <p class="text-xs text-rose-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>

                <div class="border-t border-slate-100 pt-5">

                    <h4 class="font-semibold text-sm mb-4">
                        Bảo mật tài khoản
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>

                            <label class="block text-sm font-medium mb-2">
                                Mật khẩu hiện tại
                            </label>

                            <input type="password"
                                name="current_password"
                                autocomplete="off"
                                required
                                class="w-full border border-slate-200
                                       rounded-xl px-4 py-3 text-sm">

                            @error('current_password')
                                <p class="text-xs text-rose-600 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <div>

                            <label class="block text-sm font-medium mb-2">
                                Mật khẩu mới
                            </label>

                            <input type="password"
                                name="password"
                                autocomplete="new-password"
                                minlength="12"
                                maxlength="72"
                                placeholder="Không bắt buộc"
                                class="w-full border border-slate-200
                                       rounded-xl px-4 py-3 text-sm">

                            <p class="text-xs text-slate-400 mt-2">
                                Tối thiểu 12 ký tự nếu đổi mật khẩu.
                            </p>

                            @error('password')
                                <p class="text-xs text-rose-600 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                </div>

                <div class="flex justify-end">

                    <button type="submit"
                        class="flex items-center gap-2 px-5 py-2.5
                               rounded-xl bg-indigo-600
                               hover:bg-indigo-700 text-white
                               text-sm font-semibold">

                        <i data-lucide="save" class="w-4 h-4"></i>
                        Lưu thay đổi

                    </button>

                </div>

            </form>

        </div>

        <!-- Thông tin phân quyền -->
        <div class="space-y-5">

            <div class="bg-white rounded-2xl
                        border border-slate-200 shadow-sm p-5">

                <div class="flex items-center gap-2 mb-5">

                    <i data-lucide="shield-check"
                        class="w-5 h-5 text-emerald-600"></i>

                    <h3 class="font-bold text-slate-900">
                        Thông tin phân quyền
                    </h3>

                </div>

                <div class="flex items-center justify-between py-3
                            border-b border-slate-100">

                    <span class="text-sm text-slate-500">
                        Vai trò
                    </span>

                    <span class="px-3 py-1 rounded-full
                                 bg-indigo-50 text-indigo-700
                                 text-xs font-semibold">
                        Admin
                    </span>

                </div>

                <div class="flex items-center justify-between py-3">

                    <span class="text-sm text-slate-500">
                        Trạng thái
                    </span>

                    @if(auth()->user()->status === 'active')

                        <span class="px-3 py-1 rounded-full
                                     bg-emerald-50 text-emerald-700
                                     text-xs font-semibold">
                            Hoạt động
                        </span>

                    @else

                        <span class="px-3 py-1 rounded-full
                                     bg-rose-50 text-rose-700
                                     text-xs font-semibold">
                            Ngừng hoạt động
                        </span>

                    @endif

                </div>

            </div>

            <!-- Truy cập nhanh -->
            <div class="bg-white rounded-2xl
                        border border-slate-200 shadow-sm p-5">

                <h3 class="font-bold text-slate-900 mb-4">
                    Truy cập nhanh
                </h3>

                <div class="space-y-3">

                    @can('access-cashier')

                        <a href="{{ route('cashier.pos') }}"
                            class="flex items-center gap-3 p-3
                                   rounded-xl bg-slate-50
                                   hover:bg-indigo-50 text-sm">

                            <i data-lucide="monitor"
                                class="w-4 h-4 text-indigo-600"></i>

                            Giao diện thu ngân

                        </a>

                    @endcan

                    @can('access-barista')

                        <a href="{{ route('barista.dashboard') }}"
                            class="flex items-center gap-3 p-3
                                   rounded-xl bg-slate-50
                                   hover:bg-indigo-50 text-sm">

                            <i data-lucide="coffee"
                                class="w-4 h-4 text-indigo-600"></i>

                            Giao diện pha chế

                        </a>

                    @endcan

                </div>

            </div>

        </div>

    </div>
<div id="management-staff"
    class="management-panel hidden bg-white rounded-2xl
    border border-slate-200 shadow-sm p-5">

    <div class="flex items-center justify-between gap-4 mb-5">

        <h3 class="font-bold text-slate-900">
            Quản lý tài khoản nhân viên
        </h3>

        <button onclick="switchTab('staff')"
            class="flex items-center gap-2 px-4 py-2
                   rounded-xl bg-indigo-600 hover:bg-indigo-700
                   text-white text-sm font-semibold">

            <i data-lucide="user-plus" class="w-4 h-4"></i>

            Thêm nhân viên

        </button>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50 text-slate-500">

                <tr>
                    <th class="p-3">Nhân viên</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Vai trò</th>
                    <th class="p-3">Trạng thái tài khoản</th>
                    <th class="p-3 text-right">Thao tác</th>
                </tr>

            </thead>

            <tbody id="staff-account-table"></tbody>

        </table>

    </div>

</div>
<div id="management-tables"
    class="management-panel hidden bg-white rounded-2xl
    border border-slate-200 shadow-sm p-6">

    <div class="flex items-center justify-between mb-5">

        <div>
            <h3 class="font-bold text-lg text-slate-900">
                Quản lý bàn & QR đặt món
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Tổng số bàn: <span id="cafe-table-count">0</span>
            </p>
        </div>

        <button onclick="openCafeTableModal()"
            class="flex items-center gap-2 px-4 py-2.5
            bg-indigo-600 hover:bg-indigo-700 text-white
            rounded-xl text-sm font-semibold">

            <i data-lucide="plus" class="w-4 h-4"></i>
            Thêm bàn

        </button>

    </div>

    <div class="mb-4">

        <input type="text"
            id="cafe-table-search"
            oninput="renderCafeTables()"
            placeholder="Tìm kiếm mã bàn..."
            class="w-full md:w-72 border border-slate-200
            rounded-xl px-4 py-2.5 text-sm">

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-slate-50 text-slate-500">

                <tr>
                    <th class="px-5 py-3 text-left">
                        Mã bàn
                    </th>

                    <th class="px-5 py-3 text-right">
                        Thao tác
                    </th>
                </tr>

            </thead>

            <tbody id="cafe-table-body"
                class="divide-y divide-slate-100">

            </tbody>

        </table>

    </div>

</div>
<div id="management-payment"
    class="management-panel hidden space-y-5">

    <!-- Trạng thái kết nối tự động -->
    <div class="flex flex-wrap items-center
        justify-between gap-3 p-4 rounded-xl
        bg-amber-50 border border-amber-200">

        <div class="flex items-center gap-3">

            <i data-lucide="plug"
                class="w-6 h-6 text-amber-600">
            </i>

            <div>
                <h4 class="font-semibold text-sm text-slate-900">
                    Kết nối thanh toán tự động
                </h4>

                <p class="text-xs text-slate-500 mt-1">
                    Chưa tích hợp dịch vụ xác minh giao dịch ngân hàng.
                </p>
            </div>

        </div>

        <span id="payment-connection-status"
            class="px-3 py-1.5 rounded-full bg-amber-100
            text-amber-700 text-xs font-semibold">

            Chưa kết nối

        </span>

    </div>

    <!-- Danh sách tài khoản -->
    <div class="bg-white rounded-2xl border
        border-slate-200 shadow-sm p-6">

        <div class="flex flex-wrap items-center
            justify-between gap-4 mb-5">

            <div>
                <h3 class="font-bold text-lg text-slate-900">
                    Tài khoản ngân hàng
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Tổng số tài khoản:
                    <span id="payment-account-count">0</span>
                </p>
            </div>

            <button type="button"
                onclick="openPaymentAccount()"
                class="flex items-center gap-2 px-4 py-2.5
                rounded-xl bg-indigo-600 hover:bg-indigo-700
                text-white text-sm font-semibold">

                <i data-lucide="plus" class="w-4 h-4"></i>

                Thêm tài khoản

            </button>

        </div>

        <div id="payment-overview-status"
            class="text-sm font-medium text-slate-500 mb-5">
            Đang tải cấu hình...
        </div>

        <div id="payment-account-list"
            class="grid grid-cols-1 xl:grid-cols-2 gap-4">

        </div>

</section>
            </main>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODALS (Thêm NV, Gán/Đổi ca, Payslip, Chi tiết BOM, Kho, Hóa đơn)    -->
    <!-- ===================================================================== -->

    <!-- Modal: Chi tiết Công thức & Tồn kho Nguyên liệu (Recipe / BOM Modal) -->
    <div id="modal-product-bom"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div
            class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between pb-3.5 border-b border-slate-100 gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 id="bom-modal-title" class="font-display font-bold text-lg text-slate-900">Trà Sữa Trân
                            Châu Đường Đen</h3>
                        <span id="bom-modal-status-badge"
                            class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">Hết
                            hàng (Do hết nguyên liệu)</span>
                    </div>
                    <p id="bom-modal-meta" class="text-xs text-slate-500 mt-1">Mã món: SP-01 • Danh mục: Trà sữa • Giá
                        bán: 55.000₫</p>
                </div>
                <button onclick="closeModal('modal-product-bom')" class="text-slate-400 hover:text-slate-600 p-1"><i
                        data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="mt-4">

                <label class="block text-xs font-semibold text-slate-600 mb-2">
                    Kích cỡ sản phẩm
                </label>

                <select id="bom-modal-variant" onchange="changeBomModalSize(this.value)"
                    class="w-full border border-slate-200
               rounded-xl px-3 py-2 text-sm">
                </select>

            </div>
            <!-- Capacity Summary Box -->
            <div id="bom-modal-capacity-box"
                class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Khả năng phục vụ từ tồn
                        kho hiện tại</p>
                    <p id="bom-modal-max-servings" class="font-display font-bold text-lg text-slate-900 mt-0.5">0 ly
                        có thể pha chế</p>
                </div>
                <div id="bom-modal-bottleneck"
                    class="text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-xl">
                    Nguyên liệu giới hạn: Trân châu đen (0 kg)
                </div>
            </div>

            <!-- BOM Ingredients Table -->
            <div class="mt-4 overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr
                            class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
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
                <button id="bom-modal-manual-toggle" type="button" onclick="toggleManualStopFromModal()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                    Tạm ngưng bán thủ công
                </button>
                <div class="flex flex-wrap items-center gap-2">
                    <button id="bom-modal-restock-btn" type="button" onclick="requestRestockFromBomModal()"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition-colors">
                        <i data-lucide="package-plus" class="w-4 h-4"></i>
                        <span>Tạo yêu cầu nhập nguyên liệu thiếu</span>
                    </button>
                    <button type="button" onclick="closeModal('modal-product-bom')"
                        class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 1A: Thêm Nhân Viên Mới Vào  -->
    <div id="modal-add-staff"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div
            class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-display font-bold text-lg text-slate-900">Thêm nhân viên mới vào quán</h3>
                <button onclick="closeModal('modal-add-staff')" class="text-slate-400 hover:text-slate-600"><i
                        data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="handleAddNewStaff(event)" novalidate class="mt-4 space-y-3.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Họ và tên nhân viên</label>
                    <input type="text" id="new-staff-name" required placeholder="VD: Nguyễn Văn An"
                        class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-indigo-500">
                    <p id="staff-name-error" class="hidden text-xs text-red-600 mt-1">
                    </p>
                </div>
                <!-- Email -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Email
                    </label>

                    <input type="email" id="new-staff-email" required maxlength="255"
                        placeholder="nhanvien@gmail.com"
                        class="w-full rounded-xl border border-slate-200 p-2.5 text-sm">

                    <p id="staff-email-error" class="hidden text-xs text-red-600 mt-1"></p>
                </div>

                <!-- Mật khẩu -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Mật khẩu
                    </label>

                    <input type="password" id="new-staff-password" required minlength="8" maxlength="100"
                        autocomplete="new-password" placeholder="Tối thiểu 8 ký tự"
                        class="w-full rounded-xl border border-slate-200 p-2.5 text-sm">

                    <p id="staff-password-error" class="hidden text-xs text-red-600 mt-1"></p>
                </div>

                <!-- Mã PIN -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Mã PIN
                    </label>

                    <input type="password" id="new-staff-pin" required maxlength="4" inputmode="numeric"
                        placeholder="Mã PIN gồm 4 chữ số"
                        class="w-full rounded-xl border border-slate-200 p-2.5 text-sm">

                    <p id="staff-pin-error" class="hidden text-xs text-red-600 mt-1"></p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Vị trí chuyên môn</label>
                        <select id="new-staff-role"
                            class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-indigo-500">
                            <option value="">Chọn chức vụ</option>
                        </select>
                        <p id="staff-role-error" class="hidden text-xs text-red-600 mt-1">
                        </p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Hình thức tính lương</label>
                        <input value="Theo giờ" readonly
                            class="w-full rounded-xl border border-slate-200 p-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label id="new-staff-rate-label" class="block text-xs font-semibold text-slate-700 mb-1">Đơn giá
                        cố định (VNĐ/giờ)</label>
                    <input type="number" id="new-staff-rate" required value="25000" readonly
                        class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-indigo-500">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-add-staff')"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">Hủy</button>
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Lưu
                        hồ sơ nhân viên</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 1B: Gán / Đổi Ca Trong Ma Trận Phân Ca -->
    <div id="modal-staff-profile" class="fixed inset-0 bg-slate-900/60 z-50 hidden items-center justify-center p-4">
        <section role="dialog" aria-modal="true" aria-labelledby="staff-profile-title"
            class="bg-white rounded-2xl shadow-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto">
            <header class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <div>
                    <h3 id="staff-profile-title" class="text-lg font-bold text-slate-900">Hồ sơ nhân viên</h3>
                    <p class="text-xs text-slate-500 mt-1">Quản lý thông tin nhân sự quán</p>
                </div><button type="button" aria-label="Đóng"
                    class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"
                    onclick="closeModal('modal-staff-profile')"><i data-lucide="x" class="w-5 h-5"></i></button>
            </header>
            <div id="staff-profile-body" class="p-6"></div>
        </section>
    </div>
    <div id="modal-add-schedule" class="fixed inset-0 bg-slate-900/60 z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 w-full max-w-md"><button class="float-right"
                onclick="closeModal('modal-add-schedule')">Đóng</button>
            <h3 class="font-bold mb-4">Thêm lịch làm</h3>
            <div id="add-schedule-body" class="space-y-3"></div>
        </div>
    </div>
    <div id="modal-cell-shift"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-display font-bold text-lg text-slate-900">Phân ca / Đổi ca làm việc</h3>
                    <p id="cell-shift-subtitle" class="text-xs text-indigo-600 font-semibold mt-0.5">Nhân viên: Lê
                        Quốc Bảo • Thứ 2 (16/11)</p>
                </div>
                <button onclick="closeModal('modal-cell-shift')" class="text-slate-400 hover:text-slate-600"><i
                        data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="mt-4 space-y-2.5">
                <p class="text-xs font-semibold text-slate-600 mb-2">Chọn khung ca áp dụng cho ngày này:</p>

                <div id="dynamic-shifts" class="space-y-2"></div>
            </div>
        </div>
    </div>

    <!-- Modal 1C: Phiếu Lương Chi Tiết Nhân Viên (Payslip Modal) -->
    <div id="modal-payslip"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-display font-bold text-lg text-slate-900">Phiếu Lương Chi Tiết (Payslip)</h3>
                        <p id="payslip-period" class="text-xs text-slate-500">Kỳ lương Tháng 11/2026 • CN Hoàn Kiếm
                        </p>
                    </div>
                </div>
                <button onclick="closeModal('modal-payslip')" class="text-slate-400 hover:text-slate-600"><i
                        data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <div id="payslip-content" class="mt-4 space-y-4 text-sm">
                <!-- Populated by JS -->
            </div>

            <div class="mt-5 pt-3 border-t border-slate-100 flex justify-between items-center">
                <button onclick="showToast('Đã xuất phiếu lương PDF gửi cho nhân viên!', 'success')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i data-lucide="printer" class="w-4 h-4"></i> In / Gửi phiếu lương
                </button>
                <button onclick="closeModal('modal-payslip')"
                    class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold">Đóng</button>
            </div>
        </div>
    </div>
    <div id="modal-payment-account"
    class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm
    z-50 hidden items-center justify-center p-4">

    <div class="bg-white rounded-2xl p-6
        w-full max-w-lg shadow-xl">

        <div class="flex items-center justify-between mb-5">

            <h3 id="payment-modal-title"
                class="font-bold text-lg text-slate-900">

                Thêm tài khoản ngân hàng

            </h3>

            <button type="button"
                onclick="closePaymentModal()"
                class="text-slate-400 hover:text-slate-700">

                <i data-lucide="x" class="w-5 h-5"></i>

            </button>

        </div>

        <form id="payment-settings-form"
            onsubmit="savePaymentSettings(event)"
            novalidate
            class="space-y-4">

            <input type="hidden" id="payment-id">

            <input type="hidden" id="payment-action" value="save">

            <input type="hidden" id="payment-target-enabled">

            <p id="payment-action-description"
                class="text-sm text-slate-600 hidden">
            </p>

            <div id="payment-account-fields" class="space-y-4">

                <!-- Ngân hàng -->
                <div>

                    <label class="block text-sm font-semibold mb-2">
                        Ngân hàng
                    </label>

                    <select id="payment-bank_bin"
                        name="bank_bin"
                        class="w-full border border-slate-200
                        rounded-xl px-4 py-3 text-sm">

                        <option value="">-- Chọn ngân hàng --</option>

                        @foreach(config('vietqr.banks', []) as $bin => $name)

                            <option value="{{ $bin }}">
                                {{ $name }}
                            </option>

                        @endforeach

                    </select>

                    <p data-payment-error="bank_bin"
                        class="text-xs text-rose-600 mt-1 hidden">
                    </p>

                </div>

                <!-- Số tài khoản -->
                <div>

                    <label class="block text-sm font-semibold mb-2">
                        Số tài khoản
                    </label>

                    <input type="text"
                        id="payment-account_number"
                        name="account_number"
                        inputmode="numeric"
                        maxlength="30"
                        placeholder="Nhập số tài khoản"
                        class="w-full border border-slate-200
                        rounded-xl px-4 py-3 text-sm">

                    <p data-payment-error="account_number"
                        class="text-xs text-rose-600 mt-1 hidden">
                    </p>

                </div>

                <!-- Tên chủ tài khoản -->
                <div>

                    <label class="block text-sm font-semibold mb-2">
                        Tên chủ tài khoản
                    </label>

                    <input type="text"
                        id="payment-account_name"
                        name="account_name"
                        maxlength="150"
                        placeholder="Nhập tên chủ tài khoản"
                        class="w-full border border-slate-200
                        rounded-xl px-4 py-3 text-sm uppercase">

                    <p data-payment-error="account_name"
                        class="text-xs text-rose-600 mt-1 hidden">
                    </p>

                </div>

            </div>

            <!-- Xác nhận mật khẩu Admin -->
            <div>

                <label class="block text-sm font-semibold mb-2">
                    Mật khẩu Admin
                </label>

                <input type="password"
                    id="payment-current_password"
                    name="current_password"
                    autocomplete="current-password"
                    placeholder="Nhập mật khẩu hiện tại"
                    class="w-full border border-slate-200
                    rounded-xl px-4 py-3 text-sm">

                <p data-payment-error="current_password"
                    class="text-xs text-rose-600 mt-1 hidden">
                </p>

            </div>

            <p id="payment-settings-error"
                class="text-sm text-rose-600 hidden">
            </p>

            <div class="flex justify-end gap-3 pt-4
                border-t border-slate-100">

                <button type="button"
                    onclick="closePaymentModal()"
                    class="px-4 py-2.5 border rounded-xl text-sm">

                    Hủy

                </button>

                <button type="submit"
                    id="payment-submit-btn"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600
                    hover:bg-indigo-700 text-white
                    text-sm font-semibold">

                    Lưu tài khoản

                </button>

            </div>

        </form>

    </div>

</div>
    <div id="modal-cafe-table-qr"
    class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm
    z-50 hidden items-center justify-center p-4">

    <div class="bg-white rounded-2xl p-6 w-full max-w-md">

        <div id="table-qr-print-area" class="text-center">

            <h3 class="text-xl font-bold">
                SmartCafe
            </h3>

            <h2 id="qr-table-number"
                class="text-2xl font-bold mt-3">
            </h2>

            <div id="qr-table-image"
                class="flex justify-center my-6">
            </div>

            <p class="text-sm text-slate-600">
                Quét mã QR để đặt món
            </p>

        </div>

        <div class="mt-5">

            <label class="text-xs font-semibold text-slate-500">
                Đường dẫn đặt món
            </label>

            <input id="qr-table-url"
                readonly
                class="w-full border rounded-xl px-3 py-2 text-xs mt-1">
        </div>

        <div class="flex justify-center gap-3 mt-5">

            <button type="button"
                onclick="closeModal('modal-cafe-table-qr')"
                class="px-4 py-2 border rounded-xl text-sm">
                Đóng
            </button>

            <button type="button"
                onclick="window.print()"
                class="px-5 py-2 bg-indigo-600 text-white
                rounded-xl text-sm font-semibold">
                In mã QR
            </button>

        </div>

    </div>

</div>
    <div id="modal-cafe-table"
    class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm
    z-50 hidden items-center justify-center p-4">

    <div class="bg-white rounded-2xl p-6 w-full max-w-md">

        <h3 id="cafe-table-modal-title"
            class="font-bold text-lg text-slate-900 mb-5">
            Thêm bàn
        </h3>

        <form onsubmit="saveCafeTable(event)" novalidate>

            <input type="hidden" id="cafe-table-id">

            <label class="block text-sm font-semibold mb-2">
                Mã bàn
            </label>

            <input type="text"
                id="cafe-table-number"
                placeholder="Ví dụ: BAN-051"
                maxlength="30"
                class="w-full border border-slate-200
                rounded-xl px-4 py-3 uppercase">

            <p id="cafe-table-error"
                class="text-xs text-rose-600 mt-2 hidden">
            </p>

            <div class="flex justify-end gap-3 mt-6">

                <button type="button"
                    onclick="closeModal('modal-cafe-table')"
                    class="px-4 py-2 border rounded-xl text-sm">
                    Hủy
                </button>

                <button type="submit"
                    class="px-4 py-2 bg-indigo-600
                    text-white rounded-xl text-sm font-semibold">
                    Lưu thông tin
                </button>

            </div>

        </form>

    </div>

</div>
    <!-- Modal 2: Tạo phiếu Nhập / Xuất kho nội bộ -->
    <div id="modal-stock-io"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-display font-bold text-lg text-slate-900">Tạo phiếu Nhập / Xuất kho quán</h3>
                <button onclick="closeModal('modal-stock-io')" class="text-slate-400 hover:text-slate-600"><i
                        data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="handleStockIO(event)" class="mt-4 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Loại phiếu kho</label>
                    <select id="stock-io-type"
                        class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-emerald-500">
                        <option value="in">+ Nhập kho bổ sung tại quán</option>
                        <option value="out">- Xuất kho pha chế / Xuất hủy hỏng</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nguyên vật liệu</label>
                    <select id="stock-io-item"
                        class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-emerald-500">
                        <!-- Populated by JS -->
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Số lượng</label>
                    <input type="number" id="stock-io-qty" min="1" value="5" required
                        class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lý do ghi nhận</label>
                    <input type="text" id="stock-io-note"
                        placeholder="VD: Xuất pha chế ca chiều / Nhập bổ sung..." required
                        class="w-full rounded-xl border border-slate-200 p-2.5 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-stock-io')"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">Đóng</button>
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">Xác
                        nhận ghi sổ kho</button>
                </div>
            </form>
        </div>
    </div>
    <div id="modal-campaign-kpi"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm
           z-50 hidden items-center justify-center p-4">

        <div class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-xl">

            <div class="flex items-center justify-between mb-5">

                <h3 id="campaign-kpi-title" class="text-lg font-bold text-slate-900">
                    Tạo chỉ tiêu doanh thu
                </h3>

                <button type="button" onclick="closeModal('modal-campaign-kpi')">
                    <i data-lucide="x" class="w-5 h-5 text-slate-400"></i>
                </button>

            </div>

            <form onsubmit="saveCampaignKpi(event)" class="space-y-4">

                <input type="hidden" id="campaign-kpi-id">

                <div class="grid grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Từ ngày
                        </label>

                        <input type="date" id="campaign-kpi-from" required
                            class="w-full border rounded-xl p-3 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Đến ngày
                        </label>

                        <input type="date" id="campaign-kpi-to" required
                            class="w-full border rounded-xl p-3 text-sm">
                    </div>

                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Mục tiêu doanh thu (VNĐ)
                    </label>

                    <input type="number" id="campaign-kpi-amount" min="1" step="1" required
                        placeholder="Ví dụ: 100000000" class="w-full border rounded-xl p-3 text-sm">
                </div>

                <p id="campaign-kpi-error" class="hidden text-sm text-rose-600">
                </p>

                <div class="flex justify-end gap-3 pt-3">

                    <button type="button" onclick="closeModal('modal-campaign-kpi')"
                        class="px-4 py-2 rounded-xl border text-sm">
                        Hủy
                    </button>

                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-indigo-600
                           hover:bg-indigo-700 text-white
                           text-sm font-semibold">
                        Lưu chỉ tiêu
                    </button>

                </div>

            </form>

        </div>
    </div>
    <div id="modal-staff-account"
    class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm
           z-50 hidden items-center justify-center p-4">

    <div class="bg-white rounded-2xl w-full max-w-md p-6">

        <h3 id="staff-account-title"
            class="font-bold text-lg mb-4">
        </h3>

        <form onsubmit="saveStaffAccount(event)"
            class="space-y-4">

            <input type="hidden" id="staff-account-id">
            <input type="hidden" id="staff-account-action">

            <div>

                <label class="block text-sm font-medium mb-2">
                    Mật khẩu Admin hiện tại
                </label>

                <input type="password"
                    id="staff-account-current"
                    required
                    class="w-full border rounded-xl p-3 text-sm">

            </div>

            <div id="staff-password-fields" class="space-y-4">

                <div>

                    <label class="block text-sm font-medium mb-2">
                        Mật khẩu mới của nhân viên
                    </label>

                    <input type="password"
                        id="staff-account-password"
                        autocomplete="new-password"
                        class="w-full border rounded-xl p-3 text-sm">

                </div>

                <div>

                    <label class="block text-sm font-medium mb-2">
                        Xác nhận mật khẩu mới
                    </label>

                    <input type="password"
                        id="staff-account-confirmation"
                        autocomplete="new-password"
                        class="w-full border rounded-xl p-3 text-sm">

                </div>

            </div>

            <p id="staff-account-error"
                class="hidden text-sm text-rose-600"></p>

            <div class="flex justify-end gap-2">

                <button type="button"
                    onclick="closeModal('modal-staff-account')"
                    class="px-4 py-2 border rounded-xl text-sm">

                    Hủy

                </button>

                <button type="submit"
                    class="px-4 py-2 rounded-xl bg-indigo-600
                           text-white text-sm font-semibold">

                    Xác nhận

                </button>

            </div>

        </form>

    </div>
</div>
    <div id="modal-promotion"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm
           z-50 hidden items-center justify-center p-4">

        <div class="bg-white rounded-2xl w-full max-w-xl p-6
                max-h-[90vh] overflow-y-auto shadow-xl">

            <h3 id="promotion-modal-title" class="text-lg font-bold mb-5">
                Tạo chương trình khuyến mãi
            </h3>

            <form onsubmit="savePromotion(event)" class="space-y-4">

                <input type="hidden" id="promotion-id">

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Tên chương trình
                    </label>

                    <input id="promotion-name" required class="w-full border rounded-xl p-3 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Mã khuyến mãi
                    </label>

                    <input id="promotion-code" placeholder="VD: NEWYEAR2027" required
                        class="w-full border rounded-xl p-3 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">

                    <div>
                        <label class="block text-sm mb-1">
                            Loại giảm giá
                        </label>

                        <select id="promotion-type" onchange="changePromotionType()"
                            class="w-full border rounded-xl p-3 text-sm">

                            <option value="percentage">
                                Phần trăm (%)
                            </option>

                            <option value="fixed">
                                Số tiền cố định (đ)
                            </option>

                        </select>
                    </div>

                    <div>
                        <label class="block text-sm mb-1">
                            Mức giảm
                        </label>

                        <input type="number" id="promotion-value" min="0.01" step="0.01" required
                            class="w-full border rounded-xl p-3 text-sm">
                    </div>

                </div>

                <div>
                    <label class="block text-sm mb-1">
                        Phạm vi áp dụng
                    </label>

                    <select id="promotion-scope" onchange="togglePromotionProducts()"
                        class="w-full border rounded-xl p-3 text-sm">

                        <option value="order">Toàn bộ đơn hàng</option>

                        <option value="product">Sản phẩm được chọn</option>

                    </select>
                </div>

                <div id="promotion-products-wrapper" class="hidden">

                    <label class="block text-sm mb-1">
                        Sản phẩm áp dụng
                    </label>

                    <select id="promotion-products" multiple class="w-full border rounded-xl p-3 h-32 text-sm">
                    </select>

                    <p class="text-xs text-slate-500 mt-1">
                        Giữ Ctrl để chọn nhiều sản phẩm.
                    </p>

                </div>

                <div class="grid grid-cols-2 gap-3">

                    <div>
                        <label class="block text-sm mb-1">
                            Đơn hàng tối thiểu
                        </label>

                        <input type="number" id="promotion-min" min="0" value="0" required
                            class="w-full border rounded-xl p-3 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm mb-1">
                            Giảm tối đa
                        </label>

                        <input type="number" id="promotion-max" min="1" placeholder="Không giới hạn"
                            class="w-full border rounded-xl p-3 text-sm">
                    </div>

                </div>

                <div>
                    <label class="block text-sm mb-1">
                        Giới hạn lượt sử dụng
                    </label>

                    <input type="number" id="promotion-limit" min="1" placeholder="Không giới hạn"
                        class="w-full border rounded-xl p-3 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">

                    <div>
                        <label class="block text-sm mb-1">
                            Thời gian bắt đầu
                        </label>

                        <input type="datetime-local" id="promotion-start" required
                            class="w-full border rounded-xl p-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm mb-1">
                            Thời gian kết thúc
                        </label>

                        <input type="datetime-local" id="promotion-end" required
                            class="w-full border rounded-xl p-2 text-sm">
                    </div>

                </div>

                <p id="promotion-form-error" class="text-sm text-rose-600"></p>

                <div class="flex justify-end gap-2">

                    <button type="button" onclick="closeModal('modal-promotion')"
                        class="px-4 py-2 rounded-xl border">
                        Hủy
                    </button>

                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-indigo-600
                           text-white disabled:opacity-50">
                        Lưu khuyến mãi
                    </button>

                </div>

            </form>

        </div>

    </div>
    <div id="modal-ingredient"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm
           z-50 hidden items-center justify-center p-4">

        <div class="bg-white rounded-2xl max-w-md w-full
                p-6 shadow-xl">

            <h3 id="ingredient-modal-title" class="text-lg font-bold mb-5">
                Thêm nguyên liệu
            </h3>

            <form onsubmit="saveIngredient(event)" class="space-y-4" novalidate>

                <input type="hidden" id="ingredient-id">

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Tên nguyên liệu
                    </label>

                    <input type="text" id="ingredient-name" placeholder="Nhập tên nguyên liệu"
                        class="w-full border border-slate-200
                           rounded-xl p-3 text-sm">

                    <p id="ingredient-error-name" class="text-xs text-rose-600 mt-1"></p>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Đơn vị tính
                    </label>

                    <select id="ingredient-unit"
                        class="w-full border border-slate-200
                           rounded-xl p-3 text-sm">

                        <option value="">Chọn đơn vị</option>
                        <option value="g">Gram (g)</option>
                        <option value="ml">Mililít (ml)</option>
                        <option value="cái">Cái</option>

                    </select>

                    <p id="ingredient-error-unit" class="text-xs text-rose-600 mt-1"></p>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Mức tồn kho tối thiểu
                    </label>

                    <input type="number" id="ingredient-min-stock" min="0" step="0.001"
                        class="w-full border border-slate-200
                           rounded-xl p-3 text-sm">

                    <p id="ingredient-error-min_stock" class="text-xs text-rose-600 mt-1"></p>
                </div>

                <p id="ingredient-error-general" class="text-sm text-rose-600"></p>

                <div class="flex justify-end gap-2 pt-3">

                    <button type="button" onclick="closeModal('modal-ingredient')"
                        class="px-4 py-2 rounded-xl border text-sm">
                        Hủy
                    </button>

                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-indigo-600
                           text-white text-sm font-semibold
                           disabled:opacity-50">
                        Lưu nguyên liệu
                    </button>

                </div>

            </form>
        </div>
    </div>
    <div id="modal-product-editor"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm
           z-50 hidden items-center justify-center p-4">

        <div class="bg-white rounded-2xl max-w-lg w-full p-6
                shadow-2xl max-h-[90vh] overflow-y-auto">

            <div class="flex items-center justify-between mb-4">
                <h3 id="product-editor-title" class="text-xl font-bold text-slate-900">
                    Thêm sản phẩm
                </h3>

                <button type="button" onclick="closeModal('modal-product-editor')"
                    class="text-slate-400 hover:text-slate-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="product-editor-form" onsubmit="saveProduct(event)" class="space-y-4">

                <input type="hidden" id="product-edit-id">
                <div class="space-y-2">

                    <label class="block text-sm font-medium">
                        Ảnh sản phẩm
                    </label>

                    <div class="flex items-center gap-4">

                        <div
                            class="w-28 h-28 border border-slate-200
                    rounded-xl overflow-hidden bg-slate-50
                    flex items-center justify-center">

                            <img id="product-image-preview" class="w-full h-full object-cover hidden"
                                alt="Ảnh sản phẩm">

                            <i id="product-image-placeholder" data-lucide="image"
                                class="w-10 h-10 text-slate-300">
                            </i>

                        </div>

                        <div class="flex-1">

                            <input type="file" id="product-edit-image" accept="image/jpeg,image/png,image/webp"
                                onchange="previewProductImage(this)" class="block w-full text-sm text-slate-600">

                            <p class="text-xs text-slate-400 mt-2">
                                JPG, PNG, WEBP. Tối đa 4MB.
                            </p>

                        </div>

                    </div>

                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Tên sản phẩm
                    </label>

                    <input id="product-edit-name" required maxlength="200"
                        class="w-full border border-slate-200
                           rounded-xl px-3 py-2 text-sm"
                        placeholder="Nhập tên sản phẩm">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Danh mục sản phẩm
                    </label>

                    <select id="product-edit-category" required
                        class="w-full border border-slate-200
                           rounded-xl px-3 py-2 text-sm">
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Giá bán cơ bản (VNĐ)
                    </label>

                    <input id="product-edit-price" type="number" min="0" max="100000000"
                        step="0.01" required
                        class="w-full border border-slate-200
                           rounded-xl px-3 py-2 text-sm">

                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Mô tả
                    </label>

                    <textarea id="product-edit-description" rows="3" maxlength="2000"
                        class="w-full border border-slate-200
                           rounded-xl px-3 py-2 text-sm"></textarea>
                </div>
                <fieldset id="product-recipe-section" class="space-y-4">

                    <div class="flex items-center justify-between">

                        <h4 class="font-semibold text-sm">
                            Kích cỡ và công thức định mức
                        </h4>

                        <button type="button" onclick="addProductSize()"
                            class="px-3 py-2 rounded-xl bg-indigo-50
                   text-indigo-600 text-xs font-semibold">
                            + Thêm kích cỡ
                        </button>

                    </div>

                    <div id="product-size-rows" class="space-y-4"></div>

                </fieldset>
                <div class="border-t border-slate-200 pt-4 space-y-3">

                    <h4 class="text-sm font-semibold text-slate-900">
                        Nhóm tùy chọn sản phẩm
                    </h4>

                    <div id="product-option-groups" class="space-y-2">
                    </div>

                </div>
                <p id="product-editor-error" class="hidden text-sm text-rose-600"></p>

                <div class="flex justify-end gap-2 pt-3
                        border-t border-slate-100">

                    <button type="button" onclick="closeModal('modal-product-editor')"
                        class="px-4 py-2 rounded-xl border text-sm">
                        Hủy
                    </button>

                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-indigo-600
                           hover:bg-indigo-700 text-white text-sm font-semibold">
                        Lưu sản phẩm
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- JAVASCRIPT APPLICATION LOGIC & MOCK DATA                              -->
    <!-- ===================================================================== -->
    <script>
        let DB = {},
            weekISO = [];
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
        let editingCell = {
            staffId: null,
            dayIndex: null
        };

        let productList = [];

        let inventoryList = [];
        let currentStaffFilter = 'all';
        let currentProdFilter = 'all';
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
                return {
                    overallStatus: 'unknown',
                    maxServings: null,
                    zeroIngredients: [],
                    lowIngredients: [],
                    limitingIngredient: null,
                    details: []
                };
            }
            const details = prod.bom.map(req => {
                const inv = inventoryList.find(i => i.code === req.code);
                if (!inv) {
                    maxServings = 0;
                    return {
                        code: req.code,
                        name: req.code,
                        unit: '',
                        reqQty: req.qty,
                        stock: 0,
                        min: 0,
                        possibleServings: 0,
                        status: 'out'
                    };
                }
                const stock = getInventoryClosing(inv);
                const possibleServings = stock === null || !Number.isFinite(req.qty) || req.qty <= 0 ? 0 : Math
                    .floor(stock / req.qty);

                if (possibleServings < maxServings) {
                    maxServings = possibleServings;
                    limitingIngredient = {
                        name: inv.name,
                        stock,
                        unit: inv.unit
                    };
                }

                let status = 'ok';
                if (stock === null || stock <= 0 || possibleServings === 0) {
                    status = 'out';
                    zeroIngredients.push({
                        code: inv.code,
                        name: inv.name,
                        stock,
                        unit: inv.unit
                    });
                } else if (stock < inv.min || possibleServings <= 15) {
                    status = 'low';
                    lowIngredients.push({
                        code: inv.code,
                        name: inv.name,
                        stock,
                        unit: inv.unit
                    });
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
                b.className =
                    'prod-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200';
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
                    sideBadge.className =
                        'text-xs bg-rose-500/20 text-rose-400 border border-rose-500/30 px-2 py-0.5 rounded-md font-semibold';
                    sideBadge.textContent = `${outCount} hết`;
                } else if (lowCount > 0) {
                    sideBadge.className =
                        'text-xs bg-amber-500/20 text-amber-400 border border-amber-500/30 px-2 py-0.5 rounded-md font-semibold';
                    sideBadge.textContent = `${lowCount} sắp hết`;
                } else if (unknownCount > 0) {
                    sideBadge.className =
                        'text-xs bg-amber-500/20 text-amber-400 border border-amber-500/30 px-2 py-0.5 rounded-md font-semibold';
                    sideBadge.textContent = `${unknownCount} chưa có công thức`;
                } else {
                    sideBadge.className =
                        'text-xs bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 px-2 py-0.5 rounded-md font-semibold';
                    sideBadge.textContent = 'Đủ món';
                }
            }

            // Header alert pill
            const headerAlert = document.getElementById('header-bom-alert');
            const headerAlertText = document.getElementById('header-bom-alert-text');
            if (headerAlert && headerAlertText) {
                if (outCount > 0) {
                    headerAlert.classList.remove('hidden');
                    headerAlert.className =
                        'hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition-colors';
                    headerAlertText.textContent = `${outCount} món ngưng bán do hết nguyên liệu`;
                } else if (lowCount > 0) {
                    headerAlert.classList.remove('hidden');
                    headerAlert.className =
                        'hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold transition-colors';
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
                    banner.className =
                        'bg-rose-50 border border-rose-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
                    bannerTitle.textContent =
                        `Cảnh báo: ${outCount} món đang tạm hết do thiếu nguyên liệu (${affectedNames.join(', ')})`;
                    bannerDesc.textContent =
                        'Hệ thống tự động khóa mở bán món khi nguyên liệu cấu thành bằng 0. Nhập bổ sung nguyên liệu để mở bán lại tự động.';
                } else if (lowCount > 0) {
                    banner.className =
                        'bg-amber-50 border border-amber-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
                    bannerTitle.textContent =
                        `Lưu ý: Có ${lowCount} món có nguyên liệu dưới định mức an toàn trong kho quán`;
                    bannerDesc.textContent =
                        'Vui lòng theo dõi lượng tồn thực tế và tạo phiếu nhập kho bổ sung trước khung giờ cao điểm.';
                } else if (unknownCount > 0) {
                    banner.className =
                        'bg-amber-50 border border-amber-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
                    bannerTitle.textContent = `${unknownCount} món chưa có công thức định mức hợp lệ`;
                    bannerDesc.textContent = 'Cần kiểm tra công thức trong CSDL trước khi kết luận đủ nguyên liệu.';
                } else {
                    banner.className =
                        'bg-emerald-50 border border-emerald-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
                    bannerTitle.textContent = 'Tất cả nguyên liệu cấu thành menu đều đầy đủ tại quán!';
                    bannerDesc.textContent = '100% sản phẩm trong danh mục menu quán đang sẵn sàng phục vụ khách hàng.';
                }
            }
        }
        let productIngredientOptions = [];

        function addProductSize(name = '', variant = null) {

            const container = document.getElementById(
                'product-size-rows'
            );

            if (container.children.length >= 3) {
                document.getElementById(
                    'product-editor-error'
                ).textContent = 'Chỉ được thêm tối đa 3 kích cỡ.';
                return;
            }

            const row = document.createElement('div');

            row.className =
                'product-size-row border rounded-xl p-4 space-y-3';

            row.innerHTML = `
        <div class="flex items-center gap-2">

            <select required
                class="product-size-name flex-1
                       border rounded-lg p-2">

                <option value="">Chọn size</option>
                <option value="Size S">Size S</option>
                <option value="Size M">Size M</option>
                <option value="Size L">Size L</option>

            </select>

            <input
                type="number"
                step="1"
                required
                placeholder="Chênh lệch giá"
                class="product-size-price flex-1
                       border rounded-lg p-2"
            >

            <button type="button"
                onclick="this.closest('.product-size-row').remove()"
                class="size-remove-btn text-red-500 p-2">
                <i data-lucide="trash-2"></i>
            </button>

        </div>
        <label class="block text-xs text-slate-600
              product-size-status">
    <input
        type="checkbox"
        class="product-size-active"
        checked
    >
    Cho phép bán kích cỡ này
</label>
        <div class="product-recipe-rows space-y-2"></div>

        <button
            type="button"
            onclick="addProductRecipeRow(this)"
            class="text-indigo-600 text-xs font-semibold">
            + Thêm nguyên liệu
        </button>
    `;

            container.appendChild(row);

            row.querySelector('.product-size-name').value = name;

            const price = row.querySelector('.product-size-price');

            price.value = variant ?
                Number(variant.extra_price) :
                name === 'Size S' ? -5000 :
                name === 'Size L' ? 7000 :
                0;

            const activeInput = row.querySelector(
                '.product-size-active'
            );

            const editing = Boolean(
                document.getElementById('product-edit-id').value
            );

            row.querySelector('.product-size-status')
                .classList.toggle('hidden', !editing);

            if (variant) {

                activeInput.checked = Number(variant.is_active) === 1;

                // Không đổi tên hoặc xóa cứng size đã tồn tại
                row.querySelector('.product-size-name').disabled = true;

                row.querySelector('.size-remove-btn')
                    .classList.add('hidden');

                if (variant.recipes && variant.recipes.length) {

                    variant.recipes.forEach(recipe => {
                        addProductRecipeRow(row, recipe);
                    });

                } else {
                    addProductRecipeRow(row);
                }

            } else {

                addProductRecipeRow(row);

            }

            lucide.createIcons();
        }


        function addProductRecipeRow(element, recipe = null) {

            const sizeRow = element.closest('.product-size-row');

            const container = sizeRow.querySelector(
                '.product-recipe-rows'
            );

            const row = document.createElement('div');

            row.className =
                'product-recipe-row flex items-center gap-2';

            row.innerHTML = `
        <select
            required
            onchange="updateProductRecipeUnit(this)"
            class="recipe-ingredient flex-1
                   border rounded-lg p-2 text-sm">

            <option value="">Chọn nguyên liệu</option>

            ${productIngredientOptions.map(i => `
                    <option value="${Number(i.id)}">
                        ${esc(i.name)}
                    </option>
                `).join('')}

        </select>

        <input
            type="number"
            required
            min="0.001"
            max="999999"
            step="0.001"
            placeholder="Định lượng"
            class="recipe-quantity w-28
                   border rounded-lg p-2"
        >

        <span class="recipe-unit w-8 text-xs">—</span>

        <button
            type="button"
            onclick="this.closest('.product-recipe-row').remove()"
            class="text-red-500">
            <i data-lucide="x"></i>
        </button>
    `;

            container.appendChild(row);

            if (recipe) {

                const select = row.querySelector('.recipe-ingredient');

                select.value = String(recipe.ingredient_id);

                row.querySelector('.recipe-quantity').value =
                    Number(recipe.quantity);

                updateProductRecipeUnit(select);
            }

            lucide.createIcons();
        }


        function updateProductRecipeUnit(select) {

            const ingredient = productIngredientOptions.find(
                i => String(i.id) === select.value
            );

            select.closest('.product-recipe-row')
                .querySelector('.recipe-unit')
                .textContent = ingredient ? ingredient.unit : '—';
        }

        function renderProductOptionGroups(groups, selected = []) {

            const selectedIds = selected.map(String);

            document.getElementById(
                'product-option-groups'
            ).innerHTML = groups.map(g => `

        <label class="flex items-start gap-3 p-3
                      border border-slate-200 rounded-xl
                      cursor-pointer hover:bg-slate-50">

            <input
                type="checkbox"
                class="product-option-group mt-1"
                value="${Number(g.id)}"
                ${selectedIds.includes(String(g.id))
                    ? 'checked'
                    : ''}
            >

            <div>

                <div class="text-sm font-semibold">
                    ${esc(g.name)}
                </div>

                <div class="text-xs text-slate-500 mt-1">
                    ${(g.values || [])
                        .map(v => esc(v.name))
                        .join(', ')}
                </div>

            </div>

        </label>

    `).join('');
        }
        let productPreviewUrl = null;

        function productImageUrl(path) {

            if (!path) return '';

            // Chỉ cho phép các đường dẫn ảnh nội bộ
            if (!/^(images|storage)\/products\/[a-zA-Z0-9._-]+$/.test(path)) {
                return '';
            }

            return @json(url('/')) + '/' + path;
        }


        function setProductImagePreview(src = '') {

            const image = document.getElementById(
                'product-image-preview'
            );

            const placeholder = document.getElementById(
                'product-image-placeholder'
            );

            if (productPreviewUrl) {

                URL.revokeObjectURL(productPreviewUrl);

                productPreviewUrl = null;
            }

            if (src) {

                image.src = src;

                image.classList.remove('hidden');

                placeholder.classList.add('hidden');

            } else {

                image.removeAttribute('src');

                image.classList.add('hidden');

                placeholder.classList.remove('hidden');
            }
        }


        function previewProductImage(input) {

            const file = input.files[0];

            if (!file) return;

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {

                showToast('Định dạng ảnh không hợp lệ.', 'warning');

                input.value = '';

                return;
            }

            if (file.size > 4 * 1024 * 1024) {

                showToast('Ảnh không được vượt quá 4MB.', 'warning');

                input.value = '';

                return;
            }

            const src = URL.createObjectURL(file);

            setProductImagePreview(src);

            productPreviewUrl = src;
        }
        async function uploadProductImage(id, file) {

            const formData = new FormData();

            formData.append('image', file);

            const response = await fetch(
                @json(url('/admin')) + '/products/' + id + '/image', {
                    method: 'POST',

                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    },

                    body: formData
                }
            );

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {

                throw new Error(
                    data.errors?.image?.[0] ||
                    data.message ||
                    'Không thể tải ảnh lên.'
                );
            }

            return data;
        }
        async function openProductEditor(id = null) {

            try {

                document.getElementById('product-editor-form').reset();
                setProductImagePreview();
                const errorBox = document.getElementById(
                    'product-editor-error'
                );

                errorBox.classList.add('hidden');
                errorBox.textContent = '';

                const options = await api('/products/options');
                let selectedOptionIds = [];
                productIngredientOptions = options.ingredients || [];

                document.getElementById('product-edit-category').innerHTML =
                    '<option value="">Chọn danh mục</option>' +
                    options.categories.map(c => `
                <option value="${Number(c.id)}">
                    ${esc(c.name)}
                </option>
            `).join('');

                document.getElementById('product-edit-id').value =
                    id || '';

                document.getElementById('product-editor-title').textContent =
                    id ? 'Chỉnh sửa sản phẩm' : 'Thêm sản phẩm';

                document.getElementById('product-size-rows').innerHTML = '';

                const recipeSection = document.getElementById(
                    'product-recipe-section'
                );

                recipeSection.hidden = false;
                recipeSection.disabled = false;

                if (id) {

                    const data = await api('/products/' + id);
                    selectedOptionIds = data.option_group_ids || [];
                    const p = data.product;
                    setProductImagePreview(
                        productImageUrl(p.image)
                    );
                    document.getElementById('product-edit-name').value =
                        p.name;

                    document.getElementById('product-edit-category').value =
                        p.category_id;

                    document.getElementById('product-edit-price').value =
                        p.base_price;

                    document.getElementById('product-edit-description').value =
                        p.description || '';

                    // Hiển thị toàn bộ size và công thức hiện có
                    (data.variants || []).forEach(variant => {

                        addProductSize(variant.name, variant);

                    });

                } else {

                    addProductSize('Size M');

                }
                renderProductOptionGroups(
                    options.option_groups || [],
                    selectedOptionIds
                );
                openModal('modal-product-editor');

                lucide.createIcons();

            } catch (e) {

                showToast(e.message, 'warning');

            }

        }
        async function saveProduct(event) {
            event.preventDefault();

            const form = event.currentTarget;
            const button = form.querySelector('[type="submit"]');

            const id = document.getElementById('product-edit-id').value;

            const errorBox = document.getElementById(
                'product-editor-error'
            );

            errorBox.classList.add('hidden');
            errorBox.textContent = '';

            const data = {
                name: document.getElementById(
                    'product-edit-name'
                ).value.trim(),

                category_id: document.getElementById(
                    'product-edit-category'
                ).value,

                base_price: document.getElementById(
                    'product-edit-price'
                ).value,

                description: document.getElementById(
                    'product-edit-description'
                ).value.trim()
            };
            data.variants = Array.from(
                document.querySelectorAll('.product-size-row')
            ).map(sizeRow => ({

                name: sizeRow.querySelector(
                    '.product-size-name'
                ).value,

                extra_price: Number(
                    sizeRow.querySelector('.product-size-price').value
                ),

                is_active: sizeRow.querySelector(
                    '.product-size-active'
                ).checked,

                recipes: Array.from(
                    sizeRow.querySelectorAll('.product-recipe-row')
                ).map(recipeRow => ({

                    ingredient_id: Number(
                        recipeRow.querySelector('.recipe-ingredient').value
                    ),

                    quantity: Number(
                        recipeRow.querySelector('.recipe-quantity').value
                    )

                }))

            }));
            data.option_group_ids = Array.from(
                document.querySelectorAll(
                    '.product-option-group:checked'
                )
            ).map(input => Number(input.value));
            button.disabled = true;

            try {
                let savedId = id;

                if (id) {

                    await api('/products/' + id, 'PUT', data);

                } else {

                    const result = await api('/products', 'POST', data);

                    savedId = result.id;

                    document.getElementById('product-edit-id').value = savedId;
                }

                const imageFile = document.getElementById(
                    'product-edit-image'
                ).files[0];

                if (imageFile) {

                    try {

                        await uploadProductImage(savedId, imageFile);

                    } catch (error) {

                        document.getElementById('product-editor-title')
                            .textContent = 'Chỉnh sửa sản phẩm';

                        errorBox.textContent =
                            'Đã lưu sản phẩm nhưng chưa tải được ảnh: ' +
                            error.message;

                        errorBox.classList.remove('hidden');

                        button.disabled = false;

                        await load().catch(console.error);

                        return;
                    }
                }

            } catch (e) {
                errorBox.textContent = e.message;
                errorBox.classList.remove('hidden');
                button.disabled = false;
                return;
            }

            closeModal('modal-product-editor');

            showToast(id ?
                'Cập nhật sản phẩm thành công.' :
                'Thêm sản phẩm thành công.');

            try {
                await load();
            } catch (e) {
                showToast(
                    'Đã lưu sản phẩm nhưng chưa tải lại được danh sách.',
                    'warning'
                );
            } finally {
                button.disabled = false;
            }
        }

        function renderDailyReport() {

            const [year, month, day] = DB.today.split('-');

            document.getElementById('daily-report-date').textContent =
                `${day}/${month}/${year}`;

            const payments = DB.periods?.today?.payment_methods;

            if (!payments) return;

            const cash = payments.cash;
            const qr = payments.vietqr;

            document.getElementById('report-cash').textContent =
                formatVND(Number(cash.amount));

            document.getElementById('report-cash-count').textContent =
                cash.count + ' giao dịch hoàn tất';

            document.getElementById('report-qr').textContent =
                formatVND(Number(qr.amount));

            document.getElementById('report-qr-count').textContent =
                qr.count + ' giao dịch hoàn tất';
        }
        async function removeProduct(id) {
            const confirmed = confirm(
                'Bạn có chắc chắn muốn ngừng kinh doanh sản phẩm này không?'
            );

            if (!confirmed) return;

            try {
                await mutate('/products/' + id, 'DELETE');
            } catch (e) {
                // Hàm mutate đã hiển thị thông báo lỗi.
            }
        }

        function changeProductSize(productId, variantId) {
            const product = productList.find(
                p => String(p.id) === String(productId)
            );

            if (!product) return;

            const variant = product.variants.find(
                v => String(v.id) === String(variantId)
            );

            if (!variant) return;

            selectedProductSizes[String(productId)] =
                String(variantId);

            product.selectedVariantId = variant.id;

            product.price = formatVND(variant.price);

            product.bom = variant.bom;

            renderProductsTable();
        }

        function renderProductsTable() {
            const keyword = document.getElementById('prod-search').value.toLowerCase();
            const grid = document.getElementById('products-bom-grid');
            updateGlobalBomAlerts();

            const filtered = productList.filter(p => {
                const evalRes = evaluateProductBOM(p);
                const ingredientNames = evalRes.details.map(d => d.name.toLowerCase()).join(' ');
                const matchSearch = p.name.toLowerCase().includes(keyword) || p.category.toLowerCase().includes(
                    keyword) || ingredientNames.includes(keyword);
                if (!matchSearch) return false;

                if (currentProdFilter === 'all') return true;
                if (currentProdFilter === 'available') return evalRes.overallStatus === 'available';
                if (currentProdFilter === 'low') return evalRes.overallStatus === 'low';
                if (currentProdFilter === 'out') return evalRes.overallStatus === 'out' || evalRes.overallStatus ===
                    'manual_stop';
                return true;
            });

            grid.innerHTML = filtered.map(p => {
                const evalRes = evaluateProductBOM(p);

                // Status badge & card border styling
                let cardBorder = 'border-slate-200/90';
                let statusBadge =
                    `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Đang mở bán</span>`;

                if (evalRes.overallStatus === 'out') {
                    cardBorder = 'border-rose-300 bg-rose-50/20';
                    statusBadge =
                        `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200"><span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>Hết hàng (Do hết nguyên liệu)</span>`;
                } else if (evalRes.overallStatus === 'manual_stop') {
                    cardBorder = 'border-slate-300 bg-slate-50/70';
                    statusBadge =
                        `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">Tạm ngưng bán thủ công</span>`;
                } else if (evalRes.overallStatus === 'unknown') {
                    cardBorder = 'border-slate-300 bg-slate-50/50';
                    statusBadge =
                        '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">Chưa có công thức</span>';
                } else if (evalRes.overallStatus === 'low') {
                    cardBorder = 'border-amber-300 bg-amber-50/20';
                    statusBadge =
                        `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Sắp hết (Thiếu nguyên liệu)</span>`;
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
                            <div class="flex flex-wrap gap-2 mt-3">

    ${p.variants.map(v => `
            <button type="button"
                onclick="changeProductSize('${p.id}', '${v.id}')"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold
                    ${p.selectedVariantId === v.id
                        ? 'bg-indigo-600 text-white'
                        : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}">

                ${esc(v.name)}

            </button>
        `).join('')}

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
                            <button type="button"
    onclick="openProductEditor('${p.id}')"
    title="Chỉnh sửa sản phẩm"
    class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200
           text-slate-700">

    <i data-lucide="pencil" class="w-4 h-4"></i>
</button>

<button type="button"
    onclick="removeProduct('${p.id}')"
    title="Ngừng kinh doanh sản phẩm"
    class="p-2 rounded-xl bg-rose-50 hover:bg-rose-100
           text-rose-600">

    <i data-lucide="trash-2" class="w-4 h-4"></i>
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

        function changeBomModalSize(variantId) {
            changeProductSize(
                selectedBomProductId,
                variantId
            );

            openProductBomModal(selectedBomProductId);
        }

        function openProductBomModal(prodId) {
            const prod = productList.find(p => p.id === prodId);
            if (!prod) return;
            selectedBomProductId = prodId;
            document.getElementById('bom-modal-variant').innerHTML =
                prod.variants.map(v => `
        <option value="${v.id}"
            ${v.id === prod.selectedVariantId ? 'selected' : ''}>

            ${esc(v.name)} - ${formatVND(v.price)}

        </option>
    `).join('');
            const evalRes = evaluateProductBOM(prod);

            document.getElementById('bom-modal-title').textContent = prod.name;
            document.getElementById('bom-modal-meta').textContent =
                `Mã món: ${prod.id} • Danh mục: ${prod.category} • Giá bán niêm yết: ${prod.price} • Đã bán kỳ này: ${prod.sold}`;

            const statusBadge = document.getElementById('bom-modal-status-badge');
            if (evalRes.overallStatus === 'out') {
                statusBadge.className =
                    'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200';
                statusBadge.textContent = 'Hết hàng (Do hết nguyên liệu)';
            } else if (evalRes.overallStatus === 'unknown') {
                statusBadge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700';
                statusBadge.textContent = 'Chưa có công thức định mức';
            } else if (evalRes.overallStatus === 'low') {
                statusBadge.className =
                    'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200';
                statusBadge.textContent = 'Sắp hết (Thiếu nguyên liệu)';
            } else if (evalRes.overallStatus === 'manual_stop') {
                statusBadge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-700';
                statusBadge.textContent = 'Tạm ngưng bán thủ công';
            } else {
                statusBadge.className =
                    'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200';
                statusBadge.textContent = 'Sẵn sàng mở bán';
            }

            document.getElementById('bom-modal-max-servings').textContent = evalRes.maxServings === null ?
                'Chưa xác định (thiếu công thức)' : `${evalRes.maxServings} phần / ly có thể phục vụ`;
            const bottleEl = document.getElementById('bom-modal-bottleneck');
            if (evalRes.limitingIngredient) {
                bottleEl.textContent =
                    `Nguyên liệu giới hạn nhất: ${evalRes.limitingIngredient.name} (còn ${evalRes.limitingIngredient.stock} ${evalRes.limitingIngredient.unit})`;
                bottleEl.className = evalRes.maxServings === 0 ?
                    'text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-xl' :
                    'text-xs font-semibold text-slate-700 bg-white border border-slate-200 px-3 py-1.5 rounded-xl';
            }

            document.getElementById('bom-modal-tbody').innerHTML = evalRes.details.map(d => {
                let rowStatus =
                    `<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Đủ định mức</span>`;
                if (d.status === 'out') {
                    rowStatus =
                        `<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Hết hàng (0)</span>`;
                } else if (d.status === 'low') {
                    rowStatus =
                        `<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Sắp hết (< ${d.min})</span>`;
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

        async function toggleManualStopFromModal() {
            const p = productList.find(x => x.id === selectedBomProductId);
            if (p) {
                await mutate('/products/' + p.id, 'PATCH', {
                    is_active: p.manualStop
                });
                closeModal('modal-product-bom');
            }
        }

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

        function requestRestockFromBomModal() {
            restockFromProduct(selectedBomProductId);
        }

        function quickRestockProductIngredients(prodId) {
            restockFromProduct(prodId);
        }

        function openQuickRestockFromBanner() {
            switchTab('inventory');
        }

        // --- 8. TAB 4 & 6: INVENTORY & SUPPLIERS (TWO-WAY SYNC WITH BOM) ---
        function filterIngredients() {

            const keyword = document
                .getElementById('ingredient-search')
                .value.trim().toLowerCase();

            const status = document
                .getElementById('ingredient-status-filter').value;

            const unit = document
                .getElementById('ingredient-unit-filter').value;

            return inventoryList.filter(item => {

                const stock = item.stock;

                const stockStatus = stock <= 0 ?
                    'out' :
                    stock < item.min ?
                    'low' :
                    'safe';

                const matchSearch =
                    item.rawName.toLowerCase().includes(keyword) ||
                    item.code.includes(keyword);

                const matchStatus =
                    status === 'all' || status === stockStatus;

                const matchUnit =
                    unit === 'all' || item.unit === unit;

                return matchSearch && matchStatus && matchUnit;

            }).sort((a, b) => Number(a.code) - Number(b.code));
        }

        function renderInventory() {
            const invBody = document.getElementById('inventory-table-body');
            const selectEl = document.getElementById('stock-io-item');

            selectEl.innerHTML = inventoryList.map(i =>
                `<option value="${i.code}">${i.name} (${i.unit}) — Tồn: ${getInventoryClosing(i) ?? 'Chưa xác định'}</option>`
                ).join('');

            const outIngCount = inventoryList.filter(
                i => i.stock <= 0
            ).length;

            const lowIngCount = inventoryList.filter(
                i => i.stock > 0 && i.stock < i.min
            ).length;

            invBody.innerHTML = filterIngredients().map(item => {
                const closing = getInventoryClosing(item);
                const isOut = closing !== null && closing <= 0;
                const isLow = closing !== null && !isOut && closing < item.min;


                // Find all products using this ingredient
                const linkedProducts = productList.filter(p =>

                    p.variants.some(v =>

                        v.bom.some(b =>
                            String(b.code) === String(item.code)
                        )

                    )

                );
                const linkedBadges = linkedProducts.map(lp => {
                    const badgeColor = isOut ?
                        'bg-rose-100 text-rose-800 border-rose-200' :
                        (isLow ? 'bg-amber-100 text-amber-800 border-amber-200' :
                            'bg-slate-100 text-slate-700 border-slate-200');
                    return `<span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-medium border ${badgeColor}">${lp.name}</span>`;
                }).join(' ');

                let statusHtml =
                    `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">An toàn</span>`;
                if (isOut) {
                    statusHtml =
                        `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">Hết hàng (0)</span>`;
                } else if (isLow) {
                    statusHtml =
                        `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">Sắp hết</span>`;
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
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">

    <div class="grid grid-cols-2 gap-1.5 w-[140px] ml-auto">

        <button onclick="openStockIOModal('${item.code}', 'in')"
            class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
            + Nhập
        </button>

        <button onclick="openStockIOModal('${item.code}', 'out')"
            class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
            - Xuất
        </button>

        <button onclick="openIngredientModal('${item.code}')"
            class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold">
            Sửa
        </button>

        <button onclick="deleteIngredient('${item.code}')"
            class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">
            Xóa
        </button>

    </div>

</td>
                    </tr>
                `;
            }).join('');

            // Update inventory banner dynamically
            const invTitle = document.getElementById('inventory-warning-title');
            if (invTitle) {
                if (outIngCount > 0 || lowIngCount > 0) {
                    invTitle.textContent =
                        `Cảnh báo: ${outIngCount} nguyên liệu đã hết sạch & ${lowIngCount} nguyên liệu dưới định mức an toàn`;
                } else {
                    invTitle.textContent = 'Tất cả nguyên vật liệu trong kho quán đều đạt định mức an toàn!';
                }
            }
        }

        function openStockIOModal(preselectCode = null, ioType = 'in') {
            renderInventory();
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

        async function handleStockIO(e) {
            e.preventDefault();
            await mutate('/inventory/transactions', 'POST', {
                ingredient_id: Number(document.getElementById('stock-io-item').value),
                type: document.getElementById('stock-io-type').value,
                quantity: Number(document.getElementById('stock-io-qty').value),
                note: document.getElementById('stock-io-note').value.trim()
            });
            closeModal('modal-stock-io');
        }


        // --- 2. NAVIGATION & CURRENCY FORMATTER ---
        function formatVND(amount) {
            return Math.round(amount).toLocaleString('vi-VN') + '₫';
        }

        function switchTab(tabId) {
            const url = new URL(window.location.href);

url.searchParams.set('tab', tabId);

window.history.replaceState({}, '', url);
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            const target = document.getElementById('tab-' + tabId);
            if (target) target.classList.add('active');

            document.querySelectorAll('.nav-btn').forEach(btn => {
                if (btn.getAttribute('data-tab') === tabId) {
                    btn.className =
                        'nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all bg-indigo-600 text-white shadow-md shadow-indigo-950/50';
                } else {
                    btn.className =
                        'nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-all';
                }
            });

            if (window.innerWidth < 1024) {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar.classList.contains('-translate-x-full')) {
                    toggleSidebar();
                }
            }
            if (tabId === 'management') {
    loadCafeTables();
}
        }

        function switchStaffSubTab(subId, btnEl) {
            document.querySelectorAll('.subtab-content').forEach(el => el.classList.remove('active'));
            const target = document.getElementById('subtab-' + subId);
            if (target) target.classList.add('active');

            document.querySelectorAll('.staff-subtab-btn').forEach(btn => {
                btn.className =
                    'staff-subtab-btn flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 transition-all';
            });
            btnEl.className =
                'staff-subtab-btn flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-white text-indigo-700 shadow-sm transition-all';
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        // --- 3. PERIOD FILTER & CHARTS ---
        function changePeriod(period, btnEl) {
            document.querySelectorAll('#period-selector button, #month-filter')
                .forEach(b => {

                    b.classList.remove(
                        'bg-white',
                        'shadow-sm',
                        'font-semibold',
                        'text-slate-900'
                    );

                    b.classList.add(
                        'font-medium',
                        'text-slate-600'
                    );
                });

            if (btnEl) {

                btnEl.classList.remove(
                    'font-medium',
                    'text-slate-600'
                );

                btnEl.classList.add(
                    'bg-white',
                    'shadow-sm',
                    'font-semibold',
                    'text-slate-900'
                );
            }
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
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: (ctx) => ` Doanh thu: ${ctx.parsed.y} triệu ₫`
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#64748b',
                                font: {
                                    size: 11
                                }
                            }
                        },
                        y: {
                            border: {
                                display: false
                            },
                            grid: {
                                color: '#f1f5f9'
                            },
                            ticks: {
                                color: '#64748b',
                                font: {
                                    size: 11
                                },
                                callback: (v) => v + 'Tr'
                            }
                        }
                    }
                }
            });

            const ctxCat = document.getElementById('categoryChart').getContext('2d');
            categoryChartInstance = new Chart(ctxCat, {
                type: 'doughnut',
                data: {
                    labels: DB.categories.map(x => x.name),
                    datasets: [{
                        data: DB.categories.map(x => Number(x.value) / (DB.categories.reduce((a, b) => a +
                            Number(b.value), 0) || 1) * 100),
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
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            callbacks: {
                                label: (ctx) => ` ${ctx.label}: ${Number(ctx.parsed).toFixed(1)}%`
                            }
                        }
                    }
                }
            });
        }

        // --- 4. TAB 2.1: STAFF ROSTER MANAGEMENT ---
        function filterStaff(filterVal, btn) {
            currentStaffFilter = filterVal;
            document.querySelectorAll('.staff-filter-btn').forEach(b => {
                b.className =
                    'staff-filter-btn px-3 py-1.5 rounded-xl text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200';
            });
            btn.className = 'staff-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white';
            renderStaffTable();
        }
        window.addEventListener('DOMContentLoaded', () => {

    const tab = new URLSearchParams(
        window.location.search
    ).get('tab');

    if (tab && document.getElementById('tab-' + tab)) {
        switchTab(tab);
    }

});
        function renderStaffTable() {
            const keyword = document.getElementById('staff-search').value.toLowerCase();
            const tbody = document.getElementById('staff-table-body');


            const onShiftCount = staffList.filter(s => s.status === 'Đang trong ca').length;

            document.getElementById('sidebar-staff-count').textContent = staffList.length;
            document.getElementById('hr-kpi-total').textContent = staffList.length;
            document.getElementById('hr-kpi-split').textContent = '25.000đ/giờ';
            document.getElementById('hr-kpi-onshift').textContent = onShiftCount;

            const filtered = staffList.filter(s => {
                const matchFilter = currentStaffFilter === 'all' || s.type === currentStaffFilter || s.status ===
                    currentStaffFilter;
                const matchSearch = s.name.toLowerCase().includes(keyword) || s.id.toLowerCase().includes(
                    keyword) || s.role.toLowerCase().includes(keyword);
                return matchFilter && matchSearch;
            });

            tbody.innerHTML = filtered.map(s => {
                const statusBadge = s.status === 'Đang trong ca' ?
                    `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Đang trong ca</span>` :
                    `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">${s.status}</span>`;

                const typeBadge = 'Theo giờ';
                const rateText = '25.000₫ / giờ';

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

        async function handleAddNewStaff(e) {
            e.preventDefault();

            const data = {
                name: document.getElementById('new-staff-name').value.trim(),
                email: document.getElementById('new-staff-email').value.trim(),
                password: document.getElementById('new-staff-password').value,
                pin: document.getElementById('new-staff-pin').value,
                role: document.getElementById('new-staff-role').value
            };

            const fields = ['name', 'email', 'password', 'pin', 'role'];

            // Xóa lỗi cũ
            fields.forEach(field => {
                const input = document.getElementById('new-staff-' + field);
                const error = document.getElementById('staff-' + field + '-error');

                input.classList.remove('border-red-500');
                error.classList.add('hidden');
            });

            const errors = {};

            if (!/^\p{L}[\p{L}\p{M} .-]*$/u.test(data.name) ||
                data.name.length < 2 ||
                data.name.length > 100) {
                errors.name = 'Họ và tên không hợp lệ.';
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.email)) {
                errors.email = 'Email không đúng định dạng.';
            }

            if (data.password.length < 8 || data.password.length > 100) {
                errors.password = 'Mật khẩu phải từ 8 đến 100 ký tự.';
            }

            if (!/^\d{4}$/.test(data.pin)) {
                errors.pin = 'Mã PIN phải gồm đúng 4 chữ số.';
            }

            if (!['barista', 'cashier'].includes(data.role)) {
                errors.role = 'Vui lòng chọn chức vụ.';
            }

            // Hiển thị lỗi dưới từng trường
            if (Object.keys(errors).length > 0) {
                Object.entries(errors).forEach(([field, message]) => {
                    const input = document.getElementById('new-staff-' + field);
                    const error = document.getElementById('staff-' + field + '-error');

                    input.classList.add('border-red-500');
                    error.textContent = message;
                    error.classList.remove('hidden');
                });

                return;
            }

            try {
                await mutate('/staff', 'POST', data);

                e.target.reset();

                closeModal('modal-add-staff');

            } catch (error) {
                // mutate() đã hiển thị thông báo lỗi từ backend.
            }
        }

        function getShiftBadgeHtml(shiftName) {
            if (shiftName !== 'Off')
            return `<span class="block rounded-lg bg-indigo-50 p-2 text-indigo-800">${esc(shiftName)}</span>`;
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
                btnCurrent.className =
                    'px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-sm transition-all';
                btnNext.className =
                    'px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all flex items-center gap-1.5';
            } else {
                btnCurrent.className =
                    'px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all';
                btnNext.className =
                    'px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-indigo-700 shadow-sm transition-all flex items-center gap-1.5';
            }
            renderScheduleMatrix();
        }

        function shiftDuration(name) {
            return name.split(' + ').reduce((sum, n) => {
                const s = DB.shifts.find(x => x.name === n);
                if (!s) return sum;
                const mins = t => Number(t.slice(0, 2)) * 60 + Number(t.slice(3, 5));
                return sum + Math.max(0, mins(s.end_time) - mins(s.start_time)) / 60;
            }, 0);
        }

        function renderScheduleMatrix() {
            updateScheduleDateLabels();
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
                s[shiftKey].forEach(sh => {
                    totalStoreHoursAll += shiftDuration(sh);
                });
            });
            document.getElementById('hr-kpi-hours').textContent = totalStoreHoursAll + 'h';

            // Check Saturday (index 5) afternoon barista coverage on active week
            const satAfternoonBaristas = staffList.filter(s =>
                s.roleCode === 'barista' &&
                /chiều|tăng cường/i.test(s[shiftKey][5])
            ).length;
            const alertBox = document.getElementById('schedule-alert-box');
            const alertText = document.getElementById('schedule-alert-text');
            if (satAfternoonBaristas < 2) {
                alertBox.className =
                    'inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold';
                alertText.textContent =
                    `Cảnh báo (${activeScheduleWeek === 'current' ? 'Tuần này' : 'Tuần sau'}): Ca Chiều Thứ 7 mới có ${satAfternoonBaristas}/2 Pha chế!`;
            } else {
                alertBox.className =
                    'inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold';
                alertText.textContent =
                    `Định mức nhân sự (${activeScheduleWeek === 'current' ? 'Tuần này' : 'Tuần sau'}) đã đảm bảo an toàn!`;
            }

            tbody.innerHTML = filteredStaff.map(s => {
                let totalShifts = 0;
                let totalHours = 0;

                const dayCells = s[shiftKey].map((sh, dayIdx) => {
                    const hrs = shiftDuration(sh);
                    if (hrs > 0) totalShifts += 1;
                    totalHours += hrs;

                    const highlightCol = dayIdx === 5 ? 'bg-amber-50/30' : (dayIdx === 6 ?
                        'bg-indigo-50/30' : '');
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
            editingCell = {
                staffId,
                dayIndex
            };
            const datesArr = activeScheduleWeek === 'current' ? currentWeekDates : nextWeekDates;
            const weekName = activeScheduleWeek === 'current' ? 'Tuần này' : 'Tuần sau';
            document.getElementById('cell-shift-subtitle').textContent =
                `Nhân viên: ${staff.name} (${staff.role}) • ${dayLabelsShort[dayIndex]} (${datesArr[dayIndex]}) [${weekName}]`;
            const groups = [{
                    label: 'Ca Sáng',
                    color: 'sky',
                    match: /sáng/i
                },
                {
                    label: 'Ca Chiều',
                    color: 'amber',
                    match: /chiều/i
                },
                {
                    label: 'Ca Tối / Gãy Cao Điểm',
                    color: 'violet',
                    match: /tối|gãy/i
                },
                {
                    label: 'Ca Tăng Cường Full',
                    color: 'emerald',
                    match: /tăng cường|full/i
                }
            ];
            const used = new Set();
            const palette = {
                sky: 'border-sky-200 bg-sky-50/70 hover:bg-sky-100 text-sky-900 text-sky-700 bg-sky-600',
                amber: 'border-amber-200 bg-amber-50/70 hover:bg-amber-100 text-amber-900 text-amber-700 bg-amber-600',
                violet: 'border-violet-200 bg-violet-50/70 hover:bg-violet-100 text-violet-900 text-violet-700 bg-violet-600',
                emerald: 'border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-900 text-emerald-700 bg-emerald-600',
                slate: 'border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-slate-500 bg-slate-600'
            };

            function card(s, label, color, off = false) {
                const [border, bg, hover, title, sub, badge] = palette[color].split(' ');
                const enabled = off || !!s;
                const time = s ? ` (${esc(s.start_time.slice(0,5))} - ${esc(s.end_time.slice(0,5))})` : '';
                const minutes = t => Number(t.slice(0, 2)) * 60 + Number(t.slice(3, 5));
                const detail = off ? '0 giờ công theo lịch' : s ?
                    `Thời lượng ca: ${((minutes(s.end_time)-minutes(s.start_time))/60).toFixed(1)} giờ` :
                    'Chưa thiết lập trong CSDL quán';
                return `<button type="button" ${enabled?`onclick="applyCellShift(${off?'null':Number(s.id)})"`:'disabled'} class="w-full flex items-center justify-between p-3 rounded-xl border ${border} ${bg} ${hover} text-left transition-colors ${enabled?'':'opacity-60 cursor-not-allowed'}"><div><p class="text-sm font-bold ${title}">${esc(label)}${time}</p><p class="text-xs ${sub}">${detail}</p></div><span class="px-2.5 py-1 rounded-lg ${badge} text-white text-xs font-semibold">${off?'Bỏ ca':enabled?'Chọn':'Chưa có'}</span></button>`;
            }
            let html = '';
            for (const g of groups) {
                const rows = DB.shifts.filter(s => !used.has(s.id) && g.match.test(s.name) && (g.color === 'emerald' || !
                    /tăng cường|full/i.test(s.name)));
                if (!rows.length) html += card(null, g.label, g.color);
                else
                    for (const s of rows) {
                        used.add(s.id);
                        html += card(s, s.name, g.color);
                    }
            }
            for (const s of DB.shifts)
                if (!used.has(s.id)) html += card(s, s.name, 'slate');
            document.getElementById('dynamic-shifts').innerHTML = html + card(null, 'Nghỉ / Bỏ phân ca (Off)', 'slate',
                true);
            openModal('modal-cell-shift');
        }

        let shiftSaving = false;
        async function applyCellShift(id) {
            if (shiftSaving) return;
            shiftSaving = true;
            try {
                await api('/assignments/replace', 'POST', {
                    user_id: Number(editingCell.staffId),
                    work_date: weekISO[(activeScheduleWeek === 'next' ? 7 : 0) + editingCell.dayIndex],
                    shift_id: id
                });
                closeModal('modal-cell-shift');
                showToast(id === null ? 'Đã bỏ phân ca.' : 'Đã lưu ca làm việc.');
                await load();
            } catch (e) {
                showToast(e.message, 'warning');
            } finally {
                shiftSaving = false;
            }
        }


        function copyCurrentToNextWeek() {
            showToast('Chức năng này chưa có API lưu tương ứng.', 'info');
        }


        function publishNextWeekSchedule() {
            showToast('Chức năng này chưa có API lưu tương ứng.', 'info');
        }

        // --- 6. TAB 2.3: PAYROLL CALCULATION ---
        function calculateEmployeePay(emp) {
            const baseEarned = Math.round(emp.minutes * 25000 / 60 * 100) / 100;
            return {
                baseEarned,
                hourlyRate: 25000,
                otPay: 0,
                netPay: baseEarned + emp.allowance + emp.bonus - emp.deduction
            };
        }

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

        function updatePayrollField() {
            showToast('Số giờ và khoản lương lấy từ dữ liệu đã duyệt; không sửa trực tiếp tại đây.', 'info');
            renderPayrollTable();
        }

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

        async function approveAndSendPayroll() {
            const month = prompt('Nhập kỳ lương đã kết thúc (YYYY-MM)', DB.week.slice(0, 7));
            if (month) await mutate('/payrolls', 'POST', {
                month
            });
        }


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

            toast.className =
                `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl border shadow-xl text-xs font-medium transition-all duration-300 transform translate-y-2 opacity-0 ${bgClass}`;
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
        function openStaffAccountModal(id, action) {

    const user = DB.staff.find(u => Number(u.id) === id);

    if (!user) return;

    const titles = {
        reset: 'Đặt lại mật khẩu',
        lock: 'Khóa tài khoản',
        unlock: 'Mở khóa tài khoản'
    };

    document.getElementById('staff-account-title').textContent =
        titles[action] + ' - ' + user.name;

    document.getElementById('staff-account-id').value = id;

    document.getElementById('staff-account-action').value = action;

    document.getElementById('staff-account-current').value = '';

    document.getElementById('staff-account-password').value = '';

    document.getElementById('staff-account-confirmation').value = '';

    const password = document.getElementById('staff-account-password');
    const confirmation = document.getElementById('staff-account-confirmation');

    password.required = action === 'reset';
    confirmation.required = action === 'reset';

    document.getElementById('staff-password-fields')
        .classList.toggle('hidden', action !== 'reset');

    document.getElementById('staff-account-error')
        .classList.add('hidden');

    openModal('modal-staff-account');
}
async function saveStaffAccount(event) {

    event.preventDefault();

    const id = document.getElementById('staff-account-id').value;

    const error = document.getElementById('staff-account-error');

    const button = event.target.querySelector('button[type="submit"]');

    error.classList.add('hidden');
    button.disabled = true;

    try {

        await api('/management/staff/' + id, 'PATCH', {

            action: document.getElementById(
                'staff-account-action'
            ).value,

            current_password: document.getElementById(
                'staff-account-current'
            ).value,

            password: document.getElementById(
                'staff-account-password'
            ).value || null,

            password_confirmation: document.getElementById(
                'staff-account-confirmation'
            ).value || null
        });

    } catch (e) {

        error.textContent = e.message;
        error.classList.remove('hidden');
        return;

    } finally {

        button.disabled = false;
    }

    closeModal('modal-staff-account');

    showToast('Cập nhật tài khoản thành công.');

    try {
        await load();
    } catch (e) {
        showToast('Đã lưu nhưng chưa tải lại dữ liệu.', 'warning');
    }
}

        // --- 12. INITIALIZE ---
        function roleLabel(code) {
            return ({
                cashier: 'Thu ngân',
                barista: 'Pha chế'
            })[code] || String(code);
        }

        function roleOptions(selected) {
            return (DB.staffRoles || []).map(r =>
                    `<option value="${esc(r.name)}" ${r.name===selected?'selected':''}>${esc(roleLabel(r.name))}</option>`)
                .join('');
        }

        function syncRoleFilters() {
            for (const id of ['schedule-role-filter', 'new-staff-role']) {
                const el = document.getElementById(id),
                    old = el.value;
                el.innerHTML = (id === 'schedule-role-filter' ? '<option value="all">Tất cả bộ phận</option>' :
                    '<option value="">Chọn chức vụ</option>') + roleOptions(old);
                if ([...el.options].some(o => o.value === old)) el.value = old;
            }
        }

        function showStaffProfile(id) {
            const u = DB.staff.find(x => x.id == id);
            if (!u) return;
            const inputClass =
                'mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-200';
            document.getElementById('staff-profile-body').innerHTML =
                `<div class="flex items-center gap-4 bg-slate-50 rounded-2xl p-4 mb-5"><div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-700 grid place-items-center font-bold">${esc(u.name.trim().split(/\s+/).slice(-2).map(x=>x[0]).join('').toUpperCase())}</div><div class="flex-1"><p class="font-bold text-slate-900">${esc(u.name)}</p><p class="text-xs text-slate-500 mt-1">Mã NV: ${Number(id)} · ${esc(roleLabel(u.role))}</p></div><span class="rounded-full px-3 py-1 text-xs font-semibold ${u.status==='active'?'bg-emerald-100 text-emerald-700':'bg-slate-200 text-slate-600'}">${u.status==='active'?'Hoạt động':'Ngừng hoạt động'}</span></div><form onsubmit="event.preventDefault();saveStaff(${Number(id)})" novalidate class="space-y-4"><label class="block text-xs font-semibold text-slate-700">Họ tên<input required id="edit-name" class="${inputClass}" value="${esc(u.name)}"></label><label class="block text-xs font-semibold text-slate-700">Email<input required type="email" id="edit-email" class="${inputClass}" value="${esc(u.email)}"></label><div class="grid grid-cols-1 sm:grid-cols-2 gap-4"><label class="block text-xs font-semibold text-slate-700">Điện thoại<input type="tel" id="edit-phone" class="${inputClass}" value="${esc(u.phone)}"></label><label class="block text-xs font-semibold text-slate-700">Chức vụ<select required id="edit-role" class="${inputClass}">${roleOptions(u.role)}</select></label></div><div class="flex justify-between items-center text-sm bg-slate-50 rounded-xl p-3"><span class="text-slate-500">Mức lương định mức</span><strong>25.000đ / giờ</strong></div><div class="flex flex-wrap items-center justify-between gap-2 pt-4 border-t border-slate-100"><button type="button" class="text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-xl px-3 py-2 text-xs font-semibold" onclick="deleteStaff(${Number(id)})">Xóa khỏi quán</button><div class="flex gap-2"><button type="button" class="border border-slate-200 rounded-xl px-4 py-2 text-sm" onclick="closeModal('modal-staff-profile')">Hủy</button><button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-4 py-2 text-sm font-semibold">Lưu chỉnh sửa</button></div></div></form>`;
            openModal('modal-staff-profile');
            lucide.createIcons();
        }
        async function saveStaff(id) {
            const fields = ['name', 'email', 'phone', 'role'];
            const data = {};
            const errors = {};

            // Lấy dữ liệu và xóa thông báo lỗi cũ
            fields.forEach(field => {
                const input = document.getElementById('edit-' + field);

                data[field] = input.value.trim();

                input.classList.remove('border-red-500');
                input.removeAttribute('aria-invalid');

                let error = document.getElementById('edit-' + field + '-error');

                // Tự tạo vùng hiển thị lỗi nếu chưa có
                if (!error) {
                    error = document.createElement('span');
                    error.id = 'edit-' + field + '-error';
                    error.className = 'block text-xs text-red-600 mt-1 hidden';
                    error.setAttribute('role', 'alert');

                    input.insertAdjacentElement('afterend', error);
                }

                error.classList.add('hidden');
                error.textContent = '';
            });

            // Kiểm tra họ tên
            if (
                data.name.length < 2 ||
                data.name.length > 100 ||
                !/^\p{L}[\p{L}\p{M} .-]*$/u.test(data.name)
            ) {
                errors.name = 'Họ và tên không hợp lệ.';
            }

            // Kiểm tra email
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.email)) {
                errors.email = 'Email không đúng định dạng.';
            }

            // Kiểm tra số điện thoại
            if (
                data.phone &&
                !/^(?:0[0-9]{9}|\+84[0-9]{9})$/.test(data.phone)
            ) {
                errors.phone = 'Số điện thoại không đúng định dạng.';
            }

            // Kiểm tra chức vụ
            if (!['cashier', 'barista'].includes(data.role)) {
                errors.role = 'Vui lòng chọn chức vụ hợp lệ.';
            }

            // Hiển thị lỗi dưới từng trường
            const showErrors = (fieldErrors) => {
                Object.entries(fieldErrors).forEach(([field, message]) => {
                    if (!fields.includes(field)) return;

                    const input = document.getElementById('edit-' + field);
                    const error = document.getElementById('edit-' + field + '-error');

                    input.classList.add('border-red-500');
                    input.setAttribute('aria-invalid', 'true');

                    error.textContent = Array.isArray(message) ?
                        message[0] :
                        message;

                    error.classList.remove('hidden');
                });
            };

            if (Object.keys(errors).length > 0) {
                showErrors(errors);
                return;
            }

            try {
                await api('/staff/' + id, 'PATCH', data);
            } catch (error) {
                if (error.errors && Object.keys(error.errors).length > 0) {
                    showErrors(error.errors);
                } else {
                    showToast(error.message, 'warning');
                }

                return;
            }

            closeModal('modal-staff-profile');
            showToast('Cập nhật thông tin nhân viên thành công.');

            try {
                await load();
            } catch (error) {
                showToast('Đã lưu. Vui lòng tải lại trang.', 'warning');
            }
        }
        async function deleteStaff(id) {
            if (confirm('Ngừng hoạt động nhân viên và giữ lịch sử?')) try {
                await mutate('/staff/' + id, 'DELETE');
                closeModal('modal-staff-profile');
            } catch (e) {}
        }

        function addSchedule() {
            const offset = activeScheduleWeek === 'next' ? 7 : 0;
            document.getElementById('add-schedule-body').innerHTML =
                `<label>Nhân viên<select id="assign-user" class="block border p-2 w-full">${DB.staff.filter(u=>u.status==='active').map(u=>`<option value="${Number(u.id)}">${esc(u.name)}</option>`).join('')}</select></label><label>Ngày<select id="assign-day" class="block border p-2 w-full">${weekISO.slice(offset,offset+7).map((d,i)=>d>=DB.today?`<option value="${i}">${d}</option>`:'').join('')}</select></label><button class="bg-indigo-600 text-white p-2 rounded" onclick="chooseSchedule()">Chọn ca</button>`;
            openModal('modal-add-schedule');
        }

        function chooseSchedule() {
            const u = document.getElementById('assign-user').value,
                d = document.getElementById('assign-day').value;
            if (!u || d === '') return alert('Không có nhân viên hoặc ngày hợp lệ');
            closeModal('modal-add-schedule');
            openCellShiftModal(u, Number(d));
        }

        function renderPreferences() {
            const offset = Number(document.getElementById('pref-week').value),
                dates = weekISO.slice(offset, offset + 7);
            document.getElementById('preferences-table').innerHTML =
                '<table class="w-full text-xs"><thead><tr><th>Nhân viên</th>' + dates.map(d => '<th class="p-2">' + d +
                    '</th>').join('') + '</tr></thead><tbody>' + DB.staff.map(u => '<tr class="border-t"><td class="p-2">' +
                    esc(u.name) + '</td>' + dates.map(d => '<td class="p-2">' + (DB.preferences.filter(p => p.user_id == u
                        .id && p.work_date === d).map(p => esc(DB.shifts.find(s => s.id == p.shift_id)?.name ||
                        'Ca không hoạt động')).join(', ') || 'Chưa đăng ký') + '</td>').join('') + '</tr>').join('') +
                '</tbody></table>';
        }
        const esc = x => String(x ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        } [c]));
        async function api(path, method = 'GET', data) {
            const r = await fetch(@json(url('/admin')) + path, {
                method,

                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token())
                },

                ...(data ? {
                    body: JSON.stringify(data)
                } : {})
            });

            const j = await r.json();

            if (!r.ok) {
                const fallback = {
                    401: 'Phiên đăng nhập đã hết hạn.',
                    403: 'Bạn không có quyền thực hiện thao tác này.',
                    404: 'Không tìm thấy dữ liệu.',
                    419: 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang.',
                    422: 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.',
                    500: 'Lỗi máy chủ. Vui lòng thử lại.'
                };

                const msg = j.errors ?
                    Object.values(j.errors).flat()[0] :
                    j.message;

                const error = new Error(
                    msg && /[à-ỹđ]/i.test(msg) ?
                    msg :
                    (fallback[r.status] || 'Không thể thực hiện thao tác.')
                );

                error.errors = j.errors || {};

                throw error;
            }

            return j;
        }
        async function mutate(path, method, data) {
            try {
                await api(path, method, data);
                await load();
                showToast('Đã lưu dữ liệu');
            } catch (e) {
                showToast(e.message, 'warning');
                throw e;
            }
        }
        let currentKpiPeriod = 'today';

        function getCampaignRange(period) {

            let from = DB.today;
            let to = DB.today;

            if (period === 'week') {

                from = DB.week;

                const endDate = new Date(from + 'T00:00:00Z');

                endDate.setUTCDate(endDate.getUTCDate() + 6);

                to = endDate.toISOString().slice(0, 10);
            }

            if (period === 'month') {

                const month = document.getElementById('month-filter').value;

                const [year, m] = month.split('-').map(Number);

                from = month + '-01';

                to = new Date(Date.UTC(year, m, 0))
                    .toISOString()
                    .slice(0, 10);
            }

            return {
                from,
                to
            };
        }

        function renderCampaignPromotions(period) {

            const tbody = document.getElementById('promotion-table-body');

            if (!tbody) return;

            const {
                from,
                to
            } = getCampaignRange(period);

            const promotions = (DB.campaignPromotions || []).filter(p =>

                p.start_at.slice(0, 10) <= to &&
                p.end_at.slice(0, 10) >= from

            );

            const statuses = {
                active: 'Đang áp dụng',
                upcoming: 'Sắp diễn ra',
                expired: 'Đã hết hạn',
                inactive: 'Ngừng áp dụng'
            };

            const colors = {
                active: 'bg-emerald-50 text-emerald-700',
                upcoming: 'bg-blue-50 text-blue-700',
                expired: 'bg-slate-100 text-slate-600',
                inactive: 'bg-rose-50 text-rose-700'
            };

            tbody.innerHTML = promotions.map(p => {

                const discount = p.discount_type === 'percentage' ?
                    Number(p.discount_value) + '%' :
                    formatVND(p.discount_value);

                return `
            <tr class="border-b hover:bg-slate-50">

                <td class="p-3 font-semibold">
                    ${esc(p.code || '—')}
                </td>

                <td class="p-3">
                    ${esc(p.name)}
                </td>

                <td class="p-3 text-indigo-600 font-semibold">
                    ${discount}
                </td>

                <td class="p-3">
                    ${p.scope === 'order'
                        ? 'Toàn đơn hàng'
                        : 'Theo sản phẩm'}
                </td>

                <td class="p-3 text-xs">
                    ${esc(p.start_at.slice(0, 16))}
                    –
                    ${esc(p.end_at.slice(0, 16))}
                </td>

                <td class="p-3">

                    <span class="px-2 py-1 rounded-lg
                        text-xs font-medium
                        ${colors[p.display_status] || ''}">

                        ${statuses[p.display_status] || '—'}

                    </span>

                </td>

                <td class="p-3 whitespace-nowrap">

                    <button
                        onclick="openPromotionModal('${p.id}')"
                        class="px-3 py-1.5 rounded-lg bg-indigo-50
                               text-indigo-700 text-xs font-semibold">

                        Sửa

                    </button>

                    <button
                        onclick="togglePromotion('${p.id}', ${!Number(p.is_active)})"
                        class="px-3 py-1.5 rounded-lg
                               text-xs font-semibold
                               ${Number(p.is_active)
                                   ? 'bg-rose-50 text-rose-700'
                                   : 'bg-emerald-50 text-emerald-700'}">

                        ${Number(p.is_active) ? 'Ngừng' : 'Bật'}

                    </button>

                </td>

            </tr>
        `;

            }).join('') || `

        <tr>
            <td colspan="7" class="p-5 text-center text-slate-500">
                Không có chương trình khuyến mãi trong kỳ này.
            </td>
        </tr>

    `;
        }

        function openCampaignKpi(id = null) {

            const target = id === null ?
                null :
                (DB.campaignTargets || []).find(t => t.id == id);

            if (id !== null && !target) {
                showToast('Không tìm thấy KPI.', 'warning');
                return;
            }

            const range = getCampaignRange(currentKpiPeriod);

            document.getElementById('campaign-kpi-title').textContent =
                target ? 'Chỉnh sửa chỉ tiêu doanh thu' : 'Tạo chỉ tiêu doanh thu';

            document.getElementById('campaign-kpi-id').value =
                target?.id || '';

            document.getElementById('campaign-kpi-from').value =
                target?.start_date || range.from;

            document.getElementById('campaign-kpi-to').value =
                target?.end_date || range.to;

            document.getElementById('campaign-kpi-amount').value =
                target?.target_amount || '';

            const error = document.getElementById('campaign-kpi-error');

            error.textContent = '';
            error.classList.add('hidden');

            openModal('modal-campaign-kpi');
        }
        async function saveCampaignKpi(event) {

            event.preventDefault();

            const id = document.getElementById('campaign-kpi-id').value;

            const data = {
                start_date: document.getElementById('campaign-kpi-from').value,
                end_date: document.getElementById('campaign-kpi-to').value,
                target_amount: Number(
                    document.getElementById('campaign-kpi-amount').value
                )
            };

            const error = document.getElementById('campaign-kpi-error');

            error.textContent = '';
            error.classList.add('hidden');

            if (data.end_date < data.start_date) {

                error.textContent =
                    'Ngày kết thúc không được nhỏ hơn ngày bắt đầu.';

                error.classList.remove('hidden');
                return;
            }

            if (!Number.isFinite(data.target_amount) ||
                data.target_amount <= 0) {

                error.textContent =
                    'Chỉ tiêu doanh thu phải lớn hơn 0.';

                error.classList.remove('hidden');
                return;
            }

            const button = event.target.querySelector('button[type="submit"]');
            button.disabled = true;

            try {

                await api(
                    id ? '/kpi/' + id : '/kpi',
                    id ? 'PUT' : 'POST',
                    data
                );

            } catch (e) {

                error.textContent = e.message;
                error.classList.remove('hidden');
                return;

            } finally {

                button.disabled = false;
            }

            closeModal('modal-campaign-kpi');

            showToast(id ?
                'Cập nhật KPI thành công.' :
                'Tạo KPI thành công.');

            try {
                await load();
            } catch (e) {
                showToast('Đã lưu nhưng chưa tải lại được dữ liệu.', 'warning');
            }
        }
        async function deleteCampaignKpi(id) {

            if (!confirm('Bạn có chắc chắn muốn xóa chỉ tiêu doanh thu này?')) {
                return;
            }

            try {

                await api('/kpi/' + id, 'DELETE');

                showToast('Xóa KPI thành công.');

            } catch (e) {

                showToast(e.message, 'warning');
                return;
            }

            try {
                await load();
            } catch (e) {
                showToast('Đã xóa nhưng chưa tải lại được dữ liệu.', 'warning');
            }
        }

        function renderCampaignKpi(period) {

            const tbody = document.getElementById('campaign-kpi-table');

            if (!tbody) return;

            const {
                from,
                to
            } = getCampaignRange(period);

            const targets = (DB.campaignTargets || []).filter(t =>

                t.start_date <= to &&
                t.end_date >= from

            );

            tbody.innerHTML = targets.map(t => {

                const goal = Number(t.target_amount);

                const actual = Number(t.actual_amount);

                const progress = goal > 0 ?
                    actual / goal * 100 :
                    0;

                let status = 'Đang thực hiện';

                let color = 'bg-blue-50 text-blue-700';

                if (t.status === 'closed') {

                    status = 'Đã đóng';

                    color = 'bg-slate-100 text-slate-600';

                } else if (t.start_date > DB.today) {

                    status = 'Chưa bắt đầu';

                    color = 'bg-indigo-50 text-indigo-700';

                } else if (progress >= 100) {

                    status = 'Đạt KPI';

                    color = 'bg-emerald-50 text-emerald-700';

                } else if (t.end_date < DB.today) {

                    status = 'Chưa đạt KPI';

                    color = 'bg-rose-50 text-rose-700';
                }

                return `
            <tr class="border-b hover:bg-slate-50">

                <td class="p-3">
                    ${esc(t.start_date)} – ${esc(t.end_date)}
                </td>

                <td class="p-3 font-semibold">
                    ${formatVND(goal)}
                </td>

                <td class="p-3 text-emerald-600 font-medium">
                    ${formatVND(actual)}
                </td>

                <td class="p-3">

                    ${progress.toFixed(2)}%

                    <div class="w-full h-2 mt-1 rounded-full
                                bg-slate-100 overflow-hidden">

                        <div class="bg-indigo-600 h-full rounded-full"
                            style="width:${Math.min(100, Math.max(0, progress))}%">
                        </div>

                    </div>
                </td>

                <td class="p-3">

                    <span class="px-2 py-1 rounded-lg text-xs
                                 font-medium ${color}">

                        ${status}

                    </span>

                </td>

                <td class="p-3 whitespace-nowrap space-x-1">

    <button onclick="openCampaignKpi('${t.id}')"
        class="px-3 py-1.5 rounded-lg
               bg-indigo-50 hover:bg-indigo-100
               text-indigo-700 text-xs font-semibold">
        Sửa
    </button>

    <button onclick="deleteCampaignKpi('${t.id}')"
        class="px-3 py-1.5 rounded-lg
               bg-rose-50 hover:bg-rose-100
               text-rose-700 text-xs font-semibold">
        Xóa
    </button>

</td>

            </tr>
        `;

            }).join('') || `

        <tr>
            <td colspan="6" class="p-5 text-center text-slate-500">
                Chưa có KPI trong kỳ này.
            </td>
        </tr>

    `;
        }
        function renderStaffAccounts() {

    const tbody = document.getElementById('staff-account-table');

    if (!tbody) return;

    tbody.innerHTML = (DB.staff || []).map(u => {

        const active = u.status === 'active';
        const inactive = u.status === 'inactive';

        const status = active
            ? 'Hoạt động'
            : u.status === 'locked'
                ? 'Đã khóa'
                : 'Ngừng hoạt động';

        const statusClass = active
            ? 'bg-emerald-50 text-emerald-700'
            : 'bg-rose-50 text-rose-700';

        return `
            <tr class="border-b border-slate-100">

                <td class="p-3 font-semibold">
                    ${esc(u.name)}
                </td>

                <td class="p-3">
                    ${esc(u.email)}
                </td>

                <td class="p-3">
                    ${roleLabel(u.role)}
                </td>

                <td class="p-3">
                    <span class="px-2.5 py-1 rounded-full
                                 text-xs ${statusClass}">
                        ${status}
                    </span>
                </td>

                <td class="p-3 text-right whitespace-nowrap">

                    ${inactive ? '—' : `

                        <button onclick="openStaffAccountModal(
                            ${Number(u.id)}, 'reset'
                        )"
                            class="px-3 py-1.5 rounded-lg
                                   bg-indigo-50 text-indigo-700
                                   text-xs font-semibold">

                            Đặt lại mật khẩu

                        </button>

                        <button onclick="openStaffAccountModal(
                            ${Number(u.id)},
                            '${active ? 'lock' : 'unlock'}'
                        )"
                            class="px-3 py-1.5 rounded-lg
                                   text-xs font-semibold
                                   ${active
                                       ? 'bg-rose-50 text-rose-700'
                                       : 'bg-emerald-50 text-emerald-700'}">

                            ${active ? 'Khóa' : 'Mở khóa'}

                        </button>

                    `}

                </td>

            </tr>
        `;

    }).join('') || `
        <tr>
            <td colspan="5" class="p-5 text-center text-slate-500">
                Chưa có nhân viên
            </td>
        </tr>
    `;
}
        function renderOverview(period) {
            currentKpiPeriod = period;
            renderCampaignPromotions(period);
            renderCampaignKpi(period);
            let from = DB.today;
            let to = DB.today;

            if (period === 'week') {
                from = DB.week;

                const endDate = new Date(from + 'T00:00:00Z');
                endDate.setUTCDate(endDate.getUTCDate() + 6);

                to = endDate.toISOString().slice(0, 10);
            }

            if (period === 'month') {
                const month = document.getElementById('month-filter').value;
                const [year, m] = month.split('-').map(Number);

                from = month + '-01';

                to = new Date(Date.UTC(year, m, 0))
                    .toISOString()
                    .slice(0, 10);
            }

            const matchingTargets = DB.targets.filter(target =>
                target.start_date <= to &&
                target.end_date >= from
            );
            const selectedYear = from.slice(0, 4);

            const yearTargets = DB.targets.filter(target =>
                target.start_date <= selectedYear + '-12-31' &&
                target.end_date >= selectedYear + '-01-01'
            );
            const kpiFilter = document.getElementById('kpi-filter').value;

            const displayTargets = kpiFilter === 'all' ?
                DB.targets :
                matchingTargets;
            const t = matchingTargets.length > 0;

            const goal = matchingTargets.reduce(
                (sum, target) => sum + Number(target.target_amount),
                0
            );

            const actual = matchingTargets.reduce(
                (sum, target) => sum + Number(target.actual_amount),
                0
            );

            const pct = goal > 0 ? actual / goal * 100 : null;
            document.getElementById('kpi-progress').textContent = pct === null ? 'Chưa giao' : pct.toFixed(2) + '%';
            document.getElementById('kpi-amount').textContent = t ? formatVND(actual) + ' / ' + formatVND(goal) : '—';
            document.getElementById('kpi-bar').style.width = Math.min(100, Math.max(0, pct || 0)) + '%';
            // ==================== QUỸ LƯƠNG ====================

            const l = DB.laborPeriods?.[period];

            const rev = Number(DB.periods[period].revenue);

            const laborTitles = {
                today: 'Quỹ lương dự kiến hôm nay',
                week: 'Quỹ lương dự kiến tuần này',
                month: 'Quỹ lương dự kiến tháng'
            };

            document.getElementById('labor-title').textContent =
                laborTitles[period];

            if (l) {

                document.getElementById('overview-labor-ratio').textContent =
                    formatVND(l.planned_amount);

                document.getElementById('labor-detail').textContent =
                    (l.planned_minutes / 60).toFixed(1) +
                    ' giờ phân ca × 25.000đ' +
                    ' • Lương theo công đã duyệt: ' +
                    formatVND(l.actual_amount) +
                    ' • Lương/DT: ' +
                    (rev > 0 ?
                        (l.actual_amount / rev * 100).toFixed(1) + '%' :
                        'Chưa xác định');

            } else {

                document.getElementById('overview-labor-ratio').textContent =
                    '—';

                document.getElementById('labor-detail').textContent =
                    'Chưa có dữ liệu quỹ lương theo kỳ.';

            }


            document.getElementById('target-history').innerHTML = displayTargets.map(t => {
                const g = Number(t.target_amount),
                    a = Number(t.actual_amount),
                    p = g > 0 ? a / g * 100 : null;
                return `<tr class="border-b"><td class="p-3">${esc(t.start_date)} – ${esc(t.end_date)}</td><td class="p-3">${formatVND(g)}</td><td class="p-3">${formatVND(a)}</td><td class="p-3">${formatVND(Math.max(0,g-a))}</td><td class="p-3">${p===null?'—':p.toFixed(2)+'%'}<div class="bg-slate-100 h-2 rounded mt-1"><div class="bg-indigo-600 h-2 rounded" style="width:${Math.min(100,Math.max(0,p||0))}%"></div></div></td><td class="p-3">${t.status==='closed'?'Đã đóng':p>=100?'Đạt mục tiêu':'Đang giao'}</td></tr>`
            }).join('') || '<tr><td colspan="6" class="p-3 text-slate-500">Chưa có KPI được giao</td></tr>';
            const rows = DB.categoryPeriods[period] || [],
                total = rows.reduce((s, x) => s + Number(x.value), 0),
                colors = rows.map((_, i) => `hsl(${(i*137.508+155)%360},65%,45%)`);
            if (categoryChartInstance) {
                categoryChartInstance.data.labels = rows.map(x => x.name);
                categoryChartInstance.data.datasets[0].data = rows.map(x => Number(x.value) / total * 100);
                categoryChartInstance.data.datasets[0].backgroundColor = colors;
                categoryChartInstance.update();
            }
            document.getElementById('category-legend').innerHTML = total > 0 ? rows.map((x, i) =>
                    `<div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full shrink-0" style="background:${colors[i]}"></span><span>${esc(x.name)} (${(Number(x.value)/total*100).toFixed(1)}%)</span></div>`
                    ).join('') :
                '<div class="col-span-2 text-center text-slate-500">Chưa có dữ liệu bán hàng trong kỳ</div>';
        }

        function changePromotionType() {

            const type = document.getElementById('promotion-type').value;

            const input = document.getElementById('promotion-value');

            input.max = type === 'percentage' ?
                100 :
                9999999999;
        }

        function togglePromotionProducts() {

            const scope = document.getElementById('promotion-scope').value;

            document.getElementById('promotion-products-wrapper')
                .classList.toggle('hidden', scope !== 'product');
        }

        function openPromotionModal(id = null) {

            const p = (DB.campaignPromotions || []).find(
                x => String(x.id) === String(id)
            );

            const range = getCampaignRange(currentKpiPeriod);

            const set = (key, value) => {

                document.getElementById('promotion-' + key).value =
                    value ?? '';
            };

            document.getElementById('promotion-modal-title').textContent =
                p ? 'Chỉnh sửa khuyến mãi' :
                'Tạo chương trình khuyến mãi';

            document.getElementById('promotion-form-error').textContent = '';

            set('id', p?.id);
            set('name', p?.name);
            set('code', p?.code);
            set('type', p?.discount_type || 'percentage');
            set('value', p?.discount_value);
            set('scope', p?.scope || 'order');
            set('min', p?.min_order_amount ?? 0);
            set('max', p?.max_discount_amount);
            set('limit', p?.usage_limit);

            set(
                'start',
                p?.start_at?.replace(' ', 'T').slice(0, 16) ||
                range.from + 'T00:00'
            );

            set(
                'end',
                p?.end_at?.replace(' ', 'T').slice(0, 16) ||
                range.to + 'T23:59'
            );

            const selectedIds = (p?.product_ids || []).map(String);

            document.getElementById('promotion-products').innerHTML =

                DB.products
                .filter(x => Number(x.global_active) === 1)
                .map(x => `
                <option value="${x.id}"
                    ${selectedIds.includes(String(x.id))
                        ? 'selected'
                        : ''}>

                    ${esc(x.name)}

                </option>
            `).join('');

            changePromotionType();

            togglePromotionProducts();

            openModal('modal-promotion');
        }
        async function savePromotion(e) {

            e.preventDefault();

            const get = key =>
                document.getElementById('promotion-' + key).value;

            const id = get('id');
            const scope = get('scope');

            const productIds = Array.from(
                document.getElementById('promotion-products').selectedOptions
            ).map(x => Number(x.value));

            const data = {
                name: get('name').trim(),
                code: get('code').trim().toUpperCase(),
                discount_type: get('type'),
                discount_value: get('value'),
                scope: scope,
                min_order_amount: get('min'),
                max_discount_amount: get('max') || null,
                usage_limit: get('limit') || null,
                start_at: get('start'),
                end_at: get('end'),
                product_ids: scope === 'product' ? productIds : []
            };

            const errorEl =
                document.getElementById('promotion-form-error');

            errorEl.textContent = '';

            const button = e.target.querySelector('[type="submit"]');

            button.disabled = true;

            try {

                await api(
                    id ? '/promotions/' + id : '/promotions',
                    id ? 'PATCH' : 'POST',
                    data
                );

            } catch (error) {

                errorEl.textContent = error.message;
                return;

            } finally {

                button.disabled = false;
            }

            closeModal('modal-promotion');

            showToast(
                id ? 'Cập nhật khuyến mãi thành công' :
                'Tạo khuyến mãi thành công'
            );

            try {

                await load();

            } catch (error) {

                showToast('Đã lưu nhưng chưa tải lại được dữ liệu.', 'warning');
            }
        }
        async function togglePromotion(id, active) {

            if (!confirm(
                    active ? 'Bật chương trình khuyến mãi?' :
                    'Ngừng chương trình khuyến mãi?'
                )) return;

            try {

                await mutate(
                    '/promotions/' + id + '/status',
                    'PATCH', {
                        is_active: active
                    }
                );

            } catch (error) {
                // Hàm mutate đã hiển thị thông báo lỗi
            }
        }
        async function changeReportMonth(month) {

            currentKpiPeriod = 'month';

            try {

                await load();

            } catch (error) {

                showToast(error.message, 'warning');

            }
        }
        const selectedProductSizes = {};
        async function load() {
            const month = document.getElementById('month-filter').value;

            DB = await api('/data?month=' + encodeURIComponent(month));
            renderDailyReport();
            syncRoleFilters();

            // ==================== DOANH THU ====================

            for (const [k, v] of Object.entries(DB.periods)) {
                periodData[k] = {
                    revenue: formatVND(v.revenue),
                    orders: v.count + ' đơn',
                    aov: formatVND(v.aov),
                    trend: '—',

                    chartTitle: 'Doanh thu ' + ({
                        today: 'hôm nay',
                        week: 'tuần này',
                        month: 'tháng này'
                    } [k]),

                    labels: v.series.map(x => x.label),
                    values: v.series.map(x => Number(x.value) / 1e6)
                };
            }

            // ==================== LỊCH PHÂN CA ====================

            weekISO = Array.from({
                length: 14
            }, (_, i) => {
                let d = new Date(DB.week + 'T00:00:00Z');

                d.setUTCDate(d.getUTCDate() + i);

                return d.toISOString().slice(0, 10);
            });

            const fmt = x => x.slice(8) + '/' + x.slice(5, 7);

            currentWeekDates = weekISO.slice(0, 7).map(fmt);
            nextWeekDates = weekISO.slice(7).map(fmt);

            // ==================== NHÂN SỰ ====================

            staffList = DB.staff.map(u => {

                const attendance = DB.attendance.filter(
                    x => x.user_id == u.id &&
                    x.status === 'approved'
                );

                const minutes = attendance.reduce(
                    (t, x) => t + Number(x.approved_minutes || 0),
                    0
                );

                const shifts = weekISO.map(d =>

                    DB.assignments
                    .filter(x =>
                        x.user_id == u.id &&
                        x.work_date === d
                    )
                    .map(x =>
                        DB.shifts.find(y =>
                            y.id == x.shift_id
                        )?.name || ''
                    )
                    .filter(Boolean)
                    .join(' + ') || 'Off'

                );

                return {
                    id: String(u.id),
                    name: esc(u.name),
                    role: roleLabel(u.role),
                    roleCode: u.role,
                    title: esc(u.email),
                    type: 'Theo giờ',
                    baseRate: 25000,

                    status: u.status === 'active' ?
                        'Hoạt động' :
                        'Ngừng hoạt động',

                    shifts: shifts.slice(0, 7),
                    nextShifts: shifts.slice(7),

                    minutes,
                    actualWork: Number((minutes / 60).toFixed(2)),

                    stdWork: 0,
                    allowance: 0,
                    otHours: 0,
                    bonus: 0,
                    deduction: 0
                };
            });

            // ==================== KHO HÀNG ====================

            inventoryList = DB.inventory.map(i => ({
                code: String(i.id),
                name: esc(i.name),
                unit: esc(i.unit),
                rawName: String(i.name),
                stock: Number(i.stock),
                open: i.opening == null ?
                    null :
                    Number(i.opening),

                inQty: i.imported == null ?
                    null :
                    Number(i.imported),

                outQty: i.exported == null ?
                    null :
                    Number(i.exported),

                min: Number(i.minimum),

                soldToday: Number(i.sold_today || 0),

                soldMonth: Number(i.sold_month || 0)
            }));

            const missingStockElement = document.getElementById(
                'missing-stock-deductions'
            );

            if (missingStockElement) {
                missingStockElement.textContent =
                    Number(DB.missingDeduction || 0) > 0

                    ?
                    `Có ${DB.missingDeduction} dòng món đã thanh toán chưa đánh dấu trừ kho; cần đối soát.`

                    :
                    '';
            }

            // ==================== SẢN PHẨM VÀ SIZE ====================

            productList = DB.products

                .filter(p => Number(p.global_active) === 1)

                .map(p => {

                    const variants = Object.values(
                        p.variants || {}
                    ).map(v => ({

                        id: String(v.id),

                        name: v.name,

                        extraPrice: Number(v.extra_price || 0),

                        price: Number(p.base_price) +
                            Number(v.extra_price || 0),

                        bom: Object.values(v.bom || {}).map(r => ({
                            code: String(r.ingredient_id),
                            qty: Number(r.quantity)
                        }))
                    }));

                    const selectedVariant =

                        variants.find(v =>
                            v.id === selectedProductSizes[String(p.id)]
                        )

                        ||
                        variants.find(v =>
                            v.name === 'Size M'
                        )

                        ||
                        variants[0];

                    return {
                        id: String(p.id),

                        name: esc(p.name),

                        category: esc(p.category || 'Khác'),

                        basePrice: Number(p.base_price),

                        price: formatVND(
                            selectedVariant?.price ??
                            Number(p.base_price)
                        ),

                        sold: Number(
                            DB.sales.find(x =>
                                x.name === p.name
                            )?.quantity || 0
                        ),

                        trend: 'Tháng này',

                        manualStop:
                            !Number(p.local_active) ||
                            !Number(p.global_active),

                        variants: variants,

                        selectedVariantId: selectedVariant?.id || null,

                        bom: selectedVariant?.bom || []
                    };
                });



            // ==================== BIỂU ĐỒ ====================

            if (revenueChartInstance) {
                revenueChartInstance.destroy();
            }

            if (categoryChartInstance) {
                categoryChartInstance.destroy();
            }

            initCharts();

            const activeButton = currentKpiPeriod === 'month' ?
                document.getElementById('month-filter') :
                document.querySelectorAll('.period-btn')[
                    currentKpiPeriod === 'week' ? 1 : 0
                ];

            changePeriod(currentKpiPeriod, activeButton);


            renderStaffTable();
            renderStaffAccounts();
            renderScheduleMatrix();

            renderPayrollTable();

            renderProductsTable();

            renderInventory();

            lucide.createIcons();
        }

        window.addEventListener('DOMContentLoaded', () =>
            load().catch(e => alert(e.message))
        );

        function getSelectedWeekDates() {
            const offset = activeScheduleWeek === 'next' ? 7 : 0;

            return weekISO.slice(offset, offset + 7);
        }

        function downloadScheduleTemplate() {
            const dates = getSelectedWeekDates();

            const rows = [
                ['Mã nhân viên', 'Họ tên', ...dates]
            ];

            DB.staff
                .filter(staff => staff.status === 'active')
                .forEach(staff => {
                    rows.push([
                        staff.id,
                        staff.name,
                        '', '', '', '', '', '', ''
                    ]);
                });

            const worksheet = XLSX.utils.aoa_to_sheet(rows);

            worksheet['!cols'] = [{
                    wch: 16
                },
                {
                    wch: 28
                },
                ...dates.map(() => ({
                    wch: 15
                }))
            ];

            const workbook = XLSX.utils.book_new();

            XLSX.utils.book_append_sheet(
                workbook,
                worksheet,
                'Lich phan ca'
            );

            XLSX.writeFile(
                workbook,
                'Lich_phan_ca_' + dates[0] + '.xlsx'
            );
        }
        async function importScheduleExcel(input) {
            const file = input.files[0];

            if (!file) return;

            const dates = getSelectedWeekDates();

            try {
                if (!file.name.toLowerCase().endsWith('.xlsx')) {
                    throw new Error('Vui lòng chọn file Excel .xlsx.');
                }

                if (file.size > 2 * 1024 * 1024) {
                    throw new Error('File Excel không được vượt quá 2 MB.');
                }

                const workbook = XLSX.read(
                    await file.arrayBuffer(), {
                        type: 'array'
                    }
                );

                const worksheet = workbook.Sheets[workbook.SheetNames[0]];

                const rows = XLSX.utils.sheet_to_json(worksheet, {
                    header: 1,
                    defval: '',
                    raw: false
                });

                const header = rows[0] || [];

                const validHeader = dates.every(
                    (date, index) => String(header[index + 2]) === date
                );

                if (
                    header[0] !== 'Mã nhân viên' ||
                    header[1] !== 'Họ tên' ||
                    !validHeader
                ) {
                    throw new Error('File Excel không đúng mẫu của tuần đang chọn.');
                }

                const assignments = [];
                const seen = new Set();

                for (let i = 1; i < rows.length; i++) {
                    const row = rows[i];

                    if (!row.some(value => String(value).trim())) continue;

                    const userId = Number(row[0]);

                    const staff = DB.staff.find(
                        s => Number(s.id) === userId && s.status === 'active'
                    );

                    if (!staff) {
                        throw new Error(
                            'Mã nhân viên không hợp lệ tại dòng ' + (i + 1)
                        );
                    }

                    for (let j = 0; j < 7; j++) {
                        const shift = String(row[j + 2] || '')
                            .trim()
                            .toUpperCase();

                        if (!shift) continue;

                        if (!['S', 'C', 'OFF'].includes(shift)) {
                            throw new Error(
                                'Mã ca không hợp lệ tại dòng ' + (i + 1) +
                                ', ngày ' + dates[j]
                            );
                        }

                        const key = userId + '|' + dates[j];

                        if (seen.has(key)) {
                            throw new Error('Nhân viên bị trùng lịch trong Excel.');
                        }

                        seen.add(key);

                        assignments.push({
                            user_id: userId,
                            work_date: dates[j],
                            shift: shift
                        });
                    }
                }

                if (!assignments.length) {
                    throw new Error('File không có lịch cần nhập.');
                }

                if (!confirm(
                        'Xác nhận import ' + assignments.length +
                        ' ô lịch làm việc từ ' + dates[0] +
                        ' đến ' + dates[6] + '?'
                    )) return;

                await api('/assignments/import', 'POST', {
                    week_start: dates[0],
                    assignments: assignments
                });

                showToast('Import lịch làm việc thành công.');

                await load();

            } catch (error) {
                showToast(error.message, 'warning');
            } finally {
                input.value = '';
            }
        }

        function exportScheduleExcel() {
            const dates = getSelectedWeekDates();

            const rows = [
                ['Mã nhân viên', 'Họ tên', ...dates]
            ];

            DB.staff
                .filter(staff => staff.status === 'active')
                .forEach(staff => {

                    const shifts = dates.map(date => {

                        const assignments = DB.assignments.filter(a =>
                            Number(a.user_id) === Number(staff.id) &&
                            a.work_date === date &&
                            a.status === 'scheduled'
                        );

                        if (assignments.length === 0) {
                            return 'OFF';
                        }

                        return assignments.map(a => {
                            const shift = DB.shifts.find(s =>
                                Number(s.id) === Number(a.shift_id)
                            );

                            if (!shift) return 'Không xác định';

                            if (shift.name === 'Ca sáng') return 'S';

                            if (shift.name === 'Ca chiều') return 'C';

                            return shift.name;
                        }).join(' + ');
                    });

                    rows.push([
                        staff.id,
                        staff.name,
                        ...shifts
                    ]);
                });

            const worksheet = XLSX.utils.aoa_to_sheet(rows);

            worksheet['!cols'] = [{
                    wch: 16
                },
                {
                    wch: 28
                },
                ...dates.map(() => ({
                    wch: 15
                }))
            ];

            const workbook = XLSX.utils.book_new();

            XLSX.utils.book_append_sheet(
                workbook,
                worksheet,
                'Lich phan ca'
            );

            XLSX.writeFile(
                workbook,
                'Lich_phan_ca_' + dates[0] + '.xlsx'
            );

            showToast('Xuất lịch phân ca thành công.');
        }

        function updateScheduleDateLabels() {
            if (weekISO.length < 14) return;

            const formatDate = date => {
                const [year, month, day] = date.split('-');
                return `${day}/${month}/${year}`;
            };

            const currentRange =
                formatDate(weekISO[0]) + ' - ' +
                formatDate(weekISO[6]);

            const nextRange =
                formatDate(weekISO[7]) + ' - ' +
                formatDate(weekISO[13]);

            // Cập nhật hai nút chọn tuần
            document.getElementById('week-tab-current').textContent =
                `Tuần này (${currentRange})`;

            document.getElementById('week-tab-next').textContent =
                `Tuần sau (${nextRange})`;

            // Cập nhật thanh nhắc nhở
            document.getElementById('sunday-reminder-status').textContent =
                `Hôm nay là Chủ Nhật (${formatDate(DB.today)})`;

            document.getElementById('sunday-reminder-title').textContent =
                `Rà soát lịch phân ca tuần kế tiếp (${nextRange})`;

            document.getElementById('btn-switch-next-week').textContent =
                `Mở lịch tuần sau (${nextRange})`;

            // Chỉ hiện nhắc nhở vào Chủ Nhật
            const today = new Date(DB.today + 'T00:00:00Z');

            document.getElementById('sunday-schedule-reminder')
                .classList.toggle('hidden', today.getUTCDay() !== 0);
        }

        function clearIngredientErrors() {

            ['name', 'unit', 'min_stock', 'general'].forEach(key => {

                document.getElementById(
                    'ingredient-error-' + key
                ).textContent = '';

            });
        }

        function openIngredientModal(id = null) {

            clearIngredientErrors();

            document.getElementById('ingredient-id').value = id || '';

            document.getElementById('ingredient-modal-title').textContent =
                id ? 'Chỉnh sửa nguyên liệu' : 'Thêm nguyên liệu';

            const item = inventoryList.find(
                i => String(i.code) === String(id)
            );

            document.getElementById('ingredient-name').value =
                item?.rawName || '';

            const unitInput = document.getElementById('ingredient-unit');

            unitInput.value = item?.unit || '';

            unitInput.disabled = Boolean(id);

            document.getElementById('ingredient-min-stock').value =
                item ? item.min : '';

            openModal('modal-ingredient');
        }
        async function saveIngredient(event) {

            event.preventDefault();

            clearIngredientErrors();

            const id = document.getElementById('ingredient-id').value;

            const data = {
                name: document.getElementById('ingredient-name').value.trim(),

                unit: document.getElementById('ingredient-unit').value,

                min_stock: document.getElementById('ingredient-min-stock').value
            };

            const button = event.target.querySelector('button[type="submit"]');

            if (button.disabled) return;

            button.disabled = true;

            try {

                await api(
                    id ? '/ingredients/' + id : '/ingredients',
                    id ? 'PATCH' : 'POST',
                    data
                );

            } catch (error) {

                const errors = error.errors || {};

                let hasFieldError = false;

                Object.entries(errors).forEach(([field, messages]) => {

                    const element = document.getElementById(
                        'ingredient-error-' + field
                    );

                    if (element) {
                        element.textContent = messages[0];
                        hasFieldError = true;
                    }

                });

                if (!hasFieldError) {

                    document.getElementById(
                        'ingredient-error-general'
                    ).textContent = error.message;

                }

                return;

            } finally {

                button.disabled = false;

            }

            closeModal('modal-ingredient');

            showToast(
                id ? 'Cập nhật nguyên liệu thành công' :
                'Thêm nguyên liệu thành công'
            );

            try {
                await load();
            } catch (error) {
                showToast('Đã lưu nhưng chưa tải lại được dữ liệu.', 'warning');
            }
        }
        async function deleteIngredient(id) {

            if (!confirm('Bạn có chắc chắn muốn xóa nguyên liệu này?')) {
                return;
            }

            try {

                await api('/ingredients/' + id, 'DELETE');

                showToast('Đã xóa nguyên liệu thành công');

            } catch (error) {

                showToast(error.message, 'warning');

                return;
            }

            try {
                await load();
            } catch (error) {
                showToast('Đã xóa nhưng chưa tải lại được dữ liệu.', 'warning');
            }
        }

        function switchCampaignTab(tab) {

            document.getElementById('campaign-promotion')
                .classList.toggle('hidden', tab !== 'promotion');

            document.getElementById('campaign-kpi')
                .classList.toggle('hidden', tab !== 'kpi');

            const activeClass =
                'px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold';

            const inactiveClass =
                'px-4 py-2 rounded-xl bg-slate-100 text-slate-600 text-sm font-semibold';

            document.getElementById('campaign-promotion-btn').className =
                tab === 'promotion' ? activeClass : inactiveClass;

            document.getElementById('campaign-kpi-btn').className =
                tab === 'kpi' ? activeClass : inactiveClass;
        }
        let cafeTableList = [];

async function loadCafeTables() {
    try {
        cafeTableList = await api('/management/tables');

        renderCafeTables();

    } catch (e) {
        showToast(e.message, 'warning');
    }
}

function renderCafeTables() {

    const keyword = document
        .getElementById('cafe-table-search')
        .value.trim().toLowerCase();

    const rows = cafeTableList.filter(t =>
        t.table_number.toLowerCase().includes(keyword)
    );

    document.getElementById('cafe-table-count').textContent =
        cafeTableList.length;

    document.getElementById('cafe-table-body').innerHTML =
        rows.map(t => `
            <tr class="hover:bg-slate-50">

                <td class="px-5 py-4 font-semibold text-slate-800">
                    ${esc(t.table_number)}
                </td>

                <td class="px-5 py-4 text-right">

                    <button
                        onclick="openCafeTableModal(${Number(t.id)})"
                        class="px-3 py-1.5 bg-indigo-50
                        text-indigo-700 rounded-lg text-xs font-semibold">
                        Sửa
                    </button>

                    ${t.status !== 'inactive' ? `
                        <button
                            onclick="openCafeTableQR(${Number(t.id)})"
                            class="px-3 py-1.5 bg-emerald-50
                            text-emerald-700 rounded-lg text-xs font-semibold">
                            Xem QR
                        </button>
                    ` : ''}

                    <button
                        onclick="toggleCafeTable(${Number(t.id)})"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold
                        ${t.status === 'inactive'
                            ? 'bg-emerald-50 text-emerald-700'
                            : 'bg-rose-50 text-rose-700'}">

                        ${t.status === 'inactive'
                            ? 'Mở lại'
                            : 'Ngừng sử dụng'}

                    </button>

                </td>

            </tr>

        `).join('') || `
            <tr>
                <td colspan="2"
                    class="p-5 text-center text-slate-500">
                    Không tìm thấy bàn.
                </td>
            </tr>
        `;
}
function openCafeTableModal(id = null) {

    const table = cafeTableList.find(t => t.id == id);

    document.getElementById('cafe-table-id').value =
        table?.id || '';

    document.getElementById('cafe-table-number').value =
        table?.table_number || '';

    document.getElementById('cafe-table-modal-title').textContent =
        table ? 'Chỉnh sửa mã bàn' : 'Thêm bàn mới';

    const error = document.getElementById('cafe-table-error');

    error.textContent = '';
    error.classList.add('hidden');

    openModal('modal-cafe-table');
}

async function saveCafeTable(event) {

    event.preventDefault();

    const id = document.getElementById('cafe-table-id').value;

    const tableNumber = document
        .getElementById('cafe-table-number')
        .value.trim().toUpperCase();

    const error = document.getElementById('cafe-table-error');

    error.classList.add('hidden');

    const button = event.submitter;

    if (button) button.disabled = true;

    try {

        const result = await api(
            '/management/tables' + (id ? '/' + id : ''),
            id ? 'PATCH' : 'POST',
            {
                table_number: tableNumber
            }
        );

        closeModal('modal-cafe-table');

        await loadCafeTables();

        showToast(result.message, 'success');

    } catch (e) {

        error.textContent =
            e.errors?.table_number?.[0] || e.message;

        error.classList.remove('hidden');

    } finally {
        if (button) button.disabled = false;
    }
}
async function openCafeTableQR(id) {

    try {

        const data = await api(
            '/management/tables/' + id + '/qr',
            'POST'
        );

        if (typeof QRCode === 'undefined') {
            throw new Error('Chưa tải được thư viện tạo QR.');
        }

        document.getElementById('qr-table-number').textContent =
            data.table_number;

        document.getElementById('qr-table-url').value =
            data.url;

        const container = document.getElementById('qr-table-image');

        container.innerHTML = '';

        new QRCode(container, {
            text: data.url,
            width: 220,
            height: 220,
            colorDark: '#000000',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });

        openModal('modal-cafe-table-qr');

    } catch (e) {

        showToast(e.message, 'warning');

    }
}
async function toggleCafeTable(id) {

    const table = cafeTableList.find(t => t.id == id);

    if (!table) return;

    const message = table.status === 'inactive'
        ? 'Bạn có muốn mở lại bàn này?'
        : 'Bạn có muốn ngừng sử dụng bàn này?';

    if (!confirm(message)) return;

    try {

        const result = await api(
            '/management/tables/' + id + '/toggle',
            'PATCH'
        );

        await loadCafeTables();

        showToast(result.message, 'success');

    } catch (e) {

        showToast(e.message, 'warning');

    }
}
function switchManagementTab(tab) {

    const target = document.getElementById('management-' + tab);

    if (!target) return;

    document.querySelectorAll(
        '#tab-management .management-panel'
    ).forEach(panel => {

        panel.classList.toggle(
            'hidden',
            panel.id !== 'management-' + tab
        );

    });

    document.querySelectorAll('.management-subtab-btn')
        .forEach(btn => {

            const active = btn.dataset.management === tab;

            btn.classList.toggle('bg-white', active);
            btn.classList.toggle('text-indigo-700', active);
            btn.classList.toggle('shadow-sm', active);
            btn.classList.toggle('text-slate-600', !active);

        });

    if (tab === 'tables') {
        loadCafeTables();
    }
    if (tab === 'payment') {
    loadPaymentSettings();
}
    lucide.createIcons();
}

let paymentAccountList = [];


async function loadPaymentSettings() {

    try {

        const data = await api('/management/payment');

        paymentAccountList = data.settings || [];

        document.getElementById('payment-account-count')
            .textContent = paymentAccountList.length;

        const status = document.getElementById(
            'payment-overview-status'
        );

        const enabled = data.qr_enabled === true
            || Number(data.qr_enabled) === 1;

        status.textContent = enabled

            ? 'Đang sử dụng: ' + data.active.bank_name

            : 'Thanh toán QR hiện không khả dụng.';

        status.className = enabled

            ? 'text-sm font-semibold text-emerald-600 mb-5'

            : 'text-sm font-medium text-slate-500 mb-5';

        renderPaymentAccounts();

    } catch (e) {

        document.getElementById('payment-overview-status')
            .textContent = 'Không tải được dữ liệu cấu hình.';

        showToast(e.message, 'warning');

    }
}
function renderPaymentAccounts() {

    const container = document.getElementById(
        'payment-account-list'
    );

    if (!paymentAccountList.length) {

        container.innerHTML = `
            <div class="col-span-full py-10 text-center
                        text-sm text-slate-500">

                Chưa có tài khoản ngân hàng nào.

            </div>
        `;

        return;
    }

    container.innerHTML = paymentAccountList.map(item => {

        const enabled = Number(item.qr_enabled) === 1;
        const id = Number(item.id);

        return `
            <div class="rounded-2xl border p-5
                ${enabled
                    ? 'border-emerald-300 bg-emerald-50/40'
                    : 'border-slate-200 bg-white'}">

                <div class="flex items-center justify-between gap-3">

                    <div class="flex items-center gap-3">

                        <div class="w-11 h-11 rounded-xl
                            bg-indigo-100 text-indigo-600
                            flex items-center justify-center">

                            <i data-lucide="landmark"
                                class="w-5 h-5"></i>

                        </div>

                        <div>
                            <h4 class="font-bold text-slate-900">
                                ${esc(item.bank_name)}
                            </h4>

                            <p class="text-xs text-slate-500 mt-1">
                                BIN: ${esc(item.bank_bin)}
                            </p>
                        </div>

                    </div>

                    <span class="px-3 py-1 rounded-full
                        text-xs font-semibold
                        ${enabled
                            ? 'bg-emerald-100 text-emerald-700'
                            : 'bg-slate-100 text-slate-500'}">

                        ${enabled ? 'Đang sử dụng' : 'Đã tắt'}

                    </span>

                </div>

                <div class="space-y-3 mt-5">

                    <div>
                        <p class="text-xs text-slate-500">
                            Số tài khoản
                        </p>

                        <p class="text-lg font-bold text-slate-900">
                            ${esc(item.account_number)}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Chủ tài khoản
                        </p>

                        <p class="text-sm font-semibold uppercase">
                            ${esc(item.account_name)}
                        </p>
                    </div>

                </div>

                <div class="flex flex-wrap items-center gap-2
                    mt-5 pt-4 border-t border-slate-200">

                    <button type="button"
                        onclick="openPaymentAccount(${id}, 'toggle')"
                        class="px-3 py-2 rounded-lg
                        text-xs font-semibold
                        ${enabled
                            ? 'bg-slate-200 text-slate-700'
                            : 'bg-emerald-100 text-emerald-700'}">

                        ${enabled ? 'Tắt thanh toán QR' : 'Bật thanh toán QR'}

                    </button>

                    <button type="button"
                        onclick="openPaymentAccount(${id}, 'save')"
                        class="px-3 py-2 rounded-lg bg-indigo-50
                        text-indigo-700 text-xs font-semibold">

                        Chỉnh sửa

                    </button>

                    <button type="button"
                        onclick="openPaymentAccount(${id}, 'delete')"
                        ${enabled ? 'disabled' : ''}
                        class="px-3 py-2 rounded-lg bg-rose-50
                        text-rose-700 text-xs font-semibold
                        disabled:opacity-40 disabled:cursor-not-allowed">

                        Xóa

                    </button>

                </div>

            </div>
        `;

    }).join('');

    lucide.createIcons();
}
function openPaymentAccount(id = null, action = 'save') {

    const item = paymentAccountList.find(
        x => x.id == id
    );

    if (id !== null && !item) return;

    document.getElementById('payment-id').value =
        item?.id || '';

    document.getElementById('payment-action').value =
        action;

    document.getElementById('payment-bank_bin').value =
        item?.bank_bin || '';

    document.getElementById('payment-account_number').value =
        item?.account_number || '';

    document.getElementById('payment-account_name').value =
        item?.account_name || '';

    document.getElementById('payment-current_password').value =
        '';

    const form = document.getElementById(
        'payment-settings-form'
    );

    form.querySelectorAll('[data-payment-error]')
        .forEach(el => {

            el.textContent = '';

            el.classList.add('hidden');

        });

    document.getElementById('payment-settings-error')
        .classList.add('hidden');

    const title = document.getElementById(
        'payment-modal-title'
    );

    const description = document.getElementById(
        'payment-action-description'
    );

    const fields = document.getElementById(
        'payment-account-fields'
    );

    const button = document.getElementById(
        'payment-submit-btn'
    );

    button.disabled = false;

    fields.classList.toggle('hidden', action !== 'save');

    description.classList.toggle('hidden', action === 'save');

    if (action === 'save') {

        title.textContent = item

            ? 'Chỉnh sửa tài khoản'

            : 'Thêm tài khoản ngân hàng';

        button.textContent = 'Lưu tài khoản';

    }

    if (action === 'toggle') {

        const target = Number(item.qr_enabled) !== 1;

        document.getElementById(
            'payment-target-enabled'
        ).value = target ? 1 : 0;

        title.textContent = target

            ? 'Bật thanh toán QR'

            : 'Tắt thanh toán QR';

        description.textContent = target

            ? 'Sử dụng ' + item.bank_name +
              ' để nhận thanh toán. Tài khoản đang bật trước đó sẽ tự động tắt.'

            : 'Ngừng tạo yêu cầu thanh toán QR mới qua ' +
              item.bank_name + '.';

        button.textContent = 'Xác nhận';

    }

    if (action === 'delete') {

        title.textContent = 'Xóa tài khoản ngân hàng';

        description.textContent =
            'Bạn có muốn xóa tài khoản của ' +
            item.bank_name + ' khỏi danh sách không?';

        button.textContent = 'Xác nhận xóa';

    }

    openModal('modal-payment-account');

    lucide.createIcons();
}
function closePaymentModal() {

    document.getElementById(
        'payment-current_password'
    ).value = '';

    closeModal('modal-payment-account');
}
async function savePaymentSettings(event) {

    event.preventDefault();

    const form = event.target;

    const id = document.getElementById('payment-id').value;

    const action = document.getElementById('payment-action').value;

    const button = document.getElementById('payment-submit-btn');

    const password = document.getElementById(
        'payment-current_password'
    ).value;

    const generalError = document.getElementById(
        'payment-settings-error'
    );

    generalError.textContent = '';

    generalError.classList.add('hidden');

    form.querySelectorAll('[data-payment-error]')
        .forEach(el => {

            el.textContent = '';

            el.classList.add('hidden');

        });

    button.disabled = true;

    try {

        let result;

        // Thêm hoặc sửa
        if (action === 'save') {

            result = await api('/management/payment', 'POST', {

                id: id ? Number(id) : null,

                bank_bin: document.getElementById(
                    'payment-bank_bin'
                ).value,

                account_number: document.getElementById(
                    'payment-account_number'
                ).value.trim(),

                account_name: document.getElementById(
                    'payment-account_name'
                ).value.trim(),

                current_password: password

            });

        }

        // Bật hoặc tắt
        else if (action === 'toggle') {

            result = await api(

                '/management/payment/' + id + '/toggle',

                'PATCH',

                {

                    qr_enabled: Number(
                        document.getElementById(
                            'payment-target-enabled'
                        ).value
                    ),

                    current_password: password

                }

            );

        }

        // Xóa
        else if (action === 'delete') {

            result = await api(

                '/management/payment/' + id,

                'DELETE',

                {
                    current_password: password
                }

            );

        }

        closePaymentModal();

        await loadPaymentSettings();

        showToast(result.message, 'success');

    } catch (e) {

        let displayed = false;

        form.querySelectorAll('[data-payment-error]')
            .forEach(el => {

                const field = el.dataset.paymentError;

                const messages = e.errors?.[field];

                if (messages?.length) {

                    el.textContent = messages[0];

                    el.classList.remove('hidden');

                    displayed = true;

                }

            });

        if (!displayed) {

            generalError.textContent = e.message;

            generalError.classList.remove('hidden');

        }

    } finally {

        button.disabled = false;

    }
}
window.addEventListener('DOMContentLoaded', () => {
    loadCafeTables();
});
window.addEventListener('DOMContentLoaded', () => {

    if (document.getElementById('payment-settings-form')) {

        loadPaymentSettings();

    }

});
    </script>
</body>

</html>
