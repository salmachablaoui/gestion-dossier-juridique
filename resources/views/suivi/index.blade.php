@extends('layouts.app')

@section('title', 'Suivi des dossiers - ANP Legal System')
@section('page-title', 'Suivi des dossiers')

@section('content')
<style>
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
        vertical-align: middle;
    }
    
    .dossiers-table tr:hover {
        background: #f8fafc;
    }
    
    .stade-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .stade-pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    .stade-current {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .stade-completed {
        background: #d1fae5;
        color: #065f46;
    }
    
    .stade-cloture {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .progress-bar {
        width: 150px;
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
    
    .progress-fill.cloture {
        background: #ef4444;
    }
    
    .btn-suivi {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .btn-suivi:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
        color: white;
    }
    
    .badge-cloture {
        background: #ef4444;
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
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
        
        .progress-bar {
            width: 100px;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="dossiers-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div>
                <h2>Évolution des dossiers</h2>
                <span class="section-badge">{{ $dossiers->total() }} dossier(s)</span>
            </div>
        </div>
    </div>
    
    <table class="dossiers-table">
        <thead>
            <tr>
                <th>N° Dossier</th>
                <th>Affaire</th>
                <th>Avocat</th>
                <th>Statut</th>
                <th>Stade actuel</th>
                <th>Avancement</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dossiers as $dossier)
            @php
                $stadeLabels = [
                    'premiere_instance' => '1ère instance',
                    'appel' => 'Appel', 
                    'cassation' => 'Cassation'
                ];
                
                $isCloture = ($dossier->statut === 'cloture');
                $stadeClass = 'stade-current';
                $progress = 0;
                
                if ($isCloture) {
                    $stadeClass = 'stade-cloture';
                    $progress = 100;
                } elseif ($dossier->stade === 'premiere_instance') {
                    $progress = 33;
                } elseif ($dossier->stade === 'appel') {
                    $progress = 66;
                } elseif ($dossier->stade === 'cassation') {
                    $progress = 100;
                }
                
                $progressClass = $isCloture ? 'cloture' : '';
            @endphp
            <tr>
                <td><strong>{{ $dossier->numero_dossier }}</strong></td>
                <td>{{ $dossier->affaire }}</td>
                <td>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</td>
                <td>
                    @if($isCloture)
                        <span class="badge-cloture">
                            <i class="fas fa-ban"></i> Clôturé
                        </span>
                    @else
                        <span class="stade-badge {{ $stadeClass }}">
                            {{ $dossier->statut === 'en_cours' ? 'En cours' : ($dossier->statut === 'suspendu' ? 'Suspendu' : 'Actif') }}
                        </span>
                    @endif
                </td>
                <td>
                    @if(!$isCloture)
                        <span class="stade-badge {{ $stadeClass }}">
                            {{ $stadeLabels[$dossier->stade] ?? $dossier->stade }}
                        </span>
                    @else
                        <span class="stade-badge stade-cloture">
                            Dossier terminé
                        </span>
                    @endif
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div class="progress-bar">
                            <div class="progress-fill {{ $progressClass }}" style="width: {{ $progress }}%;"></div>
                        </div>
                        <span style="font-size: 0.7rem; color: #64748b;">{{ $progress }}%</span>
                    </div>
                </td>
                <td>
                    <a href="{{ route('suivi.show', $dossier->id) }}" class="btn-suivi">
                        <i class="fas fa-eye"></i> 
                        @if($isCloture)
                            Consulter
                        @else
                            Suivre
                        @endif
                    </a>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-row">
                        <i class="fas fa-folder-open"></i> Aucun dossier trouvé
                    </td>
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