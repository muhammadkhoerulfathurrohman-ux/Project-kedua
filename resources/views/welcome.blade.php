@extends('layouts.app')

@section('title', 'BK Profesional | Bimbingan Konseling Sekolah')

@section('content')
    <!-- Hero Banner -->
    <div class="hero-banner mb-8">
        <h1>Platform bimbingan konseling sekolah yang responsif dan profesional.</h1>
        <p>Perkuat layanan BK dengan sistem digital untuk siswa, guru BK, dan admin sekolah yang modern, aman, dan kompetitif.</p>
        <div class="flex flex-wrap gap-3 mt-6 relative z-10">
            <a href="{{ route('login') }}" class="btn-primary bg-white !text-primary-500 shadow-none hover:!text-primary-600">
                <i class="fas fa-right-to-bracket"></i> Masuk
            </a>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full font-bold text-sm text-white bg-white/15 border border-white/30 hover:bg-white/25 transition-all duration-300">
                <i class="fas fa-user-plus"></i> Daftar Siswa
            </a>
        </div>
    </div>

    <!-- Feature Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6 mb-8">
        <div class="feature-card animate-fade-up">
            <div class="feature-icon"><i class="fas fa-clipboard-list"></i></div>
            <h3>Pemrosesan Konseling Terstruktur</h3>
            <p>Setiap permintaan disimpan dalam riwayat yang jelas agar proses bantuan menjadi transparan dan mudah dilaporkan.</p>
        </div>
        <div class="feature-card animate-fade-up" style="animation-delay: 0.1s;">
            <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
            <h3>Tampilan Dashboard Modern</h3>
            <p>Dashboard role-based membuat siswa, guru BK, dan admin mendapatkan akses yang relevan untuk kebutuhan mereka.</p>
        </div>
        <div class="feature-card animate-fade-up" style="animation-delay: 0.2s;">
            <div class="feature-icon"><i class="fas fa-trophy"></i></div>
            <h3>Produk Siap Lomba</h3>
            <p>Desain profesional dan fitur lengkap menjadikan aplikasi ini unggul untuk presentasi lomba sekolah.</p>
        </div>
    </div>

    <!-- Detail Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6 mb-8">
        <div class="glass-card p-6 lg:p-8">
            <h3 class="text-lg font-bold text-dark mb-4">
                <i class="fas fa-star text-primary-500 mr-2"></i> Keunggulan Aplikasi
            </h3>
            <ul class="space-y-3">
                <li class="flex items-start gap-3 text-sm text-dark-soft">
                    <i class="fas fa-check-circle text-emerald-500 mt-0.5 shrink-0"></i>
                    <span>Pengajuan konseling siswa dengan topik dan deskripsi lengkap.</span>
                </li>
                <li class="flex items-start gap-3 text-sm text-dark-soft">
                    <i class="fas fa-check-circle text-emerald-500 mt-0.5 shrink-0"></i>
                    <span>Notifikasi email otomatis untuk guru BK dan siswa.</span>
                </li>
                <li class="flex items-start gap-3 text-sm text-dark-soft">
                    <i class="fas fa-check-circle text-emerald-500 mt-0.5 shrink-0"></i>
                    <span>Manajemen peran admin, guru BK, dan siswa.</span>
                </li>
                <li class="flex items-start gap-3 text-sm text-dark-soft">
                    <i class="fas fa-check-circle text-emerald-500 mt-0.5 shrink-0"></i>
                    <span>Laporan grafik sederhana untuk evaluasi manajemen konseling.</span>
                </li>
            </ul>
        </div>

        <div class="glass-card p-6 lg:p-8">
            <h3 class="text-lg font-bold text-dark mb-4">
                <i class="fas fa-arrow-right-arrow-left text-primary-500 mr-2"></i> Alur Penggunaan
            </h3>
            <ul class="space-y-3">
                <li class="flex items-start gap-3 text-sm text-dark-soft">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold shrink-0 mt-0.5">1</span>
                    <span>Siswa mendaftar dan mengajukan permintaan konseling.</span>
                </li>
                <li class="flex items-start gap-3 text-sm text-dark-soft">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold shrink-0 mt-0.5">2</span>
                    <span>Guru BK melihat permintaan, memberi balasan, dan memperbarui status.</span>
                </li>
                <li class="flex items-start gap-3 text-sm text-dark-soft">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold shrink-0 mt-0.5">3</span>
                    <span>Admin memantau data dan mengelola peran pengguna.</span>
                </li>
                <li class="flex items-start gap-3 text-sm text-dark-soft">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold shrink-0 mt-0.5">4</span>
                    <span>Semua komunikasi tersimpan dalam dashboard untuk bukti dan laporan.</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="glass-card p-8 lg:p-10 text-center">
        <div class="max-w-lg mx-auto">
            <h2 class="text-2xl lg:text-3xl font-extrabold text-dark mb-3">Kenapa Pilih BK Profesional?</h2>
            <p class="text-sm text-primary-400 leading-relaxed mb-6">Aplikasi ini dirancang untuk kebutuhan bimbingan konseling di sekolah, dengan fokus pada privasi, efisiensi, dan kemudahan penggunaan bagi semua pihak.</p>
            <a href="{{ route('register') }}" class="btn-primary">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </a>
        </div>
    </div>
@endsection