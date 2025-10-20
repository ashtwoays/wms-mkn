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
        Schema::create('sales_line', function (Blueprint $table) {
            $table->id();
            $table->integer('sales_id')->nullable()->unsigned();
            $table->string('sales_code', 20)->nullable();
            $table->integer('product_id')->nullable();
            $table->string('product_code', 60)->nullable();
            $table->double('qty')->nullable();
            $table->double('qty_remaining')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps(); 
            $table->softDeletes(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_line');
    }
};
