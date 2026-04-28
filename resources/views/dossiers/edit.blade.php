@extends('layouts.app')

@section('title', 'Modifier le dossier - ANP Legal System')
@section('page-title', 'Modifier le dossier')

@section('content')
<style>
    .form-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .form-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 1px solid #e2e8f0;
    }
    
    .form-header h2 {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .form-body {
        padding: 24px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #334155;
        font-size: 0.85rem;
    }
    
    .form-group label .required {
        color: #dc2626;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #1e3a6e;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }
    
    textarea.form-control {
        resize: vertical;
    }
    
    .row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    
    .form-actions {
        padding: 16px 24px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
    }
    
    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .btn-cancel:hover {
        background: #e2e8f0;
    }
    
    @media (max-width: 640px) {
        .row {
            grid-template-columns: 1fr;
            gap: 0;
        }
        
        .form-body {
            padding: 16px;
        }
    }
</style>

<div class="form-container">
    <div class="form-header">
        <h2>Modifier le dossier : {{ $dossier->numero_dossier }}</h2>
    </div>
    
    <form action="{{ route('dossiers.update', $dossier->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-body">
            <div class="row">
                <div class="form-group">
                    <label>Numéro de dossier <span class="required">*</span></label>
                    <input type="text" name="numero_dossier" class="form-control @error('numero_dossier') is-invalid @enderror" value="{{ old('numero_dossier', $dossier->numero_dossier) }}" required>
                    @error('numero_dossier')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label>Affaire <span class="required">*</span></label>
                    <input type="text" name="affaire" class="form-control @error('affaire') is-invalid @enderror" value="{{ old('affaire', $dossier->affaire) }}" required>
                    @error('affaire')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
            <div class="form-group">
                <label>Objet du litige <span class="required">*</span></label>
                <textarea name="objet_litige" rows="3" class="form-control @error('objet_litige') is-invalid @enderror" required>{{ old('objet_litige', $dossier->objet_litige) }}</textarea>
                @error('objet_litige')
                    <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Enjeu financier (DH)</label>
                    <input type="number" step="0.01" name="enjeu_financier" class="form-control @error('enjeu_financier') is-invalid @enderror" value="{{ old('enjeu_financier', $dossier->enjeu_financier) }}">
                    @error('enjeu_financier')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label>Avocat</label>
                    <select name="avocat_id" class="form-control @error('avocat_id') is-invalid @enderror">
                        <option value="">Sélectionner un avocat</option>
                        @foreach($avocats as $avocat)
                            <option value="{{ $avocat->id }}" {{ old('avocat_id', $dossier->avocat_id) == $avocat->id ? 'selected' : '' }}>
                                {{ $avocat->prenom }} {{ $avocat->nom }} - {{ $avocat->specialite ?? 'Généraliste' }}
                            </option>
                        @endforeach
                    </select>
                    @error('avocat_id')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Stade actuel <span class="required">*</span></label>
                    <select name="stade" class="form-control @error('stade') is-invalid @enderror" required>
                        <option value="premiere_instance" {{ old('stade', $dossier->stade) == 'premiere_instance' ? 'selected' : '' }}>Première instance</option>
                        <option value="appel" {{ old('stade', $dossier->stade) == 'appel' ? 'selected' : '' }}>Appel</option>
                        <option value="cassation" {{ old('stade', $dossier->stade) == 'cassation' ? 'selected' : '' }}>Cassation</option>
                    </select>
                    @error('stade')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label>Statut <span class="required">*</span></label>
                    <select name="statut" class="form-control @error('statut') is-invalid @enderror" required>
                        <option value="en_cours" {{ old('statut', $dossier->statut) == 'en_cours' ? 'selected' : '' }}>En cours</option>
                        <option value="suspendu" {{ old('statut', $dossier->statut) == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                        <option value="cloture" {{ old('statut', $dossier->statut) == 'cloture' ? 'selected' : '' }}>Clôturé</option>
                    </select>
                    @error('statut')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Date de création <span class="required">*</span></label>
                    <input type="date" name="date_creation" class="form-control @error('date_creation') is-invalid @enderror" value="{{ old('date_creation', $dossier->date_creation->format('Y-m-d')) }}" required>
                    @error('date_creation')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label>Date de clôture</label>
                    <input type="date" name="date_cloture" class="form-control @error('date_cloture') is-invalid @enderror" value="{{ old('date_cloture', $dossier->date_cloture ? \Carbon\Carbon::parse($dossier->date_cloture)->format('Y-m-d') : '') }}">
                    @error('date_cloture')
                        <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $dossier->notes) }}</textarea>
                @error('notes')
                    <small style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</small>
                @enderror
            </div>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('dossiers.index') }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-save">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection