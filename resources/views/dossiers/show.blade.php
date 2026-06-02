@extends('layouts.app')

@section('title', 'Details du dossier - ANP Legal System')
@section('page-title', 'Details du dossier')

@section('content')
@vite('resources/css/dossiers.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1>{{ $dossier->numero_dossier }} - {{ $dossier->affaire }}</h1>
            <a href="{{ route('dossiers.index') }}" class="btn-back">← Retour a la liste</a>
        </div>
        
        <div class="info-grid">
            <div class="info-field"><label>Numero de dossier</label><p>{{ $dossier->numero_dossier }}</p></div>
            <div class="info-field"><label>Affaire</label><p>{{ $dossier->affaire }}</p></div>
            <div class="info-field"><label>Objet du litige</label><p>{{ $dossier->objet_litige }}</p></div>
            <div class="info-field"><label>Enjeu financier</label><p>{{ $dossier->enjeu_financier ?? 'Non specifie' }}</p></div>
            <div class="info-field"><label>Avocat</label><p>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecte' }}</p></div>
            <div class="info-field"><label>Partie adverse</label><p>{{ $dossier->partie_adverse_label }}</p></div>
            <div class="info-field">
                <label>Stade actuel</label>
                <p>
                    @php $stadeActuel = $dossier->stades->sortByDesc('created_at')->first(); @endphp
                    @if($stadeActuel)
                        <span class="badge stade-{{ $stadeActuel->type }}">
                            {{ $stadeActuel->type_label }}
                        </span>
                        @if($stadeActuel->date_debut)
                        <small style="color: #64748b; margin-left: 8px;">depuis {{ \Carbon\Carbon::parse($stadeActuel->date_debut)->format('d/m/Y') }}</small>
                        @endif
                    @else
                        <span class="badge stade-indefini">Non défini</span>
                    @endif
                </p>
            </div>
            <div class="info-field"><label>Statut</label><p><span class="badge statut-{{ $dossier->statut }}">{{ $dossier->statut === 'en_cours' ? 'En cours' : ($dossier->statut === 'suspendu' ? 'Suspendu' : 'Cloturé') }}</span></p></div>
            <div class="info-field"><label>Date de creation</label><p>{{ $dossier->date_creation instanceof \Carbon\Carbon ? $dossier->date_creation->format('d/m/Y') : \Carbon\Carbon::parse($dossier->date_creation)->format('d/m/Y') }}</p></div>
            @if($dossier->date_cloture)<div class="info-field"><label>Date de cloture</label><p>{{ \Carbon\Carbon::parse($dossier->date_cloture)->format('d/m/Y') }}</p></div>@endif
            @if($dossier->notes)<div class="info-field" style="grid-column: span 2;"><label>Notes</label><p>{{ $dossier->notes }}</p></div>@endif
        </div>
    </div>
    
    <!-- Section Historique des stades -->
    <div class="details-card">
        <div class="section-title">
            Historique des stades
            <span style="float: right; font-size: 0.8rem; font-weight: normal;">Total: {{ $dossier->stades->count() }} stade(s)</span>
        </div>
        
        @if($dossier->stades && $dossier->stades->count() > 0)
            <div class="stades-container">
                @foreach($dossier->stades as $stade)
                <div class="stade-card">
                    <h3>{{ $stade->type_label }}</h3>
                    <div style="font-size: 0.75rem; color: #64748b;">
                        <div><strong>Statut:</strong> <span style="color: {{ $stade->statut === 'en_cours' ? '#1e40af' : '#64748b' }};">{{ $stade->statut === 'en_cours' ? 'En cours' : 'Termine' }}</span></div>
                        <div><strong>Debut:</strong> {{ $stade->date_debut ? \Carbon\Carbon::parse($stade->date_debut)->format('d/m/Y') : '-' }}</div>
                        @if($stade->date_fin)<div><strong>Fin:</strong> {{ \Carbon\Carbon::parse($stade->date_fin)->format('d/m/Y') }}</div>@endif
                        @if($stade->observations)<div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #e2e8f0;"><strong>Observations:</strong> {{ $stade->observations }}</div>@endif
                    </div>
                    @if($stade->seances && $stade->seances->count() > 0)
                    <div style="margin-top: 12px;">
                        <strong style="font-size: 0.7rem;">Seances:</strong>
                        @foreach($stade->seances as $seance)
                        <div class="seance-item">
                            <div style="font-size: 0.7rem;">
                                <div>{{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/Y') }} - {{ $seance->type_seance ?? 'Seance' }}</div>
                                @if($seance->decision)<div style="color: #2952a3;">Decision: {{ $seance->decision }}</div>@endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 40px; color: #94a3b8;">Aucun stade disponible pour ce dossier</div>
        @endif
    </div>
    
    <!-- Section Documents -->
    <div class="details-card">
        <div class="section-title">
            Documents du dossier
            <span style="float: right; font-size: 0.8rem; font-weight: normal;">Total: {{ $dossier->documents->count() }} documents</span>
        </div>
        
        @if($dossier->documents && $dossier->documents->count() > 0)
        <table class="documents-table">
            <thead><tr><th>Type</th><th>Description</th><th>Pages</th><th>Statut</th><th>Scanne par</th><th>Date scan</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($dossier->documents as $document)
                <tr>
                    <td>{{ $document->type_label }}</td>
                    <td>{{ $document->description ?? '-' }}</td>
                    <td>{{ $document->nombre_pages ?? '-' }}</td>
                    <td>
                        @if($document->statut_document === 'valide')
                            <span class="badge badge-validated">Valide</span>
                        @elseif($document->statut_document === 'soumis')
                            <span class="badge badge-pending">En attente</span>
                        @else
                            <span class="badge badge-scanned">Scanne</span>
                        @endif
                    </div>
                    <td>{{ $document->scanneur->name ?? '-' }}</td>
                    <td>{{ $document->date_scan ? $document->date_scan->format('d/m/Y') : '-' }}</td>
                    <td>
                        @if($document->chemin_fichier)<a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-view">Voir</a>@endif
                        @if(($document->statut_document === 'soumis') && Auth::user()->role === 'juriste')
                            <button class="btn-validate" onclick="validerDocument({{ $document->id }})">Valider</button>
                            <button class="btn-reject" onclick="ouvrirModalRejet({{ $document->id }})">Rejeter</button>
                        @endif
                        @if($document->commentaire_validation || $document->motif_rejet)<div style="font-size: 0.7rem; color: #ef4444; margin-top: 5px;"><strong>Motif:</strong> {{ $document->commentaire_validation ?? $document->motif_rejet }}</div>@endif
                    </div>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <div style="text-align: center; padding: 40px; color: #94a3b8;">Aucun document disponible pour ce dossier</div>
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
        <button type="button" class="btn-cancel" onclick="fermerModal()">Annuler</button>
        <button type="submit" class="btn-reject" form="rejetForm">Confirmer le rejet</button>
    </x-slot>
</x-modals.modal>

<script>
    let currentDocumentId = null;
    
    function validerDocument(documentId) {
        if(confirm('Valider ce document ?')) {
            fetch(`/documents/${documentId}/valider`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Content-Type': 'application/json' }
            }).then(response => response.json()).then(data => { if(data.success) location.reload(); else alert('Erreur'); });
        }
    }
    
    function ouvrirModalRejet(documentId) {
        currentDocumentId = documentId;
        document.getElementById('rejetForm').action = `/documents/${documentId}/rejeter`;
        openModal('rejetModal');
    }
    
    function fermerModal() { closeModal('rejetModal'); document.getElementById('rejetForm').reset(); }
</script>
@endsection