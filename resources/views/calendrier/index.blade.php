@extends('layouts.app')

@section('title', 'Calendrier des audiences - ANP Legal System')
@section('page-title', 'Calendrier des audiences')

@section('content')
@vite('resources/css/calendrier.css')
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css"
      rel="stylesheet">

{{-- ── Statistiques ──────────────────────────────────────────── --}}
<div class="stats-calendar">
    <div class="stat-card">
        <i class="fas fa-calendar-alt stat-icon"></i>
        <h3>Total</h3>
        <div class="number">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-calendar-day stat-icon"></i>
        <h3>À venir</h3>
        <div class="number">{{ $stats['a_venir'] }}</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-clock stat-icon"></i>
        <h3>Programmées</h3>
        <div class="number">{{ $stats['programmees'] }}</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-check-circle stat-icon"></i>
        <h3>Réalisées</h3>
        <div class="number">{{ $stats['realisees'] }}</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-calendar-times stat-icon"></i>
        <h3>Reportées</h3>
        <div class="number">{{ $stats['reportees'] }}</div>
    </div>
</div>

{{-- ── Bloc principal ─────────────────────────────────────────── --}}
<div class="calendrier-page">

    {{-- Topbar --}}
    <div class="calendrier-topbar">
        <div class="calendrier-topbar-title">
            <div class="icon-box">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h2>Calendrier des audiences</h2>
        </div>
        <div class="calendrier-legend">
            <div class="legend-item">
                <span class="legend-dot programmee"></span> Programmée
            </div>
            <div class="legend-item">
                <span class="legend-dot realisee"></span> Réalisée
            </div>
            <div class="legend-item">
                <span class="legend-dot reportee"></span> Reportée
            </div>
        </div>
    </div>

    {{-- ── Flex row : calendrier + panneau ──────────────────── --}}
    <div class="calendrier-content" id="calendrierContent">

        {{-- Calendrier --}}
        <div class="calendar-wrapper" id="calendarWrapper">
            <div id="calendar"></div>
        </div>

        {{-- Panneau détail (se déploie à droite) --}}
        <div class="detail-panel" id="detailPanel">

            {{-- Header sans bouton fermer --}}
            <div class="detail-panel-header">
                <h3>
                    <i class="fas fa-calendar-check"></i>
                    Détails de l'audience
                </h3>
                <p class="detail-panel-subtitle">
                    Cliquez sur une autre audience pour naviguer
                </p>
            </div>

            {{-- Contenu dynamique --}}
            <div id="detailContent"
                 style="display:flex; flex-direction:column; flex:1; overflow:hidden; min-height:0;">
                <div class="detail-placeholder">
                    <i class="fas fa-hand-pointer"></i>
                    <p>Sélectionnez une audience<br>dans le calendrier</p>
                </div>
            </div>

        </div>{{-- /detail-panel --}}

    </div>{{-- /calendrier-content --}}

</div>{{-- /calendrier-page --}}

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/fr.js"></script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const contentEl     = document.getElementById('calendrierContent');
    const detailPanel   = document.getElementById('detailPanel');
    const detailContent = document.getElementById('detailContent');
    let   calendarInst  = null;
    let   selectedEl    = null;

    const stadeLabels  = {
        premiere_instance : '1ère instance',
        appel             : 'Appel',
        cassation         : 'Cassation',
    };
    const statutIcons  = {
        programmee : 'fa-clock',
        realisee   : 'fa-check-circle',
        reportee   : 'fa-calendar-times',
    };
    const statutLabels = {
        programmee : 'Programmée',
        realisee   : 'Réalisée',
        reportee   : 'Reportée',
    };

    // ── Init FullCalendar ─────────────────────────────────────
    calendarInst = new FullCalendar.Calendar(
        document.getElementById('calendar'), {
        locale      : 'fr',
        initialView : 'dayGridMonth',
        headerToolbar: {
            left   : 'prev,next today',
            center : 'title',
            right  : 'dayGridMonth,timeGridWeek,listMonth',
        },
        buttonText: {
            today : "Aujourd'hui",
            month : 'Mois',
            week  : 'Semaine',
            list  : 'Liste',
        },
        events             : {!! json_encode($events) !!},
        height             : 'auto',
        firstDay           : 1,
        showNonCurrentDates: false,
        fixedWeekCount     : false,
        dayMaxEvents       : 3,

        eventClick: function (info) {
            if (selectedEl) selectedEl.classList.remove('selected-event');
            selectedEl = info.el;
            info.el.classList.add('selected-event');
            loadDetails(info.event.id);
        },

        eventDidMount: function (info) {
            info.el.setAttribute('title', info.event.title);
        },
    });

    calendarInst.render();

    // ── Ouvrir le panneau + rétrécir le calendrier ────────────
    function openPanel() {
        detailPanel.classList.add('visible');
        contentEl.classList.add('panel-open');

        // Laisser le CSS transition se faire, puis updateSize
        setTimeout(() => calendarInst.updateSize(), 40);
        setTimeout(() => calendarInst.updateSize(), 420); // après transition
    }

    // ── Fermer le panneau ─────────────────────────────────────
    window.closePanel = function () {
        detailPanel.classList.remove('visible');
        contentEl.classList.remove('panel-open');

        if (selectedEl) {
            selectedEl.classList.remove('selected-event');
            selectedEl = null;
        }

        setTimeout(() => calendarInst.updateSize(), 40);
        setTimeout(() => calendarInst.updateSize(), 420);
    };

    // ── Chargement AJAX ───────────────────────────────────────
    function loadDetails(id) {
        detailContent.innerHTML = `
            <div class="detail-loader">
                <i class="fas fa-spinner"></i>
                Chargement…
            </div>`;

        openPanel();

        fetch(`/calendrier/seance/${id}`)
            .then(r  => r.json())
            .then(d  => d.success ? renderDetails(d.seance) : showError())
            .catch(showError);
    }

    // ── Rendu détails ─────────────────────────────────────────
    function renderDetails(s) {
        const stadeLabel  = stadeLabels[s.stade?.type] ?? 'Non défini';
        const statutIcon  = statutIcons[s.statut]      ?? 'fa-circle';
        const statutLabel = statutLabels[s.statut]     ?? s.statut;

        const val = v => (v && String(v).trim() !== '')
            ? `<span class="detail-row-value">${v}</span>`
            : `<span class="detail-row-value empty">Non renseigné</span>`;

        const rowJugement = s.jugement ? `
            <div class="detail-row">
                <div class="detail-row-icon"><i class="fas fa-balance-scale"></i></div>
                <div class="detail-row-content">
                    <div class="detail-row-label">Jugement</div>
                    ${val(s.jugement)}
                </div>
            </div>` : '';

        const rowReport = s.motif_report ? `
            <div class="detail-row">
                <div class="detail-row-icon"><i class="fas fa-undo-alt"></i></div>
                <div class="detail-row-content">
                    <div class="detail-row-label">Motif du report</div>
                    ${val(s.motif_report)}
                </div>
            </div>` : '';

        const rowAdverse = s.partie_adverse ? `
            <div class="detail-row">
                <div class="detail-row-icon"><i class="fas fa-user-tie"></i></div>
                <div class="detail-row-content">
                    <div class="detail-row-label">Partie adverse</div>
                    <span class="detail-row-value">${s.partie_adverse}</span>
                </div>
            </div>` : '';

        detailContent.innerHTML = `
            <div class="detail-dossier-badge">
                <div class="dossier-icon">
                    <i class="fas fa-folder-open"></i>
                </div>
                <div class="dossier-info">
                    <strong>${s.dossier.numero}</strong>
                    <span>${s.dossier.affaire}</span>
                </div>
            </div>

            <div class="detail-rows">

                <div class="detail-row">
                    <div class="detail-row-icon"><i class="fas fa-info-circle"></i></div>
                    <div class="detail-row-content">
                        <div class="detail-row-label">Statut</div>
                        <span class="status-badge status-${s.statut}">
                            <i class="fas ${statutIcon}"></i> ${statutLabel}
                        </span>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-row-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="detail-row-content">
                        <div class="detail-row-label">Date &amp; heure</div>
                        ${val(s.date_seance)}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-row-icon"><i class="fas fa-layer-group"></i></div>
                    <div class="detail-row-content">
                        <div class="detail-row-label">Stade judiciaire</div>
                        <span class="detail-row-value">${stadeLabel}</span>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-row-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="detail-row-content">
                        <div class="detail-row-label">Lieu</div>
                        ${val(s.lieu)}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-row-icon"><i class="fas fa-align-left"></i></div>
                    <div class="detail-row-content">
                        <div class="detail-row-label">Description</div>
                        ${val(s.description)}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-row-icon"><i class="fas fa-gavel"></i></div>
                    <div class="detail-row-content">
                        <div class="detail-row-label">Décision</div>
                        ${val(s.decision)}
                    </div>
                </div>

                ${rowJugement}
                ${rowReport}

                <div class="detail-row">
                    <div class="detail-row-icon"><i class="fas fa-sticky-note"></i></div>
                    <div class="detail-row-content">
                        <div class="detail-row-label">Notes</div>
                        ${val(s.notes)}
                    </div>
                </div>

                ${rowAdverse}

            </div>

            <div class="detail-panel-footer">
                <button class="btn-fermer-panel" onclick="closePanel()">
                    <i class="fas fa-chevron-right"></i> Fermer
                </button>
                <a href="/suivi/${s.dossier.id}" class="btn-voir-dossier">
                    <i class="fas fa-eye"></i> Voir le dossier
                </a>
            </div>`;
    }

    function showError() {
        detailContent.innerHTML = `
            <div class="detail-placeholder">
                <i class="fas fa-exclamation-triangle"
                   style="color:#ef4444; opacity:0.5;"></i>
                <p>Erreur lors du chargement</p>
            </div>`;
    }
});
</script>
@endpush

@endsection