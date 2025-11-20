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
        Schema::table('cart_items', function (Blueprint $table) {
            //
            $table->dropForeign('cart_items_product_id_foreign');
            $table->dropColumn('product_id');
            $table->foreignId('product_variant_id')->constrained('product_variants')->onDelete('cascade')->after('cart_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            //

        });
    }
};
