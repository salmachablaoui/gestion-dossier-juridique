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
            
            // Logique pour la partie adverse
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
                <label><i class="fas fa-hashtag"></i> Numéro de dossier</label>
                <p>{{ $dossier->numero_dossier }}</p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-gavel"></i> Affaire</label>
                <p>{{ $dossier->affaire }}</p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-file-alt"></i> Objet du litige</label>
                <p>{{ $dossier->objet_litige }}</p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-coins"></i> Enjeu financier</label>
                <p>{{ $dossier->enjeu_financier ?: 'Non spécifié' }}</p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-user-graduate"></i> Avocat</label>
                <p>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-user"></i> Juriste créateur</label>
                <p>{{ $dossier->createur ? $dossier->createur->name : '-' }}</p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-users"></i> Partie adverse</label>
                <p>
                    @if($partieAdverseType)
                        <span class="badge" style="margin-right: 8px; {{ 
                            $partieAdverseType == 'client' ? 'background: #dbeafe; color: #1e40af;' : 
                            ($partieAdverseType == 'nouveau' ? 'background: #d1fae5; color: #065f46;' : 
                            'background: #fef3c7; color: #92400e;') 
                        }}">
                            @if($partieAdverseType == 'client') <i class="fas fa-building"></i> Client existant
                            @elseif($partieAdverseType == 'nouveau') <i class="fas fa-user-plus"></i> Nouveau client
                            @else <i class="fas fa-external-link-alt"></i> Partie externe
                            @endif
                        </span>
                    @endif
                    {{ $partieAdverseText }}
                </p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-chart-line"></i> Stade actuel</label>
                <p>
                    @if($stadeType)
                        <span class="badge stade-{{ $stadeType }}">
                            @if($stadeType == 'premiere_instance') <i class="fas fa-gavel"></i> 1ère instance
                            @elseif($stadeType == 'appel') <i class="fas fa-balance-scale"></i> Appel
                            @else <i class="fas fa-landmark"></i> Cassation
                            @endif
                        </span>
                    @else
                        <span class="badge stade-indefini">
                            <i class="fas fa-question-circle"></i> Non défini
                        </span>
                    @endif
                    @if($stadeActuel && $stadeActuel->date_debut)
                        <small style="color: #64748b; margin-left: 8px;">
                            <i class="fas fa-calendar-alt"></i> depuis {{ \Carbon\Carbon::parse($stadeActuel->date_debut)->format('d/m/Y') }}
                        </small>
                    @endif
                </p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-flag-checkered"></i> Statut</label>
                <p>
                    <span class="badge statut-{{ $dossier->statut }}">
                        @if($dossier->statut === 'en_cours')
                            <i class="fas fa-play-circle"></i> En cours
                        @elseif($dossier->statut === 'suspendu')
                            <i class="fas fa-pause-circle"></i> Suspendu
                        @else
                            <i class="fas fa-check-circle"></i> Clôturé
                        @endif
                    </span>
                </p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-calendar-plus"></i> Date de création</label>
                <p>{{ $dossier->date_creation instanceof \Carbon\Carbon ? $dossier->date_creation->format('d/m/Y') : \Carbon\Carbon::parse($dossier->date_creation)->format('d/m/Y') }}</p>
            </div>
            @if($dossier->date_cloture)
            <div class="info-field">
                <label><i class="fas fa-calendar-check"></i> Date de clôture</label>
                <p>{{ \Carbon\Carbon::parse($dossier->date_cloture)->format('d/m/Y') }}</p>
            </div>
            @endif
            @if($dossier->notes)
            <div class="info-field" style="grid-column: span 2;">
                <label><i class="fas fa-sticky-note"></i> Notes</label>
                <p>{{ $dossier->notes }}</p>
            </div>
            @endif
        </div>
    </div>
    
    <!-- ==================== STADES ET AUDIENCES ==================== -->
    <div class="details-card">
        <div class="section-title">
            <i class="fas fa-timeline"></i> Stades et audiences
            <span style="float: right; font-size: 0.8rem; font-weight: normal;">
                <i class="fas fa-chart-simple"></i> Total: {{ $dossier->stades->count() }} stade(s)
            </span>
        </div>
        
        @if($dossier->stades && $dossier->stades->count() > 0)
            <div class="stades-container">
                @foreach($dossier->stades->sortBy('created_at') as $stade)
                    @php
                        $stadeIcon = '';
                        switch($stade->type) {
                            case 'premiere_instance':
                                $stadeIcon = 'fa-gavel';
                                break;
                            case 'appel':
                                $stadeIcon = 'fa-balance-scale';
                                break;
                            case 'cassation':
                                $stadeIcon = 'fa-landmark';
                                break;
                            default:
                                $stadeIcon = 'fa-chart-line';
                        }
                    @endphp
                    
                    <div class="stade-card">
                        <h3>
                            <i class="fas {{ $stadeIcon }}"></i>
                            @if($stade->type == 'premiere_instance') Première instance
                            @elseif($stade->type == 'appel') Appel
                            @else Cassation
                            @endif
                        </h3>
                        
                        <div style="font-size: 0.75rem; color: #64748b; margin-bottom: 12px;">
                            <div>
                                <strong>Statut:</strong> 
                                @if($stade->statut === 'en_cours')
                                    <span style="color: #1e40af;"><i class="fas fa-play-circle"></i> En cours</span>
                                @elseif($stade->statut === 'termine')
                                    <span style="color: #065f46;"><i class="fas fa-check-circle"></i> Terminé</span>
                                @else
                                    <span style="color: #92400e;"><i class="fas fa-clock"></i> En attente</span>
                                @endif
                            </div>
                            <div style="margin-top: 5px;">
                                <strong><i class="fas fa-calendar-alt"></i> Début:</strong> 
                                {{ $stade->date_debut ? \Carbon\Carbon::parse($stade->date_debut)->format('d/m/Y') : '-' }}
                            </div>
                            @if($stade->date_fin)
                            <div>
                                <strong><i class="fas fa-calendar-check"></i> Fin:</strong> 
                                {{ \Carbon\Carbon::parse($stade->date_fin)->format('d/m/Y') }}
                            </div>
                            @endif
                        </div>
                        
                        @if($stade->observations)
                        <div style="margin-bottom: 15px; padding: 8px; background: #f1f5f9; border-radius: 8px; font-size: 0.75rem;">
                            <i class="fas fa-comment"></i> <strong>Observations:</strong> {{ $stade->observations }}
                        </div>
                        @endif
                        
                        <!-- AUDIENCES DU STADE -->
                        @if($stade->seances && $stade->seances->count() > 0)
                            <div style="margin-top: 12px;">
                                <strong style="font-size: 0.75rem;">
                                    <i class="fas fa-calendar-week"></i> Audiences ({{ $stade->seances->count() }}):
                                </strong>
                                <div style="margin-top: 8px;">
                                    @foreach($stade->seances->sortBy('date_seance') as $seance)
                                        @php
                                            $audienceIcon = '';
                                            $audienceClass = '';
                                            switch($seance->statut) {
                                                case 'programmee':
                                                    $audienceIcon = 'fa-clock';
                                                    $audienceClass = 'statut-programmee';
                                                    break;
                                                case 'realisee':
                                                    $audienceIcon = 'fa-check-circle';
                                                    $audienceClass = 'statut-realisee';
                                                    break;
                                                case 'reportee':
                                                    $audienceIcon = 'fa-calendar-times';
                                                    $audienceClass = 'statut-reportee';
                                                    break;
                                                default:
                                                    $audienceIcon = 'fa-calendar-day';
                                                    $audienceClass = '';
                                            }
                                        @endphp
                                        
                                        <div class="audience-item" style="background: white; padding: 10px; margin-bottom: 8px; border-radius: 8px; border-left: 3px solid #2952a3;">
                                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                                                <div>
                                                    <i class="fas {{ $audienceIcon }}"></i>
                                                    <strong>{{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/Y') }}</strong>
                                                    @if($seance->heure_seance)
                                                        <span style="color: #64748b;"> à {{ \Carbon\Carbon::parse($seance->heure_seance)->format('H:i') }}</span>
                                                    @endif
                                                </div>
                                                <span class="badge {{ $audienceClass }}" style="font-size: 0.65rem;">
                                                    @if($seance->statut === 'programmee') <i class="fas fa-clock"></i> Programmée
                                                    @elseif($seance->statut === 'realisee') <i class="fas fa-check-circle"></i> Réalisée
                                                    @elseif($seance->statut === 'reportee') <i class="fas fa-calendar-times"></i> Reportée
                                                    @else {{ $seance->statut }}
                                                    @endif
                                                </span>
                                            </div>
                                            
                                            @if($seance->lieu)
                                            <div style="font-size: 0.7rem; margin-top: 5px; color: #64748b;">
                                                <i class="fas fa-location-dot"></i> {{ $seance->lieu }}
                                            </div>
                                            @endif
                                            
                                            @if($seance->description)
                                            <div style="font-size: 0.7rem; margin-top: 5px;">
                                                {{ $seance->description }}
                                            </div>
                                            @endif
                                            
                                            @if($seance->statut === 'realisee' && $seance->decision)
                                            <div style="font-size: 0.7rem; margin-top: 5px; padding: 5px; background: #d1fae5; border-radius: 4px;">
                                                <i class="fas fa-gavel"></i> <strong>Décision:</strong> {{ $seance->decision }}
                                            </div>
                                            @endif
                                            
                                            @if($seance->statut === 'reportee' && $seance->motif_report)
                                            <div style="font-size: 0.7rem; margin-top: 5px; padding: 5px; background: #fef3c7; border-radius: 4px;">
                                                <i class="fas fa-info-circle"></i> <strong>Motif report:</strong> {{ $seance->motif_report }}
                                            </div>
                                            @endif
                                            
                                            @if($seance->observations)
                                            <div style="font-size: 0.7rem; margin-top: 5px; color: #64748b;">
                                                <i class="fas fa-comment"></i> {{ $seance->observations }}
                                            </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div style="margin-top: 12px; padding: 10px; background: #f8fafc; border-radius: 8px; text-align: center; font-size: 0.7rem; color: #94a3b8;">
                                <i class="fas fa-calendar-times"></i> Aucune audience pour ce stade
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 40px; color: #94a3b8;">
                <i class="fas fa-info-circle"></i> Aucun stade disponible pour ce dossier
            </div>
        @endif
    </div>
    
    <!-- ==================== DOCUMENTS ==================== -->
    <div class="details-card">
        <div class="section-title">
            <i class="fas fa-file-pdf"></i> Documents
            <span style="float: right; font-size: 0.8rem; font-weight: normal;">
                <i class="fas fa-copy"></i> Total: {{ $dossier->documents->count() }} document(s)
            </span>
        </div>
        
        <div style="display: flex; flex-direction: column; gap: 10px;">
            @forelse($dossier->documents as $document)
            <div style="background: #f8fafc; border-radius: 8px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <div>
                    <strong><i class="fas fa-file"></i> {{ $document->type_label ?? $document->type }}</strong>
                    <span style="font-size: 0.7rem; color: #64748b; margin-left: 10px;">
                        <i class="fas fa-calendar-alt"></i> {{ $document->created_at instanceof \Carbon\Carbon ? $document->created_at->format('d/m/Y') : \Carbon\Carbon::parse($document->created_at)->format('d/m/Y') }}
                    </span>
                    @if($document->description)
                        <div style="font-size: 0.7rem; margin-top: 3px;">{{ $document->description }}</div>
                    @endif
                </div>
                <div>
                    @php
                        $statutDoc = $document->statut_document ?? $document->statut_validation ?? $document->statut ?? 'brouillon';
                    @endphp
                    @if($statutDoc === 'valide')
                        <span class="badge badge-validated"><i class="fas fa-check-circle"></i> Validé</span>
                    @elseif($statutDoc === 'soumis')
                        <span class="badge badge-pending"><i class="fas fa-clock"></i> En attente</span>
                    @elseif($statutDoc === 'scanne')
                        <span class="badge badge-scanned"><i class="fas fa-scanner"></i> Scanné</span>
                    @else
                        <span class="badge" style="background: #fee2e2; color: #dc2626;"><i class="fas fa-pen"></i> Brouillon</span>
                    @endif
                    @if($document->chemin_fichier)
                        <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-action btn-view" style="margin-left: 8px;">
                            <i class="fas fa-download"></i>
                        </a>
                    @endif
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 40px; color: #94a3b8;">
                <i class="fas fa-folder-open"></i> Aucun document
            </div>
            @endforelse
        </div>
    </div>
    
    <!-- ==================== HONORAIRE ==================== -->
<div class="details-card">
    <div class="section-title">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-hand-holding-usd" style="color: #1e3a6e;"></i>
            <span>Honoraire</span>
            @if($dossier->honoraire)
                <span class="badge" style="background: #dbeafe; color: #1e40af; font-size: 0.65rem;">
                    <i class="fas fa-check-circle"></i> Enregistré
                </span>
            @else
                <span class="badge" style="background: #e2e8f0; color: #64748b; font-size: 0.65rem;">
                    <i class="fas fa-minus-circle"></i> Non renseigné
                </span>
            @endif
        </div>
        <span style="font-size: 0.75rem; color: #64748b;">
            <i class="fas fa-calendar-alt"></i> 
            @if($dossier->honoraire)
                Créé le {{ $dossier->honoraire->created_at->format('d/m/Y') }}
            @endif
        </span>
    </div>
    
    @if($dossier->honoraire)
        @php 
            $honoraire = $dossier->honoraire; 
            $pourcentage = $honoraire->pourcentage_paye;
            
            $statutConfig = [
                'paye' => ['label' => 'Payé', 'bg' => '#d1fae5', 'color' => '#065f46', 'icon' => 'fa-check-circle'],
                'partiel' => ['label' => 'Partiel', 'bg' => '#fef3c7', 'color' => '#92400e', 'icon' => 'fa-chart-simple'],
                'impaye' => ['label' => 'Impayé', 'bg' => '#fee2e2', 'color' => '#dc2626', 'icon' => 'fa-times-circle']
            ];
            $statutInfo = $statutConfig[$honoraire->statut] ?? $statutConfig['impaye'];
        @endphp
        
        <div class="honoraire-card">
            <!-- Montant principal -->
            <div class="honoraire-header">
                <div class="honoraire-montant">
                    <span class="honoraire-label">Montant total</span>
                    <span class="honoraire-valeur">{{ number_format($honoraire->montant_total, 2) }} DH</span>
                </div>
                <div class="honoraire-statut">
                    <span class="badge" style="background: {{ $statutInfo['bg'] }}; color: {{ $statutInfo['color'] }}; padding: 6px 14px; font-size: 0.75rem;">
                        <i class="fas {{ $statutInfo['icon'] }}"></i> {{ $statutInfo['label'] }}
                    </span>
                </div>
            </div>
            
            <!-- Barre de progression -->
            <div class="honoraire-progress">
                <div class="progress-header">
                    <span class="progress-label">Avancement du paiement</span>
                    <span class="progress-percentage">{{ $pourcentage }}%</span>
                </div>
                <div class="progress-bar-container">
                    <div class="progress-bar-fill" style="width: {{ $pourcentage }}%;"></div>
                </div>
            </div>
            
            <!-- Détails des paiements -->
            <div class="honoraire-details">
                <div class="detail-item">
                    <span class="detail-icon"><i class="fas fa-money-bill-wave" style="color: #10b981;"></i></span>
                    <div>
                        <span class="detail-label">Payé</span>
                        <span class="detail-value paye">{{ number_format($honoraire->montant_paye, 2) }} DH</span>
                    </div>
                </div>
                <div class="detail-item">
                    <span class="detail-icon"><i class="fas fa-clock" style="color: #f59e0b;"></i></span>
                    <div>
                        <span class="detail-label">Reste à payer</span>
                        <span class="detail-value reste">{{ number_format($honoraire->reste_a_payer, 2) }} DH</span>
                    </div>
                </div>
                @if($honoraire->date_limite)
                <div class="detail-item">
                    <span class="detail-icon"><i class="fas fa-calendar-alt" style="color: #64748b;"></i></span>
                    <div>
                        <span class="detail-label">Date limite</span>
                        <span class="detail-value">{{ $honoraire->date_limite->format('d/m/Y') }}</span>
                    </div>
                </div>
                @endif
            </div>
            
            <!-- Ligne d'action et notes -->
            <div class="honoraire-footer">
                @if($honoraire->notes)
                <div class="honoraire-notes">
                    <i class="fas fa-comment"></i>
                    <span>{{ $honoraire->notes }}</span>
                </div>
                @endif
                <div class="honoraire-actions">
                    <a href="{{ route('admin.honoraires.show', $honoraire->id) }}" class="btn-action btn-view">
                        <i class="fas fa-eye"></i> Voir détails
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="honoraire-empty">
            <i class="fas fa-coins"></i>
            <p>Aucun honoraire n'a été enregistré pour ce dossier</p>
            <a href="{{ route('honoraires.create', $dossier->id) }}" class="btn-add" style="margin-top: 10px; display: inline-flex;">
                <i class="fas fa-plus"></i> Créer un honoraire
            </a>
        </div>
    @endif
</div>
</div>

<style>
/* Styles additionnels pour les audiences (affichage uniquement) */
.statut-programmee { background: #FEF3C7; color: #92400E; }
.statut-realisee { background: #D1FAE5; color: #065F46; }
.statut-reportee { background: #FEE2E2; color: #991B1B; }

.audience-item {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.audience-item:hover {
    transform: translateX(4px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
</style>
@endsection