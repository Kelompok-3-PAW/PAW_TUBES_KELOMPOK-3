<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('invoice_number')->nullable()->unique()->after('id');
            // pending = menunggu pembayaran, lunas = sudah dibayar, batal = dibatalkan
            $table->string('status')->default('lunas')->after('total');
            $table->string('notes')->nullable()->after('status');
            $table->index(['branch_id', 'transaction_date']);
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['branch_id', 'transaction_date']);
            $table->dropColumn(['invoice_number', 'status', 'notes']);
        });
    }
};
