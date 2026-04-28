@extends('layouts.app')

@section('title', 'Dashboard Juriste - ANP Legal System')
@section('page-title', 'Tableau de bord')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }
    
    .stat-card {
        background: #fff;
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
        font-size: 0.85rem;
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
        font-size: 1.8rem;
        color: #1e3a6e;
    }
    
    .welcome-card {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 16px;
        padding: 30px;
        color: #fff;
        margin-bottom: 32px;
    }
    
    .welcome-card h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.8rem;
        margin-bottom: 10px;
    }
    
    .role-badge {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        margin-top: 10px;
    }
    
    .dashboard-section {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }
    
    .dashboard-section h2 {
        font-size: 1.2rem;
        color: #1e293b;
        margin-bottom: 20px;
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
        gap: 10px;
    }
    
    .recent-list li:last-child {
        border-bottom: none;
    }
    
    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .badge-warning {
        background: #fef3c7;
        color: #92400e;
    }
    
    .badge-success {
        background: #d1fae5;
        color: #065f46;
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
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .btn-link:hover {
        text-decoration: underline;
    }
    
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 24px;
        margin-bottom: 24px;
    }
    
    .chart-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }
    
    .chart-card h3 {
        font-size: 0.9rem;
        color: #1e293b;
        margin-bottom: 15px;
    }
    
    .progress-bar-custom {
        background: #e2e8f0;
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
    }
    
    .progress-fill-custom {
        background: #1e3a6e;
        border-radius: 10px;
        height: 100%;
        transition: width 0.3s ease;
    }
    
    .honoraire-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .honoraire-item:last-child {
        border-bottom: none;
    }
    
    @media (max-width: 768px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
        
        .recent-list li {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="welcome-card">
    <h1>Bonjour, {{ Auth::user()->name }}</h1>
    <p>Bienvenue sur votre espace de travail ANP Legal System</p>
    <div class="role-badge">Juriste</div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3>Total dossiers</h3>
            <div class="stat-number">{{ $stats['total_dossiers'] ?? 0 }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-folder-open"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Dossiers en cours</h3>
            <div class="stat-number">{{ $stats['dossiers_encours'] ?? 0 }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-clock"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Dossiers clôturés</h3>
            <div class="stat-number">{{ $stats['dossiers_clotures'] ?? 0 }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Honoraires à recevoir</h3>
            <div class="stat-number">{{ number_format($stats['honoraires_restants'] ?? 0, 0) }} DH</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-coins"></i>
        </div>
    </div>
</div>

<div class="charts-grid">
    <!-- Évolution des dossiers -->
    <div class="chart-card">
        <h3><i class="fas fa-chart-line"></i> Évolution mensuelle</h3>
        <canvas id="evolutionChart" style="max-height: 250px;"></canvas>
    </div>
    
    <!-- Répartition par stade -->
    <div class="chart-card">
        <h3><i class="fas fa-chart-pie"></i> Répartition par stade</h3>
        <canvas id="stadesChart" style="max-height: 250px;"></canvas>
    </div>
</div>

<!-- Derniers dossiers -->
<div class="dashboard-section">
    <h2><i class="fas fa-history"></i> Mes derniers dossiers</h2>
    <ul class="recent-list">
        @forelse($derniersDossiers ?? [] as $dossier)
        <li>
            <div>
                <strong>{{ $dossier->numero_dossier }}</strong> - {{ $dossier->affaire }}
                <div style="font-size: 0.75rem; color: #64748b;">Mis à jour le {{ $dossier->updated_at->format('d/m/Y') }}</div>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <span class="badge badge-{{ $dossier->statut === 'en_cours' ? 'info' : ($dossier->statut === 'cloture' ? 'success' : 'warning') }}">
                    {{ $dossier->statut === 'en_cours' ? 'En cours' : ($dossier->statut === 'cloture' ? 'Clôturé' : 'Suspendu') }}
                </span>
                <a href="{{ route('suivi.show', $dossier->id) }}" class="btn-link">
                    Voir détails <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </li>
        @empty
        <li style="text-align: center; color: #94a3b8;">Aucun dossier trouvé</li>
        @endforelse
    </ul>
</div>

<!-- Échéances et Honoraires -->
<div class="dashboard-section">
    <h2><i class="fas fa-calendar-alt"></i> Échéances à venir</h2>
    <ul class="recent-list">
        @forelse($echeances ?? [] as $echeance)
        <li>
            <div>
                <strong>{{ $echeance['dossier'] }}</strong>
                <div style="font-size: 0.75rem; color: #64748b;">{{ $echeance['description'] }}</div>
            </div>
            <div>
                <span class="badge badge-danger">
                    <i class="fas fa-calendar"></i> {{ $echeance['date'] }}
                </span>
            </div>
        </li>
        @empty
        <li style="text-align: center; color: #94a3b8;">Aucune échéance à venir</li>
        @endforelse
    </ul>
</div>

<!-- Honoraires en attente -->
<div class="dashboard-section">
    <h2><i class="fas fa-coins"></i> Honoraires en attente</h2>
    @forelse($honorairesEnAttente ?? [] as $honoraire)
    <div class="honoraire-item">
        <div>
            <strong>{{ $honoraire->dossier->numero_dossier }}</strong>
            <div style="font-size: 0.75rem; color: #64748b;">Total: {{ number_format($honoraire->montant_total, 2) }} DH</div>
        </div>
        <div>
            <span class="badge badge-warning">
                Reste: {{ number_format($honoraire->reste_a_payer, 2) }} DH
            </span>
            <a href="{{ route('honoraires.show', $honoraire->id) }}" class="btn-link" style="margin-left: 10px;">
                <i class="fas fa-eye"></i>
            </a>
        </div>
    </div>
    @empty
    <div style="text-align: center; color: #94a3b8; padding: 20px;">
        Aucun honoraire en attente
    </div>
    @endforelse
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Graphique d'évolution
    const ctx1 = document.getElementById('evolutionChart')?.getContext('2d');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: {!! json_encode($evolutionLabels ?? ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun']) !!},
                datasets: [{
                    label: 'Dossiers traités',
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
    
    // Graphique de répartition par stade
    const ctx2 = document.getElementById('stadesChart')?.getContext('2d');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Première instance', 'Appel', 'Cassation', 'Clôturé'],
                datasets: [{
                    data: {!! json_encode($stadesRepartition ?? [0, 0, 0, 0]) !!},
                    backgroundColor: ['#2952a3', '#f59e0b', '#10b981', '#ef4444'],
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