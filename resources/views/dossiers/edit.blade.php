@extends('layouts.app')

@section('title', 'Modifier le dossier - ANP Legal System')
@section('page-title', 'Modifier le dossier')

@section('content')
@vite('resources/css/dossiers.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
                    @error('numero_dossier')<small class="error-text">{{ $message }}</small>@enderror
                </div>
                
                <div class="form-group">
                    <label>Affaire <span class="required">*</span></label>
                    <input type="text" name="affaire" class="form-control @error('affaire') is-invalid @enderror" value="{{ old('affaire', $dossier->affaire) }}" required>
                    @error('affaire')<small class="error-text">{{ $message }}</small>@enderror
                </div>
            </div>
            
            <div class="form-group">
                <label>Objet du litige <span class="required">*</span></label>
                <textarea name="objet_litige" rows="3" class="form-control @error('objet_litige') is-invalid @enderror" required>{{ old('objet_litige', $dossier->objet_litige) }}</textarea>
                @error('objet_litige')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Enjeu financier</label>
                    <input type="text" name="enjeu_financier" class="form-control @error('enjeu_financier') is-invalid @enderror" value="{{ old('enjeu_financier', $dossier->enjeu_financier) }}" placeholder="Ex: 500 000 DH">
                    <div class="help-text">Vous pouvez saisir un montant ou du texte</div>
                    @error('enjeu_financier')<small class="error-text">{{ $message }}</small>@enderror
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
                    <option value="client_existant" {{ ($dossier->partie_adverse_type == 'client_existant' || $dossier->partie_adverse_id) ? 'selected' : '' }}>Client existant (dans la base)</option>
                    <option value="externe" {{ ($dossier->partie_adverse_type == 'externe' || $dossier->partie_adverse_type == 'nouveau' || $dossier->partie_adverse_nom || $dossier->partie_adverse_infos) ? 'selected' : '' }}>Partie externe (saisie manuelle)</option>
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
                        <option value="{{ $client->id }}" data-port="{{ $client->port_id }}" {{ old('partie_adverse_id', $dossier->partie_adverse_id) == $client->id ? 'selected' : '' }}>
                            {{ $client->nom_client }} @if($client->port) ({{ $client->port->nom }}) @endif
                        </option>
                    @endforeach
                </select>
                <div class="help-text">Sélectionnez d'abord un port pour filtrer les clients</div>
            </div>
            
            <!-- Partie externe -->
            <div id="externeDiv" class="form-group" style="display: none;">
                <label>Nom / Informations de la partie adverse <span class="required">*</span></label>
                <input type="text" name="partie_adverse_nom" class="form-control" value="{{ old('partie_adverse_nom', $dossier->partie_adverse_nom) }}" placeholder="Ex: Société X, Administration des Douanes, M. Dupont...">
                <textarea name="partie_adverse_infos" class="form-control" rows="2" placeholder="Informations complémentaires (adresse, contact...)" style="margin-top: 10px;">{{ old('partie_adverse_infos', $dossier->partie_adverse_infos) }}</textarea>
                <div class="help-text">Saisissez le nom et éventuellement des informations complémentaires</div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Date de création <span class="required">*</span></label>
                    <input type="date" name="date_creation" class="form-control @error('date_creation') is-invalid @enderror" value="{{ old('date_creation', $dossier->date_creation instanceof \Carbon\Carbon ? $dossier->date_creation->format('Y-m-d') : $dossier->date_creation) }}" required>
                    @error('date_creation')<small class="error-text">{{ $message }}</small>@enderror
                </div>
                
                <div class="form-group">
                    <label>Date de clôture</label>
                    <input type="date" name="date_cloture" class="form-control" value="{{ $dossier->date_cloture ? (\Carbon\Carbon::parse($dossier->date_cloture)->format('Y-m-d')) : '' }}">
                    <div class="help-text">Laissez vide si le dossier est encore en cours</div>
                    @error('date_cloture')<small class="error-text">{{ $message }}</small>@enderror
                </div>
            </div>
            
            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $dossier->notes) }}</textarea>
                @error('notes')<small class="error-text">{{ $message }}</small>@enderror
            </div>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('dossiers.index') }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-save">Mettre à jour</button>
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
        
        // Stocker toutes les options clients (sauvegarde initiale)
        let allClientOptions = [];
        
        // Sauvegarder les options originales
        function saveOriginalOptions() {
            allClientOptions = [];
            const originalOptions = clientSelect.querySelectorAll('option:not([value=""])');
            originalOptions.forEach(opt => {
                if (opt.value !== '') {
                    allClientOptions.push({
                        value: opt.value,
                        text: opt.textContent,
                        portId: opt.getAttribute('data-port')
                    });
                }
            });
        }
        
        // Sauvegarder la valeur sélectionnée actuelle
        const currentSelectedClientId = clientSelect.value || '';
        
        function togglePartieAdverse() {
            if (typeSelect.value === 'client_existant') {
                clientDiv.style.display = 'block';
                externeDiv.style.display = 'none';
                // Restaurer le filtre
                if (allClientOptions.length === 0) {
                    saveOriginalOptions();
                }
                filterClientsByPort();
            } else {
                clientDiv.style.display = 'none';
                externeDiv.style.display = 'block';
            }
        }
        
        function filterClientsByPort() {
            if (!portFilter) return;
            
            const selectedPortId = portFilter.value;
            
            // Sauvegarder la sélection actuelle avant de modifier
            const currentSelection = clientSelect.value;
            
            // Vider le select
            clientSelect.innerHTML = '<option value="">Choisir un client...</option>';
            
            // Si pas d'options sauvegardées, les sauvegarder
            if (allClientOptions.length === 0 && clientSelect.options.length > 1) {
                saveOriginalOptions();
            }
            
            // Filtrer et ajouter les options
            allClientOptions.forEach(option => {
                if (selectedPortId === '' || option.portId === selectedPortId) {
                    const newOption = document.createElement('option');
                    newOption.value = option.value;
                    newOption.textContent = option.text;
                    newOption.setAttribute('data-port', option.portId || '');
                    
                    if (option.value === currentSelection || option.value === currentSelectedClientId) {
                        newOption.selected = true;
                    }
                    
                    clientSelect.appendChild(newOption);
                }
            });
        }
        
        function initializeFilter() {
            // Trouver le client sélectionné pour définir le port
            if (currentSelectedClientId) {
                const selectedOption = Array.from(clientSelect.options).find(opt => opt.value === currentSelectedClientId);
                if (selectedOption && selectedOption.getAttribute('data-port')) {
                    const clientPortId = selectedOption.getAttribute('data-port');
                    if (clientPortId && portFilter) {
                        // Définir la valeur du filtre port
                        const portOption = portFilter.querySelector(`option[value="${clientPortId}"]`);
                        if (portOption) {
                            portFilter.value = clientPortId;
                        }
                    }
                }
            }
            
            // Sauvegarder les options
            saveOriginalOptions();
            
            // Appliquer le filtre
            if (typeSelect.value === 'client_existant') {
                filterClientsByPort();
            }
        }
        
        // Ajouter les écouteurs d'événements
        if (typeSelect) typeSelect.addEventListener('change', togglePartieAdverse);
        if (portFilter) portFilter.addEventListener('change', filterClientsByPort);
        
        // Initialiser
        initializeFilter();
        togglePartieAdverse();
    });
</script>
@endsection