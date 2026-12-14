<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_code',
        'pop_id',
        'customer_id',
        'title',
        'category',
        'priority',
        'status',
        'assignee',
        'notes',
    ];

    public function pop(): BelongsTo
    {
        return $this->belongsTo(Pop::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
