<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nouveau mot de passe - ANP Legal System</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --blue: #1e3a6e;
            --blue-l: #2952a3;
            --white: #fff;
            --gray-bg: #f5f7fa;
            --gray-400: #9aa3b5;
            --gray-600: #4a5568;
            --err: #dc3545;
            --success: #10b981;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, rgba(30,58,110,0.85), rgba(41,82,163,0.75)), url('https://le12.ma/fr/wp-content/uploads/2021/02/Concours-ANP-9-Postes-Dreamjob.jpg');
            background-size: cover;
            background-position: center;
        }

        .card {
            width: 100%;
            max-width: 450px;
            margin: 16px;
            background: rgba(255,255,255,0.98);
            border-radius: 24px;
            padding: 44px 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,.15);
            animation: fadeIn .6s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-officiel {
            max-width: 180px;
            width: 100%;
            margin: 0 auto 20px;
            display: block;
        }

        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            color: var(--blue);
            text-align: center;
        }

        h1 span {
            color: var(--blue-l);
        }

        .sub {
            font-size: .73rem;
            color: var(--gray-400);
            text-align: center;
            margin: 6px 0 28px;
        }

        .field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: .7rem;
            font-weight: 700;
            color: var(--gray-600);
            margin-bottom: 8px;
        }

        .inp-wrap {
            position: relative;
        }

        .inp-wrap svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            stroke: var(--gray-400);
        }

        input {
            width: 100%;
            height: 48px;
            background: var(--gray-bg);
            border: 1.5px solid #e2e6ef;
            border-radius: 12px;
            padding: 0 40px;
            font-size: .88rem;
            outline: none;
        }

        input:focus {
            border-color: var(--blue-l);
            box-shadow: 0 0 0 4px rgba(41,82,163,.12);
        }

        input.err {
            border-color: var(--err);
        }

        .toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
        }

        .btn {
            width: 100%;
            height: 52px;
            background: linear-gradient(135deg, var(--blue), var(--blue-l));
            color: #fff;
            border: none;
            border-radius: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: transform .2s;
            margin-top: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 24px;
            font-size: .82rem;
            color: var(--blue-l);
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.85rem;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .field-err {
            font-size: .74rem;
            color: var(--err);
            margin-top: 6px;
        }

        .foot {
            text-align: center;
            margin-top: 24px;
            font-size: .71rem;
            color: var(--gray-400);
        }
    </style>
</head>
<body>
<div class="card">
    <img src="https://blogger.googleusercontent.com/img/a/AVvXsEgPMF3vT8irkyJwIRaJyXkB6_5c9W0sZsuqW0d8GKQN5oq3jTqFLJ01rBA4avtp8Ld9r1e9Abkn-Cw0evvtPVMZRPYCeBM6eHib_7bYver1TsfbyVnRK0TG1GxXYOGjjaSV6pfZ4vjmtf8XYTIsWmG5UUEmzEDqRNpGFFkBessc-Tvf6U3wVxzx3hMohg=w640-h352" alt="ANP" class="logo-officiel">
    <h1>ANP <span>Legal System</span></h1>
    <div class="sub">NOUVEAU MOT DE PASSE</div>

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                ⚠️ {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

        <div class="field">
            <label>Email</label>
            <div class="inp-wrap">
                <svg viewBox="0 0 24 24">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <path d="m2 7 10 7 10-7"/>
                </svg>
                <input type="email" name="email" value="{{ $email ?? old('email') }}" readonly style="background: #eef2f8; cursor: not-allowed;">
            </div>
        </div>

        <div class="field">
            <label>Nouveau mot de passe</label>
            <div class="inp-wrap">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
                <button type="button" class="toggle" id="togglePassword">👁</button>
            </div>
            <div class="field-err" id="pErr"></div>
        </div>

        <div class="field">
            <label>Confirmer le mot de passe</label>
            <div class="inp-wrap">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="btn">Réinitialiser le mot de passe</button>
    </form>

    <a href="{{ route('login') }}" class="back-link">← Retour à la connexion</a>
    <div class="foot">&copy; 2026 Agence Nationale des Ports</div>
</div>

<script>
    document.getElementById('togglePassword')?.addEventListener('click', function() {
        const password = document.getElementById('password');
        password.type = password.type === 'password' ? 'text' : 'password';
    });
</script>
</body>
</html>