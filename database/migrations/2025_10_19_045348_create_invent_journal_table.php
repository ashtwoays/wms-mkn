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
        Schema::create('invent_journal_table', function (Blueprint $table) {
            $table->id();
            $table->string('journal_code', 20)->unique();       // nomor inventory journal
            $table->date('journal_date');                       // hanya tanggal
            $table->string('description', 100)->nullable();     // description
            $table->integer('warehouse_id')->nullable();        // Warehouse ID
            $table->string('warehouse_code')->nullable();       // Warehouse Code
            $table->string('post_status', 30)->nullable();      // Journal status
            $table->string('posted_by', 100)->nullable();       // Posted By
            $table->string('created_by', 100)->nullable();      // created_by
            $table->timestamps();
            $table->softDeletes(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invent_journal_table');
    }
};
