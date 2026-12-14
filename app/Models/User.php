<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'shift_name',
        'shift_hours',
        'shift_location',
        'checkin_time',
        'attendance_status',
        'is_active',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function roleLabel(): string
    {
        return match ($this->role) {
            'super_admin' => 'Super Admin',
            'noc_teknisi' => 'NOC / Teknisi',
            'kasir_billing' => 'Kasir / Admin Billing',
            default => ucfirst($this->role),
        };
    }

    public function hasRole(array|string $roles): bool
    {
        $roles = (array) $roles;
        if ($this->role === 'super_admin') {
            return true;
        }
        return in_array($this->role, $roles, true);
    }
}
