@extends('layouts.app')

@section('title', 'Gestion des avocats - ANP Legal System')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite('resources/css/avocats.css')

<div class="avocats-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">⚖️</div>
            <div>
                <h2>Liste des avocats</h2>
                <span class="section-badge">{{ $avocats->total() }} avocat(s)</span>
            </div>
        </div>
        
        <x-buttons.add-button :route="route('admin.avocats.create')" label="Ajouter un avocat" />
    </div>
    
    <div class="table-responsive">
        <table class="avocats-table">
            <thead>
                <tr>
                    <th>Avocat</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Spécialité</th>
                    <th>Ville</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($avocats as $avocat)
                <tr>
                    <td>
                        <div class="avocat-info">
                            <div class="avocat-avatar">{{ substr($avocat->prenom, 0, 1) }}{{ substr($avocat->nom, 0, 1) }}</div>
                            <div>
                                <div class="avocat-name">{{ $avocat->prenom }} {{ $avocat->nom }}</div>
                                <div class="avocat-email">{{ $avocat->email }}</div>
                            </div>
                        </div>
                    </div>
                    <td>{{ $avocat->email }}</div>
                    <td>{{ $avocat->telephone ?? '-' }}</div>
                    <td>{{ $avocat->specialite ?? '-' }}</div>
                    <td>{{ $avocat->ville ?? '-' }}</div>
                    <td>
                        <span class="statut-badge statut-{{ $avocat->statut }}">
                            {{ $avocat->statut === 'actif' ? 'Actif' : 'Inactif' }}
                        </span>
                    </div>
                    <td>
                        <x-buttons.action-buttons 
                            :viewRoute="route('admin.avocats.show', $avocat->id)"
                            :editRoute="route('admin.avocats.edit', $avocat->id)"
                            :deleteRoute="route('admin.avocats.destroy', $avocat->id)"
                            :showEdit="true"
                            :showDelete="true"
                            :canModify="true"
                        />
                    </div>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-row">
                        <i class="fas fa-gavel"></i>
                        Aucun avocat trouvé
                    </div>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($avocats->hasPages())
    <div class="pagination">
        {{ $avocats->links() }}
    </div>
    @endif
</div>
@endsection