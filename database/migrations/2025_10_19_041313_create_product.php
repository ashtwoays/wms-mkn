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
        Schema::create('product', function (Blueprint $table) {
            $table->id(); // id 
            $table->string('product_code', 20)->unique(); // kode produk
            $table->string('product_name', 60); // nama produk
            $table->string('product_sku', 60)->nullable(); // sku
            $table->integer('product_stock')->default(0); // produk 
            $table->integer('product_stock_reserve')->default(0); // produk 
            $table->integer('product_stock_available')->default(0); // produk 
            $table->string('product_location', 60)->nullable(); // lokasi produk
            $table->text('product_image')->nullable(); // image, bisa kosong
            $table->timestamps(); // created_at & updated_at
            $table->softDeletes(); // deleted_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
