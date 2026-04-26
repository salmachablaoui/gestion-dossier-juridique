<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'phone',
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
        ];
    }
    
    // Rôle helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isJuriste(): bool
    {
        return $this->role === 'juriste';
    }

    public function isResponsableScan(): bool
    {
        return $this->role === 'responsable_scan';
    }

    public function getDashboardRoute(): string
    {
        return match($this->role) {
            'admin' => '/admin/dashboard',
            'juriste' => '/juriste/dashboard',
            'responsable_scan' => '/scan/dashboard',
            default => '/dashboard',
        };
    }
}