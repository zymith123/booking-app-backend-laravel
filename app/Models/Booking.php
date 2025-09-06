<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'service_id',
        'customer_name',
        'customer_email',
        'booking_date',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'booking_date' => 'datetime',
    ];

    /**
     * Relationship: A booking belongs to a service.
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
