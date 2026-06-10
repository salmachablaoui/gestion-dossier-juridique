@extends('layouts.app')

@section('title', 'Dossiers à scanner - ANP Legal System')
@section('page-title', 'Dossiers à scanner')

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
    
    .dossiers-table {
        width: 100%;
        min-width: 1100px;
        border-collapse: collapse;
    }
    
    .dossiers-table th {
        text-align: left;
        padding: 14px 12px;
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
        padding: 14px 12px;
        color: #334155;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .dossiers-table tr:hover {
        background: #f8fafc;
    }
    
    /* Largeurs spécifiques des colonnes */
    .dossiers-table th:nth-child(1) { width: 10%; }  /* N° Dossier */
    .dossiers-table th:nth-child(2) { width: 12%; }  /* Affaire */
    .dossiers-table th:nth-child(3) { width: 15%; }  /* Partie adverse */
    .dossiers-table th:nth-child(4) { width: 10%; }  /* Juriste créateur */
    .dossiers-table th:nth-child(5) { width: 10%; }  /* Avocat */
    .dossiers-table th:nth-child(6) { width: 12%; }  /* Documents à scanner */
    .dossiers-table th:nth-child(7) { width: 10%; }  /* Statut */
    .dossiers-table th:nth-child(8) { width: 11%; }  /* Actions */
    
    .badge-attente {
        background: #fef3c7;
        color: #92400e;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }
    
    .badge-brouillon {
        background: #e2e8f0;
        color: #64748b;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }
    
    .badge-valide {
        background: #d1fae5;
        color: #065f46;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }
    
    .badge-envalidation {
        background: #dbeafe;
        color: #1e40af;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }
    
    .btn-scanner {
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
        white-space: nowrap;
    }
    
    .btn-scanner:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
        color: white;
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
    
    .partie-adverse-cell {
        max-width: 200px;
        white-space: normal;
        word-break: break-word;
        line-height: 1.4;
    }
    
    .statut-cell {
        white-space: nowrap;
    }
    
    .documents-cell {
        white-space: nowrap;
    }
    
    @media (max-width: 768px) {
        .dossiers-table {
            min-width: 1000px;
        }
    }
</style>

<div class="stats-cards">
    <div class="stat-card">
        <h3><i class="fas fa-clock"></i> Documents en attente</h3>
        <div class="number">{{ $stats['total_attente'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-hourglass-half"></i> Soumis à validation</h3>
        <div class="number">{{ $stats['total_soumis'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-check-circle"></i> Documents validés</h3>
        <div class="number">{{ $stats['total_valides'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-folder-open"></i> Total documents</h3>
        <div class="number">{{ $stats['total_documents'] ?? 0 }}</div>
    </div>
</div>

<div class="dossiers-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">
                <i class="fas fa-scanner"></i>
            </div>
            <div>
                <h2>Tous les dossiers</h2>
                <span class="section-badge">{{ $dossiers->total() }} dossier(s)</span>
            </div>
        </div>
    </div>
    
    <table class="dossiers-table">
        <thead>
            <tr>
                <th>N° Dossier</th>
                <th>Affaire</th>
                <th>Partie adverse</th>
                <th>Juriste</th>
                <th>Avocat</th>
                <th>Documents</th>
                <th>Statut dossier</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dossiers as $dossier)
            @php
                // Compter les documents en brouillon (à scanner)
                $nbDocumentsBrouillon = $dossier->documents->where('statut_document', 'brouillon')->count();
                // Compter les documents soumis (en attente validation)
                $nbDocumentsSoumis = $dossier->documents->where('statut_document', 'soumis')->count();
                // Compter les documents validés
                $nbDocumentsValides = $dossier->documents->where('statut_document', 'valide')->count();
                
                $totalDocuments = $dossier->documents->count();
                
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
                <td> <i class="fas fa-file-alt"></i> <strong>{{ $dossier->numero_dossier }}</strong></td>
                <td>{{ Str::limit($dossier->affaire, 35) }}</td>
                <td class="partie-adverse-cell" title="{{ $partieAdverseText }}">
                    {{ Str::limit($partieAdverseText, 35) }}
                </div>
                <td>{{ $dossier->createur->name ?? 'N/A' }}</div>
                <td>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</div>
                <td class="documents-cell">
                    @if($nbDocumentsBrouillon > 0)
                        <span class="badge-attente">
                            📄 {{ $nbDocumentsBrouillon }} à scanner
                        </span>
                    @elseif($nbDocumentsSoumis > 0)
                        <span class="badge-envalidation">
                            ⏳ {{ $nbDocumentsSoumis }} en validation
                        </span>
                    @elseif($nbDocumentsValides > 0)
                        <span class="badge-valide">
                            ✅ {{ $nbDocumentsValides }} validés
                        </span>
                    @else
                        <span class="badge-brouillon">
                            📁 Aucun
                        </span>
                    @endif
                </div>
                <td class="statut-cell">
                    @php
                        $statutClass = '';
                        $statutText = '';
                        if($dossier->statut === 'en_cours') {
                            $statutClass = 'badge-attente';
                            $statutText = 'En cours';
                        } elseif($dossier->statut === 'suspendu') {
                            $statutClass = 'badge-attente';
                            $statutText = 'Suspendu';
                        } elseif($dossier->statut === 'cloture') {
                            $statutClass = 'badge-valide';
                            $statutText = 'Clôturé';
                        } else {
                            $statutClass = 'badge-brouillon';
                            $statutText = $dossier->statut;
                        }
                    @endphp
                    <span class="{{ $statutClass }}">{{ $statutText }}</span>
                </div>
                <td class="statut-cell">
                    <a href="{{ route('scan.documents', $dossier->id) }}" class="btn-scanner">
                        <i class="fas fa-scanner"></i> 
                        @if($nbDocumentsBrouillon > 0)
                            Scanner ({{ $nbDocumentsBrouillon }})
                        @elseif($nbDocumentsSoumis > 0)
                            Suivre ({{ $nbDocumentsSoumis }})
                        @else
                            Gérer
                        @endif
                    </a>
                </div>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-row">
                    <i class="fas fa-folder-open" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                    Aucun dossier trouvé
                    <div style="margin-top: 10px; font-size: 0.8rem;">
                        Les dossiers créés par les juristes apparaîtront ici
                    </div>
                </div>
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