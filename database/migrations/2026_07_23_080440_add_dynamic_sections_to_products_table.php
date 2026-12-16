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
        Schema::table('products', function (Blueprint $table) {
            $table->json('benefits')->nullable();
            $table->json('how_it_works')->nullable();
            $table->json('product_specifications')->nullable();
            $table->json('recommended_crops')->nullable();
            $table->json('application_methods')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'benefits',
                'how_it_works',
                'product_specifications',
                'recommended_crops',
                'application_methods'
            ]);
        });
    }
};
