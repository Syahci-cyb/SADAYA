<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bidang_galleries', function (Blueprint $table) {
            $table->id();
            $table->string('bidang')->comment('Kunci bidang, mis. sosial, keagamaan, keanggotaan');
            $table->string('image');
            $table->string('title')->nullable();
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('bidang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bidang_galleries');
    }
};
