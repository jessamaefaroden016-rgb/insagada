<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    use HasFactory;
    public function user() {
    return $this->belongsTo(User::class);
}
public function association() {
    return $this->belongsTo(TourGuideAssociation::class, 'association_id');
}
public function packages() {
    return $this->hasMany(TourPackage::class, 'guide_id');
}
}
