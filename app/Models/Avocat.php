<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avocat extends Model
{
    use HasFactory;

    protected $table = 'avocats';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'adresse',
        'specialite',
        'numero_barreau',
        'ville',
        'statut',
        'honoraire_base',
        'notes'
    ];

    protected $casts = [
        'honoraire_base' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Accesseur pour le nom complet
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    // Scope pour les avocats actifs
    public function scopeActif($query)
    {
        return $query->where('statut', 'actif');
    }

    // Scope pour les avocats inactifs
    public function scopeInactif($query)
    {
        return $query->where('statut', 'inactif');
    }

    // Scope par spécialité
    public function scopeSpecialite($query, $specialite)
    {
        return $query->where('specialite', $specialite);
    }
}