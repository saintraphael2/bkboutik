<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css"
          integrity="sha512-1PKOgIY59xJ8Co8+NE6FZ+LOAZKjy+KY8iq0G4B3CyeY6wYHN3yt9PW0XpSriVlkMXe40PTKnXrLnZ9+fkDaog=="
          crossorigin="anonymous"/>

    <link href="{{ 'css/app.css' }}" rel="stylesheet">
        <link href="{{ 'css/app_custom.css' }}" rel="stylesheet">

    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
</head>
<body class="auth-body">

<main class="auth">

    {{-- ===== Panneau gauche : marque ===== --}}
    <aside class="auth__brand">
        <span class="auth__orb auth__orb--1"></span>
        <span class="auth__orb auth__orb--2"></span>
        <span class="auth__orb auth__orb--3"></span>

        <div class="auth__brand-inner">
            <div class="auth__logo-card">
                <img src="{{ asset('images/logo_bk_zed.png') }}" alt="{{ config('app.name') }}">
            </div>

            <h2>Pilotez votre activité en toute simplicité</h2>
            <p>Ventes, stock, caisse et livraisons réunis dans une seule application.</p>

            <ul class="auth__features">
                <li><i class="fas fa-boxes"></i> Produits et stock suivis en temps réel</li>
                <li><i class="fas fa-cash-register"></i> Caisse et ventes toujours à jour</li>
                <li><i class="fas fa-truck"></i> Livraisons organisées et tracées</li>
            </ul>
        </div>
    </aside>

    {{-- ===== Panneau droit : formulaire ===== --}}
    <section class="auth__side">
        <div class="auth__box">

            <div class="auth__mobile-logo">
                <img src="{{ asset('images/logo_bk_zed.png') }}" alt="{{ config('app.name') }}">
            </div>

            <header class="auth__head">
                <span class="auth__eyebrow">{{ config('app.name') }}</span>
                <h1>Connexion</h1>
                <p>Entrez vos identifiants pour accéder à votre espace.</p>
            </header>

            <form method="post" action="{{ url('/login') }}" id="login-form" novalidate>
                @csrf

                <div class="auth-field">
                    <label for="email">Email</label>
                    <div class="auth-input @error('email') has-error @enderror">
                        <i class="fas fa-envelope auth-input__icon"></i>
                        <input id="email"
                               type="text"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="votre@email.com"
                               autocomplete="username"
                               autofocus>
                    </div>
                    @error('email')
                        <span class="auth-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password">Mot de passe</label>
                    <div class="auth-input @error('password') has-error @enderror">
                        <i class="fas fa-lock auth-input__icon"></i>
                        <input id="password"
                               type="password"
                               name="password"
                               placeholder="••••••••"
                               autocomplete="current-password">
                        <button type="button" class="auth-input__toggle" data-toggle-password="password" aria-label="Afficher le mot de passe">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="auth-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="auth-submit">
                    <span>Se connecter</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <footer class="auth__foot">
                © {{ date('Y') }} {{ config('app.name') }}
            </footer>
        </div>
    </section>
</main>

<script src="{{ 'js/app.js' }}"></script>
<script src="{{ 'js/jquery.md5.js' }}"></script>
<script>
    // Afficher / masquer le mot de passe
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.togglePassword);
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('i').className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    });

    // Spinner sur le bouton pendant l'envoi
    document.getElementById('login-form').addEventListener('submit', function (e) {
        e.target.querySelector('.auth-submit').classList.add('is-loading');
    });
</script>
</body>
</html>