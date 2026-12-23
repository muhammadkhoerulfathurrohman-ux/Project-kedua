<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bimbingan Konseling')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite('resources/css/app.css')
    <style>
        /* Micro-interactions & glass effects */
        .nav-link-active { @apply bg-primary-50 text-primary-600; }
        .gradient-text {
            background: linear-gradient(135deg, #6a2be2, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .glow-sm { box-shadow: 0 0 20px rgba(106, 43, 226, 0.08); }
        .glow-md { box-shadow: 0 0 30px rgba(106, 43, 226, 0.12); }
        
        /* Smooth scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d4c4ff; border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: #b8a9ff; }

        /* Dot loader animation */
        .dot-loader span {
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: bounceDot 1.2s ease-in-out infinite;
        }
        .dot-loader span:nth-child(2) { animation-delay: 0.15s; }
        .dot-loader span:nth-child(3) { animation-delay: 0.3s; }
    </style>
</head>
<body class="min-h-screen">
    <div class="min-h-screen flex flex-col">
        <!-- Header / Navbar -->
        <header class="sticky top-0 z-50 bg-white/92 backdrop-blur-md border-b border-primary-200/50 shadow-sm transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 lg:h-20">
                    <!-- Brand -->
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 lg:w-11 lg:h-11 rounded-2xl flex items-center justify-center text-white text-base lg:text-lg font-bold transition-all duration-300 group-hover:scale-105" style="background: linear-gradient(135deg, #6a2be2, #8b5cf6); box-shadow: 0 4px 12px rgba(106, 43, 226, 0.25);">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="flex flex-col leading-tight">
                            <span class="font-extrabold text-base lg:text-lg text-dark">BK Profesional</span>
                            <span class="text-[0.7rem] font-medium text-primary-400 tracking-wide">Platform bimbingan konseling</span>
                        </div>
                    </a>

                    <!-- Desktop Nav -->
                    <nav class="hidden md:flex items-center gap-1">
                        @auth
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 hover:text-primary-600 transition-all duration-200">
                                <i class="fas fa-th-large text-xs opacity-70"></i> Dashboard
                            </a>
                            <a href="{{ route('profile.show') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 hover:text-primary-600 transition-all duration-200">
                                <i class="fas fa-user text-xs opacity-70"></i> Profil
                            </a>
                            @if(auth()->user()->role !== 'admin')
                                <a href="{{ route('counseling.index') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 hover:text-primary-600 transition-all duration-200">
                                    <i class="fas fa-comments text-xs opacity-70"></i> Konseling
                                </a>
                            @endif
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 hover:text-primary-600 transition-all duration-200">
                                    <i class="fas fa-users-gear text-xs opacity-70"></i> Pengguna
                                </a>
                            @endif
                            <div class="w-px h-6 bg-primary-200/60 mx-2"></div>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-red-500 bg-red-50/50 hover:bg-red-100 transition-all duration-200">
                                    <i class="fas fa-right-from-bracket text-xs"></i> Keluar
                                </button>
                            </form>
                        @else
                            <a href="{{ route('home') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 hover:text-primary-600 transition-all duration-200">Beranda</a>
                            <a href="{{ route('login') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 hover:text-primary-600 transition-all duration-200">Masuk</a>
                            <a href="{{ route('register') }}" class="btn-primary px-5 py-2.5 text-sm">
                                <i class="fas fa-user-plus"></i> Daftar
                            </a>
                        @endauth
                    </nav>

                    <!-- Mobile Menu Toggle -->
                    <button id="mobile-menu-btn" class="md:hidden flex items-center justify-center w-10 h-10 rounded-xl text-dark-soft hover:bg-primary-50 transition-all duration-200">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu (hidden by default) -->
            <div id="mobile-menu" class="hidden md:hidden border-t border-primary-100/60 bg-white/98 backdrop-blur-md">
                <div class="px-4 py-3 space-y-1">
                    @auth
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 transition-all">
                            <i class="fas fa-th-large w-5 text-center text-primary-400"></i> Dashboard
                        </a>
                        <a href="{{ route('profile.show') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 transition-all">
                            <i class="fas fa-user w-5 text-center text-primary-400"></i> Profil
                        </a>
                        @if(auth()->user()->role !== 'admin')
                            <a href="{{ route('counseling.index') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 transition-all">
                                <i class="fas fa-comments w-5 text-center text-primary-400"></i> Konseling
                            </a>
                        @endif
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 transition-all">
                                <i class="fas fa-users-gear w-5 text-center text-primary-400"></i> Pengguna
                            </a>
                        @endif
                        <hr class="border-primary-100/60 my-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-3 w-full px-3 py-3 rounded-xl text-sm font-semibold text-red-500 hover:bg-red-50 transition-all">
                                <i class="fas fa-right-from-bracket w-5 text-center"></i> Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 transition-all">
                            <i class="fas fa-home w-5 text-center text-primary-400"></i> Beranda
                        </a>
                        <a href="{{ route('login') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-dark-soft hover:bg-primary-50 transition-all">
                            <i class="fas fa-right-to-bracket w-5 text-center text-primary-400"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-white transition-all" style="background: linear-gradient(135deg, #6a2be2, #8b5cf6);">
                            <i class="fas fa-user-plus w-5 text-center"></i> Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8 w-full animate-fade-up">
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-primary-100/60 bg-white/50 backdrop-blur-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 lg:py-5">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs sm:text-sm text-primary-400">
                    <div class="flex items-center gap-2">
                        <span class="text-red-400"><i class="fas fa-heart"></i></span>
                        <span>BK Profesional &mdash; Aplikasi bimbingan konseling sekolah</span>
                    </div>
                    <span>&copy; {{ date('Y') }} BK Profesional</span>
                </div>
            </div>
        </footer>
    </div>

    <!-- Mobile Menu Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (btn && menu) {
                btn.addEventListener('click', function() {
                    menu.classList.toggle('hidden');
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-bars');
                        icon.classList.toggle('fa-xmark');
                    }
                });
            }
        });
    </script>
</body>
</html>