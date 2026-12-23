@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
    <!-- Welcome Banner -->
    <div class="hero-banner mb-6 animate-fade-up">
        <h1>Halo, {{ $user->name }}! 👋</h1>
        <p>Selamat datang di ruang konseling digital. Ajukan permintaan dan pantau jawaban guru BK secara real time.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success animate-fade-in mb-6">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6 animate-fade-up">
        <!-- New Counseling Form -->
        <div class="glass-card p-6 lg:p-8">
            <div class="section-header mb-5">
                <div class="section-icon">
                    <i class="fas fa-plus"></i>
                </div>
                <h3>Ajukan Konseling Baru</h3>
            </div>

            <form action="{{ route('counseling.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="form-group">
                    <label for="topic" class="form-label">Topik Konseling</label>
                    <input type="text" id="topic" name="topic" value="{{ old('topic') }}" 
                           placeholder="Contoh: Masalah belajar, pertemanan, keluarga" required class="form-input">
                </div>
                <div class="form-group">
                    <label for="description" class="form-label">Deskripsi Masalah</label>
                    <textarea id="description" name="description" placeholder="Ceritakan masalah yang Anda alami secara singkat..." required class="form-textarea">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-paper-plane"></i> Kirim Permintaan
                </button>
            </form>
            @error('topic')<div class="alert alert-error mt-4">{{ $message }}</div>@enderror
            @error('description')<div class="alert alert-error mt-4">{{ $message }}</div>@enderror
        </div>

        <!-- Request Status -->
        <div class="glass-card p-6 lg:p-8">
            <div class="section-header mb-5">
                <div class="section-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h3>Status Permintaan</h3>
                    <span class="text-xs text-primary-400">Lihat perkembangan terakhir dari setiap permintaan konseling Anda</span>
                </div>
            </div>

            <div class="space-y-4">
                @forelse($requests as $request)
                    <div class="glass-card-soft p-4">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <h4 class="font-bold text-sm text-dark m-0">{{ $request->topic }}</h4>
                            <span class="badge badge-{{ $request->status }} shrink-0">{{ ucfirst($request->status) }}</span>
                        </div>
                        <p class="text-xs text-primary-400 mb-2">Dikirim: {{ $request->created_at->translatedFormat('d F Y H:i') }}</p>
                        <p class="text-sm text-dark-soft leading-relaxed">{{ \Illuminate\Support\Str::limit($request->description, 120) }}</p>
                        @if($request->status === 'answered')
                            <div class="reply-box mt-3">
                                <strong><i class="fas fa-reply"></i> Balasan BK:</strong>
                                <p>{{ $request->counselor_reply }}</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="glass-card-soft p-8 text-center">
                        <i class="fas fa-inbox text-3xl text-primary-300 mb-3 block"></i>
                        <p class="text-sm text-primary-400">Belum ada permintaan. Mulai kirim konseling untuk menerima dukungan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection