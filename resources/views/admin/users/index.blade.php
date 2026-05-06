@extends('layouts.app')

@section('title', 'Gestion des utilisateurs - ANP Legal System')
@section('page-title', 'Gestion des utilisateurs')

@section('content')
<style>
    .users-container {
        display: flex;
        flex-direction: column;
        gap: 32px;
    }
    
    .user-section {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    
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
        font-size: 1.2rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .section-badge {
        background: #e2e8f0;
        color: #475569;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
    }
    
    .search-container {
        padding: 16px 20px;
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .search-box {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 16px;
        transition: all 0.3s ease;
    }
    
    .search-box:focus-within {
        border-color: #1e3a6e;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }
    
    .search-icon {
        color: #94a3b8;
        font-size: 1.1rem;
    }
    
    .search-input {
        flex: 1;
        border: none;
        background: transparent;
        padding: 8px 0;
        font-size: 0.85rem;
        outline: none;
        color: #334155;
    }
    
    .search-input::placeholder {
        color: #94a3b8;
    }
    
    .search-clear {
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px;
        font-size: 1.1rem;
        display: none;
    }
    
    .search-clear:hover {
        color: #475569;
    }
    
    .users-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .users-table th {
        text-align: left;
        padding: 16px 20px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .users-table td {
        padding: 16px 20px;
        color: #334155;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .users-table tr:hover {
        background: #f8fafc;
    }
    
    .user-avatar {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.85rem;
    }
    
    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .user-name {
        font-weight: 600;
        color: #1e293b;
    }
    
    .user-email {
        font-size: 0.75rem;
        color: #94a3b8;
        margin-top: 2px;
    }
    
    .role-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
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
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-view, .btn-edit, .btn-delete {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
    }
    
    .btn-view {
        background: #e0f2fe;
        color: #0369a1;
    }
    
    .btn-view:hover {
        background: #bae6fd;
    }
    
    .btn-edit {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-edit:hover {
        background: #cbd5e1;
    }
    
    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .btn-delete:hover {
        background: #fecaca;
    }
    
    .empty-row {
        text-align: center;
        padding: 40px !important;
        color: #94a3b8;
    }
    
    .pagination {
        padding: 16px 20px;
        display: flex;
        justify-content: flex-end;
        border-top: 1px solid #e2e8f0;
    }
    
    @media (max-width: 768px) {
        .users-table {
            display: block;
            overflow-x: auto;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .action-buttons {
            flex-wrap: wrap;
        }
    }
</style>

<div class="users-container">
    
    <!-- SECTION 1 : ADMINISTRATEURS -->
    <div class="user-section">
        <div class="section-header">
            <div class="section-title">
                <div class="section-icon">AD</div>
                <div>
                    <h2>Administrateurs</h2>
                    <span class="section-badge">{{ $admins->total() }} utilisateur(s)</span>
                </div>
            </div>
            <button class="btn-add" onclick="openAddModal('admin')">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Ajouter un administrateur
            </button>
        </div>
        
        <!-- Filtre de recherche pour administrateurs -->
        <div class="search-container">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" 
                       class="search-input" 
                       id="searchAdmin" 
                       placeholder="Rechercher par nom ou email..."
                       onkeyup="filterTable('adminTable', this.value)">
                <button class="search-clear" id="clearAdmin" onclick="clearSearch('searchAdmin', 'adminTable')">✕</button>
            </div>
        </div>
        
        <table class="users-table" id="adminTable">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Telephone</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $user)
                <tr data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}">
                    <td>
                        <div class="user-info">
                            <div class="user-avatar">{{ substr($user->name, 0, 1) }}</div>
                            <div>
                                <div class="user-name">{{ $user->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>
                        <span class="role-badge role-admin">Administrateur</span>
                    </td>
                    <td class="action-buttons">
                        <button class="btn-view" onclick="showUser({{ $user->id }})">Voir</button>
                        <button class="btn-edit" onclick="openEditModal({{ $user->id }})">Modifier</button>
                        <button class="btn-delete" onclick="deleteUser({{ $user->id }})">Supprimer</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-row">Aucun administrateur trouve</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">
            {{ $admins->links() }}
        </div>
    </div>
    
    <!-- SECTION 2 : JURISTES -->
    <div class="user-section">
        <div class="section-header">
            <div class="section-title">
                <div class="section-icon">JU</div>
                <div>
                    <h2>Juristes</h2>
                    <span class="section-badge">{{ $juristes->total() }} utilisateur(s)</span>
                </div>
            </div>
            <button class="btn-add" onclick="openAddModal('juriste')">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Ajouter un juriste
            </button>
        </div>
        
        <!-- Filtre de recherche pour juristes -->
        <div class="search-container">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" 
                       class="search-input" 
                       id="searchJuriste" 
                       placeholder="Rechercher par nom ou email..."
                       onkeyup="filterTable('juristeTable', this.value)">
                <button class="search-clear" id="clearJuriste" onclick="clearSearch('searchJuriste', 'juristeTable')">✕</button>
            </div>
        </div>
        
        <table class="users-table" id="juristeTable">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Telephone</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($juristes as $user)
                <tr data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}">
                    <td>
                        <div class="user-info">
                            <div class="user-avatar">{{ substr($user->name, 0, 1) }}</div>
                            <div>
                                <div class="user-name">{{ $user->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>
                        <span class="role-badge role-juriste">Juriste</span>
                    </td>
                    <td class="action-buttons">
                        <button class="btn-view" onclick="showUser({{ $user->id }})">Voir</button>
                        <button class="btn-edit" onclick="openEditModal({{ $user->id }})">Modifier</button>
                        <button class="btn-delete" onclick="deleteUser({{ $user->id }})">Supprimer</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-row">Aucun juriste trouve</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">
            {{ $juristes->links() }}
        </div>
    </div>
    
    <!-- SECTION 3 : RESPONSABLES SCAN -->
    <div class="user-section">
        <div class="section-header">
            <div class="section-title">
                <div class="section-icon">RS</div>
                <div>
                    <h2>Responsables Scan</h2>
                    <span class="section-badge">{{ $responsablesScan->total() }} utilisateur(s)</span>
                </div>
            </div>
            <button class="btn-add" onclick="openAddModal('responsable_scan')">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Ajouter un responsable scan
            </button>
        </div>
        
        <!-- Filtre de recherche pour responsables scan -->
        <div class="search-container">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" 
                       class="search-input" 
                       id="searchScan" 
                       placeholder="Rechercher par nom ou email..."
                       onkeyup="filterTable('scanTable', this.value)">
                <button class="search-clear" id="clearScan" onclick="clearSearch('searchScan', 'scanTable')">✕</button>
            </div>
        </div>
        
        <table class="users-table" id="scanTable">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Telephone</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($responsablesScan as $user)
                <tr data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}">
                    <td>
                        <div class="user-info">
                            <div class="user-avatar">{{ substr($user->name, 0, 1) }}</div>
                            <div>
                                <div class="user-name">{{ $user->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>
                        <span class="role-badge role-responsable_scan">Responsable Scan</span>
                    </td>
                    <td class="action-buttons">
                        <button class="btn-view" onclick="showUser({{ $user->id }})">Voir</button>
                        <button class="btn-edit" onclick="openEditModal({{ $user->id }})">Modifier</button>
                        <button class="btn-delete" onclick="deleteUser({{ $user->id }})">Supprimer</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-row">Aucun responsable scan trouve</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">
            {{ $responsablesScan->links() }}
        </div>
    </div>
</div>

<!-- MODAL AJOUT/MODIFICATION -->
<div id="userModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Ajouter un utilisateur</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <form id="userForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">
            <input type="hidden" name="user_id" id="userId">
            <input type="hidden" name="role" id="roleField">
            
            <div class="form-group">
                <label>Nom complet *</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Telephone</label>
                <input type="tel" name="phone" id="phone" class="form-control">
            </div>
            
            <div class="form-group" id="passwordGroup">
                <label>Mot de passe <span id="passwordRequired">*</span></label>
                <input type="password" name="password" id="password" class="form-control">
                <small id="passwordHelp">Laisser vide pour ne pas modifier</small>
            </div>
            
            <div class="form-group" id="passwordConfirmationGroup">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Annuler</button>
                <button type="submit" class="btn-save">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL VISUALISATION -->
<div id="showModal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3>Details de l'utilisateur</h3>
            <button class="modal-close" onclick="closeShowModal()">&times;</button>
        </div>
        <div class="show-content" id="showContent">
            <div class="show-avatar" id="showAvatar"></div>
            <div class="show-field">
                <label>Nom complet</label>
                <p id="showName"></p>
            </div>
            <div class="show-field">
                <label>Email</label>
                <p id="showEmail"></p>
            </div>
            <div class="show-field">
                <label>Telephone</label>
                <p id="showPhone"></p>
            </div>
            <div class="show-field">
                <label>Role</label>
                <p id="showRole"></p>
            </div>
            <div class="show-field">
                <label>Date de creation</label>
                <p id="showCreatedAt"></p>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="closeShowModal()">Fermer</button>
        </div>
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
        z-index: 2000;
    }
    
    .modal-content {
        background: white;
        border-radius: 16px;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
    }
    
    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .modal-header h3 {
        font-size: 1.2rem;
        color: #1e293b;
    }
    
    .modal-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #94a3b8;
    }
    
    .form-group {
        padding: 12px 24px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        color: #334155;
        font-size: 0.85rem;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #1e3a6e;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }
    
    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
    
    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
    }
    
    small {
        display: block;
        margin-top: 4px;
        color: #94a3b8;
        font-size: 0.7rem;
    }
    
    /* Styles pour le modal de visualisation */
    .show-avatar {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
        font-weight: 600;
        margin: 20px auto;
    }
    
    .show-field {
        padding: 12px 24px;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .show-field label {
        display: block;
        font-size: 0.7rem;
        color: #94a3b8;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .show-field p {
        font-size: 0.9rem;
        color: #1e293b;
        font-weight: 500;
    }
</style>

<script>
    let currentRole = '';
    
    // Fonction de filtrage des tableaux
    function filterTable(tableId, searchTerm) {
        const table = document.getElementById(tableId);
        const rows = table.getElementsByTagName('tr');
        let hasVisibleRows = false;
        
        searchTerm = searchTerm.toLowerCase();
        
        // Afficher/masquer le bouton de clear
        const searchInput = document.getElementById(tableId === 'adminTable' ? 'searchAdmin' : (tableId === 'juristeTable' ? 'searchJuriste' : 'searchScan'));
        const clearButton = searchInput.nextElementSibling;
        
        if (searchTerm.length > 0) {
            clearButton.style.display = 'block';
        } else {
            clearButton.style.display = 'none';
        }
        
        // Parcourir toutes les lignes (sauter l'en-tête)
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const name = row.getAttribute('data-name') || '';
            const email = row.getAttribute('data-email') || '';
            
            if (name.includes(searchTerm) || email.includes(searchTerm)) {
                row.style.display = '';
                hasVisibleRows = true;
            } else {
                row.style.display = 'none';
            }
        }
        
        // Gérer l'affichage du message "aucun resultat"
        let emptyMessage = document.getElementById(tableId + '-empty-message');
        if (!hasVisibleRows) {
            if (!emptyMessage) {
                emptyMessage = document.createElement('tr');
                emptyMessage.id = tableId + '-empty-message';
                emptyMessage.innerHTML = '<td colspan="5" class="empty-row">Aucun utilisateur trouve</td>';
                table.querySelector('tbody').appendChild(emptyMessage);
            } else {
                emptyMessage.style.display = '';
            }
        } else if (emptyMessage) {
            emptyMessage.style.display = 'none';
        }
    }
    
    // Fonction pour effacer la recherche
    function clearSearch(inputId, tableId) {
        const searchInput = document.getElementById(inputId);
        searchInput.value = '';
        filterTable(tableId, '');
        searchInput.focus();
    }
    
    function openAddModal(role) {
        currentRole = role;
        document.getElementById('modalTitle').innerText = 'Ajouter un ' + getRoleLabel(role);
        document.getElementById('roleField').value = role;
        document.getElementById('userForm').action = '{{ route("admin.users.store") }}';
        document.getElementById('methodField').value = 'POST';
        document.getElementById('userId').value = '';
        document.getElementById('name').value = '';
        document.getElementById('email').value = '';
        document.getElementById('phone').value = '';
        document.getElementById('password').value = '';
        document.getElementById('password').required = true;
        document.getElementById('passwordRequired').innerHTML = '*';
        document.getElementById('passwordHelp').innerHTML = 'Minimum 8 caracteres';
        document.getElementById('password_confirmation').value = '';
        document.getElementById('passwordGroup').style.display = 'block';
        document.getElementById('passwordConfirmationGroup').style.display = 'block';
        document.getElementById('userModal').style.display = 'flex';
    }
    
    function openEditModal(userId) {
        fetch(`/admin/users/${userId}/edit`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').innerText = 'Modifier ' + data.user.name;
            document.getElementById('roleField').value = data.user.role;
            document.getElementById('userForm').action = `/admin/users/${userId}`;
            document.getElementById('methodField').value = 'PUT';
            document.getElementById('userId').value = userId;
            document.getElementById('name').value = data.user.name;
            document.getElementById('email').value = data.user.email;
            document.getElementById('phone').value = data.user.phone || '';
            document.getElementById('password').value = '';
            document.getElementById('password').required = false;
            document.getElementById('passwordRequired').innerHTML = ' (optionnel)';
            document.getElementById('passwordHelp').innerHTML = 'Laisser vide pour conserver le mot de passe actuel';
            document.getElementById('password_confirmation').value = '';
            document.getElementById('passwordGroup').style.display = 'block';
            document.getElementById('passwordConfirmationGroup').style.display = 'block';
            document.getElementById('userModal').style.display = 'flex';
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement des donnees');
        });
    }
    
    function showUser(userId) {
        fetch(`/admin/users/${userId}/edit`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            const user = data.user;
            document.getElementById('showAvatar').innerHTML = user.name.charAt(0);
            document.getElementById('showName').innerHTML = user.name;
            document.getElementById('showEmail').innerHTML = user.email;
            document.getElementById('showPhone').innerHTML = user.phone || 'Non renseigne';
            document.getElementById('showRole').innerHTML = getRoleLabel(user.role);
            document.getElementById('showCreatedAt').innerHTML = new Date(user.created_at).toLocaleDateString('fr-FR');
            document.getElementById('showModal').style.display = 'flex';
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement des donnees');
        });
    }
    
    function closeModal() {
        document.getElementById('userModal').style.display = 'none';
    }
    
    function closeShowModal() {
        document.getElementById('showModal').style.display = 'none';
    }
    
    function deleteUser(userId) {
        if (confirm('Etes-vous sur de vouloir supprimer cet utilisateur ? Cette action est irreversible.')) {
            fetch(`/admin/users/${userId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Erreur lors de la suppression');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors de la suppression');
            });
        }
    }
    
    function getRoleLabel(role) {
        const labels = {
            'admin': 'Administrateur',
            'juriste': 'Juriste',
            'responsable_scan': 'Responsable Scan'
        };
        return labels[role] || role;
    }
    
    // Fermer les modals en cliquant en dehors
    window.onclick = function(event) {
        const userModal = document.getElementById('userModal');
        const showModal = document.getElementById('showModal');
        if (event.target === userModal) {
            closeModal();
        }
        if (event.target === showModal) {
            closeShowModal();
        }
    }
</script>
@endsection