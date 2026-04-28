@extends('layouts.app')

@section('title', 'Modifier honoraire - ANP Legal System')
@section('page-title', 'Modifier l\'honoraire')

@section('content')
<style>
    .form-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
        max-width: 900px;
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
    
    .form-control[disabled] {
        background: #f1f5f9;
        cursor: not-allowed;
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
    
    .alert-warning {
        background: #fef3c7;
        border: 1px solid #fde68a;
        color: #92400e;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .alert-info {
        background: #dbeafe;
        border: 1px solid #bfdbfe;
        color: #1e40af;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .recap-paiement {
        background: #f1f5f9;
        border-radius: 12px;
        padding: 16px;
        margin: 20px 0;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        text-align: center;
    }
    
    .recap-item {
        text-align: center;
    }
    
    .recap-label {
        font-size: 0.7rem;
        color: #64748b;
        text-transform: uppercase;
    }
    
    .recap-value {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    .recap-value.paye {
        color: #10b981;
    }
    
    .recap-value.reste {
        color: #dc2626;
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
        
        .recap-paiement {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        
        .form-body {
            padding: 16px;
        }
    }
</style>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-edit"></i> Modifier l'honoraire</h2>
    </div>
    
    @if($honoraire->statut !== 'impaye')
        <div class="alert-warning" style="margin: 20px 24px 0 24px;">
            <i class="fas fa-info-circle"></i> 
            <strong>Attention :</strong> Des paiements ont déjà été effectués ({{ number_format($honoraire->montant_paye, 2) }} DH). 
            La modification du montant total ou du nombre de tranches recalculera automatiquement les tranches restantes.
        </div>
    @endif
    
    <div class="recap-paiement" style="margin: 20px 24px;">
        <div class="recap-item">
            <div class="recap-label">Montant total</div>
            <div class="recap-value">{{ number_format($honoraire->montant_total, 2) }} DH</div>
        </div>
        <div class="recap-item">
            <div class="recap-label">Déjà payé</div>
            <div class="recap-value paye">{{ number_format($honoraire->montant_paye, 2) }} DH</div>
        </div>
        <div class="recap-item">
            <div class="recap-label">Reste à payer</div>
            <div class="recap-value reste">{{ number_format($honoraire->reste_a_payer, 2) }} DH</div>
        </div>
    </div>
    
    <form action="{{ route('honoraires.update', $honoraire->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-body">
            <div class="row">
                <div class="form-group">
                    <label>Dossier <span class="required">*</span></label>
                    <select name="dossier_id" class="form-control @error('dossier_id') is-invalid @enderror" required>
                        <option value="">Sélectionner un dossier</option>
                        @foreach($dossiers as $dossier)
                            <option value="{{ $dossier->id }}" {{ old('dossier_id', $honoraire->dossier_id) == $dossier->id ? 'selected' : '' }}>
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
                    <select name="avocat_id" class="form-control @error('avocat_id') is-invalid @enderror">
                        <option value="">Sélectionner un avocat</option>
                        @foreach($avocats as $avocat)
                            <option value="{{ $avocat->id }}" {{ old('avocat_id', $honoraire->avocat_id) == $avocat->id ? 'selected' : '' }}>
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
                    <input type="number" step="0.01" name="montant_total" id="montant_total" class="form-control @error('montant_total') is-invalid @enderror" value="{{ old('montant_total', $honoraire->montant_total) }}" required>
                    @error('montant_total')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label>Type de paiement</label>
                    <input type="text" class="form-control" value="{{ $honoraire->type_paiement === 'unique' ? 'Paiement unique' : 'Paiement par tranches' }}" disabled>
                    <small>Le type de paiement ne peut pas être modifié</small>
                </div>
            </div>
            
            @if($honoraire->type_paiement === 'tranches')
            <div class="row">
                <div class="form-group">
                    <label>Nombre de tranches</label>
                    <input type="number" name="nombre_tranches" id="nombre_tranches" class="form-control" min="1" max="24" value="{{ old('nombre_tranches', $honoraire->nombre_tranches) }}">
                    <small>Modification possible - les tranches seront recalculées</small>
                    @error('nombre_tranches')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label>Date limite</label>
                    <input type="date" name="date_limite" class="form-control @error('date_limite') is-invalid @enderror" value="{{ old('date_limite', $honoraire->date_limite ? $honoraire->date_limite->format('Y-m-d') : '') }}">
                    @error('date_limite')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            @else
            <div class="row">
                <div class="form-group">
                    <label>Date limite</label>
                    <input type="date" name="date_limite" class="form-control @error('date_limite') is-invalid @enderror" value="{{ old('date_limite', $honoraire->date_limite ? $honoraire->date_limite->format('Y-m-d') : '') }}">
                    @error('date_limite')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            @endif
            
            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $honoraire->notes) }}</textarea>
                @error('notes')
                    <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                @enderror
            </div>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('honoraires.index') }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-save">Mettre à jour</button>
        </div>
    </form>
</div>

<script>
    const montantTotal = document.getElementById('montant_total');
    const nbTranches = document.getElementById('nombre_tranches');
    
    function updatePaiementRecap() {
        const total = parseFloat(montantTotal?.value) || 0;
        const tranches = parseInt(nbTranches?.value) || 1;
        
        if (tranches > 0 && total > 0) {
            const montantParTranche = total / tranches;
            console.log(`Nouveau montant par tranche: ${montantParTranche.toFixed(2)} DH`);
        }
    }
    
    if (montantTotal) {
        montantTotal.addEventListener('input', updatePaiementRecap);
    }
    if (nbTranches) {
        nbTranches.addEventListener('input', updatePaiementRecap);
    }
</script>
@endsection