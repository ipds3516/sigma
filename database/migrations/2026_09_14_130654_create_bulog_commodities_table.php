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
        Schema::create('bulog_commodities', function (Blueprint $table) {
            $table->id();
            $table->string('alias_name')->nullable();
            $table->foreignId('variant_id')->constrained('variants')->cascadeOnDelete();
            $table->decimal('het', 12, 2)->default(0);
            $table->string('key_name')->unique(); // 'premium', 'medium', 'sphp', 'minyakita'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulog_commodities');
    }
};
