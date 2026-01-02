<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detailnota', function (Blueprint $table) {
            $table->char('nowo', 10)->nullable()->index('detailnota_ibfk_2');
            $table->string('nomorbarangdanjasa', 15)->index('detailnota_ibfk_3');
            $table->integer('quantity')->nullable();
            $table->string('subtotal', 100)->nullable();
        });

        Schema::create('kendaraan', function (Blueprint $table) {
            $table->string('nopol', 10)->primary();
            $table->string('merk', 100);
            $table->string('tipe', 50);
            $table->string('unit', 30);
            $table->integer('tahun');
            $table->char('idpemilik', 15)->nullable()->index('fk_kendaraan_pemilik');
        });

        Schema::create('nota', function (Blueprint $table) {
            $table->char('nowo', 10)->primary();
            $table->date('tanggalinput')->nullable();
            $table->decimal('subtotalsparepart', 10, 0)->nullable();
            $table->decimal('subtotalservice', 10, 0)->nullable();
            $table->decimal('subtotalmekanik', 10, 0)->nullable();
            $table->string('keluhan', 100)->nullable();
            $table->string('diagnosamekanik', 100)->nullable();
            $table->decimal('total', 10, 0)->nullable();
            $table->string('nopol', 10)->nullable()->index('fk_nota_kendaraan');
            $table->string('idpegawai', 30)->nullable()->index('nota_ibfk_1');
            $table->string('idadmin', 30)->nullable()->index('nota_ibfk_2');
        });

        Schema::create('pegawai', function (Blueprint $table) {
            $table->string('idpegawai', 30)->primary();
            $table->string('namapegawai', 100);
            $table->string('jabatan', 10);
            $table->string('nohp', 20);
        });

        Schema::create('pemilik', function (Blueprint $table) {
            $table->char('idpemilik', 15)->primary();
            $table->string('nama', 100);
            $table->string('alamat', 100);
        });

        Schema::create('sparepartdanjasa', function (Blueprint $table) {
            $table->string('nomorbarangdanjasa', 15)->primary();
            $table->string('namabarangdanjasa', 50)->nullable();
            $table->string('harga', 100)->nullable();
            $table->integer('stok')->nullable()->default(0);
        });

        Schema::create('users', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('username', 50);
            $table->string('password');
        });

        Schema::table('detailnota', function (Blueprint $table) {
            $table->foreign(['nowo'], 'detailnota_ibfk_2')->references(['nowo'])->on('nota')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['nomorbarangdanjasa'], 'detailnota_ibfk_3')->references(['nomorbarangdanjasa'])->on('sparepartdanjasa')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('kendaraan', function (Blueprint $table) {
            $table->foreign(['idpemilik'], 'fk_kendaraan_pemilik')->references(['idpemilik'])->on('pemilik')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('nota', function (Blueprint $table) {
            $table->foreign(['nopol'], 'fk_nota_kendaraan')->references(['nopol'])->on('kendaraan')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['idpegawai'], 'nota_ibfk_1')->references(['idpegawai'])->on('pegawai')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['idadmin'], 'nota_ibfk_2')->references(['idpegawai'])->on('pegawai')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nota', function (Blueprint $table) {
            $table->dropForeign('fk_nota_kendaraan');
            $table->dropForeign('nota_ibfk_1');
            $table->dropForeign('nota_ibfk_2');
        });

        Schema::table('kendaraan', function (Blueprint $table) {
            $table->dropForeign('fk_kendaraan_pemilik');
        });

        Schema::table('detailnota', function (Blueprint $table) {
            $table->dropForeign('detailnota_ibfk_2');
            $table->dropForeign('detailnota_ibfk_3');
        });

        Schema::dropIfExists('users');

        Schema::dropIfExists('sparepartdanjasa');

        Schema::dropIfExists('pemilik');

        Schema::dropIfExists('pegawai');

        Schema::dropIfExists('nota');

        Schema::dropIfExists('kendaraan');

        Schema::dropIfExists('detailnota');
    }
};
