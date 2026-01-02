<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ganti nama kolom 'username' menjadi 'name'
            // Jika Anda ingin tetap menggunakan 'username' untuk nama,
            // Anda bisa lewati baris ini dan tambahkan kolom 'name' baru.
            $table->renameColumn('username', 'name');

            // Tambahkan kolom-kolom yang dibutuhkan Laravel
            $table->string('email')->unique()->after('name')->nullable();
            $table->timestamp('email_verified_at')->nullable()->after('email');
            $table->rememberToken()->after('password');
            $table->timestamps(); // Ini akan membuat kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'username');
            $table->dropColumn('email');
            $table->dropColumn('email_verified_at');
            $table->dropRememberToken();
            $table->dropTimestamps();
        });
    }
};