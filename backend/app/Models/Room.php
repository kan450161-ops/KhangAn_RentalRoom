<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'landlord_id',
        'title',
        'description',
        'price',
        'area',
        'address',
        'province',
        'district',
        'ward',
        'latitude',
        'longitude',
        'max_people',
        'status',
        'approval_status',
        'rejection_reason',
    ];

    protected $casts = [
        'price' => 'float',
        'area' => 'float',
        'latitude' => 'float',
        'longitude' => 'float',
        'max_people' => 'integer',
    ];

    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function images()
    {
        return $this->hasMany(RoomImage::class, 'room_id');
    }

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'room_amenities', 'room_id', 'amenity_id');
    }

    public function appointments()
    {
        return $this->hasMany(ViewingAppointment::class, 'room_id');
    }

    public function rentalRequests()
    {
        return $this->hasMany(RentalRequest::class, 'room_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'room_id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'room_id');
    }
}
