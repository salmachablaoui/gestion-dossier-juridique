@extends('layouts.app')

@section('title', 'Mon profil - ANP Legal System')
@section('page-title', 'Mon profil')

@section('content')
<div class="profile-container">
    <div class="profile-header">
        <div class="profile-avatar">
            {{ substr(Auth::user()->name, 0, 1) }}
        </div>
        <div class="profile-info">
            <h1>{{ Auth::user()->name }}</h1>
            <span class="role-badge role-{{ Auth::user()->role }}">
                {{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}
            </span>
        </div>
    </div>

    <div class="profile-card">
        <h2>Informations personnelles</h2>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')
            
            <div class="form-group">
                <label for="name">Nom complet</label>
                <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" class="form-control" required>
                @error('name')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" value="{{ Auth::user()->email }}" class="form-control" disabled>
                <small>L'email ne peut pas être modifié</small>
            </div>
            
            <div class="form-group">
                <label for="phone">Téléphone</label>
                <input type="tel" name="phone" id="phone" value="{{ old('phone', Auth::user()->phone) }}" class="form-control">
                @error('phone')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>
            
            <button type="submit" class="btn-primary">
                <i class="fas fa-save"></i> Mettre à jour
            </button>
        </form>
    </div>

    <div class="profile-card">
        <h2>Changer le mot de passe</h2>
        <form method="POST" action="{{ route('profile.password') }}">
            @csrf
            @method('PATCH')
            
            <div class="form-group">
                <label for="current_password">Mot de passe actuel</label>
                <input type="password" name="current_password" id="current_password" class="form-control" required>
                @error('current_password')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password">Nouveau mot de passe</label>
                <input type="password" name="password" id="password" class="form-control" required>
                @error('password')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>
            
            <button type="submit" class="btn-primary">
                <i class="fas fa-key"></i> Changer le mot de passe
            </button>
        </form>
    </div>
</div>

<style>
    .profile-container {
        max-width: 700px;
        margin: 0 auto;
    }

    .profile-header {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 25px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
        font-weight: 600;
    }

    .profile-info h1 {
        font-size: 1.5rem;
        color: #1e293b;
        margin-bottom: 10px;
    }

    .role-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .role-admin {
        background: #fef3c7;
        color: #92400e;
    }

    .role-juriste {
        background: #d1fae5;
        color: #065f46;
    }

    .role-responsable_scan {
        background: #dbeafe;
        color: #1e40af;
    }

    .profile-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }

    .profile-card h2 {
        color: #1e3a6e;
        margin-bottom: 25px;
        font-size: 1.3rem;
        font-weight: 600;
        padding-bottom: 15px;
        border-bottom: 2px solid #e2e8f0;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #4a5568;
        font-size: 0.85rem;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #2952a3;
        box-shadow: 0 0 0 3px rgba(41, 82, 163, 0.1);
    }

    .form-control:disabled {
        background: #f8fafc;
        cursor: not-allowed;
    }

    .form-group small {
        display: block;
        margin-top: 5px;
        color: #718096;
        font-size: 0.75rem;
    }

    .error {
        color: #dc2626 !important;
        margin-top: 5px;
        display: block;
        font-size: 0.75rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
    }

    @media (max-width: 640px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
        }
        
        .profile-avatar {
            width: 80px;
            height: 80px;
            font-size: 2rem;
        }
        
        .profile-card {
            padding: 20px;
        }
        
        .btn-primary {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection