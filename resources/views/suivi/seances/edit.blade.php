@extends('layouts.app')

@section('title', 'Modifier l\'audience - ANP Legal System')
@section('page-title', 'Modifier l\'audience')

@section('content')
@vite('resources/css/dossiers.css')
@vite('resources/css/suivi-dossiers.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

{{-- ✅ Récupérer dossier_id de façon sûre --}}
@php
    $dossierId = $seance->dossier_id ?? optional($seance->stade)->dossier_id;
@endphp

<div class="form-container">
    <div class="form-header">
        <h2>
            <i class="fas fa-edit"></i>
            Modifier l'audience
            <span style="font-size: 0.8rem; color: #64748b;">
                ({{ $seance->stade->dossier->numero_dossier ?? '-' }}
                - {{ $seance->stade->type_label ?? '-' }})
            </span>
        </h2>
    </div>

    {{-- ✅ form et @csrf bien séparés --}}
    <form action="{{ route('suivi.seances.update', ['seanceId' => $seance->id]) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-body">

            {{-- Statut actuel --}}
            <div class="form-group"
                 style="background: #f8fafc; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                <label><i class="fas fa-info-circle"></i> Statut actuel</label>
                <div>
                    @if($seance->statut == 'programmee')
                        <span class="badge" style="background: #fef3c7; color: #92400e;">
                            <i class="fas fa-clock"></i> Programmée
                        </span>
                    @elseif($seance->statut == 'realisee')
                        <span class="badge" style="background: #d1fae5; color: #065f46;">
                            <i class="fas fa-check-circle"></i> Réalisée
                        </span>
                    @else
                        <span class="badge" style="background: #fee2e2; color: #991b1b;">
                            <i class="fas fa-calendar-times"></i> Reportée
                        </span>
                    @endif
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>
                        <i class="fas fa-tag"></i> Nouveau statut
                        <span class="required">*</span>
                    </label>
                    <select name="statut"
                            id="statut"
                            class="form-control"
                            required
                            onchange="toggleForms()">
                        <option value="programmee"
                            {{ old('statut', $seance->statut) == 'programmee' ? 'selected' : '' }}>
                            Programmée
                        </option>
                        <option value="realisee"
                            {{ old('statut', $seance->statut) == 'realisee' ? 'selected' : '' }}>
                            Réalisée (Tenue)
                        </option>
                        <option value="reportee"
                            {{ old('statut', $seance->statut) == 'reportee' ? 'selected' : '' }}>
                            Reportée
                        </option>
                    </select>
                    @error('statut')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>
                        <i class="fas fa-calendar-alt"></i> Date de l'audience
                        <span class="required">*</span>
                    </label>
                    <input type="date"
                           name="date_seance"
                           class="form-control @error('date_seance') is-invalid @enderror"
                           value="{{ old('date_seance', optional($seance->date_seance)->format('Y-m-d')) }}"
                           required>
                    @error('date_seance')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label>
                    <i class="fas fa-align-left"></i> Description
                    <span class="required">*</span>
                </label>
                <textarea name="description"
                          rows="3"
                          class="form-control @error('description') is-invalid @enderror"
                          required>{{ old('description', $seance->description) }}</textarea>
                @error('description')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            {{-- ════════════════════════════════════════
                 Bloc PROGRAMMÉE
            ════════════════════════════════════════ --}}
            <div id="programmeeForm"
                 class="dynamic-fields"
                 style="{{ old('statut', $seance->statut) != 'programmee' ? 'display:none;' : '' }}">

                <div class="row">
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Lieu</label>
                        <input type="text"
                               name="lieu"
                               class="form-control"
                               value="{{ old('lieu', $seance->lieu) }}">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Heure</label>
                        <input type="time"
                               name="heure"
                               class="form-control"
                               value="{{ old('heure', $seance->heure) }}">
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-gavel"></i> Décision</label>
                    <textarea name="decision"
                              rows="2"
                              class="form-control">{{ old('decision', $seance->decision) }}</textarea>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-sticky-note"></i> Notes</label>
                    <textarea name="notes"
                              rows="2"
                              class="form-control">{{ old('notes', $seance->notes) }}</textarea>
                </div>
            </div>

            {{-- ════════════════════════════════════════
                 Bloc RÉALISÉE
            ════════════════════════════════════════ --}}
            <div id="realiseeForm"
                 class="dynamic-fields"
                 style="{{ old('statut', $seance->statut) != 'realisee' ? 'display:none;' : '' }}">

                <div class="form-group">
                    <label>
                        <i class="fas fa-gavel"></i> Jugement de l'audience
                        <span class="required">*</span>
                    </label>
                    <textarea name="jugement"
                              rows="5"
                              class="form-control @error('jugement') is-invalid @enderror">{{ old('jugement', $seance->jugement ?? '') }}</textarea>
                    <div class="help-text">
                        Décision du juge, verdict, ou conclusions de l'audience
                    </div>
                    @error('jugement')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pièces jointes existantes --}}
                @if(!empty($seance->pieces_jointes) && count($seance->pieces_jointes) > 0)
                <div class="form-group">
                    <label><i class="fas fa-paperclip"></i> Pièces jointes existantes</label>
                    <div style="background: #f8fafc; border-radius: 8px; padding: 12px;">
                        @foreach($seance->pieces_jointes as $index => $piece)
                        <div style="display:flex; justify-content:space-between;
                                    align-items:center; padding:8px;
                                    border-bottom:1px solid #e2e8f0;">
                            <a href="{{ Storage::url($piece) }}"
                               target="_blank"
                               style="color:#1e3a6e; text-decoration:none;">
                                <i class="fas fa-file-pdf"></i> {{ basename($piece) }}
                            </a>
                            <button type="button"
                                    class="btn-action btn-delete"
                                    style="padding:4px 8px;"
                                    onclick="deletePieceJointe({{ $seance->id }}, {{ $index }})">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="form-group">
                    <label><i class="fas fa-upload"></i> Ajouter des pièces jointes</label>
                    <input type="file"
                           name="pieces_jointes[]"
                           class="form-control"
                           multiple
                           accept=".pdf,.jpg,.jpeg,.png">
                    <div class="help-text">Formats acceptés : PDF, JPG, PNG (max 5 Mo/fichier)</div>
                </div>
            </div>

            {{-- ════════════════════════════════════════
                 Bloc REPORTÉE
            ════════════════════════════════════════ --}}
            <div id="reporteeForm"
                 class="dynamic-fields"
                 style="{{ old('statut', $seance->statut) != 'reportee' ? 'display:none;' : '' }}">

                @if($seance->date_report)
                <div style="background:#fef3c7; padding:12px;
                            border-radius:8px; margin-bottom:20px;">
                    <strong><i class="fas fa-info-circle"></i> Report précédent :</strong><br>
                    Reporté le : {{ \Carbon\Carbon::parse($seance->date_report)->format('d/m/Y H:i') }}<br>
                    Motif : {{ $seance->motif_report }}
                </div>
                @endif

                <div class="row">
                    <div class="form-group">
                        <label>
                            <i class="fas fa-calendar-alt"></i> Nouvelle date d'audience
                            <span class="required">*</span>
                        </label>
                        <input type="date"
                               name="nouvelle_date"
                               class="form-control @error('nouvelle_date') is-invalid @enderror"
                               value="{{ old('nouvelle_date') }}">
                        @error('nouvelle_date')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-comment"></i> Motif du report
                            <span class="required">*</span>
                        </label>
                        <input type="text"
                               name="motif_report"
                               class="form-control @error('motif_report') is-invalid @enderror"
                               value="{{ old('motif_report') }}">
                        @error('motif_report')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Détails du motif</label>
                    <textarea name="motif_report_detail"
                              rows="3"
                              class="form-control">{{ old('motif_report_detail') }}</textarea>
                </div>
            </div>

        </div>{{-- fin .form-body --}}

        <div class="form-actions">
            {{-- ✅ dossier_id récupéré de façon sûre en haut du fichier --}}
            <a href="{{ route('suivi.show', $dossierId) }}" class="btn-cancel">
                <i class="fas fa-times"></i> Annuler
            </a>
            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i> Mettre à jour
            </button>
        </div>

    </form>
</div>

@push('scripts')
<script>
function toggleForms() {
    const statut = document.getElementById('statut').value;

    ['programmeeForm', 'realiseeForm', 'reporteeForm'].forEach(id => {
        document.getElementById(id).style.display = 'none';
    });

    const map = {
        programmee : 'programmeeForm',
        realisee   : 'realiseeForm',
        reportee   : 'reporteeForm',
    };

    if (map[statut]) {
        document.getElementById(map[statut]).style.display = 'block';
    }
}

function deletePieceJointe(seanceId, index) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette pièce jointe ?')) return;

    fetch(`/suivi/seances/${seanceId}/pieces/${index}`, {
        method : 'DELETE',
        headers: {
            'X-CSRF-TOKEN' : '{{ csrf_token() }}',
            'Content-Type' : 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Erreur lors de la suppression');
        }
    })
    .catch(() => alert('Erreur réseau lors de la suppression'));
}

document.addEventListener('DOMContentLoaded', toggleForms);
</script>
@endpush

@endsection