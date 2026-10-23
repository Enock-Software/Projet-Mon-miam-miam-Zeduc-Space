<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Mon Miam Miam</title>
    <!-- Chargement propre du CSS dans Laravel avec asset() -->
    <link rel="stylesheet" href="{{ asset('css/Authentification.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <div class="auth-container">
        <!-- Bannière Visuelle Gauche -->
        <div class="auth-banner">
            <div class="auth-banner__overlay" style="background-image: url('{{ asset('images/poulet-dg.jpeg') }}');"></div>
            <img src="{{ asset('images/floral.png') }}" alt="Motif floral" class="auth-banner__floral">

            <div class="auth-banner__brand">
                Mon <span class="highlight">Miam</span> Miam
            </div>

            <div class="auth-banner__content">
                <div class="auth-banner__tag">BON RETOUR</div>
                <h2 class="auth-banner__title">Votre table vous<br><em>attend.</em></h2>
                <p class="auth-banner__desc">Retrouvez vos points, vos commandes et votre code de parrainage.</p>
            </div>
        </div>

        <!-- Formulaire Connexion Droite -->
        <div class="auth-form">
            <div class="auth-form__header">
                <div class="auth-form__tag"><span class="dash"></span> CONNEXION <span class="dash"></span></div>
                <p class="auth-form__subtitle">Heureux de vous revoir au ZeDuc@Space</p>
            </div>

            <!-- Message d'erreur dynamique si la connexion échoue -->
            @if (session('error'))
            <div style="color: red; font-size: 12px; margin-bottom: 10px; text-align: center;">
                {{ session('error') }}
            </div>
            @endif

            <!-- Formulaire pointant vers la route Laravel POST /connexion -->
            <form action="{{ route('login.post') }}" method="POST">
                <!-- Protection obligatoire contre les failles CSRF dans Laravel -->
                @csrf

                <div class="form-group">
                    <label class="form-label">Adresse e-mail</label>
                    <input type="email" name="email" class="form-input" placeholder="prenom.nom@ucac-icam.com" required>
                </div>

                <div class="form-group">
                    <div class="form-flex-label">
                        <label class="form-label">Mot de passe</label>
                        <a href="{{ route('password.request') }}" class="form-link">mot de passe oublié?</a>
                    </div>
                    <input type="password" name="mot_de_passe" class="form-input" required>
                </div>

                <label class="form-checkbox">
                    <input type="checkbox" name="remember">
                    Se souvenir de moi
                </label>

                <button type="submit" class="btn-submit">Se connecter</button>
            </form>

            <div class="auth-form__footer">
                Pas encore de compte?
                <a href="{{route('inscription')}}">Créer un compte.</a>
            </div>

            <div class="tip-box">
<<<<<<< HEAD
                <span>★</span> <strong>Astuce :</strong> {{ $pointsPourReduction }} points = {{ number_format($montantReduction, 0, ',', ' ') }} F offerts sur votre prochaine commande
=======
                <span>★</span> <strong>Astuce :</strong> 15 points = 1000F offerts sur votre prochaine commande
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
            </div>
        </div>
    </div>

</body>

</html>