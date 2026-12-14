<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OltDevice extends Model
{
    protected $fillable = ['pop_id', 'name', 'vendor', 'ip_address', 'pon_ports', 'uplink_router', 'status'];

    public function pop(): BelongsTo
    {
        return $this->belongsTo(Pop::class);
    }

    public function odps(): HasMany
    {
        return $this->hasMany(OdpDevice::class);
    }
}
