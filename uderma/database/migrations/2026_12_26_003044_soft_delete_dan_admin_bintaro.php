<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['users', 'branches', 'services'] as $name) {
            if (! Schema::hasColumn($name, 'deleted_at')) {
                Schema::table($name, fn (Blueprint $table) => $table->softDeletes());
            }
        }

        // Admin pusat bertugas di Bintaro
        $bintaro = DB::table('branches')->whereNull('deleted_at')
            ->where('name', 'like', '%Bintaro%')->orderBy('id')->value('id');

        if ($bintaro) {
            DB::table('users')->where('role', 'admin')->whereNull('branch_id')
                ->update(['branch_id' => $bintaro]);
        }

        // Akun Staf Bintaro tidak dipakai lagi (transaksi lamanya tetap ada)
        $staf = DB::table('users')->where('email', 'staf.bintaro@uderma.test')->first();

        if ($staf) {
            DB::table('users')->where('id', $staf->id)->update([
                'email' => "deleted_{$staf->id}_{$staf->email}",
                'deleted_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        foreach (['users', 'branches', 'services'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropSoftDeletes());
        }
    }
};