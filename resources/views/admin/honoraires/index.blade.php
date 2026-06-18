@extends('layouts.app')

@section('title', 'Consultation des honoraires - ANP Legal System')
@section('page-title', 'Consultation des honoraires')

@section('content')
@vite('resources/css/honoraires.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="stats-cards">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(30,58,110,0.08);color:#1e3a6e;">
            <i class="fas fa-coins"></i>
        </div>
        <h3>Total honoraires</h3>
        <div class="number">{{ number_format($stats['total_honoraires'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(16,185,129,0.08);color:#10b981;">
            <i class="fas fa-check-circle"></i>
        </div>
        <h3>Total payé</h3>
        <div class="number" style="color:#10b981;">{{ number_format($stats['total_paye'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(220,38,38,0.08);color:#dc2626;">
            <i class="fas fa-hourglass-half"></i>
        </div>
        <h3>Reste à payer</h3>
        <div class="number" style="color:#dc2626;">{{ number_format($stats['total_impaye'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,0.08);color:#f59e0b;">
            <i class="fas fa-clock"></i>
        </div>
        <h3>Paiements en cours</h3>
        <div class="number" style="color:#f59e0b;">{{ $stats['encours_paiement'] }}</div>
        <div class="sub">dossiers avec paiements partiels</div>
    </div>
</div>

<!-- Filtres -->
<div class="filters-bar">
    <form method="GET" action="{{ route('admin.honoraires.index') }}" class="filters-form">
        <div class="filter-group">
            <label><i class="fas fa-search"></i> Recherche</label>
            <input type="text" name="search" placeholder="N° dossier, affaire..." value="{{ request('search') }}">
        </div>
        
        <div class="filter-group">
            <label><i class="fas fa-user-tie"></i> Avocat</label>
            <select name="avocat_id">
                <option value="">Tous les avocats</option>
                @foreach($avocats as $avocat)
                    <option value="{{ $avocat->id }}" {{ request('avocat_id') == $avocat->id ? 'selected' : '' }}>
                        {{ $avocat->prenom }} {{ $avocat->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="filter-group">
            <label><i class="fas fa-tag"></i> Statut</label>
            <select name="statut">
                <option value="">Tous</option>
                <option value="paye" {{ request('statut') == 'paye' ? 'selected' : '' }}>Payé</option>
                <option value="partiel" {{ request('statut') == 'partiel' ? 'selected' : '' }}>Partiel</option>
                <option value="impaye" {{ request('statut') == 'impaye' ? 'selected' : '' }}>Impayé</option>
            </select>
        </div>
        
        <div class="filter-group" style="display:flex;gap:10px;align-items:flex-end;">
            <button type="submit" class="btn-filter">
                <i class="fas fa-search"></i> Filtrer
            </button>
            <a href="{{ route('admin.honoraires.index') }}" class="btn-reset">
                <i class="fas fa-undo"></i> Réinitialiser
            </a>
        </div>
    </form>
</div>

<div class="honoraires-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">
                <i class="fas fa-coins"></i>
            </div>
            <div>
                <h2>Liste des honoraires</h2>
                <span class="section-badge">{{ $honoraires->total() }} honoraire(s)</span>
            </div>
        </div>
    </div>

    <table class="honoraires-table">
        <thead>
            <tr>
                <th>Dossier</th>
                <th>Avocat</th>
                <th>Montant total</th>
                <th>Payé</th>
                <th>Reste</th>
                <th>Stade actuel</th>
                <th>Avancement</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($honoraires as $honoraire)
            @php
                $pourcentage  = $honoraire->pourcentage_paye;
                $stadeActuel  = $honoraire->stade_actuel;
                $stadeLabels  = [
                    'premiere_instance' => ['label' => 'Première instance', 'color' => '#1e3a6e', 'bg' => '#dbeafe', 'icon' => 'fa-gavel'],
                    'appel'             => ['label' => 'Appel',             'color' => '#92400e', 'bg' => '#fef3c7', 'icon' => 'fa-balance-scale'],
                    'cassation'         => ['label' => 'Cassation',         'color' => '#6d28d9', 'bg' => '#ede9fe', 'icon' => 'fa-landmark'],
                ];
                $stadeInfo = $stadeLabels[$stadeActuel] ?? $stadeLabels['premiere_instance'];
            @endphp
            <tr>
                <td data-label="Dossier">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:32px;height:32px;background:#f1f5f9;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-file-alt" style="color:#64748b;font-size:0.85rem;"></i>
                        </div>
                        <div>
                            <strong style="color:#1e293b;font-size:0.85rem;">{{ $honoraire->dossier->numero_dossier }}</strong><br>
                            <small style="color:#64748b;">{{ Str::limit($honoraire->dossier->affaire, 30) }}</small>
                        </div>
                    </div>
                </td>
                <td data-label="Avocat">
                    <span style="font-size:0.85rem;color:#334155;">
                        {{ $honoraire->avocat ? $honoraire->avocat->prenom . ' ' . $honoraire->avocat->nom : '—' }}
                    </span>
                </td>
                <td data-label="Montant total" style="text-align:center;">
                    <strong style="color:#1e293b;">{{ number_format($honoraire->montant_total, 2) }} DH</strong>
                </td>
                <td data-label="Payé" style="text-align:center;">
                    <span style="color:#10b981;font-weight:600;">{{ number_format($honoraire->montant_paye, 2) }} DH</span>
                </td>
                <td data-label="Reste" style="text-align:center;">
                    <span style="color:#dc2626;font-weight:600;">{{ number_format($honoraire->reste_a_payer, 2) }} DH</span>
                </td>
                <td data-label="Stade" style="text-align:center;">
                    <span style="background:{{ $stadeInfo['bg'] }};color:{{ $stadeInfo['color'] }};padding:4px 10px;border-radius:20px;font-size:0.7rem;font-weight:600;white-space:nowrap;display:inline-flex;align-items:center;gap:5px;">
                        <i class="fas {{ $stadeInfo['icon'] }}"></i>
                        {{ $stadeInfo['label'] }}
                    </span>
                </td>
                <td data-label="Avancement" style="text-align:center;">
                    <div class="progress-wrapper">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width:{{ $pourcentage }}%;"></div>
                        </div>
                        <span class="progress-percent">{{ $pourcentage }}%</span>
                    </div>
                </td>
                <td data-label="Statut" style="text-align:center;">
                    <span class="statut-badge statut-{{ $honoraire->statut }}">
                        @if($honoraire->statut === 'paye') <i class="fas fa-check-circle"></i> Payé
                        @elseif($honoraire->statut === 'partiel') <i class="fas fa-hourglass-half"></i> Partiel
                        @else <i class="fas fa-clock"></i> Impayé
                        @endif
                    </span>
                </td>
                <td data-label="Actions" style="text-align:center;">
                    <div class="action-buttons">
                        <a href="{{ route('admin.honoraires.show', $honoraire->id) }}" class="btn-action btn-view" title="Voir">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="empty-row">
                    <i class="fas fa-coins" style="font-size:2rem;display:block;margin-bottom:10px;color:#cbd5e1;"></i>
                    Aucun honoraire trouvé
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($honoraires->hasPages())
    <div class="pagination">
        {{ $honoraires->links() }}
    </div>
    @endif
</div>

<style>
    /* ── Stats ─────────────────────────────────────────────────────────────── */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        transition: box-shadow 0.2s;
    }
    .stat-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    .stat-icon {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
        margin: 0 auto 12px;
    }
    .stat-card h3 {
        font-size: 0.72rem; color: #64748b;
        margin-bottom: 8px;
        text-transform: uppercase; letter-spacing: 0.5px;
    }
    .stat-card .number { font-size: 1.5rem; font-weight: 700; color: #1e3a6e; }
    .stat-card .sub { font-size: 0.68rem; color: #94a3b8; margin-top: 4px; }

    /* ── Filtres ───────────────────────────────────────────────────────────── */
    .filters-bar {
        background: white;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
    }
    .filters-form {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: flex-end;
    }
    .filter-group {
        flex: 1;
        min-width: 180px;
    }
    .filter-group label {
        display: block;
        font-size: 0.7rem;
        color: #64748b;
        margin-bottom: 5px;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        background: white;
        transition: all 0.2s;
    }
    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: #1e3a6e;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }
    .btn-filter {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(30,58,110,0.3);
    }
    .btn-reset {
        background: #e2e8f0;
        color: #475569;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .btn-reset:hover {
        background: #cbd5e1;
    }

    /* ── Container ─────────────────────────────────────────────────────────── */
    .honoraires-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    .section-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 1px solid #e2e8f0;
        display: flex; justify-content: space-between; align-items: center;
        flex-wrap: wrap; gap: 16px;
    }
    .section-title { display: flex; align-items: center; gap: 12px; }
    .section-icon {
        width: 40px; height: 40px;
        background: rgba(30,58,110,0.1);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; color: #1e3a6e;
    }
    .section-title h2 { font-size: 1.1rem; font-weight: 600; color: #1e293b; margin: 0; }
    .section-badge {
        background: #e2e8f0; color: #475569;
        padding: 4px 10px; border-radius: 20px;
        font-size: 0.7rem; margin-left: 10px; display: inline-block;
    }

    /* ── Table ─────────────────────────────────────────────────────────────── */
    .honoraires-table { width: 100%; border-collapse: collapse; }
    .honoraires-table th {
        text-align: center; padding: 14px 12px;
        background: #f8fafc; color: #475569;
        font-size: 0.68rem; font-weight: 600;
        text-transform: uppercase; letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }
    .honoraires-table th:first-child { text-align: left; }
    .honoraires-table td {
        padding: 14px 12px; color: #334155;
        font-size: 0.85rem; border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .honoraires-table tr:hover { background: #fafbfc; }
    .honoraires-table tr:last-child td { border-bottom: none; }

    /* ── Badges ────────────────────────────────────────────────────────────── */
    .statut-badge {
        padding: 4px 12px; border-radius: 20px;
        font-size: 0.7rem; font-weight: 600;
        display: inline-flex; align-items: center; gap: 5px;
    }
    .statut-paye    { background: #d1fae5; color: #065f46; }
    .statut-partiel { background: #fef3c7; color: #92400e; }
    .statut-impaye  { background: #fee2e2; color: #991b1b; }

    /* ── Progress ──────────────────────────────────────────────────────────── */
    .progress-wrapper { display: flex; align-items: center; gap: 8px; justify-content: center; }
    .progress-bar {
        width: 80px; background: #e2e8f0;
        border-radius: 10px; height: 6px; overflow: hidden;
    }
    .progress-fill { background: linear-gradient(135deg,#1e3a6e,#2952a3); border-radius: 10px; height: 100%; }
    .progress-percent { font-size: 0.7rem; color: #64748b; min-width: 32px; }

    /* ── Actions ───────────────────────────────────────────────────────────── */
    .action-buttons { display: flex; gap: 6px; justify-content: center; align-items: center; }
    .btn-action {
        display: inline-flex; align-items: center; justify-content: center;
        width: 32px; height: 32px; border-radius: 6px;
        font-size: 0.8rem; cursor: pointer;
        transition: all 0.2s ease; border: none; text-decoration: none;
    }
    .btn-view   { background: #e0f2fe; color: #0369a1; }
    .btn-view:hover  { background: #bae6fd; transform: translateY(-2px); }

    .empty-row { text-align: center; padding: 50px !important; color: #94a3b8; }
    .pagination { padding: 16px 20px; display: flex; justify-content: flex-end; border-top: 1px solid #e2e8f0; }

    /* ── Responsive ────────────────────────────────────────────────────────── */
    @media (max-width: 768px) {
        .stats-cards { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .section-header { flex-direction: column; align-items: flex-start; padding: 16px; }
        .filters-form { flex-direction: column; }
        .filter-group { width: 100%; }
        .honoraires-table { display: block; overflow-x: auto; }
    }
    @media (max-width: 480px) {
        .stats-cards { grid-template-columns: 1fr; }
        .btn-action { width: 28px; height: 28px; font-size: 0.75rem; }
    }
</style>
@endsection