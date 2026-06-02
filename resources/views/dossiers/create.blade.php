@extends('layouts.app')

@section('title', 'Nouveau dossier - ANP Legal System')
@section('page-title', 'Nouveau dossier')

@section('content')
@vite('resources/css/dossiers.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="form-container">
    <div class="form-header">
        <h2>Nouveau dossier juridique</h2>
    </div>
    
    <form action="{{ route('dossiers.store') }}" method="POST">
        @csrf
        
        <div class="form-body">
            <div class="row">
                <div class="form-group">
                    <label>Numéro de dossier <span class="required">*</span></label>
                    <input type="text" name="numero_dossier" class="form-control @error('numero_dossier') is-invalid @enderror" value="{{ old('numero_dossier') }}" required>
                    @error('numero_dossier')<small class="error-text">{{ $message }}</small>@enderror
                </div>
                
                <div class="form-group">
                    <label>Affaire <span class="required">*</span></label>
                    <input type="text" name="affaire" class="form-control @error('affaire') is-invalid @enderror" value="{{ old('affaire') }}" required>
                    @error('affaire')<small class="error-text">{{ $message }}</small>@enderror
                </div>
            </div>
            
            <div class="form-group">
                <label>Objet du litige <span class="required">*</span></label>
                <textarea name="objet_litige" rows="3" class="form-control @error('objet_litige') is-invalid @enderror" required>{{ old('objet_litige') }}</textarea>
                @error('objet_litige')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Enjeu financier</label>
                    <input type="text" name="enjeu_financier" class="form-control @error('enjeu_financier') is-invalid @enderror" value="{{ old('enjeu_financier') }}" placeholder="Ex: 500 000 DH, À déterminer...">
                    <div class="help-text">Vous pouvez saisir un montant ou du texte</div>
                    @error('enjeu_financier')<small class="error-text">{{ $message }}</small>@enderror
                </div>
                
                <div class="form-group">
                    <label>Avocat</label>
                    <select name="avocat_id" class="form-control @error('avocat_id') is-invalid @enderror">
                        <option value="">Sélectionner un avocat</option>
                        @foreach($avocats as $avocat)
                            <option value="{{ $avocat->id }}" {{ old('avocat_id') == $avocat->id ? 'selected' : '' }}>
                                {{ $avocat->prenom }} {{ $avocat->nom }} - {{ $avocat->specialite ?? 'Généraliste' }}
                            </option>
                        @endforeach
                    </select>
                    @error('avocat_id')<small class="error-text">{{ $message }}</small>@enderror
                </div>
            </div>
            
            <!-- SECTION PARTIE ADVERSE -->
            <div class="form-section">
                <h3><i class="fas fa-gavel"></i> Partie adverse</h3>
            </div>
            
            <div class="form-group">
                <label>Type de partie adverse <span class="required">*</span></label>
                <select name="partie_adverse_type" id="partieAdverseType" class="form-control" required>
                    <option value="client_existant">Client existant </option>
                    <option value="externe">Partie externe </option>
                </select>
            </div>
            
            <!-- Client existant avec filtre par port -->
            <div id="clientExistantDiv" class="form-group" style="display: none;">
                <label>Port <span class="required">*</span></label>
                <select id="portFilter" class="form-control">
                    <option value="">Tous les ports</option>
                    @foreach($ports ?? [] as $port)
                        <option value="{{ $port->id }}">{{ $port->nom }}</option>
                    @endforeach
                </select>
                
                <label style="margin-top: 15px;">Sélectionner un client <span class="required">*</span></label>
                <select name="partie_adverse_id" id="clientSelect" class="form-control">
                    <option value="">Choisir un client...</option>
                    @foreach($clients ?? [] as $client)
                        <option value="{{ $client->id }}" data-port="{{ $client->port_id }}" {{ old('partie_adverse_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->nom_client }} @if($client->port) ({{ $client->port->nom }}) @endif
                        </option>
                    @endforeach
                </select>
                <div class="help-text">Sélectionnez d'abord un port pour filtrer les clients</div>
            </div>
            
            <!-- Partie externe -->
            <div id="externeDiv" class="form-group" style="display: none;">
                <label>Nom / Informations de la partie adverse <span class="required">*</span></label>
                <input type="text" name="partie_adverse_nom" class="form-control" placeholder="Ex: Société X, Administration des Douanes, M. Dupont...">
                <textarea name="partie_adverse_infos" class="form-control" rows="2" placeholder="Informations complémentaires (adresse, contact...)" style="margin-top: 10px;"></textarea>
                <div class="help-text">Saisissez le nom et éventuellement des informations complémentaires</div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Date de création <span class="required">*</span></label>
                    <input type="date" name="date_creation" class="form-control @error('date_creation') is-invalid @enderror" value="{{ old('date_creation', date('Y-m-d')) }}" required>
                    @error('date_creation')<small class="error-text">{{ $message }}</small>@enderror
                </div>
                <div class="form-group"></div>
            </div>
            
            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                <div class="help-text">Informations complémentaires (optionnel)</div>
                @error('notes')<small class="error-text">{{ $message }}</small>@enderror
            </div>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('dossiers.index') }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-save">Créer le dossier</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('partieAdverseType');
        const clientDiv = document.getElementById('clientExistantDiv');
        const externeDiv = document.getElementById('externeDiv');
        const portFilter = document.getElementById('portFilter');
        const clientSelect = document.getElementById('clientSelect');
        
        // Stocker toutes les options clients
        const allClientOptions = Array.from(clientSelect.options);
        
        function togglePartieAdverse() {
            if (typeSelect.value === 'client_existant') {
                clientDiv.style.display = 'block';
                externeDiv.style.display = 'none';
            } else {
                clientDiv.style.display = 'none';
                externeDiv.style.display = 'block';
            }
        }
        
        function filterClientsByPort() {
            const selectedPortId = portFilter.value;
            
            // Sauvegarder la valeur sélectionnée
            const selectedValue = clientSelect.value;
            
            // Vider le select
            clientSelect.innerHTML = '<option value="">Choisir un client...</option>';
            
            // Filtrer et ajouter les options
            allClientOptions.forEach(option => {
                if (option.value === '') return;
                
                const clientPortId = option.getAttribute('data-port');
                
                if (selectedPortId === '' || clientPortId === selectedPortId) {
                    const newOption = document.createElement('option');
                    newOption.value = option.value;
                    newOption.textContent = option.textContent;
                    newOption.setAttribute('data-port', clientPortId);
                    
                    if (option.value === selectedValue) {
                        newOption.selected = true;
                    }
                    
                    clientSelect.appendChild(newOption);
                }
            });
        }
        
        typeSelect.addEventListener('change', togglePartieAdverse);
        portFilter.addEventListener('change', filterClientsByPort);
        
        togglePartieAdverse();
        filterClientsByPort();
    });
</script>
@endsection