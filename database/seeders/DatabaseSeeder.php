<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat akun Admin
        DB::table('users')->updateOrInsert(
            ['nim' => 'admin'],
            [
                'name' => 'Administrator',
                'nim' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Buat akun User contoh
        DB::table('users')->updateOrInsert(
            ['nim' => '12345678'],
            [
                'name' => 'Mahasiswa Demo',
                'nim' => '12345678',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Buat beberapa data buku contoh
        $buku = [
            [
                'judul' => 'Pemrograman Web dengan Laravel 10',
                'pengarang' => 'Budi Santoso',
                'penerbit' => 'Informatika Bandung',
                'tahun_terbit' => '2024',
                'kategori' => 'Teknologi',
                'stok' => 5,
                'cover' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Manajemen Agribisnis Modern',
                'pengarang' => 'Dr. Ir. Wahyudi',
                'penerbit' => 'Graha Ilmu',
                'tahun_terbit' => '2023',
                'kategori' => 'Pertanian',
                'stok' => 2,
                'cover' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Pengantar Akuntansi Pendekatan Siklus',
                'pengarang' => 'Siti Aminah, S.E.',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => '2022',
                'kategori' => 'Ekonomi',
                'stok' => 0,
                'cover' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Ilmu Gizi Klinis Lanjutan',
                'pengarang' => 'Prof. Hendra',
                'penerbit' => 'EGC',
                'tahun_terbit' => '2023',
                'kategori' => 'Kesehatan',
                'stok' => 10,
                'cover' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($buku as $b) {
            DB::table('buku')->updateOrInsert(
                ['judul' => $b['judul']],
                $b
            );
        }

        echo "Seeder selesai!\n";
        echo "=========================\n";
        echo "AKUN ADMIN:\n";
        echo "  NIM: admin\n";
        echo "  Password: admin123\n";
        echo "=========================\n";
        echo "AKUN USER:\n";
        echo "  NIM: 12345678\n";
        echo "  Password: user123\n";
        echo "=========================\n";
    }
}
