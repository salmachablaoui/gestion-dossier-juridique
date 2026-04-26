@extends('layouts.app')

@section('title', 'Détails avocat - ANP Legal System')
@section('page-title', 'Détails de l\'avocat')

@section('content')
<div class="container" style="max-width: 800px; margin: 0 auto;">
    <div class="card" style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div class="card-header" style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px;">
            <div class="avatar" style="width: 80px; height: 80px; background: linear-gradient(135deg, #1e3a6e, #2952a3); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: 600;">
                {{ substr($avocat->prenom, 0, 1) }}{{ substr($avocat->nom, 0, 1) }}
            </div>
            <div>
                <h1 style="font-size: 1.5rem; color: #1e293b;">{{ $avocat->prenom }} {{ $avocat->nom }}</h1>
                <span class="statut-badge statut-{{ $avocat->statut }}" style="display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; margin-top: 8px;">
                    {{ $avocat->statut === 'actif' ? 'Actif' : 'Inactif' }}
                </span>
            </div>
        </div>
        
        <div class="info-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Email</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $avocat->email }}</p>
            </div>
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Téléphone</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $avocat->telephone ?? 'Non renseigné' }}</p>
            </div>
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Spécialité</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $avocat->specialite ?? 'Non renseignée' }}</p>
            </div>
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Numéro de barreau</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $avocat->numero_barreau ?? 'Non renseigné' }}</p>
            </div>
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Ville</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $avocat->ville ?? 'Non renseignée' }}</p>
            </div>
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Honoraire de base</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $avocat->honoraire_base ? number_format($avocat->honoraire_base, 2) . ' DH' : 'Non défini' }}</p>
            </div>
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Date de création</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $avocat->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Dernière modification</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $avocat->updated_at->format('d/m/Y H:i') }}</p>
            </div>
            @if($avocat->adresse)
            <div class="info-field" style="grid-column: span 2;">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Adresse</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $avocat->adresse }}</p>
            </div>
            @endif
            @if($avocat->notes)
            <div class="info-field" style="grid-column: span 2;">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Notes</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $avocat->notes }}</p>
            </div>
            @endif
        </div>
        
        <div class="actions" style="margin-top: 30px; display: flex; gap: 15px; justify-content: flex-end;">
            <button class="btn-edit" onclick="openEditModal({{ $avocat->id }})" style="background: #e2e8f0; color: #475569; padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer;">Modifier</button>
            <a href="{{ route('admin.avocats.index') }}" class="btn-cancel" style="background: #f1f5f9; color: #475569; padding: 10px 20px; border-radius: 8px; text-decoration: none;">Retour</a>
        </div>
    </div>
</div>

<!-- MODAL MODIFICATION (réutilisé depuis l'index) -->
<div id="editModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="editModalTitle">Modifier l'avocat</h3>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="avocat_id" id="editAvocatId">
            
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="nom" id="edit_nom" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Prénom *</label>
                <input type="text" name="prenom" id="edit_prenom" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" id="edit_email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="telephone" id="edit_telephone" class="form-control">
            </div>
            
            <div class="form-group">
                <label>Spécialité</label>
                <input type="text" name="specialite" id="edit_specialite" class="form-control">
            </div>
            
            <div class="form-group">
                <label>Numéro de barreau</label>
                <input type="text" name="numero_barreau" id="edit_numero_barreau" class="form-control">
            </div>
            
            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="ville" id="edit_ville" class="form-control">
            </div>
            
            <div class="form-group">
                <label>Statut</label>
                <select name="statut" id="edit_statut" class="form-control">
                    <option value="actif">Actif</option>
                    <option value="inactif">Inactif</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Honoraire de base (DH)</label>
                <input type="number" step="0.01" name="honoraire_base" id="edit_honoraire_base" class="form-control">
            </div>
            
            <div class="form-group">
                <label>Adresse</label>
                <textarea name="adresse" id="edit_adresse" rows="2" class="form-control"></textarea>
            </div>
            
            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" id="edit_notes" rows="2" class="form-control"></textarea>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Annuler</button>
                <button type="submit" class="btn-save">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<style>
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
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
    }
    
    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .modal-header h3 {
        font-size: 1.2rem;
        color: #1e293b;
    }
    
    .modal-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #94a3b8;
    }
    
    .form-group {
        padding: 12px 24px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        color: #334155;
        font-size: 0.85rem;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #1e3a6e;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }
    
    textarea.form-control {
        resize: vertical;
    }
    
    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
    
    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
    }
    
    .statut-actif {
        background: #d1fae5;
        color: #065f46;
    }
    
    .statut-inactif {
        background: #fee2e2;
        color: #991b1b;
    }
</style>

<script>
    function openEditModal(id) {
        fetch(`/admin/avocats/${id}/edit`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            const a = data.avocat;
            document.getElementById('editModalTitle').innerText = 'Modifier ' + a.prenom + ' ' + a.nom;
            document.getElementById('editForm').action = `/admin/avocats/${id}`;
            document.getElementById('editAvocatId').value = id;
            document.getElementById('edit_nom').value = a.nom;
            document.getElementById('edit_prenom').value = a.prenom;
            document.getElementById('edit_email').value = a.email;
            document.getElementById('edit_telephone').value = a.telephone || '';
            document.getElementById('edit_specialite').value = a.specialite || '';
            document.getElementById('edit_numero_barreau').value = a.numero_barreau || '';
            document.getElementById('edit_ville').value = a.ville || '';
            document.getElementById('edit_adresse').value = a.adresse || '';
            document.getElementById('edit_honoraire_base').value = a.honoraire_base || '';
            document.getElementById('edit_notes').value = a.notes || '';
            document.getElementById('edit_statut').value = a.statut;
            document.getElementById('editModal').style.display = 'flex';
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement des données');
        });
    }
    
    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }
    
    window.onclick = function(event) {
        const modal = document.getElementById('editModal');
        if (event.target === modal) {
            closeEditModal();
        }
    }
</script>
@endsection