@extends('layouts.app')

@section('title', 'Validation des documents - ANP Legal System')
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
        margin-bottom: 30px;
    }
    
    .section-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .section-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .section-title h2 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1e293b;
    }
    
    .section-badge {
        background: #e2e8f0;
        color: #475569;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
    }
    
    .filter-controls {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .filter-select {
        padding: 6px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.8rem;
        background: white;
        cursor: pointer;
    }
    
    .filter-reset {
        background: #e2e8f0;
        color: #475569;
        padding: 6px 12px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.75rem;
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
    
    .motif-rejet {
        font-size: 0.75rem;
        color: #dc2626;
        margin-top: 4px;
        max-width: 200px;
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
    
    .modal-header h3 {
        margin: 0;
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
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 0.85rem;
    }
    
    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px;
        color: #94a3b8;
    }
    
    .pagination {
        padding: 16px 20px;
        border-top: 1px solid #e2e8f0;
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

<!-- Documents à valider -->
<div class="documents-container">
    <div class="section-header">
        <div class="section-title">
            <div>
                <h2>Documents à valider</h2>
                <span class="section-badge">{{ $documents->total() }} document(s)</span>
            </div>
        </div>
        <div class="filter-controls">
            <select class="filter-select" id="filterDossierAttente" onchange="applyFilters('attente')">
                <option value="">Tous les dossiers</option>
                @foreach($dossiersList as $dossier)
                    <option value="{{ $dossier->id }}" {{ request('dossier_attente') == $dossier->id ? 'selected' : '' }}>
                        {{ $dossier->numero_dossier }} - {{ Str::limit($dossier->affaire, 30) }}
                    </option>
                @endforeach
            </select>
            <select class="filter-select" id="filterTypeAttente" onchange="applyFilters('attente')">
                <option value="">Tous les types</option>
                <option value="lettre_designation">Lettre de désignation</option>
                <option value="mise_en_demeure">Mise en demeure</option>
                <option value="requete">Requête</option>
                <option value="jugement">Jugement</option>
                <option value="detention_pv">Détention PV</option>
                <option value="devis">Devis</option>
                <option value="facture">Facture</option>
                <option value="acte_service">Acte de service</option>
            </select>
            <a href="{{ route('documents.index') }}" class="filter-reset">Réinitialiser</a>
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
            <tr id="row-{{ $document->id }}">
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
                    <form action="{{ route('documents.valider', $document->id) }}" method="POST" style="display: inline-block;">
                        @csrf
                        <button type="submit" class="btn-valider">Valider</button>
                    </form>
                    <button type="button" class="btn-rejeter" onclick="ouvrirModalRejet({{ $document->id }})">Rejeter</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="empty-state">Aucun document en attente de validation</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="pagination">
        {{ $documents->appends(request()->query())->links() }}
    </div>
</div>

<!-- Documents validés -->
<div class="documents-container">
    <div class="section-header">
        <div class="section-title">
            <div>
                <h2>Documents validés</h2>
                <span class="section-badge">{{ $documentsValides->total() }} document(s)</span>
            </div>
        </div>
        <div class="filter-controls">
            <select class="filter-select" id="filterDossierValide" onchange="applyFilters('valide')">
                <option value="">Tous les dossiers</option>
                @foreach($dossiersList as $dossier)
                    <option value="{{ $dossier->id }}">{{ $dossier->numero_dossier }} - {{ Str::limit($dossier->affaire, 30) }}</option>
                @endforeach
            </select>
            <select class="filter-select" id="filterTypeValide" onchange="applyFilters('valide')">
                <option value="">Tous les types</option>
                <option value="lettre_designation">Lettre de désignation</option>
                <option value="mise_en_demeure">Mise en demeure</option>
                <option value="requete">Requête</option>
                <option value="jugement">Jugement</option>
                <option value="detention_pv">Détention PV</option>
                <option value="devis">Devis</option>
                <option value="facture">Facture</option>
                <option value="acte_service">Acte de service</option>
            </select>
        </div>
    </div>
    
    <table class="documents-table">
        <thead>
            <tr>
                <th>Dossier</th>
                <th>Type</th>
                <th>Description</th>
                <th>Validé par</th>
                <th>Date validation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documentsValides as $document)
            <tr>
                <td>
                    <strong>{{ $document->dossier->numero_dossier }}</strong><br>
                    <small>{{ Str::limit($document->dossier->affaire, 30) }}</small>
                </td>
                <td>{{ $document->type_label }}</td>
                <td>{{ $document->description ?? '-' }}</td>
                <td>{{ $document->valideur->name ?? '-' }}</td>
                <td>{{ $document->date_validation ? \Carbon\Carbon::parse($document->date_validation)->format('d/m/Y') : '-' }}</td>
                <td>
                    <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-view">Voir</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="empty-state">Aucun document validé</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="pagination">
        {{ $documentsValides->appends(request()->query())->links() }}
    </div>
</div>

<!-- Documents rejetés -->
<div class="documents-container">
    <div class="section-header">
        <div class="section-title">
            <div>
                <h2>Documents rejetés</h2>
                <span class="section-badge">{{ $documentsRejetes->total() }} document(s)</span>
            </div>
        </div>
        <div class="filter-controls">
            <select class="filter-select" id="filterDossierRejet" onchange="applyFilters('rejet')">
                <option value="">Tous les dossiers</option>
                @foreach($dossiersList as $dossier)
                    <option value="{{ $dossier->id }}">{{ $dossier->numero_dossier }} - {{ Str::limit($dossier->affaire, 30) }}</option>
                @endforeach
            </select>
            <select class="filter-select" id="filterTypeRejet" onchange="applyFilters('rejet')">
                <option value="">Tous les types</option>
                <option value="lettre_designation">Lettre de désignation</option>
                <option value="mise_en_demeure">Mise en demeure</option>
                <option value="requete">Requête</option>
                <option value="jugement">Jugement</option>
                <option value="detention_pv">Détention PV</option>
                <option value="devis">Devis</option>
                <option value="facture">Facture</option>
                <option value="acte_service">Acte de service</option>
            </select>
        </div>
    </div>
    
    <table class="documents-table">
        <thead>
            <tr>
                <th>Dossier</th>
                <th>Type</th>
                <th>Description</th>
                <th>Rejeté par</th>
                <th>Date rejet</th>
                <th>Motif</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documentsRejetes as $document)
            <tr>
                <td>
                    <strong>{{ $document->dossier->numero_dossier }}</strong><br>
                    <small>{{ Str::limit($document->dossier->affaire, 30) }}</small>
                </td>
                <td>{{ $document->type_label }}</td>
                <td>{{ $document->description ?? '-' }}</td>
                <td>{{ $document->rejecteur->name ?? '-' }}</td>
                <td>{{ $document->date_rejet ? \Carbon\Carbon::parse($document->date_rejet)->format('d/m/Y') : '-' }}</td>
                <td><div class="motif-rejet">{{ $document->motif_rejet ?? '-' }}</div></td>
                <td>
                    <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-view">Voir</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="empty-state">Aucun document rejeté</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="pagination">
        {{ $documentsRejetes->appends(request()->query())->links() }}
    </div>
</div>



<!-- Modal Rejet - CORRIGÉ -->
<div id="rejetModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Motif du rejet</h3>
        </div>
        <form id="rejetForm" method="POST" action="">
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
    function ouvrirModalRejet(id) {
        const form = document.getElementById('rejetForm');
        form.action = `/documents/${id}/rejeter`;
        document.getElementById('rejetModal').style.display = 'flex';
    }
    
    function fermerModal() {
        document.getElementById('rejetModal').style.display = 'none';
        document.getElementById('rejetForm').reset();
    }
    
    // Fermer en cliquant en dehors
    window.onclick = function(event) {
        const modal = document.getElementById('rejetModal');
        if (event.target === modal) {
            fermerModal();
        }
    }
    
    function applyFilters(section) {
        let params = new URLSearchParams();
        
        if(section === 'attente') {
            const dossier = document.getElementById('filterDossierAttente').value;
            const type = document.getElementById('filterTypeAttente').value;
            if(dossier) params.append('dossier_attente', dossier);
            if(type) params.append('type_attente', type);
        } else if(section === 'valide') {
            const dossier = document.getElementById('filterDossierValide').value;
            const type = document.getElementById('filterTypeValide').value;
            if(dossier) params.append('dossier_valide', dossier);
            if(type) params.append('type_valide', type);
        } else if(section === 'rejet') {
            const dossier = document.getElementById('filterDossierRejet').value;
            const type = document.getElementById('filterTypeRejet').value;
            if(dossier) params.append('dossier_rejet', dossier);
            if(type) params.append('type_rejet', type);
        }
        
        window.location.href = window.location.pathname + '?' + params.toString();
    }
</script>
@endsection