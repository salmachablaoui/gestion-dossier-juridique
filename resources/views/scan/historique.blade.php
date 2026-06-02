@extends('layouts.app')

@section('title', 'Historique des scans - ANP Legal System')
@section('page-title', 'Historique des scans')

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
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    .historique-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
        overflow-x: auto;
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
    
    .historique-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }
    
    .historique-table th {
        text-align: left;
        padding: 14px 16px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .historique-table td {
        padding: 14px 16px;
        color: #334155;
        font-size: 0.8rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .historique-table tr:hover {
        background: #f8fafc;
    }
    
    .badge-scanne {
        background: #fef3c7;
        color: #92400e;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-valide {
        background: #d1fae5;
        color: #065f46;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-rejete {
        background: #fee2e2;
        color: #991b1b;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-soumis {
        background: #dbeafe;
        color: #1e40af;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .btn-view {
        background: #e0f2fe;
        color: #0369a1;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.7rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        cursor: pointer;
    }
    
    .btn-view:hover {
        background: #bae6fd;
    }
    
    .btn-rescanner {
        background: #f59e0b;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.7rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        cursor: pointer;
    }
    
    .btn-rescanner:hover {
        background: #d97706;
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
    
    .statut-cell {
        vertical-align: middle;
    }
    
    .motif-rejet {
        margin-top: 5px;
    }
    
    .motif-rejet small {
        color: #991b1b;
        font-size: 0.65rem;
        display: block;
        max-width: 180px;
        word-wrap: break-word;
    }
    
    .action-group {
        display: flex;
        flex-direction: row;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .file-input {
        display: none;
    }
    
    .dossier-cell {
        max-width: 180px;
    }
    
    .dossier-cell strong {
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .dossier-cell small {
        font-size: 0.7rem;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .partie-adverse-cell {
        max-width: 180px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    @media (max-width: 768px) {
        .historique-table {
            min-width: 800px;
        }
        
        .action-group {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="stats-cards">
    <div class="stat-card">
        <h3><i class="fas fa-folder-open"></i> Total documents</h3>
        <div class="number">{{ $stats['total'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-clock"></i> En attente</h3>
        <div class="number">{{ $stats['soumis'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-check-circle"></i> Validés</h3>
        <div class="number">{{ $stats['valides'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-times-circle"></i> Rejetés</h3>
        <div class="number">{{ $stats['rejetes'] ?? 0 }}</div>
    </div>
</div>

<div class="historique-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">
                <i class="fas fa-history"></i>
            </div>
            <div>
                <h2>Historique des scans</h2>
                <span class="section-badge">{{ $documents->total() }} document(s)</span>
            </div>
        </div>
    </div>
    
    <table class="historique-table">
        <thead>
            <tr>
                <th style="width: 15%">Dossier</th>
                <th style="width: 15%">Partie adverse</th>
                <th style="width: 12%">Type</th>
                <th style="width: 15%">Description</th>
                <th style="width: 10%">Date scan</th>
                <th style="width: 8%">Pages</th>
                <th style="width: 15%">Statut</th>
                <th style="width: 10%">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documents as $document)
            @php
                $dossier = $document->dossier;
                
                // Partie adverse
                $partieAdverseText = '';
                if ($dossier->partie_adverse_id && $dossier->partieAdverse) {
                    $partieAdverseText = $dossier->partieAdverse->nom_client;
                } elseif ($dossier->partie_adverse_nom && !empty($dossier->partie_adverse_nom)) {
                    $partieAdverseText = $dossier->partie_adverse_nom;
                } elseif ($dossier->partie_adverse_infos && !empty($dossier->partie_adverse_infos)) {
                    $partieAdverseText = $dossier->partie_adverse_infos;
                } else {
                    $partieAdverseText = 'Non spécifié';
                }
            @endphp
            <tr>
                <td class="dossier-cell" title="{{ $dossier->numero_dossier ?? 'N/A' }} - {{ $dossier->affaire ?? 'N/A' }}">
                    <strong>{{ $dossier->numero_dossier ?? 'N/A' }}</strong>
                    <small>{{ Str::limit($dossier->affaire ?? 'N/A', 25) }}</small>
                </div>
                <td class="partie-adverse-cell" title="{{ $partieAdverseText }}">
                    {{ Str::limit($partieAdverseText, 30) }}
                </div>
                <td>{{ $document->type_label }}</div>
                <td>{{ Str::limit($document->description, 35) ?? '-' }}</div>
                <td>{{ $document->date_scan ? $document->date_scan->format('d/m/Y H:i') : '-' }}</div>
                <td>{{ $document->nombre_pages ?? '-' }}</div>
                <td class="statut-cell">
                    @if($document->statut_document === 'soumis')
                        <span class="badge-soumis">
                            <i class="fas fa-clock"></i> En attente
                        </span>
                    @elseif($document->statut_document === 'valide')
                        <span class="badge-valide">
                            <i class="fas fa-check-circle"></i> Validé
                        </span>
                    @elseif($document->statut_validation === 'rejete')
                        <span class="badge-rejete">
                            <i class="fas fa-times-circle"></i> Rejeté
                        </span>
                        @if($document->commentaire_validation || $document->motif_rejet)
                            <div class="motif-rejet">
                                <small><i class="fas fa-comment"></i> {{ Str::limit($document->commentaire_validation ?? $document->motif_rejet, 40) }}</small>
                            </div>
                        @endif
                    @else
                        <span class="badge-scanne">
                            <i class="fas fa-scanner"></i> Scanné
                        </span>
                    @endif
                </div>
                <td class="action-group">
                    @if($document->chemin_fichier)
                        <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-view">
                            <i class="fas fa-eye"></i> Voir
                        </a>
                    @endif
                    
                    @if($document->statut_validation === 'rejete')
                        <form action="{{ route('scan.rescanner', $document->id) }}" method="POST" enctype="multipart/form-data" style="display: inline-block;">
                            @csrf
                            <label class="btn-rescanner" style="cursor: pointer;">
                                <i class="fas fa-redo-alt"></i> Rescanner
                                <input type="file" name="fichier" class="file-input" accept=".pdf,.jpg,.jpeg,.png" onchange="this.form.submit()">
                            </label>
                        </form>
                    @endif
                </div>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-row">
                    <i class="fas fa-folder-open" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                    Aucun historique de scan
                </div>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($documents->hasPages())
    <div class="pagination">
        {{ $documents->links() }}
    </div>
    @endif
</div>

<script>
    document.querySelectorAll('.file-input').forEach(input => {
        input.addEventListener('change', function() {
            if (this.files.length > 0) {
                const form = this.closest('form');
                const btn = form.querySelector('.btn-rescanner');
                if (btn) {
                    const originalText = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Upload...';
                    btn.style.opacity = '0.7';
                }
                form.submit();
            }
        });
    });
</script>
@endsection