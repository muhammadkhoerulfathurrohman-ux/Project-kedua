@extends('layouts.app')

@section('title', 'Daftar - BK Profesional')

@section('content')
    <div class="min-h-[70vh] flex items-center justify-center py-6">
        <div class="w-full max-w-lg animate-fade-up">
            <div class="glass-card p-8 lg:p-10">
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-primary-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-plus text-2xl text-primary-500"></i>
                    </div>
                    <h2 class="text-2xl font-extrabold text-dark mb-1">Buat Akun Siswa Baru</h2>
                    <p class="text-sm text-primary-400">Daftarkan akun Anda untuk mulai menggunakan layanan bimbingan konseling</p>
                </div>

                <!-- Alerts -->
                @if($errors->any())
                    <div class="alert alert-error mb-6">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        @foreach($errors->all() as $err)
                            {{ $err }}<br>
                        @endforeach
                    </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
                    @csrf
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="fas fa-id-card mr-2 text-primary-400"></i> Nama Lengkap
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" 
                               placeholder="Masukkan nama lengkap" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="username" class="form-label">
                            <i class="fas fa-user mr-2 text-primary-400"></i> Username
                        </label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" 
                               placeholder="Pilih username" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope mr-2 text-primary-400"></i> Email
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" 
                               placeholder="Masukkan alamat email" required class="form-input">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="form-group">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock mr-2 text-primary-400"></i> Password
                            </label>
                            <input type="password" id="password" name="password" placeholder="Buat password" required class="form-input">
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">
                                <i class="fas fa-lock mr-2 text-primary-400"></i> Konfirmasi Password
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required class="form-input">
                        </div>
                    </div>
                    <button type="submit" class="btn-primary w-full justify-center py-3.5 mt-2">
                        <i class="fas fa-user-plus"></i> Daftar Akun
                    </button>
                </form>

                <!-- Divider & Login Link -->
                <div class="mt-8 pt-6 border-t border-primary-100/80 text-center">
                    <p class="text-sm text-primary-400">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="font-bold text-primary-600 hover:text-primary-700 transition-colors ml-1">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection