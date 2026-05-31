<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ANP Legal System - Plateforme Juridique Officielle</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --blue-deep: #152c52;
            --blue-primary: #1e3a6e;
            --blue-medium: #2952a3;
            --blue-soft: #eef2f8;
            --blue-light-bg: #f0f4fa;
            --white: #ffffff;
            --gray-text: #1e293b;
            --gray-light: #5a6e8a;
            --gray-border: #e2e8f0;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
            --shadow-md: 0 8px 24px rgba(0,0,0,0.08);
            --transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--white);
            color: var(--gray-text);
            line-height: 1.5;
            scroll-behavior: smooth;
        }

        /* Navigation - identique au style sidebar */
        .navbar {
            background: linear-gradient(135deg, var(--blue-primary) 0%, var(--blue-deep) 100%);
            padding: 20px 64px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .logo img {
            height: 48px;
            width: auto;
            object-fit: contain;
            filter: brightness(0) invert(1);
            transition: var(--transition);
        }

        .logo img:hover {
            transform: scale(1.02);
        }

        .logo-divider {
            width: 1px;
            height: 36px;
            background: rgba(255,255,255,0.2);
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }

        .logo-text .logo-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.5px;
        }

        .logo-text .logo-sub {
            font-size: 0.65rem;
            color: rgba(255,255,255,0.7);
            letter-spacing: 1.5px;
            font-weight: 400;
        }

        .nav-links {
            display: flex;
            gap: 32px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: rgba(255,255,255,0.8);
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: #fff;
        }

        .nav-btn {
            background: rgba(255,255,255,0.12) !important;
            color: #fff !important;
            padding: 10px 28px !important;
            border-radius: 40px !important;
            font-weight: 600 !important;
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .nav-btn:hover {
            background: rgba(255,255,255,0.22) !important;
            transform: translateY(-1px);
        }

        /* Hero Section - cohérente avec le thème */
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 80px 64px;
            gap: 60px;
            background: linear-gradient(135deg, #f8fafd 0%, #eef2f8 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -5%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(30,58,110,0.04) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-content {
            flex: 1;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(30,58,110,0.1);
            padding: 6px 18px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--blue-primary);
            letter-spacing: 1px;
            margin-bottom: 28px;
            border: 1px solid rgba(30,58,110,0.15);
        }

        .hero-badge::before {
            content: "⚖️";
            font-size: 0.8rem;
        }

        .hero-content h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.5rem;
            margin-bottom: 20px;
            line-height: 1.2;
            color: var(--blue-deep);
            font-weight: 700;
        }

        .hero-content h1 span {
            color: var(--blue-medium);
            border-bottom: 3px solid var(--blue-medium);
            display: inline-block;
            padding-bottom: 2px;
        }

        .hero-content p {
            font-size: 1rem;
            line-height: 1.7;
            margin-bottom: 40px;
            color: var(--gray-light);
            max-width: 520px;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--blue-primary) 0%, var(--blue-deep) 100%);
            color: white;
            padding: 14px 32px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-block;
            box-shadow: var(--shadow-sm);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30,58,110,0.3);
        }

        .btn-secondary {
            background: transparent;
            color: var(--blue-primary);
            padding: 14px 32px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid var(--blue-primary);
            transition: var(--transition);
        }

        .btn-secondary:hover {
            background: rgba(30,58,110,0.05);
            transform: translateY(-1px);
        }

        .hero-stats {
            flex: 0.6;
            background: white;
            border-radius: 28px;
            padding: 32px 28px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-border);
        }

        .stat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
        }

        .stat-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 800;
            color: var(--blue-primary);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--gray-light);
            margin-top: 6px;
            font-weight: 500;
        }

        /* Features - cartes modernes */
        .features {
            padding: 100px 64px;
            background: white;
        }

        .section-title {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 64px;
        }

        .section-tag {
            font-size: 0.7rem;
            letter-spacing: 3px;
            color: var(--blue-medium);
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 16px;
            display: inline-block;
        }

        .section-title h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.4rem;
            color: var(--blue-deep);
            margin-bottom: 20px;
        }

        .section-title h2 span {
            color: var(--blue-medium);
        }

        .section-title p {
            color: var(--gray-light);
            font-size: 1rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            max-width: 1280px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 32px;
            transition: var(--transition);
            border: 1px solid var(--gray-border);
            box-shadow: var(--shadow-sm);
        }

        .feature-card:hover {
            transform: translateY(-6px);
            border-color: var(--blue-medium);
            box-shadow: var(--shadow-md);
        }

        .feature-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, rgba(30,58,110,0.1) 0%, rgba(21,44,82,0.05) 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }

        .feature-icon svg {
            width: 28px;
            height: 28px;
            stroke: var(--blue-primary);
            stroke-width: 1.5;
            fill: none;
        }

        .feature-card h3 {
            font-size: 1.2rem;
            margin-bottom: 12px;
            font-weight: 700;
            color: var(--blue-deep);
        }

        .feature-card p {
            color: var(--gray-light);
            line-height: 1.6;
            font-size: 0.9rem;
        }

        /* Security section */
        .security {
            background: linear-gradient(135deg, var(--blue-soft) 0%, #e8eff8 100%);
            padding: 100px 64px;
        }

        .security-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .security-left .section-tag {
            text-align: left;
        }

        .security-left h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            color: var(--blue-deep);
            margin-bottom: 20px;
        }

        .security-left h2 span {
            color: var(--blue-medium);
        }

        .security-desc {
            color: var(--gray-light);
            margin-bottom: 32px;
            line-height: 1.7;
        }

        .check-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .check-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .check-icon {
            width: 22px;
            height: 22px;
            background: rgba(30,58,110,0.12);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .check-icon svg {
            width: 12px;
            height: 12px;
            stroke: var(--blue-primary);
            stroke-width: 2.5;
        }

        .check-text {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray-text);
        }

        .security-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .sec-card {
            background: white;
            padding: 24px;
            border-radius: 20px;
            transition: var(--transition);
            border: 1px solid rgba(30,58,110,0.1);
        }

        .sec-card:hover {
            transform: translateY(-4px);
            border-color: var(--blue-medium);
            box-shadow: var(--shadow-md);
        }

        .sec-icon {
            width: 48px;
            height: 48px;
            background: rgba(30,58,110,0.08);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }

        .sec-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--blue-primary);
        }

        .sec-card h4 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--blue-deep);
        }

        .sec-card p {
            font-size: 0.8rem;
            color: var(--gray-light);
            line-height: 1.5;
        }

        /* CTA - fond dégradé comme la sidebar */
        .cta-section {
            padding: 100px 64px;
            background: linear-gradient(135deg, var(--blue-deep) 0%, var(--blue-primary) 100%);
            text-align: center;
        }

        .cta-card {
            max-width: 720px;
            margin: 0 auto;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border-radius: 48px;
            padding: 56px 48px;
            border: 1px solid rgba(255,255,255,0.15);
        }

        .cta-card .section-tag {
            color: rgba(255,255,255,0.8);
        }

        .cta-card h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            color: white;
            margin-bottom: 18px;
        }

        .cta-card h2 span {
            color: #8ab3e0;
        }

        .cta-card p {
            color: rgba(255,255,255,0.7);
            margin-bottom: 36px;
        }

        .btn-cta {
            background: white;
            color: var(--blue-deep);
            padding: 14px 40px;
            border-radius: 40px;
            font-weight: 700;
            text-decoration: none;
            transition: var(--transition);
            display: inline-block;
        }

        .btn-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            background: #f0f4fa;
        }

        /* Footer */
        .footer {
            background: var(--blue-deep);
            color: white;
            padding: 64px 64px 32px;
        }

        .footer-grid {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 48px;
            margin-bottom: 48px;
        }

        .footer-logo img {
            height: 48px;
            filter: brightness(0) invert(1);
            margin-bottom: 16px;
        }

        .footer-logo p {
            font-size: 0.8rem;
            opacity: 0.7;
            line-height: 1.6;
        }

        .footer-col h4 {
            font-size: 0.7rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #8ab3e0;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            text-decoration: none;
            color: rgba(255,255,255,0.6);
            font-size: 0.85rem;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            max-width: 1280px;
            margin: 0 auto;
            padding-top: 28px;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
            font-size: 0.7rem;
            opacity: 0.5;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .navbar, .hero, .features, .security, .cta-section, .footer {
                padding-left: 32px;
                padding-right: 32px;
            }
            .hero {
                flex-direction: column;
                text-align: center;
            }
            .hero-content p {
                max-width: 100%;
            }
            .hero-buttons {
                justify-content: center;
            }
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .security-inner {
                grid-template-columns: 1fr;
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 16px;
            }
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            .features-grid {
                grid-template-columns: 1fr;
            }
            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .footer-bottom {
                flex-direction: column;
                gap: 12px;
                text-align: center;
            }
            .hero-stats {
                width: 100%;
            }
        }

        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.7s ease;
        }
        .fade-up.appear {
            opacity: 1;
            transform: translateY(0);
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
            <h1>Gestion des dossiers<br>juridiques <span>centralisée</span></h1>
            <p>Solution intégrée pour le suivi, l'archivage et le pilotage des procédures juridiques au sein de l'Agence Nationale des Ports.</p>
            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn-primary">Accéder à la plateforme</a>
                <a href="#fonctionnalites" class="btn-secondary">Découvrir</a>
            </div>
        </div>
        <div class="hero-stats">
            <div class="stat-grid">
                <div class="stat-cell"><div class="stat-number">500+</div><div class="stat-label">Dossiers gérés</div></div>
                <div class="stat-cell"><div class="stat-number">100%</div><div class="stat-label">Chiffrement AES</div></div>
                <div class="stat-cell"><div class="stat-number">24/7</div><div class="stat-label">Disponibilité</div></div>
                <div class="stat-cell"><div class="stat-number">12</div><div class="stat-label">Ports couverts</div></div>
            </div>
        </div>
    </div>

    <div class="features" id="fonctionnalites">
        <div class="section-title">
            <span class="section-tag">Fonctionnalités</span>
            <h2>Une plateforme pour <span>les juristes</span> de l'ANP</h2>
            <p>Des outils adaptés aux enjeux juridiques et contentieux de l'administration portuaire.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card fade-up"><div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><h3>Gestion centralisée</h3><p>Tous vos dossiers juridiques accessibles en un espace structuré et sécurisé.</p></div>
            <div class="feature-card fade-up"><div class="feature-icon"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div><h3>Sécurité renforcée</h3><p>Authentification multi-facteurs et chiffrement conforme aux normes publiques.</p></div>
            <div class="feature-card fade-up"><div class="feature-icon"><svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div><h3>Tableaux de bord</h3><p>Visualisation en temps réel des indicateurs de performance juridique.</p></div>
            <div class="feature-card fade-up"><div class="feature-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/></svg></div><h3>Gestion des rôles</h3><p>Contrôle d'accès granulaire par profil avec journalisation complète.</p></div>
            <div class="feature-card fade-up"><div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M4 22h14a2 2 0 0 0 2-2V7.5L14.5 2H6a2 2 0 0 0-2 2v4"/><polyline points="14 2 14 8 20 8"/><path d="m3 15 2 2 4-4"/></svg></div><h3>Scan documentaire</h3><p>Numérisation, indexation et recherche plein texte des actes.</p></div>
            <div class="feature-card fade-up"><div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></div><h3>Alertes échéances</h3><p>Notifications automatiques pour les délais contentieux critiques.</p></div>
        </div>
    </div>

    <div class="security" id="securite">
        <div class="security-inner">
            <div class="security-left">
                <span class="section-tag">Sécurité & conformité</span>
                <h2>Vos données <span>protégées</span> à chaque niveau</h2>
                <p class="security-desc">Architecture respectant les exigences des systèmes d'information de l'administration publique marocaine.</p>
                <div class="check-list">
                    <div class="check-item"><div class="check-icon"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div><span class="check-text">Chiffrement AES-256 au repos et en transit</span></div>
                    <div class="check-item"><div class="check-icon"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div><span class="check-text">Journalisation complète des actions utilisateur</span></div>
                    <div class="check-item"><div class="check-icon"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div><span class="check-text">Sessions sécurisées avec expiration automatique</span></div>
                    <div class="check-item"><div class="check-icon"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div><span class="check-text">Sauvegardes automatiques quotidiennes</span></div>
                </div>
            </div>
            <div class="security-cards">
                <div class="sec-card"><div class="sec-icon"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div><h4>Chiffrement</h4><p>SSL/TLS et AES-256 sur toutes les communications</p></div>
                <div class="sec-card"><div class="sec-icon"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><h4>Accès par rôle</h4><p>Permissions granulaires par profil et ressource</p></div>
                <div class="sec-card"><div class="sec-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div><h4>Disponibilité</h4><p>Haute disponibilité avec monitoring continu</p></div>
                <div class="sec-card"><div class="sec-icon"><svg viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg></div><h4>Sauvegardes</h4><p>Sauvegarde automatique et restauration garantie</p></div>
            </div>
        </div>
    </div>

    <div class="cta-section">
        <div class="cta-card">
            <span class="section-tag">Accès plateforme</span>
            <h2>Prêt à accéder à votre <span>espace de travail</span> ?</h2>
            <p>Connectez-vous avec vos identifiants institutionnels pour accéder à votre espace sécurisé.</p>
            <a href="{{ route('login') }}" class="btn-cta">Accès sécurisé</a>
        </div>
    </div>

    <div class="footer">
        <div class="footer-grid">
            <div class="footer-logo"><img src="https://vectorseek.com/wp-content/uploads/2023/09/Anp-Maroc-Logo-Vector.svg-.png" alt="ANP"><p>Plateforme officielle de gestion des dossiers juridiques de l'ANP</p></div>
            <div class="footer-col"><h4>Plateforme</h4><ul class="footer-links"><li><a href="#">Tableau de bord</a></li><li><a href="#">Dossiers</a></li><li><a href="#">Documents</a></li><li><a href="#">Rapports</a></li></ul></div>
            <div class="footer-col"><h4>Ressources</h4><ul class="footer-links"><li><a href="#">Documentation</a></li><li><a href="#">Guide utilisateur</a></li><li><a href="#">Confidentialité</a></li><li><a href="#">Conditions</a></li></ul></div>
            <div class="footer-col"><h4>Contact</h4><ul class="footer-links"><li>contact@anp.ma</li><li>+212 5XX XXX XXX</li><li>Rabat, Maroc</li></ul></div>
        </div>
        <div class="footer-bottom"><span>© 2026 Agence Nationale des Ports — Tous droits réservés</span><span>Système d'information juridique v2.0</span></div>
    </div>

    <script>
        const faders = document.querySelectorAll('.fade-up');
        const appearObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    entry.target.classList.add('appear');
                    appearObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        faders.forEach(el => appearObserver.observe(el));

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const target = this.getAttribute('href');
                if(target !== "#" && target !== "") {
                    e.preventDefault();
                    const element = document.querySelector(target);
                    if(element) element.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
</body>
</html>