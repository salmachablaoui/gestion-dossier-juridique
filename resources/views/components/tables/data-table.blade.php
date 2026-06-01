@props(['headers' => [], 'rows' => [], 'emptyMessage' => 'Aucune donnee trouvee', 'hasActions' => false])

<div class="dossiers-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">{{ $icon ?? '📁' }}</div>
            <div>
                <h2>{{ $title ?? 'Liste des dossiers juridiques' }}</h2>
                <span class="section-badge">{{ $total ?? 0 }} dossier(s)</span>
            </div>
        </div>
        
        @if(isset($addButton))
        <div class="add-button-container">
            {{ $addButton }}
        </div>
        @endif
    </div>
    
    <table class="dossiers-table">
        <thead>
            <tr>
                @foreach($headers as $header)
                <th class="text-center">{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @if(count($rows) > 0)
                {{ $slot }}
            @else
            <tr>
                <td colspan="{{ count($headers) }}" class="empty-row">{{ $emptyMessage }}</td>
            </tr>
            @endif
        </tbody>
    </table>
    
    @if(isset($pagination) && $pagination)
    <div class="pagination">
        {{ $pagination }}
    </div>
    @endif
</div>

<style>
    /* ============================================
       DATA TABLE - STYLES COMPLETS
       ============================================ */
    
    .dossiers-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow-x: auto;
        overflow-y: hidden;
    }
    
    /* Section header avec le titre */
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
    
    /* Bouton d'ajout */
    .btn-add {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 8px 18px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        text-decoration: none;
        white-space: nowrap;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
        color: white;
    }
    
    /* Table */
    .dossiers-table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
    }
    
    /* En-têtes du tableau - TOUS centrés */
    .dossiers-table th {
        text-align: center;
        padding: 14px 8px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }
    
    /* Cellules du tableau */
    .dossiers-table td {
        padding: 14px 8px;
        color: #334155;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    /* Centrer la première colonne (N° Dossier) */
    .dossiers-table td:first-child,
    .dossiers-table th:first-child {
        text-align: center;
    }
    
    /* Centrer la dernière colonne (Actions) */
    .dossiers-table td:last-child,
    .dossiers-table th:last-child {
        text-align: center;
    }
    
    /* Centrer les colonnes Statut et Stade (index 5 et 6 en partant de 1) */
    .dossiers-table td:nth-child(5),
    .dossiers-table th:nth-child(5),
    .dossiers-table td:nth-child(6),
    .dossiers-table th:nth-child(6) {
        text-align: center;
    }
    
    /* Badges dans les cellules */
    .dossiers-table td .badge,
    .dossiers-table td .status-badge,
    .dossiers-table td .stade-badge,
    .dossiers-table td .badge-stade,
    .dossiers-table td .badge-statut {
        display: inline-block;
        text-align: center;
        margin: 0 auto;
    }
    
    /* Actions buttons container */
    .dossiers-table td .action-buttons {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
    }
    
    /* Action buttons individuels */
    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 500;
        cursor: pointer;
        border: none;
        text-decoration: none;
        font-family: inherit;
        min-width: 60px;
    }
    
    .action-icon {
        width: 12px;
        height: 12px;
        stroke: white;
    }
    
    .action-text {
        font-size: 0.65rem;
        font-weight: 500;
        color: white;
    }
    
    .action-view {
        background: #1e3a6e;
        color: white;
    }
    
    .action-edit {
        background: #6c757d;
        color: white;
    }
    
    .action-delete {
        background: #dc3545;
        color: white;
        cursor: pointer;
        border: none;
    }
    
    /* Hover sur les lignes */
    .dossiers-table tr:hover {
        background: #f8fafc;
    }
    
    /* Numero de dossier */
    .numero-dossier {
        font-weight: 600;
        color: #1e3a6e;
        white-space: nowrap;
        display: inline-block;
    }
    
    /* Empty row */
    .empty-row {
        text-align: center;
        padding: 40px !important;
        color: #94a3b8;
    }
    
    /* Pagination */
    .pagination {
        padding: 16px 20px;
        display: flex;
        justify-content: flex-end;
        border-top: 1px solid #e2e8f0;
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
        
        .dossiers-table {
            min-width: 700px;
        }
        
        .action-buttons {
            flex-direction: column;
            gap: 4px;
        }
        
        .action-btn {
            width: 100%;
            justify-content: center;
        }
    }
    
    @media (max-width: 640px) {
        .action-text {
            display: none;
        }
        
        .action-btn {
            width: 32px;
            height: 32px;
            padding: 0;
            min-width: auto;
        }
        
        .action-icon {
            width: 16px;
            height: 16px;
            margin: 0;
        }
    }
</style>