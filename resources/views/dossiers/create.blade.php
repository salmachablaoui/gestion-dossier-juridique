@extends('layouts.app')

@section('title', 'Nouveau dossier - ANP Legal System')
@section('page-title', 'Nouveau dossier')

@section('content')
@vite('resources/css/dossiers.css')

<div class="form-container">
    <div class="form-header">
        <h2>Nouveau dossier juridique</h2>
    </div>
    
    <form action="{{ route('dossiers.store') }}" method="POST">
        @csrf
        
        <div class="form-body">
            <div class="row">
                <div class="form-group">
                    <label>Numero de dossier <span class="required">*</span></label>
                    <input type="text" name="numero_dossier" class="form-control @error('numero_dossier') is-invalid @enderror" value="{{ old('numero_dossier') }}" required>
                    @error('numero_dossier')<small class="error-text">{{ $message }}</small>@enderror
                </div>
                
                <div class="form-group">
                    <label>Affaire <span class="required">*</span></label>
                    <input type="text" name="affaire" class="form-control @error('affaire') is-invalid @enderror" value="{{ old('affaire') }}" required>
                    @error('affaire')<small class="error-text">{{ $message }}</small>@enderror
                </div>
            </div>
            
            <div class="form-group">
                <label>Objet du litige <span class="required">*</span></label>
                <textarea name="objet_litige" rows="3" class="form-control @error('objet_litige') is-invalid @enderror" required>{{ old('objet_litige') }}</textarea>
                @error('objet_litige')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Enjeu financier</label>
                    <input type="text" name="enjeu_financier" class="form-control @error('enjeu_financier') is-invalid @enderror" value="{{ old('enjeu_financier') }}" placeholder="Ex: 500 000 DH, A determiner, Non specifie...">
                    <div class="help-text">Vous pouvez saisir un montant ou du texte</div>
                    @error('enjeu_financier')<small class="error-text">{{ $message }}</small>@enderror
                </div>
                
                <div class="form-group">
                    <label>Avocat</label>
                    <select name="avocat_id" class="form-control @error('avocat_id') is-invalid @enderror">
                        <option value="">Selectionner un avocat</option>
                        @foreach($avocats as $avocat)
                            <option value="{{ $avocat->id }}" {{ old('avocat_id') == $avocat->id ? 'selected' : '' }}>
                                {{ $avocat->prenom }} {{ $avocat->nom }} - {{ $avocat->specialite ?? 'Generaliste' }}
                            </option>
                        @endforeach
                    </select>
                    @error('avocat_id')<small class="error-text">{{ $message }}</small>@enderror
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Date de creation <span class="required">*</span></label>
                    <input type="date" name="date_creation" class="form-control @error('date_creation') is-invalid @enderror" value="{{ old('date_creation', date('Y-m-d')) }}" required>
                    @error('date_creation')<small class="error-text">{{ $message }}</small>@enderror
                </div>
                <div class="form-group"></div>
            </div>
            
            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                <div class="help-text">Informations complementaires (optionnel)</div>
                @error('notes')<small class="error-text">{{ $message }}</small>@enderror
            </div>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('dossiers.index') }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-save">Creer le dossier</button>
        </div>
    </form>
</div>
@endsection