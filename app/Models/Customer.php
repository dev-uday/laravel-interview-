<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    const UPDATED_AT = null;
    protected $fillable = ['email', 'password'];
    protected $hidden = ['password'];
}
