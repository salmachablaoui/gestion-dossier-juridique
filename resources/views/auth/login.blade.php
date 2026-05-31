<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ANP — Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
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
            --white: #ffffff;
            --gray-bg: #f5f7fa;
            --gray-400: #9aa3b5;
            --gray-600: #4a5568;
            --err: #dc3545;
            --success: #27ae60;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, rgba(21,44,82,0.92), rgba(30,58,110,0.85)), url('https://le12.ma/fr/wp-content/uploads/2021/02/Concours-ANP-9-Postes-Dreamjob.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        /* Carte de connexion agrandie */
        .card {
            width: 100%;
            max-width: 520px;          /* Largeur augmentée */
            margin: 24px;
            background: rgba(255,255,255,0.98);
            border-radius: 32px;
            padding: 56px 48px;        /* Padding intérieur plus grand */
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            animation: fadeIn 0.6s ease;
            backdrop-filter: blur(2px);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Logo officiel */
        .logo-officiel {
            max-width: 200px;
            width: 100%;
            margin: 0 auto 24px;
            display: block;
            transition: transform 0.3s ease;
        }

        .logo-officiel:hover {
            transform: scale(1.02);
        }

        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--blue-primary);
            text-align: center;
            letter-spacing: -0.3px;
        }

        h1 span {
            color: var(--blue-medium);
            font-weight: 700;
        }

        .sub {
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 1.5px;
            color: var(--gray-400);
            text-align: center;
            margin: 8px 0 32px;
            text-transform: uppercase;
        }

        /* Champs de formulaire */
        .field {
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-600);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .inp-wrap {
            position: relative;
        }

        .inp-wrap svg {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            stroke: var(--gray-400);
            stroke-width: 1.5;
        }

        input {
            width: 100%;
            height: 52px;              /* Hauteur augmentée */
            background: var(--gray-bg);
            border: 1.5px solid #e2e6ef;
            border-radius: 16px;
            padding: 0 48px;
            font-size: 0.95rem;
            font-weight: 500;
            outline: none;
            transition: all 0.2s ease;
            font-family: 'DM Sans', sans-serif;
        }

        input:focus {
            border-color: var(--blue-medium);
            box-shadow: 0 0 0 4px rgba(41,82,163,0.12);
            background: var(--white);
        }

        input.err {
            border-color: var(--err);
        }

        /* Bouton toggle password */
        .toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
            opacity: 0.6;
            transition: opacity 0.2s;
        }

        .toggle:hover {
            opacity: 1;
        }

        .field-err {
            font-size: 0.75rem;
            color: var(--err);
            margin-top: 8px;
            margin-left: 4px;
        }

        /* Messages d'erreur serveur */
        .server-err {
            background: #fff5f5;
            border: 1.5px solid #fecaca;
            border-radius: 16px;
            padding: 14px 16px;
            margin-bottom: 24px;
            color: #c0392b;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Ligne mot de passe oublié (checkbox supprimé) */
        .forgot-row {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 32px;
        }

        .forgot {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--blue-medium);
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot:hover {
            color: var(--blue-primary);
            text-decoration: underline;
        }

        /* Bouton de connexion */
        .btn {
            width: 100%;
            height: 56px;              /* Bouton plus grand */
            background: linear-gradient(135deg, var(--blue-primary), var(--blue-medium));
            color: var(--white);
            border: none;
            border-radius: 40px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(30,58,110,0.25);
        }

        .btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30,58,110,0.35);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* État de chargement */
        .btn.loading .txt {
            opacity: 0;
        }

        .btn .spin {
            display: none;
        }

        .btn.loading .spin {
            display: inline-block;
        }

        .ring {
            width: 22px;
            height: 22px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: var(--white);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: inline-block;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Footer */
        .foot {
            text-align: center;
            margin-top: 32px;
            font-size: 0.7rem;
            color: var(--gray-400);
            letter-spacing: 0.5px;
        }

        /* Responsive */
        @media (max-width: 560px) {
            .card {
                max-width: 94%;
                padding: 40px 28px;
            }
            h1 {
                font-size: 1.6rem;
            }
            .logo-officiel {
                max-width: 160px;
            }
        }
    </style>
</head>
<body>
<div class="card">
    <img src="https://blogger.googleusercontent.com/img/a/AVvXsEgPMF3vT8irkyJwIRaJyXkB6_5c9W0sZsuqW0d8GKQN5oq3jTqFLJ01rBA4avtp8Ld9r1e9Abkn-Cw0evvtPVMZRPYCeBM6eHib_7bYver1TsfbyVnRK0TG1GxXYOGjjaSV6pfZ4vjmtf8XYTIsWmG5UUEmzEDqRNpGFFkBessc-Tvf6U3wVxzx3hMohg=w640-h352" alt="ANP" class="logo-officiel">
    <h1>ANP <span>Legal</span> System</h1>
    <div class="sub">ACCÈS SÉCURISÉ • PLATEFORME OFFICIELLE</div>

    @if($errors->any())
    <div class="server-err">
        <span>⚠️</span>
        <div>
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    </div>
    @endif

    @if(session('status'))
    <div class="server-err" style="background:#e8f0fe; border-color:#b8d4f0; color:#1e3a6e;">
        <span>ℹ️</span>
        <div>{{ session('status') }}</div>
    </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
        @csrf
        <div class="field">
            <label>Email institutionnel</label>
            <div class="inp-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="2" y="4" width="20" height="16" rx="2" stroke="currentColor" fill="none"/>
                    <path d="m2 7 10 7 10-7" stroke="currentColor" fill="none"/>
                </svg>
                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="prenom.nom@anp.ma" autocomplete="email">
            </div>
            <div class="field-err" id="eErr"></div>
        </div>

        <div class="field">
            <label>Mot de passe</label>
            <div class="inp-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="11" width="18" height="11" rx="2" stroke="currentColor" fill="none"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" stroke="currentColor" fill="none"/>
                </svg>
                <input type="password" name="password" id="password" placeholder="••••••••" autocomplete="current-password">
                <button type="button" class="toggle" id="togglePw" aria-label="Afficher/masquer mot de passe">👁</button>
            </div>
            <div class="field-err" id="pErr"></div>
        </div>

        <!-- Checkbox "Se souvenir" totalement supprimée -->
        <div class="forgot-row">
            <a href="{{ route('password.request') }}" class="forgot">Mot de passe oublié ?</a>
        </div>

        <button type="submit" class="btn" id="submitBtn">
            <span class="txt">Se connecter</span>
            <span class="spin"><span class="ring"></span></span>
        </button>
    </form>
    <div class="foot">© 2026 Agence Nationale des Ports — Système juridique sécurisé</div>
</div>

<script>
    const email = document.getElementById('email');
    const pw = document.getElementById('password');
    const btn = document.getElementById('submitBtn');
    const eErr = document.getElementById('eErr');
    const pErr = document.getElementById('pErr');

    // Validation email
    function validEmail(v) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
    }

    // Activation du bouton en temps réel
    function checkFormValidity() {
        const emailValid = email.value.trim() && validEmail(email.value.trim());
        const pwdValid = pw.value.length >= 6;
        btn.disabled = !(emailValid && pwdValid);
    }

    email.addEventListener('input', checkFormValidity);
    pw.addEventListener('input', checkFormValidity);

    // Validation à la perte de focus
    email.addEventListener('blur', () => {
        if (!email.value.trim()) {
            eErr.innerText = 'Email requis';
            email.classList.add('err');
        } else if (!validEmail(email.value.trim())) {
            eErr.innerText = 'Veuillez entrer une adresse email valide (ex: nom@anp.ma)';
            email.classList.add('err');
        } else {
            eErr.innerText = '';
            email.classList.remove('err');
        }
        checkFormValidity();
    });

    pw.addEventListener('blur', () => {
        if (!pw.value) {
            pErr.innerText = 'Mot de passe requis';
            pw.classList.add('err');
        } else if (pw.value.length < 6) {
            pErr.innerText = 'Le mot de passe doit contenir au moins 6 caractères';
            pw.classList.add('err');
        } else {
            pErr.innerText = '';
            pw.classList.remove('err');
        }
        checkFormValidity();
    });

    // Toggle affichage mot de passe
    document.getElementById('togglePw').addEventListener('click', () => {
        const type = pw.type === 'password' ? 'text' : 'password';
        pw.type = type;
    });

    // Effet de chargement lors de la soumission
    document.getElementById('loginForm').addEventListener('submit', () => {
        if (!btn.disabled) {
            btn.classList.add('loading');
            btn.disabled = true;
        }
    });

    // Initialisation
    checkFormValidity();
</script>
</body>
</html>