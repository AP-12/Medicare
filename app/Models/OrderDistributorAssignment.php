<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDistributorAssignment extends Model
{
    //
      protected $fillable = [
        'order_id',
        'distributor_id',
        'assigned_by',
    ];
    public function order()
{
    return $this->belongsTo(Order::class);
}

public function distributor()
{
    return $this->belongsTo(User::class, 'distributor_id');
}
}
