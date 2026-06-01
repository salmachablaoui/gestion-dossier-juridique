@extends('layouts.app')

@section('title', 'Details client - Admin')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite('resources/css/clients.css')

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1>{{ $client->reference_client }} - {{ $client->nom_client }}</h1>
            <a href="{{ route('admin.clients.index') }}" class="btn-back">← Retour</a>
        </div>
        
        <div class="info-grid">
            <div class="info-field">
                <label>Reference client</label>
                <p>{{ $client->reference_client }}</p>
            </div>
            <div class="info-field">
                <label>Port</label>
                <p>{{ $client->port->nom ?? '-' }} ({{ $client->port->ville ?? '-' }})</p>
            </div>
            <div class="info-field">
                <label>Categorie</label>
                <p>
                    <span class="badge {{ $client->categorie_client === 'Administratif' ? 'badge-primary' : ($client->categorie_client === 'Operationnel' ? 'badge-info' : 'badge-secondary') }}">
                        {{ $client->categorie_client }}
                    </span>
                </p>
            </div>
            <div class="info-field">
                <label>Type client</label>
                <p>{{ $client->type_client }}</p>
            </div>
            <div class="info-field">
                <label>Nom client</label>
                <p>{{ $client->nom_client }}</p>
            </div>
            <div class="info-field">
                <label>Activite client</label>
                <p>{{ $client->activite_client ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Telephone</label>
                <p>{{ $client->telephone ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Telephone secondaire</label>
                <p>{{ $client->telephone_secondaire ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Email</label>
                <p>{{ $client->email ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Ville</label>
                <p>{{ $client->ville ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Pays</label>
                <p>{{ $client->pays ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Adresse</label>
                <p>{{ $client->adresse ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Statut</label>
                <p>
                    <span class="badge {{ $client->statut === 'Actif' ? 'badge-success' : ($client->statut === 'Inactif' ? 'badge-danger' : 'badge-warning') }}">
                        {{ $client->statut }}
                    </span>
                </p>
            </div>
            <div class="info-field">
                <label>Date creation</label>
                <p>{{ $client->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        
        @if($client->nom_responsable || $client->telephone_responsable || $client->email_responsable)
        <div class="section-title">Responsable</div>
        <div class="info-grid">
            <div class="info-field">
                <label>Nom responsable</label>
                <p>{{ $client->nom_responsable ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Telephone responsable</label>
                <p>{{ $client->telephone_responsable ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Email responsable</label>
                <p>{{ $client->email_responsable ?? '-' }}</p>
            </div>
        </div>
        @endif
        
        <div class="detail-actions">
            <a href="{{ route('admin.clients.edit', $client->id) }}" class="btn-primary">Modifier</a>
            <a href="{{ route('admin.clients.index') }}" class="btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection