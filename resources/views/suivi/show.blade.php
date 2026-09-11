@extends('layouts.app')

@section('title', 'Suivi dossier - ' . $dossier->numero_dossier)
@section('page-title', 'Suivi du dossier')

@section('content')
@vite('resources/css/suivi_dossiers.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="suivi-container">

    {{-- ── Header du dossier ────────────────────────────────── --}}
    <div class="dossier-header">
        <div class="dossier-header-info">
            <h1>
                <i class="fas fa-folder-open"></i>
                {{ $dossier->numero_dossier }} — {{ $dossier->affaire }}
            </h1>
            <div class="dossier-meta">
                <span>
                    <i class="fas fa-user"></i>
                    Avocat : {{ $dossier->avocat
                        ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom
                        : 'Non affecté' }}
                </span>
                <span>
                    <i class="fas fa-calendar-alt"></i>
                    Créé le {{ $dossier->date_creation->format('d/m/Y') }}
                </span>
                <span>
                    <i class="fas fa-gavel"></i>
                    Partie adverse : {{ $dossier->partie_adverse_label }}
                </span>
            </div>

            @if($dossier->statut === 'cloture')
                <div class="alert-cloture">
                    <i class="fas fa-check-circle"></i>
                    Dossier clôturé le {{ \Carbon\Carbon::parse($dossier->date_cloture)->format('d/m/Y') }}
                    @if($dossier->motif_cloture)
                        <br><small>Motif : {{ $dossier->motif_cloture }}</small>
                    @endif
                </div>
            @elseif($dossier->statut === 'suspendu')
                <div class="alert-suspension">
                    <i class="fas fa-pause-circle"></i> Dossier suspendu
                </div>
            @endif
        </div>

        <div class="dossier-header-actions">
            @if($dossier->statut === 'cloture')
                <form action="{{ route('suivi.dossiers.reouvrir', $dossier->id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-reouvrir"
                            onclick="return confirm('Rouvrir ce dossier ?')">
                        <i class="fas fa-folder-open"></i> Rouvrir
                    </button>
                </form>
            @elseif($dossier->statut === 'suspendu')
                <form action="{{ route('suivi.dossiers.reprendre', $dossier->id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-reprendre">
                        <i class="fas fa-play"></i> Reprendre
                    </button>
                </form>
            @else
                <div style="display:flex; gap:10px;">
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

    {{-- ── Timeline ─────────────────────────────────────────── --}}
    <div class="timeline">
        @php
            $stadesOrder = [
                'premiere_instance' => ['label' => 'Première instance', 'icon' => 'fa-gavel'],
                'appel'             => ['label' => 'Appel',             'icon' => 'fa-balance-scale'],
                'cassation'         => ['label' => 'Cassation',         'icon' => 'fa-landmark'],
            ];
            $currentStade = $stadeActuel->type ?? 'premiere_instance';
        @endphp

        @foreach($stadesOrder as $key => $info)
            @php
                $stadeObj    = $stades[$key] ?? null;
                $isCompleted = $stadeObj && $stadeObj->statut === 'termine';
                $isActive    = ($stadeObj && $stadeObj->statut === 'en_cours')
                             || (!$stadeObj && $key === $currentStade);
                $statusClass = $isCompleted ? 'completed' : ($isActive ? 'active' : 'pending');
                $statusText  = $isCompleted ? 'Terminé'   : ($isActive ? 'En cours' : 'En attente');
            @endphp

            <div class="timeline-step {{ $statusClass }}"
                 onclick="scrollToStade('{{ $key }}')">
                <div class="step-icon"><i class="fas {{ $info['icon'] }}"></i></div>
                <div class="step-title">{{ $info['label'] }}</div>
                <span class="step-status">{{ $statusText }}</span>
            </div>

            @if(!$loop->last)
                <div class="timeline-connector {{ $isCompleted ? 'completed' : '' }}"></div>
            @endif
        @endforeach
    </div>

    {{-- ── Stades avec audiences ──────────────────────────────── --}}
    @foreach($stadesOrder as $key => $info)
        @php
            $stade       = $stades[$key] ?? null;
            $isActive    = $stade && $stade->statut === 'en_cours';
            $isCompleted = $stade && $stade->statut === 'termine';
            $isPending   = $stade && $stade->statut === 'en_attente';
        @endphp

        <div class="stade-card" id="stade-{{ $key }}">

            <div class="stade-card-header">
                <div class="stade-title">
                    <i class="fas {{ $info['icon'] }} stade-icon"></i>
                    <h3>{{ $info['label'] }}</h3>
                    {!! $stade
                        ? $stade->statut_badge
                        : '<span class="stade-badge stade-badge-en_attente">En attente</span>' !!}
                </div>

                @if($isActive && $dossier->statut !== 'cloture' && $dossier->statut !== 'suspendu')
                    <div class="stade-actions">
                        <a href="{{ route('suivi.seances.create', $stade->id) }}"
                           class="btn-add-seance">
                            <i class="fas fa-plus"></i> Nouvelle audience
                        </a>
                        <button class="btn-complete-stade"
                                onclick="completeStade({{ $stade->id }})">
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
                                {{-- ✅ Colonne Décision SUPPRIMÉE --}}
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stade->seances as $seance)
                                <tr>
                                    <td>
                                        {{ $seance->date_formatee }}
                                        @if($seance->statut === 'reportee' && $seance->date_seance)
                                            <br>
                                            <small class="text-danger">
                                                Reportée au :
                                                {{ optional($seance->date_seance)->format('d/m/Y') }}
                                            </small>
                                        @endif
                                    </td>

                                    <td>{{ $seance->heure_formatee }}</td>

                                    <td>{{ $seance->lieu ?? '-' }}</td>

                                    <td>
                                        {{ Str::limit($seance->description, 50) }}
                                        @if($seance->statut === 'realisee' && $seance->jugement)
                                            <br>
                                            <small class="text-success">
                                                <i class="fas fa-balance-scale"></i>
                                                Jugement : {{ Str::limit($seance->jugement, 30) }}
                                            </small>
                                        @endif
                                        @if($seance->statut === 'reportee' && $seance->motif_report)
                                            <br>
                                            <small class="text-warning">
                                                <i class="fas fa-calendar-times"></i>
                                                Motif : {{ Str::limit($seance->motif_report, 30) }}
                                            </small>
                                        @endif
                                    </td>

                                    {{-- ✅ Cellule Décision SUPPRIMÉE --}}

                                    <td>{!! $seance->statut_badge !!}</td>

                                    <td class="action-buttons">
                                        <a href="{{ route('suivi.seances.edit', $seance->id) }}"
                                           class="btn-icon btn-edit" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn-icon btn-delete"
                                                onclick="deleteSeance({{ $seance->id }})"
                                                title="Supprimer">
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
                </div>

            @else
                <div class="empty-seances">
                    <i class="fas fa-calendar-week"></i>
                    <p>Aucune audience pour ce stade</p>
                    @if($isActive && $dossier->statut !== 'cloture' && $dossier->statut !== 'suspendu')
                        <a href="{{ route('suivi.seances.create', $stade->id) }}"
                           class="btn-add-seance">
                            <i class="fas fa-plus"></i> Ajouter une audience
                        </a>
                    @endif
                </div>
            @endif

        </div>
    @endforeach

</div>{{-- /suivi-container --}}

{{-- ── Modal Suspension ─────────────────────────────────────── --}}
<div id="suspendreModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-pause"></i> Suspendre le dossier</h3>
            <button class="modal-close" onclick="closeModal('suspendreModal')">&times;</button>
        </div>
        <form method="POST"
              action="{{ route('suivi.dossiers.suspendre', $dossier->id) }}">
            @csrf
            <div class="form-group">
                <label>Motif de suspension <span class="required">*</span></label>
                <textarea name="motif_suspension" rows="3"
                          class="form-control" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel"
                        onclick="closeModal('suspendreModal')">Annuler</button>
                <button type="submit"
                        class="btn-save btn-warning">Suspendre</button>
            </div>
        </form>
    </div>
</div>

{{-- ── Modal Clôture ────────────────────────────────────────── --}}
<div id="clotureModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-ban"></i> Clôturer le dossier</h3>
            <button class="modal-close" onclick="closeModal('clotureModal')">&times;</button>
        </div>
        <form method="POST"
              action="{{ route('suivi.dossiers.cloturer', $dossier->id) }}">
            @csrf
            <div class="form-group">
                <label>Date de clôture <span class="required">*</span></label>
                <input type="date" name="date_cloture"
                       class="form-control"
                       value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label>Motif de clôture</label>
                <textarea name="motif_cloture" rows="3"
                          class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>Décision finale</label>
                <textarea name="decision_finale" rows="3"
                          class="form-control"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel"
                        onclick="closeModal('clotureModal')">Annuler</button>
                <button type="submit"
                        class="btn-save btn-danger">Confirmer la clôture</button>
            </div>
        </form>
    </div>
</div>

<style>
    :root {
        --primary       : #1e3a6e;
        --primary-light : #2952a3;
        --success       : #10b981;
        --warning       : #f59e0b;
        --danger        : #ef4444;
        --info          : #3b82f6;
        --gray-50       : #f8fafc;
        --gray-100      : #f1f5f9;
        --gray-200      : #e2e8f0;
        --gray-600      : #475569;
        --gray-700      : #334155;
        --gray-800      : #1e293b;
    }

    .suivi-container { max-width: 1400px; margin: 0 auto; padding: 24px; }

    /* Header dossier */
    .dossier-header {
        background     : white;
        border-radius  : 16px;
        padding        : 24px;
        margin-bottom  : 30px;
        border         : 1px solid var(--gray-200);
        display        : flex;
        justify-content: space-between;
        align-items    : center;
        flex-wrap      : wrap;
        gap            : 20px;
    }

    .dossier-header-info h1 { font-size: 1.4rem; color: var(--primary); margin-bottom: 12px; }

    .dossier-meta {
        display  : flex;
        flex-wrap: wrap;
        gap      : 20px;
        color    : var(--gray-600);
        font-size: 0.85rem;
    }

    .dossier-meta i { margin-right: 6px; }

    .alert-cloture, .alert-suspension {
        margin-top   : 12px;
        padding      : 8px 16px;
        border-radius: 8px;
        font-size    : 0.85rem;
    }

    .alert-cloture   { background: #d1fae5; color: #065f46; }
    .alert-suspension{ background: #fef3c7; color: #92400e; }

    .dossier-header-actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }

    .btn-cloturer, .btn-suspendre, .btn-reprendre, .btn-reouvrir {
        padding      : 10px 20px;
        border-radius: 8px;
        border       : none;
        cursor       : pointer;
        font-size    : 0.85rem;
        font-weight  : 500;
        transition   : all 0.3s;
        display      : inline-flex;
        align-items  : center;
        gap          : 6px;
    }

    .btn-cloturer  { background: var(--danger);  color: white; }
    .btn-suspendre { background: var(--warning);  color: white; }
    .btn-reprendre { background: var(--success);  color: white; }
    .btn-reouvrir  { background: var(--info);     color: white; }

    .btn-back {
        background     : var(--gray-100);
        color          : var(--gray-600);
        padding        : 10px 20px;
        border-radius  : 8px;
        text-decoration: none;
        display        : inline-flex;
        align-items    : center;
        gap            : 8px;
        font-size      : 0.85rem;
    }

    /* Timeline */
    .timeline {
        display        : flex;
        align-items    : center;
        justify-content: space-between;
        margin-bottom  : 40px;
        gap            : 20px;
        flex-wrap      : wrap;
    }

    .timeline-step {
        flex         : 1;
        text-align   : center;
        background   : white;
        border-radius: 12px;
        padding      : 20px 16px;
        border       : 1px solid var(--gray-200);
        transition   : all 0.3s;
        min-width    : 150px;
        cursor       : pointer;
    }

    .timeline-step:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .timeline-step.active    { border-color: var(--primary); background: linear-gradient(135deg,#f8fafc,#ffffff); box-shadow: 0 4px 20px rgba(30,58,110,0.1); }
    .timeline-step.completed { border-color: var(--success); background: #f0fdf4; }

    .step-icon  { font-size: 2rem; margin-bottom: 12px; }
    .step-title { font-weight: 600; color: var(--gray-800); margin-bottom: 8px; }
    .step-status{ font-size: 0.7rem; padding: 4px 12px; border-radius: 20px; background: var(--gray-100); display: inline-block; }

    .timeline-step.active    .step-status { background: #dbeafe; color: #1e40af; }
    .timeline-step.completed .step-status { background: #d1fae5; color: #065f46; }

    .timeline-connector           { flex: 0.2; height: 2px; background: var(--gray-200); }
    .timeline-connector.completed { background: var(--success); }

    /* Stade card */
    .stade-card {
        background   : white;
        border-radius: 16px;
        margin-bottom: 24px;
        border       : 1px solid var(--gray-200);
        overflow     : hidden;
    }

    .stade-card-header {
        padding        : 20px 24px;
        background     : linear-gradient(135deg, var(--gray-50), #ffffff);
        border-bottom  : 1px solid var(--gray-200);
        display        : flex;
        justify-content: space-between;
        align-items    : center;
        flex-wrap      : wrap;
        gap            : 16px;
    }

    .stade-title { display: flex; align-items: center; gap: 12px; }
    .stade-icon  { font-size: 1.4rem; color: var(--primary); }
    .stade-title h3 { font-size: 1.1rem; color: var(--primary); margin: 0; }

    .stade-badge            { padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; }
    .stade-badge-en_attente { background: #fef3c7; color: #92400e; }
    .stade-badge-en_cours   { background: #dbeafe; color: #1e40af; }
    .stade-badge-termine    { background: #d1fae5; color: #065f46; }

    .stade-actions { display: flex; gap: 10px; flex-wrap: wrap; }

    .btn-add-seance, .btn-complete-stade {
        padding      : 8px 16px;
        border-radius: 8px;
        border       : none;
        cursor       : pointer;
        font-size    : 0.8rem;
        font-weight  : 500;
        transition   : all 0.3s;
        display      : inline-flex;
        align-items  : center;
        gap          : 6px;
        text-decoration: none;
    }

    .btn-add-seance      { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white; }
    .btn-complete-stade  { background: var(--success); color: white; }

    /* Tableau audiences — colonne Décision supprimée */
    .seances-table-wrapper { overflow-x: auto; }
    .seances-table         { width: 100%; border-collapse: collapse; }

    .seances-table th {
        padding       : 14px 16px;
        background    : var(--gray-50);
        color         : var(--gray-600);
        font-size     : 0.7rem;
        font-weight   : 600;
        text-transform: uppercase;
        border-bottom : 1px solid var(--gray-200);
        white-space   : nowrap;
    }

    .seances-table td {
        padding        : 12px 16px;
        font-size      : 0.85rem;
        border-bottom  : 1px solid var(--gray-100);
        vertical-align : middle;
    }

    .seances-table tbody tr:hover { background: var(--gray-50); }

    .statut-badge {
        display     : inline-flex;
        align-items : center;
        gap         : 5px;
        padding     : 4px 10px;
        border-radius: 20px;
        font-size   : 0.7rem;
        font-weight : 600;
    }

    .statut-programmee { background: #fef3c7; color: #92400e; }
    .statut-realisee   { background: #d1fae5; color: #065f46; }
    .statut-reportee   { background: #fee2e2; color: #991b1b; }

    .action-buttons { display: flex; gap: 8px; justify-content: center; }

    .btn-icon {
        padding      : 6px 10px;
        border-radius: 6px;
        border       : none;
        cursor       : pointer;
        transition   : all 0.2s;
        display      : inline-flex;
        align-items  : center;
        text-decoration: none;
        font-size    : 0.8rem;
    }

    .btn-edit   { background: var(--gray-100); color: var(--gray-600); }
    .btn-delete { background: #fee2e2;          color: var(--danger);   }
    .btn-edit:hover   { background: var(--gray-200); }
    .btn-delete:hover { background: #fecaca; }

    .empty-seances {
        text-align   : center;
        padding      : 40px;
        color        : var(--gray-600);
        background   : var(--gray-50);
    }

    .empty-seances i { font-size: 2rem; display: block; margin-bottom: 12px; opacity: 0.4; }

    /* Modals */
    .modal {
        position  : fixed;
        top: 0; left: 0;
        width     : 100%;
        height    : 100%;
        background: rgba(0,0,0,0.5);
        display   : flex;
        align-items    : center;
        justify-content: center;
        z-index   : 2000;
    }

    .modal-content {
        background   : white;
        border-radius: 16px;
        width        : 90%;
        max-width    : 600px;
        max-height   : 90vh;
        overflow-y   : auto;
    }

    .modal-header {
        padding        : 20px 24px;
        border-bottom  : 1px solid var(--gray-200);
        display        : flex;
        justify-content: space-between;
        align-items    : center;
    }

    .modal-close { background: none; border: none; font-size: 1.4rem; cursor: pointer; color: var(--gray-600); }

    .form-group { padding: 12px 24px; }
    .form-group label { display: block; margin-bottom: 6px; font-weight: 500; font-size: 0.8rem; color: var(--gray-700); }
    .required   { color: var(--danger); }
    .form-control { width: 100%; padding: 10px 14px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.85rem; box-sizing: border-box; }
    .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(30,58,110,0.08); }

    .modal-footer {
        padding        : 16px 24px;
        border-top     : 1px solid var(--gray-200);
        display        : flex;
        justify-content: flex-end;
        gap            : 12px;
    }

    .btn-cancel  { background: var(--gray-100); color: var(--gray-600); border: none; padding: 8px 20px; border-radius: 8px; cursor: pointer; font-size: 0.85rem; }
    .btn-save    { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white; border: none; padding: 8px 20px; border-radius: 8px; cursor: pointer; font-size: 0.85rem; }
    .btn-warning { background: var(--warning) !important; }
    .btn-danger  { background: var(--danger)  !important; }

    .text-danger  { color: var(--danger);  }
    .text-success { color: var(--success); }
    .text-warning { color: var(--warning); }

    @media (max-width: 768px) {
        .timeline             { flex-direction: column; }
        .timeline-connector   { display: none; }
        .dossier-header       { flex-direction: column; text-align: center; }
        .dossier-meta         { justify-content: center; }
        .stade-card-header    { flex-direction: column; align-items: flex-start; }
        .stade-actions        { width: 100%; }
        .seances-table th,
        .seances-table td     { padding: 10px 12px; font-size: 0.78rem; }
    }
</style>

<script>
function deleteSeance(seanceId) {
    fetch(`/suivi/seances/${seanceId}`, {
        method : 'DELETE',
        headers: {
            'X-CSRF-TOKEN' : '{{ csrf_token() }}',
            'Content-Type' : 'application/json'
        }
    }).then(() => location.reload());
}

function completeStade(stadeId) {
    fetch(`/suivi/stades/${stadeId}/complete`, {
        method : 'POST',
        headers: {
            'X-CSRF-TOKEN' : '{{ csrf_token() }}',
            'Content-Type' : 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => { if (data.success) location.reload(); });
}

function openSuspendreModal() { document.getElementById('suspendreModal').style.display = 'flex'; }
function openClotureModal()   { document.getElementById('clotureModal').style.display   = 'flex'; }

function closeModal(id) { document.getElementById(id).style.display = 'none'; }

function scrollToStade(key) {
    document.getElementById('stade-' + key)
        ?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

window.onclick = function (e) {
    if (e.target.classList.contains('modal')) e.target.style.display = 'none';
};
</script>

@endsection