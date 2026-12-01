<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
    public $timestamps = false;
    protected $fillable = ['order_id', 'active', 'archives'];
    protected $casts = [
        'active' => 'array',
        'archives' => 'array',
    ];
}
