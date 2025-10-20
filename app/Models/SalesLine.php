<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesLine extends Model
{
    use SoftDeletes;
    protected $table = 'sales_line';
    protected $guarded = [];

    // Relation into product table
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
