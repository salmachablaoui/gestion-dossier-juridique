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
    .form-body { padding: 24px; }
    .form-group { margin-bottom: 20px; }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #334155;
        font-size: 0.85rem;
    }
    .form-group label .required { color: #dc2626; }
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }
    .form-control:focus {
        outline: none;
        border-color: #1e3a6e;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }
    select.form-control { cursor: pointer; }
    textarea.form-control { resize: vertical; }
    .row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .alert-dossier-exists {
        background: #fef3c7;
        border: 1px solid #fde68a;
        color: #92400e;
        padding: 12px 16px;
        border-radius: 8px;
        margin-top: 10px;
        font-size: 0.82rem;
        display: none;
        align-items: center;
        gap: 10px;
    }
    .alert-dossier-exists.visible { display: flex; }
    .alert-dossier-exists a {
        color: #1e3a6e;
        font-weight: 600;
        text-decoration: none;
    }
    .alert-dossier-exists a:hover { text-decoration: underline; }
    .info-tranches {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        margin-top: 16px;
        border: 1px solid #e2e8f0;
    }
    .info-tranches h4 {
        font-size: 0.9rem;
        color: #1e3a6e;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .stade-preview {
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }
    .stade-preview-header {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        padding: 9px 14px;
        font-size: 0.8rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .stade-preview-body { background: white; padding: 10px 14px; }
    .tranche-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 7px 0;
        border-bottom: 1px dashed #e2e8f0;
        font-size: 0.81rem;
    }
    .tranche-item:last-child { border-bottom: none; }
    .tranche-label { color: #64748b; }
    .tranche-montant { font-weight: 700; color: #1e3a6e; }
    .tranche-info { font-size: 0.7rem; color: #94a3b8; font-style: italic; }
    .stade-note {
        background: #fef3c7;
        border: 1px solid #fde68a;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.78rem;
        color: #92400e;
        margin-top: 12px;
        display: flex;
        align-items: flex-start;
        gap: 8px;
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
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-save:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(30,58,110,0.3); }
    .btn-save:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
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
    .btn-cancel:hover { background: #e2e8f0; }
    @media (max-width: 640px) {
        .row { grid-template-columns: 1fr; gap: 0; }
        .form-body { padding: 16px; }
    }
</style>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-coins"></i> Nouvel honoraire — Gestion par stades</h2>
    </div>

    <form action="{{ route('honoraires.store') }}" method="POST" id="honoraireForm">
        @csrf

        <div class="form-body">
            <div class="row">
                <div class="form-group">
                    <label>Dossier <span class="required">*</span></label>
                    <select name="dossier_id" id="dossier_id"
                            class="form-control @error('dossier_id') is-invalid @enderror" required>
                        <option value="">— Sélectionner un dossier —</option>
                        @if($dossiersLibres->count())
                            @foreach($dossiersLibres as $dossier)
                                <option value="{{ $dossier->id }}"
                                    data-has-honoraire="0"
                                    data-honoraire-id=""
                                    data-avocat-id="{{ $dossier->avocat_id }}"
                                    data-avocat-nom="{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : '' }}"
                                    {{ (isset($selectedDossier) && $selectedDossier->id == $dossier->id) ? 'selected' : '' }}>
                                    {{ $dossier->numero_dossier }} — {{ Str::limit($dossier->affaire, 45) }}
                                </option>
                            @endforeach
                        @else
                            <option value="" disabled>Aucun dossier sans honoraire disponible</option>
                        @endif
                    </select>
                    @error('dossier_id')
                        <small style="color:#dc2626;font-size:0.75rem;">{{ $message }}</small>
                    @enderror
                    <div class="alert-dossier-exists" id="alertDossierExists">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>
                            Ce dossier a déjà un honoraire créé.
                            <a href="#" id="lienHonoraireExistant">Voir / modifier l'honoraire existant →</a>
                        </span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Avocat</label>
                    <input type="hidden" name="avocat_id" id="avocat_id">
                    <input type="text" id="avocat_nom" class="form-control" readonly
                           style="background:#f8fafc;cursor:not-allowed;" value="">
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>Montant total des honoraires <span class="required">*</span></label>
                    <input type="number" step="0.01" name="montant_total" id="montant_total"
                           class="form-control @error('montant_total') is-invalid @enderror"
                           value="{{ old('montant_total') }}" required placeholder="Ex : 10 000">
                    @error('montant_total')
                        <small style="color:#dc2626;font-size:0.75rem;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Date limite globale</label>
                    <input type="date" name="date_limite"
                           class="form-control @error('date_limite') is-invalid @enderror"
                           value="{{ old('date_limite') }}">
                    <small style="color:#94a3b8;font-size:0.75rem;">Date limite pour le règlement total</small>
                </div>
            </div>

            {{-- Preview répartition par stades --}}
            <div class="info-tranches" id="tranchesPreview">
                <h4><i class="fas fa-layer-group"></i> Répartition prévisionnelle par stades</h4>

                {{-- Stade 1 --}}
                <div class="stade-preview">
                    <div class="stade-preview-header">
                        <i class="fas fa-gavel"></i> Première instance — T1 : 50% | T2 : 50%
                    </div>
                    <div class="stade-preview-body">
                        <div class="tranche-item">
                            <span class="tranche-label"><i class="fas fa-play-circle" style="color:#10b981"></i> T1 — Début de stade</span>
                            <span class="tranche-montant" id="pi_t1">0.00 DH</span>
                            <span class="tranche-info">50% du total — payé avant le début</span>
                        </div>
                        <div class="tranche-item">
                            <span class="tranche-label"><i class="fas fa-flag-checkered" style="color:#f59e0b"></i> T2 — Clôture</span>
                            <span class="tranche-montant" id="pi_t2">0.00 DH</span>
                            <span class="tranche-info">50% du total — payé à la clôture</span>
                        </div>
                    </div>
                </div>

                {{-- Stade 2 --}}
                <div class="stade-preview" style="opacity:.6;">
                    <div class="stade-preview-header" style="background:linear-gradient(135deg,#475569,#64748b);">
                        <i class="fas fa-balance-scale"></i> Appel — T1 : 25% | T2 : 25%
                        <small style="margin-left:8px;opacity:.8;">(si le dossier passe en appel)</small>
                    </div>
                    <div class="stade-preview-body">
                        <div class="tranche-item">
                            <span class="tranche-label"><i class="fas fa-play-circle" style="color:#10b981"></i> T1 — Début appel</span>
                            <span class="tranche-montant" id="appel_t1">0.00 DH</span>
                            <span class="tranche-info">25% du total</span>
                        </div>
                        <div class="tranche-item">
                            <span class="tranche-label"><i class="fas fa-flag-checkered" style="color:#f59e0b"></i> T2 — Clôture appel</span>
                            <span class="tranche-montant" id="appel_t2">0.00 DH</span>
                            <span class="tranche-info">25% du total</span>
                        </div>
                    </div>
                </div>

                {{-- Stade 3 --}}
                <div class="stade-preview" style="opacity:.6;">
                    <div class="stade-preview-header" style="background:linear-gradient(135deg,#7c3aed,#a78bfa);">
                        <i class="fas fa-landmark"></i> Cassation — T1 : 12,5% | T2 : 12,5%
                        <small style="margin-left:8px;opacity:.8;">(si le dossier passe en cassation)</small>
                    </div>
                    <div class="stade-preview-body">
                        <div class="tranche-item">
                            <span class="tranche-label"><i class="fas fa-play-circle" style="color:#10b981"></i> T1 — Début cassation</span>
                            <span class="tranche-montant" id="cass_t1">0.00 DH</span>
                            <span class="tranche-info">12,5% du total</span>
                        </div>
                        <div class="tranche-item">
                            <span class="tranche-label"><i class="fas fa-flag-checkered" style="color:#f59e0b"></i> T2 — Clôture cassation</span>
                            <span class="tranche-montant" id="cass_t2">0.00 DH</span>
                            <span class="tranche-info">12,5% du total</span>
                        </div>
                    </div>
                </div>

                <div class="stade-note">
                    <i class="fas fa-info-circle" style="margin-top:2px;flex-shrink:0;"></i>
                    <span>
                        Les stades <strong>Appel</strong> et <strong>Cassation</strong> s'activent lorsque
                        le dossier progresse. Le dossier peut être clôturé à n'importe quel stade.
                    </span>
                </div>
            </div>

            <div class="form-group" style="margin-top:20px;">
                <label>Notes</label>
                <textarea name="notes" rows="3"
                    class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('honoraires.index') }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-save" id="btnSubmit">
                <i class="fas fa-save"></i> Créer l'honoraire
            </button>
        </div>
    </form>
</div>

<script>
    const dossierSelect  = document.getElementById('dossier_id');
    const avocatIdInput  = document.getElementById('avocat_id');
    const avocatNomInput = document.getElementById('avocat_nom');
    const alertExists    = document.getElementById('alertDossierExists');
    const lienExistant   = document.getElementById('lienHonoraireExistant');
    const btnSubmit      = document.getElementById('btnSubmit');
    const montantInput   = document.getElementById('montant_total');

    @if(isset($selectedDossier))
        dossierSelect.value = '{{ $selectedDossier->id }}';
    @endif

    function updateDossier() {
        const opt = dossierSelect.options[dossierSelect.selectedIndex];
        avocatIdInput.value  = opt?.dataset.avocatId  || '';
        avocatNomInput.value = opt?.dataset.avocatNom || '';

        const hasHonoraire = opt?.dataset.hasHonoraire === '1';
        const honoraireId  = opt?.dataset.honoraireId  || '';

        if (hasHonoraire) {
            alertExists.classList.add('visible');
            lienExistant.href  = `/honoraires/${honoraireId}/edit`;
            btnSubmit.disabled = true;
            btnSubmit.title    = 'Ce dossier a déjà un honoraire';
        } else {
            alertExists.classList.remove('visible');
            btnSubmit.disabled = false;
            btnSubmit.title    = '';
        }
    }

    dossierSelect.addEventListener('change', updateDossier);
    if (dossierSelect.value) updateDossier();

    // ── Preview montants ────────────────────────────────────────────────────
    // Logique :
    //   montant_premiere_instance (DB) = total        → T1 = T2 = total * 50%
    //   montant_appel (DB)             = total * 50%  → T1 = T2 = total * 25%
    //   montant_cassation (DB)         = total * 25%  → T1 = T2 = total * 12.5%
    // Le JS affiche directement T1 et T2 sans division supplémentaire.

    function fmt(n) {
        return (Math.round(n * 100) / 100).toFixed(2) + ' DH';
    }

    function updatePreview() {
        // Travailler en centimes pour éviter les erreurs flottantes IEEE 754
        const totalC  = Math.round((parseFloat(montantInput.value) || 0) * 100);

        // T1 = T2 = pourcentage du total (pas de /2 supplémentaire)
        const pi_c    = Math.round(totalC * 50  / 100);   // 50% du total
        const appel_c = Math.round(totalC * 25  / 100);   // 25% du total
        const cass_c  = Math.round(totalC * 125 / 1000);  // 12.5% du total

        document.getElementById('pi_t1').textContent    = fmt(pi_c    / 100);
        document.getElementById('pi_t2').textContent    = fmt(pi_c    / 100);
        document.getElementById('appel_t1').textContent = fmt(appel_c / 100);
        document.getElementById('appel_t2').textContent = fmt(appel_c / 100);
        document.getElementById('cass_t1').textContent  = fmt(cass_c  / 100);
        document.getElementById('cass_t2').textContent  = fmt(cass_c  / 100);
    }

    montantInput.addEventListener('input', updatePreview);
    updatePreview();
</script>
@endsection