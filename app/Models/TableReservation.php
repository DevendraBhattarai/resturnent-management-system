<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TableReservation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'restaurant_table_id',
        'reservation_number',
        'reservation_date',
        'reservation_time',
        'number_of_guests',
        'status',
        'special_requests',
        'customer_name',
        'customer_phone',
        'customer_email',
        'confirmed_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'number_of_guests' => 'integer',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    /**
     * Get the user that owns the reservation.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the restaurant table for the reservation.
     */
    public function restaurantTable()
    {
        return $this->belongsTo(RestaurantTable::class);
    }

    /**
     * Get the orders associated with this reservation.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope a query to only include pending reservations.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include confirmed reservations.
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope a query to only include upcoming reservations.
     */
    public function scopeUpcoming($query)
    {
        return $query->whereDate('reservation_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed']);
    }

    /**
     * Scope a query to only include today's reservations.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('reservation_date', today());
    }

    /**
     * Check if reservation is upcoming.
     */
    public function getIsUpcomingAttribute()
    {
        return $this->reservation_date >= today() && 
               in_array($this->status, ['pending', 'confirmed']);
    }

    /**
     * Check if reservation can be cancelled.
     */
    public function getCanBeCancelledAttribute()
    {
        return !in_array($this->status, ['completed', 'cancelled', 'no_show']) &&
               $this->reservation_date >= today();
    }

    /**
     * Get the reservation's status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'yellow',
            'confirmed' => 'green',
            'cancelled' => 'red',
            'completed' => 'blue',
            'no_show' => 'gray',
            default => 'gray',
        };
    }

    /**
     * Get formatted reservation date and time.
     */
    public function getFormattedDateTimeAttribute()
    {
        return $this->reservation_date->format('M d, Y') . ' at ' . 
               date('g:i A', strtotime($this->reservation_time));
    }

    /**
     * Boot method to handle model events.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($reservation) {
            if (empty($reservation->reservation_number)) {
                $reservation->reservation_number = 'RES-' . strtoupper(uniqid());
            }
        });
    }
}
