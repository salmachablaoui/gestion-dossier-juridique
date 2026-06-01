@extends('layouts.app')

@section('title', 'Détails avocat - ANP Legal System')

@section('content')
@vite('resources/css/avocats.css')

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <div class="details-avatar">
                {{ substr($avocat->prenom, 0, 1) }}{{ substr($avocat->nom, 0, 1) }}
            </div>
            <div>
                <h1>{{ $avocat->prenom }} {{ $avocat->nom }}</h1>
                <span class="statut-badge statut-{{ $avocat->statut }}">
                    {{ $avocat->statut === 'actif' ? 'Actif' : 'Inactif' }}
                </span>
            </div>
        </div>
        
        <div class="info-grid">
            <div class="info-field">
                <label>Email</label>
                <p>{{ $avocat->email }}</p>
            </div>
            <div class="info-field">
                <label>Téléphone</label>
                <p>{{ $avocat->telephone ?? 'Non renseigné' }}</p>
            </div>
            <div class="info-field">
                <label>Spécialité</label>
                <p>{{ $avocat->specialite ?? 'Non renseignée' }}</p>
            </div>
            <div class="info-field">
                <label>Numéro de barreau</label>
                <p>{{ $avocat->numero_barreau ?? 'Non renseigné' }}</p>
            </div>
            <div class="info-field">
                <label>Ville</label>
                <p>{{ $avocat->ville ?? 'Non renseignée' }}</p>
            </div>
            <div class="info-field">
                <label>Honoraire de base</label>
                <p>{{ $avocat->honoraire_base ? number_format($avocat->honoraire_base, 2) . ' DH' : 'Non défini' }}</p>
            </div>
            <div class="info-field">
                <label>Date de création</label>
                <p>{{ $avocat->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="info-field">
                <label>Dernière modification</label>
                <p>{{ $avocat->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        
        @if($avocat->adresse)
        <div class="info-field-full">
            <label>Adresse</label>
            <p>{{ $avocat->adresse }}</p>
        </div>
        @endif
        
        @if($avocat->notes)
        <div class="info-field-full">
            <label>Notes</label>
            <p>{{ $avocat->notes }}</p>
        </div>
        @endif
        
        <div class="details-actions">
            <a href="{{ route('admin.avocats.edit', $avocat->id) }}" class="btn-primary">Modifier</a>
            <a href="{{ route('admin.avocats.index') }}" class="btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection