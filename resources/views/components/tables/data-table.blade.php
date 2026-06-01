@props([
    'headers' => [], 
    'rows' => [], 
    'emptyMessage' => 'Aucune donnee trouvee', 
    'hasActions' => false,
    'title' => 'Liste',
    'icon' => '📁',
    'total' => 0,
    'pagination' => null,
    'addButton' => null,
    'tableClass' => 'data-table',
    'containerClass' => 'data-container'
])

<div class="{{ $containerClass }}">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">{{ $icon }}</div>
            <div>
                <h2>{{ $title }}</h2>
                <span class="section-badge">{{ $total }} élément(s)</span>
            </div>
        </div>
        
        @if(isset($addButton))
        <div class="add-button-container">
            {{ $addButton }}
        </div>
        @endif
    </div>
    
    <div class="table-responsive">
        <table class="{{ $tableClass }}">
            <thead>
                <tr>
                    @foreach($headers as $header)
                    <th>{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @if(isset($rows) && count($rows) > 0)
                    {{ $slot }}
                @else
                    @if(isset($slot) && $slot->isNotEmpty())
                        {{ $slot }}
                    @else
                        <tr>
                            <td colspan="{{ count($headers) }}" class="empty-row">
                                <i class="fas fa-database"></i>
                                {{ $emptyMessage }}
                            </td>
                        </tr>
                    @endif
                @endif
            </tbody>
        </table>
    </div>
    
    @if($pagination)
    <div class="pagination-container">
        {{ $pagination }}
    </div>
    @endif
</div>

<style>
/* ============================================
   DATA TABLE - STYLES GENERIQUES
   ============================================ */

.data-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    border: 1px solid #e2e8f0;
    overflow: hidden;
}

/* Section header */
.section-header {
    padding: 20px 24px;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.section-icon {
    width: 40px;
    height: 40px;
    background: rgba(30,58,110,0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.section-title h2 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
    padding: 0;
    line-height: 1.4;
}

.section-badge {
    background: #e2e8f0;
    color: #475569;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    margin-left: 10px;
    display: inline-block;
    vertical-align: middle;
}

/* Table responsive */
.table-responsive {
    overflow-x: auto;
}

/* Table styles */
.data-table {
    width: 100%;
    min-width: 800px;
    border-collapse: collapse;
}

.data-table th {
    text-align: left;
    padding: 14px 12px;
    background: #f8fafc;
    color: #475569;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #e2e8f0;
    white-space: nowrap;
}

.data-table td {
    padding: 14px 12px;
    color: #334155;
    font-size: 0.85rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.data-table tr:hover {
    background: #f8fafc;
}

/* Centrer la colonne Actions */
.data-table td:last-child,
.data-table th:last-child {
    text-align: center;
}

/* Première colonne alignée à gauche */
.data-table td:first-child,
.data-table th:first-child {
    text-align: left;
}

/* Styles pour les informations utilisateur dans le tableau */
.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.user-avatar {
    width: 38px;
    height: 38px;
    background: linear-gradient(135deg, #1e3a6e, #2952a3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
}

.user-name {
    font-weight: 600;
    color: #1e293b;
}

.user-email {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 2px;
}

/* Styles pour les informations des avocats */
.avocat-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avocat-avatar {
    width: 38px;
    height: 38px;
    background: linear-gradient(135deg, #1e3a6e, #2952a3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
}

.avocat-name {
    font-weight: 600;
    color: #1e293b;
}

.avocat-email {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 2px;
}

/* Badges de rôle */
.role-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.role-admin {
    background: #fef3c7;
    color: #92400e;
}

.role-juriste {
    background: #d1fae5;
    color: #065f46;
}

.role-responsable_scan {
    background: #dbeafe;
    color: #1e40af;
}

/* Badges de statut */
.statut-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.statut-actif {
    background: #d1fae5;
    color: #065f46;
}

.statut-inactif {
    background: #fee2e2;
    color: #991b1b;
}

/* Badges génériques */
.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.badge-success {
    background: #d1fae5;
    color: #065f46;
}

.badge-danger {
    background: #fee2e2;
    color: #991b1b;
}

.badge-warning {
    background: #fef3c7;
    color: #92400e;
}

.badge-primary {
    background: #dbeafe;
    color: #1e40af;
}

.badge-info {
    background: #e0f2fe;
    color: #0369a1;
}

.badge-secondary {
    background: #e2e8f0;
    color: #475569;
}

/* Actions buttons container */
.data-table td .action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
}

/* Empty row */
.empty-row {
    text-align: center;
    padding: 60px !important;
    color: #94a3b8;
}

.empty-row i {
    font-size: 2.5rem;
    display: block;
    margin-bottom: 12px;
    opacity: 0.5;
}

/* Pagination */
.pagination-container {
    padding: 16px 20px;
    display: flex;
    justify-content: flex-end;
    border-top: 1px solid #e2e8f0;
}

.pagination-container nav {
    display: inline-flex;
    gap: 6px;
}

.pagination-container .page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 8px;
    border-radius: 8px;
    background: white;
    border: 1px solid #e2e8f0;
    color: #4a5568;
    text-decoration: none;
    transition: all 0.2s;
}

.pagination-container .page-link:hover {
    background: #eef0f5;
    border-color: #2952a3;
}

.pagination-container .active .page-link {
    background: linear-gradient(135deg, #1e3a6e, #2952a3);
    border-color: #2952a3;
    color: white;
}

/* ============================================
   RESPONSIVE
   ============================================ */

@media (max-width: 768px) {
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        padding: 16px;
    }
    
    .btn-add {
        width: 100%;
        justify-content: center;
    }
    
    .data-table {
        min-width: 700px;
    }
}
</style>