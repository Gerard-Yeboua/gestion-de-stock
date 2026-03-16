<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relations
    public function stockEntries()
    {
        return $this->hasMany(StockEntry::class);
    }

    public function stockExits()
    {
        return $this->hasMany(StockExit::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // Méthodes de rôles
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isGestionnaire()
    {
        return $this->role === 'gestionnaire';
    }

    public function isCaissier()
    {
        return $this->role === 'caissier';
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public function hasPermission($permission)
    {
        $permissions = [
            'admin' => [
                'manage_users',
                'manage_categories',
                'manage_suppliers',
                'manage_products',
                'manage_entries',
                'manage_exits',
                'view_reports',
                'manage_settings',
                'manage_alerts'
            ],
            'gestionnaire' => [
                'manage_products',
                'manage_entries',
                'manage_suppliers',
                'view_stock',
                'manage_alerts',
                'view_reports'
            ],
            'caissier' => [
                'manage_exits',
                'view_products',
                'view_stock'
            ],
        ];

        return in_array($permission, $permissions[$this->role] ?? []);
    }

    // Scope
    public function scopeRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeActive($query)
    {
        return $query->whereNotNull('email_verified_at');
    }
}
