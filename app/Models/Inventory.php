<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [
        'category_id',
        'item_name',
        'unit',
        'quantity_on_hand',
        'last_delivery_id',
    ];
}
