@extends('layouts.app')

@section('title', 'Details du dossier - ANP Legal System')
@section('page-title', 'Details du dossier')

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
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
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
        font-size: 1.5rem;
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
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    
    .info-field p {
        font-size: 0.9rem;
        color: #1e293b;
        font-weight: 500;
    }
    
    .section-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1e3a6e;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .stades-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 20px;
    }
    
    .stade-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        border: 1px solid #e2e8f0;
    }
    
    .stade-card h3 {
        color: #1e3a6e;
        margin-bottom: 12px;
        font-size: 1rem;
    }
    
    .seance-item {
        background: white;
        padding: 10px;
        margin-bottom: 8px;
        border-radius: 8px;
        border-left: 3px solid #2952a3;
    }
    
    .documents-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    
    .documents-table th {
        text-align: left;
        padding: 12px 16px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .documents-table td {
        padding: 12px 16px;
        font-size: 0.8rem;
        border-bottom: 1px solid #f1f5f9;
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
    
    .btn-view {
        background: #1e3a6e;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .btn-edit {
        background: #e2e8f0;
        color: #475569;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.7rem;
    }
    
    .btn-validate {
        background: #10b981;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.7rem;
    }
    
    .btn-reject {
        background: #ef4444;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.7rem;
    }
    
    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .badge-validated {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    .badge-scanned {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .badge-stade {
        background: #e0f2fe;
        color: #0369a1;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .badge-statut {
        background: #f1f5f9;
        color: #475569;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .badge-statut-encours {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .badge-statut-suspendu {
        background: #fef3c7;
        color: #92400e;
    }
    
    .badge-statut-cloture {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2000;
    }
    
    .modal-content {
        background: white;
        border-radius: 16px;
        width: 90%;
        max-width: 450px;
        padding: 24px;
    }
    
    .modal-header {
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .modal-header h3 {
        font-size: 1.2rem;
        color: #1e293b;
    }
    
    .modal-footer {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }
    
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .stades-container {
            grid-template-columns: 1fr;
        }
        
        .documents-table {
            display: block;
            overflow-x: auto;
        }
    }
</style>

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1>{{ $dossier->numero_dossier }} - {{ $dossier->affaire }}</h1>
            <a href="{{ route('dossiers.index') }}" class="btn-back">
                ← Retour a la liste
            </a>
        </div>
        
        <div class="info-grid">
            <div class="info-field">
                <label>Numero de dossier</label>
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
                <p>{{ $dossier->enjeu_financier ?? 'Non specifie' }}</p>
            </div>
            <div class="info-field">
                <label>Avocat</label>
                <p>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecte' }}</p>
            </div>
            <div class="info-field">
    <label>Stade actuel</label>
    <p>
        @php
            // Le stade actuel est simplement le dernier stade créé
            $stadeActuel = $dossier->stades->sortByDesc('created_at')->first();
        @endphp
        @if($stadeActuel)
            <span class="badge-stade">{{ $stadeActuel->type_label }}</span>
            <small style="color: #64748b; margin-left: 8px;">
                depuis {{ $stadeActuel->date_debut ? \Carbon\Carbon::parse($stadeActuel->date_debut)->format('d/m/Y') : '-' }}
            </small>
        @else
            <span class="badge-stade">Non defini</span>
        @endif
    </p>
</div>
            <div class="info-field">
                <label>Statut</label>
                <p>
                    @php
                        $statutClass = '';
                        $statutLabel = '';
                        if($dossier->statut === 'en_cours') {
                            $statutClass = 'badge-statut-encours';
                            $statutLabel = 'En cours';
                        } elseif($dossier->statut === 'suspendu') {
                            $statutClass = 'badge-statut-suspendu';
                            $statutLabel = 'Suspendu';
                        } else {
                            $statutClass = 'badge-statut-cloture';
                            $statutLabel = 'Cloture';
                        }
                    @endphp
                    <span class="badge-statut {{ $statutClass }}">{{ $statutLabel }}</span>
                </p>
            </div>
            <div class="info-field">
                <label>Date de creation</label>
                <p>{{ $dossier->date_creation instanceof \Carbon\Carbon ? $dossier->date_creation->format('d/m/Y') : \Carbon\Carbon::parse($dossier->date_creation)->format('d/m/Y') }}</p>
            </div>
            @if($dossier->date_cloture)
            <div class="info-field">
                <label>Date de cloture</label>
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
    
    <!-- Section Historique des stades -->
    <div class="details-card">
        <div class="section-title">
            Historique des stades
            <span style="float: right; font-size: 0.8rem; font-weight: normal;">
                Total: {{ $dossier->stades->count() }} stade(s)
            </span>
        </div>
        
        @if($dossier->stades && $dossier->stades->count() > 0)
            <div class="stades-container">
                @foreach($dossier->stades as $stade)
                    <div class="stade-card">
                        <h3>{{ $stade->type_label }}</h3>
                        <div style="font-size: 0.75rem; color: #64748b;">
                            <div><strong>Statut:</strong> 
                                @if($stade->statut === 'en_cours')
                                    <span style="color: #1e40af;">En cours</span>
                                @else
                                    <span style="color: #64748b;">Termine</span>
                                @endif
                            </div>
                            <div><strong>Debut:</strong> {{ $stade->date_debut ? \Carbon\Carbon::parse($stade->date_debut)->format('d/m/Y') : '-' }}</div>
                            @if($stade->date_fin)
                                <div><strong>Fin:</strong> {{ \Carbon\Carbon::parse($stade->date_fin)->format('d/m/Y') }}</div>
                            @endif
                            @if($stade->observations)
                                <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #e2e8f0;">
                                    <strong>Observations:</strong> {{ $stade->observations }}
                                </div>
                            @endif
                        </div>
                        
                        <!-- Seances du stade -->
                        @if($stade->seances && $stade->seances->count() > 0)
                            <div style="margin-top: 12px;">
                                <strong style="font-size: 0.7rem;">Seances:</strong>
                                @foreach($stade->seances as $seance)
                                    <div class="seance-item">
                                        <div style="font-size: 0.7rem;">
                                            <div>{{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/Y') }} - {{ $seance->type_seance ?? 'Seance' }}</div>
                                            @if($seance->decision)
                                                <div style="color: #2952a3;">Decision: {{ $seance->decision }}</div>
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
                Aucun stade disponible pour ce dossier
            </div>
        @endif
    </div>
    
    <!-- Section Documents scannes -->
    <div class="details-card">
        <div class="section-title">
            Documents du dossier
            <span style="float: right; font-size: 0.8rem; font-weight: normal;">
                Total: {{ $dossier->documents->count() }} documents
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
                        <th>Scanne par</th>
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
                            @if($document->statut_document === 'valide' || $document->statut_validation === 'valide')
                                <span class="badge badge-validated">Valide</span>
                            @elseif($document->statut_document === 'rejete' || $document->statut_validation === 'rejete')
                                <span class="badge" style="background: #fee2e2; color: #991b1b;">Rejete</span>
                            @elseif($document->statut_document === 'soumis')
                                <span class="badge badge-pending">En attente validation</span>
                            @elseif($document->statut === 'scanne')
                                <span class="badge badge-scanned">Scanne</span>
                            @else
                                <span class="badge" style="background: #f1f5f9; color: #64748b;">En attente</span>
                            @endif
                        </td>
                        <td>{{ $document->scanneur->name ?? '-' }}</td>
                        <td>{{ $document->date_scan ? $document->date_scan->format('d/m/Y') : '-' }}</td>
                        <td>
                            @if($document->chemin_fichier)
                                <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-view">
                                    Voir
                                </a>
                            @endif
                            @if($document->statut_document === 'soumis' && Auth::user()->role === 'juriste')
                                <button class="btn-validate" onclick="validerDocument({{ $document->id }})">
                                    Valider
                                </button>
                                <button class="btn-reject" onclick="ouvrirModalRejet({{ $document->id }})">
                                    Rejeter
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
                Aucun document disponible pour ce dossier
            </div>
        @endif
    </div>
</div>

<!-- Modal Rejet -->
<div id="rejetModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Motif du rejet</h3>
        </div>
        <form id="rejetForm" method="POST">
            @csrf
            <div class="form-group">
                <label>Veuillez indiquer la raison du rejet</label>
                <textarea name="motif_rejet" class="form-control" rows="3" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-edit" onclick="fermerModal()">Annuler</button>
                <button type="submit" class="btn-reject">Confirmer le rejet</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentDocumentId = null;
    
    function validerDocument(documentId) {
        if(confirm('Valider ce document ?')) {
            fetch(`/documents/${documentId}/valider`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            }).then(response => response.json())
              .then(data => {
                  if(data.success) {
                      location.reload();
                  } else {
                      alert('Erreur: ' + (data.message || 'Une erreur est survenue'));
                  }
              }).catch(() => {
                  location.reload();
              });
        }
    }
    
    function ouvrirModalRejet(documentId) {
        currentDocumentId = documentId;
        document.getElementById('rejetForm').action = `/documents/${documentId}/rejeter`;
        document.getElementById('rejetModal').style.display = 'flex';
    }
    
    function fermerModal() {
        document.getElementById('rejetModal').style.display = 'none';
        document.getElementById('rejetForm').reset();
    }
    
    window.onclick = function(event) {
        if (event.target === document.getElementById('rejetModal')) {
            fermerModal();
        }
    }
</script>
@endsection