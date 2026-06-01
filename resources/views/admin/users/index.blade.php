@extends('layouts.app')

@section('title', 'Gestion des utilisateurs - ANP Legal System')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite('resources/css/users.css')

<div class="users-container">
    
    <!-- SECTION 1 : ADMINISTRATEURS -->
    <div class="user-section">
        <div class="section-header">
            <div class="section-title">
                <div class="section-icon">👑</div>
                <div>
                    <h2>Administrateurs</h2>
                    <span class="section-badge">{{ $admins->total() }} utilisateur(s)</span>
                </div>
            </div>
            <x-buttons.add-button :route="route('admin.users.create', ['role' => 'admin'])" label="Ajouter un administrateur" />
        </div>
        
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $user)
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">{{ substr($user->name, 0, 1) }}</div>
                                <div>
                                    <div class="user-name">{{ $user->name }}</div>
                                    <div class="user-email">{{ $user->email }}</div>
                                </div>
                            </div>
                         </div>
                        <td>{{ $user->email }}</div>
                        <td>{{ $user->phone ?? '-' }}</div>
                        <td><span class="role-badge role-admin">Administrateur</span></div>
                        <td>
                            <x-buttons.action-buttons 
                                :viewRoute="route('admin.users.show', $user->id)"
                                :editRoute="route('admin.users.edit', $user->id)"
                                :deleteRoute="route('admin.users.destroy', $user->id)"
                                :showEdit="true"
                                :showDelete="true"
                                :canModify="true"
                            />
                        </div>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row">
                                <i class="fas fa-users"></i>
                                Aucun administrateur trouvé
                            </div>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($admins->hasPages())
        <div class="pagination">
            {{ $admins->links() }}
        </div>
        @endif
    </div>
    
    <!-- SECTION 2 : JURISTES -->
    <div class="user-section">
        <div class="section-header">
            <div class="section-title">
                <div class="section-icon">⚖️</div>
                <div>
                    <h2>Juristes</h2>
                    <span class="section-badge">{{ $juristes->total() }} utilisateur(s)</span>
                </div>
            </div>
            <x-buttons.add-button :route="route('admin.users.create', ['role' => 'juriste'])" label="Ajouter un juriste" />
        </div>
        
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($juristes as $user)
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">{{ substr($user->name, 0, 1) }}</div>
                                <div>
                                    <div class="user-name">{{ $user->name }}</div>
                                    <div class="user-email">{{ $user->email }}</div>
                                </div>
                            </div>
                        </div>
                        <td>{{ $user->email }}</div>
                        <td>{{ $user->phone ?? '-' }}</div>
                        <td><span class="role-badge role-juriste">Juriste</span></div>
                        <td>
                            <x-buttons.action-buttons 
                                :viewRoute="route('admin.users.show', $user->id)"
                                :editRoute="route('admin.users.edit', $user->id)"
                                :deleteRoute="route('admin.users.destroy', $user->id)"
                                :showEdit="true"
                                :showDelete="true"
                                :canModify="true"
                            />
                        </div>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row">
                                <i class="fas fa-gavel"></i>
                                Aucun juriste trouvé
                            </div>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($juristes->hasPages())
        <div class="pagination">
            {{ $juristes->links() }}
        </div>
        @endif
    </div>
    
    <!-- SECTION 3 : RESPONSABLES SCAN -->
    <div class="user-section">
        <div class="section-header">
            <div class="section-title">
                <div class="section-icon">📄</div>
                <div>
                    <h2>Responsables Scan</h2>
                    <span class="section-badge">{{ $responsablesScan->total() }} utilisateur(s)</span>
                </div>
            </div>
            <x-buttons.add-button :route="route('admin.users.create', ['role' => 'responsable_scan'])" label="Ajouter un responsable scan" />
        </div>
        
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($responsablesScan as $user)
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">{{ substr($user->name, 0, 1) }}</div>
                                <div>
                                    <div class="user-name">{{ $user->name }}</div>
                                    <div class="user-email">{{ $user->email }}</div>
                                </div>
                            </div>
                        </div>
                        <td>{{ $user->email }}</div>
                        <td>{{ $user->phone ?? '-' }}</div>
                        <td><span class="role-badge role-responsable_scan">Responsable Scan</span></div>
                        <td>
                            <x-buttons.action-buttons 
                                :viewRoute="route('admin.users.show', $user->id)"
                                :editRoute="route('admin.users.edit', $user->id)"
                                :deleteRoute="route('admin.users.destroy', $user->id)"
                                :showEdit="true"
                                :showDelete="true"
                                :canModify="true"
                            />
                        </div>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row">
                                <i class="fas fa-scanner"></i>
                                Aucun responsable scan trouvé
                            </div>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($responsablesScan->hasPages())
        <div class="pagination">
            {{ $responsablesScan->links() }}
        </div>
        @endif
    </div>
</div>
@endsection