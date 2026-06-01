@props(['route' => '#', 'searchPlaceholder' => 'Rechercher...', 'filters' => []])

<div class="filters-bar">
    <form method="GET" action="{{ $route }}" class="filters-form">
        <div class="search-group">
            <input type="text" name="search" placeholder="{{ $searchPlaceholder }}" value="{{ request('search') }}" class="filter-input">
        </div>
        
        @foreach($filters as $filter)
        <div class="filter-group">
            <select name="{{ $filter['name'] }}" class="filter-select">
                <option value="">{{ $filter['label'] }}</option>
                @foreach($filter['options'] as $option)
                <option value="{{ $option['value'] }}" {{ request($filter['name']) == $option['value'] ? 'selected' : '' }}>
                    {{ $option['label'] }}
                </option>
                @endforeach
            </select>
        </div>
        @endforeach
        
        <button type="submit" class="btn-filter">Filtrer</button>
        
        @if(request()->anyFilled(array_merge(['search'], array_column($filters, 'name'))))
        <a href="{{ $route }}" class="btn-reset">Reinitialiser</a>
        @endif
    </form>
</div>

<style>
    .filters-bar {
        background: white;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
    }
    .filters-form {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: flex-end;
    }
    .search-group {
        flex: 2;
        min-width: 200px;
    }
    .filter-group {
        flex: 1;
        min-width: 150px;
    }
    .filter-input, .filter-select {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
    }
    .btn-filter {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
    }
    .btn-reset {
        background: #f1f5f9;
        color: #475569;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.85rem;
    }
    @media (max-width: 768px) {
        .filters-form {
            flex-direction: column;
        }
        .search-group, .filter-group {
            width: 100%;
        }
    }
</style>