<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'firstName',
        'lastName',
        'phone',
        'companyName',
        'email',
        'password',
        'is_admin',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'status' => 'string',
        ];
    }

    // Helper method to check if user is admin
    public function isAdmin(): bool
    {
        return $this->is_admin || $this->hasRole('Super Admin');
    }

    // Scope for admin users
    public function scopeAdmins($query)
    {
        return $query->where('is_admin', true);
    }
    // In User model
public function getFullNameAttribute()
{
    return $this->firstName . ' ' . $this->lastName;
}

public function staffProfile(): \Illuminate\Database\Eloquent\Relations\HasOne
{
    return $this->hasOne(StaffProfile::class);
}
}