@extends('layouts.app')

@section('title', 'Gestion des honoraires - ANP Legal System')
@section('page-title', 'Gestion des honoraires')

@section('content')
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
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 10px;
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
        font-size: 1.2rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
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
        text-align: left;
        padding: 16px 20px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .honoraires-table td {
        padding: 16px 20px;
        color: #334155;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .honoraires-table tr:hover {
        background: #f8fafc;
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
    
    .progress-bar {
        width: 120px;
        background: #e2e8f0;
        border-radius: 10px;
        height: 6px;
        overflow: hidden;
    }
    
    .progress-fill {
        background: #1e3a6e;
        border-radius: 10px;
        height: 100%;
        transition: width 0.3s ease;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-view, .btn-edit, .btn-delete {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.7rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-view {
        background: #e0f2fe;
        color: #0369a1;
    }
    
    .btn-edit {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .btn-view:hover, .btn-edit:hover, .btn-delete:hover {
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
        .honoraires-table {
            display: block;
            overflow-x: auto;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .stats-cards {
            grid-template-columns: 1fr;
        }
    }
</style>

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
                <td>
                    <strong>{{ $honoraire->dossier->numero_dossier }}</strong><br>
                    <small>{{ Str::limit($honoraire->dossier->affaire, 30) }}</small>
                </td>
                <td>{{ $honoraire->avocat ? $honoraire->avocat->prenom . ' ' . $honoraire->avocat->nom : '-' }}</td>
                <td>{{ number_format($honoraire->montant_total, 2) }} DH</td>
                <td>{{ number_format($honoraire->montant_paye, 2) }} DH</td>
                <td>{{ number_format($honoraire->reste_a_actualiser, 2) }} DH</td>
                <td>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $pourcentage }}%;"></div>
                        </div>
                        <span style="font-size: 0.7rem; color: #64748b;">{{ $pourcentage }}%</span>
                    </div>
                </td>
                <td>
                    <span class="statut-badge statut-{{ $honoraire->statut }}">
                        {{ $honoraire->statut === 'paye' ? 'Payé' : ($honoraire->statut === 'partiel' ? 'Partiel' : 'Impayé') }}
                    </span>
                </td>
                <td class="action-buttons">
                    <a href="{{ route('honoraires.show', $honoraire->id) }}" class="btn-view">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('honoraires.edit', $honoraire->id) }}" class="btn-edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('honoraires.destroy', $honoraire->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Supprimer cet honoraire ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-row">
                    <i class="fas fa-coins" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                    Aucun honoraire trouvé
                </td>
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
@endsection