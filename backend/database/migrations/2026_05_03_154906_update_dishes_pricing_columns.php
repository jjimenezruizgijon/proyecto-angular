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
        Schema::table('dishes', function (Blueprint $table) {
            $table->dropColumn('price');
            $table->decimal('price_tapa', 8, 2)->nullable();
            $table->decimal('price_media', 8, 2)->nullable();
            $table->decimal('price_plato', 8, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dishes', function (Blueprint $table) {
            $table->decimal('price', 8, 2)->default(0);
            $table->dropColumn('price_tapa');
            $table->dropColumn('price_media');
            $table->dropColumn('price_plato');
        });
    }
};
