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