<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penarikans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_penarikan', 30)->unique();
            $table->foreignId('nasabah_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_diproses')->nullable();
            $table->decimal('jumlah_tarik', 12, 2);
            $table->enum('metode', ['tunai', 'transfer'])->default('tunai');
            $table->string('no_rekening', 100)->nullable();
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penarikans');
    }
};