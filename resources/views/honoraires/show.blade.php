@extends('layouts.app')

@section('title', 'Détails honoraire - ANP Legal System')
@section('page-title', 'Détails de l\'honoraire')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@php
    $configStades = $honoraire->config_stades;
    $stadeActuel  = $honoraire->stade_actuel;
    $ordreStades  = ['premiere_instance', 'appel', 'cassation'];

    $stadesMeta = [
        'premiere_instance' => ['label' => 'Première instance', 'icon' => 'fa-gavel',         'color' => '#1e3a6e', 'bg' => '#dbeafe'],
        'appel'             => ['label' => 'Appel',             'icon' => 'fa-balance-scale',  'color' => '#92400e', 'bg' => '#fef3c7'],
        'cassation'         => ['label' => 'Cassation',         'icon' => 'fa-landmark',       'color' => '#6d28d9', 'bg' => '#ede9fe'],
    ];
@endphp

<div class="details-container">

    <!-- ── En-tête ────────────────────────────────────────────────────────── -->
    <div class="details-card">
        <div class="details-header">
            <div>
                <h1><i class="fas fa-coins"></i> Honoraire — Dossier {{ $honoraire->dossier->numero_dossier }}</h1>
                <p style="margin-top:4px;font-size:0.85rem;color:#64748b;">{{ $honoraire->dossier->affaire }}</p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="{{ route('honoraires.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <a href="{{ route('honoraires.edit', $honoraire->id) }}" class="btn-edit-link">
                    <i class="fas fa-money-bill-wave"></i> Gérer les paiements
                </a>
            </div>
        </div>

        <!-- Récap financier -->
        <div class="recap-grid">
            <div class="recap-item">
                <div class="recap-label">Montant total</div>
                <div class="recap-value">{{ number_format($honoraire->montant_total, 2) }} DH</div>
            </div>
            <div class="recap-item">
                <div class="recap-label">Déjà payé</div>
                <div class="recap-value" style="color:#10b981;">{{ number_format($honoraire->montant_paye, 2) }} DH</div>
            </div>
            <div class="recap-item">
                <div class="recap-label">Reste à payer</div>
                <div class="recap-value" style="color:#dc2626;">{{ number_format($honoraire->reste_a_payer, 2) }} DH</div>
            </div>
            <div class="recap-item">
                <div class="recap-label">Statut global</div>
                <div class="recap-value" style="font-size:0.9rem;margin-top:4px;">
                    <span class="statut-badge statut-{{ $honoraire->statut }}">
                        @if($honoraire->statut === 'paye') <i class="fas fa-check-circle"></i> Payé
                        @elseif($honoraire->statut === 'partiel') <i class="fas fa-hourglass-half"></i> Partiel
                        @else <i class="fas fa-clock"></i> Impayé
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Barre de progression -->
        <div style="margin-top:20px;">
            <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                <span style="font-size:0.75rem;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Avancement global</span>
                <span style="font-size:0.85rem;font-weight:700;color:#1e3a6e;">{{ $honoraire->pourcentage_paye }}%</span>
            </div>
            <div style="background:#e2e8f0;border-radius:20px;height:12px;overflow:hidden;">
                <div style="width:{{ $honoraire->pourcentage_paye }}%;height:100%;background:linear-gradient(135deg,#1e3a6e,#2952a3);border-radius:20px;transition:width 0.5s ease;"></div>
            </div>
        </div>
    </div>

    <!-- ── Infos générales ─────────────────────────────────────────────────── -->
    <div class="details-card">
        <h2 class="card-section-title"><i class="fas fa-info-circle"></i> Informations générales</h2>
        <div class="info-grid">
            <div class="info-field">
                <label>Dossier</label>
                <p>{{ $honoraire->dossier->numero_dossier }} — {{ Str::limit($honoraire->dossier->affaire, 50) }}</p>
            </div>
            <div class="info-field">
                <label>Avocat</label>
                <p>{{ $honoraire->avocat ? $honoraire->avocat->prenom . ' ' . $honoraire->avocat->nom : 'Non affecté' }}</p>
            </div>
            <div class="info-field">
                <label>Stade actuel</label>
                <p>
                    @php $sm = $stadesMeta[$stadeActuel]; @endphp
                    <span style="background:{{ $sm['bg'] }};color:{{ $sm['color'] }};padding:4px 12px;border-radius:20px;font-size:0.78rem;font-weight:600;display:inline-flex;align-items:center;gap:6px;">
                        <i class="fas {{ $sm['icon'] }}"></i> {{ $sm['label'] }}
                    </span>
                </p>
            </div>
            @if($honoraire->date_limite)
            <div class="info-field">
                <label>Date limite</label>
                <p>{{ $honoraire->date_limite->format('d/m/Y') }}</p>
            </div>
            @endif
            <div class="info-field">
                <label>Créé le</label>
                <p>{{ $honoraire->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="info-field">
                <label>Dernière modification</label>
                <p>{{ $honoraire->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        @if($honoraire->notes)
        <div style="margin-top:16px;padding-top:16px;border-top:1px solid #e2e8f0;">
            <label style="font-size:0.72rem;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;">Notes</label>
            <p style="margin-top:6px;color:#64748b;font-size:0.88rem;line-height:1.6;">{{ $honoraire->notes }}</p>
        </div>
        @endif
    </div>

    <!-- ── Détail paiements par stades ────────────────────────────────────── -->
    <div class="details-card">
        <h2 class="card-section-title"><i class="fas fa-layer-group"></i> Détail des paiements par stades</h2>
        <p style="font-size:0.8rem;color:#64748b;margin-bottom:20px;">
            <i class="fas fa-info-circle" style="color:#3b82f6;"></i>
            La T2 d'un stade n'est due <strong>que si le dossier se clôture à ce stade</strong>.
            Si le dossier progresse, la T2 est annulée et redistribuée sur le stade suivant.
        </p>

        @foreach($ordreStades as $stadeKey)
        @php
            $stade          = $configStades[$stadeKey];
            $meta           = $stadesMeta[$stadeKey];
            $montantTranche = $stade['montant'] / 2;
            $pctStade       = $honoraire->montant_total > 0
                ? round(($stade['montant'] / $honoraire->montant_total) * 100, 1) : 0;
            $pctTranche     = $pctStade / 2;
        @endphp

        <div class="stade-block {{ !$stade['actif'] ? 'stade-inactif' : '' }}">
            <!-- En-tête stade -->
            <div class="stade-head" style="border-left:4px solid {{ $meta['color'] }};">
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <span class="stade-label" style="color:{{ $meta['color'] }};">
                        <i class="fas {{ $meta['icon'] }}"></i> {{ $meta['label'] }}
                    </span>
                    @if($stade['actif'])
                        <span style="font-size:0.75rem;color:#64748b;">
                            Total : <strong>{{ number_format($stade['montant'], 2) }} DH</strong>
                            (T1 : {{ number_format($montantTranche, 2) }} DH [{{ $pctTranche }}%]
                            + T2 : {{ number_format($montantTranche, 2) }} DH [{{ $pctTranche }}%])
                        </span>
                    @else
                        <span style="font-size:0.75rem;color:#94a3b8;font-style:italic;">Non activé</span>
                    @endif
                    @if($stade['isCurrent'] && $stade['actif'])
                        <span style="background:#dbeafe;color:#1e40af;padding:2px 8px;border-radius:20px;font-size:0.68rem;font-weight:600;">
                            ● Stade actuel
                        </span>
                    @endif
                </div>

                <!-- Badge statut stade -->
                @if(!$stade['actif'])
                    <span class="badge-sm badge-inactif"><i class="fas fa-lock"></i> Non activé</span>
                @elseif($stade['statut'] === 'paye')
                    <span class="badge-sm badge-paye"><i class="fas fa-check-circle"></i> Soldé</span>
                @elseif($stade['statut'] === 't1_paye')
                    <span class="badge-sm badge-partiel"><i class="fas fa-hourglass-half"></i> T1 payée</span>
                @else
                    <span class="badge-sm badge-impaye"><i class="fas fa-clock"></i> En attente</span>
                @endif
            </div>

            @if(!$stade['actif'])
                <!-- Stade inactif -->
                @php
                    if ($stadeKey === 'appel') {
                        $montantPrevu  = $honoraire->montant_premiere_instance / 2;
                    } else {
                        $montantPrevu  = ($honoraire->montant_appel > 0 ? $honoraire->montant_appel : $honoraire->montant_premiere_instance / 2) / 2;
                    }
                    $tranchePrevu = $montantPrevu / 2;
                @endphp
                <div style="background:#f8fafc;border:1px dashed #cbd5e1;border-radius:8px;padding:14px;font-size:0.8rem;color:#64748b;display:flex;align-items:center;gap:10px;margin-top:10px;">
                    <i class="fas fa-lock" style="color:#94a3b8;"></i>
                    <span>
                        Ce stade n'est pas encore actif.
                        @if($stadeKey === 'appel') Si le dossier passe en appel, @else Si le dossier passe en cassation, @endif
                        montant prévu : <strong>{{ number_format($montantPrevu, 2) }} DH</strong>
                        (T1 : {{ number_format($tranchePrevu, 2) }} DH + T2 : {{ number_format($tranchePrevu, 2) }} DH)
                    </span>
                </div>
            @else
                <!-- Stade actif : tableau des 2 tranches -->
                <div class="tranches-grid">

                    <!-- T1 -->
                    <div class="tranche-card">
                        <div class="tranche-card-header">
                            <i class="fas fa-play-circle" style="color:#10b981;"></i>
                            <span>T1 — Début de stade</span>
                            @if($stade['paye_t1'] >= $montantTranche && $montantTranche > 0)
                                <span class="badge-sm badge-paye" style="margin-left:auto;"><i class="fas fa-check"></i> Payée</span>
                            @elseif($stade['paye_t1'] > 0)
                                <span class="badge-sm badge-partiel" style="margin-left:auto;">Partiel</span>
                            @else
                                <span class="badge-sm badge-impaye" style="margin-left:auto;">En attente</span>
                            @endif
                        </div>
                        <div class="tranche-rows">
                            <div class="tranche-row">
                                <span>Montant</span>
                                <strong>{{ number_format($montantTranche, 2) }} DH</strong>
                            </div>
                            <div class="tranche-row">
                                <span>Payé</span>
                                <strong style="color:#10b981;">{{ number_format($stade['paye_t1'], 2) }} DH</strong>
                            </div>
                            <div class="tranche-row">
                                <span>Reste</span>
                                <strong style="color:{{ max(0, $montantTranche - $stade['paye_t1']) > 0 ? '#dc2626' : '#10b981' }};">
                                    {{ number_format(max(0, $montantTranche - $stade['paye_t1']), 2) }} DH
                                </strong>
                            </div>
                        </div>
                        @if($montantTranche > 0)
                        <div class="tranche-progress">
                            @php $pct1 = $montantTranche > 0 ? min(100, round(($stade['paye_t1']/$montantTranche)*100)) : 0; @endphp
                            <div style="height:4px;background:#e2e8f0;border-radius:10px;overflow:hidden;">
                                <div style="width:{{ $pct1 }}%;height:100%;background:#10b981;border-radius:10px;"></div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- T2 -->
                    <div class="tranche-card">
                        <div class="tranche-card-header">
                            <i class="fas fa-flag-checkered" style="color:#f59e0b;"></i>
                            <span>T2 — Clôture du stade</span>
                            @if($stade['t2Annulee'])
                                <span class="badge-sm" style="margin-left:auto;background:#fef9c3;color:#713f12;"><i class="fas fa-ban"></i> Annulée</span>
                            @elseif($stade['paye_t2'] >= $montantTranche && $montantTranche > 0)
                                <span class="badge-sm badge-paye" style="margin-left:auto;"><i class="fas fa-check"></i> Payée</span>
                            @elseif($stade['paye_t2'] > 0)
                                <span class="badge-sm badge-partiel" style="margin-left:auto;">Partiel</span>
                            @else
                                <span class="badge-sm badge-impaye" style="margin-left:auto;">En attente</span>
                            @endif
                        </div>

                        @if($stade['t2Annulee'])
                            <div style="background:#fefce8;border:1px solid #fde047;border-radius:8px;padding:12px;font-size:0.78rem;color:#713f12;display:flex;align-items:flex-start;gap:8px;margin-top:8px;">
                                <i class="fas fa-ban" style="color:#ca8a04;margin-top:2px;flex-shrink:0;"></i>
                                <span>
                                    <strong>T2 annulée.</strong>
                                    Le dossier a progressé au stade suivant.
                                    Cette tranche de <strong>{{ number_format($montantTranche, 2) }} DH</strong>
                                    n'est plus due — elle a été redistribuée sur les tranches du stade suivant.
                                </span>
                            </div>
                        @else
                            <div class="tranche-rows">
                                <div class="tranche-row">
                                    <span>Montant</span>
                                    <strong>{{ number_format($montantTranche, 2) }} DH</strong>
                                </div>
                                <div class="tranche-row">
                                    <span>Payé</span>
                                    <strong style="color:#10b981;">{{ number_format($stade['paye_t2'], 2) }} DH</strong>
                                </div>
                                <div class="tranche-row">
                                    <span>Reste</span>
                                    <strong style="color:{{ max(0, $montantTranche - $stade['paye_t2']) > 0 ? '#dc2626' : '#10b981' }};">
                                        {{ number_format(max(0, $montantTranche - $stade['paye_t2']), 2) }} DH
                                    </strong>
                                </div>
                            </div>
                            @if($montantTranche > 0)
                            <div class="tranche-progress">
                                @php $pct2 = $montantTranche > 0 ? min(100, round(($stade['paye_t2']/$montantTranche)*100)) : 0; @endphp
                                <div style="height:4px;background:#e2e8f0;border-radius:10px;overflow:hidden;">
                                    <div style="width:{{ $pct2 }}%;height:100%;background:#f59e0b;border-radius:10px;"></div>
                                </div>
                            </div>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        </div>
        @endforeach

        <!-- Récap synthèse finale -->
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;margin-top:20px;">
            <h4 style="font-size:0.8rem;color:#475569;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">
                <i class="fas fa-calculator" style="color:#1e3a6e;"></i> Synthèse des paiements
            </h4>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;">
                @php
                    $lignes = [
                        ['PI T1',   $honoraire->paye_premiere_instance_t1, $configStades['premiere_instance']['montant']/2],
                        ['PI T2',   $honoraire->paye_premiere_instance_t2, $configStades['premiere_instance']['montant']/2, $configStades['premiere_instance']['t2Annulee'] ?? false],
                        ['Appel T1',$honoraire->paye_appel_t1,             $configStades['appel']['montant']/2],
                        ['Appel T2',$honoraire->paye_appel_t2,             $configStades['appel']['montant']/2, $configStades['appel']['t2Annulee'] ?? false],
                        ['Cass T1', $honoraire->paye_cassation_t1,         $configStades['cassation']['montant']/2],
                        ['Cass T2', $honoraire->paye_cassation_t2,         $configStades['cassation']['montant']/2],
                    ];
                @endphp
                @foreach($lignes as $l)
                @php
                    $annulee = $l[3] ?? false;
                    $paye    = (float) $l[1];
                    $due     = (float) $l[2];
                @endphp
                <div style="background:white;border-radius:8px;padding:10px 12px;border:1px solid #e2e8f0;font-size:0.8rem;">
                    <div style="color:#64748b;margin-bottom:4px;">{{ $l[0] }}</div>
                    @if($annulee)
                        <div style="color:#ca8a04;font-weight:600;font-size:0.75rem;"><i class="fas fa-ban"></i> Annulée</div>
                    @elseif($due <= 0)
                        <div style="color:#94a3b8;font-size:0.75rem;">—</div>
                    @else
                        <div style="font-weight:700;color:{{ $paye >= $due ? '#10b981' : ($paye > 0 ? '#f59e0b' : '#dc2626') }};">
                            {{ number_format($paye, 2) }} / {{ number_format($due, 2) }} DH
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

<style>
    .details-container { max-width: 1000px; margin: 0 auto; }
    .details-card {
        background: white; border-radius: 16px;
        padding: 24px; margin-bottom: 24px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .details-header {
        display: flex; justify-content: space-between; align-items: flex-start;
        margin-bottom: 20px; padding-bottom: 16px;
        border-bottom: 2px solid #e2e8f0; gap: 16px; flex-wrap: wrap;
    }
    .details-header h1 { font-size: 1.2rem; color: #1e293b; display: flex; align-items: center; gap: 10px; }
    .card-section-title {
        font-size: 0.95rem; font-weight: 600; color: #1e293b;
        margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
    }
    .card-section-title i { color: #1e3a6e; }

    /* Récap -->*/
    .recap-grid {
        display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;
        background: #f8fafc; border-radius: 12px; padding: 16px; margin-top: 16px;
    }
    .recap-item { text-align: center; }
    .recap-label { font-size: 0.68rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }
    .recap-value { font-size: 1.2rem; font-weight: 700; color: #1e3a6e; }

    /* Info grid -->*/
    .info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .info-field label {
        display: block; font-size: 0.68rem; color: #94a3b8;
        text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;
    }
    .info-field p { font-size: 0.88rem; color: #1e293b; font-weight: 500; }

    /* Stades -->*/
    .stade-block { margin-bottom: 20px; }
    .stade-inactif { opacity: 0.6; }
    .stade-head {
        display: flex; justify-content: space-between; align-items: center;
        padding: 12px 14px; background: #f8fafc;
        border-radius: 10px; flex-wrap: wrap; gap: 8px;
    }
    .stade-label { font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; }

    /* Tranches -->*/
    .tranches-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 12px;
    }
    .tranche-card {
        background: white; border: 1px solid #e2e8f0;
        border-radius: 10px; padding: 14px;
    }
    .tranche-card-header {
        display: flex; align-items: center; gap: 8px;
        font-weight: 600; font-size: 0.82rem; color: #1e3a6e;
        padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; margin-bottom: 10px;
    }
    .tranche-rows { display: flex; flex-direction: column; gap: 6px; margin-bottom: 10px; }
    .tranche-row {
        display: flex; justify-content: space-between;
        font-size: 0.8rem; color: #475569; padding: 4px 0;
        border-bottom: 1px dashed #f1f5f9;
    }
    .tranche-row:last-child { border-bottom: none; }
    .tranche-progress { margin-top: 8px; }

    /* Badges -->*/
    .statut-badge {
        padding: 5px 14px; border-radius: 20px; font-size: 0.72rem;
        font-weight: 600; display: inline-flex; align-items: center; gap: 5px;
    }
    .statut-paye    { background: #d1fae5; color: #065f46; }
    .statut-partiel { background: #fef3c7; color: #92400e; }
    .statut-impaye  { background: #fee2e2; color: #991b1b; }
    .badge-sm {
        padding: 3px 9px; border-radius: 20px; font-size: 0.68rem;
        font-weight: 600; display: inline-flex; align-items: center; gap: 4px;
    }
    .badge-inactif { background: #f1f5f9; color: #475569; }
    .badge-paye    { background: #d1fae5; color: #065f46; }
    .badge-partiel { background: #fef3c7; color: #92400e; }
    .badge-impaye  { background: #fee2e2; color: #991b1b; }

    /* Boutons -->*/
    .btn-back {
        background: #f1f5f9; color: #475569;
        padding: 9px 18px; border-radius: 8px;
        text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
        font-size: 0.82rem; transition: background 0.2s;
    }
    .btn-back:hover { background: #e2e8f0; }
    .btn-edit-link {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white; padding: 9px 18px; border-radius: 8px;
        text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
        font-size: 0.82rem; transition: all 0.2s;
    }
    .btn-edit-link:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(30,58,110,0.3); color: white; }

    /* Responsive -->*/
    @media (max-width: 768px) {
        .recap-grid     { grid-template-columns: repeat(2, 1fr); }
        .info-grid      { grid-template-columns: 1fr; }
        .tranches-grid  { grid-template-columns: 1fr; }
        .details-header { flex-direction: column; }
    }
    @media (max-width: 480px) {
        .recap-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection