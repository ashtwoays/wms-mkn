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
        Schema::create('sales_table', function (Blueprint $table) {
            $table->id();
            $table->string('sales_code', 20)->nullable();
            $table->date('trans_date')->nullable();
            $table->text('description')->nullable();
            $table->string('cust_name', 20)->nullable();
            $table->string('sales_status', 20)->nullable();
            $table->integer('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes(); // deleted_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_table');
    }
};
