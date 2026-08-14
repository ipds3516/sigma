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
        Schema::create('iph_commodities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('iph_index_id')->constrained('iph_indices')->onDelete('cascade');
            $table->string('nama_komoditas');
            $table->decimal('andil', 10, 4)->default(0);
            $table->integer('urutan')->default(0);
            $table->foreignId('variant_id')->nullable()->constrained('variants')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iph_commodities');
    }
};
