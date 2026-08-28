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
    
    <!-- Filtres -->
    <div class="filters-container">
        <form method="GET" action="{{ route('admin.avocats.index') }}" class="filters-form">
            <div class="filters-row">
                <div class="filter-group">
                    <div class="filter-input-wrapper">
                        <i class="fas fa-search"></i>
                        <input 
                            type="text" 
                            name="search" 
                            class="filter-input" 
                            placeholder="Rechercher par nom, prénom, email, téléphone..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>
                
                <div class="filter-group">
                    <div class="filter-input-wrapper">
                        <i class="fas fa-map-marker-alt"></i>
                        <select name="ville" class="filter-input filter-select">
                            <option value="">Toutes les villes</option>
                            @foreach($villes as $ville)
                                <option value="{{ $ville }}" {{ request('ville') == $ville ? 'selected' : '' }}>
                                    {{ $ville }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="filter-group">
                    <div class="filter-input-wrapper">
                        <i class="fas fa-tag"></i>
                        <select name="statut" class="filter-input filter-select">
                            <option value="">Tous les statuts</option>
                            <option value="actif" {{ request('statut') == 'actif' ? 'selected' : '' }}>Actif</option>
                            <option value="inactif" {{ request('statut') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                        </select>
                    </div>
                </div>
                
                <div class="filter-group">
                    <div class="filter-input-wrapper">
                        <i class="fas fa-briefcase"></i>
                        <select name="specialite" class="filter-input filter-select">
                            <option value="">Toutes les spécialités</option>
                            @foreach($specialites as $specialite)
                                <option value="{{ $specialite }}" {{ request('specialite') == $specialite ? 'selected' : '' }}>
                                    {{ $specialite }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter"></i> Filtrer
                    </button>
                    @if(request()->hasAny(['search', 'ville', 'statut', 'specialite']))
                        <a href="{{ route('admin.avocats.index') }}" class="btn-clear">
                            <i class="fas fa-times"></i> Effacer
                        </a>
                    @endif
                </div>
            </div>
        </form>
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
                    </td>
                    <td>{{ $avocat->email }}</td>
                    <td>{{ $avocat->telephone ?? '-' }}</td>
                    <td>{{ $avocat->specialite ?? '-' }}</td>
                    <td>{{ $avocat->ville ?? '-' }}</td>
                    <td>
                        <span class="statut-badge statut-{{ $avocat->statut }}">
                            {{ $avocat->statut === 'actif' ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td>
                        <x-buttons.action-buttons 
                            :viewRoute="route('admin.avocats.show', $avocat->id)"
                            :editRoute="route('admin.avocats.edit', $avocat->id)"
                            :deleteRoute="route('admin.avocats.destroy', $avocat->id)"
                            :showEdit="true"
                            :showDelete="true"
                            :canModify="true"
                        />
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-row">
                        <i class="fas fa-gavel"></i>
                        Aucun avocat trouvé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($avocats->hasPages())
    <div class="pagination">
        {{ $avocats->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<style>
    /* ============================================
       FILTRES STYLES
    ============================================ */
    .filters-container {
        background: white;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
    }
    
    .filters-form {
        width: 100%;
    }
    
    .filters-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }
    
    .filter-group {
        flex: 1;
        min-width: 180px;
    }
    
    .filter-group:first-child {
        flex: 2;
        min-width: 220px;
    }
    
    .filter-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    
    .filter-input-wrapper i {
        position: absolute;
        left: 12px;
        color: #94a3b8;
        font-size: 0.85rem;
        pointer-events: none;
    }
    
    .filter-input {
        width: 100%;
        padding: 9px 12px 9px 36px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        background: #f8fafc;
        transition: all 0.3s ease;
        color: #1e293b;
    }
    
    .filter-input:focus {
        outline: none;
        border-color: #1e3a6e;
        background: white;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }
    
    .filter-input::placeholder {
        color: #94a3b8;
    }
    
    .filter-select {
        appearance: none;
        cursor: pointer;
        padding-right: 32px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
    }
    
    .filter-actions {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-shrink: 0;
    }
    
    .btn-filter {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 9px 20px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }
    
    .btn-filter:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
    }
    
    .btn-clear {
        background: transparent;
        color: #64748b;
        border: 1px solid #e2e8f0;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        white-space: nowrap;
    }
    
    .btn-clear:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #1e293b;
    }
    
    /* ============================================
       TABLE STYLES
    ============================================ */
    .avocats-container {
        padding: 20px 0;
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .section-title {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    
    .section-icon {
        font-size: 2rem;
    }
    
    .section-title h2 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .section-badge {
        background: #e2e8f0;
        padding: 2px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        color: #475569;
        font-weight: 500;
    }
    
    .table-responsive {
        overflow-x: auto;
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    
    .avocats-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
    }
    
    .avocats-table thead {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .avocats-table thead th {
        padding: 14px 16px;
        text-align: left;
        font-weight: 600;
        color: #475569;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }
    
    .avocats-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.3s ease;
    }
    
    .avocats-table tbody tr:hover {
        background: #fafcff;
    }
    
    .avocats-table tbody td {
        padding: 12px 16px;
        vertical-align: middle;
        color: #1e293b;
    }
    
    .avocat-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .avocat-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.8rem;
        flex-shrink: 0;
    }
    
    .avocat-name {
        font-weight: 500;
        color: #1e293b;
    }
    
    .avocat-email {
        font-size: 0.7rem;
        color: #94a3b8;
    }
    
    .statut-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
        text-transform: uppercase;
        display: inline-block;
    }
    
    .statut-actif {
        background: #d1fae5;
        color: #065f46;
    }
    
    .statut-inactif {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .empty-row {
        text-align: center;
        padding: 40px !important;
        color: #94a3b8;
    }
    
    .empty-row i {
        display: block;
        font-size: 2.5rem;
        margin-bottom: 12px;
        color: #cbd5e1;
    }
    
    .pagination {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }
    
    /* ============================================
       RESPONSIVE
    ============================================ */
    @media (max-width: 992px) {
        .filter-group {
            min-width: 150px;
        }
        
        .filter-group:first-child {
            min-width: 180px;
        }
    }
    
    @media (max-width: 768px) {
        .filters-row {
            flex-direction: column;
            align-items: stretch;
        }
        
        .filter-group {
            min-width: unset;
        }
        
        .filter-group:first-child {
            min-width: unset;
        }
        
        .filter-actions {
            flex-wrap: wrap;
        }
        
        .btn-filter,
        .btn-clear {
            flex: 1;
            justify-content: center;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .avocats-table thead {
            display: none;
        }
        
        .avocats-table tbody tr {
            display: block;
            padding: 16px;
            border: 1px solid #e2e8f0;
            margin-bottom: 12px;
            border-radius: 8px;
        }
        
        .avocats-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            border: none;
        }
        
        .avocats-table tbody td:before {
            content: attr(data-label);
            font-weight: 600;
            color: #475569;
            font-size: 0.75rem;
        }
        
        .avocat-info {
            flex: 1;
        }
    }
</style>

<script>
    // Auto-submit du formulaire lors du changement de filtre
    document.querySelectorAll('.filter-select').forEach(function(select) {
        select.addEventListener('change', function() {
            this.closest('form').submit();
        });
    });
</script>
@endsection