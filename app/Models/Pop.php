<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pop extends Model
{
    protected $fillable = ['code', 'name', 'city', 'uptime_percent', 'status'];

    public function routers(): HasMany
    {
        return $this->hasMany(Router::class);
    }

    public function olts(): HasMany
    {
        return $this->hasMany(OltDevice::class);
    }

    public function odps(): HasMany
    {
        return $this->hasMany(OdpDevice::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function psbRegistrations(): HasMany
    {
        return $this->hasMany(PsbRegistration::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
