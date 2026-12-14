<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'customer_id',
        'package_id',
        'period_label',
        'subtotal',
        'ppn_amount',
        'amount',
        'is_prorated',
        'due_date',
        'status',
        'paid_at',
        'payment_method',
        'payment_proof',
        'notes',
    ];

    protected $casts = [
        'is_prorated' => 'boolean',
        'due_date' => 'date',
        'paid_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
