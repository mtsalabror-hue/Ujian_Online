<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Kelas TIDAK di-seed otomatis — diinput sendiri oleh pengguna
     * lewat panel admin. Mata pelajaran di-seed dari daftar SMK TKJ
     * (MataPelajaranSeeder), sesuai persetujuan pengguna 29 Nov 2026.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            SettingSeeder::class,
            MataPelajaranSeeder::class,
        ]);
    }
}
