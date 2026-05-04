<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_ulasan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('lapangan_id');
            $table->uuid('user_id');
            $table->string('ratting');
            $table->string('ulasan');
            $table->timestamp('created_at')->nullable();

            $table->foreign('lapangan_id')->references('id')->on('tb_lapangan')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('tb_users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_ulasan');
    }
};
