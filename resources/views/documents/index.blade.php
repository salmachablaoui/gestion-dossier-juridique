@extends('layouts.app')

@section('title', 'Documents à valider - ANP Legal System')
@section('page-title', 'Validation des documents')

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
    
    .documents-container {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    
    .section-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .section-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .documents-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .documents-table th {
        text-align: left;
        padding: 14px 20px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .documents-table td {
        padding: 14px 20px;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .documents-table tr:hover {
        background: #f8fafc;
    }
    
    .badge-warning {
        background: #fef3c7;
        color: #92400e;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
    }
    
    .btn-valider {
        background: #10b981;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.7rem;
        margin: 2px;
    }
    
    .btn-rejeter {
        background: #ef4444;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.7rem;
        margin: 2px;
    }
    
    .btn-view {
        background: #1e3a6e;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.7rem;
        display: inline-block;
        margin: 2px;
    }
    
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2000;
    }
    
    .modal-content {
        background: white;
        border-radius: 16px;
        width: 90%;
        max-width: 450px;
        padding: 24px;
    }
    
    .modal-header {
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .modal-footer {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px;
        color: #94a3b8;
    }
</style>

<div class="stats-cards">
    <div class="stat-card">
        <h3>En attente de validation</h3>
        <div class="number">{{ $stats['en_attente'] }}</div>
    </div>
    <div class="stat-card">
        <h3>Documents validés</h3>
        <div class="number">{{ $stats['valides'] }}</div>
    </div>
    <div class="stat-card">
        <h3>Documents rejetés</h3>
        <div class="number">{{ $stats['rejetes'] }}</div>
    </div>
</div>

<div class="documents-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">📄</div>
            <div>
                <h2>Documents à valider</h2>
                <span class="section-badge">{{ $documents->total() }} document(s)</span>
            </div>
        </div>
    </div>
    
    <table class="documents-table">
        <thead>
            <tr>
                <th>Dossier</th>
                <th>Type</th>
                <th>Description</th>
                <th>Pages</th>
                <th>Scanné par</th>
                <th>Date scan</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documents as $document)
            <tr>
                <td>
                    <strong>{{ $document->dossier->numero_dossier }}</strong><br>
                    <small>{{ Str::limit($document->dossier->affaire, 30) }}</small>
                </td>
                <td>{{ $document->type_label }}</td>
                <td>{{ $document->description ?? '-' }}</td>
                <td>{{ $document->nombre_pages ?? '-' }}</td>
                <td>{{ $document->scanneur->name ?? '-' }}</td>
                <td>{{ $document->date_scan ? $document->date_scan->format('d/m/Y') : '-' }}</td>
                <td>
                    <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-view">Voir</a>
                    <button class="btn-valider" onclick="validerDocument({{ $document->id }})">Valider</button>
                    <button class="btn-rejeter" onclick="ouvrirModalRejet({{ $document->id }})">Rejeter</button>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        ✅ Aucun document en attente de validation
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="pagination" style="padding: 16px 20px;">
        {{ $documents->links() }}
    </div>
</div>

<!-- Modal Rejet -->
<div id="rejetModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Motif du rejet</h3>
        </div>
        <form id="rejetForm" method="POST">
            @csrf
            <div class="form-group">
                <label>Veuillez indiquer la raison du rejet</label>
                <textarea name="motif_rejet" class="form-control" rows="3" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-rejeter" onclick="fermerModal()" style="background: #e2e8f0; color: #475569;">Annuler</button>
                <button type="submit" class="btn-rejeter">Confirmer le rejet</button>
            </div>
        </form>
    </div>
</div>

<script>
    function validerDocument(id) {
        if(confirm('Valider ce document ?')) {
            fetch(`/documents/${id}/valider`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).then(() => location.reload());
        }
    }
    
    function ouvrirModalRejet(id) {
        document.getElementById('rejetForm').action = `/documents/${id}/rejeter`;
        document.getElementById('rejetModal').style.display = 'flex';
    }
    
    function fermerModal() {
        document.getElementById('rejetModal').style.display = 'none';
    }
</script>
@endsection