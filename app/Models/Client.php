<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_client',
        'port_id',
        'categorie_client',
        'activite_client',
        'type_client',
        'nom_client',
        'telephone',
        'telephone_secondaire',
        'email',
        'adresse',
        'ville',
        'pays',
        'nom_responsable',
        'telephone_responsable',
        'email_responsable',
        'statut',
        'created_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function port()
    {
        return $this->belongsTo(Port::class);
    }

    public function createur()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Accesseurs
    public function getStatutBadgeAttribute()
    {
        $badges = [
            'Actif' => '<span class="badge badge-success">Actif</span>',
            'Inactif' => '<span class="badge badge-danger">Inactif</span>',
            'Suspendu' => '<span class="badge badge-warning">Suspendu</span>',
        ];
        return $badges[$this->statut] ?? '<span class="badge badge-secondary">Inconnu</span>';
    }

    public function getCategorieBadgeAttribute()
    {
        $badges = [
            'Administratif' => '<span class="badge badge-primary">Administratif</span>',
            'Operationnel' => '<span class="badge badge-info">Operationnel</span>',
            'Ordinaire' => '<span class="badge badge-secondary">Ordinaire</span>',
        ];
        return $badges[$this->categorie_client] ?? '<span class="badge badge-secondary">Ordinaire</span>';
    }

    // Scopes
    public function scopeActif($query)
    {
        return $query->where('statut', 'Actif');
    }

    public function scopeByPort($query, $portId)
    {
        return $query->where('port_id', $portId);
    }

    // Auto-generation de la reference client
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($client) {
            if (empty($client->reference_client)) {
                $annee = date('Y');
                $mois = date('m');
                $dernier = static::whereYear('created_at', $annee)
                    ->whereMonth('created_at', $mois)
                    ->withTrashed()
                    ->count();
                $numero = str_pad($dernier + 1, 4, '0', STR_PAD_LEFT);
                $client->reference_client = 'CLT-' . $annee . $mois . '-' . $numero;
            }
        });
    }
}