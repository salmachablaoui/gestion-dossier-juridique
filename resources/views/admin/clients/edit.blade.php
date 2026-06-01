@extends('layouts.app')

@section('title', 'Modifier client - Admin')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite('resources/css/clients.css')

<div class="form-container">
    <div class="form-header">
        <h2>Modifier client : {{ $client->reference_client }}</h2>
    </div>
    
    <form method="POST" action="{{ route('admin.clients.update', $client->id) }}">
        @csrf
        @method('PUT')
        
        <div class="form-body">
            <div class="row">
                <div class="form-group">
                    <label>Port <span class="required">*</span></label>
                    <select name="port_id" class="form-control" required>
                        @foreach($ports as $port)
                        <option value="{{ $port->id }}" {{ old('port_id', $client->port_id) == $port->id ? 'selected' : '' }}>
                            {{ $port->nom }} ({{ $port->ville }})
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Categorie client</label>
                    <select name="categorie_client" class="form-control">
                        <option value="Ordinaire" {{ old('categorie_client', $client->categorie_client) == 'Ordinaire' ? 'selected' : '' }}>Ordinaire</option>
                        <option value="Operationnel" {{ old('categorie_client', $client->categorie_client) == 'Operationnel' ? 'selected' : '' }}>Operationnel</option>
                        <option value="Administratif" {{ old('categorie_client', $client->categorie_client) == 'Administratif' ? 'selected' : '' }}>Administratif</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Type client</label>
                    <select name="type_client" class="form-control">
                        <option value="Personne physique" {{ old('type_client', $client->type_client) == 'Personne physique' ? 'selected' : '' }}>Personne physique</option>
                        <option value="Personne morale" {{ old('type_client', $client->type_client) == 'Personne morale' ? 'selected' : '' }}>Personne morale</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Nom client <span class="required">*</span></label>
                    <input type="text" name="nom_client" value="{{ old('nom_client', $client->nom_client) }}" class="form-control" required>
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Activite client</label>
                    <input type="text" name="activite_client" value="{{ old('activite_client', $client->activite_client) }}" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Statut</label>
                    <select name="statut" class="form-control">
                        <option value="Actif" {{ old('statut', $client->statut) == 'Actif' ? 'selected' : '' }}>Actif</option>
                        <option value="Inactif" {{ old('statut', $client->statut) == 'Inactif' ? 'selected' : '' }}>Inactif</option>
                        <option value="Suspendu" {{ old('statut', $client->statut) == 'Suspendu' ? 'selected' : '' }}>Suspendu</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Telephone</label>
                    <input type="text" name="telephone" value="{{ old('telephone', $client->telephone) }}" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Telephone secondaire</label>
                    <input type="text" name="telephone_secondaire" value="{{ old('telephone_secondaire', $client->telephone_secondaire) }}" class="form-control">
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $client->email) }}" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" name="ville" value="{{ old('ville', $client->ville) }}" class="form-control">
                </div>
            </div>
            
            <div class="form-group">
                <label>Adresse</label>
                <textarea name="adresse" rows="2" class="form-control">{{ old('adresse', $client->adresse) }}</textarea>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Pays</label>
                    <input type="text" name="pays" value="{{ old('pays', $client->pays) }}" class="form-control">
                </div>
                
                <div class="form-group"></div>
            </div>
            
            <div class="form-section">
                <h3>Informations du responsable</h3>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Nom responsable</label>
                    <input type="text" name="nom_responsable" value="{{ old('nom_responsable', $client->nom_responsable) }}" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Telephone responsable</label>
                    <input type="text" name="telephone_responsable" value="{{ old('telephone_responsable', $client->telephone_responsable) }}" class="form-control">
                </div>
            </div>
            
            <div class="form-group">
                <label>Email responsable</label>
                <input type="email" name="email_responsable" value="{{ old('email_responsable', $client->email_responsable) }}" class="form-control">
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-save">Mettre à jour</button>
            <a href="{{ route('admin.clients.index') }}" class="btn-cancel">Annuler</a>
        </div>
    </form>
</div>
@endsection