<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - MEDINOVA CHU</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css'])
</head>

<body class="auth-bg d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">

        <div class="col-md-5 col-lg-4">

            <div class="auth-card">

                <div class="text-center mb-4">
                    <div class="auth-logo">
                        🏥 MEDINOVA
                    </div>
                    <div class="auth-subtitle">
                        Plateforme Clinique CHU
                    </div>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" class="form-control" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-auth">
                            Se connecter
                        </button>
                    </div>

                </form>

                <div class="text-center mt-4 auth-footer">
                    Pas encore de compte ?
                    <a href="{{ route('register') }}">Créer un compte</a>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
