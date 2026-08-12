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
        Schema::create('daily_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variant_id')->constrained()->restrictOnDelete();
            $table->foreignId('region_id')->constrained()->restrictOnDelete();
            $table->date('tanggal');
            $table->decimal('harga', 12, 2)->nullable();
            $table->string('source')->nullable();
            $table->timestamps();

            $table->unique(['variant_id', 'region_id', 'tanggal']);
            $table->index('tanggal');
            $table->index(['region_id', 'tanggal']);
            $table->index(['variant_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_prices');
    }
};
