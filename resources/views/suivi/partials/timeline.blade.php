<div class="timeline">
    @php
        $stadesOrder = [
            'premiere_instance' => ['label' => 'Première instance', 'icon' => 'gavel'],
            'appel' => ['label' => 'Appel', 'icon' => 'balance-scale'],
            'cassation' => ['label' => 'Cassation', 'icon' => 'landmark']
        ];
    @endphp
    
    @foreach($stadesOrder as $key => $info)
        @php
            $stadeObj = $stades[$key] ?? null;
            $isActive = ($dossier->stade === $key);
            $isCompleted = $stadeObj && $stadeObj->statut === 'termine';
            $statusClass = $isCompleted ? 'completed' : ($isActive ? 'active' : 'pending');
            $statusText = $isCompleted ? 'Terminé' : ($isActive ? 'En cours' : 'En attente');
            $statusBadgeClass = $isCompleted ? 'status-completed' : ($isActive ? 'status-current' : 'status-pending');
        @endphp
        <div class="timeline-step {{ $statusClass }}" onclick="scrollToStade('{{ $key }}')">
            <div class="step-icon">
                <i class="fas fa-{{ $info['icon'] }}"></i>
            </div>
            <div class="step-title">{{ $info['label'] }}</div>
            <span class="step-status {{ $statusBadgeClass }}">{{ $statusText }}</span>
            @if($isActive && !$isCompleted && $stadeObj)
                <button class="btn-complete-stade" onclick="event.stopPropagation(); completeStade({{ $stadeObj->id }})">
                    <i class="fas fa-check"></i> Terminer ce stade
                </button>
            @endif
        </div>
        @if(!$loop->last)
            <div class="timeline-connector {{ $isCompleted ? 'completed' : '' }}"></div>
        @endif
    @endforeach
</div>

<style>
    .timeline {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 40px;
        flex-wrap: wrap;
        gap: 0;
    }
    
    .timeline-step {
        flex: 1;
        text-align: center;
        background: white;
        border-radius: 12px;
        padding: 20px 16px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        z-index: 2;
    }
    
    .timeline-step.active {
        border-color: #1e3a6e;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
        box-shadow: 0 4px 12px rgba(30,58,110,0.15);
    }
    
    .timeline-step.completed {
        border-color: #10b981;
        background: #f0fdf4;
    }
    
    .timeline-connector {
        flex: 0.3;
        height: 2px;
        background: #e2e8f0;
        margin: 0 8px;
    }
    
    .timeline-connector.completed {
        background: #10b981;
    }
    
    .step-icon {
        font-size: 2rem;
        margin-bottom: 12px;
        color: #1e3a6e;
    }
    
    .timeline-step.completed .step-icon {
        color: #10b981;
    }
    
    .step-title {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
    }
    
    .step-status {
        font-size: 0.7rem;
        padding: 4px 10px;
        border-radius: 20px;
        display: inline-block;
        margin-top: 8px;
    }
    
    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-current {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .status-completed {
        background: #d1fae5;
        color: #065f46;
    }
    
    .btn-complete-stade {
        display: block;
        margin-top: 12px;
        padding: 6px 12px;
        background: #10b981;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.7rem;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .btn-complete-stade:hover {
        background: #059669;
        transform: translateY(-2px);
    }
    
    @media (max-width: 768px) {
        .timeline {
            flex-direction: column;
        }
        
        .timeline-connector {
            display: none;
        }
        
        .timeline-step {
            width: 100%;
            margin-bottom: 12px;
        }
    }
</style>