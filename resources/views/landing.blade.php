<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ANP Legal System - Plateforme Officielle</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --blue-primary: #1e3a6e;
            --blue-light: #2952a3;
            --blue-dark: #152c52;
            --blue-ultra-light: #eef2f8;
            --white: #ffffff;
            --gray-bg: #f8fafc;
            --gray-400: #94a3b8;
            --gray-600: #475569;
            --text-dark: #1e293b;
            --shadow-sm: 0 2px 10px rgba(0,0,0,0.05);
            --shadow-md: 0 5px 20px rgba(0,0,0,0.08);
            --shadow-lg: 0 20px 40px rgba(0,0,0,0.12);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--white);
            color: var(--text-dark);
            line-height: 1.5;
        }

        /* Navigation */
        .navbar {
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--blue-dark);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .logo img {
            height: 42px;
            width: auto;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }

        .logo-divider {
            width: 1px;
            height: 26px;
            background: rgba(255,255,255,0.15);
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.25;
        }

        .logo-text .logo-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.3px;
        }

        .logo-text .logo-sub {
            font-size: 0.62rem;
            color: rgba(189, 213, 244, 0.85);
            letter-spacing: 1.8px;
            font-weight: 400;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: rgba(255,255,255,0.55);
            font-weight: 400;
            font-size: 0.85rem;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: #fff;
        }

        .nav-btn {
            background: #2952a3 !important;
            color: var(--white) !important;
            padding: 9px 22px;
            border-radius: 5px !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.3px;
            transition: background 0.2s ease !important;
        }

        .nav-btn:hover {
            background: #3b6abf !important;
            transform: none !important;
        }

        /* Hero Section */
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 90px 60px 80px;
            gap: 60px;
            background: var(--blue-dark);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 72px 72px;
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            right: -100px;
            top: -100px;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59,106,191,0.22) 0%, transparent 65%);
            pointer-events: none;
        }

        .hero-content {
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(255,255,255,0.15);
            padding: 5px 14px;
            border-radius: 3px;
            font-size: 0.65rem;
            font-weight: 500;
            color: rgba(189, 213, 244, 0.9);
            letter-spacing: 2.5px;
            margin-bottom: 28px;
        }

        .hero-badge::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: rgba(189, 213, 244, 0.85);
            flex-shrink: 0;
        }

        .hero-content h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.2rem;
            margin-bottom: 20px;
            line-height: 1.18;
            color: #fff;
            font-weight: 700;
        }

        .hero-content h1 em {
            font-style: normal;
            color: rgba(140, 180, 232, 1);
        }

        .hero-content p {
            font-size: 0.95rem;
            line-height: 1.8;
            margin-bottom: 40px;
            color: rgba(255,255,255,0.55);
            font-weight: 300;
            max-width: 460px;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn-primary {
            display: inline-block;
            background: #2952a3;
            color: var(--white);
            padding: 13px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.88rem;
            transition: background 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #3b6abf;
        }

        .btn-secondary {
            display: inline-block;
            background: transparent;
            color: rgba(255,255,255,0.7);
            padding: 13px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 400;
            font-size: 0.88rem;
            transition: all 0.2s ease;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .btn-secondary:hover {
            border-color: rgba(255,255,255,0.45);
            color: #fff;
        }

        .hero-image {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .hero-image img {
            width: 100%;
            max-width: 340px;
            opacity: 0.92;
            filter: brightness(0) invert(1);
        }

        /* Stats bar */
        .stats-bar {
            background: #0a1d3d;
            padding: 28px 60px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .stats-bar-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
        }

        .stat-item {
            text-align: center;
            padding: 0 16px;
            border-right: 1px solid rgba(255,255,255,0.06);
        }

        .stat-item:last-child {
            border-right: none;
        }

        .stat-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.9rem;
            color: #8cb4e8;
            font-weight: 700;
            line-height: 1;
        }

        .stat-lbl {
            font-size: 0.68rem;
            color: rgba(255,255,255,0.35);
            margin-top: 5px;
            letter-spacing: 1px;
        }

        /* Features Section */
        .features {
            padding: 90px 60px;
            background: var(--white);
        }

        .section-title {
            text-align: left;
            margin-bottom: 56px;
            max-width: 1100px;
            margin-left: auto;
            margin-right: auto;
        }

        .section-tag {
            font-size: 0.65rem;
            letter-spacing: 2.5px;
            color: #2952a3;
            font-weight: 600;
            display: block;
            margin-bottom: 12px;
            text-transform: uppercase;
        }

        .section-title h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.1rem;
            color: var(--blue-dark);
            margin-bottom: 12px;
            font-weight: 700;
            line-height: 1.25;
        }

        .section-title h2 em {
            font-style: normal;
            color: #2952a3;
        }

        .section-title p {
            color: var(--gray-600);
            font-size: 0.92rem;
            font-weight: 300;
            line-height: 1.75;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            border: 1px solid #e2eaf5;
            border-radius: 8px;
            overflow: hidden;
            max-width: 1100px;
            margin: 0 auto;
        }

        .feature-card {
            text-align: left;
            padding: 36px 32px;
            background: var(--white);
            border-right: 1px solid #e2eaf5;
            border-bottom: 1px solid #e2eaf5;
            transition: background 0.2s ease;
        }

        .feature-card:nth-child(3n) {
            border-right: none;
        }

        .feature-card:nth-child(n+4) {
            border-bottom: none;
        }

        .feature-card:hover {
            background: #f0f6fd;
        }

        .feature-num {
            font-size: 0.68rem;
            color: #5b8fd4;
            font-weight: 600;
            letter-spacing: 1px;
            display: block;
            margin-bottom: 18px;
        }

        .feature-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 7px;
            background: #f0f6fd;
            border: 1px solid #bdd5f4;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            transition: all 0.2s ease;
        }

        .feature-card:hover .feature-icon-box {
            background: var(--blue-dark);
            border-color: var(--blue-dark);
        }

        .feature-icon-box svg {
            width: 18px;
            height: 18px;
            stroke: #2952a3;
            fill: none;
            stroke-width: 1.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: stroke 0.2s ease;
        }

        .feature-card:hover .feature-icon-box svg {
            stroke: #fff;
        }

        .feature-card h3 {
            color: var(--blue-dark);
            margin-bottom: 8px;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .feature-card p {
            color: var(--gray-600);
            line-height: 1.7;
            font-size: 0.82rem;
            font-weight: 300;
        }

        /* Security Section */
        .security {
            background: #0a1d3d;
            padding: 90px 60px;
            position: relative;
            overflow: hidden;
        }

        .security::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
        }

        .security-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 72px;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .security-content .section-tag {
            color: #5b8fd4;
        }

        .security-content h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.1rem;
            color: #fff;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 12px;
        }

        .security-content h2 em {
            font-style: normal;
            color: #8cb4e8;
        }

        .security-content .sec-sub {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.45);
            line-height: 1.75;
            font-weight: 300;
            margin-bottom: 32px;
        }

        .checks {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .check {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .check-box {
            width: 18px;
            height: 18px;
            border-radius: 3px;
            flex-shrink: 0;
            background: rgba(59,106,191,0.2);
            border: 1px solid rgba(91,143,212,0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 1px;
        }

        .check-box svg {
            width: 9px;
            height: 9px;
            stroke: #8cb4e8;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .check-txt {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.55);
            line-height: 1.65;
            font-weight: 300;
        }

        .security-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .sec-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            padding: 22px;
            transition: all 0.25s ease;
        }

        .sec-card:hover {
            background: rgba(255,255,255,0.07);
            border-color: rgba(91,143,212,0.3);
        }

        .sec-card-ico {
            width: 34px;
            height: 34px;
            border-radius: 6px;
            background: rgba(59,106,191,0.18);
            border: 1px solid rgba(91,143,212,0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .sec-card-ico svg {
            width: 16px;
            height: 16px;
            stroke: #8cb4e8;
            fill: none;
            stroke-width: 1.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sec-card-title {
            font-size: 0.82rem;
            font-weight: 600;
            color: #fff;
            margin-bottom: 5px;
        }

        .sec-card-desc {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.38);
            line-height: 1.6;
            font-weight: 300;
        }

        /* CTA Section */
        .cta-section {
            background: #f0f6fd;
            padding: 90px 60px;
            text-align: center;
        }

        .cta-box {
            max-width: 760px;
            margin: 0 auto;
            border: 1px solid #bdd5f4;
            border-radius: 10px;
            padding: 64px 56px;
            background: var(--white);
        }

        .cta-section .section-tag {
            display: block;
            text-align: center;
            margin-bottom: 14px;
        }

        .cta-section h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.9rem;
            color: var(--blue-dark);
            margin-bottom: 14px;
            font-weight: 700;
            line-height: 1.25;
        }

        .cta-section h2 em {
            font-style: normal;
            color: #2952a3;
        }

        .cta-section p {
            margin-bottom: 32px;
            color: var(--gray-600);
            font-size: 0.9rem;
            font-weight: 300;
            line-height: 1.75;
        }

        .btn-cta {
            display: inline-block;
            background: #2952a3;
            color: var(--white);
            padding: 13px 32px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.88rem;
            transition: background 0.2s ease;
        }

        .btn-cta:hover {
            background: #3b6abf;
        }

        /* Footer */
        .footer {
            background: var(--blue-dark);
            color: var(--white);
            padding: 56px 60px 28px;
        }

        .footer-content {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 44px;
        }

        .footer-brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .footer-brand-logo img {
            height: 34px;
            width: auto;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }

        .footer-brand-logo span {
            font-family: 'Cormorant Garamond', serif;
            font-size: 0.95rem;
            color: #fff;
            font-weight: 700;
        }

        .footer-section h4 {
            font-size: 0.65rem;
            letter-spacing: 2.5px;
            color: #5b8fd4;
            font-weight: 600;
            margin-bottom: 16px;
            text-transform: uppercase;
        }

        .footer-section p {
            opacity: 0.35;
            line-height: 1.75;
            font-size: 0.8rem;
            font-weight: 300;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 9px;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.35);
            font-weight: 300;
        }

        .footer-links a {
            color: rgba(255,255,255,0.35);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: rgba(255,255,255,0.75);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 22px;
            border-top: 1px solid rgba(255,255,255,0.06);
            font-size: 0.72rem;
            color: rgba(255,255,255,0.22);
            font-weight: 300;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .navbar {
                padding: 16px 20px;
                flex-direction: column;
                gap: 16px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 16px;
            }

            .hero {
                flex-direction: column;
                text-align: center;
                padding: 60px 20px;
            }

            .hero-content p {
                max-width: 100%;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-image {
                display: none;
            }

            .stats-bar {
                padding: 24px 20px;
            }

            .stats-bar-inner {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .stat-item {
                border-right: none;
                padding-bottom: 12px;
                border-bottom: 1px solid rgba(255,255,255,0.06);
            }

            .features,
            .security,
            .cta-section {
                padding: 60px 20px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .feature-card {
                border-right: none;
            }

            .feature-card:nth-child(n+4) {
                border-bottom: 1px solid #e2eaf5;
            }

            .feature-card:last-child {
                border-bottom: none;
            }

            .security-inner {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .security-cards {
                display: none;
            }

            .cta-box {
                padding: 40px 24px;
            }

            .footer {
                padding: 40px 20px 24px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img src="https://vectorseek.com/wp-content/uploads/2023/09/Anp-Maroc-Logo-Vector.svg-.png" alt="ANP Logo">
            <div class="logo-divider"></div>
            <div class="logo-text">
                <span class="logo-name">Legal System</span>
                <span class="logo-sub">Plateforme officielle</span>
            </div>
        </div>
        <div class="nav-links">
            <a href="#fonctionnalites">Fonctionnalités</a>
            <a href="#securite">Sécurité</a>
            <a href="#">Documentation</a>
            <a href="{{ route('login') }}" class="nav-btn">Accès sécurisé</a>
        </div>
    </nav>

    <div class="hero">
        <div class="hero-content">
            <div class="hero-badge">Agence Nationale des Ports</div>
            <h1>Gestion des dossiers<br>juridiques <em>centralisée</em></h1>
            <p>La solution intégrée pour le suivi, l'archivage et le pilotage de vos procédures juridiques au sein de l'Agence Nationale des Ports.</p>
            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn-primary">Accéder à la plateforme</a>
                <a href="#fonctionnalites" class="btn-secondary">Découvrir les fonctionnalités</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="https://vectorseek.com/wp-content/uploads/2023/09/Anp-Maroc-Logo-Vector.svg-.png" alt="ANP">
        </div>
    </div>

    <div class="stats-bar">
        <div class="stats-bar-inner">
            <div class="stat-item">
                <div class="stat-num">500+</div>
                <div class="stat-lbl">Dossiers gérés</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">100%</div>
                <div class="stat-lbl">Données chiffrées</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">24/7</div>
                <div class="stat-lbl">Disponibilité</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">12</div>
                <div class="stat-lbl">Ports couverts</div>
            </div>
        </div>
    </div>

    <div class="features" id="fonctionnalites">
        <div class="section-title">
            <span class="section-tag">Fonctionnalités</span>
            <h2>Une plateforme conçue pour<br><em>les juristes</em> de l'ANP</h2>
            <p>Chaque outil répond aux besoins opérationnels spécifiques de la gestion juridique portuaire.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <span class="feature-num">01</span>
                <div class="feature-icon-box">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                <h3>Gestion centralisée</h3>
                <p>Centralisez l'intégralité de vos dossiers juridiques en un espace structuré pour un accès rapide et un suivi précis.</p>
            </div>
            <div class="feature-card">
                <span class="feature-num">02</span>
                <div class="feature-icon-box">
                    <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h3>Sécurité renforcée</h3>
                <p>Authentification multifacteur et chiffrement de bout en bout, conforme aux normes des systèmes d'information publics.</p>
            </div>
            <div class="feature-card">
                <span class="feature-num">03</span>
                <div class="feature-icon-box">
                    <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <h3>Tableaux de bord</h3>
                <p>Visualisez en temps réel vos indicateurs de performance et l'état d'avancement de vos dossiers.</p>
            </div>
            <div class="feature-card">
                <span class="feature-num">04</span>
                <div class="feature-icon-box">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
                </div>
                <h3>Gestion des rôles</h3>
                <p>Contrôle d'accès granulaire par profil — administrateur, juriste, responsable scan — avec journalisation complète.</p>
            </div>
            <div class="feature-card">
                <span class="feature-num">05</span>
                <div class="feature-icon-box">
                    <svg viewBox="0 0 24 24"><path d="M4 22h14a2 2 0 0 0 2-2V7.5L14.5 2H6a2 2 0 0 0-2 2v4"/><polyline points="14 2 14 8 20 8"/><path d="m3 15 2 2 4-4"/></svg>
                </div>
                <h3>Scan documentaire</h3>
                <p>Numérisez, indexez et archivez vos documents avec un système de traçabilité complet et une recherche plein texte.</p>
            </div>
            <div class="feature-card">
                <span class="feature-num">06</span>
                <div class="feature-icon-box">
                    <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </div>
                <h3>Alertes intelligentes</h3>
                <p>Notifications automatiques pour les échéances critiques, les mises à jour de statut et les actions requises.</p>
            </div>
        </div>
    </div>

    <div class="security" id="securite">
        <div class="security-inner">
            <div class="security-content">
                <span class="section-tag">Sécurité et conformité</span>
                <h2>Vos données<br><em>protégées</em> à chaque niveau</h2>
                <p class="sec-sub">L'architecture de la plateforme respecte les exigences strictes des systèmes d'information de l'administration publique marocaine.</p>
                <div class="checks">
                    <div class="check">
                        <div class="check-box"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>
                        <span class="check-txt">Chiffrement AES-256 pour toutes les données au repos et en transit</span>
                    </div>
                    <div class="check">
                        <div class="check-box"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>
                        <span class="check-txt">Journalisation complète de chaque action utilisateur pour une auditabilité totale</span>
                    </div>
                    <div class="check">
                        <div class="check-box"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>
                        <span class="check-txt">Sessions sécurisées avec expiration automatique et protection CSRF</span>
                    </div>
                    <div class="check">
                        <div class="check-box"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>
                        <span class="check-txt">Sauvegardes automatiques quotidiennes avec restauration garantie</span>
                    </div>
                </div>
            </div>
            <div class="security-cards">
                <div class="sec-card">
                    <div class="sec-card-ico"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                    <div class="sec-card-title">Chiffrement</div>
                    <div class="sec-card-desc">SSL/TLS et AES-256 sur toutes les communications</div>
                </div>
                <div class="sec-card">
                    <div class="sec-card-ico"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    <div class="sec-card-title">Accès par rôle</div>
                    <div class="sec-card-desc">Permissions granulaires par profil et par ressource</div>
                </div>
                <div class="sec-card">
                    <div class="sec-card-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                    <div class="sec-card-title">Disponibilité</div>
                    <div class="sec-card-desc">Infrastructure haute disponibilité avec monitoring continu</div>
                </div>
                <div class="sec-card">
                    <div class="sec-card-ico"><svg viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg></div>
                    <div class="sec-card-title">Sauvegardes</div>
                    <div class="sec-card-desc">Sauvegarde automatique et restauration point-in-time</div>
                </div>
            </div>
        </div>
    </div>

    <div class="cta-section">
        <div class="cta-box">
            <span class="section-tag">Accès à la plateforme</span>
            <h2>Prêt à accéder à votre<br><em>espace de travail</em> ?</h2>
            <p>Connectez-vous avec vos identifiants institutionnels pour accéder à votre espace sécurisé.</p>
            <a href="{{ route('login') }}" class="btn-cta">Accès sécurisé</a>
        </div>
    </div>

    <div class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <div class="footer-brand-logo">
                    <img src="https://vectorseek.com/wp-content/uploads/2023/09/Anp-Maroc-Logo-Vector.svg-.png" alt="ANP">
                    <div class="logo-divider"></div>
                    <span>Legal System</span>
                </div>
                <p>Plateforme officielle de gestion des dossiers juridiques de l'Agence Nationale des Ports du Maroc.</p>
            </div>
            <div class="footer-section">
                <h4>Plateforme</h4>
                <ul class="footer-links">
                    <li><a href="#">Tableau de bord</a></li>
                    <li><a href="#">Dossiers</a></li>
                    <li><a href="#">Documents</a></li>
                    <li><a href="#">Rapports</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Ressources</h4>
                <ul class="footer-links">
                    <li><a href="#">Documentation</a></li>
                    <li><a href="#">Guide utilisateur</a></li>
                    <li><a href="#">Confidentialité</a></li>
                    <li><a href="#">Conditions</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact</h4>
                <ul class="footer-links">
                    <li>contact@anp.ma</li>
                    <li>+212 5XX XXX XXX</li>
                    <li>Rabat, Maroc</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; 2026 Agence Nationale des Ports — Tous droits réservés</span>
            <span>Système d'information juridique v2.0</span>
        </div>
    </div>

    <script>
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.feature-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>