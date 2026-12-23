<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bk.sch.id'],
            [
                'name' => 'Admin Sekolah',
                'username' => 'adminbk',
                'password' => Hash::make('admin1234'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru@bk.sch.id'],
            [
                'name' => 'Guru BK',
                'username' => 'guru_bk',
                'password' => Hash::make('guru1234'),
                'role' => 'guru_bk',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa@bk.sch.id'],
            [
                'name' => 'Siswa Contoh',
                'username' => 'siswacontoh',
                'password' => Hash::make('siswa1234'),
                'role' => 'siswa',
            ]
        );
    }
}
