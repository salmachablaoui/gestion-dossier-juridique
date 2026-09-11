@extends('layouts.app')

@section('title', 'Ajouter une audience - ANP Legal System')
@section('page-title', 'Ajouter une audience')

@section('content')
@vite('resources/css/dossiers.css')
@vite('resources/css/suivi-dossiers.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="form-container">
    <div class="form-header">
        <h2>
            <i class="fas fa-calendar-plus"></i>
            Ajouter une audience — {{ $stade->type_label }}
            <span style="font-size:0.78rem; color:#64748b; font-weight:400;">
                ({{ $stade->dossier->numero_dossier }})
            </span>
        </h2>
    </div>

    <form action="{{ route('suivi.seances.store', $stade->id) }}" method="POST">
        @csrf

        <div class="form-body">

            <div class="row">
                <div class="form-group">
                    <label>
                        <i class="fas fa-calendar-alt"></i> Date de l'audience
                        <span class="required">*</span>
                    </label>
                    <input type="date"
                           name="date_seance"
                           class="form-control @error('date_seance') is-invalid @enderror"
                           value="{{ old('date_seance') }}"
                           required>
                    @error('date_seance')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label><i class="fas fa-clock"></i> Heure</label>
                    <input type="time"
                           name="heure"
                           class="form-control @error('heure') is-invalid @enderror"
                           value="{{ old('heure') }}">
                    @error('heure')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Lieu</label>
                <input type="text"
                       name="lieu"
                       class="form-control @error('lieu') is-invalid @enderror"
                       value="{{ old('lieu') }}"
                       placeholder="Tribunal, adresse…">
                @error('lieu')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    <i class="fas fa-align-left"></i> Description
                    <span class="required">*</span>
                </label>
                <textarea name="description"
                          rows="4"
                          class="form-control @error('description') is-invalid @enderror"
                          required
                          placeholder="Objet de l'audience…">{{ old('description') }}</textarea>
                @error('description')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            {{-- ✅ Champ Décision SUPPRIMÉ --}}

            <div class="form-group">
                <label><i class="fas fa-sticky-note"></i> Notes</label>
                <textarea name="notes"
                          rows="2"
                          class="form-control @error('notes') is-invalid @enderror"
                          placeholder="Notes supplémentaires…">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('suivi.show', $stade->dossier_id) }}" class="btn-cancel">
                <i class="fas fa-times"></i> Annuler
            </a>
            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i> Ajouter l'audience
            </button>
        </div>
    </form>
</div>
@endsection