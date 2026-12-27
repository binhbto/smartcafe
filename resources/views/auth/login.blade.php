<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BDD Cà Phê - Hệ Thống Quản Lý</title>
    <!-- Tải Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Tải Google Fonts: Inter & Playfair Display cho tiêu đề nghệ thuật -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,500&display=swap" rel="stylesheet">
    <script src="{{ asset('js/login.js') }}"></script>


</head>
<body class="bg-coffee-100 text-coffee-800 font-sans antialiased min-h-screen flex items-center justify-center p-3 sm:p-6 lg:p-8 selection:bg-coffee-300 selection:text-coffee-900">

    <!-- Khung Ứng Dụng Chính (Bố cục 2 cột trên màn hình lớn) -->
    <main id="main-card" class="w-full max-w-5xl bg-coffee-50 rounded-3xl shadow-warm overflow-hidden border border-coffee-200/70 grid grid-cols-1 lg:grid-cols-12 transition-all duration-500">

        <!-- CỘT TRÁI: Không gian nghệ thuật & Thương hiệu (5 cột trên desktop) -->
        <div class="lg:col-span-5 relative bg-coffee-800 text-coffee-50 p-8 sm:p-10 lg:p-12 flex flex-col justify-between overflow-hidden min-h-[280px] lg:min-h-[640px]">

            <!-- Ảnh nền không gian quán cà phê chất lượng cao có fallback -->
            <img
                src="https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&w=1000&q=80"
                onerror="this.src='https://placehold.co/800x1000/3D210B/EADBC8?text=Moc+Ca+Phe'"
                alt="Không gian Mộc Cà Phê"
                class="absolute inset-0 w-full h-full object-cover opacity-35 mix-blend-luminosity scale-105 transition-transform duration-1000 hover:scale-100"
            />

            <!-- Lớp phủ Gradient ấm áp & Họa tiết SVG tinh tế -->
            <div class="absolute inset-0 bg-gradient-to-t from-coffee-900 via-coffee-800/85 to-coffee-700/70"></div>

            <!-- Đồ họa SVG trang trí vòng tròn hạt cà phê & hơi ấm -->
            <svg class="absolute -right-16 -top-16 w-64 h-64 text-gold-400/10 pointer-events-none" viewBox="0 0 200 200" fill="currentColor">
                <circle cx="100" cy="100" r="80" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="6 6"/>
                <circle cx="100" cy="100" r="55" fill="none" stroke="currentColor" stroke-width="1"/>
            </svg>

            <!-- Phần trên cột trái: Huy hiệu hệ thống & Đồng hồ thời gian thực -->
            <div class="relative z-10 flex items-center justify-between">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-coffee-900/60 text-coffee-200 border border-coffee-400/30 backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    POS v2.4 • Quầy 01
                </span>
                <div id="live-clock" class="text-xs font-mono text-coffee-200/90 bg-coffee-900/40 px-2.5 py-1 rounded-lg">
                    --:--
                </div>
            </div>

            <!-- Phần giữa cột trái: Nghệ thuật Cà phê SVG -->
            <div class="relative z-10 my-6 lg:my-0 flex flex-col items-start">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gold-400 to-coffee-400 p-0.5 shadow-lg mb-5">
                    <div class="w-full h-full bg-coffee-900 rounded-[14px] flex items-center justify-center text-gold-400">
                        <!-- SVG Biểu tượng Ly Cà Phê bốc khói -->
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
                            <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
                            <line x1="6" y1="2" x2="6" y2="4" />
                            <line x1="10" y1="2" x2="10" y2="4" />
                            <line x1="14" y1="2" x2="14" y2="4" />
                        </svg>
                    </div>
                </div>

                <h1 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-coffee-50 leading-tight">
                    BDD Cà Phê
                </h1>
                <p class="text-gold-400 font-medium text-sm sm:text-base tracking-wide uppercase mt-1">
                    Hệ Thống Quản Lý POS
                </p>

                <div class="w-12 h-1 bg-gold-500 rounded-full my-4"></div>

                <p class="text-coffee-200/90 text-sm sm:text-base italic font-light leading-relaxed">
                    “Mỗi tách cà phê trao đi là một câu chuyện ấm áp được kể bằng sự tận tâm và hương vị nguyên bản.”
                </p>
            </div>

            <!-- Phần dưới cột trái: Thông tin quán -->
            <div class="relative z-10 pt-4 border-t border-coffee-400/20 flex items-center justify-between text-xs text-coffee-300">
                <span>SmartCafe</span>
                <span>Ca làm việc tiêu chuẩn</span>
            </div>
        </div>

        <div class="lg:col-span-7 p-6 sm:p-10 lg:p-12 flex flex-col justify-center bg-coffee-50 relative">
            <div class="max-w-md w-full mx-auto space-y-6">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-coffee-900 tracking-tight">Chào mừng trở lại!</h2>
                    <p class="text-coffee-500 text-sm mt-1.5">Đăng nhập với tài khoản được cấp: Admin, Thu ngân hoặc Pha chế.</p>
                </div>
                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 text-red-700 p-3 text-sm" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <form id="password-form" method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-coffee-800 mb-1.5">Email đăng nhập</label>
                        <input type="email" id="email" name="email" autocomplete="username" value="{{ old('email') }}" required
                            placeholder="Nhập email..." class="w-full px-4 py-3 bg-white border border-coffee-200 rounded-xl text-coffee-900 placeholder-coffee-300 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/50" />
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-coffee-800 mb-1.5">Mật khẩu</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" autocomplete="current-password" required
                                placeholder="••••••••" class="w-full pl-4 pr-20 py-3 bg-white border border-coffee-200 rounded-xl text-coffee-900 placeholder-coffee-300 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/50" />
                            <button type="button" id="toggle-password" onclick="togglePasswordVisibility()" class="absolute right-3 top-3 text-xs text-coffee-700">Hiện</button>
                        </div>
                    </div>
                    <label class="inline-flex items-center gap-2 text-sm text-coffee-700">
                        <input type="checkbox" name="remember" value="1" class="accent-coffee-700"> Ghi nhớ đăng nhập
                    </label>
                    <button type="submit" class="w-full py-3.5 px-6 bg-gradient-to-r from-coffee-700 to-coffee-800 hover:from-coffee-800 hover:to-coffee-900 text-coffee-50 font-semibold rounded-xl shadow-md">Đăng nhập</button>
                </form>
                <p class="text-xs text-coffee-500">Quên mật khẩu? Liên hệ Admin để được đặt lại. Admin có thể đặt lại từ terminal trên máy chủ.</p>
            </div>
        </div>
    </main>
</body>
</html>
