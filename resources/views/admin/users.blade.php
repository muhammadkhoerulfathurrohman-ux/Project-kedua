@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <!-- Header -->
    <div class="glass-card p-6 lg:p-8 mb-6 animate-fade-up">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 lg:w-16 lg:h-16 rounded-2xl flex items-center justify-center text-white text-xl lg:text-2xl font-bold shrink-0" style="background: linear-gradient(135deg, #6a2be2, #8b5cf6);">
                <i class="fas fa-users-gear"></i>
            </div>
            <div>
                <h2 class="text-xl lg:text-2xl font-extrabold text-dark">Manajemen Pengguna</h2>
                <p class="text-sm text-primary-400 mt-0.5">Ubah peran pengguna untuk mendukung operasional bimbingan konseling di sekolah</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success animate-fade-in mb-6">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Users Table -->
    <div class="glass-card p-6 lg:p-8 animate-fade-up">
        <div class="overflow-x-auto rounded-2xl border border-primary-100/60">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-primary-50/80">
                        <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Nama</th>
                        <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Username</th>
                        <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Email</th>
                        <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Peran</th>
                        <th class="text-left px-5 py-3.5 font-bold text-dark-soft text-xs uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary-100/40">
                    @foreach($users as $user)
                        <tr class="hover:bg-primary-50/30 transition-colors">
                            <td class="px-5 py-4 font-semibold text-dark">{{ $user->name }}</td>
                            <td class="px-5 py-4 text-dark-soft">{{ $user->username }}</td>
                            <td class="px-5 py-4 text-dark-soft">{{ $user->email }}</td>
                            <td class="px-5 py-4">
                                <span class="badge badge-{{ $user->role }}">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="role" class="form-select text-xs py-2 px-3 min-w-[100px]">
                                        <option value="siswa" {{ $user->role === 'siswa' ? 'selected' : '' }}>Siswa</option>
                                        <option value="guru_bk" {{ $user->role === 'guru_bk' ? 'selected' : '' }}>Guru BK</option>
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    <button type="submit" class="btn-secondary text-xs py-2 px-3">
                                        <i class="fas fa-floppy-disk"></i> Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection