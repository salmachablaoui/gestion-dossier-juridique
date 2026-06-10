@extends('layouts.app')

@section('title', 'Détails honoraire - ANP Legal System')
@section('page-title', 'Détails de l\'honoraire')

@section('content')
<style>
    .details-container {
        max-width: 1000px;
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
        font-size: 1.3rem;
        color: #1e293b;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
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
    
    .btn-edit {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-left: 10px;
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
    
    .tranche-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .tranche-paye {
        background: #d1fae5;
        color: #065f46;
    }
    
    .tranche-partiel {
        background: #fef3c7;
        color: #92400e;
    }
    
    .tranche-impaye {
        background: #fee2e2;
        color: #991b1b;
    }
    
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        
        .tranche-item {
            flex-direction: column;
            gap: 8px;
            align-items: flex-start;
        }
        
        .details-header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
    }
</style>

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1><i class="fas fa-coins"></i> Honoraire - Dossier {{ $honoraire->dossier->numero_dossier }}</h1>
            <div>
                <a href="{{ route('honoraires.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <a href="{{ route('honoraires.edit', $honoraire->id) }}" class="btn-edit">
                    <i class="fas fa-edit"></i> Modifier
                </a>
            </div>
        </div>
        
        <div class="info-grid">
            <div class="info-field">
                <label>Dossier</label>
                <p>{{ $honoraire->dossier->numero_dossier }} - {{ Str::limit($honoraire->dossier->affaire, 50) }}</p>
            </div>
            <div class="info-field">
                <label>Avocat</label>
                <p>{{ $honoraire->avocat ? $honoraire->avocat->prenom . ' ' . $honoraire->avocat->nom : 'Non affecté' }}</p>
            </div>
            <div class="info-field">
                <label>Type de paiement</label>
                <p>2 tranches égales</p>
            </div>
            <div class="info-field">
                <label>Montant total</label>
                <p><strong>{{ number_format($honoraire->montant_total, 2) }} DH</strong></p>
            </div>
            <div class="info-field">
                <label>Montant payé</label>
                <p style="color: #10b981;"><strong>{{ number_format($honoraire->montant_paye, 2) }} DH</strong></p>
            </div>
            <div class="info-field">
                <label>Reste à payer</label>
                <p style="color: #dc2626;"><strong>{{ number_format($honoraire->reste_a_payer, 2) }} DH</strong></p>
            </div>
            <div class="info-field">
                <label>Statut</label>
                <p>
                    <span class="statut-badge statut-{{ $honoraire->statut }}">
                        @if($honoraire->statut === 'paye') Payé
                        @elseif($honoraire->statut === 'partiel') Paiement partiel
                        @else Impayé
                        @endif
                    </span>
                </p>
            </div>
            @if($honoraire->date_limite)
            <div class="info-field">
                <label>Date limite</label>
                <p>{{ $honoraire->date_limite->format('d/m/Y') }}</p>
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
            <label style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Détail des 2 tranches</label>
            <div class="tranches-card">
                <div class="tranche-item">
                    <span><strong>1ère tranche</strong></span>
                    <span>{{ number_format($honoraire->montant_tranche_1, 2) }} DH</span>
                    <span>Payé: {{ number_format($honoraire->paye_tranche_1, 2) }} DH</span>
                    <span class="tranche-status 
                        @if($honoraire->paye_tranche_1 >= $honoraire->montant_tranche_1) tranche-paye
                        @elseif($honoraire->paye_tranche_1 > 0) tranche-partiel
                        @else tranche-impaye
                        @endif">
                        @if($honoraire->paye_tranche_1 >= $honoraire->montant_tranche_1) Payé
                        @elseif($honoraire->paye_tranche_1 > 0) Partiel
                        @else Impayé
                        @endif
                    </span>
                </div>
                <div class="tranche-item">
                    <span><strong>2ème tranche</strong></span>
                    <span>{{ number_format($honoraire->montant_tranche_2, 2) }} DH</span>
                    <span>Payé: {{ number_format($honoraire->paye_tranche_2, 2) }} DH</span>
                    <span class="tranche-status 
                        @if($honoraire->paye_tranche_2 >= $honoraire->montant_tranche_2) tranche-paye
                        @elseif($honoraire->paye_tranche_2 > 0) tranche-partiel
                        @else tranche-impaye
                        @endif">
                        @if($honoraire->paye_tranche_2 >= $honoraire->montant_tranche_2) Payé
                        @elseif($honoraire->paye_tranche_2 > 0) Partiel
                        @else Impayé
                        @endif
                    </span>
                </div>
            </div>
        </div>
        
        @if($honoraire->notes)
        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
            <label style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Notes</label>
            <p style="margin-top: 8px; color: #64748b;">{{ $honoraire->notes }}</p>
        </div>
        @endif
    </div>
    
    <div class="details-card">
        <div class="info-grid">
            <div class="info-field">
                <label>Date de création</label>
                <p>{{ $honoraire->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="info-field">
                <label>Dernière modification</label>
                <p>{{ $honoraire->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection