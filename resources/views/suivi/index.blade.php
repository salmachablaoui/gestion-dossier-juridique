@extends('layouts.app')

@section('title', 'Suivi des dossiers - ANP Legal System')
@section('page-title', 'Suivi des dossiers')

@section('content')
@vite('resources/css/suivi-dossiers.css')
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="dossiers-container">

    {{-- Header --}}
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div>
                <h2>Evolution des dossiers</h2>
                <span class="section-badge">
                    {{ $dossiers->total() }} dossier(s)
                </span>
            </div>
        </div>
    </div>

    {{-- Barre de filtres --}}
    <div class="filters-bar">
        <form method="GET" action="{{ route('suivi.index') }}" class="filters-form">
            <div class="filters-row">
                {{-- Filtre par recherche --}}
                <div class="filter-group">
                    <label for="search">
                        <i class="fas fa-search"></i> Rechercher
                    </label>
                    <input type="text" 
                           name="search" 
                           id="search" 
                           class="filter-input" 
                           placeholder="N° dossier ou affaire..."
                           value="{{ request('search') }}">
                </div>

                {{-- Filtre par avocat --}}
                <div class="filter-group">
                    <label for="avocat_id">
                        <i class="fas fa-user"></i> Avocat
                    </label>
                    <select name="avocat_id" id="avocat_id" class="filter-select">
                        <option value="">Tous les avocats</option>
                        @foreach($avocats as $avocat)
                            <option value="{{ $avocat->id }}" 
                                {{ request('avocat_id') == $avocat->id ? 'selected' : '' }}>
                                {{ $avocat->prenom }} {{ $avocat->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filtre par statut --}}
                <div class="filter-group">
                    <label for="statut">
                        <i class="fas fa-chart-simple"></i> Statut
                    </label>
                    <select name="statut" id="statut" class="filter-select">
                        <option value="">Tous les statuts</option>
                        <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>
                            En cours
                        </option>
                        <option value="suspendu" {{ request('statut') == 'suspendu' ? 'selected' : '' }}>
                            Suspendu
                        </option>
                        <option value="cloture" {{ request('statut') == 'cloture' ? 'selected' : '' }}>
                            Cloture
                        </option>
                    </select>
                </div>

                {{-- Boutons d'action --}}
                <div class="filter-actions">
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter"></i> Filtrer
                    </button>
                    @if(request()->anyFilled(['search', 'avocat_id', 'statut']))
                        <a href="{{ route('suivi.index') }}" class="btn-reset">
                            <i class="fas fa-undo-alt"></i> Reinitialiser
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Tableau --}}
    <table class="dossiers-table">
        <thead>
            <tr>
                <th>N° Dossier</th>
                <th>Affaire</th>
                <th>Avocat</th>
                <th>Statut</th>
                <th>Stade actuel</th>
                <th>Avancement</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dossiers as $dossier)
            @php
                $isCloture  = ($dossier->statut === 'cloture');
                $isSuspendu = ($dossier->statut === 'suspendu');

                $stadeActuel = $dossier->stades
                    ->where('statut', 'en_cours')->first();
                $stadeType   = $stadeActuel->type ?? null;

                $stadeLabels = [
                    'premiere_instance' => '1ere instance',
                    'appel'             => 'Appel',
                    'cassation'         => 'Cassation',
                ];

                $progress = match($stadeType) {
                    'premiere_instance' => 33,
                    'appel'             => 66,
                    'cassation'         => 90,
                    default             => $isCloture ? 100 : 10,
                };
                if ($isCloture)  $progress = 100;
                if ($isSuspendu) $progress = $progress;

                $progressClass = $isCloture  ? 'cloture'
                               : ($isSuspendu ? 'suspendu' : '');
            @endphp

            <tr>
                {{-- N° Dossier --}}
                <td><strong>{{ $dossier->numero_dossier }}</strong></td>

                {{-- Affaire --}}
                <td>
                    <span title="{{ $dossier->affaire }}">
                        {{ Str::limit($dossier->affaire, 40) }}
                    </span>
                </td>

                {{-- Avocat --}}
                <td>
                    @if($dossier->avocat)
                        {{ $dossier->avocat->prenom }} {{ $dossier->avocat->nom }}
                    @else
                        <span class="text-muted">Non affecte</span>
                    @endif
                </td>

                {{-- Statut --}}
                <td>
                    @if($isCloture)
                        <span class="badge-cloture">Cloture</span>
                    @elseif($isSuspendu)
                        <span class="stade-badge stade-suspendu">Suspendu</span>
                    @else
                        <span class="stade-badge stade-current">En cours</span>
                    @endif
                </td>

                {{-- Stade actuel --}}
                <td>
                    @if($isCloture)
                        <span class="stade-badge stade-cloture">Termine</span>
                    @elseif($stadeType)
                        <span class="stade-badge stade-current">
                            {{ $stadeLabels[$stadeType] ?? $stadeType }}
                        </span>
                    @else
                        <span class="text-muted">Non defini</span>
                    @endif
                </td>

                {{-- Avancement --}}
                <td>
                    <div class="progress-wrapper">
                        <div class="progress-bar">
                            <div class="progress-fill {{ $progressClass }}"
                                 style="width: {{ $progress }}%;"></div>
                        </div>
                        <span class="progress-label">{{ $progress }}%</span>
                    </div>
                </td>

                {{-- Actions --}}
                <td>
                    <a href="{{ route('suivi.show', $dossier->id) }}"
                       class="btn-suivi">
                        <i class="fas fa-{{ $isCloture ? 'eye' : 'search-plus' }}"></i>
                        {{ $isCloture ? 'Consulter' : 'Suivre' }}
                    </a>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="7" class="empty-row">
                    <i class="fas fa-folder-open"></i>
                    Aucun dossier trouve
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($dossiers->hasPages())
    <div class="pagination-wrapper">
        {{ $dossiers->links() }}
    </div>
    @endif

</div>
@endsection