@extends('layouts.app')

@section('title', 'Suivi dossier - ' . $dossier->numero_dossier)
@section('page-title', 'Suivi du dossier')

@section('content')
@vite('resources/css/suivi.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="suivi-container">
    <!-- Header du dossier -->
    <div class="dossier-header">
        <div class="dossier-header-info">
            <h1>
                <i class="fas fa-folder-open"></i> 
                {{ $dossier->numero_dossier }} - {{ $dossier->affaire }}
            </h1>
            <div class="dossier-meta">
                <span><i class="fas fa-user"></i> Avocat: {{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</span>
                <span><i class="fas fa-calendar-alt"></i> Créé le {{ $dossier->date_creation->format('d/m/Y') }}</span>
                <span><i class="fas fa-gavel"></i> Partie adverse: {{ $dossier->partie_adverse_label }}</span>
            </div>
            @if($dossier->statut === 'cloture')
                <div class="alert-cloture">
                    <i class="fas fa-check-circle"></i> Dossier clôturé le {{ \Carbon\Carbon::parse($dossier->date_cloture)->format('d/m/Y') }}
                    @if($dossier->motif_cloture)<br><small>Motif: {{ $dossier->motif_cloture }}</small>@endif
                </div>
            @elseif($dossier->statut === 'suspendu')
                <div class="alert-suspension">
                    <i class="fas fa-pause-circle"></i> Dossier suspendu
                </div>
            @endif
        </div>
        <div class="dossier-header-actions">
            @if($dossier->statut === 'cloture')
                <form action="{{ route('suivi.dossier.reouvrir', $dossier->id) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-reouvrir" onclick="return confirm('Rouvrir ce dossier ?')">
                        <i class="fas fa-folder-open"></i> Rouvrir
                    </button>
                </form>
            @elseif($dossier->statut === 'suspendu')
                <form action="{{ route('suivi.dossier.reprendre', $dossier->id) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-reprendre">
                        <i class="fas fa-play"></i> Reprendre
                    </button>
                </form>
            @else
                <div style="display: flex; gap: 10px;">
                    <button class="btn-suspendre" onclick="openSuspendreModal()">
                        <i class="fas fa-pause"></i> Suspendre
                    </button>
                    <button class="btn-cloturer" onclick="openClotureModal()">
                        <i class="fas fa-ban"></i> Clôturer
                    </button>
                </div>
            @endif
            <a href="{{ route('suivi.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <!-- Timeline des stades -->
    <div class="timeline">
        @php
            $stadesOrder = [
                'premiere_instance' => ['label' => 'Première instance', 'icon' => 'fa-gavel'],
                'appel' => ['label' => 'Appel', 'icon' => 'fa-balance-scale'],
                'cassation' => ['label' => 'Cassation', 'icon' => 'fa-landmark']
            ];
            $currentStade = $stadeActuel->type ?? 'premiere_instance';
        @endphp
        
        @foreach($stadesOrder as $key => $info)
            @php
                $stadeObj = $stades[$key] ?? null;
                $isCompleted = $stadeObj && $stadeObj->statut === 'termine';
                $isActive = ($stadeObj && $stadeObj->statut === 'en_cours') || (!$stadeObj && $key === $currentStade);
                $isPending = $stadeObj && $stadeObj->statut === 'en_attente';
                $statusClass = $isCompleted ? 'completed' : ($isActive ? 'active' : 'pending');
                $statusText = $isCompleted ? 'Terminé' : ($isActive ? 'En cours' : 'En attente');
            @endphp
            <div class="timeline-step {{ $statusClass }}">
                <div class="step-icon"><i class="fas {{ $info['icon'] }}"></i></div>
                <div class="step-title">{{ $info['label'] }}</div>
                <span class="step-status">{{ $statusText }}</span>
            </div>
            @if(!$loop->last)
                <div class="timeline-connector {{ $isCompleted ? 'completed' : '' }}"></div>
            @endif
        @endforeach
    </div>

    <!-- Liste des stades avec leurs séances -->
    @foreach($stadesOrder as $key => $info)
        @php
            $stade = $stades[$key] ?? null;
            $isActive = $stade && $stade->statut === 'en_cours';
            $isCompleted = $stade && $stade->statut === 'termine';
            $isPending = $stade && $stade->statut === 'en_attente';
        @endphp
        
        <div class="stade-card" id="stade-{{ $key }}">
            <div class="stade-card-header">
                <div class="stade-title">
                    <i class="fas {{ $info['icon'] }} stade-icon"></i>
                    <h3>{{ $info['label'] }}</h3>
                    {!! $stade ? $stade->statut_badge : '<span class="stade-badge stade-badge-en_attente">En attente</span>' !!}
                </div>
                @if($isActive && $dossier->statut !== 'cloture' && $dossier->statut !== 'suspendu')
                    <div class="stade-actions">
                        <button class="btn-add-seance" onclick="openAddSeanceModal({{ $stade->id }})">
                            <i class="fas fa-plus"></i> Nouvelle séance
                        </button>
                        <button class="btn-complete-stade" onclick="completeStade({{ $stade->id }})">
                            <i class="fas fa-check-circle"></i> Terminer ce stade
                        </button>
                    </div>
                @endif
            </div>

            @if($stade && $stade->seances && $stade->seances->count() > 0)
                <div class="seances-table-wrapper">
                    <table class="seances-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Lieu</th>
                                <th>Description</th>
                                <th>Décision</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stade->seances as $seance)
                                <tr>
                                    <td>{{ $seance->date_formatee }}</td>
                                    <td>{{ $seance->heure_formatee }}</td>
                                    <td>{{ $seance->lieu ?? '-' }}</td>
                                    <td>{{ Str::limit($seance->description, 50) }}</td>
                                    <td>{{ Str::limit($seance->decision ?? '-', 40) }}</td>
                                    <td>
                                        <span class="statut-badge statut-{{ $seance->statut }}">
                                            @if($seance->statut === 'programmee')
                                                <i class="fas fa-clock"></i> Prévue
                                            @elseif($seance->statut === 'realisee')
                                                <i class="fas fa-check-circle"></i> Tenue
                                            @else
                                                <i class="fas fa-calendar-times"></i> Reportée
                                            @endif
                                        </span>
                                    </td>
                                    <td class="action-buttons">
                                        <button class="btn-icon btn-edit" onclick="openEditSeanceModal({{ $seance->id }})" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-icon btn-delete" onclick="deleteSeance({{ $seance->id }})" title="Supprimer">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @elseif($isPending)
                <div class="empty-seances">
                    <i class="fas fa-hourglass-half"></i>
                    <p>Ce stade n'est pas encore accessible</p>
                    @if($isActive)
                        <small>Terminez le stade précédent pour accéder à celui-ci</small>
                    @endif
                </div>
            @else
                <div class="empty-seances">
                    <i class="fas fa-calendar-week"></i>
                    <p>Aucune séance pour ce stade</p>
                    @if($isActive && $dossier->statut !== 'cloture' && $dossier->statut !== 'suspendu')
                        <button class="btn-add-seance" onclick="openAddSeanceModal({{ $stade->id }})">
                            <i class="fas fa-plus"></i> Ajouter une séance
                        </button>
                    @endif
                </div>
            @endif
        </div>
    @endforeach
</div>

<!-- Modal Ajout Séance -->
<div id="addSeanceModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-calendar-plus"></i> Nouvelle séance</h3>
            <button class="modal-close" onclick="closeModal('addSeanceModal')">&times;</button>
        </div>
        <form id="addSeanceForm" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label>Date <span class="required">*</span></label>
                    <input type="date" name="date_seance" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Heure</label>
                    <input type="time" name="heure" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label>Lieu</label>
                <input type="text" name="lieu" class="form-control" placeholder="Salle, tribunal, etc.">
            </div>
            <div class="form-group">
                <label>Description <span class="required">*</span></label>
                <textarea name="description" rows="3" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label>Décision</label>
                <textarea name="decision" rows="2" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="2" class="form-control"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('addSeanceModal')">Annuler</button>
                <button type="submit" class="btn-save">Créer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Modification Séance -->
<div id="editSeanceModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Modifier la séance</h3>
            <button class="modal-close" onclick="closeModal('editSeanceModal')">&times;</button>
        </div>
        <form id="editSeanceForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date_seance" id="edit_date_seance" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Heure</label>
                    <input type="time" name="heure" id="edit_heure" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label>Lieu</label>
                <input type="text" name="lieu" id="edit_lieu" class="form-control">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="edit_description" rows="3" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label>Décision</label>
                <textarea name="decision" id="edit_decision" rows="2" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" id="edit_notes" rows="2" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>Statut</label>
                <select name="statut" id="edit_statut" class="form-control" required>
                    <option value="programmee">Prévue</option>
                    <option value="realisee">Tenue</option>
                    <option value="reportee">Reportée</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('editSeanceModal')">Annuler</button>
                <button type="submit" class="btn-save">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Suspension -->
<div id="suspendreModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-pause"></i> Suspendre le dossier</h3>
            <button class="modal-close" onclick="closeModal('suspendreModal')">&times;</button>
        </div>
        <form id="suspendreForm" method="POST">
            @csrf
            <div class="form-group">
                <label>Motif de suspension <span class="required">*</span></label>
                <textarea name="motif_suspension" rows="3" class="form-control" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('suspendreModal')">Annuler</button>
                <button type="submit" class="btn-save btn-warning">Suspendre</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Clôture -->
<div id="clotureModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-ban"></i> Clôturer le dossier</h3>
            <button class="modal-close" onclick="closeModal('clotureModal')">&times;</button>
        </div>
        <form id="clotureForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Date de clôture <span class="required">*</span></label>
                <input type="date" name="date_cloture" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label>Motif de clôture</label>
                <textarea name="motif_cloture" rows="3" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>Décision finale</label>
                <textarea name="decision_finale" rows="3" class="form-control"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('clotureModal')">Annuler</button>
                <button type="submit" class="btn-save btn-danger">Confirmer la clôture</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Variables */
    :root {
        --primary: #1e3a6e;
        --primary-light: #2952a3;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --info: #3b82f6;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-600: #475569;
        --gray-700: #334155;
        --gray-800: #1e293b;
    }

    .suivi-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 24px;
    }

    /* Dossier Header */
    .dossier-header {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 30px;
        border: 1px solid var(--gray-200);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .dossier-header-info h1 {
        font-size: 1.4rem;
        color: var(--primary);
        margin-bottom: 12px;
    }

    .dossier-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        color: var(--gray-600);
        font-size: 0.85rem;
    }

    .dossier-meta i {
        margin-right: 6px;
    }

    .alert-cloture, .alert-suspension {
        margin-top: 12px;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.85rem;
    }

    .alert-cloture {
        background: #d1fae5;
        color: #065f46;
    }

    .alert-suspension {
        background: #fef3c7;
        color: #92400e;
    }

    .btn-cloturer, .btn-suspendre, .btn-reprendre, .btn-reouvrir {
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-cloturer { background: var(--danger); color: white; }
    .btn-suspendre { background: var(--warning); color: white; }
    .btn-reprendre { background: var(--success); color: white; }
    .btn-reouvrir { background: var(--info); color: white; }

    .btn-back {
        background: var(--gray-100);
        color: var(--gray-600);
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    /* Timeline */
    .timeline {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 40px;
        gap: 20px;
        flex-wrap: wrap;
    }

    .timeline-step {
        flex: 1;
        text-align: center;
        background: white;
        border-radius: 12px;
        padding: 20px 16px;
        border: 1px solid var(--gray-200);
        transition: all 0.3s;
        min-width: 150px;
    }

    .timeline-step.active {
        border-color: var(--primary);
        background: linear-gradient(135deg, #f8fafc, #ffffff);
        box-shadow: 0 4px 20px rgba(30,58,110,0.1);
    }

    .timeline-step.completed {
        border-color: var(--success);
        background: #f0fdf4;
    }

    .step-icon { font-size: 2rem; margin-bottom: 12px; }
    .step-title { font-weight: 600; color: var(--gray-800); margin-bottom: 8px; }
    .step-status { font-size: 0.7rem; padding: 4px 12px; border-radius: 20px; background: var(--gray-100); display: inline-block; }

    .timeline-step.active .step-status { background: #dbeafe; color: #1e40af; }
    .timeline-step.completed .step-status { background: #d1fae5; color: #065f46; }

    .timeline-connector {
        flex: 0.2;
        height: 2px;
        background: var(--gray-200);
    }

    .timeline-connector.completed { background: var(--success); }

    /* Stade Cards */
    .stade-card {
        background: white;
        border-radius: 16px;
        margin-bottom: 24px;
        border: 1px solid var(--gray-200);
        overflow: hidden;
    }

    .stade-card-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, var(--gray-50), #ffffff);
        border-bottom: 1px solid var(--gray-200);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .stade-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .stade-icon { font-size: 1.4rem; color: var(--primary); }
    .stade-title h3 { font-size: 1.1rem; color: var(--primary); margin: 0; }

    .stade-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .stade-badge-en_attente { background: #fef3c7; color: #92400e; }
    .stade-badge-en_cours { background: #dbeafe; color: #1e40af; }
    .stade-badge-termine { background: #d1fae5; color: #065f46; }

    .btn-add-seance, .btn-complete-stade {
        padding: 8px 16px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.3s;
        margin-left: 10px;
    }

    .btn-add-seance { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white; }
    .btn-complete-stade { background: var(--success); color: white; }

    /* Tableau séances */
    .seances-table-wrapper { overflow-x: auto; }
    .seances-table { width: 100%; border-collapse: collapse; }

    .seances-table th {
        padding: 14px 16px;
        background: var(--gray-50);
        color: var(--gray-600);
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        border-bottom: 1px solid var(--gray-200);
    }

    .seances-table td {
        padding: 12px 16px;
        font-size: 0.85rem;
        border-bottom: 1px solid var(--gray-100);
        vertical-align: middle;
    }

    .statut-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .statut-programmee { background: #fef3c7; color: #92400e; }
    .statut-realisee { background: #d1fae5; color: #065f46; }
    .statut-reportee { background: #fee2e2; color: #991b1b; }

    .action-buttons { display: flex; gap: 8px; justify-content: center; }
    .btn-icon { padding: 6px 10px; border-radius: 6px; border: none; cursor: pointer; transition: all 0.2s; }
    .btn-edit { background: var(--gray-100); color: var(--gray-600); }
    .btn-delete { background: #fee2e2; color: var(--danger); }

    .empty-seances {
        text-align: center;
        padding: 40px;
        color: var(--gray-600);
        background: var(--gray-50);
    }

    /* Modal */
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
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
    }

    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--gray-200);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; padding: 0 24px; }
    .form-group { padding: 12px 24px; }
    .form-group label { display: block; margin-bottom: 6px; font-weight: 500; font-size: 0.8rem; }
    .required { color: var(--danger); }
    .form-control { width: 100%; padding: 10px 14px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.85rem; }

    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--gray-200);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-cancel { background: var(--gray-100); color: var(--gray-600); border: none; padding: 8px 20px; border-radius: 8px; cursor: pointer; }
    .btn-save { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white; border: none; padding: 8px 20px; border-radius: 8px; cursor: pointer; }
    .btn-warning { background: var(--warning); }
    .btn-danger { background: var(--danger); }

    @media (max-width: 768px) {
        .timeline { flex-direction: column; }
        .timeline-connector { display: none; }
        .form-row { grid-template-columns: 1fr; }
        .dossier-header { flex-direction: column; text-align: center; }
        .dossier-meta { justify-content: center; }
    }
</style>

<script>
    let currentStadeId = null;

    function openAddSeanceModal(stadeId) {
        currentStadeId = stadeId;
        document.getElementById('addSeanceForm').action = `/suivi/stades/${stadeId}/seances`;
        document.getElementById('addSeanceModal').style.display = 'flex';
    }

    function openEditSeanceModal(seanceId) {
        fetch(`/suivi/seances/${seanceId}/data`)
            .then(response => response.json())
            .then(data => {
                const s = data.seance;
                document.getElementById('editSeanceForm').action = `/suivi/seances/${seanceId}`;
                document.getElementById('edit_date_seance').value = s.date_seance;
                document.getElementById('edit_heure').value = s.heure || '';
                document.getElementById('edit_lieu').value = s.lieu || '';
                document.getElementById('edit_description').value = s.description;
                document.getElementById('edit_decision').value = s.decision || '';
                document.getElementById('edit_notes').value = s.notes || '';
                document.getElementById('edit_statut').value = s.statut;
                document.getElementById('editSeanceModal').style.display = 'flex';
            });
    }

    function deleteSeance(seanceId) {
        if (confirm('Supprimer cette séance ?')) {
            fetch(`/suivi/seances/${seanceId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            }).then(() => location.reload());
        }
    }

    function completeStade(stadeId) {
        if (confirm('Terminer ce stade ?')) {
            fetch(`/suivi/stades/${stadeId}/complete`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            }).then(res => res.json()).then(data => { if(data.success) location.reload(); });
        }
    }

    function openSuspendreModal() {
        document.getElementById('suspendreForm').action = `/suivi/dossier/{{ $dossier->id }}/suspendre`;
        document.getElementById('suspendreModal').style.display = 'flex';
    }

    function openClotureModal() {
        document.getElementById('clotureForm').action = `/suivi/dossier/{{ $dossier->id }}/cloturer`;
        document.getElementById('clotureModal').style.display = 'flex';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
</script>
@endsection