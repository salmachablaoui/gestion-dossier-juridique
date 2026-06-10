@extends('layouts.app')

@section('title', 'Gestion des dossiers - ANP Legal System')
@section('page-title', 'Gestion des dossiers')

@section('content')
@vite('resources/css/dossiers.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="stats-cards">
    <div class="stat-card">
        <h3><i class="fas fa-folder"></i> Total dossiers</h3>
        <div class="number">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-play-circle"></i> En cours</h3>
        <div class="number">{{ $stats['encours'] }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-pause-circle"></i> Suspendus</h3>
        <div class="number">{{ $stats['suspendus'] }}</div>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-check-circle"></i> Clôturés</h3>
        <div class="number">{{ $stats['clotures'] }}</div>
    </div>
</div>

<div class="dossiers-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">
                <i class="fas fa-folder-open"></i>
            </div>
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
                
                // Mapping des stades pour l'affichage
                $stadeLabel = '';
                $stadeIcon = '';
                $stadeClass = '';
                
                switch($stadeType) {
                    case 'premiere_instance':
                        $stadeLabel = 'Première instance';
                        $stadeIcon = 'gavel';
                        $stadeClass = 'stade-premiere_instance';
                        break;
                    case 'appel':
                        $stadeLabel = 'Appel';
                        $stadeIcon = 'scale-balanced';
                        $stadeClass = 'stade-appel';
                        break;
                    case 'cassation':
                        $stadeLabel = 'Cassation';
                        $stadeIcon = 'balance-scale';
                        $stadeClass = 'stade-cassation';
                        break;
                    default:
                        $stadeLabel = 'Non défini';
                        $stadeIcon = 'question-circle';
                        $stadeClass = 'stade-indefini';
                }
                
                // Mapping des statuts pour l'affichage
                $statutLabel = '';
                $statutIcon = '';
                $statutClass = '';
                
                switch($dossier->statut) {
                    case 'en_cours':
                        $statutLabel = 'En cours';
                        $statutIcon = 'clock';
                        $statutClass = 'statut-en_cours';
                        break;
                    case 'suspendu':
                        $statutLabel = 'Suspendu';
                        $statutIcon = 'pause';
                        $statutClass = 'statut-suspendu';
                        break;
                    case 'cloture':
                        $statutLabel = 'Clôturé';
                        $statutIcon = 'check-circle';
                        $statutClass = 'statut-cloture';
                        break;
                    default:
                        $statutLabel = ucfirst($dossier->statut);
                        $statutIcon = 'circle';
                        $statutClass = 'statut-indefini';
                }
            @endphp
            <tr>
                <td>
                    <div class="numero-dossier">
                        <i class="fas fa-file-alt"></i>
                        {{ $dossier->numero_dossier }}
                    </div>
                </td>
                <td>{{ $dossier->affaire }}</td>
                <td>
                    @if($dossier->avocat)
                        {{ $dossier->avocat->prenom }} {{ $dossier->avocat->nom }}
                    @else
                        <span style="color: #94A3B8;">
                             Non affecté
                        </span>
                    @endif
                </td>
                <td>
                    
                    {{ $partieAdverseText }}
                </td>
                <td>
                    @if($stadeType)
                        <span class="badge {{ $stadeClass }}">
                            <i class="fas fa-{{ $stadeIcon }}"></i>
                            {{ $stadeLabel }}
                        </span>
                    @else
                        <span class="badge stade-indefini">
                            <i class="fas fa-question-circle"></i>
                            Non défini
                        </span>
                    @endif
                </td>
                <td>
                    <span class="badge {{ $statutClass }}">
                        <i class="fas fa-{{ $statutIcon }}"></i>
                        {{ $statutLabel }}
                    </span>
                </td>
                <td>
                    {{ $dossier->date_creation instanceof \Carbon\Carbon ? $dossier->date_creation->format('d/m/Y') : \Carbon\Carbon::parse($dossier->date_creation)->format('d/m/Y') }}
                </td>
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
                    <i class="fas fa-folder-open"></i>
                    <p>Aucun dossier trouvé</p>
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