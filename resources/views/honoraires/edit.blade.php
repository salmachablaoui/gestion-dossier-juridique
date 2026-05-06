@extends('layouts.app')

@section('title', 'Modifier honoraire - ANP Legal System')
@section('page-title', 'Gestion des paiements')

@section('content')
<style>
    .form-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
        max-width: 1000px;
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
    
    /* Section des tranches */
    .tranches-section {
        margin: 24px 0;
    }
    
    .tranches-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1e3a6e;
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .tranches-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    
    .tranche-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #e2e8f0;
    }
    
    .tranche-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .tranche-header h4 {
        font-size: 1rem;
        color: #1e3a6e;
        margin: 0;
    }
    
    .tranche-montant {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    .tranche-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .status-paye {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-partiel {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-impaye {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .tranche-info {
        margin: 15px 0;
        padding: 10px;
        background: white;
        border-radius: 8px;
    }
    
    .tranche-info-row {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        font-size: 0.85rem;
    }
    
    .tranche-info-label {
        color: #64748b;
    }
    
    .tranche-info-value {
        font-weight: 600;
        color: #1e293b;
    }
    
    .btn-payer {
        background: #10b981;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 15px;
    }
    
    .btn-payer:hover {
        background: #059669;
        transform: translateY(-2px);
    }
    
    .btn-payer-disabled {
        background: #e2e8f0;
        color: #94a3b8;
        cursor: not-allowed;
    }
    
    .form-actions {
        padding: 16px 24px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 20px;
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
    
    /* Modal */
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
        font-size: 1.1rem;
        color: #1e293b;
    }
    
    .modal-footer {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    
    .modal .form-group {
        margin-bottom: 15px;
    }
    
    .modal .form-group label {
        font-size: 0.8rem;
    }
    
    .modal .form-control {
        padding: 8px 12px;
    }
    
    .btn-modal-cancel {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
    }
    
    .btn-modal-save {
        background: #10b981;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
    }
    
    @media (max-width: 768px) {
        .tranches-grid {
            grid-template-columns: 1fr;
        }
        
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
        <h2><i class="fas fa-edit"></i> Gestion de l'honoraire</h2>
    </div>
    
    @if($honoraire->statut !== 'impaye')
        <div class="alert-warning" style="margin: 20px 24px 0 24px;">
            <i class="fas fa-info-circle"></i> 
            <strong>Attention :</strong> Des paiements ont déjà été effectués ({{ number_format($honoraire->montant_paye, 2) }} DH). 
            La modification du montant total recalculera automatiquement les tranches restantes.
        </div>
    @endif
    
    <!-- Récapitulatif des paiements -->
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
    
    <!-- Formulaire de modification -->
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
                    <label>Paiement</label>
                    <input type="text" class="form-control" value="2 tranches égales" disabled>
                    <small>Le paiement se fait toujours en 2 tranches égales</small>
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Date limite globale</label>
                    <input type="date" name="date_limite" class="form-control @error('date_limite') is-invalid @enderror" value="{{ old('date_limite', $honoraire->date_limite ? $honoraire->date_limite->format('Y-m-d') : '') }}">
                    @error('date_limite')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $honoraire->notes) }}</textarea>
                @error('notes')
                    <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Section de gestion des tranches -->
            <div class="tranches-section">
                <div class="tranches-title">
                    <span><i class="fas fa-chart-line"></i> Gestion des paiements par tranche</span>
                    <span style="font-size: 0.75rem; font-weight: normal; color: #64748b;">
                        Cliquez sur "Payer" pour enregistrer un paiement
                    </span>
                </div>
                
                <div class="tranches-grid">
                    <!-- 1ère Tranche -->
                    <div class="tranche-card">
                        <div class="tranche-header">
                            <h4>1ère Tranche</h4>
                            <span class="tranche-montant">{{ number_format($honoraire->montant_tranche_1, 2) }} DH</span>
                        </div>
                        <div class="tranche-info">
                            <div class="tranche-info-row">
                                <span class="tranche-info-label">Montant déjà payé :</span>
                                <span class="tranche-info-value">{{ number_format($honoraire->paye_tranche_1, 2) }} DH</span>
                            </div>
                            <div class="tranche-info-row">
                                <span class="tranche-info-label">Reste à payer :</span>
                                <span class="tranche-info-value" style="color: {{ ($honoraire->montant_tranche_1 - $honoraire->paye_tranche_1) > 0 ? '#dc2626' : '#10b981' }}">
                                    {{ number_format($honoraire->montant_tranche_1 - $honoraire->paye_tranche_1, 2) }} DH
                                </span>
                            </div>
                            <div class="tranche-info-row">
                                <span class="tranche-info-label">Statut :</span>
                                <span class="tranche-status 
                                    @if($honoraire->paye_tranche_1 >= $honoraire->montant_tranche_1) status-paye
                                    @elseif($honoraire->paye_tranche_1 > 0) status-partiel
                                    @else status-impaye
                                    @endif">
                                    @if($honoraire->paye_tranche_1 >= $honoraire->montant_tranche_1) Payé
                                    @elseif($honoraire->paye_tranche_1 > 0) Partiel
                                    @else Impayé
                                    @endif
                                </span>
                            </div>
                        </div>
                        @php
                            $resteTranche1 = $honoraire->montant_tranche_1 - $honoraire->paye_tranche_1;
                        @endphp
                        @if($resteTranche1 > 0)
                            <button type="button" class="btn-payer" onclick="openPayerModal('tranche1', {{ $honoraire->id }}, {{ $resteTranche1 }})">
                                <i class="fas fa-money-bill-wave"></i> Payer cette tranche
                            </button>
                        @else
                            <button type="button" class="btn-payer btn-payer-disabled" disabled>
                                <i class="fas fa-check-circle"></i> Tranche soldée
                            </button>
                        @endif
                    </div>
                    
                    <!-- 2ème Tranche -->
                    <div class="tranche-card">
                        <div class="tranche-header">
                            <h4>2ème Tranche</h4>
                            <span class="tranche-montant">{{ number_format($honoraire->montant_tranche_2, 2) }} DH</span>
                        </div>
                        <div class="tranche-info">
                            <div class="tranche-info-row">
                                <span class="tranche-info-label">Montant déjà payé :</span>
                                <span class="tranche-info-value">{{ number_format($honoraire->paye_tranche_2, 2) }} DH</span>
                            </div>
                            <div class="tranche-info-row">
                                <span class="tranche-info-label">Reste à payer :</span>
                                <span class="tranche-info-value" style="color: {{ ($honoraire->montant_tranche_2 - $honoraire->paye_tranche_2) > 0 ? '#dc2626' : '#10b981' }}">
                                    {{ number_format($honoraire->montant_tranche_2 - $honoraire->paye_tranche_2, 2) }} DH
                                </span>
                            </div>
                            <div class="tranche-info-row">
                                <span class="tranche-info-label">Statut :</span>
                                <span class="tranche-status 
                                    @if($honoraire->paye_tranche_2 >= $honoraire->montant_tranche_2) status-paye
                                    @elseif($honoraire->paye_tranche_2 > 0) status-partiel
                                    @else status-impaye
                                    @endif">
                                    @if($honoraire->paye_tranche_2 >= $honoraire->montant_tranche_2) Payé
                                    @elseif($honoraire->paye_tranche_2 > 0) Partiel
                                    @else Impayé
                                    @endif
                                </span>
                            </div>
                        </div>
                        @php
                            $resteTranche2 = $honoraire->montant_tranche_2 - $honoraire->paye_tranche_2;
                        @endphp
                        @if($resteTranche2 > 0)
                            <button type="button" class="btn-payer" onclick="openPayerModal('tranche2', {{ $honoraire->id }}, {{ $resteTranche2 }})">
                                <i class="fas fa-money-bill-wave"></i> Payer cette tranche
                            </button>
                        @else
                            <button type="button" class="btn-payer btn-payer-disabled" disabled>
                                <i class="fas fa-check-circle"></i> Tranche soldée
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('honoraires.index') }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-save">Mettre à jour l'honoraire</button>
        </div>
    </form>
</div>

<!-- Modal Paiement -->
<div id="payerModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle"><i class="fas fa-money-bill-wave"></i> Enregistrer un paiement</h3>
        </div>
        <form id="payerForm" method="POST">
            @csrf
            <div class="form-group">
                <label>Montant à payer <span class="required">*</span></label>
                <input type="number" step="0.01" name="montant" id="montant" class="form-control" required>
                <small>Montant maximum: <span id="montantMax"></span> DH</small>
            </div>
            <div class="form-group">
                <label>Date de paiement <span class="required">*</span></label>
                <input type="date" name="date_paiement" id="date_paiement" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label>Mode de paiement</label>
                <select name="mode_paiement" class="form-control">
                    <option value="">Sélectionner</option>
                    <option value="especes">Espèces</option>
                    <option value="cheque">Chèque</option>
                    <option value="virement">Virement bancaire</option>
                    <option value="carte">Carte bancaire</option>
                </select>
            </div>
            <div class="form-group">
                <label>Référence</label>
                <input type="text" name="reference" class="form-control" placeholder="N° chèque / Réf virement">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal()">Annuler</button>
                <button type="submit" class="btn-modal-save">Valider le paiement</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentHonoraireId = {{ $honoraire->id }};
    let currentTranche = null;
    
    function openPayerModal(tranche, honoraireId, reste) {
        currentTranche = tranche;
        currentHonoraireId = honoraireId;
        
        const modal = document.getElementById('payerModal');
        const form = document.getElementById('payerForm');
        const montantInput = document.getElementById('montant');
        const montantMaxSpan = document.getElementById('montantMax');
        const modalTitle = document.getElementById('modalTitle');
        
        if (tranche === 'tranche1') {
            form.action = `/honoraires/${honoraireId}/payer-tranche-1`;
            modalTitle.innerHTML = '<i class="fas fa-money-bill-wave"></i> Payer la 1ère tranche';
        } else {
            form.action = `/honoraires/${honoraireId}/payer-tranche-2`;
            modalTitle.innerHTML = '<i class="fas fa-money-bill-wave"></i> Payer la 2ème tranche';
        }
        
        montantInput.value = reste;
        montantInput.max = reste;
        montantMaxSpan.innerText = reste.toFixed(2);
        
        modal.style.display = 'flex';
    }
    
    // Soumission AJAX
    document.getElementById('payerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const montant = parseFloat(document.getElementById('montant').value);
        const montantMax = parseFloat(document.getElementById('montant').max);
        
        if (montant > montantMax) {
            alert('Le montant saisi dépasse le montant restant');
            return;
        }
        
        if (montant <= 0) {
            alert('Veuillez saisir un montant valide');
            return;
        }
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement...';
        
        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('success', data.message);
                closeModal();
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showNotification('error', data.message);
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showNotification('error', 'Erreur lors du paiement');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });
    
    function showNotification(type, message) {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            <span>${message}</span>
        `;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 20px;
            background: ${type === 'success' ? '#10b981' : '#ef4444'};
            color: white;
            border-radius: 8px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
    
    function closeModal() {
        document.getElementById('payerModal').style.display = 'none';
    }
    
    // Mise à jour des tranches en fonction du montant total
    const montantTotal = document.getElementById('montant_total');
    
    function updateMontant() {
        const total = parseFloat(montantTotal?.value) || 0;
        const moitie = total / 2;
        
        // Mettre à jour l'affichage des tranches
        const tranche1Montant = document.querySelector('.tranche-card:first-child .tranche-montant');
        const tranche2Montant = document.querySelector('.tranche-card:last-child .tranche-montant');
        
        if (tranche1Montant) tranche1Montant.innerText = moitie.toFixed(2) + ' DH';
        if (tranche2Montant) tranche2Montant.innerText = moitie.toFixed(2) + ' DH';
    }
    
    if (montantTotal) {
        montantTotal.addEventListener('input', updateMontant);
    }
    
    window.onclick = function(event) {
        if (event.target === document.getElementById('payerModal')) {
            closeModal();
        }
    }
    
    // Animation CSS
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    `;
    document.head.appendChild(style);
</script>
@endsection