@extends('layouts.app')

@section('title', 'Détails honoraire - ANP Legal System')
@section('page-title', 'Détails de l\'honoraire')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite('resources/css/honoraires.css')

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1><i class="fas fa-coins"></i> Honoraire - Dossier {{ $honoraire->dossier->numero_dossier }}</h1>
            <a href="{{ route('admin.honoraires.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
        
        <div class="info-grid">
            <div class="info-field">
                <label>Dossier</label>
                <p>{{ $honoraire->dossier->numero_dossier }} - {{ $honoraire->dossier->affaire }}</p>
            </div>
            <div class="info-field">
                <label>Avocat</label>
                <p>{{ $honoraire->avocat ? $honoraire->avocat->prenom . ' ' . $honoraire->avocat->nom : 'Non affecté' }}</p>
            </div>
            <div class="info-field">
                <label>Montant total</label>
                <p><strong>{{ number_format($honoraire->montant_total, 2) }} DH</strong></p>
            </div>
            <div class="info-field">
                <label>Montant payé</label>
                <p>{{ number_format($honoraire->montant_paye, 2) }} DH</p>
            </div>
            <div class="info-field">
                <label>Reste à payer</label>
                <p>{{ number_format($honoraire->reste_a_payer, 2) }} DH</p>
            </div>
            <div class="info-field">
                <label>Statut</label>
                <p>
                    <span class="statut-badge statut-{{ $honoraire->statut }}">
                        {{ $honoraire->statut === 'paye' ? 'Payé' : ($honoraire->statut === 'partiel' ? 'Paiement partiel' : 'Impayé') }}
                    </span>
                </p>
            </div>
            <div class="info-field">
                <label>Date de création</label>
                <p>{{ $honoraire->created_at->format('d/m/Y H:i') }}</p>
            </div>
            @if($honoraire->date_limite)
            <div class="info-field">
                <label>Date limite</label>
                <p>{{ $honoraire->date_limite->format('d/m/Y') }}</p>
            </div>
            @endif
            @if($honoraire->notes)
            <div class="info-field">
                <label>Notes</label>
                <p>{{ $honoraire->notes }}</p>
            </div>
            @endif
        </div>
        
        <div style="margin-top: 24px;">
            <label style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Avancement du paiement</label>
            <div class="progress-large">
                <div class="progress-large-fill" style="width: {{ $honoraire->pourcentage_paye }}%;">
                    {{ $honoraire->pourcentage_paye }}%
                </div>
            </div>
        </div>
        
        <div style="margin-top: 24px;">
            <label style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Détail des tranches</label>
            <div class="tranches-card">
                <div class="tranche-item">
                    <span><strong>1ère tranche</strong></span>
                    <span>{{ number_format($honoraire->montant_tranche_1, 2) }} DH</span>
                    <span>Payé: {{ number_format($honoraire->paye_tranche_1, 2) }} DH</span>
                </div>
                <div class="tranche-item">
                    <span><strong>2ème tranche</strong></span>
                    <span>{{ number_format($honoraire->montant_tranche_2, 2) }} DH</span>
                    <span>Payé: {{ number_format($honoraire->paye_tranche_2, 2) }} DH</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection