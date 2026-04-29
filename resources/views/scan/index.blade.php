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
    
    .badge-attente {
        background: #fef3c7;
        color: #92400e;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-brouillon {
        background: #e2e8f0;
        color: #64748b;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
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
    
    @media (max-width: 768px) {
        .dossiers-table {
            display: block;
            overflow-x: auto;
        }
    }
</style>

<div class="stats-cards">
    <div class="stat-card">
        <h3>Documents en attente</h3>
        <div class="number">{{ $stats['total_attente'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3>Soumis à validation</h3>
        <div class="number">{{ $stats['total_soumis'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3>Documents validés</h3>
        <div class="number">{{ $stats['total_valides'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3>Total documents</h3>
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
                <th>Juriste créateur</th>
                <th>Avocat</th>
                <th>Documents à scanner</th>
                <th>Statut</th>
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
            @endphp
            <tr>
                <td><strong>{{ $dossier->numero_dossier }}</strong></td>
                <td>{{ $dossier->affaire }}</td>
                <td>{{ $dossier->createur->name ?? 'N/A' }}</td>
                <td>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</td>
                <td>
                    @if($nbDocumentsBrouillon > 0)
                        <span class="badge-attente">
                            📄 {{ $nbDocumentsBrouillon }} à scanner
                        </span>
                    @elseif($nbDocumentsSoumis > 0)
                        <span class="badge-attente" style="background: #dbeafe;">
                            ⏳ {{ $nbDocumentsSoumis }} en validation
                        </span>
                    @elseif($nbDocumentsValides > 0)
                        <span class="badge-brouillon" style="background: #d1fae5; color: #065f46;">
                            ✅ {{ $nbDocumentsValides }} validés
                        </span>
                    @else
                        <span class="badge-brouillon">
                            📁 Aucun document
                        </span>
                    @endif
                </td>
                <td>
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
                            $statutClass = 'badge-brouillon';
                            $statutText = 'Clôturé';
                        } else {
                            $statutClass = 'badge-brouillon';
                            $statutText = $dossier->statut;
                        }
                    @endphp
                    <span class="{{ $statutClass }}">{{ $statutText }}</span>
                </td>
                <td>
                    <a href="{{ route('scan.documents', $dossier->id) }}" class="btn-scanner">
                        <i class="fas fa-scanner"></i> 
                        @if($nbDocumentsBrouillon > 0)
                            Scanner ({{ $nbDocumentsBrouillon }})
                        @elseif($nbDocumentsSoumis > 0)
                            Suivre ({{ $nbDocumentsSoumis }})
                        @else
                            Gérer les documents
                        @endif
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="empty-row">
                    <i class="fas fa-folder-open" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                    Aucun dossier trouvé
                    <div style="margin-top: 10px; font-size: 0.8rem;">
                        Les dossiers créés par les juristes apparaîtront ici
                    </div>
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