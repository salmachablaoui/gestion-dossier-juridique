@extends('layouts.app')

@section('title', 'Ajouter un avocat - ANP Legal System')

@section('content')
@vite('resources/css/avocats.css')

<div class="form-container">
    <div class="form-header">
        <h2>Ajouter un avocat</h2>
    </div>
    
    <form method="POST" action="{{ route('admin.avocats.store') }}">
        @csrf
        
        <div class="form-grid">
            <div class="form-group">
                <label>Nom <span class="required">*</span></label>
                <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
                @error('nom')<small class="error">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Prénom <span class="required">*</span></label>
                <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required>
                @error('prenom')<small class="error">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email')<small class="error">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="telephone" class="form-control" value="{{ old('telephone') }}">
                @error('telephone')<small class="error">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Spécialité</label>
                <input type="text" name="specialite" class="form-control" value="{{ old('specialite') }}">
            </div>
            
            <div class="form-group">
                <label>Numéro de barreau</label>
                <input type="text" name="numero_barreau" class="form-control" value="{{ old('numero_barreau') }}">
            </div>
            
            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="ville" class="form-control" value="{{ old('ville') }}">
            </div>
            
            <div class="form-group">
                <label>Statut</label>
                <select name="statut" class="form-control">
                    <option value="actif" {{ old('statut') == 'actif' ? 'selected' : '' }}>Actif</option>
                    <option value="inactif" {{ old('statut') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Honoraire de base (DH)</label>
                <input type="number" step="0.01" name="honoraire_base" class="form-control" value="{{ old('honoraire_base') }}">
            </div>
            
            <div class="form-group-full">
                <label>Adresse</label>
                <textarea name="adresse" rows="2" class="form-control">{{ old('adresse') }}</textarea>
            </div>
            
            <div class="form-group-full">
                <label>Notes</label>
                <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Enregistrer</button>
            <a href="{{ route('admin.avocats.index') }}" class="btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection