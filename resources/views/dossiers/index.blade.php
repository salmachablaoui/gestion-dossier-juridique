@extends('layouts.app')

@section('title', 'Gestion des dossiers - ANP Legal System')
@section('page-title', 'Gestion des dossiers')

@section('content')
<style>
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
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
        font-size: 0.75rem;
        color: #64748b;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .stat-card .number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    .dossiers-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow-x: auto;
        overflow-y: hidden;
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
        white-space: nowrap;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
        color: white;
    }
    
    /* Table responsive */
    .dossiers-table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
    }
    
    .dossiers-table th {
        text-align: left;
        padding: 14px 16px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }
    
    .dossiers-table td {
        padding: 14px 16px;
        color: #334155;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        word-break: break-word;
    }
    
    .dossiers-table tr:hover {
        background: #f8fafc;
    }
    
    /* Badges */
    .statut-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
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
        white-space: nowrap;
    }
    
    .stade-premiere {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .stade-appel {
        background: #fef3c7;
        color: #92400e;
    }
    
    .stade-cassation {
        background: #d1fae5;
        color: #065f46;
    }
    
    .stade-indefini {
        background: #e2e8f0;
        color: #475569;
    }
    
    /* Actions buttons */
    .action-buttons {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    
    .btn-view, .btn-edit, .btn-delete {
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 0.7rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
        display: inline-block;
        white-space: nowrap;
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
    
    .enjeu-value {
        max-width: 130px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .numero-dossier {
        font-weight: 600;
        color: #1e3a6e;
        white-space: nowrap;
    }
    
    .affaire-cell {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .avocat-cell {
        white-space: nowrap;
    }
    
    /* Version mobile */
    @media (max-width: 768px) {
        .stats-cards {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        
        .stat-card {
            padding: 12px;
        }
        
        .stat-card .number {
            font-size: 1.4rem;
        }
        
        .stat-card h3 {
            font-size: 0.65rem;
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
        
        .section-title {
            width: 100%;
        }
        
        .dossiers-container {
            overflow-x: auto;
        }
        
        .dossiers-table {
            min-width: 700px;
        }
        
        .dossiers-table th,
        .dossiers-table td {
            padding: 10px 12px;
        }
        
        .affaire-cell {
            max-width: 150px;
        }
        
        .action-buttons {
            flex-direction: column;
            gap: 4px;
        }
        
        .btn-view, .btn-edit, .btn-delete {
            text-align: center;
        }
    }
    
    @media (max-width: 480px) {
        .stats-cards {
            grid-template-columns: 1fr 1fr;
        }
        
        .affaire-cell {
            max-width: 120px;
        }
        
        .enjeu-value {
            max-width: 80px;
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
        <h3>Clotures</h3>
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
        
        @if(Auth::user()->role === 'juriste' || Auth::user()->role === 'admin')
        <a href="{{ route('dossiers.create') }}" class="btn-add">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Nouveau dossier
        </a>
        @endif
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
                <th>Date creation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dossiers as $dossier)
            @php
                // Recuperer le stade actuel depuis la relation stades (dernier cree)
                $stadeActuel = $dossier->stades->sortByDesc('created_at')->first();
                $stadeLabel = $stadeActuel ? $stadeActuel->type_label : 'Non defini';
                
                // Classe CSS pour le stade
                $stadeClass = 'stade-indefini';
                if ($stadeActuel) {
                    if ($stadeActuel->type === 'premiere_instance') {
                        $stadeClass = 'stade-premiere';
                    } elseif ($stadeActuel->type === 'appel') {
                        $stadeClass = 'stade-appel';
                    } elseif ($stadeActuel->type === 'cassation') {
                        $stadeClass = 'stade-cassation';
                    }
                }
                
                // Verifier si l'utilisateur peut modifier/supprimer ce dossier
                $canModify = (Auth::user()->role === 'juriste' && $dossier->created_by === Auth::id());
            @endphp
            <tr>
                <td>
                    <div class="numero-dossier">{{ $dossier->numero_dossier }}</div>
                </td>
                <td>
                    <div class="affaire-cell" title="{{ $dossier->affaire }}">
                        {{ $dossier->affaire }}
                    </div>
                </td>
                <td>
                    <div class="avocat-cell">
                        {{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecte' }}
                    </div>
                </td>
                <td>
                    <div class="enjeu-value" title="{{ $dossier->enjeu_financier ?? 'Non specifie' }}">
                        {{ $dossier->enjeu_financier ?: '-' }}
                    </div>
                </td>
                <td>
                    <span class="stade-badge {{ $stadeClass }}">
                        {{ $stadeLabel }}
                    </span>
                </td>
                <td>
                    <span class="statut-badge statut-{{ $dossier->statut }}">
                        {{ $dossier->statut === 'en_cours' ? 'En cours' : ($dossier->statut === 'suspendu' ? 'Suspendu' : 'Cloture') }}
                    </span>
                </td>
                <td>
                    {{ $dossier->date_creation instanceof \Carbon\Carbon ? $dossier->date_creation->format('d/m/Y') : \Carbon\Carbon::parse($dossier->date_creation)->format('d/m/Y') }}
                </td>
                <td class="action-buttons">
                    <a href="{{ route('dossiers.show', $dossier->id) }}" class="btn-view">Voir</a>
                    
                    @if($canModify)
                        <a href="{{ route('dossiers.edit', $dossier->id) }}" class="btn-edit">Modifier</a>
                    @endif
                    
                    @if($canModify)
                    <form action="{{ route('dossiers.destroy', $dossier->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Etes-vous sur de vouloir supprimer ce dossier ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Supprimer</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-row">Aucun dossier trouve</td>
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