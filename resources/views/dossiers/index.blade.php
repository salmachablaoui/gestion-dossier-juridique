@extends('layouts.app')

@section('title', 'Gestion des dossiers - ANP Legal System')
@section('page-title', 'Gestion des dossiers')

@section('content')
@vite('resources/css/dossiers.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="stats-cards">
    <div class="stat-card"><h3>Total dossiers</h3><div class="number">{{ $stats['total'] }}</div></div>
    <div class="stat-card"><h3>En cours</h3><div class="number">{{ $stats['encours'] }}</div></div>
    <div class="stat-card"><h3>Suspendus</h3><div class="number">{{ $stats['suspendus'] }}</div></div>
    <div class="stat-card"><h3>Clotures</h3><div class="number">{{ $stats['clotures'] }}</div></div>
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
        
        @if(in_array(Auth::user()->role, ['juriste', 'admin']))
        <a href="{{ route('dossiers.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> Nouveau dossier
        </a>
        @endif
    </div>
    
    <table class="dossiers-table">
        <thead>
            <tr>
                <th>N° Dossier</th>
                <th>Affaire</th>
                <th>Avocat</th>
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
                $canModify = (Auth::user()->role === 'admin') || (Auth::user()->role === 'juriste' && $dossier->created_by === Auth::id());
                
                // Partie adverse - juste le nom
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
                        <a href="{{ route('dossiers.show', $dossier->id) }}" class="btn-action btn-view" title="Voir">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if($canModify)
                        <a href="{{ route('dossiers.edit', $dossier->id) }}" class="btn-action btn-edit" title="Modifier">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('dossiers.destroy', $dossier->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Supprimer ce dossier ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-row">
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