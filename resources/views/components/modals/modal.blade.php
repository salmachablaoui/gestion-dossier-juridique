@props(['id', 'title' => 'Modal', 'size' => 'md'])

@php
    $maxWidth = [
        'sm' => '400px',
        'md' => '600px',
        'lg' => '800px',
        'xl' => '900px'
    ][$size] ?? '600px';
@endphp

<div id="{{ $id }}" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: {{ $maxWidth }}">
        <div class="modal-header">
            <h3>{{ $title }}</h3>
            <button type="button" class="modal-close" onclick="closeModal('{{ $id }}')">&times;</button>
        </div>
        <div class="modal-body">
            {{ $slot }}
        </div>
        @if(isset($footer))
        <div class="modal-footer">
            {{ $footer }}
        </div>
        @endif
    </div>
</div>

<style>
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }
    .modal-content {
        background: white;
        border-radius: 16px;
        width: 90%;
        overflow: hidden;
        animation: modalFadeIn 0.3s ease;
    }
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    }
    .modal-header h3 {
        margin: 0;
        font-size: 1.1rem;
        color: #1e293b;
    }
    .modal-close {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #94a3b8;
    }
    .modal-body {
        padding: 20px;
        max-height: 60vh;
        overflow-y: auto;
    }
    .modal-footer {
        padding: 16px 20px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
</style>

<script>
    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
    }
    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }
</script>