@extends('layouts.app')

@section('title', 'Dashboard - ANP Legal System')
@section('page-title', 'Tableau de bord')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }
    
    .stat-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .stat-info h3 {
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 8px;
        font-weight: 500;
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    .stat-icon {
        width: 55px;
        height: 55px;
        background: rgba(30,58,110,0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #1e3a6e;
    }
    
    .welcome-card {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 16px;
        padding: 30px;
        color: #fff;
        margin-bottom: 32px;
    }
    
    .welcome-card h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.8rem;
        margin-bottom: 10px;
    }
    
    .role-badge {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        margin-top: 10px;
    }
</style>

<div class="welcome-card">
    <h1>Bonjour, {{ Auth::user()->name }}</h1>
    <p>Bienvenue sur votre espace de travail ANP Legal System</p>
    <div class="role-badge">{{ ucfirst(Auth::user()->role) }}</div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3>Total dossiers</h3>
            <div class="stat-number">{{ $stats['total_dossiers'] ?? 0 }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-folder-open"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Dossiers en cours</h3>
            <div class="stat-number">{{ $stats['dossiers_encours'] ?? 0 }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-clock"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Dossiers terminés</h3>
            <div class="stat-number">{{ $stats['dossiers_termines'] ?? 0 }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Documents traités</h3>
            <div class="stat-number">{{ $stats['documents_traites'] ?? 0 }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-file-pdf"></i>
        </div>
    </div>
</div>
@endsection