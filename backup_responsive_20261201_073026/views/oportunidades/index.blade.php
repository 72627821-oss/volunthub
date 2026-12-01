
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Oportunidades de voluntariado | VoluntHub</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <!-- Fuente de VoluntHub -->
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- CSS existentes -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}">

    <style>
        :root {
            --vh-dark: #0d3b36;
            --vh-green: #8cc63f;
            --vh-green-hover: #78ac31;
            --vh-green-soft: #eff7e5;
            --vh-background: #f7faf6;
            --vh-white: #ffffff;
            --vh-text: #213b32;
            --vh-muted: #61746b;
            --vh-border: #e3ece3;
            --vh-shadow: 0 8px 28px rgba(13, 59, 54, .06);
        }

        body {
            margin: 0;
            background: var(--vh-background);
            font-family: "Plus Jakarta Sans", sans-serif;
            color: var(--vh-text);
        }

        /* ======================================
           NAVBAR
        ====================================== */

        .vh-navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--vh-border);
            position: relative;
            z-index: 100;
        }

        .vh-navbar .navbar-brand {
            color: var(--vh-dark);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
            text-decoration: none;
        }

        .vh-navbar .navbar-brand span {
            color: var(--vh-green);
        }

        .vh-navbar .nav-link {
            color: #4b6458;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 12px !important;
            transition: color .2s ease;
        }

        .vh-navbar .nav-link:hover,
        .vh-navbar .nav-link.active {
            color: var(--vh-dark);
        }

        .vh-navbar .nav-link.active {
            position: relative;
        }

        .vh-navbar .nav-link.active::after {
            content: "";
            position: absolute;
            left: 12px;
            right: 12px;
            bottom: 3px;
            height: 3px;
            border-radius: 10px;
            background: var(--vh-green);
        }

        .vh-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid var(--vh-green);
            background: var(--vh-green);
            color: var(--vh-dark);
            border-radius: 11px;
            padding: 11px 20px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
            transition: all .2s ease;
        }

        .vh-btn-primary:hover {
            background: var(--vh-green-hover);
            border-color: var(--vh-green-hover);
            color: var(--vh-dark);
            transform: translateY(-1px);
        }

        .vh-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 17px;
            border: 1px solid #cddfc9;
            border-radius: 11px;
            color: var(--vh-dark);
            background: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: all .2s ease;
        }

        .vh-btn-outline:hover {
            background: var(--vh-green-soft);
            color: var(--vh-dark);
            border-color: var(--vh-green);
        }

        /* ======================================
           HERO
        ====================================== */

        .vh-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                115deg,
                #ffffff 0%,
                #f1f8e9 100%
            );
            border: 1px solid #dcead6;
            border-radius: 23px;
            padding: 52px 55px;
            margin-bottom: 30px;
        }

        .vh-hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: var(--vh-green);
        }

        .vh-hero::after {
            content: "";
            position: absolute;
            width: 290px;
            height: 290px;
            right: -85px;
            top: -105px;
            background: rgba(140, 198, 63, .11);
            border-radius: 50%;
            pointer-events: none;
        }

        .vh-hero-content {
            position: relative;
            z-index: 1;
            max-width: 760px;
        }

        .vh-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: #e9f4dc;
            color: #426f2b;
            border: 1px solid #d2e7ba;
            border-radius: 30px;
            padding: 8px 13px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .vh-eyebrow i {
            color: #629d27;
            font-size: 13px;
        }

        .vh-hero h1 {
            color: var(--vh-dark);
            font-weight: 800;
            font-size: clamp(30px, 4vw, 46px);
            line-height: 1.18;
            letter-spacing: -1.7px;
            margin-bottom: 19px;
        }

        .vh-hero h1 span {
            color: #669c2c;
        }

        .vh-hero p {
            max-width: 600px;
            color: #52685c;
            font-size: 15px;
            line-height: 1.85;
            margin-bottom: 0;
        }

        .vh-hero-line {
            width: 68px;
            height: 4px;
            margin-top: 27px;
            border-radius: 10px;
            background: var(--vh-green);
        }

        /* ======================================
           BUSCADOR
        ====================================== */

        .vh-search-panel {
            padding: 25px;
            background: var(--vh-white);
            border: 1px solid var(--vh-border);
            border-radius: 18px;
            box-shadow: var(--vh-shadow);
            margin-bottom: 35px;
        }

        .vh-search-panel label {
            color: var(--vh-dark);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 11px;
        }

        .vh-search-input-wrap {
            position: relative;
        }

        .vh-search-input-wrap > i {
            position: absolute;
            left: 17px;
            top: 50%;
            transform: translateY(-50%);
            color: #83988b;
            font-size: 19px;
            pointer-events: none;
        }

        .vh-search-input {
            width: 100%;
            min-height: 49px;
            background: #fafcf9;
            border: 1px solid #dfe8dd;
            border-radius: 11px;
            padding: 12px 16px 12px 48px;
            font-family: inherit;
            font-size: 13px;
            color: var(--vh-dark);
        }

        .vh-search-input:focus {
            outline: none;
            border-color: var(--vh-green);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(140, 198, 63, .12);
        }

        .vh-search-button {
            width: 100%;
            min-height: 49px;
            border: none;
            border-radius: 11px;
            background: var(--vh-green);
            color: var(--vh-dark);
            font-weight: 800;
            font-size: 13px;
            transition: background .2s;
        }

        .vh-search-button:hover {
            background: var(--vh-green-hover);
        }

        .vh-search-result {
            margin-top: 16px;
            font-size: 12px;
            color: var(--vh-muted);
        }

        .vh-search-result a {
            color: #4c822a;
            font-weight: 800;
            text-decoration: none;
        }

        /* ======================================
           TÍTULO DE RESULTADOS
        ====================================== */

        .vh-section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .vh-section-kicker {
            color: #679c35;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 7px;
        }

        .vh-section-title {
            color: var(--vh-dark);
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.6px;
            margin-bottom: 0;
        }

        .vh-results-count {
            padding: 9px 14px;
            background: #eaf4df;
            color: #476f31;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
        }

        /* ======================================
           TARJETAS DE OPORTUNIDADES
        ====================================== */

        .vh-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            background: #fff;
            border: 1px solid var(--vh-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(13, 59, 54, .035);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .vh-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 35px rgba(13, 59, 54, .10);
        }

        .vh-card-image-box {
            height: 205px;
            position: relative;
            overflow: hidden;
            background: #eaf1e6;
        }

        .vh-card-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .vh-card:hover .vh-card-image {
            transform: scale(1.045);
        }

        .vh-card-top {
            position: absolute;
            top: 15px;
            left: 15px;
            right: 15px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
        }

        .vh-category {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            max-width: 78%;
            padding: 8px 11px;
            border-radius: 8px;
            background: rgba(255, 255, 255, .97);
            color: var(--vh-dark);
            box-shadow: 0 3px 12px rgba(0, 0, 0, .08);
            font-size: 10px;
            font-weight: 800;
        }

        .vh-category span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .vh-category i {
            color: #649b29;
            flex-shrink: 0;
        }

        .vh-favorite {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid #e7ede4;
            background: #fff;
            color: #7c8c80;
            box-shadow: 0 3px 12px rgba(0,0,0,.1);
            font-size: 20px;
            cursor: pointer;
            flex-shrink: 0;
            transition: all .2s ease;
        }

        .vh-favorite:hover {
            color: #be4151;
            transform: scale(1.07);
        }

        .vh-favorite.active {
            background: #fff0f1;
            color: #d74458;
        }

        .vh-favorite:disabled {
            opacity: .6;
            cursor: wait;
        }

        .vh-card-body {
            padding: 24px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .vh-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            align-self: flex-start;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .vh-status.available {
            background: #eaf6df;
            color: #477a26;
        }

        .vh-status.closed {
            background: #f0f2f0;
            color: #65726b;
        }

        .vh-organization {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #718579;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .vh-card-title {
            color: var(--vh-dark);
            font-size: 18px;
            font-weight: 800;
            line-height: 1.45;
            letter-spacing: -.3px;
            margin-bottom: 11px;
        }

        .vh-description {
            color: var(--vh-muted);
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 18px;
        }

        .vh-card-divider {
            border-top: 1px solid #edf1eb;
            margin-bottom: 17px;
        }

        .vh-info-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
            margin-bottom: 23px;
        }

        .vh-info-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            color: #52695a;
            font-size: 12px;
            line-height: 1.5;
        }

        .vh-info-item i {
            color: #679b33;
            font-size: 16px;
            flex-shrink: 0;
        }

        .vh-info-item strong {
            color: var(--vh-dark);
            font-weight: 800;
        }

        .vh-detail-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            padding: 13px 16px;
            border-radius: 10px;
            background: var(--vh-green-soft);
            border: 1px solid #dcebc9;
            color: var(--vh-dark);
            text-decoration: none;
            text-align: center;
            font-size: 12px;
            font-weight: 800;
            transition: all .2s ease;
        }

        .vh-detail-button:hover {
            background: var(--vh-green);
            border-color: var(--vh-green);
            color: var(--vh-dark);
        }

        /* ======================================
           SIN RESULTADOS
        ====================================== */

        .vh-empty {
            background: #fff;
            border: 1px solid var(--vh-border);
            border-radius: 18px;
            padding: 60px 25px;
            text-align: center;
        }

        .vh-empty-icon {
            display: grid;
            place-items: center;
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            border-radius: 20px;
            background: var(--vh-green-soft);
            color: #689f31;
            font-size: 32px;
        }

        .vh-empty h3 {
            color: var(--vh-dark);
            font-size: 21px;
            font-weight: 800;
        }

        .vh-empty p {
            color: var(--vh-muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* ======================================
           PAGINACIÓN
        ====================================== */

        .vh-pagination .page-link {
            color: var(--vh-dark);
            background: #fff;
            border-color: var(--vh-border);
        }

        .vh-pagination .page-item.active .page-link {
            color: var(--vh-dark);
            background: var(--vh-green);
            border-color: var(--vh-green);
            font-weight: 800;
        }

        /* ======================================
           FOOTER
        ====================================== */

        .vh-footer {
            background: var(--vh-dark);
            color: #fff;
            padding: 43px 0;
            margin-top: 70px;
        }

        .vh-footer-brand {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin-bottom: 10px;
        }

        .vh-footer-brand span {
            color: var(--vh-green);
        }

        .vh-footer p {
            color: #d2e3d7;
            font-size: 12px;
            line-height: 1.8;
        }

        .vh-footer a {
            color: #e6f1e9;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .vh-footer a:hover {
            color: var(--vh-green);
        }

        /* ======================================
           RESPONSIVE
        ====================================== */

        @media (max-width: 991px) {
            .vh-navbar .nav-link.active::after {
                display: none;
            }

            .vh-navbar .navbar-collapse {
                padding-top: 15px;
                padding-bottom: 10px;
            }
        }

        @media (max-width: 767px) {
            .vh-hero {
                padding: 35px 25px;
                border-radius: 17px;
            }

            .vh-hero h1 {
                letter-spacing: -1px;
            }

            .vh-hero p {
                font-size: 13px;
            }

            .vh-search-panel {
                padding: 20px;
            }

            .vh-card-image-box {
                height: 195px;
            }

            .vh-section-title {
                font-size: 20px;
            }

            .vh-footer {
                text-align: center;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>

<body>

<!-- ======================================
     NAVBAR
====================================== -->

<nav class="navbar navbar-expand-lg vh-navbar">
    <div class="container py-2">

        <a href="{{ route('home') }}" class="navbar-brand">
            Volunt<span>Hub</span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menuPrincipal"
            aria-controls="menuPrincipal"
            aria-expanded="false"
            aria-label="Abrir menú"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">

            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <a
                    class="nav-link"
                    href="{{ route('home') }}"
                >
                    Inicio
                </a>

                <a
                    class="nav-link active"
                    aria-current="page"
                    href="{{ route('oportunidades.index') }}"
                >
                    Oportunidades
                </a>

                <a
                    class="nav-link"
                    href="{{ route('nosotros') }}"
                >
                    Nosotros
                </a>

                @auth

                    <a
                        href="{{ route('dashboard') }}"
                        class="vh-btn-outline"
                    >
                        <i class="bi bi-grid"></i>
                        Mi panel
                    </a>

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="mb-0"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="vh-btn-outline"
                        >
                            <i class="bi bi-box-arrow-right"></i>
                            Cerrar sesión
                        </button>
                    </form>

                @else

                    <a
                        class="nav-link"
                        href="{{ route('login') }}"
                    >
                        Iniciar sesión
                    </a>

                    <a
                        class="vh-btn-primary"
                        href="{{ route('register') }}"
                    >
                        <i class="bi bi-person-plus"></i>
                        Crear cuenta
                    </a>

                @endauth

            </div>

        </div>
    </div>
</nav>

<!-- ======================================
     CONTENIDO PRINCIPAL
====================================== -->

<main class="container py-5">

    <!-- HERO -->

    <section class="vh-hero">
        <div class="vh-hero-content">

            <div class="vh-eyebrow">
                <i class="bi bi-heart-pulse"></i>
                VoluntHub · Comunidad y participación
            </div>

            <h1>
                Oportunidades de
                <span>voluntariado</span>
            </h1>

            <p>
                Encuentra actividades que conecten con tus
                intereses, descubre organizaciones comprometidas
                y participa en iniciativas que generan un
                impacto positivo en nuestra comunidad.
            </p>

            <div class="vh-hero-line"></div>

        </div>
    </section>

    <!-- BUSCADOR -->

    <section class="vh-search-panel">

        <form
            method="GET"
            action="{{ route('oportunidades.index') }}"
            class="row g-3 align-items-end"
        >

            <div class="col-md-9">

                <label for="search" class="form-label">
                    Encuentra tu próxima oportunidad
                </label>

                <div class="vh-search-input-wrap">

                    <i class="bi bi-search"></i>

                    <input
                        type="search"
                        id="search"
                        name="search"
                        class="vh-search-input"
                        maxlength="100"
                        value="{{ $buscar }}"
                        placeholder="Buscar por título, categoría o ubicación..."
                    >

                </div>
            </div>

            <div class="col-md-3">

                <button
                    type="submit"
                    class="vh-search-button"
                >
                    <i class="bi bi-search me-2"></i>
                    Buscar oportunidades
                </button>

            </div>

        </form>

        @if($buscar !== '')

            <div class="vh-search-result">

                Resultados para:
                <strong>{{ $buscar }}</strong>

                <a
                    href="{{ route('oportunidades.index') }}"
                    class="ms-2"
                >
                    <i class="bi bi-x-circle"></i>
                    Limpiar búsqueda
                </a>

            </div>

        @endif

    </section>

    <!-- ENCABEZADO DE RESULTADOS -->

    <section class="vh-section-heading">

        <div>
            <div class="vh-section-kicker">
                Explora y participa
            </div>

            <h2 class="vh-section-title">
                Actividades de voluntariado
            </h2>
        </div>

        <div class="vh-results-count">
            <i class="bi bi-collection me-1"></i>
            {{ $oportunidades->total() }}
            oportunidades encontradas
        </div>

    </section>

    <!-- TARJETAS -->

    <div class="row g-4">

        @forelse($oportunidades as $item)

            @php
                $itemId = $item->getKey();

                $esFavorito = in_array(
                    $itemId,
                    $favoritosIds
                );

                $imagen = $item->imagen
                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->imagen)
                    : asset('img/bosques.jpeg');

                $fechaPasada = $item->fecha
                    && \Carbon\Carbon::parse($item->fecha)
                        ->startOfDay()
                        ->lt(now()->startOfDay());

                $disponible =
                    $item->estado === 'disponible'
                    && !$fechaPasada;
            @endphp

            <div class="col-md-6 col-xl-4">

                <article class="vh-card">

                    <!-- IMAGEN -->

                    <div class="vh-card-image-box">

                        <img
                            src="{{ $imagen }}"
                            alt="Imagen de {{ $item->titulo }}"
                            class="vh-card-image"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='{{ asset('img/bosques.jpeg') }}'"
                        >

                        <div class="vh-card-top">

                            <span class="vh-category">
                                <i class="bi bi-leaf"></i>
                                <span>
                                    {{ $item->categoria?->nombre ?? 'Voluntariado' }}
                                </span>
                            </span>

                            @auth

                                @if(auth()->user()->role === 'voluntario')

                                    <button
                                        type="button"
                                        class="vh-favorite favorite-button {{ $esFavorito ? 'active' : '' }}"
                                        data-id="{{ $itemId }}"
                                        data-url="{{ route('favoritos.toggle', $itemId) }}"
                                        aria-label="{{ $esFavorito ? 'Quitar de favoritos' : 'Agregar a favoritos' }}"
                                        aria-pressed="{{ $esFavorito ? 'true' : 'false' }}"
                                        title="{{ $esFavorito ? 'Quitar de favoritos' : 'Agregar a favoritos' }}"
                                    >
                                        <i class="bi {{ $esFavorito ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                    </button>

                                @endif

                            @endauth

                        </div>
                    </div>

                    <!-- CUERPO DE TARJETA -->

                    <div class="vh-card-body">

                        @if($disponible)

                            <span class="vh-status available">
                                <i class="bi bi-check-circle-fill"></i>
                                Disponible
                            </span>

                        @else

                            <span class="vh-status closed">
                                <i class="bi bi-lock-fill"></i>
                                Cerrada o finalizada
                            </span>

                        @endif

                        <div class="vh-organization">
                            <i class="bi bi-building"></i>
                            {{ $item->organizacion?->nombre ?? 'Organización' }}
                        </div>

                        <h3 class="vh-card-title">
                            {{ $item->titulo }}
                        </h3>

                        <p class="vh-description">
                            {{ \Illuminate\Support\Str::limit($item->descripcion, 115) }}
                        </p>

                        <div class="vh-card-divider"></div>

                        <div class="vh-info-list">

                            <div class="vh-info-item">
                                <i class="bi bi-calendar-event"></i>

                                <div>
                                    <strong>Fecha:</strong>
                                    {{ $item->fecha }}
                                </div>
                            </div>

                            <div class="vh-info-item">
                                <i class="bi bi-clock"></i>

                                <div>
                                    <strong>Horario:</strong>
                                    {{ substr((string) $item->hora_inicio, 0, 5) }}
                                    -
                                    {{ substr((string) $item->hora_fin, 0, 5) }}
                                </div>
                            </div>

                            <div class="vh-info-item">
                                <i class="bi bi-geo-alt"></i>

                                <div>
                                    <strong>Ubicación:</strong>
                                    {{ $item->ubicacion }}
                                </div>
                            </div>

                        </div>

                        <!-- BOTÓN DE DETALLE -->

                        <div class="mt-auto">

                            <a
                                href="{{ route('oportunidades.show', $itemId) }}"
                                class="vh-detail-button"
                            >
                                Ver detalles de la oportunidad
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                </article>

            </div>

        @empty

            <!-- SIN RESULTADOS -->

            <div class="col-12">

                <div class="vh-empty">

                    <div class="vh-empty-icon">
                        <i class="bi bi-search-heart"></i>
                    </div>

                    <h3>
                        No encontramos oportunidades
                    </h3>

                    <p>
                        @if($buscar !== '')

                            No hay resultados que coincidan con tu búsqueda.
                            Prueba con otra palabra o explora todas las actividades.

                        @else

                            Todavía no hay oportunidades registradas.
                            Próximamente encontrarás nuevas actividades
                            para participar en tu comunidad.

                        @endif
                    </p>

                    @if($buscar !== '')

                        <a
                            href="{{ route('oportunidades.index') }}"
                            class="vh-btn-primary mt-2"
                        >
                            <i class="bi bi-grid"></i>
                            Mostrar todas
                        </a>

                    @endif

                </div>

            </div>

        @endforelse

    </div>

    <!-- PAGINACIÓN -->

    @if($oportunidades->hasPages())

        <div class="vh-pagination mt-5 d-flex justify-content-center">

            {{ $oportunidades->links('pagination::bootstrap-5') }}

        </div>

    @endif

</main>

<!-- ======================================
     FOOTER
====================================== -->

<footer class="vh-footer">

    <div class="container">

        <div class="row g-4 align-items-center">

            <div class="col-md-7">

                <div class="vh-footer-brand">
                    Volunt<span>Hub</span>
                </div>

                <p class="mb-0">
                    Conectamos personas con causas que transforman Cusco.
                    Juntos podemos construir una comunidad más solidaria.
                </p>

            </div>

            <div class="col-md-5">

                <div class="d-flex flex-wrap justify-content-md-end justify-content-center gap-4">

                    <a href="{{ route('home') }}">
                        Inicio
                    </a>

                    <a href="{{ route('oportunidades.index') }}">
                        Oportunidades
                    </a>

                    <a href="{{ route('nosotros') }}">
                        Nosotros
                    </a>

                </div>

            </div>

        </div>

    </div>

</footer>

<!-- ======================================
     SCRIPTS
====================================== -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.querySelectorAll('.favorite-button').forEach(button => {

        button.addEventListener('click', async function () {

            if (this.disabled) {
                return;
            }

            const url = this.dataset.url;

            const csrf = document.querySelector(
                'meta[name="csrf-token"]'
            ).content;

            this.disabled = true;

            try {

                const response = await fetch(url, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    }
                });

                if (response.status === 401) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                if (!response.ok) {
                    throw new Error(
                        'No se pudo actualizar el favorito.'
                    );
                }

                const data = await response.json();

                if (data.success) {

                    const activo = Boolean(data.is_favorite);

                    this.classList.toggle(
                        'active',
                        activo
                    );

                    this.setAttribute(
                        'aria-label',
                        activo
                            ? 'Quitar de favoritos'
                            : 'Agregar a favoritos'
                    );

                    this.setAttribute(
                        'aria-pressed',
                        activo ? 'true' : 'false'
                    );

                    this.setAttribute(
                        'title',
                        activo
                            ? 'Quitar de favoritos'
                            : 'Agregar a favoritos'
                    );

                    const icono = this.querySelector('i');

                    if (icono) {
                        icono.className = activo
                            ? 'bi bi-heart-fill'
                            : 'bi bi-heart';
                    }
                }

            } catch (error) {

                alert(
                    'No se pudo guardar el favorito. Inténtalo nuevamente.'
                );

            } finally {

                this.disabled = false;

            }
        });
    });
</script>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
