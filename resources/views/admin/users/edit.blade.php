@extends('layouts.app')

@section('title', 'Modifier un utilisateur - ANP Legal System')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite('resources/css/users.css')

<div class="form-container">
    <div class="form-header">
        <h2>Modifier l'utilisateur : {{ $user->name }}</h2>
    </div>
    
    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <div class="form-group">
                <label>Nom complet <span class="required">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                @error('name')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                @error('email')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
            </div>
            
            <div class="form-group">
                <label>Rôle <span class="required">*</span></label>
                <select name="role" class="form-control" required>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrateur</option>
                    <option value="juriste" {{ old('role', $user->role) == 'juriste' ? 'selected' : '' }}>Juriste</option>
                    <option value="responsable_scan" {{ old('role', $user->role) == 'responsable_scan' ? 'selected' : '' }}>Responsable Scan</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Nouveau mot de passe</label>
                <input type="password" name="password" class="form-control">
                <small class="help-text">Laisser vide pour conserver le mot de passe actuel</small>
                @error('password')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            
            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Mettre à jour</button>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection