<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal untuk demo. Semua akun demo menggunakan kata sandi: password
     * (data layanan, harga, dan transaksi di bawah adalah DATA CONTOH, bukan data asli klinik).
     */
    public function run(): void
    {
        // Jangan isi dua kali (mencegah cabang ganda)
        if (User::withTrashed()->exists()) {
            return;
        }

        // --- Cabang ---
        $bintaro = Branch::create(['name' => 'Uderma Bintaro (Pusat)', 'address' => 'Bintaro, Jakarta Selatan']);
        $cinangka = Branch::create(['name' => 'Uderma Cinangka', 'address' => 'Cinangka,']);
        $depok= Branch::create(['name' => 'Uderma depok', 'address' => 'Depok']);

        // --- Pengguna: admin pusat (bertugas di Bintaro) + staf cabang lain ---
        $admin = User::create([
            'name' => 'Dr. Ummi Saddiyah',
            'email' => 'admin@uderma.com',
            'password' => 'admin123',
            'role' => User::ROLE_ADMIN,
            'branch_id' => $bintaro->id,
        ]);

        $staff = [
            $admin,
            User::create(['name' => 'Staf Cinangka', 'email' => 'stafcinangka@uderma.com', 'password' => 'cinangka123', 'role' => User::ROLE_STAFF, 'branch_id' => $cinangka->id]),
            User::create(['name' => 'Staf depok', 'email' => 'stafdepok@uderma.com', 'password' => 'depok123', 'role' => User::ROLE_STAFF, 'branch_id' => $depok->id]),
        ];

        // --- Layanan (harga contoh) ---
        $services = collect([
            ['Konsultasi Dokter', 75000, 'Konsultasi kondisi kulit dan wajah dengan dokter.'],
            ['Facial Medic', 250000, 'Facial dengan formulasi dokter.'],
            ['Perawatan Jerawat (Acne)', 300000, 'Perawatan kulit berjerawat.'],
            ['Chemical Peeling', 350000, 'Pengelupasan kimiawi untuk meremajakan kulit.'],
            ['Mikrodermabrasi', 400000, 'Pengangkatan sel kulit mati.'],
            ['Cautery', 150000, 'Tindakan cautery untuk kutil/tahi lalat.'],
            ['Botox (per area)', 1500000, 'Botox per area perawatan.'],
            ['Obat / Krim Dokter', 120000, 'Krim racikan sesuai resep dokter.'],
        ])->map(fn ($s) => Service::create([
            'name' => $s[0], 'price' => $s[1], 'description' => $s[2], 'is_active' => true,
        ]));

        Service::create([
            'name' => 'Paket Promo Natal (nonaktif)', 'price' => 500000,
            'description' => 'Contoh layanan nonaktif.', 'is_active' => false,
        ]);

        // --- Transaksi contoh 45 hari terakhir (hasil acak tetap supaya demo konsisten) ---
        mt_srand(2026);
        $customers = ['Siti Rahma', 'Dewi Lestari', 'Rina Marlina', 'Nadia Putri', 'Fitri Handayani',
            'Ayu Anggraini', 'Maya Sari', 'Putri Wulandari', 'Lia Kurnia', 'Yuni Astuti',
            'Rizky Pratama', 'Bagus Setiawan', 'Dian Permata', 'Anisa Fauziah', 'Mega Safitri'];
        $methods = ['Tunai', 'Transfer', 'QRIS', 'Debit', 'Tunai', 'QRIS'];

        foreach ($staff as $user) {
            for ($d = 45; $d >= 0; $d--) {
                $perDay = mt_rand(1, 4);
                for ($i = 0; $i < $perDay; $i++) {
                    $date = now()->subDays($d)->setTime(mt_rand(9, 19), mt_rand(0, 59));
                    if ($date->isFuture()) {
                        continue;
                    }

                    $roll = mt_rand(1, 100);
                    $status = $roll <= 4 ? 'pending' : ($roll <= 7 ? 'batal' : 'lunas');

                    $picked = $services->shuffle()->take(mt_rand(1, 3));
                    $total = 0;
                    $rows = [];
                    foreach ($picked as $service) {
                        $qty = mt_rand(1, 100) <= 85 ? 1 : 2;
                        $subtotal = (float) $service->price * $qty;
                        $total += $subtotal;
                        $rows[] = ['service_id' => $service->id, 'quantity' => $qty, 'price' => $service->price, 'subtotal' => $subtotal];
                    }

                    $trx = Transaction::create([
                        'branch_id' => $user->branch_id,
                        'user_id' => $user->id,
                        'customer_name' => $customers[array_rand($customers)],
                        'payment_method' => $methods[array_rand($methods)],
                        'transaction_date' => $date,
                        'status' => $status,
                        'total' => $total,
                    ]);
                    $trx->update(['invoice_number' => Transaction::makeInvoiceNumber($date, $trx->id)]);
                    $trx->details()->createMany($rows);
                }
            }
        }
    }
}