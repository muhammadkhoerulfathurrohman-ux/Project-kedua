@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <!-- Welcome Banner -->
    <div class="hero-banner mb-6 animate-fade-up">
        <h1>Halo, {{ $user->name }}! 👋</h1>
        <p>Kelola pengguna, pantau statistik, dan lihat ringkasan aktivitas platform BK.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 lg:gap-5 mb-6 animate-fade-up">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
            <div class="stat-value">{{ $stats['students'] }}</div>
            <div class="stat-label">Jumlah Siswa</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-chalkboard-user"></i></div>
            <div class="stat-value">{{ $stats['counselors'] }}</div>
            <div class="stat-label">Jumlah Guru BK</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-message"></i></div>
            <div class="stat-value">{{ $stats['requests'] }}</div>
            <div class="stat-label">Total Permintaan</div>
        </div>
    </div>

    <!-- Recent Requests -->
    <div class="glass-card p-6 lg:p-8 animate-fade-up">
        <div class="section-header mb-5">
            <div class="section-icon">
                <i class="fas fa-list"></i>
            </div>
            <div>
                <h3>Permintaan Konseling Terbaru</h3>
                <span class="text-xs text-primary-400">Seluruh aktivitas konseling di platform</span>
            </div>
        </div>

        @if(count($recent) > 0)
            <div class="overflow-x-auto rounded-2xl border border-primary-100/60">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-primary-50/80">
                            <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Topik</th>
                            <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Pengirim</th>
                            <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Status</th>
                            <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-primary-100/40">
                        @foreach($recent as $request)
                            <tr class="hover:bg-primary-50/30 transition-colors">
                                <td class="px-5 py-4 font-semibold text-dark">{{ $request->topic }}</td>
                                <td class="px-5 py-4 text-dark-soft">{{ $request->student->name }}</td>
                                <td class="px-5 py-4"><span class="badge badge-{{ $request->status }}">{{ ucfirst($request->status) }}</span></td>
                                <td class="px-5 py-4 text-primary-400 text-xs">{{ $request->created_at->translatedFormat('d F Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="glass-card-soft p-8 text-center">
                <i class="fas fa-inbox text-3xl text-primary-300 mb-3 block"></i>
                <p class="text-sm text-primary-400">Belum ada permintaan konseling.</p>
            </div>
        @endif
    </div>
@endsection