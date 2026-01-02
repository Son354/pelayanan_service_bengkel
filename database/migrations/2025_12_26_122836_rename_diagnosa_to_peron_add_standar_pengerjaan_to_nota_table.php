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
        // diagnosamekanik was already renamed to peron in a previous failed attempt (implicit commit)
        // so we only need to add the new column.
        if (!Schema::hasColumn('nota', 'standar_pengerjaan')) {
            Schema::table('nota', function (Blueprint $table) {
                $table->string('standar_pengerjaan')->nullable()->after('peron');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nota', function (Blueprint $table) {
             $table->dropColumn('standar_pengerjaan');
        });

        // Restore original state
        if (Schema::hasColumn('nota', 'peron')) {
            DB::statement("ALTER TABLE nota CHANGE peron diagnosamekanik VARCHAR(100) NULL");
        }
    }
};
