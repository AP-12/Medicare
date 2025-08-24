<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function distributor()
    {
        return $this->belongsTo(User::class, 'user_id')->whereHas('roles', function ($q) {
            $q->where('role_id', 2); // Only distributors
        });
    }
public function user()
{
    return $this->belongsTo(User::class);
}

public function address()
{
    return $this->hasOne(UserAddress::class, 'user_id', 'user_id');
}

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function assignedDistributor()
{
    return $this->hasOne(OrderDistributorAssignment::class, 'order_id');
}


}
