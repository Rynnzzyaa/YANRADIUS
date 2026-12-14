<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotspotVoucher extends Model
{
    protected $fillable = [
        'batch_code',
        'code',
        'password',
        'package_id',
        'pop_id',
        'price',
        'status',
        'reseller_name',
        'activated_at',
        'expires_at',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function pop(): BelongsTo
    {
        return $this->belongsTo(Pop::class);
    }
}
