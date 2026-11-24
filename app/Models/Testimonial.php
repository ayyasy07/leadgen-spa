<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'booking_id', 'name', 'role', 'rating', 'message', 'photo', 'is_active', 'status', 'is_edited',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_edited' => 'boolean',
        'rating'    => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}