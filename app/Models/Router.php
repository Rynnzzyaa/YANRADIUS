<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Router extends Model
{
    protected $fillable = [
        'pop_id',
        'name',
        'nas_ip',
        'radius_secret',
        'api_port',
        'ssh_port',
        'coa_port',
        'description',
        'auth_latency_ms',
        'status',
        'last_test_status',
        'last_tested_at',
    ];

    protected $casts = [
        'last_tested_at' => 'datetime',
    ];

    public function pop(): BelongsTo
    {
        return $this->belongsTo(Pop::class);
    }
}
