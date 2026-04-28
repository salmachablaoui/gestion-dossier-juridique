@extends('layouts.app')

@section('title', 'Détails du dossier - ANP Legal System')
@section('page-title', 'Détails du dossier')

@section('content')
<style>
    .details-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .details-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }
    
    .details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .details-header h1 {
        font-size: 1.5rem;
        color: #1e293b;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .info-field {
        margin-bottom: 16px;
    }
    
    .info-field label {
        display: block;
        font-size: 0.7rem;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    
    .info-field p {
        font-size: 0.9rem;
        color: #1e293b;
        font-weight: 500;
    }
    
    .section-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1e3a6e;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .stades-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 20px;
    }
    
    .stade-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        border: 1px solid #e2e8f0;
    }
    
    .stade-card h3 {
        color: #1e3a6e;
        margin-bottom: 12px;
        font-size: 1rem;
    }
    
    .seance-item {
        background: white;
        padding: 10px;
        margin-bottom: 8px;
        border-radius: 8px;
        border-left: 3px solid #2952a3;
    }
    
    .btn-back {
        background: #f1f5f9;
        color: #475569;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .stades-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1>{{ $dossier->numero_dossier }} - {{ $dossier->affaire }}</h1>
            <a href="{{ route('dossiers.index') }}" class="btn-back">
                ← Retour à la liste
            </a>
        </div>
        
        <div class="info-grid">
            <div class="info-field">
                <label>Numéro de dossier</label>
                <p>{{ $dossier->numero_dossier }}</p>
            </div>
            <div class="info-field">
                <label>Affaire</label>
                <p>{{ $dossier->affaire }}</p>
            </div>
            <div class="info-field">
                <label>Objet du litige</label>
                <p>{{ $dossier->objet_litige }}</p>
            </div>
            <div class="info-field">
                <label>Enjeu financier</label>
                <p>{{ $dossier->enjeu_formate }}</p>
            </div>
            <div class="info-field">
                <label>Avocat</label>
                <p>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</p>
            </div>
            <div class="info-field">
                <label>Stade actuel</label>
                <p>{{ $dossier->stade_label }}</p>
            </div>
            <div class="info-field">
                <label>Statut</label>
                <p>{{ $dossier->statut === 'en_cours' ? 'En cours' : ($dossier->statut === 'suspendu' ? 'Suspendu' : 'Clôturé') }}</p>
            </div>
            <div class="info-field">
                <label>Date de création</label>
                <p>{{ $dossier->date_creation->format('d/m/Y') }}</p>
            </div>
            @if($dossier->date_cloture)
            <div class="info-field">
                <label>Date de clôture</label>
                <p>{{ \Carbon\Carbon::parse($dossier->date_cloture)->format('d/m/Y') }}</p>
            </div>
            @endif
            @if($dossier->notes)
            <div class="info-field" style="grid-column: span 2;">
                <label>Notes</label>
                <p>{{ $dossier->notes }}</p>
            </div>
            @endif
        </div>
    </div>
    
    <div class="details-card">
        <div class="section-title">Étapes du dossier</div>
        <div class="stades-container">
            @php
                $stades = ['premiere_instance' => 'Première instance', 'appel' => 'Appel', 'cassation' => 'Cassation'];
            @endphp
            @foreach($stades as $key => $label)
            <div class="stade-card">
                <h3>{{ $label }}</h3>
                @php $stade = $dossier->stades->where('type', $key)->first(); @endphp
                @if($stade)
                    <p><strong>Statut:</strong> {{ $stade->statut === 'en_attente' ? 'En attente' : ($stade->statut === 'en_cours' ? 'En cours' : 'Terminé') }}</p>
                    @if($stade->date_debut)<p><strong>Début:</strong> {{ \Carbon\Carbon::parse($stade->date_debut)->format('d/m/Y') }}</p>@endif
                    @if($stade->date_fin)<p><strong>Fin:</strong> {{ \Carbon\Carbon::parse($stade->date_fin)->format('d/m/Y') }}</p>@endif
                    @if($stade->seances->count() > 0)
                        <div style="margin-top: 12px;">
                            <strong>Séances:</strong>
                            @foreach($stade->seances as $seance)
                                <div class="seance-item">
                                    <div>{{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/Y H:i') }}</div>
                                    <small>{{ Str::limit($seance->description, 50) }}</small>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <p>Non démarrée</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    
    <div class="details-card">
        <div class="section-title">Actions</div>
        <div style="display: flex; gap: 15px;">
            <a href="{{ route('dossiers.edit', $dossier->id) }}" class="btn-edit" style="background: #e2e8f0; color: #475569; padding: 10px 20px; border-radius: 8px; text-decoration: none;">Modifier le dossier</a>
            <a href="#" class="btn-add" style="background: #e2e8f0; color: #475569;" onclick="alert('Module en cours de développement')">Gérer les stades</a>
            <a href="#" class="btn-add" style="background: #e2e8f0; color: #475569;" onclick="alert('Module en cours de développement')">Gérer les séances</a>
        </div>
    </div>
</div>
@endsection