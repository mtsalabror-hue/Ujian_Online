<?php

namespace Database\Seeders;

use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;

class MataPelajaranSeeder extends Seeder
{
    /**
     * Seed mata pelajaran SMK IT AL-ABROR, konsentrasi TKJ.
     * Idempotent — aman dijalankan berulang (updateOrCreate by kode_mapel).
     *
     * Sumber: tabel yang dikirim pengguna 29 Nov 2026 (21 mapel unik:
     * X 17 mapel, XI/XII masing-masing 13 mapel) + 10 mapel tambahan
     * yang disetujui pengguna di hari yang sama.
     *
     * Catatan:
     * - "SIDIG" di tabel pengguna dibaca sebagai SIMDIG
     *   (Simulasi dan Komunikasi Digital).
     * - Informatika memakai kode INF, bukan TIK dari daftar MTs lama,
     *   supaya cocok dengan record Informatika yang sudah ada di database
     *   live (dibuat saat pengetesan 25 Nov 2026).
     * - Record mapel lama yang tidak ada di daftar ini (mis. Qur'an
     *   Hadits, Akidah Akhlak, Fikih, SKI, BTQ, IPA, IPS, QK, TIK)
     *   tidak dihapus otomatis oleh seeder ini; hapus manual lewat
     *   Data Master kalau memang sudah tidak dipakai.
     */
    public function run(): void
    {
        $mapel = [
            // Dari tabel pengguna (21 mapel)
            ['kode_mapel' => 'BIN',      'nama_mapel' => 'Bahasa Indonesia'],
            ['kode_mapel' => 'PKN',      'nama_mapel' => 'Pendidikan Pancasila'],
            ['kode_mapel' => 'PAI',      'nama_mapel' => 'Pendidikan Agama Islam'],
            ['kode_mapel' => 'MTK',      'nama_mapel' => 'Matematika'],
            ['kode_mapel' => 'BDA',      'nama_mapel' => 'Bahasa Sunda'],
            ['kode_mapel' => 'SIMDIG',   'nama_mapel' => 'Simulasi dan Komunikasi Digital'],
            ['kode_mapel' => 'BIG',      'nama_mapel' => 'Bahasa Inggris'],
            ['kode_mapel' => 'FSK',      'nama_mapel' => 'Fisika / Kimia'],
            ['kode_mapel' => 'SEJ',      'nama_mapel' => 'Sejarah Indonesia'],
            ['kode_mapel' => 'SISKOM',   'nama_mapel' => 'Sistem Komputer'],
            ['kode_mapel' => 'DDG',      'nama_mapel' => 'Dasar-Dasar Teknik Komputer dan Jaringan'],
            ['kode_mapel' => 'KOMJARDAS', 'nama_mapel' => 'Komputer dan Jaringan Dasar'],
            ['kode_mapel' => 'TLJ',      'nama_mapel' => 'Teknologi Layanan Jaringan'],
            ['kode_mapel' => 'PEMDAS',   'nama_mapel' => 'Pemrograman Dasar'],
            ['kode_mapel' => 'SBK',      'nama_mapel' => 'Seni Budaya'],
            ['kode_mapel' => 'AIJ',      'nama_mapel' => 'Administrasi Infrastruktur Jaringan'],
            ['kode_mapel' => 'PKWU',     'nama_mapel' => 'Produk Kreatif dan Kewirausahaan'],
            ['kode_mapel' => 'TEKWAN',   'nama_mapel' => 'Teknologi Jaringan Berbasis Luas'],
            ['kode_mapel' => 'ASJ',      'nama_mapel' => 'Administrasi Sistem Jaringan'],
            ['kode_mapel' => 'TAFSIR',   'nama_mapel' => 'Tafsir'],
            ['kode_mapel' => 'PJOK',     'nama_mapel' => 'Pendidikan Jasmani Olahraga dan Kesehatan'],
            // Tambahan yang disetujui pengguna 29 Nov 2026 (10 mapel)
            ['kode_mapel' => 'INF',      'nama_mapel' => 'Informatika'],
            ['kode_mapel' => 'IPAS',     'nama_mapel' => 'Projek IPAS'],
            ['kode_mapel' => 'BAR',      'nama_mapel' => 'Bahasa Arab'],
            ['kode_mapel' => 'PKL',      'nama_mapel' => 'Praktik Kerja Lapangan'],
            ['kode_mapel' => 'BD',       'nama_mapel' => 'Basis Data'],
            ['kode_mapel' => 'SOJ',      'nama_mapel' => 'Sistem Operasi Jaringan'],
            ['kode_mapel' => 'PWEB',     'nama_mapel' => 'Pemrograman Web'],
            ['kode_mapel' => 'KJ',       'nama_mapel' => 'Keamanan Jaringan'],
            ['kode_mapel' => 'IOT',      'nama_mapel' => 'Internet of Things'],
            ['kode_mapel' => 'KAWAN',    'nama_mapel' => 'Komputasi Awan'],
        ];

        foreach ($mapel as $row) {
            MataPelajaran::updateOrCreate(
                ['kode_mapel' => $row['kode_mapel']],
                ['nama_mapel' => $row['nama_mapel']]
            );
        }
    }
}
