@extends('layouts.app')

@section('title', 'Dashboard Guru BK')

@section('content')
    <!-- Welcome Banner -->
    <div class="hero-banner mb-6 animate-fade-up">
        <h1>Selamat datang, {{ $user->name }}! 👋</h1>
        <p>Kelola permintaan konseling siswa dan bantu mereka menemukan solusi yang tepat.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success animate-fade-in mb-6">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6 animate-fade-up">
        <!-- Pending Requests -->
        <div class="glass-card p-6 lg:p-8">
            <div class="section-header mb-5">
                <div class="w-11 h-11 bg-amber-100 rounded-xl flex items-center justify-center text-amber-600 shrink-0">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h3>Permintaan Pending</h3>
                    <span class="text-xs text-primary-400">Menunggu balasan Anda</span>
                </div>
            </div>

            @forelse($pending as $request)
                <div class="glass-card-soft p-4 mb-4">
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <div class="min-w-0 flex-1">
                            <h4 class="font-bold text-sm text-dark m-0">{{ $request->topic }}</h4>
                            <p class="text-xs text-primary-400 mt-1">
                                <i class="fas fa-user-graduate mr-1"></i> Siswa: {{ $request->student->name }} ({{ $request->student->username }})
                            </p>
                        </div>
                        <span class="badge badge-pending shrink-0">Pending</span>
                    </div>
                    <p class="text-sm text-dark-soft leading-relaxed mt-2">{{ $request->description }}</p>
                    
                    <form action="{{ route('counseling.reply', $request->id) }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <div class="form-group">
                            <label for="reply-{{ $request->id }}" class="form-label text-xs">
                                <i class="fas fa-reply mr-1"></i> Balasan
                            </label>
                            <textarea id="reply-{{ $request->id }}" name="reply" placeholder="Tulis balasan Anda untuk siswa ini..." required class="form-textarea min-h-[100px]">{{ old('reply') }}</textarea>
                        </div>
                        <button type="submit" class="btn-primary text-sm">
                            <i class="fas fa-paper-plane"></i> Kirim Balasan
                        </button>
                    </form>
                </div>
            @empty
                <div class="glass-card-soft p-8 text-center">
                    <i class="fas fa-check-circle text-3xl text-emerald-400 mb-3 block"></i>
                    <p class="text-sm text-primary-400">Tidak ada permintaan baru. Semua telah dijawab!</p>
                </div>
            @endforelse
        </div>

        <!-- Answered Requests -->
        <div class="glass-card p-6 lg:p-8">
            <div class="section-header mb-5">
                <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 shrink-0">
                    <i class="fas fa-check-double"></i>
                </div>
                <div>
                    <h3>Riwayat Terjawab</h3>
                    <span class="text-xs text-primary-400">Permintaan yang sudah selesai</span>
                </div>
            </div>

            @forelse($answered as $request)
                <div class="glass-card-soft p-4 mb-4">
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <h4 class="font-bold text-sm text-dark m-0">{{ $request->topic }}</h4>
                        <span class="badge badge-answered shrink-0">Terjawab</span>
                    </div>
                    <p class="text-xs text-primary-400">
                        <i class="fas fa-user-graduate mr-1"></i> {{ $request->student->name }} &bull; {{ $request->created_at->translatedFormat('d F Y') }}
                    </p>
                    <p class="text-sm text-dark-soft leading-relaxed mt-2">{{ \Illuminate\Support\Str::limit($request->description, 100) }}</p>
                    <div class="reply-box mt-3">
                        <strong><i class="fas fa-reply"></i> Balasan Anda:</strong>
                        <p>{{ \Illuminate\Support\Str::limit($request->counselor_reply, 150) }}</p>
                    </div>
                </div>
            @empty
                <div class="glass-card-soft p-8 text-center">
                    <i class="fas fa-inbox text-3xl text-primary-300 mb-3 block"></i>
                    <p class="text-sm text-primary-400">Belum ada permintaan yang selesai. Balas permintaan pending untuk membuat data laporan.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection