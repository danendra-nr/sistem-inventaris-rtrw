<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $fillable = [
        'borrower_name',
        'borrower_phone',
        'borrower_rt_rw',
        'item_id',
        'quantity',
        'borrow_date',
        'return_date_plan',
        'returned_date',
        'status',
        'notes',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
