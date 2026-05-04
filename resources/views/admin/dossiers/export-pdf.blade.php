<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rapport des dossiers - ANP Legal System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Segoe UI', Arial, sans-serif;
            background: #ffffff;
            padding: 30px 25px;
            font-size: 10pt;
            color: #1e293b;
            line-height: 1.4;
        }
        
        /* ============================================
           EN-TÊTE
        ============================================ */
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e2e8f0;
            position: relative;
        }
        
        .logo {
            max-width: 100px;
            margin-bottom: 12px;
        }
        
        .title {
            font-size: 18pt;
            font-weight: 700;
            color: #1e3a6e;
            letter-spacing: 1px;
        }
        
        .subtitle {
            font-size: 9pt;
            color: #64748b;
            margin-top: 6px;
        }
        
        /* ============================================
           INFORMATIONS DU RAPPORT
        ============================================ */
        .report-info {
            background: #f8fafc;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }
        
        .info-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }
        
        .info-item {
            flex: 1;
            min-width: 200px;
            padding: 6px 0;
        }
        
        .info-label {
            font-weight: 600;
            color: #475569;
            font-size: 8pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        
        .info-value {
            font-weight: 500;
            color: #1e293b;
            font-size: 10pt;
        }
        
        /* ============================================
           STATISTIQUES
        ============================================ */
        .stats {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            flex: 1;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 15px 10px;
            text-align: center;
            box-shadow: 0 1px 2px rgba(0,0,0,0.03);
        }
        
        .stat-number {
            font-size: 22pt;
            font-weight: 700;
            color: #1e3a6e;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 8pt;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* ============================================
           TABLEAU
        ============================================ */
        .table-container {
            margin-top: 25px;
            overflow-x: auto;
        }
        
        .dossiers-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
        }
        
        .dossiers-table th {
            background: #1e3a6e;
            color: #ffffff;
            padding: 12px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 8pt;
            letter-spacing: 0.5px;
        }
        
        .dossiers-table td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        
        .dossiers-table tr:last-child td {
            border-bottom: none;
        }
        
        .dossiers-table tr:hover {
            background: #f8fafc;
        }
        
        /* Badges de statut */
        .statut-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 7pt;
            font-weight: 600;
        }
        
        .statut-encours {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .statut-suspendu {
            background: #fef3c7;
            color: #92400e;
        }
        
        .statut-cloture {
            background: #d1fae5;
            color: #065f46;
        }
        
        /* Stade badge */
        .stade-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 7pt;
            background: #f1f5f9;
            color: #475569;
        }
        
        /* ============================================
           PIED DE PAGE
        ============================================ */
        .footer {
            margin-top: 35px;
            padding-top: 20px;
            text-align: center;
            font-size: 7pt;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
        }
        
        .footer p {
            margin: 4px 0;
        }
        
        /* ============================================
           UTILITAIRES
        ============================================ */
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .font-bold {
            font-weight: 700;
        }
        
        .text-muted {
            color: #64748b;
        }

        /* Style pour la version en ligne */
.info-line {
    padding: 5px 0;
    font-size: 9pt;
    color: #334155;
}

.info-line strong {
    color: #475569;
    font-weight: 600;
}

.separator {
    color: #cbd5e1;
    margin: 0 15px;
}
        
        /* Impression */
        @media print {
            body {
                padding: 0;
            }
            
            .dossiers-table tr:hover {
                background: none;
            }
        }
    </style>
</head>
<body>
<!-- EN-TÊTE -->
@php
    $logoPath = public_path('images/anp-logo.jpeg');
    $logoBase64 = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : null;
@endphp

<div class="header">
    <!-- GAUCHE : Infos entreprise -->
    <!-- EN-TÊTE -->
@php
    $logoPath = public_path('images/anp-logo.jpeg');
    $logoBase64 = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : null;
@endphp

<div class="header">
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <!-- Colonne gauche : Coordonnées de l'entreprise -->
            <td style="width: 33%; text-align: left; vertical-align: middle;">
                <div class="company-info">
                    <div class="company-name">Agence Nationale des Ports</div>
                    <div class="company-contact">Tel: +212 5XX XXX XXX</div>
                    <div class="company-email">Email: contact@anp.ma</div>
                </div>
            </td>
            
            <!-- Colonne centre : Titre et sous-titre -->
            <td style="width: 34%; text-align: center; vertical-align: middle;">
                <div class="title">ANP Legal System</div>
                <div class="subtitle">Rapport de gestion des dossiers juridiques</div>
            </td>
            
            <!-- Colonne droite : Logo -->
            <td style="width: 33%; text-align: right; vertical-align: middle;">
                @if($logoBase64)
                    <img src="data:image/jpeg;base64,{{ $logoBase64 }}" class="logo" alt="ANP">
                @else
                    <div class="logo-placeholder">
                        <div class="logo-initials">ANP</div>
                    </div>
                @endif
            </td>
        </tr>
    </table>
</div>
    
   <!-- INFORMATIONS DU RAPPORT -->
<div class="report-info">
    <div class="info-line">
        <strong>Date de génération :</strong> {{ $stats['date_generation'] }}
        <span class="separator">|</span>
        <strong>Statut filtré :</strong> {{ $stats['filtres']['statut'] }}
    </div>
    <div class="info-line">
        <strong>Nombre total :</strong> {{ $stats['total'] }} dossier(s)
        <span class="separator">|</span>
        <strong>Montant total :</strong> {{ number_format($stats['total_montant'], 2) }} DH
    </div>
</div>
    
    <!-- STATISTIQUES -->
    @php
        $enCours = $dossiers->where('statut', 'en_cours')->count();
        $suspendus = $dossiers->where('statut', 'suspendu')->count();
        $clotures = $dossiers->where('statut', 'cloture')->count();
        $montantMoyen = $dossiers->avg('enjeu_financier');
    @endphp
    
    
    
    <!-- TABLEAU DES DOSSIERS -->
    <div class="table-container">
        <table class="dossiers-table">
            <thead>
                <tr>
                    <th>N° Dossier</th>
                    <th>Affaire</th>
                    <th>Avocat</th>
                    <th>Juriste</th>
                    <th>Stade</th>
                    <th>Statut</th>
                    <th>Date création</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dossiers as $dossier)
                <tr>
                    <td class="font-bold">{{ $dossier->numero_dossier }}</td>
                    <td>{{ Str::limit($dossier->affaire, 45) }}</td>
                    <td>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : '-' }}</td>
                    <td>{{ $dossier->createur->name ?? '-' }}</td>
                    <td>
                        <span class="stade-badge">{{ $dossier->stade_label }}</span>
                    </td>
                    <td>
                        <span class="statut-badge statut-{{ $dossier->statut }}">
                            @if($dossier->statut === 'en_cours')
                                En cours
                            @elseif($dossier->statut === 'suspendu')
                                Suspendu
                            @else
                                Clôturé
                            @endif
                        </span>
                    </td>
                    <td>{{ $dossier->date_creation->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                        Aucun dossier trouvé pour cette période
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- PIED DE PAGE -->
    <div class="footer">
        <p>ANP Legal System - Agence Nationale des Ports du Maroc</p>
        <p>Document généré automatiquement le {{ $stats['date_generation'] }} - Tous droits réservés</p>
    </div>
</body>
</html>