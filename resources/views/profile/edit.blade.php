@extends('layouts.app')

@section('title', 'Mon profil - ANP Legal System')

@section('content')
<div class="profile-container">
    <h1>Mon profil</h1>
    
    <div class="profile-form">
        <h2>Informations personnelles</h2>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')
            
            <div class="form-group">
                <label for="name">Nom complet</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" value="{{ $user->email }}" disabled>
                <small>L'email ne peut pas être modifié</small>
            </div>
            
            <div class="form-group">
                <label for="phone">Téléphone</label>
                <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}">
            </div>
            
            <button type="submit" class="btn-primary">Mettre à jour</button>
        </form>
    </div>
    
    <div class="profile-form">
        <h2>Changer le mot de passe</h2>
        <form method="POST" action="{{ route('profile.password') }}">
            @csrf
            @method('PATCH')
            
            <div class="form-group">
                <label for="current_password">Mot de passe actuel</label>
                <input type="password" name="current_password" id="current_password" required>
            </div>
            
            <div class="form-group">
                <label for="password">Nouveau mot de passe</label>
                <input type="password" name="password" id="password" required>
            </div>
            
            <div class="form-group">
                <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required>
            </div>
            
            <button type="submit" class="btn-primary">Changer le mot de passe</button>
        </form>
    </div>
</div>

<style>
    .profile-container {
        max-width: 600px;
        margin: 0 auto;
    }
    
    .profile-container h1 {
        color: #1e3a6e;
        margin-bottom: 2rem;
    }
    
    .profile-form {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .profile-form h2 {
        color: #1e3a6e;
        margin-bottom: 1.5rem;
        font-size: 1.3rem;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #4a5568;
    }
    
    .form-group input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 1rem;
    }
    
    .form-group input:focus {
        outline: none;
        border-color: #2952a3;
        box-shadow: 0 0 0 3px rgba(41, 82, 163, 0.1);
    }
    
    .form-group small {
        display: block;
        margin-top: 0.5rem;
        color: #718096;
        font-size: 0.85rem;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
    }
</style>
@endsection