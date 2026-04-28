@extends('layouts.app')

@section('title', 'Suivi dossier - ' . $dossier->numero_dossier)
@section('page-title', 'Suivi du dossier')

@section('content')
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

    .timeline-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header */
    .timeline-header {
        background: white;
        border-radius: 20px;
        padding: 24px 28px;
        margin-bottom: 28px;
        border: 1px solid var(--gray-200);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .dossier-info h2 {
        color: var(--primary);
        font-size: 1.4rem;
        margin-bottom: 8px;
    }

    .dossier-info p {
        color: var(--gray-600);
        font-size: 0.85rem;
        margin: 4px 0;
    }

    .btn-cloturer-dossier {
        background: #ef4444;
        color: white;
        padding: 10px 24px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.3s;
        margin-right: 10px;
    }

    .btn-cloturer-dossier:hover {
        background: #dc2626;
        transform: translateY(-2px);
    }

    .back-link {
        background: var(--gray-100);
        color: var(--gray-600);
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }

    .back-link:hover {
        background: var(--gray-200);
    }

    /* Timeline */
    .timeline {
        display: flex;
        align-items: stretch;
        justify-content: space-between;
        margin-bottom: 40px;
        gap: 20px;
        flex-wrap: wrap;
    }

    .timeline-step {
        flex: 1;
        text-align: center;
        background: white;
        border-radius: 16px;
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

    .timeline-step.cloture {
        border-color: #ef4444;
        background: #fef2f2;
    }

    .step-icon {
        font-size: 2rem;
        margin-bottom: 12px;
    }

    .step-title {
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .step-status {
        font-size: 0.7rem;
        padding: 4px 12px;
        border-radius: 20px;
        display: inline-block;
    }

    .status-pending { background: #fef3c7; color: #92400e; }
    .status-current { background: #dbeafe; color: #1e40af; }
    .status-completed { background: #d1fae5; color: #065f46; }
    .status-cloture { background: #fee2e2; color: #991b1b; }

    /* Stade Cards */
    .stade-card {
        background: white;
        border-radius: 20px;
        margin-bottom: 32px;
        border: 1px solid var(--gray-200);
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }

    .stade-card-header {
        padding: 20px 28px;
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
        flex-wrap: wrap;
    }

    .stade-title h3 {
        font-size: 1.2rem;
        color: var(--primary);
        margin: 0;
    }

    .stade-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .stade-badge-en_cours { background: #dbeafe; color: #1e40af; }
    .stade-badge-termine { background: #d1fae5; color: #065f46; }
    .stade-badge-en_attente { background: #fef3c7; color: #92400e; }

    /* Boutons */
    .btn-complete-stade {
        background: var(--success);
        color: white;
        padding: 8px 20px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-complete-stade:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    .btn-add-seance {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        padding: 8px 20px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.3s;
        margin-left: 10px;
    }

    .btn-add-seance:hover {
        transform: translateY(-2px);
    }

    /* Tableau des séances */
    .seances-table-wrapper {
        overflow-x: auto;
    }

    .seances-table {
        width: 100%;
        border-collapse: collapse;
    }

    .seances-table th {
        text-align: left;
        padding: 16px 20px;
        background: var(--gray-50);
        color: var(--gray-600);
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--gray-200);
    }

    .seances-table td {
        padding: 16px 20px;
        color: var(--gray-700);
        font-size: 0.85rem;
        border-bottom: 1px solid var(--gray-100);
        vertical-align: middle;
    }

    .seances-table tr:hover {
        background: var(--gray-50);
    }

    /* Badges de statut */
    .statut-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .statut-prevue {
        background: #fef3c7;
        color: #92400e;
    }

    .statut-tenue {
        background: #d1fae5;
        color: #065f46;
    }

    .statut-reportee {
        background: #fee2e2;
        color: #991b1b;
    }

    /* Boutons d'action */
    .btn-icon {
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 0.7rem;
        cursor: pointer;
        border: none;
        transition: all 0.2s;
        margin: 0 2px;
    }

    .btn-edit {
        background: var(--gray-100);
        color: var(--gray-600);
    }

    .btn-edit:hover {
        background: var(--gray-200);
    }

    .btn-delete {
        background: #fee2e2;
        color: var(--danger);
    }

    .btn-delete:hover {
        background: #fecaca;
    }

    .empty-seances {
        text-align: center;
        padding: 50px;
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
        border-radius: 20px;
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

    .modal-header h3 {
        font-size: 1.2rem;
        color: var(--gray-800);
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: var(--gray-600);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        padding: 0 24px;
    }

    .form-group {
        padding: 12px 24px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        color: var(--gray-700);
        font-size: 0.8rem;
    }

    .form-group label .required {
        color: var(--danger);
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--gray-200);
        border-radius: 10px;
        font-size: 0.85rem;
        transition: all 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }

    textarea.form-control {
        resize: vertical;
    }

    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--gray-200);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-cancel {
        background: var(--gray-100);
        color: var(--gray-600);
        border: none;
        padding: 8px 20px;
        border-radius: 10px;
        cursor: pointer;
    }

    .btn-save {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 10px;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .timeline {
            flex-direction: column;
        }
        
        .stade-card-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .seances-table th,
        .seances-table td {
            padding: 12px;
        }
        
        .timeline-header {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div class="timeline-container">
    <!-- Header -->
    <div class="timeline-header">
        <div class="dossier-info">
            <h2><i class="fas fa-folder-open" style="margin-right: 10px;"></i> {{ $dossier->numero_dossier }} - {{ $dossier->affaire }}</h2>
            <p><i class="fas fa-user"></i> Avocat: {{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</p>
            <p><i class="fas fa-calendar-alt"></i> Créé le {{ $dossier->date_creation->format('d/m/Y') }}</p>
            @if($dossier->statut === 'cloture')
                <p style="color: #10b981; margin-top: 8px;">
                    <i class="fas fa-check-circle"></i> <strong>Dossier clôturé</strong> le {{ \Carbon\Carbon::parse($dossier->date_cloture)->format('d/m/Y') }}
                </p>
                @if($dossier->motif_cloture)
                    <p style="color: #64748b; font-size: 0.8rem; margin-top: 4px;">
                        <strong>Motif:</strong> {{ $dossier->motif_cloture }}
                    </p>
                @endif
            @endif
        </div>
        <div>
            @if($dossier->statut !== 'cloture')
                <button class="btn-cloturer-dossier" onclick="cloturerDossier()">
                    <i class="fas fa-ban"></i> Clôturer le dossier
                </button>
            @endif
            <a href="{{ route('suivi.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>
    </div>

    <!-- Timeline -->
    <div class="timeline">
        @php
            $stadesInfo = [
                'premiere_instance' => ['label' => 'Première instance', 'icon' => 'fa-gavel'],
                'appel' => ['label' => 'Appel', 'icon' => 'fa-balance-scale'],
                'cassation' => ['label' => 'Cassation', 'icon' => 'fa-landmark']
            ];
        @endphp
        @foreach($stadesInfo as $key => $info)
            @php
                $stadeObj = $stades[$key] ?? null;
                $isActive = ($dossier->stade === $key && $dossier->statut !== 'cloture');
                $isCompleted = $stadeObj && $stadeObj->statut === 'termine';
                $isCloture = ($dossier->statut === 'cloture');
                $statusClass = $isCloture ? 'cloture' : ($isCompleted ? 'completed' : ($isActive ? 'active' : ''));
                $statusText = $isCloture ? 'Dossier clôturé' : ($isCompleted ? 'Terminé' : ($isActive ? 'En cours' : 'En attente'));
                $statusBadgeClass = $isCloture ? 'status-cloture' : ($isCompleted ? 'status-completed' : ($isActive ? 'status-current' : 'status-pending'));
            @endphp
            <div class="timeline-step {{ $statusClass }}">
                <div class="step-icon"><i class="fas {{ $info['icon'] }}"></i></div>
                <div class="step-title">{{ $info['label'] }}</div>
                <span class="step-status {{ $statusBadgeClass }}">{{ $statusText }}</span>
            </div>
        @endforeach
    </div>

    <!-- Stades avec tableaux -->
    @foreach(['premiere_instance', 'appel', 'cassation'] as $key)
        @php
            $stade = $stades[$key] ?? null;
            $stadeLabels = ['premiere_instance' => 'Première instance', 'appel' => 'Appel', 'cassation' => 'Cassation'];
            $stadeIcons = ['premiere_instance' => 'fa-gavel', 'appel' => 'fa-balance-scale', 'cassation' => 'fa-landmark'];
            $isActive = ($dossier->stade === $key && $dossier->statut !== 'cloture');
            $isCompleted = $stade && $stade->statut === 'termine';
        @endphp
        <div class="stade-card">
            <div class="stade-card-header">
                <div class="stade-title">
                    <i class="fas {{ $stadeIcons[$key] }}" style="font-size: 1.4rem; color: var(--primary);"></i>
                    <h3>{{ $stadeLabels[$key] }}</h3>
                    @if($stade)
                        <span class="stade-badge stade-badge-{{ $stade->statut }}">
                            {{ $stade->statut === 'en_cours' ? 'En cours' : ($stade->statut === 'termine' ? 'Terminé' : 'En attente') }}
                        </span>
                    @endif
                </div>
                <div>
                    @if($isActive && !$isCompleted && $stade && $dossier->statut !== 'cloture')
                        <button class="btn-add-seance" onclick="openAddSeanceModal({{ $stade->id }})">
                            <i class="fas fa-plus"></i> Nouvelle séance
                        </button>
                        <button class="btn-complete-stade" onclick="completeStade({{ $stade->id }})">
                            <i class="fas fa-check-circle"></i> Clôturer ce stade
                        </button>
                    @endif
                </div>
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
                                    <td>
                                        <strong>{{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/Y') }}</strong>
                                    </td>
                                    <td>
                                        {{ $seance->heure ? \Carbon\Carbon::parse($seance->heure)->format('H:i') : '-' }}
                                    </td>
                                    <td>
                                        {{ $seance->lieu ?? '-' }}
                                    </td>
                                    <td>
                                        {{ Str::limit($seance->description, 60) }}
                                    </td>
                                    <td>
                                        {{ Str::limit($seance->decision ?? '-', 50) }}
                                    </td>
                                    <td>
                                        @if($seance->statut === 'programmee')
                                            <span class="statut-badge statut-prevue">
                                                <i class="fas fa-clock"></i> Prévue
                                            </span>
                                        @elseif($seance->statut === 'realisee')
                                            <span class="statut-badge statut-tenue">
                                                <i class="fas fa-check-circle"></i> Tenue
                                            </span>
                                        @else
                                            <span class="statut-badge statut-reportee">
                                                <i class="fas fa-calendar-times"></i> Reportée
                                            </span>
                                        @endif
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
            @elseif($stade && $stade->statut === 'en_attente')
                <div class="empty-seances">
                    <i class="fas fa-hourglass-half" style="font-size: 2rem; margin-bottom: 12px; display: block; color: var(--gray-600);"></i>
                    <p>Ce stade n'est pas encore accessible</p>
                </div>
            @else
                <div class="empty-seances">
                    <i class="fas fa-calendar-week" style="font-size: 2rem; margin-bottom: 12px; display: block; color: var(--gray-600);"></i>
                    <p>Aucune séance pour ce stade</p>
                    @if($isActive && !$isCompleted && $stade && $dossier->statut !== 'cloture')
                        <button class="btn-add-seance" onclick="openAddSeanceModal({{ $stade->id }})" style="margin-top: 12px;">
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
                <textarea name="description" rows="3" class="form-control" required placeholder="Objet de la séance..."></textarea>
            </div>
            <div class="form-group">
                <label>Décision / Résultat</label>
                <textarea name="decision" rows="2" class="form-control" placeholder="Ce qui s'est passé / décision prise..."></textarea>
            </div>
            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="2" class="form-control" placeholder="Remarques supplémentaires..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('addSeanceModal')">Annuler</button>
                <button type="submit" class="btn-save">Créer la séance</button>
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
                <label>Décision / Résultat</label>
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

<!-- Modal Clôture du dossier -->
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
                <textarea name="motif_cloture" rows="3" class="form-control" placeholder="Raison de la clôture du dossier..."></textarea>
            </div>
            <div class="form-group">
                <label>Décision finale</label>
                <textarea name="decision_finale" rows="3" class="form-control" placeholder="Décision finale du dossier..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('clotureModal')">Annuler</button>
                <button type="submit" class="btn-save" style="background: #ef4444;">Confirmer la clôture</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddSeanceModal(stadeId) {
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
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors du chargement des données');
            });
    }
    
    function deleteSeance(seanceId) {
        if (confirm('Supprimer cette séance ? Cette action est irréversible.')) {
            fetch(`/suivi/seances/${seanceId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(() => location.reload())
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors de la suppression');
            });
        }
    }
    
    function completeStade(stadeId) {
        if (confirm('Clôturer ce stade ? Vous ne pourrez plus ajouter de séances à ce stade.')) {
            fetch(`/suivi/stades/${stadeId}/complete`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Erreur lors de la clôture');
                }
            });
        }
    }
    
    function cloturerDossier() {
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