<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    const UPDATED_AT = null;
    protected $fillable = ['product_id', 'customer_id', 'total_amount', 'method', 'address'];
}
