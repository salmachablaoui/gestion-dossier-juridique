@extends('layouts.app')

@section('title', 'Détails du dossier - ' . $dossier->numero_dossier)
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
    
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1e3a6e;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .documents-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .document-item {
        background: #f8fafc;
        border-radius: 8px;
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .honoraire-item {
        background: #f8fafc;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 10px;
    }
    
    .btn-back {
        background: #f1f5f9;
        color: #475569;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
    }
    
    .btn-view {
        background: #1e3a6e;
        color: white;
        padding: 4px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.7rem;
    }
    
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1><i class="fas fa-folder-open"></i> Dossier {{ $dossier->numero_dossier }}</h1>
            <a href="{{ route('admin.dossiers.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Retour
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
                <p>{{ number_format($dossier->enjeu_financier, 2) }} DH</p>
            </div>
            <div class="info-field">
                <label>Avocat</label>
                <p>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</p>
            </div>
            <div class="info-field">
                <label>Juriste créateur</label>
                <p>{{ $dossier->createur->name ?? '-' }}</p>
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
            <div class="info-field">
                <label>Notes</label>
                <p>{{ $dossier->notes }}</p>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Documents -->
    <div class="details-card">
        <div class="section-title">
            <i class="fas fa-file-pdf"></i> Documents
            <span style="font-size: 0.8rem; font-weight: normal; margin-left: 10px;">Total: {{ $dossier->documents->count() }}</span>
        </div>
        <div class="documents-list">
            @forelse($dossier->documents as $document)
            <div class="document-item">
                <div>
                    <strong>{{ $document->type_label }}</strong>
                    <span style="font-size: 0.7rem; color: #64748b; margin-left: 10px;">{{ $document->created_at->format('d/m/Y') }}</span>
                </div>
                <div>
                    @if($document->statut === 'valide')
                        <span style="color: #10b981;">✓ Validé</span>
                    @elseif($document->statut === 'scanne')
                        <span style="color: #f59e0b;">⏳ Scanné</span>
                    @else
                        <span style="color: #ef4444;">⏳ En attente</span>
                    @endif
                    @if($document->chemin_fichier)
                        <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-view">
                            <i class="fas fa-eye"></i> Voir
                        </a>
                    @endif
                </div>
            </div>
            @empty
            <p style="text-align: center; color: #94a3b8;">Aucun document</p>
            @endforelse
        </div>
    </div>
    
    <!-- Honoraires -->
    <div class="details-card">
        <div class="section-title">
            <i class="fas fa-coins"></i> Honoraires
            <span style="font-size: 0.8rem; font-weight: normal; margin-left: 10px;">Total: {{ number_format($dossier->honoraires->sum('montant_total'), 2) }} DH</span>
        </div>
        @forelse($dossier->honoraires as $honoraire)
        <div class="honoraire-item">
            <div>
                <strong>Montant: {{ number_format($honoraire->montant_total, 2) }} DH</strong>
                <div style="font-size: 0.75rem;">Payé: {{ number_format($honoraire->montant_paye, 2) }} DH | Reste: {{ number_format($honoraire->reste_a_payer, 2) }} DH</div>
            </div>
            <div>
                <span class="statut-badge statut-{{ $honoraire->statut }}">
                    {{ $honoraire->statut === 'paye' ? 'Payé' : ($honoraire->statut === 'partiel' ? 'Partiel' : 'Impayé') }}
                </span>
            </div>
        </div>
        @empty
        <p style="text-align: center; color: #94a3b8;">Aucun honoraire</p>
        @endforelse
    </div>
</div>
@endsection