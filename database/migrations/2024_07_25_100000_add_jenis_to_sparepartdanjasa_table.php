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
        Schema::table('sparepartdanjasa', function (Blueprint $table) {
            $table->string('jenis', 50)->nullable()->after('namabarangdanjasa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sparepartdanjasa', function (Blueprint $table) {
            $table->dropColumn('jenis');
        });
    }
};