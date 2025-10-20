<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventJournalLines extends Model
{
    use SoftDeletes;
    protected $table = 'invent_journal_lines';
    protected $guarded = [];

    // Relation into inventJournalTable
    public function inventJournalTable()
    {
        return $this->belongsTo(InventJournalTable::class, 'journal_id');
    }

    // Relation into product table
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    // Relation into warehouse table
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'id');
    }
}
