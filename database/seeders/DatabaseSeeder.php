<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Demo Wajib (Admin, Staff, User)
        $admin = User::create([
            'name' => 'Admin Maktrip',
            'email' => 'admin@demo.test',
            'phone' => '081234567890',
            'password' => Hash::make('Admin#2026'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Staff Operasional',
            'email' => 'staff@demo.test',
            'phone' => '081234567891',
            'password' => Hash::make('Staff#2026'),
            'role' => 'staff',
        ]);

        User::create([
            'name' => 'User Pendaki',
            'email' => 'user@demo.test',
            'phone' => '081234567892',
            'password' => Hash::make('User#2026'),
            'role' => 'user',
        ]);

        // 2. Data Awal Alat Camping & Paket Glamping
        $items = [
            [
                'nama' => 'Tenda Dome Gunung 4P Double Layer',
                'kategori' => 'Tenda & Shelter',
                'jenis' => 'alat',
                'deskripsi' => 'Tenda kapasitas 4 orang tahan angin dan hujan gunung dengan frame alloy.',
                'stok_total' => 10,
                'tarif_harian' => 55000,
            ],
            [
                'nama' => 'Carrier Gunung 60L + Raincover',
                'kategori' => 'Carrier & Tidur',
                'jenis' => 'alat',
                'deskripsi' => 'Tas gunung ergonomis dengan backsystem nyaman untuk pendakian 2-4 hari.',
                'stok_total' => 12,
                'tarif_harian' => 35000,
            ],
            [
                'nama' => 'Paket Camping Hemat (Tenda + Matras + Sleeping Bag)',
                'kategori' => 'Paket Camping',
                'jenis' => 'alat',
                'deskripsi' => 'Paket lengkap siap mendaki untuk 2 orang.',
                'stok_total' => 8,
                'tarif_harian' => 85000,
            ],
            [
                'nama' => 'Glamping Cabin Pine View',
                'kategori' => 'Paket Glamping',
                'jenis' => 'glamping',
                'deskripsi' => 'Tenda glamping permanen dengan kasur queen, listrik, dan pemandangan hutan pinus.',
                'stok_total' => 5,
                'tarif_harian' => 350000,
            ],
        ];

        foreach ($items as $item) {
            Item::create([
                ...$item,
                'slug' => Str::slug($item['nama']),
            ]);
        }

        // 3. Minimal 3 Artikel Wajib
        $articles = [
            [
                'judul' => 'Tips Memilih Tenda untuk Pemula',
                'konten' => 'Memilih tenda gunung yang tepat sangat menentukan kenyamanan dan keamanan saat bermalam di alam terbuka. Perhatikan spesifikasi double layer, ketahanan waterproof (PU minimal 2000mm), serta bobot frame...',
            ],
            [
                'judul' => 'Checklist Alat Camping Wajib Sebelum Mendaki',
                'konten' => 'Sebelum berangkat menuju basecamp, pastikan seluruh perlengkapan utama seperti tenda, sleeping bag, matras, kompor portable, nesting, serta P3K pribadi sudah masuk dalam daftar periksa...',
            ],
            [
                'judul' => 'Glamping Minimalis: Nyaman di Alam Tanpa Ribet',
                'konten' => 'Bagi kamu yang ingin menikmati suasana dingin pegunungan tanpa repot mendirikan tenda dan membawa carrier berat, konsep glamping minimalis menjadi solusi liburan akhir pekan yang praktis...',
            ],
        ];

        foreach ($articles as $article) {
            Article::create([
                'user_id' => $admin->id,
                'judul' => $article['judul'],
                'slug' => Str::slug($article['judul']),
                'konten' => $article['konten'],
            ]);
        }
    }
}