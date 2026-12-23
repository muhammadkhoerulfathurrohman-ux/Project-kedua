@extends('layouts.app')

@section('title', 'Panel Guru BK')

@section('content')
    <!-- Header -->
    <div class="glass-card p-6 lg:p-8 mb-6 animate-fade-up">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 lg:w-16 lg:h-16 rounded-2xl flex items-center justify-center text-white text-xl lg:text-2xl font-bold shrink-0" style="background: linear-gradient(135deg, #6a2be2, #8b5cf6);">
                <i class="fas fa-chalkboard-user"></i>
            </div>
            <div>
                <h2 class="text-xl lg:text-2xl font-extrabold text-dark">Manajemen Konseling</h2>
                <p class="text-sm text-primary-400 mt-0.5">Pastikan setiap permintaan siswa ditangani secara profesional dan tepat waktu</p>
            </div>
        </div>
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
                    <span class="text-xs text-primary-400">Menunggu tanggapan Anda</span>
                </div>
            </div>

            @if($pending->isEmpty())
                <div class="glass-card-soft p-8 text-center">
                    <i class="fas fa-check-circle text-3xl text-emerald-400 mb-3 block"></i>
                    <p class="text-sm text-primary-400">Tidak ada permintaan baru. Ajak siswa untuk menggunakan layanan ini jika mereka butuh dukungan.</p>
                </div>
            @else
                @foreach($pending as $request)
                    <div class="glass-card-soft p-4 mb-4">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <div class="min-w-0 flex-1">
                                <h4 class="font-bold text-sm text-dark m-0">{{ $request->topic }}</h4>
                                <p class="text-xs text-primary-400 mt-1">
                                    <i class="fas fa-user-graduate mr-1"></i> Siswa: {{ $request->student->name }} &bull; {{ $request->created_at->translatedFormat('d F Y H:i') }}
                                </p>
                            </div>
                            <span class="badge badge-pending shrink-0">Pending</span>
                        </div>
                        <p class="text-sm text-dark-soft leading-relaxed mt-2">{{ \Illuminate\Support\Str::limit($request->description, 180) }}</p>
                        
                        <form action="{{ route('counseling.reply', $request->id) }}" method="POST" class="mt-4 space-y-3">
                            @csrf
                            <div class="form-group">
                                <label for="reply-{{ $request->id }}" class="form-label text-xs">
                                    <i class="fas fa-reply mr-1"></i> Balasan
                                </label>
                                <textarea id="reply-{{ $request->id }}" name="reply" placeholder="Tulis tanggapan profesional Anda..." required class="form-textarea min-h-[100px]">{{ old('reply') }}</textarea>
                            </div>
                            <button type="submit" class="btn-primary text-sm">
                                <i class="fas fa-paper-plane"></i> Simpan Balasan
                            </button>
                        </form>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Answered Requests -->
        <div class="glass-card p-6 lg:p-8">
            <div class="section-header mb-5">
                <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 shrink-0">
                    <i class="fas fa-check-double"></i>
                </div>
                <div>
                    <h3>Permintaan Terjawab</h3>
                    <span class="text-xs text-primary-400">Konseling yang sudah selesai</span>
                </div>
            </div>

            @if($answered->isEmpty())
                <div class="glass-card-soft p-8 text-center">
                    <i class="fas fa-inbox text-3xl text-primary-300 mb-3 block"></i>
                    <p class="text-sm text-primary-400">Belum ada permintaan yang selesai. Balas permintaan pending untuk membuat data laporan.</p>
                </div>
            @else
                @foreach($answered as $request)
                    <div class="glass-card-soft p-4 mb-4">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <h4 class="font-bold text-sm text-dark m-0">{{ $request->topic }}</h4>
                            <span class="badge badge-answered shrink-0">Terjawab</span>
                        </div>
                        <p class="text-xs text-primary-400">
                            <i class="fas fa-user-graduate mr-1"></i> {{ $request->student->name }} &bull; {{ $request->created_at->translatedFormat('d F Y') }}
                        </p>
                        <p class="text-sm text-dark-soft leading-relaxed mt-2">{{ \Illuminate\Support\Str::limit($request->description, 120) }}</p>
                        <div class="reply-box mt-3">
                            <strong><i class="fas fa-reply"></i> Balasan:</strong>
                            <p>{{ \Illuminate\Support\Str::limit($request->counselor_reply, 150) }}</p>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection