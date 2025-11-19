<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourPackage extends Model
{
    use HasFactory;
    public function spot() {
    return $this->belongsTo(TouristSpot::class, 'tourist_spot_id');
}
public function guide() {
    return $this->belongsTo(Guide::class, 'guide_id');
}

}
