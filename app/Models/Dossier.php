<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Dossier extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_dossier',
        'affaire',
        'objet_litige',
        'enjeu_financier',
                'statut',
        'avocat_id',
        'created_by',
        'date_creation',
        'date_cloture',
        'motif_cloture',
        'decision_finale',
        'notes',
        'partie_adverse_id',
        'partie_adverse_nom',
        'partie_adverse_type',
        'partie_adverse_infos',
    ];

    protected $casts = [
        'enjeu_financier' => 'string',
        'date_creation' => 'date',
        'date_cloture' => 'date',
    ];

// Relations
    public function avocat()
    {
        return $this->belongsTo(Avocat::class);
    }

    public function createur()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function stades()
    {
        return $this->hasMany(Stade::class);
    }

    public function seances()
    {
        return $this->hasMany(Seance::class);
    }
    
    public function honoraires()
    {
        return $this->hasMany(Honoraire::class);
    }
    
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function partieAdverse()
    {
        return $this->belongsTo(Client::class, 'partie_adverse_id');
    }

    // Accesseurs
    public function getPartieAdverseLabelAttribute()
    {
        if ($this->partie_adverse_id && $this->partieAdverse) {
            return $this->partieAdverse->nom_client;
        }
        if ($this->partie_adverse_nom) {
            return $this->partie_adverse_nom . ' (Nouveau)';
        }
        return 'Non renseigné';
    }

    public function getEnjeuFormateAttribute()
    {
                if (is_numeric($this->enjeu_financier)) {
            return number_format($this->enjeu_financier, 2) . ' DH';
        }
        return $this->enjeu_financier ?: '-';
    }

    public function getStatutBadgeAttribute()
    {
        $badges = [
            'en_cours' => '<span class="statut-badge statut-encours">En cours</span>',
            'suspendu' => '<span class="statut-badge statut-suspendu">Suspendu</span>',
            'cloture' => '<span class="statut-badge statut-cloture">Clôturé</span>'
        ];
        return $badges[$this->statut] ?? '';
    }

        public function getStadeActuelAttribute()
    {
        $stadeActuel = $this->stades()->where('statut', 'en_cours')->first();
        if ($stadeActuel) {
            return $stadeActuel->type_label;
        }
                $dernierStade = $this->stades()->latest()->first();
        return $dernierStade ? $dernierStade->type_label : 'Non défini';
    }

    // Méthodes de permissions
public function canBeModifiedBy($user)
{
    return $user->role === 'admin' || ($user->role === 'juriste' && $this->created_by === $user->id);
}

public function canBeDeletedBy($user)
    {
        return $user->role === 'admin' || ($user->role === 'juriste' && $this->created_by === $user->id);
    }

    public function canBeViewedBy($user)
{
    if ($user->role === 'admin') return true;
        if ($user->role === 'juriste') return $this->created_by === $user->id;
        if ($user->role === 'resposcan') return true;
        return false;
    }
    
    // Scopes
    public function scopeVisibleByUser($query, $user)
    {
        if ($user->role === 'admin') {
        return $query;
        }
        if ($user->role === 'juriste') {
            return $query->where('created_by', $user->id);
    }
    return $query;
}
}