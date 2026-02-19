<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MEDINOVA CHU</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css'])
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand fw-bold">🏥 MEDINOVA</span>

        <div class="ms-auto">
            <a href="{{ route('login') }}" class="btn btn-outline-light me-2">
                Connexion
            </a>
            <a href="{{ route('register') }}" class="btn btn-warning">
                Créer un compte
            </a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero-section py-5">
    <div class="container text-center">

        <h1 class="display-5 fw-bold fade-in">
            Plateforme Nationale de Gestion Clinique
        </h1>

        <p class="lead mt-3 fade-in delay-1">
            Optimisez la gestion des patients, consultations et imagerie
            au sein des CHU avec une solution moderne et sécurisée.
        </p>

        <div class="mt-4 fade-in delay-2">
            <a href="{{ route('login') }}" class="btn btn-light btn-lg me-3">
                Accéder à la plateforme
            </a>
            <a href="{{ route('register') }}" class="btn btn-warning btn-lg">
                Créer un compte
            </a>
        </div>

    </div>
</section>

<section class="py-5 bg-white text-center">
    <div class="container">

        <div class="row">

            <div class="col-md-3">
                <h2 class="fw-bold text-primary">+12</h2>
                <p>CHU connectés</p>
            </div>

            <div class="col-md-3">
                <h2 class="fw-bold text-success">+250k</h2>
                <p>Dossiers patients</p>
            </div>

            <div class="col-md-3">
                <h2 class="fw-bold text-warning">+1M</h2>
                <p>Consultations</p>
            </div>

            <div class="col-md-3">
                <h2 class="fw-bold text-danger">99.9%</h2>
                <p>Disponibilité</p>
            </div>

        </div>

    </div>
</section>

<section class="py-5 bg-light">
    <div class="container text-center">
        <h2>Conformité & Sécurité</h2>
        <p class="text-muted">
            Hébergement sécurisé, isolation par CHU, chiffrement des données,
            conformité aux normes de confidentialité médicale.
        </p>
    </div>
</section>



<!-- POURQUOI MEDINOVA -->
<section class="py-5 bg-white">
    <div class="container text-center">

        <h2 class="mb-5">Pourquoi MEDINOVA ?</h2>

        <div class="row">

            <div class="col-md-4 fade-in">
                <i class="bi bi-shield-lock fs-1 text-primary"></i>
                <h5 class="mt-3">Sécurité Maximale</h5>
                <p class="text-muted">
                    Isolation des données par CHU, rôles stricts,
                    conformité confidentialité médicale.
                </p>
            </div>

            <div class="col-md-4 fade-in delay-1">
                <i class="bi bi-lightning-charge fs-1 text-success"></i>
                <h5 class="mt-3">Rapidité Clinique</h5>
                <p class="text-muted">
                    Accès rapide aux dossiers et consultations,
                    pensé pour les médecins pressés.
                </p>
            </div>

            <div class="col-md-4 fade-in delay-2">
                <i class="bi bi-cpu fs-1 text-warning"></i>
                <h5 class="mt-3">Assistance IA</h5>
                <p class="text-muted">
                    Suggestion de syndromes et analyse imagerie
                    pour aider à la décision médicale.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- CAPTURE DASHBOARD -->
<section class="py-5 bg-light">
    <div class="container text-center">

        <h2 class="mb-4">Une Interface Moderne et Intuitive</h2>

        <div class="fade-in delay-1">
            <img src="/images/dashboard-preview.png"
                 class="img-fluid shadow rounded"
                 style="max-width:900px;">
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="text-center py-4 bg-dark text-white">
    <small>
        © {{ date('Y') }} MEDINOVA CHU - Solution Nationale de Gestion Clinique
    </small>
</footer>

</body>
</html>
