@extends('layouts.app')

@section('title', 'Notifications - ANP Legal System')
@section('page-title', 'Centre de notifications')

@section('content')
<style>
    /* ============================================
       STYLE MODERNE & PROFESSIONNEL - NOTIFICATIONS
    ============================================ */
    
    .notifications-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    /* En-tête avec statistiques - Version simplifiée */
    .notifications-header {
        margin-bottom: 30px;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }
    
    .stat-box {
        background: white;
        border-radius: 12px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    
    .stat-box:hover {
        border-color: #cbd5e1;
        background: #fafcff;
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        background: #f1f5f9;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-icon svg {
        width: 24px;
        height: 24px;
        stroke: #1e3a6e;
        stroke-width: 1.8;
    }
    
    .stat-info {
        flex: 1;
    }
    
    .stat-info h4 {
        font-size: 0.7rem;
        font-weight: 600;
        color: #64748b;
        margin: 0 0 6px 0;
        letter-spacing: 0.5px;
    }
    
    .stat-info .number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1;
    }
    
    /* Filtres - Version onglets simplifiée */
    .tabs-container {
        background: #f8fafc;
        border-radius: 12px;
        padding: 4px;
        display: inline-flex;
        border: 1px solid #e2e8f0;
    }
    
    .tab-btn {
        padding: 8px 24px;
        border: none;
        background: transparent;
        font-size: 0.85rem;
        font-weight: 500;
        color: #64748b;
        cursor: pointer;
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    
    .tab-btn:hover {
        color: #1e3a6e;
        background: #ffffff;
    }
    
    .tab-btn.active {
        background: white;
        color: #1e3a6e;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    /* Liste des notifications */
    .notifications-list {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    
    .notification-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        background: white;
    }
    
    .notification-item:last-child {
        border-bottom: none;
    }
    
    .notification-item:hover {
        background: #fafcff;
    }
    
    /* Indicateur de non lu */
    .unread-indicator {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: #1e3a6e;
        border-radius: 0 2px 2px 0;
    }
    
    .notification-item {
        position: relative;
    }
    
    /* Icône */
    .notification-icon {
        width: 44px;
        height: 44px;
        background: #f1f5f9;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .notification-icon svg {
        width: 22px;
        height: 22px;
        stroke: #1e3a6e;
        stroke-width: 1.8;
    }
    
    /* Contenu */
    .notification-content {
        flex: 1;
    }
    
    .notification-header {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 6px;
    }
    
    .notification-title {
        font-weight: 600;
        font-size: 0.95rem;
        color: #1e293b;
    }
    
    .notification-badge {
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 600;
    }
    
    .badge-document { background: #dbeafe; color: #1e40af; }
    .badge-dossier { background: #e0e7ff; color: #3730a3; }
    .badge-seance { background: #fef3c7; color: #92400e; }
    .badge-validation { background: #d1fae5; color: #065f46; }
    .badge-rejet { background: #fee2e2; color: #991b1b; }
    .badge-info { background: #f1f5f9; color: #475569; }
    
    .notification-message {
        color: #475569;
        font-size: 0.85rem;
        line-height: 1.5;
        margin-bottom: 8px;
    }
    
    .notification-time {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 0.7rem;
        color: #94a3b8;
    }
    
    .notification-time svg {
        width: 12px;
        height: 12px;
        stroke: #94a3b8;
    }
    
    /* Actions */
    .notification-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    
    .action-btn {
        background: transparent;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        color: #64748b;
    }
    
    .action-btn:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #1e3a6e;
    }
    
    .action-btn svg {
        width: 14px;
        height: 14px;
        stroke: #64748b;
    }
    
    .action-btn:hover svg {
        stroke: #1e3a6e;
    }
    
    /* Bouton tout marquer */
    .mark-all-container {
        padding: 16px 24px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
    }
    
    .btn-mark-all {
        background: transparent;
        border: 1px solid #e2e8f0;
        padding: 8px 20px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 500;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-mark-all:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        color: #1e3a6e;
    }
    
    .btn-mark-all svg {
        width: 14px;
        height: 14px;
        stroke: #475569;
    }
    
    .btn-mark-all:hover svg {
        stroke: #1e3a6e;
    }
    
    /* État vide */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    
    .empty-icon {
        width: 80px;
        height: 80px;
        background: #f8fafc;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    
    .empty-icon svg {
        width: 40px;
        height: 40px;
        stroke: #94a3b8;
    }
    
    .empty-state h3 {
        font-size: 1rem;
        font-weight: 500;
        color: #475569;
        margin-bottom: 6px;
    }
    
    .empty-state p {
        color: #94a3b8;
        font-size: 0.8rem;
    }
    
    /* Pagination */
    .pagination {
        padding: 16px 24px;
        display: flex;
        justify-content: flex-end;
        border-top: 1px solid #e2e8f0;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        
        .notification-item {
            flex-direction: column;
            padding: 16px;
        }
        
        .notification-actions {
            width: 100%;
            justify-content: flex-end;
            margin-top: 8px;
        }
        
        .tabs-container {
            width: 100%;
            display: flex;
        }
        
        .tab-btn {
            flex: 1;
            text-align: center;
        }
        
        .mark-all-container {
            justify-content: center;
        }
    }
</style>

<div class="notifications-wrapper">
    
    <!-- En-tête avec statistiques -->
    <div class="notifications-header">
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <h4>TOTAL</h4>
                    <div class="number">{{ $totalCount ?? $notifications->total() }}</div>
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <circle cx="12" cy="16" r="0.5" fill="currentColor"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <h4>NON LUES</h4>
                    <div class="number">{{ $unreadCount }}</div>
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <h4>LUES</h4>
                    <div class="number">{{ ($totalCount ?? $notifications->total()) - $unreadCount }}</div>
                </div>
            </div>
        </div>
        
        <!-- Filtres sous forme d'onglets -->
        <div class="tabs-container">
            <button class="tab-btn {{ !request()->get('type') ? 'active' : '' }}" onclick="window.location.href='{{ route('notifications.index') }}'">
                Toutes
            </button>
            <button class="tab-btn {{ request()->get('type') === 'unread' ? 'active' : '' }}" onclick="window.location.href='{{ route('notifications.index', ['type' => 'unread']) }}'">
                Non lues
                @if($unreadCount > 0)
                    <span style="margin-left: 6px; background: #e2e8f0; padding: 2px 6px; border-radius: 20px; font-size: 0.65rem;">{{ $unreadCount }}</span>
                @endif
            </button>
        </div>
    </div>
    
    <!-- Liste des notifications -->
    <div class="notifications-list">
        @forelse($notifications as $notification)
        <div class="notification-item" data-id="{{ $notification->id }}">
            @if(is_null($notification->read_at))
                <div class="unread-indicator"></div>
            @endif
            
            <div class="notification-icon">
                @php
                    $icon = match($notification->data['type'] ?? 'default') {
                        'document' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>',
                        'dossier' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>',
                        'seance' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/></svg>',
                        'validation' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg>',
                        'rejet' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
                        default => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>'
                    };
                @endphp
                {!! $icon !!}
            </div>
            
            <div class="notification-content">
                <div class="notification-header">
                    <span class="notification-title">{{ $notification->data['title'] ?? 'Notification' }}</span>
                    @php
                        $typeClass = match($notification->data['type'] ?? 'default') {
                            'document' => 'badge-document',
                            'dossier' => 'badge-dossier',
                            'seance' => 'badge-seance',
                            'validation' => 'badge-validation',
                            'rejet' => 'badge-rejet',
                            default => 'badge-info'
                        };
                        $typeLabel = match($notification->data['type'] ?? 'default') {
                            'document' => 'Document',
                            'dossier' => 'Dossier',
                            'seance' => 'Séance',
                            'validation' => 'Validé',
                            'rejet' => 'Rejeté',
                            default => 'Info'
                        };
                    @endphp
                    <span class="notification-badge {{ $typeClass }}">{{ $typeLabel }}</span>
                </div>
                <div class="notification-message">{{ $notification->data['message'] ?? 'Nouvelle notification' }}</div>
                <div class="notification-time">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    {{ $notification->created_at->diffForHumans() }}
                </div>
            </div>
            
            <div class="notification-actions">
                @if(is_null($notification->read_at))
                    <button class="action-btn" onclick="markAsRead({{ $notification->id }})">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Marquer lu
                    </button>
                @endif
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
            </div>
            <h3>Aucune notification</h3>
            <p>Vous êtes à jour</p>
        </div>
        @endforelse
        
        @if($notifications->count() > 0)
        <div class="mark-all-container">
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn-mark-all" onclick="return confirm('Marquer toutes les notifications comme lues ?')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    Tout marquer comme lu
                </button>
            </form>
        </div>
        @endif
        
        @if($notifications->hasPages())
        <div class="pagination">
            {{ $notifications->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    function markAsRead(notificationId) {
        fetch(`/notifications/${notificationId}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
        });
    }
</script>
@endsection