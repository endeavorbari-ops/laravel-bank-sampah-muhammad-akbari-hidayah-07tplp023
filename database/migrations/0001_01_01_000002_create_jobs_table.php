<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'petugas', 'nasabah'])->default('nasabah')->after('password');
            $table->string('no_hp', 20)->nullable()->after('role');
            $table->text('alamat')->nullable()->after('no_hp');
            $table->decimal('saldo', 12, 2)->default(0)->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'no_hp', 'alamat', 'saldo']);
        });
    }
};