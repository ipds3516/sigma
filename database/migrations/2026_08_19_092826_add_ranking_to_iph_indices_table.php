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
            $table->integer('ranking_nasional')->nullable()->after('perubahan_iph');
            $table->integer('ranking_se_jawa')->nullable()->after('ranking_nasional');
            $table->integer('ranking_jawa_timur')->nullable()->after('ranking_se_jawa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('iph_indices', function (Blueprint $table) {
            $table->dropColumn(['ranking_nasional', 'ranking_se_jawa', 'ranking_jawa_timur']);
        });
    }
};
