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
        Schema::create('invent_journal_lines', function (Blueprint $table) {
            $table->id();
            $table->integer('journal_id');                  // ID inventory journal
            $table->string('journal_code', 20);             // nomor inventory journal
            $table->date('journal_date');                   // hanya tanggal
            $table->integer('product_id');                  // ID Product
            $table->string('product_code', 20);             // Code Product
            $table->integer('qty');                         // QTY Journal
            $table->integer('warehouse_id')->nullable();    // Warehouse ID
            $table->string('warehouse_code')->nullable();   // Warehouse Code
            $table->timestamps();
            $table->softDeletes(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invent_journal_lines');
    }
};
