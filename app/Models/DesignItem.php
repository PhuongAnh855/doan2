<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignItem extends Model
{
    protected $fillable = ['design_id', 'furniture_item_id', 'pos_x', 'pos_y', 'rotation', 'quantity', 'price_at_design', 'color'];

    public function furnitureItem()
    {
        return $this->belongsTo(FurnitureItem::class);
    }
}