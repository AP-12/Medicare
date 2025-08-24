<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicineDetail extends Model
{
    use HasFactory;
    protected $fillable = [
        'dosage', 'composition', 'manufacturer', 'expiry',
        'storage', 'prescription', 'side_effects'
    ];
     public function medicine()
    {
        return $this->hasOne(Medicine::class, 'details_id');
    }

}
