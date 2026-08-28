@extends('layouts.app')

@section('title', 'Paramètres & Aide - ANP Legal System')
@section('page-title', 'Paramètres & Aide')

@section('content')
<style>
    .settings-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    
    .stat-card h3 {
        font-size: 0.75rem;
        color: #64748b;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .stat-card .number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    .settings-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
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
    
    .settings-card h2 i {
        color: #1e3a6e;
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
        flex-shrink: 0;
    }
    
    .profile-details h3 {
        font-size: 1.1rem;
        margin-bottom: 5px;
        color: #1e293b;
    }
    
    .profile-details p {
        color: #64748b;
        font-size: 0.8rem;
        margin: 2px 0;
    }
    
    .profile-details p i {
        width: 16px;
        color: #94a3b8;
    }
    
    .role-badge {
        display: inline-block;
        background: #e2e8f0;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.7rem;
        color: #475569;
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
        transition: all 0.3s ease;
        color: #1e293b;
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
    
    textarea.form-control {
        resize: vertical;
        min-height: 80px;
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
        flex-shrink: 0;
        accent-color: #1e3a6e;
    }
    
    .checkbox-group label {
        margin-bottom: 0;
        cursor: pointer;
        font-weight: normal;
        color: #334155;
        font-size: 0.85rem;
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
        text-decoration: none;
        display: block;
        text-align: center;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
        color: white;
        text-decoration: none;
    }
    
    .btn-save-secondary {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-save-secondary:hover {
        background: #cbd5e1;
        color: #1e293b;
    }
    
    .faq-item {
        margin-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 12px;
    }
    
    .faq-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .faq-question {
        font-weight: 600;
        color: #1e3a6e;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        user-select: none;
        font-size: 0.85rem;
    }
    
    .faq-question:hover {
        color: #2952a3;
    }
    
    .faq-question i {
        transition: transform 0.3s ease;
        color: #94a3b8;
        font-size: 0.7rem;
    }
    
    .faq-answer {
        display: none;
        padding: 10px 0 5px 20px;
        color: #64748b;
        line-height: 1.5;
        font-size: 0.85rem;
        border-left: 3px solid #1e3a6e;
        margin-top: 5px;
    }
    
    .faq-answer.show {
        display: block;
    }
    
    .contact-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
    
    .contact-item {
        text-align: center;
        padding: 15px;
        background: #f8fafc;
        border-radius: 12px;
    }
    
    .contact-item i {
        font-size: 1.3rem;
        color: #1e3a6e;
        margin-bottom: 8px;
        display: block;
    }
    
    .contact-item h4 {
        font-size: 0.8rem;
        margin-bottom: 5px;
        color: #1e293b;
    }
    
    .contact-item p {
        font-size: 0.7rem;
        color: #64748b;
        margin: 0;
    }
    
    .last-login {
        background: #f8fafc;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: 0.85rem;
        color: #475569;
    }
    
    .last-login i {
        color: #64748b;
        margin-right: 8px;
    }
    
    /* Scrollbar pour la FAQ */
    .faq-scroll {
        max-height: 280px;
        overflow-y: auto;
        margin-bottom: 15px;
        padding-right: 5px;
    }
    
    .faq-scroll::-webkit-scrollbar {
        width: 4px;
    }
    
    .faq-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }
    
    .faq-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    
    .faq-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .settings-grid {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .stats-cards {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        
        .profile-info {
            flex-direction: column;
            text-align: center;
        }
        
        .contact-info {
            grid-template-columns: 1fr;
        }
        
        .settings-card {
            padding: 18px;
        }
    }
    
    @media (max-width: 480px) {
        .stats-cards {
            grid-template-columns: 1fr;
        }
        
        .stat-card .number {
            font-size: 1.4rem;
        }
    }
</style>

<div class="settings-container">
    
    <!-- PROFIL UTILISATEUR -->
    <div class="settings-card" style="margin-bottom: 24px;">
        <div class="profile-info">
            <div class="profile-avatar">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="profile-details">
                <h3>{{ Auth::user()->name }}</h3>
                <p><i class="fas fa-envelope"></i> {{ Auth::user()->email }}</p>
                <p><i class="fas fa-tag"></i> <span class="role-badge">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</span></p>
                <p><i class="fas fa-calendar"></i> Membre depuis {{ Auth::user()->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>
    
    <!-- STATISTIQUES -->
    <div class="stats-cards">
        <div class="stat-card">
            <h3>Utilisateurs actifs</h3>
            <div class="number">{{ $stats['total_users'] ?? 0 }}</div>
        </div>
        <div class="stat-card">
            <h3>Dossiers créés</h3>
            <div class="number">{{ $stats['total_dossiers'] ?? 0 }}</div>
        </div>
        <div class="stat-card">
            <h3>Documents traités</h3>
            <div class="number">{{ $stats['total_documents'] ?? 0 }}</div>
        </div>
        <div class="stat-card">
            <h3>Honoraires (DH)</h3>
            <div class="number">{{ number_format($stats['total_honoraires'] ?? 0, 0) }}</div>
        </div>
    </div>
    
    <!-- GRILLE PRINCIPALE -->
    <div class="settings-grid">
        
        <!-- NOTIFICATIONS -->
        <div class="settings-card">
            <h2><i class="fas fa-bell"></i> Notifications</h2>
            <form action="{{ route('system.settings.update') }}" method="POST">
                @csrf
                <div class="checkbox-group">
                    <input type="checkbox" name="notifications_email" id="notifications_email" value="1" {{ ($settings['notifications_email'] ?? true) ? 'checked' : '' }}>
                    <label for="notifications_email">
                        Notifications par email
                        <small>Recevoir les alertes importantes par email</small>
                    </label>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" name="notifications_system" id="notifications_system" value="1" {{ ($settings['notifications_system'] ?? true) ? 'checked' : '' }}>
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
        
        <!-- PRÉFÉRENCES -->
        <div class="settings-card">
            <h2><i class="fas fa-globe"></i> Préférences</h2>
            <form action="{{ route('system.settings.update') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Langue</label>
                    <select name="language" class="form-control">
                        <option value="fr" {{ ($settings['language'] ?? 'fr') == 'fr' ? 'selected' : '' }}>Français</option>
                        <option value="en" {{ ($settings['language'] ?? 'fr') == 'en' ? 'selected' : '' }}>English</option>
                        <option value="ar" {{ ($settings['language'] ?? 'fr') == 'ar' ? 'selected' : '' }}>العربية</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Éléments par page</label>
                    <select name="items_per_page" class="form-control">
                        <option value="10" {{ ($settings['items_per_page'] ?? 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ ($settings['items_per_page'] ?? 10) == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ ($settings['items_per_page'] ?? 10) == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ ($settings['items_per_page'] ?? 10) == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </form>
        </div>
        
        <!-- SÉCURITÉ -->
        <div class="settings-card">
            <h2><i class="fas fa-shield-alt"></i> Sécurité</h2>
            <div class="form-group">
                <label>Dernière connexion</label>
                <div class="last-login">
                    <i class="fas fa-clock"></i> 
                    {{ Auth::user()->last_login_at ? \Carbon\Carbon::parse(Auth::user()->last_login_at)->format('d/m/Y H:i') : 'Aujourd\'hui' }}
                </div>
            </div>
            <a href="{{ route('profile.edit') }}" class="btn-save btn-save-secondary">
                <i class="fas fa-key"></i> Changer le mot de passe
            </a>
        </div>
        
        <!-- FAQ & SUPPORT -->
        <div class="settings-card">
            <h2><i class="fas fa-question-circle"></i> Aide & Support</h2>
            
            <div class="faq-scroll">
                @php
                    $faqs = [
                        ['question' => 'Comment créer un nouveau dossier ?', 'answer' => 'Allez dans la section "Dossiers" puis cliquez sur "Nouveau dossier". Remplissez les informations requises et validez.'],
                        ['question' => 'Comment scanner un document ?', 'answer' => 'Allez dans la section "Scan", sélectionnez le dossier, puis cliquez sur "Ajouter un document".'],
                        ['question' => 'Comment valider un document ?', 'answer' => 'Allez dans "Documents", sélectionnez le document en attente, puis cliquez sur "Valider".'],
                        ['question' => 'Comment créer un honoraire ?', 'answer' => 'Allez dans "Honoraires" puis "Nouvel honoraire". Remplissez les informations et validez.'],
                        ['question' => 'Comment consulter les notifications ?', 'answer' => 'Cliquez sur l\'icône de cloche en haut à droite de l\'écran.'],
                    ];
                @endphp
                
                @foreach($faqs as $index => $faq)
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq({{ $index }})">
                        <span>{{ $faq['question'] }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" id="faq-answer-{{ $index }}">
                        {{ $faq['answer'] }}
                    </div>
                </div>
                @endforeach
            </div>
            
            <form action="{{ route('system.help.send') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 12px;">
                    <input type="text" name="subject" class="form-control" placeholder="Sujet de votre demande..." required>
                </div>
                <div class="form-group" style="margin-bottom: 12px;">
                    <select name="priority" class="form-control">
                        <option value="low">🟢 Basse - Question générale</option>
                        <option value="normal" selected>🟡 Normale - Problème mineur</option>
                        <option value="high">🔴 Haute - Urgent / Bloquant</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 12px;">
                    <textarea name="message" rows="3" class="form-control" placeholder="Décrivez votre problème en détail..." required></textarea>
                </div>
                <button type="submit" class="btn-save">
                    <i class="fas fa-paper-plane"></i> Envoyer
                </button>
            </form>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <h4>Email</h4>
                    <p>support@anp.ma</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <h4>Téléphone</h4>
                    <p>+212 5XX XXX XXX</p>
                </div>
            </div>
        </div>
        
    </div>
</div>

<script>
    function toggleFaq(index) {
        const answer = document.getElementById('faq-answer-' + index);
        answer.classList.toggle('show');
        
        const icon = answer.previousElementSibling.querySelector('i');
        if (answer.classList.contains('show')) {
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        } else {
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        }
    }
</script>
@endsection