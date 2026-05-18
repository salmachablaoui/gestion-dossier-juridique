@extends('layouts.app')

@section('title', 'Calendrier des séances - ANP Legal System')
@section('page-title', 'Calendrier des séances')

@section('content')
<style>
    /* ============================================
       CALENDRIER STYLES
    ============================================ */
    
    /* Statistiques */
    .stats-calendar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .stat-card h3 {
        font-size: 0.75rem;
        color: #64748b;
        margin-bottom: 10px;
    }
    
    .stat-card .number {
        font-size: 2rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    /* Calendrier */
    .calendar-container {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        padding: 20px;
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
        max-width: 550px;
        max-height: 90vh;
        overflow-y: auto;
        animation: modalFadeIn 0.3s ease;
    }
    
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 20px 20px 0 0;
        color: white;
    }
    
    .modal-header h3 {
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        opacity: 0.8;
        transition: opacity 0.3s;
    }
    
    .modal-close:hover {
        opacity: 1;
    }
    
    .modal-body {
        padding: 24px;
    }
    
    .detail-row {
        display: flex;
        margin-bottom: 16px;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .detail-label {
        width: 120px;
        font-weight: 600;
        color: #475569;
        font-size: 0.8rem;
    }
    
    .detail-value {
        flex: 1;
        color: #1e293b;
        font-size: 0.85rem;
    }
    
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .status-programmee {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-realisee {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-reportee {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .btn-fermer {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.85rem;
    }
    
    .fc .fc-button-primary {
        background: #1e3a6e !important;
        border-color: #1e3a6e !important;
    }
    
    .fc .fc-button-primary:hover {
        background: #2952a3 !important;
        border-color: #2952a3 !important;
    }
    
    .fc .fc-button-primary:not(:disabled):active,
    .fc .fc-button-primary:focus {
        background: #152c52 !important;
        border-color: #152c52 !important;
    }
    
    .fc-day-today {
        background: #fef3c7 !important;
    }
    
    .fc-event {
        cursor: pointer;
        transition: transform 0.2s;
    }
    
    .fc-event:hover {
        transform: scale(1.02);
    }
    
    @media (max-width: 768px) {
        .stats-calendar {
            grid-template-columns: 1fr 1fr;
        }
        
        .detail-row {
            flex-direction: column;
            gap: 5px;
        }
        
        .detail-label {
            width: 100%;
        }
    }
</style>

<!-- Statistiques -->
<div class="stats-calendar">
    <div class="stat-card">
        <h3>Total séances</h3>
        <div class="number">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card">
        <h3>À venir</h3>
        <div class="number">{{ $stats['a_venir'] }}</div>
    </div>
    <div class="stat-card">
        <h3>Programmées</h3>
        <div class="number">{{ $stats['programmees'] }}</div>
    </div>
    <div class="stat-card">
        <h3>Réalisées</h3>
        <div class="number">{{ $stats['realisees'] }}</div>
    </div>
</div>

<!-- Calendrier -->
<div class="calendar-container">
    <div id="calendar"></div>
</div>

<!-- Modal Détails Séance -->
<div id="seanceModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>
                <i class="fas fa-calendar-check"></i>
                Détails de la séance
            </h3>
            <button class="modal-close" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="detail-row">
                <div class="detail-label">Dossier</div>
                <div class="detail-value">
                    <strong id="modalDossierNumero">-</strong><br>
                    <span id="modalDossierAffaire" style="font-size: 0.75rem; color: #64748b;">-</span>
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Date et heure</div>
                <div class="detail-value" id="modalDate">-</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Lieu</div>
                <div class="detail-value" id="modalLieu">-</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Stade</div>
                <div class="detail-value" id="modalStade">-</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Description</div>
                <div class="detail-value" id="modalDescription">-</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Décision</div>
                <div class="detail-value" id="modalDecision">-</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Notes</div>
                <div class="detail-value" id="modalNotes">-</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Statut</div>
                <div class="detail-value">
                    <span id="modalStatut" class="status-badge"></span>
                </div>
            </div>
        </div>
        <div style="padding: 16px 24px 24px; text-align: right;">
            <button class="btn-fermer" onclick="closeModal()">Fermer</button>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/fr.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        
        const calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'fr',
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listMonth'
            },
            buttonText: {
                today: 'Aujourd\'hui',
                month: 'Mois',
                week: 'Semaine',
                list: 'Liste'
            },
            events: {!! json_encode($events) !!},
            eventClick: function(info) {
                const event = info.event;
                const seanceId = event.id;
                
                fetch(`/calendrier/seance/${seanceId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const s = data.seance;
                            
                            document.getElementById('modalDossierNumero').innerHTML = s.dossier.numero;
                            document.getElementById('modalDossierAffaire').innerHTML = s.dossier.affaire;
                            document.getElementById('modalDate').innerHTML = s.date_seance;
                            document.getElementById('modalLieu').innerHTML = s.lieu;
                            document.getElementById('modalStade').innerHTML = s.stade.type === 'premiere_instance' ? 'Première instance' : (s.stade.type === 'appel' ? 'Appel' : 'Cassation');
                            document.getElementById('modalDescription').innerHTML = s.description;
                            document.getElementById('modalDecision').innerHTML = s.decision;
                            document.getElementById('modalNotes').innerHTML = s.notes;
                            
                            const statutSpan = document.getElementById('modalStatut');
                            statutSpan.innerHTML = s.statut_label;
                            statutSpan.className = `status-badge status-${s.statut}`;
                            
                            document.getElementById('seanceModal').style.display = 'flex';
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        alert('Erreur lors du chargement des détails');
                    });
            },
            eventDidMount: function(info) {
                // Ajouter un tooltip au survol
                info.el.setAttribute('title', info.event.title);
            },
            height: 'auto',
            firstDay: 1,  // Lundi comme premier jour de la semaine
            showNonCurrentDates: false,
            fixedWeekCount: false
        });
        
        calendar.render();
    });
    
    function closeModal() {
        document.getElementById('seanceModal').style.display = 'none';
    }
    
    window.onclick = function(event) {
        if (event.target === document.getElementById('seanceModal')) {
            closeModal();
        }
    }
</script>
@endsection
