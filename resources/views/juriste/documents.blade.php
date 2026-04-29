@extends('layouts.app')

@section('title', 'Documents à valider - ANP Legal System')
@section('page-title', 'Validation des documents')

@section('content')
<div class="container">
    <div class="documents-list">
        @forelse($documents as $document)
        <div class="document-card">
            <div class="document-info">
                <h3>{{ $document->dossier->numero_dossier }} - {{ $document->type_label }}</h3>
                <p>{{ $document->description }}</p>
                <p>Pages: {{ $document->nombre_pages ?? '-' }} | Scanné par: {{ $document->scanneur->name ?? 'N/A' }}</p>
            </div>
            <div class="document-actions">
                <a href="{{ Storage::url($document->chemin_fichier) }}" target="_blank" class="btn-view">Voir</a>
                <button class="btn-valider" onclick="validerDocument({{ $document->id }})">Valider</button>
                <button class="btn-rejeter" onclick="rejeterDocument({{ $document->id }})">Rejeter</button>
            </div>
        </div>
        @empty
        <p>Aucun document en attente de validation</p>
        @endforelse
    </div>
</div>
@endsection