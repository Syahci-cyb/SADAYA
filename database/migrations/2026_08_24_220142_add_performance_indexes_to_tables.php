<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->index(['payment_status', 'created_at']);
            $table->index(['campaign_id', 'payment_status']);
        });

        Schema::table('campaigns', function (Blueprint $table) {
            $table->index(['is_active', 'created_at']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->index(['is_published', 'published_at']);
        });

        Schema::table('campaign_disbursements', function (Blueprint $table) {
            $table->index(['status', 'disbursement_date']);
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropIndex(['payment_status', 'created_at']);
            $table->dropIndex(['campaign_id', 'payment_status']);
        });

        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'created_at']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['is_published', 'published_at']);
        });

        Schema::table('campaign_disbursements', function (Blueprint $table) {
            $table->dropIndex(['status', 'disbursement_date']);
        });
    }
};
