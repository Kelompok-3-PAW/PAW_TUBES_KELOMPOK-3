<?php

return [
    'required' => ':attribute wajib diisi.',
    'required_if' => ':attribute wajib diisi untuk peran ini.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah digunakan.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'numeric' => ':attribute harus berupa angka.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'date' => ':attribute bukan tanggal yang valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'array' => ':attribute harus berupa daftar.',
    'distinct' => ':attribute tidak boleh dipilih lebih dari sekali.',
    'before_or_equal' => ':attribute tidak boleh lebih dari :date.',
    'after_or_equal' => ':attribute harus sama dengan atau setelah :date.',

    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
        'array' => ':attribute minimal harus memiliki :min item.',
        'file' => ':attribute minimal :min kilobyte.',
    ],
    'max' => [
        'numeric' => ':attribute maksimal :max.',
        'string' => ':attribute maksimal :max karakter.',
        'array' => ':attribute maksimal memiliki :max item.',
        'file' => ':attribute maksimal :max kilobyte.',
    ],

    'custom' => [
        'transaction_date' => [
            'before_or_equal' => 'Tanggal transaksi tidak boleh di masa depan.',
        ],
        'items' => [
            'required' => 'Pilih minimal satu layanan.',
            'min' => 'Pilih minimal satu layanan.',
        ],
    ],

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
        'role' => 'peran',
        'branch_id' => 'cabang',
        'price' => 'harga',
        'description' => 'deskripsi',
        'address' => 'alamat',
        'customer_name' => 'nama pelanggan',
        'payment_method' => 'metode pembayaran',
        'transaction_date' => 'tanggal transaksi',
        'status' => 'status',
        'notes' => 'catatan',
        'items' => 'layanan',
        'items.*.service_id' => 'layanan',
        'items.*.quantity' => 'jumlah',
        'from' => 'tanggal mulai',
        'to' => 'tanggal akhir',
        'period' => 'periode',
    ],
];
