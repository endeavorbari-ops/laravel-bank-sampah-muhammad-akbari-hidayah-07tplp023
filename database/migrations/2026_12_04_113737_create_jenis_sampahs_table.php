<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_sampahs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sampah', 20)->unique();
            $table->string('nama_sampah', 100);
            $table->string('kategori', 50);
            $table->decimal('harga_per_kg', 10, 2);
            $table->string('satuan', 20)->default('kg');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_sampahs');
    }
};