<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'name',
        'code',
        'category',
        'total_stock',
        'available_stock',
        'condition_good',
        'condition_damaged_light',
        'condition_damaged_heavy',
        'storage_location',
        'notes',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
