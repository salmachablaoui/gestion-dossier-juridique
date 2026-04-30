@extends('layouts.app')

@section('title', 'Paramètres - ANP Legal System')
@section('page-title', 'Paramètres')

@section('content')
<style>
    .settings-container {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .settings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
    }
    
    .settings-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .settings-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    
    .settings-card h2 {
        font-size: 1rem;
        color: #1e293b;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #334155;
        font-size: 0.8rem;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        background: #f8fafc;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #1e3a6e;
        background: white;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }
    
    select.form-control {
        cursor: pointer;
    }
    
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
    }
    
    .checkbox-group input {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }
    
    .checkbox-group label {
        margin-bottom: 0;
        cursor: pointer;
        font-weight: normal;
    }
    
    .checkbox-group small {
        color: #94a3b8;
        font-size: 0.7rem;
        margin-left: 5px;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
    }
    
    .profile-info {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .profile-avatar {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        font-weight: 600;
    }
    
    .profile-details h3 {
        font-size: 1.1rem;
        margin-bottom: 5px;
    }
    
    .profile-details p {
        color: #64748b;
        font-size: 0.8rem;
        margin: 2px 0;
    }
    
    .role-badge {
        display: inline-block;
        background: #e2e8f0;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.7rem;
    }
    
    @media (max-width: 768px) {
        .settings-grid {
            grid-template-columns: 1fr;
        }
        
        .profile-info {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div class="settings-container">
    <!-- Profil utilisateur -->
    <div class="settings-card" style="margin-bottom: 24px;">
        <div class="profile-info">
            <div class="profile-avatar">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div class="profile-details">
                <h3>{{ $user->name }}</h3>
                <p><i class="fas fa-envelope"></i> {{ $user->email }}</p>
                <p><i class="fas fa-tag"></i> <span class="role-badge">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span></p>
                <p><i class="fas fa-calendar"></i> Membre depuis {{ $user->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>
    
    <div class="settings-grid">
        <!-- Notifications -->
        <div class="settings-card">
            <h2><i class="fas fa-bell"></i> Notifications</h2>
            <form action="{{ route('system.settings.update') }}" method="POST">
                @csrf
                <div class="checkbox-group">
                    <input type="checkbox" name="notifications_email" id="notifications_email" value="1" {{ $settings['notifications_email'] ? 'checked' : '' }}>
                    <label for="notifications_email">
                        Notifications par email
                        <small>Recevoir les alertes importantes par email</small>
                    </label>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" name="notifications_system" id="notifications_system" value="1" {{ $settings['notifications_system'] ? 'checked' : '' }}>
                    <label for="notifications_system">
                        Notifications système
                        <small>Recevoir les notifications dans l'application</small>
                    </label>
                </div>
                
                <button type="submit" class="btn-save" style="margin-top: 15px;">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </form>
        </div>
        
        <!-- Préférences -->
        <div class="settings-card">
            <h2><i class="fas fa-globe"></i> Préférences</h2>
            <form action="{{ route('system.settings.update') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Langue</label>
                    <select name="language" class="form-control">
                        <option value="fr" {{ $settings['language'] == 'fr' ? 'selected' : '' }}>Français</option>
                        <option value="en" {{ $settings['language'] == 'en' ? 'selected' : '' }}>English</option>
                        <option value="ar" {{ $settings['language'] == 'ar' ? 'selected' : '' }}>العربية</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Éléments par page</label>
                    <select name="items_per_page" class="form-control">
                        <option value="10" {{ $settings['items_per_page'] == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ $settings['items_per_page'] == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $settings['items_per_page'] == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ $settings['items_per_page'] == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </form>
        </div>
        
        <!-- Sécurité -->
        <div class="settings-card">
            <h2><i class="fas fa-shield-alt"></i> Sécurité</h2>
            <div class="form-group">
                <label>Dernière connexion</label>
                <div style="background: #f8fafc; padding: 10px; border-radius: 8px; font-size: 0.85rem;">
                    <i class="fas fa-clock"></i> {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->format('d/m/Y H:i') : 'Aujourd\'hui' }}
                </div>
            </div>
            <a href="{{ route('profile.edit') }}" class="btn-save" style="background: #e2e8f0; color: #475569; text-align: center; display: block; text-decoration: none;">
                <i class="fas fa-key"></i> Changer le mot de passe
            </a>
        </div>
    </div>
</div>
@endsection