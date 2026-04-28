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
        padding: 8px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .tranche-item:last-child {
        border-bottom: none;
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
        <h2><i class="fas fa-coins"></i> Nouvel honoraire</h2>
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
                            <option value="{{ $dossier->id }}" {{ (isset($selectedDossier) && $selectedDossier->id == $dossier->id) ? 'selected' : '' }}>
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
                    <select name="avocat_id" id="avocat_id" class="form-control @error('avocat_id') is-invalid @enderror">
                        <option value="">Sélectionner un avocat</option>
                        @foreach($avocats as $avocat)
                            <option value="{{ $avocat->id }}">
                                {{ $avocat->prenom }} {{ $avocat->nom }} - {{ $avocat->specialite ?? 'Généraliste' }}
                            </option>
                        @endforeach
                    </select>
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
                
                <div class="form-group">
                    <label>Type de paiement <span class="required">*</span></label>
                    <select name="type_paiement" id="type_paiement" class="form-control @error('type_paiement') is-invalid @enderror" required>
                        <option value="unique">Paiement unique</option>
                        <option value="tranches">Paiement par tranches</option>
                    </select>
                    @error('type_paiement')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
            <div id="tranches_section" style="display: none;">
                <div class="row">
                    <div class="form-group">
                        <label>Nombre de tranches <span class="required">*</span></label>
                        <input type="number" name="nombre_tranches" id="nombre_tranches" class="form-control" min="1" max="12" value="2">
                        @error('nombre_tranches')
                            <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                
                <div id="tranches_preview" class="info-tranches">
                    <h4><i class="fas fa-chart-line"></i> Aperçu des tranches</h4>
                    <div id="tranches_list"></div>
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Date limite</label>
                    <input type="date" name="date_limite" class="form-control @error('date_limite') is-invalid @enderror" value="{{ old('date_limite') }}">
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
    const montantTotal = document.getElementById('montant_total');
    const typePaiement = document.getElementById('type_paiement');
    const nombreTranches = document.getElementById('nombre_tranches');
    const tranchesSection = document.getElementById('tranches_section');
    const tranchesList = document.getElementById('tranches_list');
    
    function updateTranchesPreview() {
        const total = parseFloat(montantTotal.value) || 0;
        const nbTranches = parseInt(nombreTranches.value) || 1;
        
        if (total > 0 && nbTranches > 0) {
            const montantParTranche = total / nbTranches;
            let html = '';
            for (let i = 1; i <= nbTranches; i++) {
                html += `
                    <div class="tranche-item">
                        <span><strong>Tranche ${i}</strong></span>
                        <span>${montantParTranche.toFixed(2)} DH</span>
                        <span>Échéance: ${getEcheanceDate(i)}</span>
                    </div>
                `;
            }
            tranchesList.innerHTML = html;
        } else {
            tranchesList.innerHTML = '<p style="color: #94a3b8;">Veuillez saisir un montant total</p>';
        }
    }
    
    function getEcheanceDate(numeroTranche) {
        const date = new Date();
        date.setMonth(date.getMonth() + numeroTranche);
        return date.toLocaleDateString('fr-FR');
    }
    
    typePaiement.addEventListener('change', function() {
        if (this.value === 'tranches') {
            tranchesSection.style.display = 'block';
            updateTranchesPreview();
        } else {
            tranchesSection.style.display = 'none';
        }
    });
    
    montantTotal.addEventListener('input', updateTranchesPreview);
    nombreTranches.addEventListener('input', updateTranchesPreview);
    
    // Initialisation
    if (typePaiement.value === 'tranches') {
        tranchesSection.style.display = 'block';
        updateTranchesPreview();
    }
</script>
@endsection