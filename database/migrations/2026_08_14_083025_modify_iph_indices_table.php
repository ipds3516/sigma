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
        Schema::table('iph_indices', function (Blueprint $table) {
            $table->dropForeign(['region_id']);
            $table->dropUnique(['region_id', 'periode_mulai', 'periode_akhir']);
            $table->dropColumn(['periode_mulai', 'periode_akhir', 'nilai_iph']);
            
            $table->integer('tahun')->after('region_id');
            $table->integer('bulan')->after('tahun');
            $table->decimal('perubahan_iph', 8, 4)->after('minggu');
            
            $table->unique(['region_id', 'tahun', 'bulan', 'minggu'], 'iph_indices_unique_period');
            $table->foreign('region_id')->references('id')->on('regions')->onDelete('restrict');
        });
        
        // SQLite doesn't support modifying columns directly easily in one Blueprint closure if dropping at the same time.
        // But Laravel 11 handles it mostly well using Doctrine DBAL. We'll see.
        Schema::table('iph_indices', function (Blueprint $table) {
            $table->integer('minggu')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('iph_indices', function (Blueprint $table) {
            $table->dropUnique('iph_indices_unique_period');
            $table->dropColumn(['tahun', 'bulan', 'perubahan_iph']);
            
            $table->date('periode_mulai')->nullable();
            $table->date('periode_akhir')->nullable();
            $table->decimal('nilai_iph', 8, 4)->nullable();
            
            $table->integer('minggu')->nullable()->change();
            
            // $table->unique(['region_id', 'periode_mulai', 'periode_akhir']); // Can't easily restore if nullable
        });
    }
};
