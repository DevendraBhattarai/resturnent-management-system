<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RestaurantTable extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'table_number',
        'seating_capacity',
        'location',
        'status',
        'is_active',
        'description',
        'minimum_order',
    ];

    protected $casts = [
        'seating_capacity' => 'integer',
        'is_active' => 'boolean',
        'minimum_order' => 'decimal:2',
    ];

    /**
     * Get the reservations for the table.
     */
    public function reservations()
    {
        return $this->hasMany(TableReservation::class);
    }

    /**
     * Get the current reservation (if any).
     */
    public function currentReservation()
    {
        return $this->hasOne(TableReservation::class)
            ->whereDate('reservation_date', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->latest();
    }

    /**
     * Scope a query to only include active tables.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include available tables.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Scope a query to filter by location.
     */
    public function scopeLocation($query, $location)
    {
        return $query->where('location', $location);
    }

    /**
     * Check if table is available at a specific date and time.
     */
    public function isAvailableAt($date, $time)
    {
        if (!$this->is_active || $this->status === 'maintenance') {
            return false;
        }

        return !$this->reservations()
            ->where('reservation_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereRaw("ABS(TIME_TO_SEC(TIMEDIFF(reservation_time, ?))) < 7200", [$time])
            ->exists();
    }

    /**
     * Get the table's status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'available' => 'green',
            'occupied' => 'blue',
            'reserved' => 'yellow',
            'maintenance' => 'red',
            default => 'gray',
        };
    }

    /**
     * Get the table's location label.
     */
    public function getLocationLabelAttribute()
    {
        return match($this->location) {
            'indoor' => 'Indoor',
            'outdoor' => 'Outdoor',
            'terrace' => 'Terrace',
            'private_room' => 'Private Room',
            default => ucfirst($this->location),
        };
    }
}
