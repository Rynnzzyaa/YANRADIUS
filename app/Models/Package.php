<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'price',
        'include_ppn',
        'ppn_percent',
        'rate_limit',
        'burst_limit',
        'priority',
        'ip_pool',
        'validity_days',
        'session_timeout',
        'mikrotik_group',
        'is_isolir_profile',
        'isolir_redirect_url',
        'is_active',
    ];

    protected $casts = [
        'include_ppn' => 'boolean',
        'is_isolir_profile' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(HotspotVoucher::class);
    }

    public function totalWithPpn(): int
    {
        if (!$this->include_ppn) {
            return (int) $this->price;
        }
        return (int) round($this->price * (1 + ($this->ppn_percent / 100)));
    }

    public function radiusRateLimitValue(): string
    {
        if ($this->burst_limit) {
            return trim("{$this->rate_limit} {$this->burst_limit} {$this->priority}");
        }
        return $this->rate_limit;
    }
}
