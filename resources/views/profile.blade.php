@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <!-- Header -->
    <div class="glass-card p-6 lg:p-8 mb-6 animate-fade-up">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 lg:w-16 lg:h-16 rounded-2xl flex items-center justify-center text-white text-xl lg:text-2xl font-bold shrink-0" style="background: linear-gradient(135deg, #6a2be2, #8b5cf6);">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <h2 class="text-xl lg:text-2xl font-extrabold text-dark">Profil Pengguna</h2>
                <p class="text-sm text-primary-400 mt-0.5">Perbarui informasi akun Anda untuk memastikan data sekolah akurat</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success animate-fade-in mb-6">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Form Card -->
    <div class="glass-card p-6 lg:p-8 max-w-2xl mx-auto animate-fade-up" style="animation-delay: 0.1s;">
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name_display" class="form-label">
                    <i class="fas fa-id-card mr-2 text-primary-400"></i> Nama Lengkap
                </label>
                <input id="name_display" type="text" value="{{ $user->name }}" disabled class="form-input bg-primary-50/50 cursor-not-allowed">
                <span class="text-xs text-primary-400 mt-1">Hubungi admin untuk mengubah nama</span>
            </div>

            <div class="form-group">
                <label for="username_display" class="form-label">
                    <i class="fas fa-user mr-2 text-primary-400"></i> Username
                </label>
                <input id="username_display" type="text" value="{{ $user->username }}" disabled class="form-input bg-primary-50/50 cursor-not-allowed">
                <span class="text-xs text-primary-400 mt-1">Username tidak dapat diubah</span>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope mr-2 text-primary-400"></i> Email
                </label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required placeholder="Masukkan email baru" class="form-input">
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-floppy-disk"></i> Simpan Perubahan
                </button>
                <a href="{{ route('dashboard') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
@endsection