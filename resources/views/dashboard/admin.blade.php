@extends('layouts.app')

@section('title', 'Dashboard Administrateur - ANP Legal System')
@section('page-title', 'Tableau de bord')

@section('content')
<style>
    /* ============================================
       DASHBOARD ADMIN STYLES
    ============================================ */
    
    /* Statistiques */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .stat-info h3 {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 8px;
        font-weight: 500;
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    .stat-icon {
        width: 55px;
        height: 55px;
        background: rgba(30,58,110,0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #1e3a6e;
    }
    
    /* Welcome Card */
    .welcome-card {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 16px;
        padding: 30px;
        color: white;
        margin-bottom: 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .welcome-card h1 {
        font-size: 1.5rem;
        margin-bottom: 8px;
    }
    
    .role-badge {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.8rem;
        margin-top: 10px;
    }
    
    .date-info {
        font-size: 0.85rem;
        opacity: 0.8;
    }
    
    /* Graphiques */
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }
    
    .chart-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #e2e8f0;
    }
    
    .chart-card h3 {
        font-size: 0.9rem;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    /* Sections récentes */
    .dashboard-section {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
    }
    
    .dashboard-section h2 {
        font-size: 1rem;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .recent-list {
        list-style: none;
    }
    
    .recent-list li {
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    
    .recent-list li:last-child {
        border-bottom: none;
    }
    
    .badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-warning {
        background: #fef3c7;
        color: #92400e;
    }
    
    .badge-info {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .btn-link {
        color: #2952a3;
        text-decoration: none;
        font-size: 0.75rem;
    }
    
    .btn-link:hover {
        text-decoration: underline;
    }
    
    @media (max-width: 768px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
        
        .welcome-card {
            flex-direction: column;
            text-align: center;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .recent-list li {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<!-- Welcome Card -->
<div class="welcome-card">
    <div>
        <h1>Bonjour, {{ Auth::user()->name }}</h1>
        <p>Bienvenue sur votre espace d'administration</p>
        <div class="role-badge">Administrateur</div>
    </div>
    <div class="date-info">
        <i class="fas fa-calendar-alt"></i> {{ now()->format('l d F Y') }}<br>
        <i class="fas fa-clock"></i> {{ now()->format('H:i') }}
    </div>
</div>

<!-- Statistiques -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3>Total utilisateurs</h3>
            <div class="stat-number">{{ $stats['total_users'] ?? 0 }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Dossiers créés</h3>
            <div class="stat-number">{{ $stats['total_dossiers'] ?? 0 }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-folder-open"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Avocats actifs</h3>
            <div class="stat-number">{{ $stats['avocats_actifs'] ?? 0 }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-gavel"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Honoraires totaux</h3>
            <div class="stat-number">{{ number_format($stats['total_honoraires'] ?? 0, 0) }} DH</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-coins"></i>
        </div>
    </div>
</div>

<!-- Graphiques -->
<div class="charts-grid">
    <!-- Évolution des dossiers -->
    <div class="chart-card">
        <h3><i class="fas fa-chart-line"></i> Évolution des dossiers</h3>
        <canvas id="evolutionChart" style="max-height: 270px;"></canvas>
    </div>
    
    <!-- Répartition par type d'utilisateur -->
    <div class="chart-card">
        <h3><i class="fas fa-chart-pie"></i> Répartition des utilisateurs</h3>
        <canvas id="usersChart" style="max-height: 270px;"></canvas>
    </div>
</div>

<!-- Derniers utilisateurs inscrits -->
<div class="dashboard-section">
    <h2><i class="fas fa-user-plus"></i> Derniers utilisateurs inscrits</h2>
    <ul class="recent-list">
        @forelse($derniersUtilisateurs ?? [] as $user)
        <li>
            <div>
                <strong>{{ $user->name }}</strong>
                <div style="font-size: 0.7rem; color: #64748b;">
                    <i class="fas fa-envelope"></i> {{ $user->email }}
                </div>
            </div>
            <div>
                <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
                <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 4px;">
                    Inscrit le {{ $user->created_at->format('d/m/Y') }}
                </div>
            </div>
        </li>
        @empty
        <li style="text-align: center; color: #94a3b8;">Aucun utilisateur récent</li>
        @endforelse
    </ul>
</div>

<!-- Derniers dossiers créés -->
<div class="dashboard-section">
    <h2><i class="fas fa-folder-plus"></i> Derniers dossiers créés</h2>
    <ul class="recent-list">
        @forelse($derniersDossiers ?? [] as $dossier)
        <li>
            <div>
                <strong>{{ $dossier->numero_dossier }}</strong> - {{ $dossier->affaire }}
                <div style="font-size: 0.7rem; color: #64748b;">
                    <i class="fas fa-user"></i> Juriste: {{ $dossier->createur->name ?? 'N/A' }}
                </div>
            </div>
            <div>
                <span class="badge 
                    @if($dossier->statut === 'en_cours') badge-info
                    @elseif($dossier->statut === 'cloture') badge-success
                    @else badge-warning
                    @endif">
                    {{ $dossier->statut === 'en_cours' ? 'En cours' : ($dossier->statut === 'cloture' ? 'Clôturé' : 'Suspendu') }}
                </span>
                <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 4px;">
                    Créé le {{ $dossier->date_creation->format('d/m/Y') }}
                </div>
            </div>
        </li>
        @empty
        <li style="text-align: center; color: #94a3b8;">Aucun dossier récent</li>
        @endforelse
    </ul>
</div>

<!-- Activité récente -->
<div class="dashboard-section">
    <h2><i class="fas fa-history"></i> Activité récente</h2>
    <ul class="recent-list">
        @forelse($activitesRecentes ?? [] as $activite)
        <li>
            <div>
                <strong>{{ $activite['action'] }}</strong>
                <div style="font-size: 0.7rem; color: #64748b;">
                    {{ $activite['description'] }}
                </div>
            </div>
            <div style="font-size: 0.7rem; color: #94a3b8;">
                <i class="fas fa-clock"></i> {{ $activite['date'] }}
            </div>
        </li>
        @empty
        <li style="text-align: center; color: #94a3b8;">Aucune activité récente</li>
        @endforelse
    </ul>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Graphique d'évolution des dossiers
    const ctx1 = document.getElementById('evolutionChart')?.getContext('2d');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: {!! json_encode($evolutionLabels ?? ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun']) !!},
                datasets: [{
                    label: 'Dossiers créés',
                    data: {!! json_encode($evolutionData ?? [0, 0, 0, 0, 0, 0]) !!},
                    borderColor: '#1e3a6e',
                    backgroundColor: 'rgba(30,58,110,0.05)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
    
    // Graphique de répartition des utilisateurs
    const ctx2 = document.getElementById('usersChart')?.getContext('2d');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Administrateurs', 'Juristes', 'Responsables Scan'],
                datasets: [{
                    data: {!! json_encode($usersRepartition ?? [0, 0, 0]) !!},
                    backgroundColor: ['#1e3a6e', '#2952a3', '#3b82f6'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
</script>
@endsection