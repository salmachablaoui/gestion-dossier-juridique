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
            padding: 20px 25px;
            font-size: 9pt;
            color: #1e293b;
            line-height: 1.4;
            position: relative;
            min-height: 100vh;
        }
        
        /* Contenu principal */
        .content {
            padding-bottom: 60px;
        }
        
        /* ============================================
           EN-TETE
        ============================================ */
        .header {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #1e3a6e;
        }
        
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .header-table td {
            padding: 5px;
            vertical-align: middle;
        }
        
        .company-name {
            font-size: 11pt;
            font-weight: 700;
            color: #1e3a6e;
        }
        
        .company-info {
            font-size: 8pt;
            color: #64748b;
            margin-top: 3px;
        }
        
        .title {
            font-size: 16pt;
            font-weight: 700;
            color: #1e3a6e;
            letter-spacing: 1px;
        }
        
        .subtitle {
            font-size: 8pt;
            color: #64748b;
            margin-top: 4px;
        }
        
        .logo-placeholder {
            width: 60px;
            height: 60px;
            background: #1e3a6e;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            float: right;
        }
        
        .logo-initials {
            color: white;
            font-size: 18pt;
            font-weight: 700;
        }
        
        /* ============================================
           INFORMATIONS DU RAPPORT
        ============================================ */
        .report-info {
            background: #f8fafc;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }
        
        .info-line {
            padding: 4px 0;
            font-size: 9pt;
            color: #334155;
        }
        
        .info-line strong {
            color: #475569;
            font-weight: 600;
        }
        
        .separator {
            color: #cbd5e1;
            margin: 0 12px;
        }
        
        /* ============================================
           STATISTIQUES
        ============================================ */
        .stats {
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            flex: 1;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 8px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 20pt;
            font-weight: 700;
            color: #1e3a6e;
            margin-bottom: 4px;
        }
        
        .stat-label {
            font-size: 7pt;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* ============================================
           TABLEAU
        ============================================ */
        .table-container {
            margin-top: 20px;
            overflow-x: auto;
        }
        
        .dossiers-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
        }
        
        .dossiers-table th {
            background: #1e3a6e;
            color: #ffffff;
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            font-size: 7pt;
            letter-spacing: 0.5px;
        }
        
        .dossiers-table td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            vertical-align: top;
        }
        
        .dossiers-table tr:last-child td {
            border-bottom: none;
        }
        
        /* ============================================
           PIED DE PAGE FIXE
        ============================================ */
        @page {
            margin: 20px 25px;
            padding-bottom: 20px;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            text-align: center;
            font-size: 7pt;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
            margin-top: 20px;
            background: white;
        }
        
        .footer p {
            margin: 3px 0;
        }
        
        /* Pour garantir que le footer est bien en bas sur la derniere page */
        body {
            margin-bottom: 80px;
        }
        
        /* Utilitaires */
        .font-bold {
            font-weight: 700;
        }
        
        .text-muted {
            color: #64748b;
        }
        
        @media print {
            body {
                padding: 0;
                margin-bottom: 60px;
            }
            
            .footer {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
            }
        }
    </style>
</head>
<body>

<!-- CONTENU PRINCIPAL -->
<div class="content">
    <!-- EN-TETE -->
    @php
        $logoPath = public_path('images/anp-logo.jpeg');
        $logoBase64 = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : null;
    @endphp

    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 40%; text-align: left;">
                    <div class="company-name">Agence Nationale des Ports</div>
                    <div class="company-info">Tel: +212 5XX XXX XXX</div>
                    <div class="company-info">Email: contact@anp.ma</div>
                </td>
                <td style="width: 40%; text-align: center;">
                    <div class="title">ANP Legal System</div>
                    <div class="subtitle">Rapport de gestion des dossiers juridiques</div>
                </td>
                <td style="width: 30%; text-align: right;">
                    @if($logoBase64)
                        <img src="data:image/jpeg;base64,{{ $logoBase64 }}" style="max-width: 60px; max-height: 60px;" alt="ANP">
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
            <strong>Date de generation :</strong> {{ now()->format('d/m/Y H:i:s') }}
            <br>
            <strong>Statut filtre :</strong> {{ $filtreStatut ?? 'Tous' }}
            <br>
            <strong>Nombre total :</strong> {{ $dossiers->count() }} dossier(s)
        </div>
        @if($filtreSearch)
        <div class="info-line">
            <strong>Recherche :</strong> {{ $filtreSearch }}
        </div>
        @endif
        @if($filtreDateDebut || $filtreDateFin)
        <div class="info-line">
            <strong>Periode :</strong> 
            @if($filtreDateDebut) Du {{ \Carbon\Carbon::parse($filtreDateDebut)->format('d/m/Y') }} @endif
            @if($filtreDateFin) Au {{ \Carbon\Carbon::parse($filtreDateFin)->format('d/m/Y') }} @endif
        </div>
        @endif
    </div>

    <!-- STATISTIQUES -->
    @php
        $enCours = $dossiers->where('statut', 'en_cours')->count();
        $suspendus = $dossiers->where('statut', 'suspendu')->count();
        $clotures = $dossiers->where('statut', 'cloture')->count();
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
                    <th>Partie adverse</th>
                    <th>Stade</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dossiers as $dossier)
                @php
                    // Recuperer le stade actuel
                    $stadeActuel = $dossier->stades->sortByDesc('created_at')->first();
                    $stadeLabel = '';
                    if ($stadeActuel) {
                        switch($stadeActuel->type) {
                            case 'premiere_instance':
                                $stadeLabel = '1ere instance';
                                break;
                            case 'appel':
                                $stadeLabel = 'Appel';
                                break;
                            case 'cassation':
                                $stadeLabel = 'Cassation';
                                break;
                            default:
                                $stadeLabel = 'Non defini';
                        }
                    } else {
                        $stadeLabel = 'Non defini';
                    }
                    
                    // Recuperer la partie adverse
                    $partieAdverseText = '';
                    if ($dossier->partie_adverse_id && $dossier->partieAdverse) {
                        $partieAdverseText = $dossier->partieAdverse->nom_client;
                    } elseif ($dossier->partie_adverse_nom && !empty($dossier->partie_adverse_nom)) {
                        $partieAdverseText = $dossier->partie_adverse_nom;
                    } elseif ($dossier->partie_adverse_infos && !empty($dossier->partie_adverse_infos)) {
                        $partieAdverseText = $dossier->partie_adverse_infos;
                    } else {
                        $partieAdverseText = 'Non specifie';
                    }
                    
                    // Statut texte
                    $statutTexte = '';
                    if ($dossier->statut === 'en_cours') {
                        $statutTexte = 'En cours';
                    } elseif ($dossier->statut === 'suspendu') {
                        $statutTexte = 'Suspendu';
                    } else {
                        $statutTexte = 'Cloture';
                    }
                @endphp
                <tr>
                    <td class="font-bold">{{ $dossier->numero_dossier }}</td>
                    <td>{{ Str::limit($dossier->affaire, 50) }}</td>
                    <td>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : '-' }}</td>
                    <td>{{ $dossier->createur ? $dossier->createur->name : '-' }}</td>
                    <td>{{ $partieAdverseText }}</td>
                    <td>{{ $stadeLabel }}</td>
                    <td>{{ $statutTexte }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                        Aucun dossier trouve pour cette periode
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- PIED DE PAGE FIXE (s'affiche en bas de CHAQUE page) -->
<div class="footer">
    <p>ANP Legal System - Agence Nationale des Ports du Maroc</p>
    <p>Document genere automatiquement le {{ now()->format('d/m/Y H:i:s') }} - Tous droits reserves</p>
    <script type="text/php">
        if (isset($pdf)) {
            $x = 520;
            $y = 780;
            $text = "Page {PAGE_NUM} / {PAGE_COUNT}";
            $font = $fontMetrics->get_font("DejaVu Sans", "normal");
            $size = 8;
            $pdf->page_text($x, $y, $text, $font, $size, array(0.58, 0.65, 0.72));
        }
    </script>
</div>

</body>
</html>