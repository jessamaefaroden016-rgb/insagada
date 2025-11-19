<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    public function user() { return $this->belongsTo(User::class); }
public function package() { return $this->belongsTo(TourPackage::class, 'tour_package_id'); }
public function accommodation() { return $this->belongsTo(Accommodation::class, 'accommodation_id'); }
public function guide() { return $this->belongsTo(Guide::class); }
}
