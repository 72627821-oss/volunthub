
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Mis recomendaciones | VoluntHub</title>

    <!-- BOOTSTRAP -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- ICONOS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- FUENTE -->
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="{{ asset('css/volunthub-global.css') }}?v=1">

    <style>
        :root {
            --vh-green: #8cc63f;
            --vh-dark: #0d3b36;
            --vh-bg: #f7faf6;
            --vh-text: #1a2b27;
            --vh-muted: #718078;
            --vh-border: #e3ece3;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body.vh-app {
            margin: 0;
            background: var(--vh-bg);
            color: var(--vh-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* ESTRUCTURA */

        .vh-layout {
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
            min-height: 100vh;
        }

        /* SIDEBAR */

        .vh-sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            background: var(--vh-dark);
            color: white;
            padding: 26px 17px;
        }

        .vh-logo {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .vh-logo span {
            color: var(--vh-green);
        }

        .vh-sidebar-caption {
            font-size: 10px;
            letter-spacing: 1.3px;
            color: #b8d3c4;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .vh-menu-label {
            color: #9eb9ad;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 24px 12px 10px;
        }

        .vh-sidebar nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: #e4f0e9;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s;
        }

        .vh-sidebar nav a:hover,
        .vh-sidebar nav a.active {
            background: rgba(140,198,63,.18);
            color: white;
        }

        .vh-sidebar nav a.active {
            box-shadow: inset 3px 0 var(--vh-green);
        }

        .vh-sidebar nav a i {
            font-size: 17px;
            width: 20px;
        }

        .vh-sidebar hr {
            border-color: rgba(255,255,255,.2);
        }

        .vh-mobile {
            display: none;
        }

        /* CONTENIDO */

        .vh-main {
            min-width: 0;
            padding: 30px;
        }

        .vh-title {
            font-size: clamp(23px,3vw,30px);
            font-weight: 800;
            margin-bottom: 5px;
        }

        .vh-muted {
            color: var(--vh-muted);
            font-size: 13px;
        }

        .vh-section-title {
            font-size: 19px;
            font-weight: 800;
        }

        /* BIENVENIDA */

        .vh-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                115deg,
                #0d3b36,
                #28634b
            );
            color: white;
            padding: 32px;
            border-radius: 20px;
        }

        .vh-hero::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border: 35px solid rgba(140,198,63,.12);
            border-radius: 50%;
            right: -60px;
            top: -90px;
            pointer-events: none;
        }

        .vh-hero h2 {
            font-size: clamp(23px,3vw,29px);
            font-weight: 800;
            max-width: 650px;
        }

        .vh-hero p {
            color: #d8eadd;
            font-size: 13px;
            line-height: 1.8;
            max-width: 630px;
        }

        .vh-hero-label {
            font-size: 11px;
            letter-spacing: 1px;
            font-weight: 800;
            color: #c7ef9a;
        }

        /* TARJETAS */

        .vh-card,
        .vh-stat,
        .vh-opportunity {
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 17px;
            box-shadow: 0 5px 22px rgba(13,59,54,.045);
        }

        .vh-card {
            padding: 25px;
        }

        .vh-stat {
            padding: 21px;
            height: 100%;
        }

        .vh-stat-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #edf7e3;
            color: #588b35;
            font-size: 19px;
        }

        .vh-stat-label {
            font-size: 12px;
            color: var(--vh-muted);
            font-weight: 600;
        }

        .vh-stat-number {
            color: var(--vh-dark);
            font-size: 32px;
            font-weight: 800;
            margin-top: 12px;
        }

        /* FORMULARIO */

        .vh-form-label {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .vh-input {
            border: 1px solid #dbe8d8;
            border-radius: 12px;
            padding: 13px;
            font-size: 13px;
            line-height: 1.7;
            resize: vertical;
        }

        .vh-input:focus {
            border-color: var(--vh-green);
            box-shadow: 0 0 0 3px rgba(140,198,63,.16);
        }

        .vh-help {
            color: var(--vh-muted);
            font-size: 11px;
            margin-top: 8px;
        }

        .vh-example {
            background: #f2f8eb;
            border: 1px solid #e3eed7;
            border-radius: 12px;
            padding: 15px;
            font-size: 12px;
            color: #536a50;
        }

        /* ETIQUETAS */

        .vh-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 20px;
            background: #edf6e5;
            color: #497d32;
            font-size: 11px;
            font-weight: 700;
            border: 1px solid #d8e9cb;
            overflow-wrap: anywhere;
        }

        .vh-match {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #e7f5db;
            color: #3a722a;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            padding: 7px 11px;
        }

        /* OPORTUNIDADES */

        .vh-opportunity {
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform .2s, box-shadow .2s;
        }

        .vh-opportunity:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(13,59,54,.09);
        }

        .vh-opportunity-image {
            position: relative;
            height: 190px;
            overflow: hidden;
            background: #e8f0e4;
        }

        .vh-opportunity-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .vh-category {
            position: absolute;
            top: 14px;
            left: 14px;
            background: white;
            border-radius: 20px;
            padding: 7px 11px;
            color: var(--vh-dark);
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 3px 10px rgba(0,0,0,.1);
        }

        .vh-opportunity-body {
            padding: 21px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .vh-opportunity-title {
            font-size: 17px;
            font-weight: 800;
            line-height: 1.4;
        }

        .vh-opportunity-description {
            font-size: 12px;
            color: var(--vh-muted);
            line-height: 1.8;
        }

        .vh-detail {
            font-size: 12px;
            color: #5f7266;
            margin-bottom: 10px;
        }

        .vh-detail i {
            color: #70a33e;
            margin-right: 6px;
        }

        .vh-divider {
            border-top: 1px solid var(--vh-border);
            margin: 17px 0;
        }

        /* BOTONES */

        .vh-main .btn-success {
            background: var(--vh-green) !important;
            border-color: var(--vh-green) !important;
            color: #1c3015 !important;
            font-weight: 700;
        }

        .vh-main .btn-success:hover {
            background: #79b431 !important;
        }

        .vh-main .btn-outline-success {
            color: #477b2e;
            border-color: #b0ce9f;
            font-weight: 600;
        }

        .vh-main .btn-outline-success:hover {
            background: var(--vh-green);
            border-color: var(--vh-green);
            color: var(--vh-dark);
        }

        /* ESTADO VACÍO */

        .vh-empty {
            padding: 45px 25px;
            border: 1px dashed #cbdcca;
            border-radius: 15px;
            background: #fafcf9;
            text-align: center;
        }

        .vh-empty i {
            font-size: 39px;
            color: #79ac45;
        }

        .vh-empty h3 {
            font-size: 18px;
            font-weight: 800;
            margin-top: 15px;
        }

        .vh-empty p {
            font-size: 13px;
            color: var(--vh-muted);
        }

        /* RESPONSIVE */

        @media(max-width: 991.98px) {
            .vh-layout {
                grid-template-columns: 1fr;
            }

            .vh-mobile {
                display: flex;
                align-items: center;
                justify-content: space-between;
                position: sticky;
                top: 0;
                z-index: 1050;
                background: var(--vh-dark);
                color: white;
                padding: 14px 18px;
            }

            .vh-sidebar {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                z-index: 1100;
                width: min(300px,85vw);
                height: 100dvh;
                box-shadow: 10px 0 35px rgba(0,0,0,.2);
            }

            .vh-sidebar.open {
                display: block;
            }

            .vh-main {
                padding: 22px 17px;
            }
        }

        @media(max-width: 575.98px) {
            .vh-main {
                padding: 16px 12px;
            }

            .vh-hero {
                padding: 24px 19px;
            }

            .vh-card,
            .vh-stat {
                padding: 17px;
            }

            .vh-stat-number {
                font-size: 27px;
            }

            .vh-opportunity-image {
                height: 175px;
            }

            .vh-opportunity-body {
                padding: 17px;
            }

            .vh-example {
                padding: 12px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>

<body class="vh-app">

@php
    /*
    |--------------------------------------------------------------------------
    | DATOS VISUALES DEL PERFIL
    |--------------------------------------------------------------------------
    */

    $interesesPerfil = collect(
        explode(',', (string) ($usuario->intereses ?? ''))
    )
        ->map(fn ($item) => trim($item))
        ->filter()
        ->take(20)
        ->values();

    $habilidadesPerfil = collect(
        explode(',', (string) ($usuario->habilidades ?? ''))
    )
        ->map(fn ($item) => trim($item))
        ->filter()
        ->take(20)
        ->values();

    /*
     * La colección de recomendaciones ya viene
     * ordenada desde RecomendacionController.
     */
    $totalRecomendaciones = $recomendaciones->count();

    $totalCoincidencias = $recomendaciones
        ->filter(fn ($item) => $item['puntuacion'] > 0)
        ->count();

    /*
     * Se utiliza únicamente para mostrar una
     * referencia visual de la puntuación.
     *
     * No se presenta como porcentaje de probabilidad.
     */
    $puntuacionMaxima = max(
        1,
        (int) $recomendaciones->max('puntuacion')
    );
@endphp

<!-- MENÚ PARA CELULARES -->

<div class="vh-mobile">

    <strong>VoluntHub</strong>

    <button type="button"
            id="abrirMenu"
            class="btn btn-sm btn-outline-light"
            aria-controls="menuRecomendaciones"
            aria-expanded="false">

        <i class="bi bi-list"></i>
        Menú

    </button>

</div>

<div class="vh-layout">

    <!-- MENÚ LATERAL -->

    <aside class="vh-sidebar" id="menuRecomendaciones">

        <div class="d-flex align-items-center justify-content-between">

            <h2 class="vh-logo mb-0">
                Volunt<span>Hub</span>
            </h2>

            <button type="button"
                    id="cerrarMenu"
                    class="btn btn-sm btn-outline-light d-lg-none"
                    aria-label="Cerrar menú">

                <i class="bi bi-x-lg"></i>

            </button>

        </div>

        <p class="vh-sidebar-caption">
            PANEL DEL VOLUNTARIO
        </p>

        <nav aria-label="Navegación del voluntario">

            <div class="vh-menu-label">
                PRINCIPAL
            </div>

            <a href="{{ route('dashboard') }}">

                <i class="bi bi-grid"></i>
                Mi dashboard

            </a>

            <a href="{{ route('voluntario.recomendaciones') }}"
               class="active"
               aria-current="page">

                <i class="bi bi-stars"></i>
                Recomendaciones

            </a>

            <a href="#perfil">

                <i class="bi bi-person-gear"></i>
                Mis preferencias

            </a>

            <a href="#resultados">

                <i class="bi bi-heart"></i>
                Oportunidades para mí

            </a>

            <div class="vh-menu-label">
                EXPLORAR
            </div>

            <a href="{{ route('oportunidades.index') }}">

                <i class="bi bi-search"></i>
                Explorar oportunidades

            </a>

            <a href="{{ route('voluntario.notificaciones') }}">

                <i class="bi bi-bell"></i>
                Notificaciones

            </a>

            <a href="{{ route('calendario.index') }}">

                <i class="bi bi-calendar3"></i>
                Calendario

            </a>

            <a href="{{ route('mapa.index') }}">

                <i class="bi bi-geo-alt"></i>
                Ubicaciones

            </a>

            <a href="{{ route('impacto.index') }}">

                <i class="bi bi-bar-chart-line"></i>
                Impacto social

            </a>

            <a href="{{ route('home') }}">

                <i class="bi bi-house"></i>
                Página principal

            </a>

        </nav>

        <hr>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit"
                    class="btn btn-light w-100 fw-semibold">

                <i class="bi bi-box-arrow-right me-2"></i>
                Cerrar sesión

            </button>

        </form>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->

    <main class="vh-main">

        <!-- ENCABEZADO -->

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>

                <h1 class="vh-title">
                    Mis recomendaciones
                </h1>

                <p class="vh-muted mb-0">

                    Encuentra oportunidades relacionadas
                    con tus intereses y habilidades.

                </p>

            </div>

            <a href="{{ route('dashboard') }}"
               class="btn btn-outline-success btn-sm">

                <i class="bi bi-arrow-left me-1"></i>
                Mi dashboard

            </a>

        </div>

        <!-- HERO -->

        <section class="vh-hero mb-4">

            <p class="vh-hero-label mb-2">

                <i class="bi bi-stars me-1"></i>
                OPORTUNIDADES PARA TI

            </p>

            <h2>
                Encuentra una causa que conecte contigo.
            </h2>

            <p class="mb-4">

                VoluntHub analiza las coincidencias entre
                tus intereses, habilidades y las actividades
                disponibles para mostrarte oportunidades
                que podrían interesarte.

            </p>

            <a href="#resultados"
               class="btn btn-light fw-bold">

                Ver recomendaciones

                <i class="bi bi-arrow-right ms-2"></i>

            </a>

        </section>

        <!-- ALERTAS -->

        @if(session('success'))

            <div class="alert alert-success">

                <i class="bi bi-check-circle me-1"></i>

                {{ session('success') }}

            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger">

                {{ session('error') }}

            </div>

        @endif

        @if($errors->any())

            <div class="alert alert-danger">

                <strong>
                    Revisa los siguientes campos:
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <!-- TARJETAS ESTADÍSTICAS -->

        <div class="row g-3 mb-4">

            <div class="col-6 col-lg-4">

                <div class="vh-stat">

                    <div class="d-flex justify-content-between align-items-start gap-2">

                        <span class="vh-stat-label">
                            Recomendaciones
                        </span>

                        <span class="vh-stat-icon">
                            <i class="bi bi-stars"></i>
                        </span>

                    </div>

                    <div class="vh-stat-number">
                        {{ $totalRecomendaciones }}
                    </div>

                    <p class="vh-muted mb-0">
                        Oportunidades mostradas
                    </p>

                </div>

            </div>

            <div class="col-6 col-lg-4">

                <div class="vh-stat">

                    <div class="d-flex justify-content-between align-items-start gap-2">

                        <span class="vh-stat-label">
                            Con coincidencias
                        </span>

                        <span class="vh-stat-icon">
                            <i class="bi bi-check2-circle"></i>
                        </span>

                    </div>

                    <div class="vh-stat-number">
                        {{ $totalCoincidencias }}
                    </div>

                    <p class="vh-muted mb-0">
                        Según tus preferencias
                    </p>

                </div>

            </div>

            <div class="col-12 col-lg-4">

                <div class="vh-stat">

                    <div class="d-flex justify-content-between align-items-start gap-2">

                        <span class="vh-stat-label">
                            Preferencias guardadas
                        </span>

                        <span class="vh-stat-icon">
                            <i class="bi bi-person-check"></i>
                        </span>

                    </div>

                    <div class="vh-stat-number">

                        {{ $interesesPerfil->count() + $habilidadesPerfil->count() }}

                    </div>

                    <p class="vh-muted mb-0">
                        Intereses y habilidades
                    </p>

                </div>

            </div>

        </div>

        <!-- PERFIL DEL VOLUNTARIO -->

        <section id="perfil" class="mb-5">

            <div class="vh-card">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

                    <div>

                        <h2 class="vh-section-title mb-2">

                            <i class="bi bi-person-gear me-2"></i>
                            Mi perfil de voluntariado

                        </h2>

                        <p class="vh-muted mb-0">

                            Personaliza las recomendaciones
                            ingresando tus intereses y habilidades.

                        </p>

                    </div>

                    @if($tienePreferencias)

                        <span class="badge bg-success rounded-pill px-3 py-2">
                            Perfil configurado
                        </span>

                    @else

                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                            Configura tu perfil
                        </span>

                    @endif

                </div>

                <!-- PREFERENCIAS ACTUALES -->

                @if($tienePreferencias)

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">

                            <h3 class="fs-6 fw-bold mb-3">
                                <i class="bi bi-heart me-1"></i>
                                Mis intereses
                            </h3>

                            <div class="d-flex flex-wrap gap-2">

                                @forelse($interesesPerfil as $interes)

                                    <span class="vh-tag">

                                        <i class="bi bi-check2"></i>

                                        {{ $interes }}

                                    </span>

                                @empty

                                    <span class="vh-muted">
                                        Sin intereses registrados.
                                    </span>

                                @endforelse

                            </div>

                        </div>

                        <div class="col-md-6">

                            <h3 class="fs-6 fw-bold mb-3">
                                <i class="bi bi-lightning-charge me-1"></i>
                                Mis habilidades
                            </h3>

                            <div class="d-flex flex-wrap gap-2">

                                @forelse($habilidadesPerfil as $habilidad)

                                    <span class="vh-tag">

                                        <i class="bi bi-check2"></i>

                                        {{ $habilidad }}

                                    </span>

                                @empty

                                    <span class="vh-muted">
                                        Sin habilidades registradas.
                                    </span>

                                @endforelse

                            </div>

                        </div>

                    </div>

                    <div class="vh-divider"></div>

                @endif

                <!-- FORMULARIO ORIGINAL -->

                <form method="POST"
                      action="{{ route('voluntario.preferencias.actualizar') }}">

                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <div class="col-md-6">

                            <label for="intereses"
                                   class="vh-form-label">

                                <i class="bi bi-heart me-1"></i>
                                Mis intereses

                            </label>

                            <textarea
                                id="intereses"
                                name="intereses"
                                class="form-control vh-input @error('intereses') is-invalid @enderror"
                                rows="4"
                                maxlength="1000"
                                placeholder="Ejemplo: medio ambiente, educación, animales, salud">{{ old('intereses', $usuario->intereses) }}</textarea>

                            @error('intereses')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="vh-help">

                                Escribe los temas que te interesa apoyar.
                                Separa cada uno con una coma.

                            </div>

                        </div>

                        <div class="col-md-6">

                            <label for="habilidades"
                                   class="vh-form-label">

                                <i class="bi bi-lightning-charge me-1"></i>
                                Mis habilidades

                            </label>

                            <textarea
                                id="habilidades"
                                name="habilidades"
                                class="form-control vh-input @error('habilidades') is-invalid @enderror"
                                rows="4"
                                maxlength="1000"
                                placeholder="Ejemplo: informática, enseñanza, diseño, fotografía">{{ old('habilidades', $usuario->habilidades) }}</textarea>

                            @error('habilidades')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="vh-help">

                                Escribe las habilidades con las que
                                puedes contribuir.

                            </div>

                        </div>

                    </div>

                    <div class="vh-example mt-4">

                        <i class="bi bi-lightbulb me-1"></i>

                        <strong>Consejo:</strong>

                        Utiliza palabras o frases claras,
                        como «educación», «medio ambiente»,
                        «primeros auxilios» o «diseño gráfico».
                        Cuanto más específicas sean tus preferencias,
                        más útil será la comparación con las actividades.

                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

                        <p class="vh-muted mb-0">

                            <i class="bi bi-shield-check me-1"></i>

                            Puedes actualizar tus preferencias
                            cuando lo necesites.

                        </p>

                        <button type="submit"
                                class="btn btn-success px-4 py-2">

                            <i class="bi bi-check2-circle me-1"></i>

                            Guardar preferencias

                        </button>

                    </div>

                </form>

            </div>

        </section>

        <!-- RECOMENDACIONES -->

        <section id="resultados" class="mb-5">

            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

                <div>

                    <h2 class="vh-section-title mb-2">

                        <i class="bi bi-stars me-2"></i>

                        Recomendaciones para ti

                    </h2>

                    <p class="vh-muted mb-0">

                        @if($tienePreferencias)

                            Ordenadas según las coincidencias
                            con tu perfil de voluntariado.

                        @else

                            Estas son oportunidades disponibles.
                            Guarda tus preferencias para obtener
                            recomendaciones más personalizadas.

                        @endif

                    </p>

                </div>

                <a href="{{ route('oportunidades.index') }}"
                   class="btn btn-outline-success">

                    Ver todas las oportunidades

                    <i class="bi bi-arrow-right ms-1"></i>

                </a>

            </div>

            <div class="row g-4">

                @forelse($recomendaciones as $item)

                    @php
                        $oportunidad = $item['oportunidad'];

                        $puntuacion = (int) $item['puntuacion'];

                        $coincidencias = $item['coincidencias'];

                        /*
                         * La barra es relativa a la puntuación
                         * más alta de las recomendaciones actuales.
                         * No representa una probabilidad.
                         */
                        $progresoVisual = $puntuacion > 0
                            ? round(
                                ($puntuacion / $puntuacionMaxima) * 100
                            )
                            : 0;

                        $imagen = $oportunidad->imagen
                            ? \Illuminate\Support\Facades\Storage::disk('public')
                                ->url($oportunidad->imagen)
                            : asset('img/bosques.jpeg');
                    @endphp

                    <div class="col-md-6 col-xl-4">

                        <article class="vh-opportunity">

                            <!-- IMAGEN -->

                            <div class="vh-opportunity-image">

                                <img
                                    src="{{ $imagen }}"
                                    alt="{{ $oportunidad->titulo }}"
                                    loading="lazy"
                                    decoding="async"
                                    onerror="this.onerror=null;this.src='{{ asset('img/bosques.jpeg') }}'">

                                <span class="vh-category">

                                    {{ $oportunidad->categoria?->nombre ?? 'Voluntariado' }}

                                </span>

                            </div>

                            <!-- CONTENIDO -->

                            <div class="vh-opportunity-body">

                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                                    <span class="vh-muted fw-bold">

                                        <i class="bi bi-building me-1"></i>

                                        {{ $oportunidad->organizacion?->nombre ?? 'Organización' }}

                                    </span>

                                    @if($puntuacion > 0)

                                        <span class="vh-match">

                                            <i class="bi bi-stars"></i>

                                            {{ $puntuacion }} puntos

                                        </span>

                                    @else

                                        <span class="badge bg-light text-secondary border rounded-pill">

                                            Para explorar

                                        </span>

                                    @endif

                                </div>

                                <h3 class="vh-opportunity-title">

                                    {{ $oportunidad->titulo }}

                                </h3>

                                <p class="vh-opportunity-description mb-3">

                                    {{ \Illuminate\Support\Str::limit(
                                        $oportunidad->descripcion,
                                        130
                                    ) }}

                                </p>

                                <!-- DATOS DE LA ACTIVIDAD -->

                                <div class="vh-detail">

                                    <i class="bi bi-geo-alt"></i>

                                    {{ $oportunidad->ubicacion }}

                                </div>

                                <div class="vh-detail">

                                    <i class="bi bi-calendar3"></i>

                                    {{ $oportunidad->fecha }}

                                </div>

                                <div class="vh-detail">

                                    <i class="bi bi-clock"></i>

                                    {{ substr((string) $oportunidad->hora_inicio, 0, 5) }}

                                    -

                                    {{ substr((string) $oportunidad->hora_fin, 0, 5) }}

                                </div>

                                <div class="vh-detail">

                                    <i class="bi bi-people"></i>

                                    {{ $oportunidad->cupos }} cupos totales

                                </div>

                                <!-- AFINIDAD -->

                                @if($puntuacion > 0)

                                    <div class="vh-divider"></div>

                                    <div class="d-flex justify-content-between gap-2 align-items-center mb-2">

                                        <strong class="small">

                                            Afinidad con tu perfil

                                        </strong>

                                        <span class="vh-muted">

                                            {{ $puntuacion }} puntos

                                        </span>

                                    </div>

                                    <div class="progress mb-3"
                                         role="progressbar"
                                         aria-label="Puntuación relativa de afinidad"
                                         aria-valuenow="{{ $progresoVisual }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100"
                                         style="height:8px;border-radius:10px;background:#edf2e9;">

                                        <div class="progress-bar"
                                             style="width:{{ $progresoVisual }}%;background:#8cc63f;">

                                        </div>

                                    </div>

                                    <p class="vh-muted mb-2">

                                        La barra compara la puntuación
                                        con la recomendación mejor puntuada.

                                    </p>

                                @endif

                                <!-- COINCIDENCIAS -->

                                @if(count($coincidencias) > 0)

                                    <div class="mb-3">

                                        <p class="small fw-bold mb-2">

                                            <i class="bi bi-check2-circle me-1"></i>

                                            Coincide con tus preferencias

                                        </p>

                                        <div class="d-flex flex-wrap gap-2">

                                            @foreach($coincidencias as $palabra)

                                                <span class="vh-tag">

                                                    <i class="bi bi-check2"></i>

                                                    {{ $palabra }}

                                                </span>

                                            @endforeach

                                        </div>

                                    </div>

                                @else

                                    <p class="vh-muted mt-2 mb-3">

                                        <i class="bi bi-info-circle me-1"></i>

                                        Oportunidad disponible para explorar.

                                    </p>

                                @endif

                                <!-- BOTONES -->

                                <div class="d-flex flex-wrap gap-2 mt-auto pt-3">

                                    <a href="{{ route('oportunidades.show', $oportunidad->getKey()) }}"
                                       class="btn btn-success btn-sm">

                                        <i class="bi bi-eye me-1"></i>

                                        Ver oportunidad

                                    </a>

                                    @if($oportunidad->ubicacion)

                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($oportunidad->ubicacion . ', Cusco, Perú') }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-outline-success btn-sm">

                                            <i class="bi bi-geo-alt me-1"></i>

                                            Google Maps

                                        </a>

                                    @endif

                                </div>

                            </div>

                        </article>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="vh-empty">

                            <i class="bi bi-search"></i>

                            <h3>

                                No hay oportunidades disponibles

                            </h3>

                            <p>

                                Actualmente no encontramos actividades
                                futuras y disponibles para recomendarte.
                                Puedes explorar todas las oportunidades
                                o revisar nuevamente más adelante.

                            </p>

                            <a href="{{ route('oportunidades.index') }}"
                               class="btn btn-success">

                                Explorar oportunidades

                            </a>

                        </div>

                    </div>

                @endforelse

            </div>

        </section>

        <!-- INFORMACIÓN DEL ALGORITMO -->

        <section class="vh-card mb-4">

            <h2 class="vh-section-title mb-3">

                <i class="bi bi-lightbulb me-2"></i>

                ¿Cómo funcionan mis recomendaciones?

            </h2>

            <p class="vh-muted mb-3">

                VoluntHub utiliza un sistema de puntuación
                basado en las coincidencias entre tus
                preferencias y la información publicada
                por las organizaciones.

            </p>

            <div class="row g-3">

                <div class="col-md-4">

                    <div class="vh-example h-100">

                        <div class="fw-bold mb-2">

                            <i class="bi bi-tags me-1"></i>

                            +5 puntos

                        </div>

                        Coincidencia entre tus intereses
                        y la categoría de la oportunidad.

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="vh-example h-100">

                        <div class="fw-bold mb-2">

                            <i class="bi bi-file-text me-1"></i>

                            +3 puntos

                        </div>

                        Coincidencia entre tus intereses
                        y el título o descripción.

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="vh-example h-100">

                        <div class="fw-bold mb-2">

                            <i class="bi bi-lightning-charge me-1"></i>

                            +2 puntos

                        </div>

                        Coincidencia entre tus habilidades
                        y el contenido de la oportunidad.

                    </div>

                </div>

            </div>

            <p class="vh-muted mt-3 mb-0">

                Las recomendaciones son orientativas.
                Tú decides a qué oportunidad postularte.

            </p>

        </section>

        <!-- FOOTER -->

        <footer class="text-center text-muted small py-4">

            VoluntHub — Recomendaciones personalizadas

        </footer>

    </main>

</div>

<!-- JAVASCRIPT DEL MENÚ RESPONSIVO -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('menuRecomendaciones');

    const abrir = document.getElementById('abrirMenu');

    const cerrar = document.getElementById('cerrarMenu');

    function cerrarSidebar() {

        sidebar.classList.remove('open');

        abrir.setAttribute('aria-expanded', 'false');

    }

    abrir.addEventListener('click', function () {

        const abierto = sidebar.classList.toggle('open');

        abrir.setAttribute(
            'aria-expanded',
            String(abierto)
        );

    });

    cerrar.addEventListener('click', cerrarSidebar);

    sidebar.querySelectorAll('nav a').forEach(function (enlace) {

        enlace.addEventListener('click', function () {

            if (window.innerWidth < 992) {

                cerrarSidebar();

            }

        });

    });

    document.addEventListener('keydown', function (evento) {

        if (evento.key === 'Escape') {

            cerrarSidebar();

        }

    });

});
</script>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
