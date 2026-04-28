@extends('layouts.app')

@section('title', 'Détails honoraire - ANP Legal System')
@section('page-title', 'Détails de l\'honoraire')

@section('content')
<style>
    .details-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .details-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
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
    
    .tranches-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 16px;
    }
    
    .tranches-table th {
        text-align: left;
        padding: 12px 16px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .tranches-table td {
        padding: 12px 16px;
        color: #334155;
        font-size: 0.8rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .tranches-table tr:hover {
        background: #f8fafc;
    }
    
    .btn-payer, .btn-modifier-paiement {
        background: #10b981;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.7rem;
        cursor: pointer;
        margin: 2px;
    }
    
    .btn-modifier-paiement {
        background: #3b82f6;
    }
    
    .btn-payer:hover {
        background: #059669;
    }
    
    .btn-modifier-paiement:hover {
        background: #2563eb;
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
        font-size: 1.1rem;
        color: #1e293b;
    }
    
    .modal-close {
        background: none;
        border: none;
        font-size: 1.3rem;
        cursor: pointer;
    }
    
    .form-group {
        padding: 12px 24px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        font-size: 0.8rem;
        color: #334155;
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
    
    select.form-control {
        cursor: pointer;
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
    
    .btn-valider {
        background: #10b981;
        color: white;
    }
    
    .payment-info {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        padding: 8px 12px;
        margin-top: 8px;
        font-size: 0.75rem;
    }
    
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .tranches-table {
            display: block;
            overflow-x: auto;
        }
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
                <p>{{ $honoraire->type_paiement === 'unique' ? 'Paiement unique' : 'Paiement par tranches' }}</p>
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
                        {{ $honoraire->getStatutLabelAttribute() }}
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
        
        @if($honoraire->notes)
        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
            <label style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Notes</label>
            <p style="margin-top: 8px; color: #64748b;">{{ $honoraire->notes }}</p>
        </div>
        @endif
    </div>
    
    @if($honoraire->type_paiement === 'tranches')
    <div class="details-card">
        <h3 style="margin-bottom: 16px;"><i class="fas fa-chart-line"></i> Échéancier des paiements</h3>
        <table class="tranches-table">
            <thead>
                <tr>
                    <th>Tranche</th>
                    <th>Montant</th>
                    <th>Date d'échéance</th>
                    <th>Payé</th>
                    <th>Reste</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($honoraire->tranches as $tranche)
                @php
                    $reste = $tranche->montant - $tranche->montant_paye;
                    $classeReste = $reste > 0 ? 'reste' : '';
                @endphp
                <tr>
                    <td>Tranche {{ $tranche->numero_tranche }}</td>
                    <td>{{ number_format($tranche->montant, 2) }} DH</td>
                    <td>{{ $tranche->date_echeance->format('d/m/Y') }}</td>
                    <td>{{ number_format($tranche->montant_paye, 2) }} DH</td>
                    <td>
                        @if($reste > 0)
                            <span style="color: #dc2626;">{{ number_format($reste, 2) }} DH</span>
                        @else
                            <span style="color: #10b981;">0.00 DH</span>
                        @endif
                     </td>
                    <td>
                        <span class="statut-badge statut-{{ $tranche->statut }}">
                            {{ $tranche->getStatutLabelAttribute() }}
                        </span>
                     </td>
                    <td>
                        @if($tranche->statut !== 'paye')
                            <button class="btn-payer" onclick="openPayerModal({{ $tranche->id }}, {{ $reste }})">
                                <i class="fas fa-money-bill-wave"></i> Payer
                            </button>
                        @else
                            <button class="btn-modifier-paiement" onclick="openModifierPaiementModal({{ $tranche->id }})">
                                <i class="fas fa-edit"></i> Modifier
                            </button>
                        @endif
                     </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

<!-- Modal Paiement -->
<div id="payerModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-money-bill-wave"></i> Enregistrer un paiement</h3>
            <button class="modal-close" onclick="closeModal('payerModal')">&times;</button>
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
                <label>Référence (chèque, virement)</label>
                <input type="text" name="reference" class="form-control" placeholder="N° chèque / Réf virement">
            </div>
            <div class="form-group">
                <label>Commentaire</label>
                <textarea name="commentaire" rows="2" class="form-control" placeholder="Observations..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('payerModal')">Annuler</button>
                <button type="submit" class="btn-save btn-valider">Valider le paiement</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Modification Paiement -->
<div id="modifierPaiementModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Modifier le paiement</h3>
            <button class="modal-close" onclick="closeModal('modifierPaiementModal')">&times;</button>
        </div>
        <form id="modifierPaiementForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Montant payé</label>
                <input type="number" step="0.01" name="montant" id="edit_montant" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Date de paiement</label>
                <input type="date" name="date_paiement" id="edit_date_paiement" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Mode de paiement</label>
                <select name="mode_paiement" id="edit_mode_paiement" class="form-control">
                    <option value="">Sélectionner</option>
                    <option value="especes">Espèces</option>
                    <option value="cheque">Chèque</option>
                    <option value="virement">Virement bancaire</option>
                    <option value="carte">Carte bancaire</option>
                </select>
            </div>
            <div class="form-group">
                <label>Référence</label>
                <input type="text" name="reference" id="edit_reference" class="form-control">
            </div>
            <div class="form-group">
                <label>Commentaire</label>
                <textarea name="commentaire" id="edit_commentaire" rows="2" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>Statut</label>
                <select name="statut" id="edit_statut" class="form-control" required>
                    <option value="impaye">Impayé</option>
                    <option value="partiel">Paiement partiel</option>
                    <option value="paye">Payé</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modifierPaiementModal')">Annuler</button>
                <button type="submit" class="btn-save">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentTrancheId = null;
    let montantRestant = 0;
    
    function openPayerModal(trancheId, reste) {
        currentTrancheId = trancheId;
        montantRestant = reste;
        document.getElementById('payerForm').action = `/honoraires/tranches/${trancheId}/payer`;
        document.getElementById('montant').value = reste;
        document.getElementById('montant').max = reste;
        document.getElementById('montantMax').innerText = reste.toFixed(2);
        document.getElementById('payerModal').style.display = 'flex';
    }
    
    function openModifierPaiementModal(trancheId) {
        fetch(`/honoraires/tranches/${trancheId}/data`)
            .then(response => response.json())
            .then(data => {
                const t = data.tranche;
                document.getElementById('modifierPaiementForm').action = `/honoraires/tranches/${trancheId}/update`;
                document.getElementById('edit_montant').value = t.montant_paye;
                document.getElementById('edit_date_paiement').value = t.date_paiement || '';
                document.getElementById('edit_mode_paiement').value = t.mode_paiement || '';
                document.getElementById('edit_reference').value = t.reference || '';
                document.getElementById('edit_commentaire').value = t.commentaire || '';
                document.getElementById('edit_statut').value = t.statut;
                document.getElementById('modifierPaiementModal').style.display = 'flex';
            });
    }
    
    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }
    
    window.onclick = function(event) {
        const payerModal = document.getElementById('payerModal');
        const modifierModal = document.getElementById('modifierPaiementModal');
        if (event.target === payerModal) closeModal('payerModal');
        if (event.target === modifierModal) closeModal('modifierPaiementModal');
    }
</script>
@endsection