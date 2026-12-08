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
        $admin = User::updateOrCreate(
            ['email' => 'admin@demo.test'],
            [
                'name' => 'Admin Maktrip',
                'phone' => '081234567890',
                'password' => Hash::make('Admin#2026'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@demo.test'],
            [
                'name' => 'Staff Operasional',
                'phone' => '081234567891',
                'password' => Hash::make('Staff#2026'),
                'role' => 'staff',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@demo.test'],
            [
                'name' => 'User Pendaki',
                'phone' => '081234567892',
                'password' => Hash::make('User#2026'),
                'role' => 'user',
            ]
        );

        // 2. Data Awal Alat Camping
        $items = [
            [
                'nama' => 'Tenda Dome Gunung 4P Double Layer',
                'kategori' => 'Tenda & Shelter',
                'jenis' => 'alat',
                'deskripsi' => 'Tenda kapasitas 4 orang tahan angin dan hujan gunung dengan frame alloy.',
                'stok_total' => 10,
                'tarif_harian' => 55000,
                'gambar' => 'images/tenda-camping-4p.jpg',
            ],
            [
                'nama' => 'Carrier Gunung 60L + Raincover',
                'kategori' => 'Carrier & Tidur',
                'jenis' => 'alat',
                'deskripsi' => 'Tas gunung ergonomis dengan backsystem nyaman untuk pendakian 2-4 hari.',
                'stok_total' => 12,
                'tarif_harian' => 35000,
                'gambar' => 'images/carrier-60l.jpg',
            ],
            [
                'nama' => 'Paket Camping Hemat (Tenda + Matras + Sleeping Bag)',
                'kategori' => 'Paket Camping',
                'jenis' => 'alat',
                'deskripsi' => 'Paket lengkap siap mendaki untuk 2 orang.',
                'stok_total' => 8,
                'tarif_harian' => 85000,
                'gambar' => 'images/paket-camping-hemat.jpg',
            ],
            [
                'nama' => 'Kompor Windproof & Nesting Set',
                'kategori' => 'Alat Masak Gunung',
                'jenis' => 'alat',
                'deskripsi' => 'Kompor lipat tahan angin dengan set panci nesting aluminium untuk 2-3 orang.',
                'stok_total' => 15,
                'tarif_harian' => 25000,
                'gambar' => null,
            ],
        ];

        foreach ($items as $item) {
            $slug = Str::slug($item['nama']);
            Item::updateOrCreate(
                ['slug' => $slug],
                [
                    ...$item,
                    'slug' => $slug,
                ]
            );
        }

        // 3. Minimal 3 Artikel Wajib
        $articles = [
            [
                'judul' => 'Tips Memilih Tenda untuk Pemula',
                'konten' => 'Memilih tenda gunung yang tepat sangat menentukan kenyamanan dan keamanan saat bermalam di alam terbuka. Perhatikan spesifikasi double layer, ketahanan waterproof (PU minimal 2000mm), serta bobot frame...',
                'gambar' => null,
            ],
            [
                'judul' => 'Checklist Alat Camping Wajib Sebelum Mendaki',
                'konten' => 'Sebelum berangkat menuju basecamp, pastikan seluruh perlengkapan utama seperti tenda, sleeping bag, matras, kompor portable, nesting, serta P3K pribadi sudah masuk dalam daftar periksa...',
                'gambar' => 'images/checklist-mendaki.jpg',
            ],
            [
                'judul' => 'Panduan Packing Ringkas untuk Pendakian Akhir Pekan',
                'konten' => 'Menata beban di dalam carrier 60L dengan seimbang membantu menjaga stamina di jalur menanjak. Tempatkan perlengkapan tidur di kompartemen dasar, peralatan masak di tengah dekat punggung, dan jas hujan di saku terluar...',
                'gambar' => null,
            ],
        ];

        foreach ($articles as $article) {
            $slug = Str::slug($article['judul']);
            Article::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $admin->id,
                    'judul' => $article['judul'],
                    'slug' => $slug,
                    'konten' => $article['konten'],
                    'gambar' => $article['gambar'],
                ]
            );
        }
    }
}
