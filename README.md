# Sistem Rekap Laporan Pendapatan — Klinik Kecantikan uDerma

Aplikasi web Laravel 13 + MySQL + Blade + Tailwind untuk mencatat transaksi di 3 cabang
(Bintaro/pusat, Cinangka Sawangan, Pancoran Depok) dan merekap pendapatan harian/bulanan.
Proyek Tugas Besar PAW — Kelompok 3, Universitas Telkom Jakarta.

## Peran & hak akses
| Peran | Bisa | Tidak bisa |
|---|---|---|
| **Admin pusat** | Dashboard semua cabang, CRUD layanan/cabang/pengguna, lihat semua transaksi, batalkan transaksi, laporan + export CSV/cetak PDF | Input transaksi (tugas staf) |
| **Staf cabang** | Dashboard cabang sendiri, lihat daftar layanan, input transaksi, tandai lunas, riwayat cabang sendiri | Data master, laporan, data cabang lain |

## Cara menjalankan (Laragon / lokal)
```bash
composer install
cp .env.example .env            # Windows: copy .env.example .env
php artisan key:generate
# buat database kosong bernama "uderma" di phpMyAdmin (sesuaikan DB_* di .env)
php artisan migrate --seed      # tabel + akun demo + data contoh
npm install
npm run build                   # atau: npm run dev (saat develop)
php artisan serve               # buka http://localhost:8000
```
Mengulang dari awal: `php artisan migrate:fresh --seed`.
Menjalankan tes: `php artisan test`.

## Akun demo (kata sandi semua: `password`)
- Admin pusat: `admin@uderma.test`
- Staf Bintaro: `staf.bintaro@uderma.test`
- Staf Cinangka: `staf.cinangka@uderma.test`
- Staf Pancoran: `staf.pancoran@uderma.test`

> Nama layanan, harga, dan transaksi di seeder adalah **data contoh**. Sesuaikan dengan data asli klinik.

## Pemetaan 10 fitur wajib
| # | Fitur | Lokasi kode |
|---|---|---|
| 1 | Login & sesi | `Auth/LoginController`, `resources/views/auth/login.blade.php` |
| 2 | Dua peran | `RoleMiddleware`, `routes/web.php` (`role:admin` / `role:staff`) |
| 3 | CRUD ≥3 master | `ServiceController`, `BranchController`, `UserController` |
| 4 | Alur transaksi + status | `TransactionController` (pending → lunas / batal) |
| 5 | Hitung otomatis | `TransactionController@store` (total dari harga DB), JS di `transactions/create.blade.php` |
| 6 | Laporan + export | `ReportController` (CSV & halaman cetak → Simpan sebagai PDF) |
| 7 | Cari, filter, urut | `index()` di tiap controller + `partials/sort-link` |
| 8 | Validasi & pesan error | `$request->validate(...)`, terjemahan di `lang/id/validation.php` |
| 9 | Dashboard | `DashboardController` |
| 10 | Responsif | Tailwind + sidebar mobile di `layouts/app.blade.php` |

## Struktur database (ERD ringkas)
`branches` 1—N `users` · `branches` 1—N `transactions` · `users` 1—N `transactions` ·
`transactions` 1—N `transaction_details` N—1 `services`

Catatan desain: harga disalin ke `transaction_details.price` agar riwayat tidak berubah bila harga layanan diubah;
pendapatan hanya dihitung dari transaksi berstatus `lunas`.
