<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'tenant_id',
        'appointment_id',
        'desired_move_in_date',
        'message',
        'status',
        'admin_note',
    ];

    protected $casts = [
        'desired_move_in_date' => 'date',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function appointment()
    {
        return $this->belongsTo(ViewingAppointment::class, 'appointment_id');
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
