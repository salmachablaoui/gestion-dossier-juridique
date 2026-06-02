@extends('layouts.app')

@section('title', 'Détails du dossier - ' . $dossier->numero_dossier)
@section('page-title', 'Détails du dossier')

@section('content')
@vite('resources/css/dossiers.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1>Dossier {{ $dossier->numero_dossier }}</h1>
            <a href="{{ route('admin.dossiers.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
        
        @php
            $stadeActuel = $dossier->stades->sortByDesc('created_at')->first();
            $stadeType = $stadeActuel ? $stadeActuel->type : null;
            
            // === LOGIQUE CORRIGÉE POUR LA PARTIE ADVERSE ===
            $partieAdverseText = '';
            $partieAdverseType = '';
            
            if ($dossier->partie_adverse_id && $dossier->partieAdverse) {
                $partieAdverseText = $dossier->partieAdverse->nom_client;
                $partieAdverseType = 'client';
            } elseif ($dossier->partie_adverse_nom && !empty($dossier->partie_adverse_nom)) {
                $partieAdverseText = $dossier->partie_adverse_nom;
                $partieAdverseType = 'nouveau';
            } elseif ($dossier->partie_adverse_infos && !empty($dossier->partie_adverse_infos)) {
                $partieAdverseText = $dossier->partie_adverse_infos;
                $partieAdverseType = 'externe';
            } else {
                $partieAdverseText = 'Non spécifié';
                $partieAdverseType = '';
            }
        @endphp
        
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
                <p>{{ $dossier->enjeu_financier ?: 'Non spécifié' }}</p>
            </div>
            <div class="info-field">
                <label>Avocat</label>
                <p>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</p>
            </div>
            <div class="info-field">
                <label>Juriste créateur</label>
                <p>{{ $dossier->createur ? $dossier->createur->name : '-' }}</p>
            </div>
            <div class="info-field">
                <label>Partie adverse</label>
                <p>
                    @if($partieAdverseType)
                        <span class="badge" style="margin-right: 8px; {{ 
                            $partieAdverseType == 'client' ? 'background: #dbeafe; color: #1e40af;' : 
                            ($partieAdverseType == 'nouveau' ? 'background: #d1fae5; color: #065f46;' : 
                            'background: #fef3c7; color: #92400e;') 
                        }}">
                            @if($partieAdverseType == 'client') Client existant
                            @elseif($partieAdverseType == 'nouveau') Nouveau client
                            @else Partie externe
                            @endif
                        </span>
                    @endif
                    {{ $partieAdverseText }}
                </p>
            </div>
            <div class="info-field">
                <label>Stade actuel</label>
                <p>
                    @if($stadeType)
                        <span class="badge stade-{{ $stadeType }}">
                            @if($stadeType == 'premiere_instance') 1ère instance
                            @elseif($stadeType == 'appel') Appel
                            @else Cassation
                            @endif
                        </span>
                    @else
                        <span class="badge stade-indefini">Non défini</span>
                    @endif
                    @if($stadeActuel && $stadeActuel->date_debut)
                        <small style="color: #64748b; margin-left: 8px;">
                            depuis {{ \Carbon\Carbon::parse($stadeActuel->date_debut)->format('d/m/Y') }}
                        </small>
                    @endif
                </p>
            </div>
            <div class="info-field">
                <label>Statut</label>
                <p>
                    <span class="badge statut-{{ $dossier->statut }}">
                        {{ $dossier->statut === 'en_cours' ? 'En cours' : ($dossier->statut === 'suspendu' ? 'Suspendu' : 'Clôturé') }}
                    </span>
                </p>
            </div>
            <div class="info-field">
                <label>Date de création</label>
                <p>{{ $dossier->date_creation instanceof \Carbon\Carbon ? $dossier->date_creation->format('d/m/Y') : \Carbon\Carbon::parse($dossier->date_creation)->format('d/m/Y') }}</p>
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
    
    <!-- Documents -->
    <div class="details-card">
        <div class="section-title">Documents</div>
        <div style="display: flex; flex-direction: column; gap: 10px;">
            @forelse($dossier->documents as $document)
            <div style="background: #f8fafc; border-radius: 8px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong>{{ $document->type_label ?? $document->type }}</strong>
                    <span style="font-size: 0.7rem; color: #64748b; margin-left: 10px;">
                        {{ $document->created_at instanceof \Carbon\Carbon ? $document->created_at->format('d/m/Y') : \Carbon\Carbon::parse($document->created_at)->format('d/m/Y') }}
                    </span>
                </div>
                <div>
                    @php
                        $statutDoc = $document->statut_document ?? $document->statut_validation ?? $document->statut ?? 'brouillon';
                    @endphp
                    @if($statutDoc === 'valide')
                        <span class="badge badge-validated">Validé</span>
                    @elseif($statutDoc === 'soumis')
                        <span class="badge badge-pending">En attente</span>
                    @elseif($statutDoc === 'scanne')
                        <span class="badge badge-scanned">Scanné</span>
                    @else
                        <span class="badge" style="background: #fee2e2; color: #dc2626;">Brouillon</span>
                    @endif
                    @if($document->chemin_fichier)
                        <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-action btn-view" style="margin-left: 8px;">
                            <i class="fas fa-download"></i>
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
        <div class="section-title">Honoraires</div>
        @forelse($dossier->honoraires as $honoraire)
        <div style="background: #f8fafc; border-radius: 8px; padding: 12px 16px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <strong>Montant: {{ number_format($honoraire->montant_total, 2) }} DH</strong>
                <div style="font-size: 0.75rem; margin-top: 5px;">
                    Payé: {{ number_format($honoraire->montant_paye, 2) }} DH | 
                    Reste: {{ number_format($honoraire->reste_a_payer, 2) }} DH
                </div>
            </div>
            <div>
                <span class="badge" style="background: {{ $honoraire->statut == 'paye' ? '#d1fae5' : ($honoraire->statut == 'partiel' ? '#fef3c7' : '#fee2e2') }}; color: {{ $honoraire->statut == 'paye' ? '#065f46' : ($honoraire->statut == 'partiel' ? '#92400e' : '#dc2626') }};">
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