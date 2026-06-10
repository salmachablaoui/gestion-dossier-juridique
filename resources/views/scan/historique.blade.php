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
    
    /* Filtres */
    .filters-bar {
        background: white;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
    }
    
    .filters-form {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: flex-end;
    }
    
    .filter-group {
        flex: 1;
        min-width: 180px;
    }
    
    .filter-group label {
        display: block;
        font-size: 0.7rem;
        color: #64748b;
        margin-bottom: 5px;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .filter-group select,
    .filter-group input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        transition: all 0.2s ease;
        background: #f8fafc;
    }
    
    .filter-group select:focus,
    .filter-group input:focus {
        outline: none;
        border-color: #1e3a6e;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
        background: white;
    }
    
    .filter-buttons {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    
    .btn-filter {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-filter:hover {
        background: linear-gradient(135deg, #152c52, #1e3a6e);
        transform: translateY(-1px);
    }
    
    .btn-reset {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        font-weight: 500;
    }
    
    .btn-reset:hover {
        background: #e2e8f0;
        transform: translateY(-1px);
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
    
    .section-badge {
        background: #e2e8f0;
        color: #475569;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        margin-left: 10px;
        display: inline-block;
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
        
        .filters-form {
            flex-direction: column;
        }
        
        .filter-group {
            width: 100%;
        }
        
        .filter-buttons {
            width: 100%;
            justify-content: flex-end;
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

<!-- Barre de filtres -->
<div class="filters-bar">
    <form method="GET" action="{{ route('scan.historique') }}" class="filters-form">
        <div class="filter-group">
            <label><i class="fas fa-folder"></i> DOSSIER</label>
            <select name="dossier_id">
                <option value="">Tous les dossiers</option>
                @foreach($dossiersList ?? [] as $dossierItem)
                    <option value="{{ $dossierItem->id }}" {{ request('dossier_id') == $dossierItem->id ? 'selected' : '' }}>
                        {{ $dossierItem->numero_dossier }} - {{ Str::limit($dossierItem->affaire, 40) }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="filter-group">
            <label><i class="fas fa-file-alt"></i> TYPE DE DOCUMENT</label>
            <select name="type_document">
                <option value="">Tous les types</option>
                <option value="lettre_designation" {{ request('type_document') == 'lettre_designation' ? 'selected' : '' }}>Lettre de désignation</option>
                <option value="mise_en_demeure" {{ request('type_document') == 'mise_en_demeure' ? 'selected' : '' }}>Mise en demeure</option>
                <option value="requete" {{ request('type_document') == 'requete' ? 'selected' : '' }}>Requête</option>
                <option value="jugement" {{ request('type_document') == 'jugement' ? 'selected' : '' }}>Jugement</option>
                <option value="detention_pv" {{ request('type_document') == 'detention_pv' ? 'selected' : '' }}>Détention PV</option>
                <option value="devis" {{ request('type_document') == 'devis' ? 'selected' : '' }}>Devis</option>
                <option value="facture" {{ request('type_document') == 'facture' ? 'selected' : '' }}>Facture</option>
                <option value="acte_service" {{ request('type_document') == 'acte_service' ? 'selected' : '' }}>Acte de service</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label><i class="fas fa-tag"></i> STATUT</label>
            <select name="statut">
                <option value="">Tous les statuts</option>
                <option value="soumis" {{ request('statut') == 'soumis' ? 'selected' : '' }}>En attente de validation</option>
                <option value="valide" {{ request('statut') == 'valide' ? 'selected' : '' }}>Validé</option>
                <option value="rejete" {{ request('statut') == 'rejete' ? 'selected' : '' }}>Rejeté</option>
                <option value="scanne" {{ request('statut') == 'scanne' ? 'selected' : '' }}>Scanné</option>
            </select>
        </div>
        
        <div class="filter-buttons">
            <button type="submit" class="btn-filter">
                <i class="fas fa-search"></i> Filtrer
            </button>
            <a href="{{ route('scan.historique') }}" class="btn-reset">
                <i class="fas fa-undo"></i> Réinitialiser
            </a>
        </div>
    </form>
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