<?php

namespace App\Models;

use App\Traits\ModelEvents;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, ModelEvents, SoftDeletes;

    protected $fillable = [
        'uuid',
        'role_id',
        'department_id',
        'name',
        'username',
        'email',
        'phone',
        'password',
        'gender',
        'dob',
        'profile_image',
        'is_active',
        'email_verified_at',
        'created_by',
        'updated_by',
        'remember_token',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'dob' => 'date',
        ];
    }

    public function scopeNotAdmin($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', '!=', 'admin');
        });
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function getRole(): ?string
    {
        return $this->role?->name;
    }

    public function hasRole(string $roleName): bool
    {
        return strtolower($this->getRole()) === strtolower($roleName);
    }
}