@extends('layouts.app')

@section('title', 'Konseling Saya')

@section('content')
    <!-- Header -->
    <div class="glass-card p-6 lg:p-8 mb-6 animate-fade-up">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 lg:w-16 lg:h-16 rounded-2xl flex items-center justify-center text-white text-xl lg:text-2xl font-bold shrink-0" style="background: linear-gradient(135deg, #6a2be2, #8b5cf6);">
                <i class="fas fa-comments"></i>
            </div>
            <div>
                <h2 class="text-xl lg:text-2xl font-extrabold text-dark">Pengajuan Konseling</h2>
                <p class="text-sm text-primary-400 mt-0.5">Kirim permintaan untuk mendapatkan bantuan dari guru BK. Semua komunikasi tersimpan dengan aman.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success animate-fade-in mb-6">{{ session('success') }}</div>
    @endif

    <!-- New Request Form -->
    <div class="glass-card p-6 lg:p-8 max-w-2xl mx-auto mb-6 animate-fade-up">
        <div class="section-header mb-5">
            <div class="section-icon">
                <i class="fas fa-pen"></i>
            </div>
            <h3>Buat Permintaan Baru</h3>
        </div>

        <form action="{{ route('counseling.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="form-group">
                <label for="topic" class="form-label">
                    <i class="fas fa-tag mr-2 text-primary-400"></i> Topik
                </label>
                <input type="text" id="topic" name="topic" value="{{ old('topic') }}" 
                       placeholder="Contoh: Kesulitan belajar, masalah pribadi, karir" required class="form-input">
            </div>
            <div class="form-group">
                <label for="description" class="form-label">
                    <i class="fas fa-align-left mr-2 text-primary-400"></i> Cerita singkat tentang masalah Anda
                </label>
                <textarea id="description" name="description" placeholder="Jelaskan masalah yang Anda hadapi dengan jujur dan terbuka..." required class="form-textarea">{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="btn-primary">
                <i class="fas fa-paper-plane"></i> Kirim Permintaan
            </button>
        </form>
    </div>

    <!-- History -->
    <div class="glass-card p-6 lg:p-8 animate-fade-up">
        <div class="section-header mb-5">
            <div class="section-icon">
                <i class="fas fa-clock-rotate-left"></i>
            </div>
            <div>
                <h3>Riwayat Konseling</h3>
                <span class="text-xs text-primary-400">Semua permintaan yang pernah Anda kirim</span>
            </div>
        </div>

        @if($requests->isEmpty())
            <div class="glass-card-soft p-8 text-center">
                <i class="fas fa-inbox text-3xl text-primary-300 mb-3 block"></i>
                <p class="text-sm text-primary-400">Anda belum mengirim permintaan konseling. Silakan ajukan bila membutuhkan dukungan.</p>
            </div>
        @else
            <div class="overflow-x-auto rounded-2xl border border-primary-100/60">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-primary-50/80">
                            <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Topik</th>
                            <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Status</th>
                            <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Dikirim</th>
                            <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Balasan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-primary-100/40">
                        @foreach($requests as $request)
                            <tr class="hover:bg-primary-50/30 transition-colors">
                                <td class="px-5 py-4 font-semibold text-dark">{{ $request->topic }}</td>
                                <td class="px-5 py-4"><span class="badge badge-{{ $request->status }}">{{ ucfirst($request->status) }}</span></td>
                                <td class="px-5 py-4 text-primary-400 text-xs">{{ $request->created_at->translatedFormat('d F Y') }}</td>
                                <td class="px-5 py-4 text-dark-soft text-xs max-w-[200px] truncate">
                                    {{ $request->status === 'answered' ? \Illuminate\Support\Str::limit($request->counselor_reply, 80) : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection