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
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 50)->nullable();
            $table->string('sub_reference_code', 50)->nullable();
            $table->date('trans_date')->nullable();
            $table->string('trans_type', 30)->nullable();
            $table->integer('product_id')->nullable();
            $table->string('product_code', 20)->nullable();
            $table->double('qty')->nullable();
            $table->integer('wh_id')->nullable();
            $table->string('wh_code', 20)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};
