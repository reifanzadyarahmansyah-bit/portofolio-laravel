<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profil;
use App\Models\Riwayat;
use App\Models\Pesan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Halaman Beranda
        Profil::create([
            'judul_header' => 'Portofolio Pribadi Mahasiswa',
            'subjudul_header' => 'Selamat Datang di Website Sederhana Saya',
            'deskripsi' => 'Saya adalah seorang mahasiswa yang baru mulai mempelajari ilmu pembuatan website dasar. Website ini dibuat menggunakan Laravel yang terhubung ke database MySQL.',
            'foto' => 'foto-profil.jpg', // Ganti dengan nama persis file foto Anda di folder public/
            'hobi' => "Mempelajari tag-tag HTML5 dan struktur dokumen.\nMencoba styling warna dan tata letak dengan CSS.\nMembaca dokumentasi pemrograman di internet.\nMencoba belajar dengan bantuan MACHINE LEARNING.",
        ]);

        // 2. Data Halaman Tentang Saya (Pendidikan, Pengalaman, Skill)
        Riwayat::insert([
            ['kategori' => 'pendidikan', 'judul' => 'SD', 'keterangan' => 'SD Negeri 05 Pinang Ranti', 'tahun' => '2013 - 2019', 'status' => null],
            ['kategori' => 'pendidikan', 'judul' => 'SMP', 'keterangan' => 'SMP Negeri 287 Jakarta', 'tahun' => '2019 - 2022', 'status' => null],
            ['kategori' => 'pendidikan', 'judul' => 'SMA', 'keterangan' => 'SMA Negeri 48 Jakarta', 'tahun' => '2022 - 2025', 'status' => null],
            ['kategori' => 'pendidikan', 'judul' => 'Perguruan Tinggi', 'keterangan' => 'Universitas Paramadina', 'tahun' => '2025 - Sekarang', 'status' => 'Aktif'],

            ['kategori' => 'pengalaman', 'judul' => 'Bekerja sebagai freelance staff packing warehouse', 'keterangan' => null, 'tahun' => '2022 - 2026', 'status' => null],
            ['kategori' => 'pengalaman', 'judul' => 'Anggota KARANG TARUNA RT 004/001 Pinang Ranti', 'keterangan' => null, 'tahun' => '2024', 'status' => null],
            ['kategori' => 'pengalaman', 'judul' => 'Anggota kepanitiaan FREEDOM CUP di SMA Negeri 48 Jakarta sebagai FLOOR', 'keterangan' => null, 'tahun' => '2024', 'status' => null],
            ['kategori' => 'pengalaman', 'judul' => 'Anggota kepanitiaan FREEDOM PENSI di SMA Negeri 48 Jakarta sebagai ANGGOTA DIVISI KEAMANAN', 'keterangan' => null, 'tahun' => '2025', 'status' => null],
            ['kategori' => 'pengalaman', 'judul' => 'Anggota kepanitiaan REFORMATICS di UNIVERSITAS PARAMADINA sebagai KOORDINATOR ACARA', 'keterangan' => null, 'tahun' => '2026', 'status' => null],
            ['kategori' => 'pengalaman', 'judul' => 'Mitra shopee', 'keterangan' => null, 'tahun' => '2026 - Sekarang', 'status' => 'Aktif'],

            ['kategori' => 'skill', 'judul' => 'Menguasai Struktur Dasar HTML5 & Semantik Web', 'keterangan' => null, 'tahun' => null, 'status' => null],
            ['kategori' => 'skill', 'judul' => 'Styling Layout Responsif dengan CSS3', 'keterangan' => null, 'tahun' => null, 'status' => null],
            ['kategori' => 'skill', 'judul' => 'Pengembangan Web Dinamis dengan Laravel & MySQL', 'keterangan' => null, 'tahun' => null, 'status' => null],
        ]);

        // 3. Data Halaman Kontak
        Pesan::create([
            'nama' => 'Dosen Pengampu',
            'email' => 'dosen@paramadina.ac.id',
            'subjek' => 'Pengecekan Tugas Laravel',
            'pesan' => 'Koneksi database dan tampilan data dinamis sudah berjalan dengan baik.',
        ]);
    }
}