<div class="topbar">
    <div class="topbar-left">
        <button class="mobile-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-title">@yield('page-title', 'Tableau de bord')</div>
    </div>
    
    <div class="topbar-right">
        <div class="welcome-message">
            Bonjour, <strong>{{ Auth::user()->name }}</strong>
        </div>
        
        <div class="profile-menu">
            <div class="profile-trigger">
                <div class="profile-avatar">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <span class="profile-name">{{ Auth::user()->name }}</span>
                <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
            </div>
            <div class="dropdown-menu">
                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                    <i class="fas fa-user-circle"></i>
                    <span>Mon profil</span>
                </a>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-bell"></i>
                    <span>Notifications</span>
                </a>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-cog"></i>
                    <span>Paramètres</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="dropdown-item logout" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Se déconnecter</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .topbar {
        background: #fff;
        height: 70px;
        padding: 0 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        position: sticky;
        top: 0;
        z-index: 999;
    }
    
    .topbar-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    .mobile-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #64748b;
    }
    
    .page-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1e293b;
    }
    
    .topbar-right {
        display: flex;
        align-items: center;
        gap: 25px;
    }
    
    .welcome-message {
        font-size: 0.9rem;
        color: #64748b;
    }
    
    .welcome-message strong {
        color: #1e3a6e;
    }
    
    .profile-menu {
        position: relative;
        cursor: pointer;
    }
    
    .profile-trigger {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 15px;
        background: #f8fafc;
        border-radius: 30px;
        transition: all 0.3s ease;
    }
    
    .profile-trigger:hover {
        background: #f1f5f9;
    }
    
    .profile-avatar {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 600;
    }
    
    .profile-name {
        font-size: 0.85rem;
        font-weight: 500;
        color: #334155;
    }
    
    .dropdown-menu {
        position: absolute;
        top: 100%;
        right: 0;
        margin-top: 10px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        min-width: 200px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
    }
    
    .profile-menu:hover .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    
    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        color: #334155;
        text-decoration: none;
        transition: all 0.3s ease;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .dropdown-item:last-child {
        border-bottom: none;
    }
    
    .dropdown-item:hover {
        background: #f8fafc;
        color: #1e3a6e;
    }
    
    .dropdown-item.logout {
        color: #e74c3c;
    }
    
    @media (max-width: 768px) {
        .topbar {
            padding: 0 20px;
        }
        
        .mobile-toggle {
            display: block;
        }
        
        .welcome-message {
            display: none;
        }
    }
    /* Ajoutez dans le header pour éviter les débordements */
.topbar {
    background: #fff;
    min-height: 70px;
    height: auto;
    padding: 0 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    position: sticky;
    top: 0;
    z-index: 999;
}

.page-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: 25px;
    flex-wrap: wrap;
}

.profile-trigger {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 15px;
    background: #f8fafc;
    border-radius: 30px;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.profile-name {
    font-size: 0.85rem;
    font-weight: 500;
    color: #334155;
    max-width: 150px;
    overflow: hidden;
    text-overflow: ellipsis;
}

@media (max-width: 768px) {
    .topbar {
        padding: 10px 20px;
        flex-direction: column;
        gap: 10px;
    }
    
    .topbar-left {
        width: 100%;
        justify-content: space-between;
    }
    
    .topbar-right {
        width: 100%;
        justify-content: flex-end;
    }
    
    .profile-name {
        display: none;
    }
}
</style>