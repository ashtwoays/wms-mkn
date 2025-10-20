<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventTrans extends Model
{
    use SoftDeletes;
    protected $table = 'inventory_transactions';
    protected $guarded = [];

    // Relation into product table
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    // Relation into warehouse table
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'wh_id', 'id');
    }
}
