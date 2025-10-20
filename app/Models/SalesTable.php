<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesTable extends Model
{
    use SoftDeletes;
    protected $table = 'sales_table';
    protected $guarded = [];

    // Relation into Sales Line
    public function salesLine()
    {
        return $this->hasMany(SalesLine::class, 'sales_id', 'id');
    }
}
