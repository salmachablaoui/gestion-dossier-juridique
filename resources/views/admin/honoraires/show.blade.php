@extends('layouts.app')

@section('title', 'Détails honoraire - ANP Legal System')
@section('page-title', 'Détails de l\'honoraire')

@section('content')
<style>
    .details-container {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .details-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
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
        font-size: 1.2rem;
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
        margin-bottom: 4px;
    }
    
    .info-field p {
        font-size: 0.9rem;
        color: #1e293b;
        font-weight: 500;
    }
    
    .statut-badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .statut-paye {
        background: #d1fae5;
        color: #065f46;
    }
    
    .statut-partiel {
        background: #fef3c7;
        color: #92400e;
    }
    
    .statut-impaye {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .progress-large {
        background: #e2e8f0;
        border-radius: 20px;
        height: 20px;
        overflow: hidden;
        margin-top: 10px;
    }
    
    .progress-large-fill {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 20px;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 10px;
        color: white;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .tranches-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
    }
    
    .tranche-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .tranche-item:last-child {
        border-bottom: none;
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
    
    @media (max-width: 640px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .details-header {
            flex-direction: column;
            gap: 15px;
        }
    }
</style>

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1><i class="fas fa-coins"></i> Honoraire - Dossier {{ $honoraire->dossier->numero_dossier }}</h1>
            <a href="{{ route('admin.honoraires.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Retour à la liste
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