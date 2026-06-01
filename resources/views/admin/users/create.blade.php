@extends('layouts.app')

@section('title', 'Ajouter un utilisateur - ANP Legal System')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite('resources/css/users.css')
<div class="form-container">
    <div class="form-header">
        <h2>Ajouter un utilisateur</h2>
    </div>
    
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        
        <div class="form-grid">
            <div class="form-group">
                <label>Nom complet <span class="required">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}">
            </div>
            
            <div class="form-group">
                <label>Rôle <span class="required">*</span></label>
                <select name="role" class="form-control" required>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                    <option value="juriste" {{ old('role') == 'juriste' ? 'selected' : '' }}>Juriste</option>
                    <option value="responsable_scan" {{ old('role') == 'responsable_scan' ? 'selected' : '' }}>Responsable Scan</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Mot de passe <span class="required">*</span></label>
                <input type="password" name="password" class="form-control" required>
                <small class="help-text">Minimum 6 caractères</small>
                @error('password')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Confirmer le mot de passe <span class="required">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Enregistrer</button>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection