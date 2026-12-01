
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VoluntHub | Sobre Nuestra Plataforma</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=20261201">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            background: #ffffff;
            color: #1a2b27;
        }

        .full-width-container {
            width: 100%;
            max-width: 1440px;
            margin: auto;
            padding: 0 3rem;
        }

        /* CABECERA */

        .header-custom {
            width: 100%;
            background: #ffffff;
            border-bottom: 1px solid #eef2f0;
            padding: 1rem 0;
            position: relative;
            z-index: 100;
        }

        .header-custom .navbar {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            min-height: 55px;
        }

        .header-custom .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            margin: 0;
            text-decoration: none;
        }

        .header-custom .volunthub-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .header-custom .volunthub-brand {
            color: #1a2b27;
            font-size: 1.45rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .header-custom .navbar-collapse {
            flex-grow: 1;
        }

        .header-custom .navbar-nav {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-left: auto;
        }

        .header-custom .nav-link-custom {
            display: block;
            color: #4a5568;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            padding: 10px 8px;
            white-space: nowrap;
            transition: color .2s;
        }

        .header-custom .nav-link-custom:hover {
            color: #477d22;
        }

        .header-custom .nav-link-custom.active {
            color: #477d22;
            border-bottom: 3px solid #8cc63f;
        }

        .btn-green-main {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #8cc63f;
            color: #17220c;
            border: 1px solid #8cc63f;
            border-radius: 12px;
            padding: 12px 22px;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            text-align: center;
            transition: background .2s;
        }

        .btn-green-main:hover {
            background: #7bb436;
            color: #17220c;
        }

        .header-custom .navbar-toggler {
            border: 1px solid #dce7d8;
            border-radius: 10px;
            padding: 8px 11px;
            background: white;
            box-shadow: none;
            margin-left: auto;
        }

        /* CONTENIDO */

        .about-main {
            padding: 65px 0;
        }

        .about-hero-title {
            font-size: clamp(2rem, 4.2vw, 3.5rem);
            font-weight: 800;
            line-height: 1.12;
            color: #111827;
            letter-spacing: -1px;
        }

        .about-description {
            color: #64748b;
            font-size: 1.12rem;
            line-height: 1.8;
        }

        .about-buttons {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 15px;
        }

        .about-buttons .btn {
            padding: 12px 22px;
            border-radius: 12px;
            font-weight: 700;
        }

        .card-image-box {
            width: 100%;
            min-height: 400px;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,.08);
            position: relative;
        }

        .card-image-box img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            inset: 0;
        }

        /* FOOTER */

        .footer-dark-custom {
            background: #0d3b36;
            color: #ffffff;
            padding: 65px 0 35px;
        }

        .footer-dark-custom a {
            color: rgba(255,255,255,.7);
            text-decoration: none;
        }

        .footer-dark-custom a:hover {
            color: #ffffff;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            align-items: center;
        }

        /* TABLET Y CELULAR */

        @media (max-width: 991.98px) {

            .full-width-container {
                padding-left: 22px;
                padding-right: 22px;
            }

            .header-custom {
                padding: 12px 0;
            }

            .header-custom .navbar {
                justify-content: space-between;
            }

            .header-custom .navbar-collapse {
                flex-basis: 100%;
                width: 100%;
            }

            .header-custom .navbar-collapse.show,
            .header-custom .navbar-collapse.collapsing {
                margin-top: 14px;
            }

            .header-custom .navbar-nav {
                width: 100%;
                flex-direction: column;
                align-items: stretch !important;
                gap: 4px;
                background: #ffffff;
                border: 1px solid #e7eee5;
                border-radius: 14px;
                padding: 12px;
                box-shadow: 0 8px 24px rgba(0,0,0,.06);
            }

            .header-custom .nav-link-custom {
                width: 100%;
                padding: 12px 14px;
                text-align: center;
                white-space: normal;
                border-radius: 9px;
            }

            .header-custom .nav-link-custom.active {
                border-bottom: none;
                background: #f1f9e9;
                color: #477d22;
            }

            .header-custom .btn-green-main {
                width: 100%;
                margin-top: 6px;
            }

            .header-custom .navbar-nav form,
            .header-custom .navbar-nav form button {
                width: 100%;
            }

            .about-main {
                padding: 42px 0;
            }

            .card-image-box {
                min-height: 350px;
                border-radius: 24px;
            }
        }

        @media (max-width: 575.98px) {

            .full-width-container {
                padding-left: 16px;
                padding-right: 16px;
            }

            .header-custom .volunthub-logo {
                width: 36px;
                height: 36px;
            }

            .header-custom .volunthub-brand {
                font-size: 1.15rem;
            }

            .about-main {
                padding: 32px 0;
            }

            .about-hero-title {
                font-size: clamp(1.75rem, 8vw, 2.15rem);
                line-height: 1.18;
                letter-spacing: -.5px;
            }

            .about-description {
                font-size: .95rem;
                line-height: 1.7;
            }

            .about-buttons {
                display: grid;
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .about-buttons a {
                width: 100%;
                min-height: 48px;
            }

            .card-image-box {
                min-height: 300px;
                border-radius: 20px;
            }

            .footer-dark-custom {
                padding: 40px 0 25px;
            }

            .footer-stat {
                margin-bottom: 18px;
            }

            .footer-stat h2 {
                font-size: 1.6rem;
            }

            .footer-stat span {
                font-size: .75rem;
            }

            .footer-links {
                justify-content: center;
                text-align: center;
                gap: 12px;
            }
        }
    </style>
<link rel="stylesheet" href="{{ asset('css/vh-confirm-global.css') }}?v=1">
</head>

<body>

    <!-- NAVEGACIÓN RESPONSIVE -->
    <header class="header-custom">
        <div class="full-width-container">

            <nav class="navbar navbar-expand-lg p-0">

                <a href="{{ route('home') }}"
                   class="navbar-brand">

                    <img
                        src="{{ asset('img/logo.jpg') }}"
                        alt="Logo VoluntHub"
                        class="volunthub-logo"
                    >

                    <span class="volunthub-brand">
                        VoluntHub
                    </span>
                </a>

                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuVoluntHub"
                    aria-controls="menuVoluntHub"
                    aria-expanded="false"
                    aria-label="Abrir menú de navegación"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse"
                     id="menuVoluntHub">

                    <div class="navbar-nav">

                        <a href="{{ route('home') }}"
                           class="nav-link-custom">
                            Inicio
                        </a>

                        <a href="{{ route('oportunidades.index') }}"
                           class="nav-link-custom">
                            Oportunidades
                        </a>

                        <a href="{{ route('nosotros') }}"
                           class="nav-link-custom active"
                           aria-current="page">
                            Nosotros
                        </a>

                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="nav-link-custom">
                                Mi Panel
                            </a>

                            <form method="POST"
                                  action="{{ route('logout') }}">
                                @csrf

                                <button
                                    type="submit"
                                    class="btn btn-outline-danger rounded-3">
                                    Cerrar sesión
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                               class="nav-link-custom">
                                Iniciar sesión
                            </a>

                            <a href="{{ route('register') }}"
                               class="btn-green-main">
                                Crear cuenta
                            </a>
                        @endauth

                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="about-main">
        <div class="full-width-container">

            <div class="row align-items-center g-4 g-lg-5">

                <div class="col-lg-6 pe-lg-5">

                    <span
                        class="fw-bold small text-uppercase mb-2 d-block"
                        style="color:#8cc63f;">
                        ✦ SOBRE NUESTRA PLATAFORMA
                    </span>

                    <h1 class="about-hero-title mb-4">
                        Conectando solidaridad en el corazón del Cusco
                    </h1>

                    <p class="about-description mb-4">
                        VoluntHub nació para acortar la brecha
                        entre organizaciones locales que necesitan
                        apoyo y ciudadanos comprometidos con
                        generar un impacto positivo en su comunidad.
                    </p>

                    <div class="about-buttons">

                        <a href="{{ route('oportunidades.index') }}"
                           class="btn-green-main">
                            Explorar causas &rarr;
                        </a>

                        <a href="{{ route('register') }}"
                           class="btn btn-outline-dark">
                            Registrar organización
                        </a>

                    </div>
                </div>

                <div class="col-lg-6">

                    <div class="card-image-box">

                        <img
                            src="{{ asset('img/hero-cusco.jpeg') }}"
                            alt="Voluntariado en Cusco"
                        >

                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- PIE DE PÁGINA -->
    <footer class="footer-dark-custom mt-5">
        <div class="full-width-container">

            <div class="row align-items-center
                        border-bottom border-secondary
                        border-opacity-25 pb-5 mb-5">

                <div class="col-md-4 mb-4 mb-md-0">

                    <span class="text-uppercase small
                                 text-white-50 fw-bold d-block mb-1">
                        NUESTRO IMPACTO
                    </span>

                    <h3 class="fw-bold text-white fs-2">
                        Crece con cada persona
                    </h3>
                </div>

                <div class="col-md-8">

                    <div class="row text-center">

                        <div class="col-4 footer-stat">

                            <h2 style="color:#8cc63f;"
                                class="fw-bold">
                                +500
                            </h2>

                            <span class="small text-white-50">
                                Voluntarios registrados
                            </span>
                        </div>

                        <div class="col-4 footer-stat">

                            <h2 style="color:#8cc63f;"
                                class="fw-bold">
                                +30
                            </h2>

                            <span class="small text-white-50">
                                Organizaciones aliadas
                            </span>
                        </div>

                        <div class="col-4 footer-stat">

                            <h2 style="color:#8cc63f;"
                                class="fw-bold">
                                +1200
                            </h2>

                            <span class="small text-white-50">
                                Horas de voluntariado
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row
                        justify-content-between align-items-center gap-3">

                <div class="text-center text-md-start">

                    <span class="fw-bold fs-3 text-white">
                        VoluntHub
                    </span>

                    <p class="small text-white-50 mb-0 mt-1">
                        Conectamos personas con causas que transforman Cusco.
                    </p>
                </div>

                <div class="footer-links small">

                    <a href="{{ route('oportunidades.index') }}">
                        Oportunidades
                    </a>

                    <a href="{{ route('nosotros') }}">
                        Nosotros
                    </a>

                    <a href="#">
                        Contacto
                    </a>

                    <span class="text-white-50">
                        © 2026 VoluntHub
                    </span>

                </div>
            </div>
        </div>
    </footer>

    <!-- BOOTSTRAP JS PARA MENU MOVIL -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script defer src="{{ asset('js/vh-confirm-global.js') }}?v=1"></script>
</body>
</html>
