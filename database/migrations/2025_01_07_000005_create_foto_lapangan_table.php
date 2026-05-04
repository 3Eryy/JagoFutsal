<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_foto_lapangan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('lapangan_id');
            $table->text('photo_url');
            $table->timestamp('created_at')->nullable();

            $table->foreign('lapangan_id')->references('id')->on('tb_lapangan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_foto_lapangan');
    }
};
