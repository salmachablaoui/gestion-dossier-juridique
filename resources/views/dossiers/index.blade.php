@extends('layouts.app')

@section('title', 'Gestion des dossiers - ANP Legal System')
@section('page-title', 'Gestion des dossiers')

@section('content')
<style>
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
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
        font-size: 2rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    .dossiers-container {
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
    
    .dossiers-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .dossiers-table th {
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
    
    .dossiers-table td {
        padding: 16px 20px;
        color: #334155;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .dossiers-table tr:hover {
        background: #f8fafc;
    }
    
    .statut-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .statut-encours {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .statut-suspendu {
        background: #fef3c7;
        color: #92400e;
    }
    
    .statut-cloture {
        background: #d1fae5;
        color: #065f46;
    }
    
    .stade-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
        background: #e2e8f0;
        color: #475569;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-view, .btn-edit, .btn-delete {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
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
    
    .btn-view:hover {
        background: #bae6fd;
    }
    
    .btn-edit {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-edit:hover {
        background: #cbd5e1;
    }
    
    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .btn-delete:hover {
        background: #fecaca;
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
        .dossiers-table {
            display: block;
            overflow-x: auto;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .action-buttons {
            flex-wrap: wrap;
        }
    }
</style>

<div class="stats-cards">
    <div class="stat-card">
        <h3>Total dossiers</h3>
        <div class="number">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card">
        <h3>En cours</h3>
        <div class="number">{{ $stats['encours'] }}</div>
    </div>
    <div class="stat-card">
        <h3>Suspendus</h3>
        <div class="number">{{ $stats['suspendus'] }}</div>
    </div>
    <div class="stat-card">
        <h3>Clôturés</h3>
        <div class="number">{{ $stats['clotures'] }}</div>
    </div>
</div>

<div class="dossiers-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">📁</div>
            <div>
                <h2>Liste des dossiers juridiques</h2>
                <span class="section-badge">{{ $dossiers->total() }} dossier(s)</span>
            </div>
        </div>
        <a href="{{ route('dossiers.create') }}" class="btn-add">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Nouveau dossier
        </a>
    </div>
    
    <table class="dossiers-table">
        <thead>
            <tr>
                <th>N° Dossier</th>
                <th>Affaire</th>
                <th>Avocat</th>
                <th>Enjeu financier</th>
                <th>Stade</th>
                <th>Statut</th>
                <th>Date création</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dossiers as $dossier)
            <tr>
                <td><strong>{{ $dossier->numero_dossier }}</strong></td>
                <td>{{ $dossier->affaire }}</td>
                <td>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</td>
                <td>{{ $dossier->enjeu_financier ? number_format($dossier->enjeu_financier, 2) . ' DH' : '-' }}</td>
                <td><span class="stade-badge">{{ $dossier->stade_label }}</span></td>
                <td>
                    <span class="statut-badge statut-{{ $dossier->statut }}">
                        {{ $dossier->statut === 'en_cours' ? 'En cours' : ($dossier->statut === 'suspendu' ? 'Suspendu' : 'Clôturé') }}
                    </span>
                </td>
                <td>{{ $dossier->date_creation->format('d/m/Y') }}</td>
                <td class="action-buttons">
                    <a href="{{ route('dossiers.show', $dossier->id) }}" class="btn-view">Voir</a>
                    <a href="{{ route('dossiers.edit', $dossier->id) }}" class="btn-edit">Modifier</a>
                    <form action="{{ route('dossiers.destroy', $dossier->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce dossier ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-row">Aucun dossier trouvé</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($dossiers->hasPages())
    <div class="pagination">
        {{ $dossiers->links() }}
    </div>
    @endif
</div>
@endsection