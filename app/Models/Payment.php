<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Backpack\CRUD\app\Models\Traits\CrudTrait;

class Payment extends Model
{
    use CrudTrait;

    protected $fillable = [
        'order_id',
        'proof',
        'status',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
