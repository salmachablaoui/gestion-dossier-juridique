@extends('layouts.app')

@section('title', 'Gestion des documents - ANP Legal System')
@section('page-title', 'Gestion des documents')

@section('content')
<style>
    .dossier-header {
        background: white;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .dossier-header h2 {
        color: #1e3a6e;
        margin-bottom: 5px;
    }
    
    .btn-back {
        background: #f1f5f9;
        color: #475569;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-back:hover {
        background: #e2e8f0;
    }
    
    .add-document-form {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
    }
    
    .add-document-form h3 {
        color: #1e3a6e;
        margin-bottom: 20px;
        font-size: 1.1rem;
    }
    
    .form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .form-group {
        flex: 1;
        min-width: 180px;
    }
    
    .form-group label {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 5px;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 23px;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
    }
    
    .documents-table {
        width: 100%;
        background: white;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    
    .documents-table th {
        background: #f8fafc;
        padding: 14px 16px;
        text-align: left;
        font-size: 0.7rem;
        font-weight: 600;
        color: #475569;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .documents-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.8rem;
        vertical-align: middle;
    }
    
    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-brouillon {
        background: #fef3c7;
        color: #92400e;
    }
    
    .badge-soumis {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .badge-valide {
        background: #d1fae5;
        color: #065f46;
    }
    
    .btn-icon {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.7rem;
        cursor: pointer;
        border: none;
        margin: 2px;
        display: inline-block;
        text-decoration: none;
    }
    
    .btn-upload {
        background: #f59e0b;
        color: white;
        cursor: pointer;
    }
    
    .btn-view {
        background: #1e3a6e;
        color: white;
    }
    
    .btn-delete {
        background: #ef4444;
        color: white;
    }
    
    .file-input {
        display: none;
    }
    
    .empty-state {
        text-align: center;
        padding: 40px;
        color: #94a3b8;
    }
    
    .action-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    
    @media (max-width: 768px) {
        .form-row {
            flex-direction: column;
        }
        
        .btn-submit {
            margin-top: 0;
            width: 100%;
            justify-content: center;
        }
        
        .documents-table {
            display: block;
            overflow-x: auto;
        }
        
        .action-group {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="dossier-header">
    <div>
        <h2><i class="fas fa-folder-open"></i> Dossier : {{ $dossier->numero_dossier }}</h2>
        <p><strong>Affaire :</strong> {{ $dossier->affaire }}</p>
        <p><strong>Avocat :</strong> {{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</p>
        <p><strong>Créé par :</strong> {{ $dossier->createur->name ?? 'N/A' }}</p>
    </div>
    <a href="{{ route('scan.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<!-- Formulaire pour ajouter un document -->
<div class="add-document-form">
    <h3><i class="fas fa-plus-circle"></i> Ajouter un document à scanner</h3>
    <form action="{{ route('scan.addDocument', $dossier->id) }}" method="POST">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Type de document *</label>
                <select name="type_document" class="form-control" required>
                    <option value="">-- Sélectionner --</option>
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
            <div class="form-group">
                <label>Description</label>
                <input type="text" name="description" class="form-control" placeholder="Description du document">
            </div>
            <div class="form-group">
                <label>Nombre de pages</label>
                <input type="number" name="nombre_pages" class="form-control" placeholder="Pages">
            </div>
        </div>
        <button type="submit" class="btn-submit">
            <i class="fas fa-plus"></i> Ajouter le document
        </button>
    </form>
</div>

<!-- Liste des documents -->
<div style="margin-bottom: 15px;">
    <h3 style="display: inline-block;"><i class="fas fa-list"></i> Documents du dossier</h3>
    <span style="float: right; font-size: 0.8rem; color: #64748b;">
        Total: {{ $dossier->documents->count() }} document(s)
    </span>
</div>

<table class="documents-table">
    <thead>
        <tr>
            <th>Type</th>
            <th>Description</th>
            <th>Pages</th>
            <th>Statut</th>
            <th>Date ajout</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($dossier->documents as $document)
        <tr>
            <td>{{ $document->type_label }}</td>
            <td>{{ $document->description ?? '-' }}</td>
            <td>{{ $document->nombre_pages ?? '-' }}</td>
            <td>
                @if($document->statut_document === 'brouillon')
                    <span class="badge badge-brouillon">
                        <i class="fas fa-pencil-alt"></i> Brouillon
                    </span>
                @elseif($document->statut_document === 'soumis')
                    <span class="badge badge-soumis">
                        <i class="fas fa-clock"></i> En attente validation
                    </span>
                @elseif($document->statut_document === 'valide')
                    <span class="badge badge-valide">
                        <i class="fas fa-check-circle"></i> Validé
                    </span>
                @endif
            </td>
            <td>{{ $document->created_at->format('d/m/Y H:i') }}</td>
            <td class="action-group">
                @if($document->statut_document === 'brouillon')
                    <form action="{{ route('scan.scanDocument', $document->id) }}" method="POST" enctype="multipart/form-data" style="display: inline-block;">
                        @csrf
                        <label class="btn-icon btn-upload" style="cursor: pointer;">
                            <i class="fas fa-upload"></i> Scanner
                            <input type="file" name="fichier" class="file-input" accept=".pdf,.jpg,.jpeg,.png" onchange="this.form.submit()">
                        </label>
                    </form>
                @else
                    <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-icon btn-view">
                        <i class="fas fa-eye"></i> Voir
                    </a>
                @endif
                
                @if($document->statut_document !== 'valide')
                <form action="{{ route('scan.deleteDocument', $document->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Supprimer ce document ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-icon btn-delete">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="empty-state">
                <i class="fas fa-folder-open" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                Aucun document pour ce dossier
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<script>
    document.querySelectorAll('.file-input').forEach(input => {
        input.addEventListener('change', function() {
            if (this.files.length > 0) {
                const form = this.closest('form');
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Upload...';
                }
                form.submit();
            }
        });
    });
</script>
@endsection