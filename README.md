# Maktrip MakKencer — Aplikasi Manajemen Reservasi Persewaan Alat Camping

Aplikasi web untuk memesan sewa alat camping dan gunung secara online, dengan pengecekan stok per rentang tanggal, pembayaran sandbox, pembatalan, serta panel pengelolaan untuk staff dan admin.

Proyek Mata Kuliah Pemrograman Web, Program Studi Pendidikan Teknik Informatika dan Komputer, Universitas Sebelas Maret.

- **Website:** https://maktripmakkencer.cu.ma/
- **Branch yang dinilai:** `main`

## Anggota Kelompok

| Nama | NIM | Tanggung jawab |
|---|---|---|
| Naufal Daaris Farqad | K3524015 | Migration staff/admin (cancellations, articles, staff_logs), fungsi staff dan admin, Use Case Diagram dan ERD, UI/UX, dokumentasi |
| Muhamad Haikal Rizaldi | K3524029 | Migration user/guest (users, items, bookings, booking_items), fungsi guest dan user, Flowchart, UI/UX, dokumentasi |

## Fitur

**Guest:** beranda dengan 3 grafik ringkasan, katalog alat dengan filter kategori, artikel, cek booking (kode + email/telepon) dengan QR dummy dan checklist kondisi alat, registrasi dan login.

**User:** keranjang multi-item, validasi stok per rentang tanggal, checkout dengan pembayaran sandbox, riwayat reservasi, ubah profil, dan pengajuan pembatalan (status pending/approved/rejected terlihat di profil).

**Staff:** dashboard, CRUD alat dan artikel, daftar transaksi, pemeriksaan kondisi alat saat kembali (baik/rusak/hilang beserta biaya penggantian), penyelesaian transaksi, serta proses pembatalan dan refund.

**Admin:** semua fitur staff, ditambah manajemen akun pengguna dan log aktivitas staff.

## Aturan Bisnis Singkat

- Rentang sewa dihitung inklusif; total sewa = tarif harian × jumlah × durasi.
- Stok tersedia dihitung dari booking berstatus `confirmed` yang rentang tanggalnya beririsan. Pembatalan yang disetujui melepas stok.
- Checkout berjalan dalam transaksi database dengan penguncian baris item agar dua checkout bersamaan tidak lolos cek stok yang sama.
- Alat rusak atau hilang wajib diganti; biaya penggantian dicatat per item.
- Pembayaran dan refund hanya simulasi (sandbox): sistem mencatat status dan nominal, tanpa transaksi uang nyata.

## Teknologi

PHP 8.3+, Laravel 13, Blade, Tailwind CSS 4, Vite, MySQL, Chart.js, OpenStreetMap (embed), Pest.

## Pengujian

```bash
php artisan test
```

## Dokumentasi

Laporan lengkap (use case diagram, ERD, flowchart, pembagian tugas, penggunaan AI, tampilan antarmuka, langkah instalasi dan deployment, serta akun demo) ada pada `Laporan_Akhir.pdf`.