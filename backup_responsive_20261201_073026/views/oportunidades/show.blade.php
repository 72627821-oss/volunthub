
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $oportunidad->titulo }} | VoluntHub</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="{{ asset('css/volunthub-global.css') }}?v=1">

    <style>
        :root {
            --vh-green: #8cc63f;
            --vh-dark: #14532d;
            --vh-text: #20342b;
            --vh-muted: #66766a;
            --vh-bg: #f5f8f5;
        }

        body {
            background: var(--vh-bg);
            font-family: Arial, sans-serif;
            color: var(--vh-text);
            margin: 0;
        }

        /* =====================================
           NAVEGACION
        ===================================== */

        .navbar-custom {
            background: #ffffff;
            border-bottom: 1px solid #e7eee8;
            padding: 14px 0;
        }

        .navbar-custom .navbar-brand {
            font-size: 22px;
            color: var(--vh-dark) !important;
            font-weight: 800;
        }

        .nav-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .nav-actions .btn {
            border-radius: 10px;
            border: 1px solid #c6dcc5;
            color: var(--vh-dark);
            background: #ffffff;
            font-weight: 600;
            padding: 8px 14px;
        }

        .nav-actions .btn:hover {
            background: #eff8ed;
            color: var(--vh-dark);
        }

        /* =====================================
           CONTENEDOR PRINCIPAL
        ===================================== */

        .detail-container {
            max-width: 1050px;
            margin: 0 auto;
            padding: 35px 20px 70px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            border: 1px solid #cce1c7;
            border-radius: 12px;
            color: var(--vh-dark);
            background: #ffffff;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 24px;
            transition: background .2s;
        }

        .back-link:hover {
            background: #eff8ed;
            color: var(--vh-dark);
        }

        /* =====================================
           TARJETA PRINCIPAL
        ===================================== */

        .detail-card {
            background: #ffffff;
            border: 1px solid #e5eee5;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(20, 83, 45, .08);
        }

        /* =====================================
           PORTADA DE LA OPORTUNIDAD
        ===================================== */

        .opportunity-cover {
            height: 390px;
            width: 100%;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #d9ebd4, #9fc99b);
        }

        .opportunity-cover .cover-image {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform .5s ease;
        }

        @media (hover: hover) {
            .opportunity-cover:hover .cover-image {
                transform: scale(1.025);
            }
        }

        /* Degradado para mejorar la lectura */
        .cover-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(0, 0, 0, 0) 25%,
                rgba(4, 30, 17, .25) 58%,
                rgba(4, 30, 17, .82) 100%
            );
            pointer-events: none;
        }

        .cover-content {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 2;
            padding: 34px 40px;
            color: #ffffff;
        }

        .cover-category {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,.94);
            color: var(--vh-dark);
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .cover-title {
            font-size: clamp(28px, 4vw, 43px);
            font-weight: 800;
            line-height: 1.16;
            margin: 0 0 12px;
            color: #ffffff;
            text-shadow: 0 2px 12px rgba(0,0,0,.18);
            overflow-wrap: anywhere;
        }

        .cover-organization {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            color: rgba(255,255,255,.92);
            font-size: 14px;
            font-weight: 500;
        }

        /* =====================================
           CONTENIDO
        ===================================== */

        .detail-body {
            padding: 40px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 800;
            color: #20342b;
            margin-bottom: 18px;
        }

        .section-description {
            color: #5d6e63;
            font-size: 15px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* =====================================
           INFORMACION DE LA ACTIVIDAD
        ===================================== */

        .detail-box {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            background: #f1f8ef;
            border: 1px solid #e1efdc;
            border-radius: 16px;
            padding: 19px;
            height: 100%;
            min-width: 0;
        }

        .detail-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 12px;
            background: #ffffff;
            color: #418333;
            font-size: 20px;
        }

        .detail-box strong {
            font-size: 12px;
            display: block;
            margin-bottom: 5px;
            color: #647766;
        }

        .detail-box p {
            font-size: 15px;
            margin: 0;
            font-weight: 700;
            color: #233b2b;
            overflow-wrap: anywhere;
        }

        .status-available {
            color: #228445 !important;
        }

        /* =====================================
           UBICACION
        ===================================== */

        .location-section {
            background: #f9fbf8;
            border: 1px solid #e5ede4;
            border-radius: 20px;
            padding: 26px;
        }

        .location-section p {
            color: #68776b;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .btn-primary-vh {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            background: var(--vh-green);
            border: 1px solid var(--vh-green);
            border-radius: 12px;
            padding: 12px 19px;
            color: #1e3214;
            font-weight: 800;
            text-decoration: none;
            transition: background .2s, transform .2s;
        }

        .btn-primary-vh:hover {
            background: #7bb735;
            border-color: #7bb735;
            color: #1e3214;
        }

        .btn-outline-vh {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid #bdd9b6;
            border-radius: 12px;
            padding: 12px 19px;
            color: var(--vh-dark);
            font-weight: 700;
            text-decoration: none;
        }

        .btn-outline-vh:hover {
            background: #eef8eb;
            color: var(--vh-dark);
        }

        /* =====================================
           POSTULACIONES
        ===================================== */

        .application-section {
            background: linear-gradient(
                135deg,
                #eff9e9 0%,
                #f8fcf6 100%
            );
            border: 1px solid #dfedd9;
            border-radius: 20px;
            padding: 28px;
        }

        .application-section h5 {
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .application-section p {
            color: #5d6d61;
            line-height: 1.6;
        }

        .application-section .btn:disabled {
            border-radius: 12px;
            padding: 12px 20px;
        }

        /* =====================================
           PIE DE PAGINA
        ===================================== */

        .footer-vh {
            text-align: center;
            color: #8a9a8d;
            font-size: 13px;
            padding: 25px 15px;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 767.98px) {

            .navbar-custom .container {
                gap: 12px;
                align-items: flex-start;
            }

            .nav-actions {
                width: 100%;
            }

            .nav-actions .btn {
                flex: 1 1 auto;
                font-size: 12px;
                padding: 9px;
                text-align: center;
            }

            .detail-container {
                padding: 20px 12px 45px;
            }

            .detail-card {
                border-radius: 18px;
            }

            .opportunity-cover {
                height: 300px;
            }

            .cover-content {
                padding: 24px 22px;
            }

            .cover-title {
                font-size: clamp(24px, 6vw, 32px);
            }

            .detail-body {
                padding: 22px 18px;
            }

            .detail-box {
                padding: 15px;
            }

            .detail-icon {
                width: 38px;
                height: 38px;
                min-width: 38px;
            }

            .location-section,
            .application-section {
                padding: 20px;
            }

            .location-section .btn-primary-vh,
            .location-section .btn-outline-vh {
                flex: 1 1 100%;
            }
        }

        @media (max-width: 390px) {
            .opportunity-cover {
                height: 270px;
            }

            .cover-content {
                padding: 20px 16px;
            }

            .cover-title {
                font-size: 23px;
            }

            .detail-body {
                padding: 18px 14px;
            }

            .detail-box {
                gap: 10px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .opportunity-cover .cover-image {
                transition: none;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>

<body class="vh-app">

    <!-- NAVEGACION -->
    <nav class="navbar navbar-custom">
        <div class="container">

            <a class="navbar-brand fw-bold"
               href="{{ route('home') }}">
                VoluntHub
            </a>

            <div class="nav-actions">

                <a href="{{ route('oportunidades.index') }}"
                   class="btn">
                    Oportunidades
                </a>

                <a href="{{ route('mapa.index') }}"
                   class="btn">
                    Ubicaciones
                </a>

                <a href="{{ route('calendario.index') }}"
                   class="btn">
                    Calendario
                </a>

            </div>
        </div>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="detail-container">

        <a href="{{ route('oportunidades.index') }}"
           class="back-link">
            ← Volver a las oportunidades
        </a>

        <!-- MENSAJES -->
        @if(session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- TARJETA DE OPORTUNIDAD -->
        <article class="detail-card">

            <!-- IMAGEN QUE SUBIO LA ORGANIZACION -->
            <div class="opportunity-cover">

                <img
                    class="cover-image"
                    src="{{ $oportunidad->imagen
                        ? \Illuminate\Support\Facades\Storage::disk('public')->url($oportunidad->imagen)
                        : asset('img/bosques.jpeg') }}"
                    alt="{{ $oportunidad->titulo }}"
                    onerror="this.onerror=null;this.src='{{ asset('img/bosques.jpeg') }}';">

                <div class="cover-overlay"></div>

                <div class="cover-content">

                    <span class="cover-category">
                        ✦ {{ $oportunidad->categoria?->nombre ?? 'Voluntariado' }}
                    </span>

                    <h1 class="cover-title">
                        {{ $oportunidad->titulo }}
                    </h1>

                    <p class="cover-organization">
                        <span>●</span>
                        {{ $oportunidad->organizacion?->nombre ?? 'Organización' }}
                    </p>

                </div>
            </div>

            <!-- INFORMACION -->
            <div class="detail-body">

                <div class="row g-3 mb-5">

                    <!-- FECHA -->
                    <div class="col-12 col-sm-6">
                        <div class="detail-box">
                            <div class="detail-icon">📅</div>

                            <div>
                                <strong>Fecha</strong>

                                <p>
                                    {{ $oportunidad->fecha }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- HORARIO -->
                    <div class="col-12 col-sm-6">
                        <div class="detail-box">
                            <div class="detail-icon">🕒</div>

                            <div>
                                <strong>Horario</strong>

                                <p>
                                    {{ substr((string) $oportunidad->hora_inicio, 0, 5) }}
                                    -
                                    {{ substr((string) $oportunidad->hora_fin, 0, 5) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- CUPOS -->
                    <div class="col-12 col-sm-6">
                        <div class="detail-box">
                            <div class="detail-icon">👥</div>

                            <div>
                                <strong>Cupos totales</strong>

                                <p>
                                    {{ $oportunidad->cupos }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- ESTADO -->
                    <div class="col-12 col-sm-6">
                        <div class="detail-box">
                            <div class="detail-icon">✓</div>

                            <div>
                                <strong>Estado</strong>

                                <p class="{{ $oportunidad->estado === 'disponible' ? 'status-available' : '' }}">
                                    {{ ucfirst($oportunidad->estado ?? 'disponible') }}
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- DESCRIPCION -->
                <section class="mb-5">

                    <h2 class="section-title">
                        Sobre esta actividad
                    </h2>

                    <p class="section-description">
                        {{ $oportunidad->descripcion }}
                    </p>

                </section>

                <!-- UBICACION -->
                <section class="location-section mb-4">

                    <h2 class="section-title">
                        📍 Ubicación del voluntariado
                    </h2>

                    <p>
                        {{ $oportunidad->ubicacion }}
                    </p>

                    @if($oportunidad->ubicacion)

                        <div class="d-flex flex-wrap gap-2">

                            <a
                                href="https://www.google.com/maps/search/?api=1&query={{ urlencode($oportunidad->ubicacion) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-primary-vh">

                                Ver en Google Maps

                            </a>

                            <a
                                href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($oportunidad->ubicacion) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-outline-vh">

                                Cómo llegar

                            </a>

                        </div>

                    @endif

                </section>

                <!-- POSTULACIONES -->
                <section class="application-section">

                    <h5>
                        ¿Quieres participar?
                    </h5>

                    <p>
                        Postúlate y la organización podrá
                        revisar tu solicitud.
                    </p>

                    @auth

                        @if(auth()->user()->role === 'voluntario')

                            @if($yaPostulado)

                                <button
                                    class="btn btn-secondary"
                                    disabled>

                                    Ya estás postulado

                                </button>

                            @elseif(
                                $oportunidad->estado === 'disponible'
                                && $oportunidad->fecha >= now()->toDateString()
                            )

                                <form
                                    method="POST"
                                    action="{{ route('oportunidades.postular', $oportunidad->getKey()) }}">

                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn-primary-vh">

                                        Quiero postularme

                                    </button>

                                </form>

                            @else

                                <button
                                    class="btn btn-secondary"
                                    disabled>

                                    Convocatoria no disponible

                                </button>

                            @endif

                        @else

                            <p class="text-muted mb-0">
                                Solo los voluntarios pueden postularse.
                            </p>

                        @endif

                    @else

                        <a href="{{ route('login') }}"
                           class="btn-primary-vh">

                            Iniciar sesión para postularme

                        </a>

                    @endauth

                </section>

            </div>

        </article>

    </main>

    <!-- PIE DE PAGINA -->
    <footer class="footer-vh">
        VoluntHub — Plataforma de voluntariado
    </footer>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
