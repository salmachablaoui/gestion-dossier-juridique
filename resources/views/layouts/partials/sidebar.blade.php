@php
    $userRole = Auth::user()->role ?? 'guest';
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

            <!-- Lien vers la gestion des utilisateurs (CRUD complet) -->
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

            <!-- SECTION 2 : GESTION DES AVOCATS -->
            <div class="nav-section">
                <span class="section-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L15 8.5L22 9.5L17 14L18.5 21L12 17.5L5.5 21L7 14L2 9.5L9 8.5L12 2z"/>
                    </svg>
                </span>
                <span>GESTION DES AVOCATS</span>
            </div>

            <a href="{{ route('admin.avocats.index') }}" class="nav-item {{ request()->routeIs('admin.avocats.*') ? 'active' : '' }}">
    <div class="nav-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M12 2L15 8.5L22 9.5L17 14L18.5 21L12 17.5L5.5 21L7 14L2 9.5L9 8.5L12 2z"/>
        </svg>
    </div>
    <span class="nav-text">Gestion des avocats</span>
    <span class="badge">{{ \App\Models\Avocat::count() }}</span>
    @if(request()->routeIs('admin.avocats.index'))
        <span class="nav-indicator"></span>
    @endif
</a>

            

            <a href="#" class="nav-item" onclick="alert('Honoraires des avocats')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                    </svg>
                </div>
                <span class="nav-text">Honoraires</span>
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

            <a href="#" class="nav-item" onclick="alert('Tous les dossiers')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                </div>
                <span class="nav-text">Tous les dossiers</span>
                <span class="badge">0</span>
            </a>

            <a href="#" class="nav-item" onclick="alert('Nouveau dossier')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="12" y1="12" x2="12" y2="16"/>
                        <line x1="10" y1="14" x2="14" y2="14"/>
                    </svg>
                </div>
                <span class="nav-text">Nouveau dossier</span>
            </a>

            <a href="#" class="nav-item" onclick="alert('Dossiers en cours')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <span class="nav-text">Dossiers en cours</span>
                <span class="badge">0</span>
            </a>

            <a href="#" class="nav-item" onclick="alert('Dossiers clôturés')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </div>
                <span class="nav-text">Dossiers clôturés</span>
                <span class="badge">0</span>
            </a>

            <!-- SECTION 4 : SUIVI & HISTORIQUE -->
            <div class="nav-section">
                <span class="section-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 20V10M12 20V4M6 20v-6"/>
                    </svg>
                </span>
                <span>SUIVI & HISTORIQUE</span>
            </div>

            <a href="#" class="nav-item" onclick="alert('Suivi des dossiers')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </div>
                <span class="nav-text">Suivi des dossiers</span>
            </a>

            <a href="#" class="nav-item" onclick="alert('Consultation historique')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <span class="nav-text">Consultation historique</span>
            </a>

            <!-- SECTION 5 : GESTION FINANCIÈRE -->
            <div class="nav-section">
                <span class="section-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                    </svg>
                </span>
                <span>GESTION FINANCIÈRE</span>
            </div>

            <a href="#" class="nav-item" onclick="alert('Honoraires par dossier')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 6h18M9 6v12M15 6v12M5 18h14a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2z"/>
                    </svg>
                </div>
                <span class="nav-text">Honoraires par dossier</span>
            </a>

            <a href="#" class="nav-item" onclick="alert('Rapports financiers')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M18 20V10M12 20V4M6 20v-6"/>
                    </svg>
                </div>
                <span class="nav-text">Rapports financiers</span>
            </a>

            <!-- SECTION 6 : RAPPORTS & STATISTIQUES -->
            <div class="nav-section">
                <span class="section-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 12v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4v-3"/>
                        <path d="M12 2v12m0 0-3-3m3 3 3-3"/>
                    </svg>
                </span>
                <span>RAPPORTS & STATISTIQUES</span>
            </div>

            <a href="#" class="nav-item" onclick="alert('Statistiques globales')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M18 20V10M12 20V4M6 20v-6"/>
                        <path d="M21 12v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4v-3"/>
                    </svg>
                </div>
                <span class="nav-text">Statistiques globales</span>
            </a>

            <a href="#" class="nav-item" onclick="alert('Journal d\'audit')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </div>
                <span class="nav-text">Journal d'audit</span>
            </a>
        @endif

        <!-- =================================================== -->
        <!-- MENU RESPONSABLE SCAN -->
        <!-- =================================================== -->
        @if($userRole === 'responsable_scan')
            <div class="nav-section">
                <span class="section-icon"></span>
                <span>SCAN & DOCUMENTS</span>
            </div>

            <a href="#" class="nav-item" onclick="alert('Module en cours de développement')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                </div>
                <span class="nav-text">Dossiers à scanner</span>
                <span class="badge">0</span>
            </a>

            <a href="#" class="nav-item" onclick="alert('Module en cours de développement')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                    </svg>
                </div>
                <span class="nav-text">Historique scans</span>
            </a>

            <a href="#" class="nav-item" onclick="alert('Module en cours de développement')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                    </svg>
                </div>
                <span class="nav-text">Scanner nouveau</span>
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

            <a href="#" class="nav-item" onclick="alert('Module en cours de développement')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                </div>
                <span class="nav-text">Mes dossiers</span>
                <span class="badge">0</span>
            </a>

            <a href="#" class="nav-item" onclick="alert('Module en cours de développement')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <span class="nav-text">Séances</span>
                <span class="badge">0</span>
            </a>

            <a href="#" class="nav-item" onclick="alert('Module en cours de développement')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 2L15 8.5L22 9.5L17 14L18.5 21L12 17.5L5.5 21L7 14L2 9.5L9 8.5L12 2z"/>
                    </svg>
                </div>
                <span class="nav-text">Litiges</span>
                <span class="badge">0</span>
            </a>

            <a href="#" class="nav-item" onclick="alert('Module en cours de développement')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <span class="nav-text">Calendrier</span>
            </a>

            <div class="nav-section">
                <span class="section-icon"></span>
                <span>RAPPORTS</span>
            </div>

            <a href="#" class="nav-item" onclick="alert('Module en cours de développement')">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                </div>
                <span class="nav-text">Mes rapports</span>
            </a>
        @endif

        <!-- =================================================== -->
        <!-- MENU COMMUN (Paramètres & Aide) -->
        <!-- =================================================== -->
        <div class="nav-section">
            <span class="section-icon"></span>
            <span>SYSTÈME</span>
        </div>
        
        <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H5.78a1.65 1.65 0 0 0-1.51 1 1.65 1.65 0 0 0 .33 1.82l.03.03A10 10 0 0 0 12 17.66a10 10 0 0 0 6.37-2.63z"/>
                    <path d="M16.5 9.4a4 4 0 1 0-9 0"/>
                </svg>
            </div>
            <span class="nav-text">Paramètres</span>
        </a>
        
        <a href="#" class="nav-item" onclick="alert('Module en cours de développement')">
            <div class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <span class="nav-text">Aide & Support</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-status">
            <div class="status-dot {{ $userRole === 'admin' ? 'online' : 'away' }}"></div>
            <span class="status-text">{{ $userRole === 'admin' ? 'Mode Admin' : ucfirst($userRole) }}</span>
        </div>
        <div class="version">Version 3.0.1</div>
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
        padding: 10px 15px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        border-radius: 10px;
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
        margin-bottom: 10px;
    }
    
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #27ae60;
        box-shadow: 0 0 5px rgba(39,174,96,0.5);
    }
    
    .status-dot.away {
        background: #f39c12;
        box-shadow: 0 0 5px rgba(243,156,18,0.5);
    }
    
    .status-text {
        font-size: 0.75rem;
        opacity: 0.7;
    }
    
    .version {
        font-size: 0.7rem;
        opacity: 0.5;
        text-align: center;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }
        
        .sidebar.open {
            transform: translateX(0);
        }
    }
</style>