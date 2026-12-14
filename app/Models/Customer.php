<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'customer_code',
        'name',
        'nik',
        'phone',
        'email',
        'address',
        'rt_rw',
        'village_district',
        'coordinates',
        'pop_id',
        'package_id',
        'olt_device_id',
        'odp_device_id',
        'service_type',
        'billing_scheme',
        'billing_day',
        'username',
        'password',
        'static_ip',
        'status',
        'ont_sn',
        'mac_address',
        'pon_port',
        'vlan_id',
        'signal_dbm',
        'activated_at',
        'next_due_date',
        'suspended_at',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
        'next_due_date' => 'datetime',
        'suspended_at' => 'datetime',
    ];

    public function pop(): BelongsTo
    {
        return $this->belongsTo(Pop::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function olt(): BelongsTo
    {
        return $this->belongsTo(OltDevice::class, 'olt_device_id');
    }

    public function odp(): BelongsTo
    {
        return $this->belongsTo(OdpDevice::class, 'odp_device_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function whatsappUrl(?string $message = null): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        $query = $message ? ('?text=' . urlencode($message)) : '';
        return "https://wa.me/{$digits}{$query}";
    }
}
