<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MEDINOVA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="app-bg">

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="sidebar-header text-center mb-4">
            <img src="/images/medinova-logo.png" height="45">
        </div>

        <ul class="sidebar-menu">

            <li>
                <a href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa-solid fa-user-injured"></i>
                    <span>Patients</span>
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa-solid fa-stethoscope"></i>
                    <span>Consultations</span>
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Urgences</span>
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa-solid fa-bed"></i>
                    <span>Hospitalisations</span>
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa-solid fa-x-ray"></i>
                    <span>Imagerie</span>
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa-solid fa-flask"></i>
                    <span>Laboratoire</span>
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa-solid fa-gear"></i>
                    <span>Paramètres</span>
                </a>
            </li>

        </ul>

    </div>

    <!-- MAIN -->
    <div class="main-content flex-fill">

        <!-- TOPBAR -->
<div class="dropdown">

    <button class="user-btn dropdown-toggle" type="button"
            data-bs-toggle="dropdown" aria-expanded="false">

        <i class="fa-solid fa-user-circle me-2"></i>
        {{ auth()->user()->name }}

    </button>

    <ul class="dropdown-menu dropdown-menu-end shadow">

        <li>
            <a class="dropdown-item" href="#">
                <i class="fa-solid fa-user me-2"></i> Mon Profil
            </a>
        </li>

        <li>
            <a class="dropdown-item" href="#">
                <i class="fa-solid fa-gear me-2"></i> Paramètres
            </a>
        </li>

        <li><hr class="dropdown-divider"></li>

        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>
                    Déconnexion
                </button>
            </form>
        </li>

    </ul>

</div>


        <div class="content-wrapper p-4">
            @yield('content')
        </div>

    </div>

</div>

</body>
</html>
