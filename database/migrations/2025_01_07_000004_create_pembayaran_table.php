<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pembayaran', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('booking_id');
            $table->string('payment_method');
            $table->integer('paid_amount');
            $table->text('proof_image_url')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->uuid('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->string('status');

            $table->foreign('booking_id')->references('id')->on('tb_booking')->onDelete('cascade');
            $table->foreign('verified_by')->references('id')->on('tb_users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pembayaran');
    }
};
