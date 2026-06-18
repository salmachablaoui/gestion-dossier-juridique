@extends('layouts.app')

@section('title', 'Mon profil - ANP Legal System')
@section('page-title', 'Mon profil')

@section('content')
<style>
    /* ============================================
       PROFIL PAGE STYLES - VERSION MODERNE & RESPONSIVE
       Thème ANP - Bleu institutionnel
    ============================================ */
    
    .profile-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
        margin-top: 20px;
        padding: 0 10px;
    }
    
    /* Cartes communes */
    .profile-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .profile-card:hover {
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    
    .card-header {
        padding: 20px 25px;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .card-header svg {
        width: 24px;
        height: 24px;
        stroke: #1e3a6e;
        stroke-width: 1.8;
    }
    
    .card-header h3 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .card-body {
        padding: 25px;
    }
    
    /* Info fields */
    .info-field {
        margin-bottom: 20px;
        position: relative;
    }
    
    .info-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 0.7rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .info-label svg {
        width: 14px;
        height: 14px;
        stroke: #94a3b8;
    }
    
    .info-value {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 15px;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .info-value span {
        color: #1e293b;
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .info-value:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }
    
    /* Formulaire champs */
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #334155;
        font-size: 0.85rem;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: #f8fafc;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #1e3a6e;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
        background: white;
    }
    
    /* Boutons */
    .btn-save {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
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
    
    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .btn-cancel:hover {
        background: #e2e8f0;
    }
    
    .btn-change-password {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .btn-change-password svg {
        width: 18px;
        height: 18px;
        stroke: white;
    }
    
    .btn-change-password:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
    }
    
    /* Messages */
    .alert-success {
        background: #d1fae5;
        color: #065f46;
        padding: 12px 15px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 0.85rem;
        border-left: 4px solid #10b981;
        animation: slideDown 0.3s ease;
    }
    
    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
        padding: 12px 15px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 0.85rem;
        border-left: 4px solid #ef4444;
        animation: slideDown 0.3s ease;
    }
    
    .error-message {
        font-size: 0.7rem;
        color: #dc2626;
        margin-top: 5px;
        display: block;
    }
    
    /* Role badge */
    .role-badge-large {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 18px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-top: 15px;
    }
    
    .role-badge-large svg {
        width: 16px;
        height: 16px;
    }
    
    /* User info header */
    .user-info-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .user-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .user-icon svg {
        width: 40px;
        height: 40px;
        stroke: white;
        stroke-width: 1.5;
    }
    
    .user-welcome h4 {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0 0 5px 0;
    }
    
    .user-welcome p {
        font-size: 0.85rem;
        color: #64748b;
        margin: 0;
        word-break: break-all;
    }
    
    /* Grid des boutons */
    .button-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 25px;
    }
    
    /* Informations supplémentaires */
    .security-info {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
    
    /* ============================================
       RESPONSIVE DESIGN
    ============================================ */
    
    /* Tablette (768px - 1024px) */
    @media (max-width: 1024px) {
        .profile-container {
            gap: 20px;
            padding: 0 15px;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .user-icon {
            width: 70px;
            height: 70px;
        }
        
        .user-icon svg {
            width: 35px;
            height: 35px;
        }
        
        .user-welcome h4 {
            font-size: 1.1rem;
        }
    }
    
    /* Mobile (moins de 768px) */
    @media (max-width: 768px) {
        .profile-container {
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 0 15px;
        }
        
        .card-header {
            padding: 15px 20px;
        }
        
        .card-header h3 {
            font-size: 1rem;
        }
        
        .card-body {
            padding: 20px;
        }
        
        /* En-tête utilisateur en colonne sur mobile */
        .user-info-header {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
        
        .user-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto;
        }
        
        .user-welcome h4 {
            font-size: 1.1rem;
        }
        
        /* Badge rôle centré */
        .role-badge-large {
            justify-content: center;
        }
        
        /* Boutons en colonne sur très petit écran */
        .button-group {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        
        /* Champs de formulaire */
        .form-control {
            padding: 10px 12px;
            font-size: 0.85rem;
        }
        
        .form-group label {
            font-size: 0.8rem;
        }
    }
    
    /* Très petit mobile (moins de 480px) */
    @media (max-width: 480px) {
        .card-body {
            padding: 15px;
        }
        
        .user-icon {
            width: 60px;
            height: 60px;
        }
        
        .user-icon svg {
            width: 30px;
            height: 30px;
        }
        
        .user-welcome h4 {
            font-size: 1rem;
        }
        
        .user-welcome p {
            font-size: 0.75rem;
        }
        
        .btn-save, .btn-cancel, .btn-change-password {
            padding: 10px 16px;
            font-size: 0.8rem;
        }
        
        .role-badge-large {
            padding: 6px 14px;
            font-size: 0.7rem;
        }
    }
    
    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .profile-card {
        animation: fadeIn 0.4s ease;
    }
</style>

@if(session('success'))
    <div class="alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-danger">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

@if(session('status'))
    <div class="alert-success">
        <i class="fas fa-check-circle"></i> {{ session('status') }}
    </div>
@endif

<div class="profile-container">
    
    <!-- COLONNE GAUCHE - INFORMATIONS PROFIL -->
    <div class="profile-card">
        <div class="card-header">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            <h3>Informations personnelles</h3>
        </div>
        <div class="card-body">
            <!-- En-tête utilisateur -->
            <div class="user-info-header">
                <div class="user-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <div class="user-welcome">
                    <h4>{{ Auth::user()->name }}</h4>
                    <p>{{ Auth::user()->email }}</p>
                </div>
            </div>
            
            <!-- Formulaire infos -->
            <form id="profileForm" method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required>
                    @error('name') <span class="error-message">{{ $message }}</span> @enderror
                </div>
                
                <div class="form-group">
                    <label>Adresse email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required>
                    @error('email') <span class="error-message">{{ $message }}</span> @enderror
                </div>
                
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" name="phone" class="form-control" value="{{ old('phone', Auth::user()->phone ?? '') }}">
                    @error('phone') <span class="error-message">{{ $message }}</span> @enderror
                </div>
                
                <!-- Badge rôle -->
                @php
                    $roleLabels = [
                        'admin' => ['label' => 'Administrateur', 'color' => '#fef3c7', 'text' => '#92400e'],
                        'juriste' => ['label' => 'Juriste', 'color' => '#d1fae5', 'text' => '#065f46'],
                        'responsable_scan' => ['label' => 'Responsable Scan', 'color' => '#dbeafe', 'text' => '#1e40af']
                    ];
                    $role = $roleLabels[Auth::user()->role] ?? ['label' => ucfirst(Auth::user()->role), 'color' => '#f1f5f9', 'text' => '#475569'];
                @endphp
                <div class="role-badge-large" style="background: {{ $role['color'] }}; color: {{ $role['text'] }};">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 2L15 8.5L22 9.5L17 14L18.5 21L12 17.5L5.5 21L7 14L2 9.5L9 8.5L12 2Z"/>
                    </svg>
                    <span>{{ $role['label'] }}</span>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn-save">Enregistrer</button>
                    <button type="reset" class="btn-cancel" onclick="resetForm()">Annuler</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- COLONNE DROITE - CHANGEMENT MOT DE PASSE -->
    <div class="profile-card">
        <div class="card-header">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            <h3>Sécurité du compte</h3>
        </div>
        <div class="card-body">
            <form id="passwordForm" method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PATCH')
                
                <div class="form-group">
                    <label>Mot de passe actuel</label>
                    <input type="password" name="current_password" class="form-control" required>
                    @error('current_password') <span class="error-message">{{ $message }}</span> @enderror
                </div>
                
                <div class="form-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password') <span class="error-message">{{ $message }}</span> @enderror
                </div>
                
                <div class="form-group">
                    <label>Confirmer le nouveau mot de passe</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                
                <button type="submit" class="btn-change-password">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    Changer le mot de passe
                </button>
            </form>
            
            <!-- Informations supplémentaires de sécurité -->
            <div class="security-info">
                <div class="info-field">
                    <div class="info-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                        Compte créé le
                    </div>
                    <div class="info-value">
                        <span>{{ \Carbon\Carbon::parse(Auth::user()->created_at)->translatedFormat('d F Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function resetForm() {
        const form = document.getElementById('profileForm');
        const inputs = form.querySelectorAll('input[name="name"], input[name="email"], input[name="phone"]');
        inputs.forEach(input => {
            if (input.name === 'name') input.value = '{{ Auth::user()->name }}';
            if (input.name === 'email') input.value = '{{ Auth::user()->email }}';
            if (input.name === 'phone') input.value = '{{ Auth::user()->phone ?? '' }}';
        });
    }
    
    // Auto-fermeture des messages de succès après 5 secondes
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert-success, .alert-danger');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => {
                    if (alert.parentNode) alert.remove();
                }, 300);
            }, 5000);
        });
    });
</script>
@endsection