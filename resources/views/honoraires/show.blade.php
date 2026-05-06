@extends('layouts.app')

@section('title', 'Détails honoraire - ANP Legal System')
@section('page-title', 'Détails de l\'honoraire')

@section('content')
<style>
    .details-container {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .details-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
    }
    
    .details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .details-header h1 {
        font-size: 1.3rem;
        color: #1e293b;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    
    .info-field {
        margin-bottom: 16px;
    }
    
    .info-field label {
        display: block;
        font-size: 0.7rem;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    
    .info-field p {
        font-size: 0.9rem;
        color: #1e293b;
        font-weight: 500;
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
    
    .btn-edit {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-left: 10px;
    }
    
    .progress-large {
        background: #e2e8f0;
        border-radius: 20px;
        height: 20px;
        overflow: hidden;
        margin-top: 10px;
    }
    
    .progress-large-fill {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 20px;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 10px;
        color: white;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .statut-badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .statut-paye {
        background: #d1fae5;
        color: #065f46;
    }
    
    .statut-partiel {
        background: #fef3c7;
        color: #92400e;
    }
    
    .statut-impaye {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .tranches-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
    }
    
    .tranche-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .tranche-item:last-child {
        border-bottom: none;
    }
    
    .tranche-status {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.65rem;
    }
    
    .btn-payer {
        background: #10b981;
        color: white;
        border: none;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 0.7rem;
        cursor: pointer;
        margin-left: 10px;
    }
    
    .btn-payer:hover {
        background: #059669;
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
        padding: 20px;
    }
    
    .modal-header {
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .modal-footer {
        margin-top: 15px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        font-size: 0.8rem;
    }
    
    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }
    
    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 6px 15px;
        border-radius: 6px;
        cursor: pointer;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 6px 15px;
        border-radius: 6px;
        cursor: pointer;
    }
</style>

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1><i class="fas fa-coins"></i> Honoraire - Dossier {{ $honoraire->dossier->numero_dossier }}</h1>
            <div>
                <a href="{{ route('honoraires.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <a href="{{ route('honoraires.edit', $honoraire->id) }}" class="btn-edit">
                    <i class="fas fa-edit"></i> Modifier
                </a>
            </div>
        </div>
        
        <div class="info-grid">
            <div class="info-field">
                <label>Dossier</label>
                <p>{{ $honoraire->dossier->numero_dossier }} - {{ $honoraire->dossier->affaire }}</p>
            </div>
            <div class="info-field">
                <label>Avocat</label>
                <p>{{ $honoraire->avocat ? $honoraire->avocat->prenom . ' ' . $honoraire->avocat->nom : 'Non affecté' }}</p>
            </div>
            <div class="info-field">
                <label>Type de paiement</label>
                <p>2 tranches égales</p>
            </div>
            <div class="info-field">
                <label>Montant total</label>
                <p><strong>{{ number_format($honoraire->montant_total, 2) }} DH</strong></p>
            </div>
            <div class="info-field">
                <label>Montant payé</label>
                <p style="color: #10b981;"><strong>{{ number_format($honoraire->montant_paye, 2) }} DH</strong></p>
            </div>
            <div class="info-field">
                <label>Reste à payer</label>
                <p style="color: #dc2626;"><strong>{{ number_format($honoraire->reste_a_payer, 2) }} DH</strong></p>
            </div>
            <div class="info-field">
                <label>Statut</label>
                <p>
                    <span class="statut-badge statut-{{ $honoraire->statut }}">
                        @if($honoraire->statut === 'paye') Payé
                        @elseif($honoraire->statut === 'partiel') Paiement partiel
                        @else Impayé
                        @endif
                    </span>
                </p>
            </div>
            @if($honoraire->date_limite)
            <div class="info-field">
                <label>Date limite</label>
                <p>{{ $honoraire->date_limite->format('d/m/Y') }}</p>
            </div>
            @endif
        </div>
        
        <div style="margin-top: 24px;">
            <label style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Avancement du paiement</label>
            <div class="progress-large">
                <div class="progress-large-fill" style="width: {{ $honoraire->pourcentage_paye }}%;">
                    {{ $honoraire->pourcentage_paye }}%
                </div>
            </div>
        </div>
        
        <div style="margin-top: 24px;">
            <label style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Détail des 2 tranches</label>
            <div class="tranches-card">
                <div class="tranche-item">
                    <span><strong>1ère tranche</strong></span>
                    <span>{{ number_format($honoraire->montant_tranche_1, 2) }} DH</span>
                    <span>
                        Payé: {{ number_format($honoraire->paye_tranche_1, 2) }} DH
                        <span class="tranche-status 
                            @if($honoraire->paye_tranche_1 >= $honoraire->montant_tranche_1) tranche-paye
                            @elseif($honoraire->paye_tranche_1 > 0) tranche-partiel
                            @else tranche-impaye
                            @endif">
                            @if($honoraire->paye_tranche_1 >= $honoraire->montant_tranche_1) Payé
                            @elseif($honoraire->paye_tranche_1 > 0) Partiel
                            @else Impayé
                            @endif
                        </span>
                    </span>
                    @if($honoraire->paye_tranche_1 < $honoraire->montant_tranche_1)
                        <button class="btn-payer" onclick="openPayerModal('tranche1', {{ $honoraire->id }}, {{ $honoraire->montant_tranche_1 - $honoraire->paye_tranche_1 }})">
                            Payer
                        </button>
                    @endif
                </div>
                <div class="tranche-item">
                    <span><strong>2ème tranche</strong></span>
                    <span>{{ number_format($honoraire->montant_tranche_2, 2) }} DH</span>
                    <span>
                        Payé: {{ number_format($honoraire->paye_tranche_2, 2) }} DH
                        <span class="tranche-status 
                            @if($honoraire->paye_tranche_2 >= $honoraire->montant_tranche_2) tranche-paye
                            @elseif($honoraire->paye_tranche_2 > 0) tranche-partiel
                            @else tranche-impaye
                            @endif">
                            @if($honoraire->paye_tranche_2 >= $honoraire->montant_tranche_2) Payé
                            @elseif($honoraire->paye_tranche_2 > 0) Partiel
                            @else Impayé
                            @endif
                        </span>
                    </span>
                    @if($honoraire->paye_tranche_2 < $honoraire->montant_tranche_2)
                        <button class="btn-payer" onclick="openPayerModal('tranche2', {{ $honoraire->id }}, {{ $honoraire->montant_tranche_2 - $honoraire->paye_tranche_2 }})">
                            Payer
                        </button>
                    @endif
                </div>
            </div>
        </div>
        
        @if($honoraire->notes)
        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
            <label style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Notes</label>
            <p style="margin-top: 8px; color: #64748b;">{{ $honoraire->notes }}</p>
        </div>
        @endif
    </div>
    
    <div class="details-card">
        <div class="info-grid">
            <div class="info-field">
                <label>Date de création</label>
                <p>{{ $honoraire->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="info-field">
                <label>Dernière modification</label>
                <p>{{ $honoraire->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Paiement -->
<div id="payerModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-money-bill-wave"></i> Enregistrer un paiement</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <form id="payerForm" method="POST">
            @csrf
            <input type="hidden" name="tranche" id="trancheType">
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
                <button type="button" class="btn-cancel" onclick="closeModal()">Annuler</button>
                <button type="submit" class="btn-save">Valider le paiement</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentHonoraireId = null;
    let currentTranche = null;
    
   function openPayerModal(tranche, honoraireId, reste) {
    currentTranche = tranche;
    currentHonoraireId = honoraireId;
    
    const modal = document.getElementById('payerModal');
    const form = document.getElementById('payerForm');
    const montantInput = document.getElementById('montant');
    const montantMaxSpan = document.getElementById('montantMax');
    
    // Changer l'action du formulaire selon la tranche
    if (tranche === 'tranche1') {
        form.action = `/honoraires/${honoraireId}/payer-tranche-1`;
        modal.querySelector('.modal-header h3').innerHTML = '<i class="fas fa-money-bill-wave"></i> Payer la 1ère tranche';
    } else {
        form.action = `/honoraires/${honoraireId}/payer-tranche-2`;
        modal.querySelector('.modal-header h3').innerHTML = '<i class="fas fa-money-bill-wave"></i> Payer la 2ème tranche';
    }
    
    montantInput.value = reste;
    montantInput.max = reste;
    montantMaxSpan.innerText = reste.toFixed(2);
    
    modal.style.display = 'flex';
}
    
    // Soumission du formulaire en AJAX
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
                // Afficher un message de succès
                showNotification('success', data.message || 'Paiement enregistré avec succès');
                // Fermer le modal
                closeModal();
                // Recharger la page après 1 seconde
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showNotification('error', data.message || 'Erreur lors du paiement');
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
        // Créer une notification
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
    
    window.onclick = function(event) {
        if (event.target === document.getElementById('payerModal')) {
            closeModal();
        }
    }
</script>
@endsection