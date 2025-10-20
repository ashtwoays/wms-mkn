<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventOnHand extends Model
{
    // view name
    protected $table = 'invent_on_hand'; 

    // view table doesn't have PK
    public $incrementing = false; 
    
    // view table doesn't have created at
    public $timestamps = false;

    protected $guarded = [];
}
