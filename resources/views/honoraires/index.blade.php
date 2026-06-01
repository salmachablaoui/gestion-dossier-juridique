@extends('layouts.app')

@section('title', 'Gestion des honoraires - ANP Legal System')
@section('page-title', 'Gestion des honoraires')

@section('content')
@vite('resources/css/honoraires.css')

<!-- Ajouter FontAwesome pour les icônes -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="stats-cards">
    <div class="stat-card">
        <h3>Total honoraires</h3>
        <div class="number">{{ number_format($stats['total_honoraires'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <h3>Total payé</h3>
        <div class="number">{{ number_format($stats['total_paye'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <h3>Reste à payer</h3>
        <div class="number">{{ number_format($stats['total_impaye'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <h3>Paiements en cours</h3>
        <div class="number">{{ $stats['encours_paiement'] }}</div>
        <div class="sub">dossiers avec échéances</div>
    </div>
</div>

<div class="honoraires-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">
                <i class="fas fa-coins"></i>
            </div>
            <div>
                <h2>Liste des honoraires</h2>
                <span class="section-badge">{{ $honoraires->total() }} honoraire(s)</span>
            </div>
        </div>
        
        <a href="{{ route('honoraires.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> Nouvel honoraire
        </a>
    </div>
    
    <table class="honoraires-table">
        <thead>
            <tr>
                <th>Dossier</th>
                <th>Avocat</th>
                <th>Montant total</th>
                <th>Payé</th>
                <th>Reste</th>
                <th>Avancement</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($honoraires as $honoraire)
            @php
                $pourcentage = $honoraire->pourcentage_paye;
            @endphp
            <tr>
                <td data-label="Dossier">
                    <strong>{{ $honoraire->dossier->numero_dossier }}</strong><br>
                    <small>{{ Str::limit($honoraire->dossier->affaire, 30) }}</small>
                 </div>
                <td data-label="Avocat">{{ $honoraire->avocat ? $honoraire->avocat->prenom . ' ' . $honoraire->avocat->nom : '-' }}</div>
                <td data-label="Montant total">{{ number_format($honoraire->montant_total, 2) }} DH</div>
                <td data-label="Payé">{{ number_format($honoraire->montant_paye, 2) }} DH</div>
                <td data-label="Reste">{{ number_format($honoraire->reste_a_actualiser, 2) }} DH</div>
                <td data-label="Avancement">
                    <div class="progress-wrapper">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $pourcentage }}%;"></div>
                        </div>
                        <span class="progress-percent">{{ $pourcentage }}%</span>
                    </div>
                </div>
                <td data-label="Statut">
                    <span class="statut-badge statut-{{ $honoraire->statut }}">
                        {{ $honoraire->statut === 'paye' ? 'Payé' : ($honoraire->statut === 'partiel' ? 'Partiel' : 'Impayé') }}
                    </span>
                </div>
                <td data-label="Actions">
                    <div class="action-buttons">
                        <a href="{{ route('honoraires.show', $honoraire->id) }}" class="btn-action btn-view" title="Voir">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('honoraires.edit', $honoraire->id) }}" class="btn-action btn-edit" title="Modifier">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('honoraires.destroy', $honoraire->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Supprimer cet honoraire ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-row">
                    <i class="fas fa-coins" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                    Aucun honoraire trouvé
                </div>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($honoraires->hasPages())
    <div class="pagination">
        {{ $honoraires->links() }}
    </div>
    @endif
</div>

<style>
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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
    }
    
    .stat-card h3 {
        font-size: 0.75rem;
        color: #64748b;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .stat-card .number {
        font-size: 1.6rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    .stat-card .sub {
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 5px;
    }
    
    .honoraires-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    
    .section-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    .section-icon {
        width: 40px;
        height: 40px;
        background: rgba(30,58,110,0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    
    .section-title h2 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .section-badge {
        background: #e2e8f0;
        color: #475569;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        margin-left: 10px;
        display: inline-block;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 8px 18px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
        color: white;
    }
    
    .honoraires-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .honoraires-table th {
        text-align: center;
        padding: 14px 12px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .honoraires-table td {
        padding: 14px 12px;
        color: #334155;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .honoraires-table tr:hover {
        background: #f8fafc;
    }
    
    /* Centrer les colonnes numériques */
    .honoraires-table td:nth-child(3),
    .honoraires-table th:nth-child(3),
    .honoraires-table td:nth-child(4),
    .honoraires-table th:nth-child(4),
    .honoraires-table td:nth-child(5),
    .honoraires-table th:nth-child(5),
    .honoraires-table td:nth-child(6),
    .honoraires-table th:nth-child(6),
    .honoraires-table td:nth-child(7),
    .honoraires-table th:nth-child(7),
    .honoraires-table td:last-child,
    .honoraires-table th:last-child {
        text-align: center;
    }
    
    .statut-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .statut-paye {
        background: #d1fae5;
        color: #065f46;
    }
    
    .statut-partiel {
        background: #fef3c7;
        color: #92400e;
    }
    
    .statut-impaye {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .progress-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
    }
    
    .progress-bar {
        width: 100px;
        background: #e2e8f0;
        border-radius: 10px;
        height: 6px;
        overflow: hidden;
    }
    
    .progress-fill {
        background: #1e3a6e;
        border-radius: 10px;
        height: 100%;
    }
    
    .progress-percent {
        font-size: 0.7rem;
        color: #64748b;
        min-width: 35px;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
    }
    
    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
    }
    
    .btn-view {
        background: #e0f2fe;
        color: #0369a1;
    }
    
    .btn-view:hover {
        background: #bae6fd;
        transform: translateY(-2px);
    }
    
    .btn-edit {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-edit:hover {
        background: #cbd5e1;
        transform: translateY(-2px);
    }
    
    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
        cursor: pointer;
        border: none;
    }
    
    .btn-delete:hover {
        background: #fecaca;
        transform: translateY(-2px);
    }
    
    .empty-row {
        text-align: center;
        padding: 40px !important;
        color: #94a3b8;
    }
    
    .pagination {
        padding: 16px 20px;
        display: flex;
        justify-content: flex-end;
        border-top: 1px solid #e2e8f0;
    }
    
    @media (max-width: 768px) {
        .stats-cards {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            padding: 16px;
        }
        
        .btn-add {
            width: 100%;
            justify-content: center;
        }
        
        .honoraires-table {
            display: block;
            overflow-x: auto;
            min-width: 700px;
        }
        
        .progress-bar {
            width: 70px;
        }
    }
    
    @media (max-width: 480px) {
        .stats-cards {
            grid-template-columns: 1fr;
        }
        
        .btn-action {
            width: 28px;
            height: 28px;
            font-size: 0.75rem;
        }
    }
</style>
@endsection