<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('order_id')->unique()->nullable()->after('id')->comment('Unique order ID untuk Midtrans');
            $table->string('snap_token')->nullable()->after('payment_status')->comment('Snap token dari Midtrans');
            $table->string('transaction_id')->nullable()->after('snap_token')->comment('Transaction ID dari Midtrans');
            $table->string('donor_name')->nullable()->after('category_id')->comment('Nama donatur (untuk guest)');
            $table->string('donor_email')->nullable()->after('donor_name')->comment('Email donatur (untuk guest)');
            $table->string('donor_phone')->nullable()->after('donor_email')->comment('Telepon donatur (untuk guest)');
            $table->timestamp('paid_at')->nullable()->after('transaction_id')->comment('Waktu pembayaran berhasil');

            $table->index('order_id');
            $table->index('transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropIndex(['order_id']);
            $table->dropIndex(['transaction_id']);
            $table->dropColumn([
                'order_id',
                'snap_token',
                'transaction_id',
                'donor_name',
                'donor_email',
                'donor_phone',
                'paid_at',
            ]);
        });
    }
};
