<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - MEDINOVA CHU</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css'])
</head>

<body class="auth-bg d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">

        <div class="col-md-6 col-lg-5">

            <div class="auth-card">

                <div class="text-center mb-4">
                    <div class="auth-logo">
                        🏥 MEDINOVA
                    </div>
                    <div class="auth-subtitle">
                        Création de compte professionnel
                    </div>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label>Nom</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Confirmer mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-auth">
                            Créer le compte
                        </button>
                    </div>

                </form>

                <div class="text-center mt-4 auth-footer">
                    Déjà un compte ?
                    <a href="{{ route('login') }}">Se connecter</a>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
