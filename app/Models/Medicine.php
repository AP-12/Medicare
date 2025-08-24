<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 'company', 'price', 'mrp', 'image', 'description',
        'category', 'discount', 'rating', 'type', 'details_id'
    ];

        public function details()
    {
        return $this->belongsTo(MedicineDetail::class, 'details_id');
    }

    public function benefits()
    {
        return $this->hasMany(MedicineBenefit::class);
    }

}
