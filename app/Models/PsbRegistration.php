<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PsbRegistration extends Model
{
    protected $fillable = [
        'registration_code',
        'full_name',
        'nik',
        'whatsapp',
        'address',
        'rt_rw',
        'village_district',
        'coordinates',
        'maps_link',
        'pop_id',
        'package_id',
        'billing_scheme',
        'billing_day',
        'status',
        'technician_name',
        'survey_date',
        'customer_id',
        'notes',
    ];

    protected $casts = [
        'survey_date' => 'date',
    ];

    public function pop(): BelongsTo
    {
        return $this->belongsTo(Pop::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
