<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventJournalTable extends Model
{
    use SoftDeletes;
    protected $table = 'invent_journal_table';
    protected $guarded = [];

    // Relation into Invent Journal Trans
    public function inventJournalLines()
    {
        return $this->hasMany(InventJournalLines::class, 'journal_id', 'id');
    }
}
