<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $fillable = ['name', 'document_type', 'document_number', 'address', 'phone', 'email'];
}
