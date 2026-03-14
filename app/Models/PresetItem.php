<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PresetItem extends Model
{
    use SoftDeletes;

    protected $table = 'preset_items';

    protected $fillable = [
        'category_id',
        'part_label',
        'item_name',
        'unit',
        'price',
    ];
}
