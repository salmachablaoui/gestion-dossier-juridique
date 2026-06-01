@extends('layouts.app')

@section('title', 'Détails utilisateur - ANP Legal System')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite('resources/css/users.css')

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <div class="details-avatar">{{ substr($user->name, 0, 1) }}</div>
            <div>
                <h1>{{ $user->name }}</h1>
                <span class="role-badge 
                    @if($user->role == 'admin') role-admin
                    @elseif($user->role == 'juriste') role-juriste
                    @else role-responsable_scan
                    @endif">
                    {{ $user->role == 'admin' ? 'Administrateur' : ($user->role == 'juriste' ? 'Juriste' : 'Responsable Scan') }}
                </span>
            </div>
        </div>
        
        <div class="info-grid">
            <div class="info-field">
                <label><i class="fas fa-envelope"></i> Email</label>
                <p>{{ $user->email }}</p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-phone"></i> Téléphone</label>
                <p>{{ $user->phone ?? 'Non renseigné' }}</p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-calendar-alt"></i> Date de création</label>
                <p>{{ $user->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="info-field">
                <label><i class="fas fa-clock"></i> Dernière modification</label>
                <p>{{ $user->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        
        <div class="details-actions">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-primary">Modifier</a>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection