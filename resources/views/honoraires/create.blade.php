@extends('layouts.app')

@section('title', 'Nouvel honoraire - ANP Legal System')
@section('page-title', 'Nouvel honoraire')

@section('content')
<style>
    .form-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .form-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 1px solid #e2e8f0;
    }
    
    .form-header h2 {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .form-body {
        padding: 24px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #334155;
        font-size: 0.85rem;
    }
    
    .form-group label .required {
        color: #dc2626;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #1e3a6e;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }
    
    select.form-control {
        cursor: pointer;
    }
    
    textarea.form-control {
        resize: vertical;
    }
    
    .row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    
    .info-tranches {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
        border: 1px solid #e2e8f0;
    }
    
    .info-tranches h4 {
        font-size: 0.9rem;
        color: #1e3a6e;
        margin-bottom: 12px;
    }
    
    .tranche-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .tranche-item:last-child {
        border-bottom: none;
    }
    
    .tranche-montant {
        font-weight: 600;
        color: #1e3a6e;
    }
    
    .form-actions {
        padding: 16px 24px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
    }
    
    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .btn-cancel:hover {
        background: #e2e8f0;
    }
    
    @media (max-width: 640px) {
        .row {
            grid-template-columns: 1fr;
            gap: 0;
        }
        
        .form-body {
            padding: 16px;
        }
    }
</style>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-coins"></i> Nouvel honoraire - Paiement en 2 tranches égales</h2>
    </div>
    
    <form action="{{ route('honoraires.store') }}" method="POST">
        @csrf
        
        <div class="form-body">
            <div class="row">
                <div class="form-group">
                    <label>Dossier <span class="required">*</span></label>
                    <select name="dossier_id" id="dossier_id" class="form-control @error('dossier_id') is-invalid @enderror" required>
                        <option value="">Sélectionner un dossier</option>
                        @foreach($dossiers as $dossier)
                            <option value="{{ $dossier->id }}" 
                                data-avocat-id="{{ $dossier->avocat_id }}"
                                data-avocat-nom="{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : '' }}"
                                {{ (isset($selectedDossier) && $selectedDossier->id == $dossier->id) ? 'selected' : '' }}>
                                {{ $dossier->numero_dossier }} - {{ Str::limit($dossier->affaire, 50) }}
                            </option>
                        @endforeach
                    </select>
                    @error('dossier_id')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label>Avocat</label>
                    <input type="hidden" name="avocat_id" id="avocat_id">
                    <input type="text" id="avocat_nom" class="form-control" readonly style="background: #f8fafc; cursor: not-allowed;" value="">
                    @error('avocat_id')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Montant total <span class="required">*</span></label>
                    <input type="number" step="0.01" name="montant_total" id="montant_total" class="form-control @error('montant_total') is-invalid @enderror" value="{{ old('montant_total') }}" required>
                    @error('montant_total')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
            <div class="info-tranches">
                <h4><i class="fas fa-chart-line"></i> Répartition automatique en 2 tranches égales</h4>
                <div id="tranches_preview">
                    <div class="tranche-item">
                        <span><strong>1ère tranche</strong></span>
                        <span class="tranche-montant" id="tranche1_montant">0.00 DH</span>
                        <span>Échéance dans 1 mois</span>
                    </div>
                    <div class="tranche-item">
                        <span><strong>2ème tranche</strong></span>
                        <span class="tranche-montant" id="tranche2_montant">0.00 DH</span>
                        <span>Échéance dans 2 mois</span>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Date limite globale</label>
                    <input type="date" name="date_limite" class="form-control @error('date_limite') is-invalid @enderror" value="{{ old('date_limite') }}">
                    <small>Date limite pour le paiement total</small>
                    @error('date_limite')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                @error('notes')
                    <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                @enderror
            </div>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('honoraires.index') }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-save">Créer l'honoraire</button>
        </div>
    </form>
</div>

<script>
    // Éléments du DOM
    const dossierSelect = document.getElementById('dossier_id');
    const avocatIdInput = document.getElementById('avocat_id');
    const avocatNomInput = document.getElementById('avocat_nom');
    
    // Fonction pour mettre à jour l'avocat selon le dossier sélectionné
    function updateAvocat() {
        const selectedOption = dossierSelect.options[dossierSelect.selectedIndex];
        const avocatId = selectedOption ? selectedOption.dataset.avocatId : null;
        const avocatNom = selectedOption ? selectedOption.dataset.avocatNom : null;
        
        if (selectedOption && selectedOption.value && avocatId && avocatNom) {
            // Avocat trouvé
            avocatIdInput.value = avocatId;
            avocatNomInput.value = avocatNom;
        } else if (selectedOption && selectedOption.value) {
            // Pas d'avocat affecté au dossier
            avocatIdInput.value = '';
            avocatNomInput.value = '';
        } else {
            // Aucun dossier sélectionné
            avocatIdInput.value = '';
            avocatNomInput.value = '';
        }
    }
    
    // Écouteur d'événement
    dossierSelect.addEventListener('change', updateAvocat);
    
    // Initialisation au chargement
    if (dossierSelect.value) {
        updateAvocat();
    }
    
    // Gestion des tranches
    const montantTotal = document.getElementById('montant_total');
    const tranche1Montant = document.getElementById('tranche1_montant');
    const tranche2Montant = document.getElementById('tranche2_montant');
    
    function updateTranchesPreview() {
        const total = parseFloat(montantTotal.value) || 0;
        const moitie = total / 2;
        
        tranche1Montant.innerText = moitie.toFixed(2) + ' DH';
        tranche2Montant.innerText = moitie.toFixed(2) + ' DH';
    }
    
    montantTotal.addEventListener('input', updateTranchesPreview);
    updateTranchesPreview();
</script>
@endsection