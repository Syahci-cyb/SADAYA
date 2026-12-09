<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('bukti_transfer')->nullable()->after('message')->comment('Path file bukti transfer');
            $table->timestamp('verified_at')->nullable()->after('paid_at')->comment('Waktu divalidasi admin');
            $table->foreignId('verified_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete()->comment('Admin yang validasi');
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['bukti_transfer', 'verified_at', 'verified_by']);
        });
    }
};
