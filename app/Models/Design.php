<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Design extends Model
{
    protected $fillable = ['title', 'room_width', 'room_length', 'total_cost', 'floor_color', 'wall_border_color'];

    public function items()
    {
        return $this->hasMany(DesignItem::class);
    }
}