<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_booking', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->uuid('lapangan_id');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('total_price');
            $table->enum('status', ['pending', 'booked', 'canceled', 'done'])->default('pending');
            $table->timestamp('created_at')->nullable();

            $table->foreign('user_id')->references('id')->on('tb_users')->onDelete('cascade');
            $table->foreign('lapangan_id')->references('id')->on('tb_lapangan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_booking');
    }
};
