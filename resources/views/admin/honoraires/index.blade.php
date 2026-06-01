@extends('layouts.app')

@section('title', 'Consultation des honoraires - ANP Legal System')
@section('page-title', 'Consultation des honoraires')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite('resources/css/honoraires.css')

<div class="stats-cards">
    <div class="stat-card">
        <h3>Total honoraires</h3>
        <div class="number">{{ number_format($stats['total_honoraires'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <h3>Total payé</h3>
        <div class="number">{{ number_format($stats['total_paye'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <h3>Reste à payer</h3>
        <div class="number">{{ number_format($stats['total_impaye'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <h3>Paiements en cours</h3>
        <div class="number">{{ $stats['encours_paiement'] }}</div>
    </div>
</div>

<!-- Filtres -->
<div class="filters-bar">
    <form method="GET" action="{{ route('admin.honoraires.index') }}" class="filters-form">
        <div class="filter-group">
            <label>Recherche</label>
            <input type="text" name="search" placeholder="N° dossier, affaire..." value="{{ request('search') }}">
        </div>
        
        <div class="filter-group">
            <label>Avocat</label>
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
            <label>Statut</label>
            <select name="statut">
                <option value="">Tous</option>
                <option value="paye" {{ request('statut') == 'paye' ? 'selected' : '' }}>Payé</option>
                <option value="partiel" {{ request('statut') == 'partiel' ? 'selected' : '' }}>Partiel</option>
                <option value="impaye" {{ request('statut') == 'impaye' ? 'selected' : '' }}>Impayé</option>
            </select>
        </div>
        
        <div class="filter-group">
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
    
    <div class="table-responsive">
        <table class="honoraires-table">
            <thead>
                <tr>
                    <th>Dossier</th>
                    <th>Avocat</th>
                    <th>Montant</th>
                    <th>Payé</th>
                    <th>Reste</th>
                    <th>Avancement</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($honoraires as $honoraire)
                @php
                    $pourcentage = $honoraire->pourcentage_paye;
                    $reste = $honoraire->reste_a_payer;
                @endphp
                <tr>
                    <td data-label="Dossier">
                        <div class="dossier-ref">{{ $honoraire->dossier->numero_dossier }}</div>
                        <div class="dossier-title">{{ Str::limit($honoraire->dossier->affaire, 35) }}</div>
                    </div>
                    <td data-label="Avocat">
                        @if($honoraire->avocat)
                            {{ $honoraire->avocat->prenom }} {{ $honoraire->avocat->nom }}
                        @else
                            <span style="color: #94a3b8;">Non affecté</span>
                        @endif
                    </div>
                    <td data-label="Montant"><strong>{{ number_format($honoraire->montant_total, 2) }} DH</strong></div>
                    <td data-label="Payé">{{ number_format($honoraire->montant_paye, 2) }} DH</div>
                    <td data-label="Reste">{{ number_format($reste, 2) }} DH</div>
                    <td data-label="Avancement">
                        <div class="progress-wrapper">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $pourcentage }}%;"></div>
                            </div>
                            <span class="progress-percent">{{ $pourcentage }}%</span>
                        </div>
                    </div>
                    <td data-label="Statut">
                        <span class="statut-badge statut-{{ $honoraire->statut }}">
                            {{ $honoraire->statut === 'paye' ? 'Payé' : ($honoraire->statut === 'partiel' ? 'Partiel' : 'Impayé') }}
                        </span>
                    </div>
                    <td data-label="Actions">
                        <x-buttons.action-buttons 
                            :viewRoute="route('admin.honoraires.show', $honoraire->id)"
                            :editRoute="route('admin.honoraires.edit', $honoraire->id)"
                            :deleteRoute="route('admin.honoraires.destroy', $honoraire->id)"
                            :showEdit="true"
                            :showDelete="true"
                            :canModify="true"
                        />
                    </div>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="empty-row">
                        <i class="fas fa-coins"></i>
                        Aucun honoraire trouvé
                    </div>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($honoraires->hasPages())
    <div class="pagination">
        {{ $honoraires->links() }}
    </div>
    @endif
</div>
@endsection