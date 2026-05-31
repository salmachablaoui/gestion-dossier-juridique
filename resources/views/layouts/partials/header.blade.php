<div class="topbar">
    <div class="topbar-left">
        <button class="mobile-toggle" id="mobileToggleBtn">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-title">@yield('page-title', 'Tableau de bord')</div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}" class="breadcrumb-link">
                <i class="fas fa-home"></i>
            </a>
            <i class="fas fa-chevron-right"></i>
            <span>@yield('page-title', 'Tableau de bord')</span>
        </div>
    </div>
    
    <div class="topbar-right">
        <!-- Notifications -->
        <div class="notifications-menu">
            <div class="notifications-trigger">
                <i class="fas fa-bell"></i>
                <span class="notifications-badge">3</span>
            </div>
            <div class="notifications-dropdown">
                <div class="dropdown-header">
                    <span>Notifications</span>
                    <a href="#">Tout marquer lu</a>
                </div>
                <div class="notification-item">
                    <i class="fas fa-file-pdf"></i>
                    <div>
                        <p>Nouveau document scanné</p>
                        <small>Il y a 5 minutes</small>
                    </div>
                </div>
                <div class="notification-item">
                    <i class="fas fa-gavel"></i>
                    <div>
                        <p>Dossier mis à jour</p>
                        <small>Il y a 1 heure</small>
                    </div>
                </div>
                <div class="notification-item">
                    <i class="fas fa-euro-sign"></i>
                    <div>
                        <p>Honoraire reçu</p>
                        <small>Il y a 3 heures</small>
                    </div>
                </div>
                <div class="dropdown-footer">
                    <a href="#">Voir toutes les notifications</a>
                </div>
            </div>
        </div>
        
        <!-- Welcome Message -->
        <div class="welcome-message">
            <span>Bonjour,</span>
            <strong>{{ Auth::user()->name }}</strong>
        </div>
        
        <!-- Profile Menu -->
        <div class="profile-menu">
            <div class="profile-trigger">
                <div class="profile-avatar">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="profile-info">
                    <span class="profile-name">{{ Auth::user()->name }}</span>
                    <span class="profile-role">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</span>
                </div>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="dropdown-menu">
                <div class="dropdown-user">
                    <div class="dropdown-user-avatar">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="dropdown-user-info">
                        <strong>{{ Auth::user()->name }}</strong>
                        <small>{{ Auth::user()->email }}</small>
                    </div>
                </div>
                <div class="dropdown-divider"></div>
                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                    <i class="fas fa-user-circle"></i>
                    <span>Mon profil</span>
                </a>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Statistiques</span>
                </a>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-bell"></i>
                    <span>Notifications</span>
                    <span class="badge">3</span>
                </a>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-cog"></i>
                    <span>Paramètres</span>
                </a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}" id="header-logout-form">
                    @csrf
                    <button type="submit" class="dropdown-item logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Se déconnecter</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* ============================================
       MODERN HEADER STYLES - ANP THEME
    ============================================ */
    .topbar {
        background: #ffffff;
        padding: 12px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        border-bottom: 1px solid #e2e8f0;
        position: sticky;
        top: 0;
        z-index: 999;
        transition: all 0.3s ease;
    }
    
    /* Left Section */
    .topbar-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    .mobile-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 1.3rem;
        cursor: pointer;
        color: #64748b;
        transition: all 0.3s ease;
        padding: 8px;
        border-radius: 8px;
    }
    
    .mobile-toggle:hover {
        background: #f1f5f9;
        color: #1e3a6e;
    }
    
    .page-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1e293b;
        letter-spacing: -0.3px;
    }
    
    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.8rem;
        color: #94a3b8;
        padding-left: 15px;
        border-left: 1px solid #e2e8f0;
    }
    
    .breadcrumb-link {
        color: #64748b;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .breadcrumb-link:hover {
        color: #1e3a6e;
    }
    
    /* Right Section */
    .topbar-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    /* Notifications */
    .notifications-menu {
        position: relative;
    }
    
    .notifications-trigger {
        position: relative;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .notifications-trigger:hover {
        background: #f1f5f9;
    }
    
    .notifications-trigger i {
        font-size: 1.1rem;
        color: #64748b;
    }
    
    .notifications-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #ef4444;
        color: white;
        font-size: 0.6rem;
        font-weight: 600;
        padding: 2px 6px;
        border-radius: 20px;
    }
    
    .notifications-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        margin-top: 10px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        width: 320px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 1000;
    }
    
    .notifications-menu:hover .notifications-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    
    .dropdown-header {
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .dropdown-header span {
        font-weight: 600;
        color: #1e293b;
    }
    
    .dropdown-header a {
        font-size: 0.7rem;
        color: #2952a3;
        text-decoration: none;
    }
    
    .notification-item {
        padding: 12px 20px;
        display: flex;
        gap: 12px;
        align-items: flex-start;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.3s ease;
    }
    
    .notification-item:hover {
        background: #f8fafc;
    }
    
    .notification-item i {
        width: 32px;
        height: 32px;
        background: #eef2ff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1e3a6e;
        font-size: 0.8rem;
    }
    
    .notification-item p {
        font-size: 0.8rem;
        font-weight: 500;
        color: #1e293b;
        margin-bottom: 2px;
    }
    
    .notification-item small {
        font-size: 0.7rem;
        color: #94a3b8;
    }
    
    .dropdown-footer {
        padding: 12px 20px;
        text-align: center;
    }
    
    .dropdown-footer a {
        font-size: 0.75rem;
        color: #2952a3;
        text-decoration: none;
    }
    
    /* Welcome Message */
    .welcome-message {
        display: flex;
        align-items: baseline;
        gap: 5px;
        font-size: 0.85rem;
        color: #64748b;
        padding: 0 10px;
    }
    
    .welcome-message strong {
        color: #1e3a6e;
        font-weight: 600;
    }
    
    /* Profile Menu */
    .profile-menu {
        position: relative;
    }
    
    .profile-trigger {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 5px 12px 5px 8px;
        background: #f8fafc;
        border-radius: 40px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .profile-trigger:hover {
        background: #f1f5f9;
    }
    
    .profile-avatar {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .profile-info {
        display: flex;
        flex-direction: column;
        line-height: 1.3;
    }
    
    .profile-name {
        font-size: 0.85rem;
        font-weight: 600;
        color: #1e293b;
    }
    
    .profile-role {
        font-size: 0.65rem;
        color: #64748b;
    }
    
    .profile-trigger i {
        font-size: 0.7rem;
        color: #94a3b8;
    }
    
    /* Dropdown Menu */
    .dropdown-menu {
        position: absolute;
        top: 100%;
        right: 0;
        margin-top: 10px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        min-width: 260px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 1000;
    }
    
    .profile-menu:hover .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    
    .dropdown-user {
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .dropdown-user-avatar {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
    }
    
    .dropdown-user-info strong {
        display: block;
        font-size: 0.9rem;
        color: #1e293b;
    }
    
    .dropdown-user-info small {
        font-size: 0.7rem;
        color: #94a3b8;
    }
    
    .dropdown-divider {
        height: 1px;
        background: #e2e8f0;
        margin: 8px 0;
    }
    
    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        color: #334155;
        text-decoration: none;
        transition: all 0.3s ease;
        width: 100%;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 0.85rem;
    }
    
    .dropdown-item i {
        width: 20px;
        font-size: 1rem;
        color: #94a3b8;
    }
    
    .dropdown-item:hover {
        background: #f8fafc;
        color: #1e3a6e;
    }
    
    .dropdown-item:hover i {
        color: #1e3a6e;
    }
    
    .dropdown-item .badge {
        margin-left: auto;
        background: #ef4444;
        color: white;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.65rem;
    }
    
    .dropdown-item.logout {
        color: #dc2626;
    }
    
    .dropdown-item.logout i {
        color: #dc2626;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .topbar {
            padding: 12px 20px;
        }
        
        .breadcrumb {
            display: none;
        }
        
        .welcome-message {
            display: none;
        }
        
        .profile-info {
            display: none;
        }
        
        .profile-avatar {
            width: 36px;
            height: 36px;
        }
        
        .profile-trigger {
            padding: 5px 10px;
        }
    }
    
    @media (max-width: 768px) {
        .topbar {
            flex-direction: column;
            gap: 12px;
        }
        
        .topbar-left {
            width: 100%;
            justify-content: space-between;
        }
        
        .topbar-right {
            width: 100%;
            justify-content: flex-end;
        }
        
        .mobile-toggle {
            display: block;
        }
        
        .notifications-menu {
            order: 1;
        }
        
        .profile-menu {
            order: 2;
        }
    }
    
    @media (max-width: 480px) {
        .notifications-dropdown {
            width: 300px;
            right: -60px;
        }
        
        .dropdown-menu {
            right: -40px;
            min-width: 240px;
        }
    }
</style>

<!-- Script pour synchroniser le toggle avec le sidebar -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileToggleBtn = document.getElementById('mobileToggleBtn');
        const sidebar = document.getElementById('sidebar');
        
        if (mobileToggleBtn && sidebar) {
            mobileToggleBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebar.classList.toggle('open');
                const overlay = document.getElementById('sidebarOverlay');
                if (overlay) {
                    if (sidebar.classList.contains('open')) {
                        overlay.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    } else {
                        overlay.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                }
            });
        }
    });
</script>