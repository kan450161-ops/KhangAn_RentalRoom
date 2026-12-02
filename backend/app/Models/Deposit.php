<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'rental_request_id',
        'amount',
        'payment_method',
        'transaction_code',
        'status',
        'deposited_at',
        'confirmed_at',
        'admin_note',
        'created_at',
    ];

    protected $casts = [
        'amount' => 'float',
        'deposited_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    public function rentalRequest()
    {
        return $this->belongsTo(RentalRequest::class);
    }
}
