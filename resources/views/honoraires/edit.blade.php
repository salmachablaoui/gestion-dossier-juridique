@extends('layouts.app')

@section('title', 'Gestion des paiements - ANP Legal System')
@section('page-title', 'Gestion des paiements')

@section('content')
@vite('resources/css/honoraires.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-coins"></i> Gestion de l'honoraire — Paiement par stades</h2>
    </div>

    @if(session('success'))
        <div style="background:#d1fae5;border:1px solid #6ee7b7;color:#065f46;padding:12px 16px;margin:16px 24px;border-radius:8px;display:flex;align-items:center;gap:10px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('info'))
        <div style="background:#dbeafe;border:1px solid #93c5fd;color:#1e3a6e;padding:12px 16px;margin:16px 24px;border-radius:8px;display:flex;align-items:center;gap:10px;">
            <i class="fas fa-info-circle"></i> {{ session('info') }}
        </div>
    @endif

    @if($honoraire->statut !== 'impaye')
        <div class="alert-warning">
            <i class="fas fa-info-circle"></i>
            <strong>Des paiements ont déjà été effectués :</strong> {{ number_format($honoraire->montant_paye, 2) }} DH payés.
        </div>
    @endif

    <!-- Récap global -->
    <div class="recap-paiement">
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
        <div class="recap-item">
            <div class="recap-label">Avancement</div>
            <div class="recap-value" style="font-size:1rem;">
                <div style="display:flex;align-items:center;gap:8px;justify-content:center;">
                    <div style="width:80px;height:8px;background:#e2e8f0;border-radius:10px;overflow:hidden;">
                        <div style="width:{{ min(100, $honoraire->pourcentage_paye) }}%;height:100%;background:linear-gradient(135deg,#1e3a6e,#2952a3);border-radius:10px;"></div>
                    </div>
                    <span style="font-size:0.85rem;color:#1e3a6e;font-weight:700;">{{ $honoraire->pourcentage_paye }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire d'édition des infos de base -->
    <form action="{{ route('honoraires.update', $honoraire->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-body">
            <div class="row">
                <div class="form-group">
                    <label>Dossier <span class="required">*</span></label>
                    <select name="dossier_id" id="dossier_id" class="form-control" required>
                        @foreach($dossiers as $dossier)
                            <option value="{{ $dossier->id }}"
                                data-avocat-id="{{ $dossier->avocat_id }}"
                                data-avocat-nom="{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : '' }}"
                                {{ old('dossier_id', $honoraire->dossier_id) == $dossier->id ? 'selected' : '' }}>
                                {{ $dossier->numero_dossier }} - {{ Str::limit($dossier->affaire, 50) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Avocat</label>
                    <input type="hidden" name="avocat_id" id="avocat_id" value="{{ $honoraire->avocat_id }}">
                    <input type="text" id="avocat_nom" class="form-control" readonly style="background:#f8fafc;"
                           value="{{ $honoraire->avocat ? $honoraire->avocat->prenom . ' ' . $honoraire->avocat->nom : '' }}">
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>Montant total <span class="required">*</span></label>
                    <input type="number" step="0.01" name="montant_total" id="montant_total" class="form-control"
                           value="{{ old('montant_total', $honoraire->montant_total) }}" required>
                </div>

                <div class="form-group">
                    <label>Date limite globale</label>
                    <input type="date" name="date_limite" class="form-control"
                           value="{{ old('date_limite', $honoraire->date_limite ? $honoraire->date_limite->format('Y-m-d') : '') }}">
                </div>
            </div>

            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="3" class="form-control">{{ old('notes', $honoraire->notes) }}</textarea>
            </div>
        </div>

        <div style="padding: 0 24px 8px; display:flex; justify-content:flex-end;">
            <button type="submit" class="btn-save"
                style="background:linear-gradient(135deg,#1e3a6e,#2952a3);color:white;border:none;padding:10px 24px;border-radius:8px;font-size:0.85rem;font-weight:500;cursor:pointer;">
                <i class="fas fa-save"></i> Enregistrer les modifications
            </button>
        </div>
    </form>

    <!-- ═══════════════════════════════════════════════════════════ -->
    <!-- SECTION PAIEMENTS PAR STADES -->
    <!-- ═══════════════════════════════════════════════════════════ -->
    @php
        $configStades = $honoraire->config_stades;
        $ordreStades  = ['premiere_instance', 'appel', 'cassation'];
    @endphp

    <div style="padding: 8px 24px 24px;">
        <h3 style="font-size:1rem;font-weight:600;color:#1e293b;margin-bottom:4px;padding-top:16px;border-top:2px solid #e2e8f0;">
            <i class="fas fa-layer-group" style="color:#1e3a6e;"></i> Paiements par stades
        </h3>

        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:0.78rem;color:#1e3a6e;">
            <i class="fas fa-info-circle"></i>
            <strong>Règle de paiement :</strong>
            La T2 d'un stade n'est due <strong>que si le dossier se clôture à ce stade</strong>.
            Si le dossier passe au stade suivant, la T2 du stade précédent est <strong>annulée</strong>.
        </div>

        @foreach($ordreStades as $stadeKey)
            @php
                $stade = $configStades[$stadeKey];

                // montant_stade stocké en DB = montant_total pour PI, montant_total*50% pour Appel, etc.
                // T1 = T2 = montant_stade / 2   (getMontantTranche fait déjà /2 dans le modèle)
                // Mais config_stades['montant'] = montant_premiere_instance (pas encore divisé)
                // Donc ici on divise par 2 pour obtenir le montant d'une tranche
                $montantTranche = round($stade['montant'] / 2, 2);
                $resteT1        = $montantTranche - $stade['paye_t1'];
                $resteT2        = $montantTranche - $stade['paye_t2'];
            @endphp

            <div class="stade-section {{ !$stade['actif'] ? 'stade-inactif' : '' }}">

                <div class="form-section">
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                        <h3><i class="fas {{ $stade['icon'] }}"></i> {{ $stade['label'] }}</h3>
                        <span class="stade-total">
                            T1 + T2 = {{ number_format($stade['montant'], 2) }} DH
                            ({{ $stadeKey === 'premiere_instance' ? 'T1=50% + T2=50%' : ($stadeKey === 'appel' ? 'T1=25% + T2=25%' : 'T1=12.5% + T2=12.5%') }})
                        </span>
                        @if($stade['isCurrent'] && $stade['actif'])
                            <span style="background:#dbeafe;color:#1e40af;padding:3px 10px;border-radius:20px;font-size:0.7rem;font-weight:600;">
                                <i class="fas fa-circle" style="font-size:0.5rem;vertical-align:middle;"></i> Stade actuel
                            </span>
                        @endif
                    </div>

                    @if(!$stade['actif'])
                        <span class="badge-stade badge-inactif"><i class="fas fa-lock"></i> Non activé</span>
                    @elseif($stade['statut'] === 'paye')
                        <span class="badge-stade badge-paye"><i class="fas fa-check-circle"></i> Stade soldé</span>
                    @elseif($stade['statut'] === 't1_paye')
                        <span class="badge-stade badge-partiel"><i class="fas fa-hourglass-half"></i> T1 payée — En attente de clôture</span>
                    @else
                        <span class="badge-stade badge-impaye"><i class="fas fa-clock"></i> En attente de paiement</span>
                    @endif
                </div>

                @if(!$stade['actif'])
                    <div class="stade-locked-msg">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <strong>Ce stade n'est pas encore actif.</strong><br>
                            @if($stadeKey === 'appel')
                                Il sera activé lorsque le dossier passera en appel.
                                Montant prévu : <strong>{{ number_format($stade['montant'], 2) }} DH</strong>
                                (T1 : {{ number_format($montantTranche, 2) }} DH + T2 : {{ number_format($montantTranche, 2) }} DH)
                            @else
                                Il sera activé lorsque le dossier passera en cassation.
                                Montant prévu : <strong>{{ number_format($stade['montant'], 2) }} DH</strong>
                                (T1 : {{ number_format($montantTranche, 2) }} DH + T2 : {{ number_format($montantTranche, 2) }} DH)
                            @endif
                        </div>
                        @php
                            $canActivate = ($stadeKey === 'appel'
                                            && $configStades['premiere_instance']['statut'] !== 'inactif')
                                        || ($stadeKey === 'cassation'
                                            && $configStades['appel']['actif']);
                        @endphp
                        @if($canActivate)
                            <button type="button" class="btn-activer"
                                onclick="activerStade('{{ $stadeKey }}', {{ $honoraire->id }})">
                                <i class="fas fa-unlock"></i> Activer ce stade
                            </button>
                        @endif
                    </div>
                @else
                    <div class="info-stades">

                        <!-- T1 -->
                        <div class="tranche-block">
                            <div class="tranche-title">
                                <i class="fas fa-play-circle"></i> T1 — Début de stade
                            </div>
                            <div class="tranche-details">
                                <div class="detail-item">
                                    <span class="detail-label">Montant :</span>
                                    <span class="detail-value">{{ number_format($montantTranche, 2) }} DH</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Payé :</span>
                                    <span class="detail-value paye-text">{{ number_format($stade['paye_t1'], 2) }} DH</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Reste :</span>
                                    <span class="detail-value reste-text">{{ number_format(max(0, $resteT1), 2) }} DH</span>
                                </div>
                            </div>
                            @if($resteT1 <= 0)
                                <div class="paye-badge"><i class="fas fa-check-circle"></i> T1 payée</div>
                            @elseif($stade['t1Payable'])
                                <button type="button" class="btn-payer"
                                    onclick="openPayerModal('{{ $stadeKey }}', 't1', {{ $honoraire->id }}, {{ $resteT1 }})">
                                    <i class="fas fa-money-bill-wave"></i> Payer T1 ({{ number_format($resteT1, 2) }} DH)
                                </button>
                            @endif
                        </div>

                        <!-- T2 -->
                        <div class="tranche-block">
                            <div class="tranche-title">
                                <i class="fas fa-flag-checkered"></i> T2 — Clôture du stade
                            </div>

                            @if($stade['t2Annulee'])
                                <div style="background:#fef9c3;border:1px solid #fde047;border-radius:8px;padding:12px;font-size:0.8rem;color:#713f12;display:flex;align-items:flex-start;gap:8px;">
                                    <i class="fas fa-ban" style="margin-top:2px;flex-shrink:0;color:#ca8a04;"></i>
                                    <div>
                                        <strong>T2 annulée</strong><br>
                                        Le dossier a progressé au stade suivant. Cette tranche
                                        de {{ number_format($montantTranche, 2) }} DH n'est plus due.
                                    </div>
                                </div>
                            @else
                                <div class="tranche-details">
                                    <div class="detail-item">
                                        <span class="detail-label">Montant :</span>
                                        <span class="detail-value">{{ number_format($montantTranche, 2) }} DH</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Payé :</span>
                                        <span class="detail-value paye-text">{{ number_format($stade['paye_t2'], 2) }} DH</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Reste :</span>
                                        <span class="detail-value reste-text">{{ number_format(max(0, $resteT2), 2) }} DH</span>
                                    </div>
                                </div>

                                @if($resteT2 <= 0)
                                    <div class="paye-badge"><i class="fas fa-check-circle"></i> T2 payée</div>
                                @elseif($stade['t2Payable'])
                                    <button type="button" class="btn-payer"
                                        onclick="openPayerModal('{{ $stadeKey }}', 't2', {{ $honoraire->id }}, {{ $resteT2 }})">
                                        <i class="fas fa-money-bill-wave"></i> Payer T2 ({{ number_format($resteT2, 2) }} DH)
                                    </button>
                                @elseif($stade['paye_t1'] < $montantTranche)
                                    <div class="disabled-badge">
                                        <i class="fas fa-lock"></i> Payez d'abord la T1
                                    </div>
                                @else
                                    <div class="disabled-badge">
                                        <i class="fas fa-clock"></i> En attente (stade suivant à traiter)
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="form-actions">
        <a href="{{ route('honoraires.index') }}" class="btn-cancel">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>

<!-- MODAL PAIEMENT -->
<div id="payerModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle"><i class="fas fa-money-bill-wave"></i> Enregistrer un paiement</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <form id="payerForm" method="POST">
            @csrf
            <div class="form-group" style="padding:0 20px;margin-top:16px;">
                <label style="display:block;margin-bottom:6px;font-size:0.85rem;font-weight:500;color:#334155;">
                    Montant à payer <span style="color:#dc2626;">*</span>
                </label>
                <input type="number" step="0.01" name="montant" id="montant" class="form-control" required readonly
                       style="background:#f8fafc;font-size:1.1rem;font-weight:700;color:#1e3a6e;">
                <small style="color:#64748b;font-size:0.75rem;">Montant fixe : <span id="montantMax"></span> DH</small>
            </div>
            <div class="form-group" style="padding:0 20px;margin-top:12px;">
                <label style="display:block;margin-bottom:6px;font-size:0.85rem;font-weight:500;color:#334155;">
                    Date de paiement <span style="color:#dc2626;">*</span>
                </label>
                <input type="date" name="date_paiement" id="date_paiement" class="form-control"
                       value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group" style="padding:0 20px;margin-top:12px;">
                <label style="display:block;margin-bottom:6px;font-size:0.85rem;font-weight:500;color:#334155;">Mode de paiement</label>
                <select name="mode_paiement" class="form-control">
                    <option value="">Sélectionner</option>
                    <option value="especes">Espèces</option>
                    <option value="cheque">Chèque</option>
                    <option value="virement">Virement bancaire</option>
                    <option value="carte">Carte bancaire</option>
                </select>
            </div>
            <div class="form-group" style="padding:0 20px;margin-top:12px;">
                <label style="display:block;margin-bottom:6px;font-size:0.85rem;font-weight:500;color:#334155;">Référence</label>
                <input type="text" name="reference" class="form-control" placeholder="N° chèque / Réf. virement">
            </div>
            <div style="padding:16px 20px;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:12px;margin-top:16px;">
                <button type="button" onclick="closeModal()"
                    style="background:#f1f5f9;color:#475569;border:none;padding:10px 20px;border-radius:8px;font-size:0.85rem;cursor:pointer;">
                    Annuler
                </button>
                <button type="submit" id="btnSubmitPaiement"
                    style="background:linear-gradient(135deg,#10b981,#059669);color:white;border:none;padding:10px 20px;border-radius:8px;font-size:0.85rem;font-weight:500;cursor:pointer;">
                    <i class="fas fa-check"></i> Valider le paiement
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Avocat auto-fill
    const dossierSelect  = document.getElementById('dossier_id');
    const avocatIdInput  = document.getElementById('avocat_id');
    const avocatNomInput = document.getElementById('avocat_nom');

    function updateAvocat() {
        const opt = dossierSelect.options[dossierSelect.selectedIndex];
        avocatIdInput.value  = opt?.dataset.avocatId  || '';
        avocatNomInput.value = opt?.dataset.avocatNom || '';
    }
    if (dossierSelect) dossierSelect.addEventListener('change', updateAvocat);

    // Modal paiement
    function openPayerModal(stade, tranche, honoraireId, montant) {
        const labels = {
            'premiere_instance': 'Première instance',
            'appel':             'Appel',
            'cassation':         'Cassation'
        };
        const route = tranche === 't1'
            ? `/honoraires/${honoraireId}/payer-t1/${stade}`
            : `/honoraires/${honoraireId}/payer-t2/${stade}`;

        document.getElementById('payerForm').action      = route;
        document.getElementById('modalTitle').innerHTML  =
            `<i class="fas fa-money-bill-wave"></i> Payer ${tranche === 't1' ? 'T1 (début de stade)' : 'T2 (clôture du stade)'} — ${labels[stade]}`;
        document.getElementById('montant').value         = parseFloat(montant).toFixed(2);
        document.getElementById('montantMax').textContent = parseFloat(montant).toFixed(2);
        document.getElementById('payerModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('payerModal').style.display = 'none';
    }

    window.onclick = function(e) {
        if (e.target === document.getElementById('payerModal')) closeModal();
    };

    document.getElementById('payerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form      = e.target;
        const submitBtn = document.getElementById('btnSubmitPaiement');
        const orig      = submitBtn.innerHTML;

        submitBtn.disabled  = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> En cours...';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: new FormData(form)
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                closeModal();
                location.reload();
            } else {
                alert(data.message || 'Erreur lors du paiement');
                submitBtn.disabled  = false;
                submitBtn.innerHTML = orig;
            }
        })
        .catch(() => {
            alert('Erreur réseau. Veuillez réessayer.');
            submitBtn.disabled  = false;
            submitBtn.innerHTML = orig;
        });
    });

    // Activer un stade
    function activerStade(stade, honoraireId) {
        fetch(`/honoraires/${honoraireId}/activer-stade/${stade}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Erreur lors de l\'activation du stade');
            }
        })
        .catch(() => alert('Erreur réseau. Veuillez réessayer.'));
    }
</script>

<style>
    .stade-section   { margin-bottom: 24px; }
    .stade-inactif   { opacity: 0.65; }
    .form-section {
        margin: 16px 0 12px; padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
        display: flex; justify-content: space-between; align-items: center;
        flex-wrap: wrap; gap: 10px;
    }
    .form-section h3 {
        font-size: 1rem; font-weight: 600; color: #1e3a6e; margin: 0;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .stade-total {
        font-size: 0.78rem; color: #64748b; background: #f1f5f9;
        padding: 4px 10px; border-radius: 20px;
    }
    .badge-stade {
        padding: 4px 12px; border-radius: 20px; font-size: 0.72rem; font-weight: 600;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .badge-inactif { background: #f1f5f9; color: #475569; }
    .badge-paye    { background: #d1fae5; color: #065f46; }
    .badge-partiel { background: #fef3c7; color: #92400e; }
    .badge-impaye  { background: #fee2e2; color: #991b1b; }
    .stade-locked-msg {
        background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px;
        padding: 16px; font-size: 0.82rem; color: #475569;
        display: flex; align-items: flex-start; gap: 12px;
        margin-bottom: 16px; flex-wrap: wrap;
    }
    .stade-locked-msg i { color: #94a3b8; margin-top: 2px; font-size: 1rem; flex-shrink: 0; }
    .btn-activer {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white; border: none; padding: 8px 16px; border-radius: 8px;
        font-size: 0.78rem; font-weight: 500; cursor: pointer;
        white-space: nowrap; flex-shrink: 0; transition: all 0.2s;
    }
    .btn-activer:hover { transform: translateY(-1px); box-shadow: 0 3px 8px rgba(245,158,11,0.3); }
    .info-stades {
        background: #f8fafc; border-radius: 12px; padding: 20px;
        margin-bottom: 16px; border: 1px solid #e2e8f0;
        display: grid; grid-template-columns: 1fr 1fr; gap: 20px;
    }
    .tranche-block {
        background: white; border-radius: 12px; padding: 18px;
        border: 1px solid #e2e8f0; transition: all 0.3s ease;
    }
    .tranche-block:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .tranche-title {
        font-weight: 600; color: #1e3a6e; margin-bottom: 15px;
        padding-bottom: 10px; border-bottom: 1px solid #e2e8f0;
        display: flex; align-items: center; gap: 8px; font-size: 0.85rem;
    }
    .tranche-title i { color: #f59e0b; }
    .tranche-details { margin-bottom: 18px; }
    .detail-item {
        display: flex; justify-content: space-between; align-items: center;
        padding: 6px 0; font-size: 0.83rem;
    }
    .detail-label { color: #64748b; }
    .detail-value { font-weight: 600; color: #1e293b; }
    .detail-value.paye-text  { color: #10b981; }
    .detail-value.reste-text { color: #dc2626; }
    .btn-payer {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white; border: none; padding: 10px 16px; border-radius: 8px;
        font-size: 0.8rem; font-weight: 500; cursor: pointer;
        width: 100%; display: flex; align-items: center; justify-content: center;
        gap: 8px; transition: all 0.3s ease;
    }
    .btn-payer:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
    .paye-badge {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        padding: 10px; background: #d1fae5; color: #065f46;
        border-radius: 8px; font-size: 0.8rem; font-weight: 500;
    }
    .disabled-badge {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        padding: 10px; background: #fef3c7; color: #92400e;
        border-radius: 8px; font-size: 0.8rem; font-weight: 500;
    }
    .alert-warning {
        background: #fef3c7; border: 1px solid #fde68a; color: #92400e;
        padding: 12px 16px; border-radius: 8px; margin: 0 24px 16px;
        display: flex; align-items: center; gap: 10px; font-size: 0.85rem;
    }
    .recap-paiement {
        background: #f1f5f9; border-radius: 12px; padding: 16px;
        margin: 20px 24px; display: grid;
        grid-template-columns: repeat(4, 1fr); gap: 16px;
    }
    .recap-item   { text-align: center; }
    .recap-label  { font-size: 0.7rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }
    .recap-value  { font-size: 1.2rem; font-weight: 700; color: #1e3a6e; }
    .recap-value.paye  { color: #10b981; }
    .recap-value.reste { color: #dc2626; }
    .modal {
        position: fixed; inset: 0; background: rgba(0,0,0,0.5);
        display: flex; align-items: center; justify-content: center; z-index: 1000;
    }
    .modal-content {
        background: white; border-radius: 16px;
        width: 90%; max-width: 480px; overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    }
    .modal-header {
        padding: 20px; background: linear-gradient(135deg, #f8fafc, #ffffff);
        border-bottom: 1px solid #e2e8f0;
        display: flex; justify-content: space-between; align-items: center;
    }
    .modal-header h3 { font-size: 1rem; font-weight: 600; color: #1e293b; margin: 0; }
    .modal-close { background: none; border: none; font-size: 1.5rem; color: #64748b; cursor: pointer; }
    .modal-close:hover { color: #1e293b; }
    .form-body  { padding: 24px; }
    .form-group { margin-bottom: 16px; }
    .form-control {
        width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0;
        border-radius: 8px; font-size: 0.85rem; box-sizing: border-box;
    }
    .form-control:focus { outline: none; border-color: #1e3a6e; box-shadow: 0 0 0 3px rgba(30,58,110,0.1); }
    .row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .btn-save, .btn-cancel { display: inline-flex; align-items: center; gap: 6px; }
    @media (max-width: 768px) {
        .info-stades        { grid-template-columns: 1fr; }
        .recap-paiement     { grid-template-columns: repeat(2, 1fr); }
        .row                { grid-template-columns: 1fr; }
        .form-section       { flex-direction: column; align-items: flex-start; }
    }
    @media (max-width: 480px) {
        .recap-paiement { grid-template-columns: 1fr; }
    }
</style>
@endsection