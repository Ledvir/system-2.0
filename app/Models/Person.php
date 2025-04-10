<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Person extends Model
{
    protected $fillable = ['name', 'document_type', 'document_number', 'address', 'phone', 'email'];

    public function supplier(): HasOne
    {
        return $this->hasOne(Supplier::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}
