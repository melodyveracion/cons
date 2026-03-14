<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsolidatedItem extends Model
{
    protected $fillable = [
        'category_id',
        'item_name',
        'specifications',
        'unit',
        'total_quantity',
        'unit_price',
        'estimated_budget',
        'status',
        'created_by',
    ];
}
