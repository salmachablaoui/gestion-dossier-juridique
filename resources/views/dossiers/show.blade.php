@extends('layouts.app')

@section('title', 'Détails du dossier - ANP Legal System')
@section('page-title', 'Détails du dossier')

@section('content')
@vite('resources/css/dossiers.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1>{{ $dossier->numero_dossier }} - {{ $dossier->affaire }}</h1>
            <a href="{{ route('dossiers.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>
        
        <div class="info-grid">
            <div class="info-field">
                <label>Numéro de dossier</label>
                <p><i class="fas fa-hashtag"></i> {{ $dossier->numero_dossier }}</p>
            </div>
            <div class="info-field">
                <label>Affaire</label>
                <p><i class="fas fa-gavel"></i> {{ $dossier->affaire }}</p>
            </div>
            <div class="info-field">
                <label>Objet du litige</label>
                <p><i class="fas fa-file-alt"></i> {{ $dossier->objet_litige }}</p>
            </div>
            <div class="info-field">
                <label>Enjeu financier</label>
                <p><i class="fas fa-coins"></i> {{ $dossier->enjeu_financier ?? 'Non spécifié' }}</p>
            </div>
            <div class="info-field">
                <label>Avocat</label>
                <p><i class="fas fa-user-graduate"></i> {{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</p>
            </div>
            <div class="info-field">
                <label>Partie adverse</label>
                <p><i class="fas fa-users"></i> {{ $dossier->partie_adverse_label }}</p>
            </div>
            <div class="info-field">
                <label>Stade actuel</label>
                <p>
                    @php $stadeActuel = $dossier->stades->sortByDesc('created_at')->first(); @endphp
                    @if($stadeActuel)
                        <span class="badge stade-{{ $stadeActuel->type }}">
                            <i class="fas fa-chart-line"></i> {{ $stadeActuel->type_label }}
                        </span>
                        @if($stadeActuel->date_debut)
                        <small style="color: #64748b; margin-left: 8px;">
                            <i class="fas fa-calendar-alt"></i> depuis {{ \Carbon\Carbon::parse($stadeActuel->date_debut)->format('d/m/Y') }}
                        </small>
                        @endif
                    @else
                        <span class="badge stade-indefini">
                            <i class="fas fa-question-circle"></i> Non défini
                        </span>
                    @endif
                </p>
            </div>
            <div class="info-field">
                <label>Statut</label>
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
                <label>Date de création</label>
                <p><i class="fas fa-calendar-plus"></i> {{ $dossier->date_creation instanceof \Carbon\Carbon ? $dossier->date_creation->format('d/m/Y') : \Carbon\Carbon::parse($dossier->date_creation)->format('d/m/Y') }}</p>
            </div>
            @if($dossier->date_cloture)
            <div class="info-field">
                <label>Date de clôture</label>
                <p><i class="fas fa-calendar-check"></i> {{ \Carbon\Carbon::parse($dossier->date_cloture)->format('d/m/Y') }}</p>
            </div>
            @endif
            @if($dossier->notes)
            <div class="info-field" style="grid-column: span 2;">
                <label>Notes</label>
                <p><i class="fas fa-sticky-note"></i> {{ $dossier->notes }}</p>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Section Historique des stades -->
    <div class="details-card">
        <div class="section-title">
            <i class="fas fa-history"></i> Historique des stades
            <span style="float: right; font-size: 0.8rem; font-weight: normal;">
                <i class="fas fa-chart-simple"></i> Total: {{ $dossier->stades->count() }} stade(s)
            </span>
        </div>
        
        @if($dossier->stades && $dossier->stades->count() > 0)
            <div class="stades-container">
                @foreach($dossier->stades as $stade)
                <div class="stade-card">
                    <h3>
                        <span class="badge stade-{{ $stade->type }}" style="margin-bottom: 10px; display: inline-block;">
                            {{ $stade->type_label }}
                        </span>
                    </h3>
                    <div style="font-size: 0.75rem; color: #64748b;">
                        <div>
                            <strong>Statut:</strong> 
                            @if($stade->statut === 'en_cours')
                                <span style="color: #1e40af;"><i class="fas fa-play-circle"></i> En cours</span>
                            @else
                                <span style="color: #64748b;"><i class="fas fa-check-circle"></i> Terminé</span>
                            @endif
                        </div>
                        <div><strong>Début:</strong> {{ $stade->date_debut ? \Carbon\Carbon::parse($stade->date_debut)->format('d/m/Y') : '-' }}</div>
                        @if($stade->date_fin)
                        <div><strong>Fin:</strong> {{ \Carbon\Carbon::parse($stade->date_fin)->format('d/m/Y') }}</div>
                        @endif
                        @if($stade->observations)
                        <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #e2e8f0;">
                            <strong>Observations:</strong> {{ $stade->observations }}
                        </div>
                        @endif
                    </div>
                    @if($stade->seances && $stade->seances->count() > 0)
                    <div style="margin-top: 12px;">
                        <strong style="font-size: 0.7rem;"><i class="fas fa-calendar-week"></i> Audiences:</strong>
                        @foreach($stade->seances as $seance)
                        <div class="audience-item">
                            <div style="font-size: 0.7rem;">
                                <div><i class="fas fa-calendar-day"></i> {{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/Y') }} - {{ $seance->type_seance ?? 'Audience' }}</div>
                                @if($seance->decision)
                                <div style="color: #2952a3; margin-top: 4px;">
                                    <i class="fas fa-gavel"></i> Décision: {{ $seance->decision }}
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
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
    
    <!-- Section Documents -->
    <div class="details-card">
        <div class="section-title">
            <i class="fas fa-file-pdf"></i> Documents du dossier
            <span style="float: right; font-size: 0.8rem; font-weight: normal;">
                <i class="fas fa-copy"></i> Total: {{ $dossier->documents->count() }} document(s)
            </span>
        </div>
        
        @if($dossier->documents && $dossier->documents->count() > 0)
        <table class="documents-table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Pages</th>
                    <th>Statut</th>
                    <th>Scanné par</th>
                    <th>Date scan</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dossier->documents as $document)
                <tr>
                    <td>{{ $document->type_label }}</td>
                    <td>{{ $document->description ?? '-' }}</td>
                    <td>{{ $document->nombre_pages ?? '-' }}</td>
                    <td>
                        @if($document->statut_document === 'valide')
                            <span class="badge badge-validated">
                                <i class="fas fa-check-circle"></i> Validé
                            </span>
                        @elseif($document->statut_document === 'soumis')
                            <span class="badge badge-pending">
                                <i class="fas fa-clock"></i> En attente
                            </span>
                        @else
                            <span class="badge badge-scanned">
                                <i class="fas fa-scanner"></i> Scanné
                            </span>
                        @endif
                    </td>
                    <td>{{ $document->scanneur->name ?? '-' }}</td>
                    <td>{{ $document->date_scan ? $document->date_scan->format('d/m/Y') : '-' }}</td>
                    <td>
                        @if($document->chemin_fichier)
                            <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-view" title="Voir le document">
                                <i class="fas fa-eye"></i>
                            </a>
                        @endif
                        @if(($document->statut_document === 'soumis') && Auth::user()->role === 'juriste')
                            <button class="btn-validate" onclick="validerDocument({{ $document->id }})" title="Valider">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn-reject" onclick="ouvrirModalRejet({{ $document->id }})" title="Rejeter">
                                <i class="fas fa-times"></i>
                            </button>
                        @endif
                        @if($document->commentaire_validation || $document->motif_rejet)
                        <div style="font-size: 0.7rem; color: #ef4444; margin-top: 5px;">
                            <strong>Motif:</strong> {{ $document->commentaire_validation ?? $document->motif_rejet }}
                        </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <div style="text-align: center; padding: 40px; color: #94a3b8;">
                <i class="fas fa-folder-open"></i> Aucun document disponible pour ce dossier
            </div>
        @endif
    </div>
</div>

<x-modals.modal id="rejetModal" title="Motif du rejet" size="sm">
    <form id="rejetForm" method="POST">
        @csrf
        <div class="form-group">
            <label>Veuillez indiquer la raison du rejet</label>
            <textarea name="motif_rejet" class="form-control" rows="3" required></textarea>
        </div>
    </form>
    <x-slot name="footer">
        <button type="button" class="btn-cancel" onclick="fermerModal()">
            <i class="fas fa-times"></i> Annuler
        </button>
        <button type="submit" class="btn-reject" form="rejetForm">
            <i class="fas fa-check"></i> Confirmer le rejet
        </button>
    </x-slot>
</x-modals.modal>

<script>
    let currentDocumentId = null;
    
    function validerDocument(documentId) {
        if(confirm('Valider ce document ?')) {
            fetch(`/documents/${documentId}/valider`, {
                method: 'POST',
                headers: { 
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 
                    'Content-Type': 'application/json' 
                }
            }).then(response => response.json()).then(data => { 
                if(data.success) location.reload(); 
                else alert('Erreur'); 
            });
        }
    }
    
    function ouvrirModalRejet(documentId) {
        currentDocumentId = documentId;
        document.getElementById('rejetForm').action = `/documents/${documentId}/rejeter`;
        openModal('rejetModal');
    }
    
    function fermerModal() { 
        closeModal('rejetModal'); 
        document.getElementById('rejetForm').reset(); 
    }
</script>
@endsection