@extends('layouts.app')

@section('title', 'Dashboard Scan - ANP Legal System')
@section('page-title', 'Tableau de bord Scan')

@section('content')
<style>
    .stats-grid {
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
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .stat-card h3 {
        font-size: 0.75rem;
        color: #64748b;
        margin-bottom: 10px;
    }
    
    .stat-card .number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    .welcome-card {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 16px;
        padding: 25px 30px;
        color: white;
        margin-bottom: 30px;
    }
    
    .welcome-card h1 {
        font-size: 1.5rem;
        margin-bottom: 5px;
    }
    
    .role-badge {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.75rem;
        margin-top: 10px;
    }
    
    .dashboard-section {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
    }
    
    .dashboard-section h2 {
        font-size: 1.1rem;
        color: #1e293b;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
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
        margin-bottom: 15px;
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
        font-size: 0.75rem;
    }
    
    .btn-link:hover {
        text-decoration: underline;
    }
    
    .btn-scanner {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.7rem;
        display: inline-block;
    }
    
    .btn-rescanner {
        background: #f59e0b;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.7rem;
        display: inline-block;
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
    <p>Bienvenue sur votre espace de gestion des scans</p>
    <div class="role-badge">Responsable Scan</div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3><i class="fas fa-file"></i> En attente de scan</h3>
        <div class="number">{{ $stats['documents_brouillon'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-hourglass-half"></i> En validation</h3>
        <div class="number">{{ $stats['documents_soumis'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-check-circle"></i> Documents validés</h3>
        <div class="number">{{ $stats['documents_traites'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-times-circle"></i> Documents rejetés</h3>
        <div class="number">{{ $stats['documents_rejetes'] ?? 0 }}</div>
    </div>
</div>

<div class="charts-grid">
    <div class="chart-card">
        <h3><i class="fas fa-chart-line"></i> Évolution des documents</h3>
        <canvas id="evolutionChart" style="max-height: 250px;"></canvas>
    </div>
    
    <div class="chart-card">
        <h3><i class="fas fa-chart-pie"></i> Répartition par type</h3>
        <canvas id="typesChart" style="max-height: 250px;"></canvas>
    </div>
</div>

<div class="dashboard-section">
    <h2><i class="fas fa-clock"></i> Dossiers en attente de scan</h2>
    <ul class="recent-list">
        @forelse($dossiersAttente as $dossier)
        <li>
            <div>
                <strong>{{ $dossier->numero_dossier }}</strong> - {{ $dossier->affaire }}
                <div style="font-size: 0.7rem; color: #64748b;">{{ $dossier->en_attente_count }} document(s) à scanner</div>
            </div>
            <a href="{{ route('scan.documents', $dossier->id) }}" class="btn-scanner">
                <i class="fas fa-scanner"></i> Scanner
            </a>
        </li>
        @empty
        <li style="text-align: center; color: #94a3b8;">Aucun dossier en attente</li>
        @endforelse
    </ul>
</div>

<div class="dashboard-section">
    <h2><i class="fas fa-history"></i> Derniers documents scannés</h2>
    <ul class="recent-list">
        @forelse($derniersDocuments as $document)
        <li>
            <div>
                <strong>{{ $document->dossier->numero_dossier }}</strong> - {{ $document->type_label }}
                <div style="font-size: 0.7rem; color: #64748b;">
                    Scanné par {{ $document->scanneur->name ?? 'N/A' }} le {{ $document->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
            <div>
                @if($document->statut_document === 'soumis')
                    <span class="badge badge-info">En validation</span>
                @elseif($document->statut_document === 'valide')
                    <span class="badge badge-success">Validé</span>
                @elseif($document->statut_validation === 'rejete')
                    <span class="badge badge-danger">Rejeté</span>
                @endif
                <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-link">
                    <i class="fas fa-eye"></i> Voir
                </a>
            </div>
        </li>
        @empty
        <li style="text-align: center; color: #94a3b8;">Aucun document scanné</li>
        @endforelse
    </ul>
</div>

<div class="dashboard-section">
    <h2><i class="fas fa-exclamation-triangle"></i> Documents rejetés récents</h2>
    <ul class="recent-list">
        @forelse($documentsRejetes as $document)
        <li>
            <div>
                <strong>{{ $document->dossier->numero_dossier }}</strong> - {{ $document->type_label }}
                <div style="font-size: 0.7rem; color: #991b1b;">
                    Motif: {{ Str::limit($document->commentaire_validation, 50) }}
                </div>
            </div>
            <a href="{{ route('scan.documents', $document->dossier_id) }}" class="btn-rescanner">
                <i class="fas fa-redo-alt"></i> Rescanner
            </a>
        </li>
        @empty
        <li style="text-align: center; color: #94a3b8;">Aucun document rejeté</li>
        @endforelse
    </ul>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx1 = document.getElementById('evolutionChart')?.getContext('2d');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: {!! json_encode($evolutionLabels) !!},
                datasets: [
                    {
                        label: 'En attente',
                        data: {!! json_encode($evolutionDataBrouillon) !!},
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245,158,11,0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'En validation',
                        data: {!! json_encode($evolutionDataSoumis) !!},
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59,130,246,0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Validés',
                        data: {!! json_encode($evolutionDataValides) !!},
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16,185,129,0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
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
    
    const ctx2 = document.getElementById('typesChart')?.getContext('2d');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: {!! json_encode(array_keys($typesRepartition)) !!},
                datasets: [{
                    data: {!! json_encode(array_values($typesRepartition)) !!},
                    backgroundColor: ['#1e3a6e', '#2952a3', '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec489a'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'bottom', labels: { font: { size: 10 } } }
                }
            }
        });
    }
</script>
@endsection