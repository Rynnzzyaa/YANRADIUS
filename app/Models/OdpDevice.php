<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OdpDevice extends Model
{
    protected $fillable = ['pop_id', 'olt_device_id', 'name', 'pon_port', 'capacity_ports', 'used_ports', 'coordinates', 'area_notes'];

    public function pop(): BelongsTo
    {
        return $this->belongsTo(Pop::class);
    }

    public function olt(): BelongsTo
    {
        return $this->belongsTo(OltDevice::class, 'olt_device_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function availablePorts(): int
    {
        return max(0, (int) $this->capacity_ports - (int) $this->used_ports);
    }
}
