@php
    // Récupération correcte de l'utilisateur connecté
    $user = Auth::user();
    $userRole = $user ? $user->role : 'guest';
    $notificationsCount = 3; // À remplacer par le vrai compteur de notifications plus tard
@endphp

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <img src="https://iconape.com/wp-content/files/rw/256266/png/anp-maroc-logo.png" alt="ANP" style="max-width: 130px; height: auto;">
        </div>
        <div class="sidebar-title">ANP Legal System</div>
        <div class="sidebar-subtitle">Agence Nationale des Ports</div>
    </div>

    <nav class="sidebar-nav">
        <!-- =================================================== -->
        <!-- MENU PRINCIPAL (Commun) -->
        <!-- =================================================== -->
        <div class="nav-section">
            <span class="section-icon"></span>
            <span>PRINCIPAL</span>
        </div>
        
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2h-5v-8H9v8H4a2 2 0 0 1-2-2z"/>
                </svg>
            </div>
            <span class="nav-text">Tableau de bord</span>
            @if(request()->routeIs('dashboard'))
                <span class="nav-indicator"></span>
            @endif
        </a>

        <!-- =================================================== -->
        <!-- MENU ADMIN UNIQUEMENT -->
        <!-- =================================================== -->
        @if($userRole === 'admin')
            <!-- SECTION 1 : ADMINISTRATION -->
            <div class="nav-section">
                <span class="section-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </span>
                <span>ADMINISTRATION</span>
            </div>

            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <span class="nav-text">Gestion des utilisateurs</span>
                            <span class="badge">{{ \App\Models\User::count() }}</span>
                @if(request()->routeIs('admin.users.*'))
                    <span class="nav-indicator"></span>
                        @endif
                    </a>


                     <a href="{{ route('admin.clients.index') }}" class="nav-item {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
    <div class="nav-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M12 2L15 8.5L22 9.5L17 14L18.5 21L12 17.5L5.5 21L7 14L2 9.5L9 8.5L12 2z"/>
        </svg>
    </div>
    <span class="nav-text">Gestion des clients</span>
    <span class="badge">{{ \App\Models\Client::count() }}</span>
    @if(request()->routeIs('admin.clients.*'))
        <span class="nav-indicator"></span>
    @endif
</a>

            <a href="{{ route('admin.avocats.index') }}" class="nav-item {{ request()->routeIs('admin.avocats.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 2L15 8.5L22 9.5L17 14L18.5 21L12 17.5L5.5 21L7 14L2 9.5L9 8.5L12 2z"/>
                    </svg>
                </div>
                <span class="nav-text">Gestion des avocats</span>
                            <span class="badge">{{ \App\Models\Avocat::count() }}</span>
                @if(request()->routeIs('admin.avocats.*'))
                    <span class="nav-indicator"></span>
                        @endif
                    </a>

            

            <!-- SECTION 3 : DOSSIERS JURIDIQUES -->
            <div class="nav-section">
                <span class="section-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                </span>
                <span>DOSSIERS JURIDIQUES</span>
            </div>

            <a href="{{ route('admin.dossiers.index') }}" class="nav-item {{ request()->routeIs('admin.dossiers.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                </div>
                <span class="nav-text">Tous les dossiers</span>
                        <span class="badge">{{ \App\Models\Dossier::count() }}</span>
                @if(request()->routeIs('admin.dossiers.*'))
                    <span class="nav-indicator"></span>
                @endif
            </a>

            <a href="{{ route('admin.dossiers.index', ['statut' => 'en_cours']) }}" class="nav-item">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <span class="nav-text">Dossiers en cours</span>
                        <span class="badge">{{ \App\Models\Dossier::where('statut', 'en_cours')->count() }}</span>
                    </a>

            <a href="{{ route('admin.dossiers.index', ['statut' => 'cloture']) }}" class="nav-item">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </div>
                <span class="nav-text">Dossiers clôturés</span>
                        <span class="badge">{{ \App\Models\Dossier::where('statut', 'cloture')->count() }}</span>
                    </a>




                    <!-- AJOUTER CE LIEN POUR LE CALENDRIER -->
<a href="{{ route('admin.calendrier.index') }}" class="nav-item {{ request()->routeIs('admin.calendrier.*') ? 'active' : '' }}">
    <div class="nav-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="3" y="4" width="18" height="18" rx="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
    </div>
    <span class="nav-text">Calendrier des séances</span>
    <span class="badge">{{ \App\Models\Seance::count() }}</span>
    @if(request()->routeIs('admin.calendrier.*'))
        <span class="nav-indicator"></span>
    @endif
</a>


<!-- SECTION 5 : GESTION FINANCIÈRE -->
            <a href="{{ route('admin.honoraires.index') }}" class="nav-item {{ request()->routeIs('admin.honoraires.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 6h18M9 6v12M15 6v12M5 18h14a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2z"/>
                    </svg>
                </div>
                <span class="nav-text">Honoraires</span>
                            <span class="badge">{{ \App\Models\Honoraire::count() }}</span>
                @if(request()->routeIs('admin.honoraires.*'))
                    <span class="nav-indicator"></span>
                        @endif
                    </a>
        @endif

        <!-- =================================================== -->
        <!-- MENU RESPONSABLE SCAN -->
        <!-- =================================================== -->
        @if($userRole === 'responsable_scan')
            <div class="nav-section">
                <span class="section-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                    </svg>
                </span>
                <span>SCAN & DOCUMENTS</span>
            </div>

            <a href="{{ route('scan.index') }}" class="nav-item {{ request()->routeIs('scan.index') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                </div>
                <span class="nav-text">Dossiers à scanner</span>
                       <!--- <span class="badge">{{ \App\Models\Document::where('statut', 'en_attente')->count() }}</span> -->
                @if(request()->routeIs('scan.index'))
                    <span class="nav-indicator"></span>
                @endif
            </a>

            <a href="{{ route('scan.historique') }}" class="nav-item {{ request()->routeIs('scan.historique') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                    </svg>
                </div>
                <span class="nav-text">Historique scans</span>
                @if(request()->routeIs('scan.historique'))
                    <span class="nav-indicator"></span>
                @endif
            </a>
        @endif

        <!-- =================================================== -->
        <!-- MENU JURISTE -->
        <!-- =================================================== -->
        @if($userRole === 'juriste')
            <div class="nav-section">
                <span class="section-icon"></span>
                <span>MON ESPACE</span>
            </div>

            <a href="{{ route('dossiers.index') }}" class="nav-item {{ request()->routeIs('dossiers.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                </div>
                <span class="nav-text">Dossiers juridiques</span>
                        <span class="badge">{{ \App\Models\Dossier::where('created_by', Auth::id())->count() }}</span>
                @if(request()->routeIs('dossiers.*'))
                    <span class="nav-indicator"></span>
                @endif
            </a>

            <a href="{{ route('documents.index') }}" class="nav-item {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 2L15 8.5L22 9.5L17 14L18.5 21L12 17.5L5.5 21L7 14L2 9.5L9 8.5L12 2z"/>
                    </svg>
                </div>
                <span class="nav-text">Documents à valider</span>
                        <span class="badge">{{ \App\Models\Document::where('statut_document', 'soumis')->count() }}</span>
                @if(request()->routeIs('documents.*'))
                    <span class="nav-indicator"></span>
                @endif
            </a>

            <a href="{{ route('suivi.index') }}" class="nav-item {{ request()->routeIs('suivi.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <span class="nav-text">Suivi dossiers</span>
                        <span class="badge">{{ \App\Models\Dossier::where('created_by', Auth::id())->count() }}</span>
                @if(request()->routeIs('suivi.*'))
                    <span class="nav-indicator"></span>
                @endif
            </a>

            <a href="{{ route('calendrier.index') }}" class="nav-item {{ request()->routeIs('calendrier.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <span class="nav-text">Calendrier des séances</span>
                        <span class="badge">{{ \App\Models\Seance::whereHas('dossier', function($q) { $q->where('created_by', Auth::id()); })->count() }}</span>
                @if(request()->routeIs('calendrier.*'))
                    <span class="nav-indicator"></span>
                @endif
            </a>

            <a href="{{ route('honoraires.index') }}" class="nav-item {{ request()->routeIs('honoraires.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 2L15 8.5L22 9.5L17 14L18.5 21L12 17.5L5.5 21L7 14L2 9.5L9 8.5L12 2z"/>
                    </svg>
                </div>
                <span class="nav-text">Honoraires</span>
                        <span class="badge">{{ \App\Models\Honoraire::count() }}</span>
                @if(request()->routeIs('honoraires.*'))
                    <span class="nav-indicator"></span>
                @endif
                    </a>
        @endif

        <!-- =================================================== -->
        <!-- SECTION NOTIFICATIONS (COMMUN À TOUS) -->
        <!-- =================================================== -->
        <div class="nav-section">
            <span class="section-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
            </span>
            <span>NOTIFICATIONS</span>
        </div>

        <a href="{{ route('notifications.index') }}" class="nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
            </div>
            <span class="nav-text">Notifications</span>
                    @if($notificationsCount > 0)
                        <span class="badge notification-badge">{{ $notificationsCount }}</span>
                    @endif
            @if(request()->routeIs('notifications.*'))
                <span class="nav-indicator"></span>
            @endif
                </a>

        <!-- =================================================== -->
        <!-- MENU COMMUN (Paramètres & Aide) -->
        <!-- =================================================== -->
        <div class="nav-section">
            <span class="section-icon"></span>
            <span>SYSTÈME</span>
        </div>

        <a href="{{ route('system.settings') }}" class="nav-item {{ request()->routeIs('system.settings') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H5.78a1.65 1.65 0 0 0-1.51 1 1.65 1.65 0 0 0 .33 1.82l.03.03A10 10 0 0 0 12 17.66a10 10 0 0 0 6.37-2.63z"/>
                    <path d="M16.5 9.4a4 4 0 1 0-9 0"/>
                </svg>
            </div>
            <span class="nav-text">Paramètres</span>
            @if(request()->routeIs('system.settings'))
                <span class="nav-indicator"></span>
            @endif
        </a>

        <a href="{{ route('system.help') }}" class="nav-item {{ request()->routeIs('system.help') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
    </div>
            <span class="nav-text">Aide & Support</span>
            @if(request()->routeIs('system.help'))
                <span class="nav-indicator"></span>
            @endif
        </a>
    </nav>

    <!-- =================================================== -->
    <!-- BOUTON DE DÉCONNEXION AMÉLIORÉ -->
    <!-- =================================================== -->
    <div class="sidebar-footer">
                <div class="user-status">
                    <div class="status-dot {{ $userRole === 'admin' ? 'online' : 'away' }}"></div>
                    <span class="status-text">{{ $userRole === 'admin' ? 'Mode Admin' : ucfirst($userRole) }}</span>
                </div>
        
        <!-- Lien de déconnexion -->
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
        
        <a href="#" class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <div class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                </div>
            <span class="nav-text">Déconnexion</span>
        </a>
        
        <div class="version">
            Version 1.0.0
        </div>
    </div>
</aside>

<style>
    /* Styles du sidebar */
    .sidebar {
        width: 280px;
        background: linear-gradient(135deg, #1e3a6e 0%, #152c52 100%);
        color: #fff;
        position: fixed;
        height: 100vh;
        left: 0;
        top: 0;
        transition: all 0.3s ease;
        z-index: 1000;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }
    
    /* Scrollbar personnalisée */
    .sidebar::-webkit-scrollbar {
        width: 5px;
    }
    
    .sidebar::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.1);
    }
    
    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.3);
        border-radius: 5px;
    }
    
    .sidebar-header {
        padding: 25px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .sidebar-logo {
        margin-bottom: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    
    .sidebar-logo img {
        max-width: 120px;
        width: auto;
        height: auto;
        transition: all 0.3s ease;
        display: block;
        margin: 0 auto;
        object-fit: contain;
    }

    .sidebar-logo img:hover {
        transform: scale(1.05);
    }
    
    .sidebar-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.15rem;
        font-weight: 600;
        letter-spacing: 1px;
        color: #ffffff;
        margin-bottom: 5px;
    }

    .sidebar-subtitle {
        font-size: 0.68rem;
        opacity: 0.7;
        color: rgba(255, 255, 255, 0.8);
        letter-spacing: 0.5px;
    }
    
    .sidebar-nav {
        flex: 1;
        padding: 20px 15px;
    }
    
    .nav-section {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 1px;
        color: rgba(255,255,255,0.5);
        margin-top: 20px;
    }
    
    .nav-section:first-child {
        margin-top: 0;
    }
    
    .nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        margin-bottom: 5px;
        position: relative;
        cursor: pointer;
    }
    
    .nav-item:hover {
        background: rgba(255,255,255,0.1);
        color: #fff;
        transform: translateX(5px);
    }
    
    .nav-item.active {
        background: rgba(255,255,255,0.15);
        color: #fff;
    }
    
    .nav-icon svg {
        width: 20px;
        height: 20px;
        stroke: currentColor;
    }
    
    .nav-text {
        flex: 1;
        font-size: 0.85rem;
    }
    
    .badge {
        background: rgba(255,255,255,0.2);
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .notification-badge {
        background: #ef4444;
        color: white;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    .nav-indicator {
        width: 4px;
        height: 20px;
        background: #d4af37;
        border-radius: 2px;
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
    }
    
    .sidebar-footer {
        padding: 20px;
        border-top: 1px solid rgba(255,255,255,0.1);
    }
    
    .user-status {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        padding: 10px;
        background: rgba(255,255,255,0.05);
        border-radius: 10px;
    }
    
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #27ae60;
        box-shadow: 0 0 5px rgba(39,174,96,0.5);
    }
    
    .status-dot.online {
        background: #27ae60;
        animation: pulse 2s infinite;
    }
    
    .status-dot.away {
        background: #f39c12;
        box-shadow: 0 0 5px rgba(243,156,18,0.5);
    }
    
    .status-text {
        font-size: 0.75rem;
        opacity: 0.7;
    }
    
    .logout-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        margin-top: 10px;
        background: rgba(239,68,68,0.1);
        border: 1px solid rgba(239,68,68,0.3);
    }
    
    .logout-btn:hover {
        background: rgba(239,68,68,0.2);
        color: #fff;
        transform: translateX(5px);
        border-color: rgba(239,68,68,0.5);
    }
    
    .version {
        font-size: 0.7rem;
        opacity: 0.5;
        text-align: center;
        margin-top: 15px;
    }
    
    /* =================================================== */
    /* RESPONSIVE */
    /* =================================================== */
    
    /* Bouton toggle burger (visible uniquement sur mobile) */
    .sidebar-toggle {
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1100;
        background: linear-gradient(135deg, #1e3a6e 0%, #152c52 100%);
        border: none;
        border-radius: 12px;
        width: 48px;
        height: 48px;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }
    
    .sidebar-toggle:hover {
        transform: scale(1.05);
    }
    
    .sidebar-toggle svg {
        width: 24px;
        height: 24px;
        stroke: white;
        stroke-width: 2;
        fill: none;
    }
    
    /* Overlay pour fermer le menu */
    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 999;
        display: none;
        backdrop-filter: blur(2px);
    }
    
    @media (max-width: 768px) {
        .sidebar-toggle {
            display: flex;
        }
        
        .sidebar {
            transform: translateX(-100%);
        }
        
        .sidebar.open {
            transform: translateX(0);
        }
        
        .sidebar-overlay.active {
            display: block;
        }
    }
    
    @media (max-width: 480px) {
        .sidebar {
            width: 100%;
            max-width: 320px;
        }
    }
</style>

<!-- Bouton toggle burger -->
<button class="sidebar-toggle" id="sidebarToggle" aria-label="Menu">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="3" y1="12" x2="21" y2="12"/>
        <line x1="3" y1="6" x2="21" y2="6"/>
        <line x1="3" y1="18" x2="21" y2="18"/>
    </svg>
</button>

<!-- Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script>
    (function() {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');
        
        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }
        
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (sidebar.classList.contains('open')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });
        }
        
        if (overlay) {
            overlay.addEventListener('click', closeSidebar);
        }
        
        // Fermer le sidebar lors du clic sur un lien (mobile)
        const navLinks = document.querySelectorAll('.nav-item');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });
        
        // Réinitialiser lors du redimensionnement
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
                sidebar.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
        
        // Empêcher la fermeture si on clique à l'intérieur
            sidebar.addEventListener('click', function(e) {
                e.stopPropagation();
            });
    })();
</script>