<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ViewingAppointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'tenant_id',
        'appointment_date',
        'message',
        'status',
        'landlord_note',
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function rentalRequests()
    {
        return $this->hasMany(RentalRequest::class, 'appointment_id');
    }
}
