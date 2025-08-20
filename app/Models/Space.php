<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Space extends Model
{
     protected $fillable = [
        'name',
        'type',
        'capacity',
        'price',
        'vip_price',
        'description',
        'adress',
        'available',
        'is_vip',
        'vip_services',
        'vip_description',
        'image',
    ];

    protected $casts = [
        'vip_services' => 'array',
        'is_vip' => 'boolean',
        'available' => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Check if space has active bookings (paid or pending)
     */
    public function hasActiveBookings()
    {
        return $this->bookings()
            ->whereIn('payment_status', ['paid', 'pending'])
            ->where('end_time', '>', now())
            ->exists();
    }

    /**
     * Update availability based on active bookings
     */
    public function updateAvailability()
    {
        $hasActive = $this->hasActiveBookings();

        // Si il y a des réservations actives, marquer comme indisponible
        // Si pas de réservations actives, marquer comme disponible
        $this->update(['available' => !$hasActive]);

        return $this;
    }

    /**
     * Get the effective price based on VIP status
     */
    public function getEffectivePrice($isVip = false)
    {
        if ($isVip && $this->is_vip && $this->vip_price) {
            return $this->vip_price;
        }
        return $this->price;
    }

    /**
     * Get VIP services as a formatted list
     */
    public function getVipServicesList()
    {
        if (!$this->is_vip || !$this->vip_services) {
            return [];
        }
        return $this->vip_services;
    }

    /**
     * Check if space has VIP services
     */
    public function hasVipServices()
    {
        return $this->is_vip && !empty($this->vip_services);
    }
}
