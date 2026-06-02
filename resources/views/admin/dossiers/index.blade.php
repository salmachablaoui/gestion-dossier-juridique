@extends('layouts.app')

@section('title', 'Administration - Tous les dossiers')
@section('page-title', 'Gestion des dossiers')

@section('content')
@vite('resources/css/dossiers.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Stats Cards -->
<div class="stats-cards">
    <a href="{{ route('admin.dossiers.index') }}" class="stat-card" style="text-decoration: none; display: block;">
        <h3><i class="fas fa-folder-open"></i> Total dossiers</h3>
        <div class="number">{{ $stats['total'] }}</div>
    </a>
    <a href="{{ route('admin.dossiers.index', ['statut' => 'en_cours']) }}" class="stat-card" style="text-decoration: none; display: block;">
        <h3><i class="fas fa-spinner"></i> En cours</h3>
        <div class="number">{{ $stats['en_cours'] }}</div>
    </a>
    <a href="{{ route('admin.dossiers.index', ['statut' => 'suspendu']) }}" class="stat-card" style="text-decoration: none; display: block;">
        <h3><i class="fas fa-pause"></i> Suspendus</h3>
        <div class="number">{{ $stats['suspendus'] }}</div>
    </a>
    <a href="{{ route('admin.dossiers.index', ['statut' => 'cloture']) }}" class="stat-card" style="text-decoration: none; display: block;">
        <h3><i class="fas fa-check-circle"></i> Clôturés</h3>
        <div class="number">{{ $stats['clotures'] }}</div>
    </a>
</div>

<!-- Filtres -->
<div style="background: white; border-radius: 16px; padding: 20px 24px; margin-bottom: 24px; border: 1px solid #e2e8f0;">
    <form method="GET" action="{{ route('admin.dossiers.index') }}" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end;">
        <div style="flex: 1; min-width: 150px;">
            <label style="display: block; font-size: 0.7rem; color: #64748b; margin-bottom: 5px; text-transform: uppercase;">Statut</label>
            <select name="statut" style="width: 100%; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
                <option value="">Tous</option>
                <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                <option value="suspendu" {{ request('statut') == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                <option value="cloture" {{ request('statut') == 'cloture' ? 'selected' : '' }}>Clôturé</option>
            </select>
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="display: block; font-size: 0.7rem; color: #64748b; margin-bottom: 5px; text-transform: uppercase;">Mot-clé</label>
            <input type="text" name="search" placeholder="N° dossier, affaire..." value="{{ request('search') }}" style="width: 100%; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="display: block; font-size: 0.7rem; color: #64748b; margin-bottom: 5px; text-transform: uppercase;">Date début</label>
            <input type="date" name="date_debut" value="{{ request('date_debut') }}" style="width: 100%; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="display: block; font-size: 0.7rem; color: #64748b; margin-bottom: 5px; text-transform: uppercase;">Date fin</label>
            <input type="date" name="date_fin" value="{{ request('date_fin') }}" style="width: 100%; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" style="background: #1e3a6e; color: white; border: none; padding: 8px 20px; border-radius: 8px; cursor: pointer;">
                <i class="fas fa-search"></i> Filtrer
            </button>
            <a href="{{ route('admin.dossiers.index') }}" style="background: #e2e8f0; color: #475569; border: none; padding: 8px 20px; border-radius: 8px; text-decoration: none;">
                <i class="fas fa-undo"></i> Réinitialiser
            </a>
        </div>
    </form>
</div>

<div class="dossiers-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">📁</div>
            <div>
                <h2>Liste des dossiers juridiques</h2>
                <span class="section-badge">{{ $dossiers->total() }} dossier(s)</span>
            </div>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.dossiers.export-pdf', request()->all()) }}" style="background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 0.8rem;">
                <i class="fas fa-file-pdf"></i> Exporter PDF
            </a>
        </div>
    </div>
    
    <table class="dossiers-table">
        <thead>
            <tr>
                <th>N° Dossier</th>
                <th>Affaire</th>
                <th>Avocat</th>
                <th>Juriste</th>
                <th>Partie adverse</th>
                <th>Stade</th>
                <th>Statut</th>
                <th>Date création</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dossiers as $dossier)
            @php
                $stadeActuel = $dossier->stades->sortByDesc('created_at')->first();
                $stadeType = $stadeActuel ? $stadeActuel->type : null;
                
                // Logique partie adverse - juste le nom, sans badge
                $partieAdverseText = '';
                
                if ($dossier->partie_adverse_id && $dossier->partieAdverse) {
                    $partieAdverseText = $dossier->partieAdverse->nom_client;
                } elseif ($dossier->partie_adverse_nom && !empty($dossier->partie_adverse_nom)) {
                    $partieAdverseText = $dossier->partie_adverse_nom;
                } elseif ($dossier->partie_adverse_infos && !empty($dossier->partie_adverse_infos)) {
                    $partieAdverseText = $dossier->partie_adverse_infos;
                } else {
                    $partieAdverseText = 'Non spécifié';
                }
            @endphp
            <tr>
                <td><div class="numero-dossier">{{ $dossier->numero_dossier }}</div></td>
                <td>{{ $dossier->affaire }}</td>
                <td>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</td>
                <td>{{ $dossier->createur ? $dossier->createur->name : '-' }}</td>
                <td>{{ $partieAdverseText }}</td>
                <td>
                    @if($stadeType)
                        <span class="badge stade-{{ $stadeType }}">
                            @if($stadeType == 'premiere_instance') 1ère instance
                            @elseif($stadeType == 'appel') Appel
                            @else Cassation
                            @endif
                        </span>
                    @else
                        <span class="badge stade-indefini">Non défini</span>
                    @endif
                </td>
                <td>
                    <span class="badge statut-{{ $dossier->statut }}">
                        {{ $dossier->statut === 'en_cours' ? 'En cours' : ($dossier->statut === 'suspendu' ? 'Suspendu' : 'Clôturé') }}
                    </span>
                </td>
                <td>{{ $dossier->date_creation instanceof \Carbon\Carbon ? $dossier->date_creation->format('d/m/Y') : \Carbon\Carbon::parse($dossier->date_creation)->format('d/m/Y') }}</td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('admin.dossiers.show', $dossier->id) }}" class="btn-action btn-view" title="Voir">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="empty-row">
                    <i class="fas fa-folder-open"></i> Aucun dossier trouvé
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($dossiers->hasPages())
    <div class="pagination">
        {{ $dossiers->links() }}
    </div>
    @endif
</div>
@endsection