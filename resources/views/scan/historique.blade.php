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
        padding: 14px 20px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .historique-table td {
        padding: 14px 20px;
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
        background: #fef3c7;
        color: #92400e;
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
        flex-direction: column;
        gap: 5px;
        align-items: flex-start;
    }
    
    .file-input {
        display: none;
    }
    
    @media (min-width: 769px) {
        .action-group {
            flex-direction: row;
            gap: 8px;
        }
    }
    
    @media (max-width: 768px) {
        .historique-table {
            min-width: 700px;
        }
    }
</style>

<div class="stats-cards">
    <div class="stat-card">
        <h3>Total documents</h3>
        <div class="number">{{ $stats['total'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3>Documents soumis</h3>
        <div class="number">{{ $stats['soumis'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3>Documents valides</h3>
        <div class="number">{{ $stats['valides'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3>Documents rejetes</h3>
        <div class="number">{{ $stats['rejetes'] ?? 0 }}</div>
    </div>
</div>

<div class="historique-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon"></div>
            <div>
                <h2>Historique des scans</h2>
            </div>
        </div>
    </div>
    
    <table class="historique-table">
        <thead>
            <tr>
                <th>Dossier</th>
                <th>Type de document</th>
                <th>Description</th>
                <th>Scanne par</th>
                <th>Date de scan</th>
                <th>Pages</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documents as $document)
            @php
                $dossier = $document->dossier;
            @endphp
            <tr>
                <td>
                    <strong>{{ $dossier->numero_dossier ?? 'N/A' }}</strong><br>
                    <small>{{ Str::limit($dossier->affaire ?? 'N/A', 30) }}</small>
                </td>
                <td>{{ $document->type_label }}</td>
                <td>{{ Str::limit($document->description, 40) ?? '-' }}</td>
                <td>{{ $document->scanneur->name ?? '-' }}</td>
                <td>{{ $document->date_scan ? $document->date_scan->format('d/m/Y H:i') : '-' }}</td>
                <td>{{ $document->nombre_pages ?? '-' }}</td>
                <td class="statut-cell">
                    @if($document->statut_document === 'soumis')
                        <span class="badge-soumis">En attente</span>
                    @elseif($document->statut_document === 'valide')
                        <span class="badge-valide">Valide</span>
                    @elseif($document->statut_validation === 'rejete')
                        <span class="badge-rejete">Rejete</span>
                        @if($document->commentaire_validation)
                            <div class="motif-rejet">
                                <small>Motif: {{ Str::limit($document->commentaire_validation, 50) }}</small>
                            </div>
                        @endif
                    @else
                        <span class="badge-scanne">Scanne</span>
                    @endif
                </td>
                <td class="action-group">
                    @if($document->chemin_fichier)
                        <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-view">
                            Voir
                        </a>
                    @endif
                    
                    @if($document->statut_validation === 'rejete')
                        <form action="{{ route('scan.rescanner', $document->id) }}" method="POST" enctype="multipart/form-data" style="display: inline-block;">
                            @csrf
                            <label class="btn-rescanner" style="cursor: pointer;">
                                Rescanner
                                <input type="file" name="fichier" class="file-input" accept=".pdf,.jpg,.jpeg,.png" onchange="this.form.submit()">
                            </label>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-row">
                    Aucun historique de scan
                </td>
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
    // Auto-submit du formulaire quand un fichier est selectionne
    document.querySelectorAll('.file-input').forEach(input => {
        input.addEventListener('change', function() {
            if (this.files.length > 0) {
                const form = this.closest('form');
                const btn = form.querySelector('.btn-rescanner');
                if (btn) {
                    btn.innerHTML = 'Upload en cours...';
                    btn.style.opacity = '0.7';
                }
                form.submit();
            }
        });
    });
</script>
@endsection