@extends('layouts.app')

@section('title', 'Modifier un avocat - ANP Legal System')

@section('content')
@vite('resources/css/avocats.css')
<div class="form-container">
    <div class="form-header">
        <h2>Modifier l'avocat : {{ $avocat->prenom }} {{ $avocat->nom }}</h2>
    </div>
    
    <form method="POST" action="{{ route('admin.avocats.update', $avocat->id) }}">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <div class="form-group">
                <label>Nom <span class="required">*</span></label>
                <input type="text" name="nom" class="form-control" value="{{ old('nom', $avocat->nom) }}" required>
                @error('nom')<small class="error">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Prénom <span class="required">*</span></label>
                <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $avocat->prenom) }}" required>
                @error('prenom')<small class="error">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $avocat->email) }}" required>
                @error('email')<small class="error">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="telephone" class="form-control" value="{{ old('telephone', $avocat->telephone) }}">
            </div>
            
            <div class="form-group">
                <label>Spécialité</label>
                <input type="text" name="specialite" class="form-control" value="{{ old('specialite', $avocat->specialite) }}">
            </div>
            
            <div class="form-group">
                <label>Numéro de barreau</label>
                <input type="text" name="numero_barreau" class="form-control" value="{{ old('numero_barreau', $avocat->numero_barreau) }}">
            </div>
            
            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="ville" class="form-control" value="{{ old('ville', $avocat->ville) }}">
            </div>
            
            <div class="form-group">
                <label>Statut</label>
                <select name="statut" class="form-control">
                    <option value="actif" {{ old('statut', $avocat->statut) == 'actif' ? 'selected' : '' }}>Actif</option>
                    <option value="inactif" {{ old('statut', $avocat->statut) == 'inactif' ? 'selected' : '' }}>Inactif</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Honoraire de base (DH)</label>
                <input type="number" step="0.01" name="honoraire_base" class="form-control" value="{{ old('honoraire_base', $avocat->honoraire_base) }}">
            </div>
            
            <div class="form-group-full">
                <label>Adresse</label>
                <textarea name="adresse" rows="2" class="form-control">{{ old('adresse', $avocat->adresse) }}</textarea>
            </div>
            
            <div class="form-group-full">
                <label>Notes</label>
                <textarea name="notes" rows="2" class="form-control">{{ old('notes', $avocat->notes) }}</textarea>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Mettre à jour</button>
            <a href="{{ route('admin.avocats.index') }}" class="btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection