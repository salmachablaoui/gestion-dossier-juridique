@extends('layouts.app')

@section('title', 'Détails utilisateur - ANP Legal System')
@section('page-title', 'Détails de l\'utilisateur')

@section('content')
<div class="container" style="max-width: 800px; margin: 0 auto;">
    <div class="card" style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div class="card-header" style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px;">
            <div class="avatar" style="width: 80px; height: 80px; background: linear-gradient(135deg, #1e3a6e, #2952a3); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: 600;">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div>
                <h1 style="font-size: 1.5rem; color: #1e293b;">{{ $user->name }}</h1>
                <span class="role-badge role-{{ $user->role }}">
                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                </span>
            </div>
        </div>
        
        <div class="info-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Email</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $user->email }}</p>
            </div>
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Téléphone</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $user->phone ?? 'Non renseigné' }}</p>
            </div>
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Date de création</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $user->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="info-field">
                <label style="display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Dernière modification</label>
                <p style="font-size: 1rem; color: #1e293b;">{{ $user->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        
        <div class="actions" style="margin-top: 30px; display: flex; gap: 15px; justify-content: flex-end;">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-edit" style="background: #e2e8f0; color: #475569; padding: 10px 20px; border-radius: 8px; text-decoration: none;">Modifier</a>
            <a href="{{ route('admin.users.index') }}" class="btn-cancel" style="background: #f1f5f9; color: #475569; padding: 10px 20px; border-radius: 8px; text-decoration: none;">Retour</a>
        </div>
    </div>
</div>

<style>
    .role-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 8px;
    }
    .role-admin { background: #fef3c7; color: #92400e; }
    .role-juriste { background: #d1fae5; color: #065f46; }
    .role-responsable_scan { background: #dbeafe; color: #1e40af; }
</style>
@endsection