@props(['route' => '#', 'label' => 'Ajouter', 'icon' => true])

<a href="{{ $route }}" {{ $attributes->merge(['class' => 'btn-add']) }}>
    @if($icon)
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="12" y1="5" x2="12" y2="19"/>
        <line x1="5" y1="12" x2="19" y2="12"/>
    </svg>
    @endif
    {{ $label }}
</a>
<style>
    /* ============================================
   ADD BUTTON - STYLES
   ============================================ */

.btn-add {
    background: linear-gradient(135deg, #1e3a6e, #2952a3);
    color: white;
    border: none;
    padding: 8px 18px;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
    white-space: nowrap;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(30,58,110,0.3);
    color: white;
}

.btn-add:active {
    transform: translateY(0);
}

/* Version responsive pour mobile */
@media (max-width: 768px) {
    .btn-add {
        width: 100%;
        justify-content: center;
        padding: 10px 16px;
    }
}
</style>         