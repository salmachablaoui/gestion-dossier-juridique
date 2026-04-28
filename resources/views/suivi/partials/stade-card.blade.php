<div class="stade-section" id="stade-{{ $stadeType }}">
    <div class="stade-header">
        <div class="stade-title">
            <h3>
                <i class="fas fa-{{ $stadeIcon }}"></i> {{ $stadeLabel }}
            </h3>
            @if($stade)
                <div class="stade-date">
                    @if($stade->date_debut)
                        <i class="fas fa-calendar-alt"></i> Début: {{ \Carbon\Carbon::parse($stade->date_debut)->format('d/m/Y') }}
                        @if($stade->date_fin)
                            <i class="fas fa-flag-checkered"></i> Fin: {{ \Carbon\Carbon::parse($stade->date_fin)->format('d/m/Y') }}
                        @endif
                    @else
                        <i class="fas fa-hourglass-start"></i> Non démarré
                    @endif
                </div>
            @endif
        </div>
        @if($stade && $stade->statut === 'en_cours')
            <button class="btn-add-seance" onclick="openAddSeanceModal({{ $stade->id }})">
                <i class="fas fa-plus"></i> Ajouter une séance
            </button>
        @endif
    </div>
    
    <div class="seances-list">
        @if($stade && $stade->seances && $stade->seances->count() > 0)
            @foreach($stade->seances as $seance)
                <div class="seance-item" data-seance-id="{{ $seance->id }}">
                    <div class="seance-header">
                        <div class="seance-info">
                            <span class="seance-date">
                                <i class="fas fa-calendar-check"></i> 
                                {{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/Y H:i') }}
                            </span>
                            <span class="seance-statut seance-statut-{{ $seance->statut }}">
                                @if($seance->statut === 'programmee')
                                    <i class="fas fa-clock"></i> Programmée
                                @elseif($seance->statut === 'realisee')
                                    <i class="fas fa-check-circle"></i> Réalisée
                                @else
                                    <i class="fas fa-calendar-times"></i> Reportée
                                @endif
                            </span>
                        </div>
                        <div class="seance-actions">
                            <button class="btn-action btn-edit-seance" onclick="openEditSeanceModal({{ $seance->id }})">
                                <i class="fas fa-edit"></i> Modifier
                            </button>
                            <button class="btn-action btn-delete-seance" onclick="deleteSeance({{ $seance->id }})">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </div>
                    </div>
                    <div class="seance-description">
                        <strong>Description:</strong> {{ $seance->description }}
                    </div>
                    @if($seance->decision)
                        <div class="seance-decision">
                            <strong>Décision:</strong> {{ $seance->decision }}
                        </div>
                    @endif
                    @if($seance->notes)
                        <div class="seance-notes">
                            <strong>Notes:</strong> {{ $seance->notes }}
                        </div>
                    @endif
                </div>
            @endforeach
        @else
            <p class="empty-seances">
                <i class="fas fa-calendar-week"></i> Aucune séance pour ce stade
            </p>
        @endif
    </div>
</div>

<style>
    .stade-section {
        background: white;
        border-radius: 16px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    
    .stade-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .stade-title h3 {
        font-size: 1.2rem;
        color: #1e3a6e;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .stade-date {
        font-size: 0.75rem;
        color: #64748b;
    }
    
    .btn-add-seance {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        padding: 8px 20px;
        border-radius: 8px;
        font-size: 0.8rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-add-seance:hover {
        transform: translateY(-2px);
    }
    
    .seances-list {
        padding: 20px 24px;
    }
    
    .empty-seances {
        text-align: center;
        padding: 30px;
        color: #94a3b8;
        background: #f8fafc;
        border-radius: 12px;
    }
    
    .seance-item {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        border-left: 4px solid #1e3a6e;
        transition: all 0.3s ease;
    }
    
    .seance-item:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .seance-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 12px;
    }
    
    .seance-info {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    
    .seance-date {
        font-weight: 600;
        color: #1e3a6e;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .seance-statut {
        font-size: 0.7rem;
        padding: 4px 10px;
        border-radius: 20px;
    }
    
    .seance-statut-programmee {
        background: #fef3c7;
        color: #92400e;
    }
    
    .seance-statut-realisee {
        background: #d1fae5;
        color: #065f46;
    }
    
    .seance-statut-reportee {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .seance-actions {
        display: flex;
        gap: 8px;
    }
    
    .btn-action {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.7rem;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-edit-seance {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-edit-seance:hover {
        background: #cbd5e1;
    }
    
    .btn-delete-seance {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .btn-delete-seance:hover {
        background: #fecaca;
    }
    
    .seance-description, .seance-decision, .seance-notes {
        margin-top: 8px;
        font-size: 0.85rem;
        line-height: 1.5;
    }
    
    .seance-decision {
        color: #10b981;
        padding-top: 8px;
        border-top: 1px dashed #e2e8f0;
    }
    
    @media (max-width: 640px) {
        .stade-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .seance-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .seance-info {
            width: 100%;
            justify-content: space-between;
        }
        
        .seance-actions {
            width: 100%;
            justify-content: flex-end;
        }
    }
</style>