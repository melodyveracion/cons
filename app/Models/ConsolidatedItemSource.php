<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsolidatedItemSource extends Model
{
    protected $fillable = [
        'consolidated_item_id',
        'purchase_request_id',
        'purchase_request_item_id',
        'source_quantity',
        'source_amount',
    ];
}
