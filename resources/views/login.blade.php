@extends('layouts.app')

@section('title', 'Masuk - BK Profesional')

@section('content')
    <div class="min-h-[70vh] flex items-center justify-center py-6">
        <div class="w-full max-w-md animate-fade-up">
            <div class="glass-card p-8 lg:p-10">
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-primary-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-right-to-bracket text-2xl text-primary-500"></i>
                    </div>
                    <h2 class="text-2xl font-extrabold text-dark mb-1">Masuk ke Akun Anda</h2>
                    <p class="text-sm text-primary-400">Gunakan username dan password untuk melanjutkan</p>
                </div>

                <!-- Alerts -->
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                    </div>
                @endif
                @if($errors->has('login'))
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle mr-2"></i> {{ $errors->first('login') }}
                    </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                    @csrf
                    <div class="form-group">
                        <label for="username" class="form-label">
                            <i class="fas fa-user mr-2 text-primary-400"></i> Username
                        </label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" 
                               placeholder="Masukkan username" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock mr-2 text-primary-400"></i> Password
                        </label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required class="form-input">
                    </div>
                    <button type="submit" class="btn-primary w-full justify-center py-3.5 mt-2">
                        <i class="fas fa-right-to-bracket"></i> Masuk
                    </button>
                </form>

                <!-- Divider & Register Link -->
                <div class="mt-8 pt-6 border-t border-primary-100/80 text-center">
                    <p class="text-sm text-primary-400">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="font-bold text-primary-600 hover:text-primary-700 transition-colors ml-1">
                            Daftar sekarang
                        </a>
                    </p>
                </div>
            </div>

            <!-- Decorative element -->
            <div class="text-center mt-6">
                <p class="text-xs text-primary-300">
                    <i class="fas fa-shield-halved mr-1"></i> Aman & Terpercaya
                </p>
            </div>
        </div>
    </div>
@endsection