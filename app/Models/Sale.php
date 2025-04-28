<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'customer_id',
        'user_id',
        'receipt_type',
        'receipt_series',
        'receipt_number',
        'datetime',
        'tax',
        'total',
        'status'
    ];
}
