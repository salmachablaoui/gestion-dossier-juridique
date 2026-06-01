@props(['viewRoute' => null, 'editRoute' => null, 'deleteRoute' => null, 'showEdit' => true, 'showDelete' => true, 'showView' => true, 'canModify' => true])

<div class="action-buttons">
    @if($showView && $viewRoute)
    <a href="{{ $viewRoute }}" class="btn-action btn-view" title="Voir">
        <i class="fas fa-eye"></i>
    </a>
    @endif
    
    @if($showEdit && $editRoute && $canModify)
    <a href="{{ $editRoute }}" class="btn-action btn-edit" title="Modifier">
        <i class="fas fa-edit"></i>
    </a>
    @endif
    
    @if($showDelete && $deleteRoute && $canModify)
    <form action="{{ $deleteRoute }}" method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-action btn-delete" title="Supprimer">
            <i class="fas fa-trash"></i>
        </button>
    </form>
    @endif
</div>

<style>
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
    }
    
    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
        background: transparent;
    }
    
    .btn-view {
        background: #e0f2fe;
        color: #0369a1;
    }
    
    .btn-view:hover {
        background: #bae6fd;
        transform: translateY(-2px);
    }
    
    .btn-edit {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-edit:hover {
        background: #cbd5e1;
        transform: translateY(-2px);
    }
    
    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
        cursor: pointer;
        border: none;
    }
    
    .btn-delete:hover {
        background: #fecaca;
        transform: translateY(-2px);
    }
    
    /* Version responsive */
    @media (max-width: 640px) {
        .btn-action {
            width: 28px;
            height: 28px;
            font-size: 0.75rem;
        }
    }
</style>