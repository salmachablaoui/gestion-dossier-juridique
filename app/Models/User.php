<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable as LaravelNotifiable;
use App\Traits\Notifiable; // ← Trait personnalisé pour les notifications métier

class User extends Authenticatable
{
    use HasFactory, LaravelNotifiable, Notifiable;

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
        'phone',
        'avatar',
        'settings',
        'last_login_at',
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
            'settings' => 'array',
            'last_login_at' => 'datetime',
        ];
    }

    // ─── RELATIONS ──────────────────────────────────────────

    public function dossiersCreated()
    {
        return $this->hasMany(Dossier::class, 'created_by');
    }

    public function documentsScanned()
    {
        return $this->hasMany(Document::class, 'scanne_par');
    }

    public function documentsValidated()
    {
        return $this->hasMany(Document::class, 'valide_par');
    }

    public function documentsRejected()
    {
        return $this->hasMany(Document::class, 'rejecteur_id');
    }

    // ─── NOTIFICATIONS MÉTIER ─────────────────────────────

    /**
     * Relation pour les notifications métier (via le trait)
     */
    public function systemNotifications()
    {
        return $this->hasMany(Notification::class)->latest();
    }

    // ─── SCOPES ─────────────────────────────────────────────

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeJuristes($query)
    {
        return $query->where('role', 'juriste');
    }

    public function scopeScans($query)
    {
        return $query->where('role', 'responsable_scan');
    }

    // ─── HELPERS ────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isJuriste(): bool
    {
        return $this->role === 'juriste';
    }

    public function isScan(): bool
    {
        return $this->role === 'responsable_scan';
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    // ─── REDIRECTION ────────────────────────────────────────────

    public function getDashboardRoute(): string
    {
        return match($this->role) {
            'admin' => route('dashboard'),
            'juriste' => route('dashboard'),
            'responsable_scan' => route('dashboard'),
            default => route('dashboard'),
        };
    }

    // ─── AVATAR ─────────────────────────────────────────────

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        $name = $this->name ?? 'User';
        $initials = collect(explode(' ', $name))
            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
            ->take(2)
            ->implode('');

        return 'https://ui-avatars.com/api/?name=' . urlencode($initials) . '&background=1e3a6e&color=fff&size=100';
    }

    public function getFullNameAttribute(): string
    {
        return $this->name ?? 'Utilisateur';
    }

    public function getFullNameWithRoleAttribute(): string
    {
        $roleLabels = [
            'admin' => 'Admin',
            'juriste' => 'Juriste',
            'responsable_scan' => 'Scan',
        ];

        $role = $roleLabels[$this->role] ?? $this->role;
        return $this->getFullNameAttribute() . ' (' . $role . ')';
    }
}