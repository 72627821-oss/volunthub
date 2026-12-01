
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mapa de oportunidades | VoluntHub</title>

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

    <style>
        :root {
            --vh-primary: #8cc63f;
            --vh-dark: #0d3b36;
            --vh-bg: #f7faf6;
            --vh-text: #253b34;
            --vh-muted: #718178;
            --vh-border: #e2ebe2;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--vh-bg);
            color: var(--vh-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        a {
            text-decoration: none;
        }

        /* NAVEGACIÓN */

        .vh-navbar {
            background: var(--vh-dark);
            padding: 14px 0;
        }

        .vh-brand {
            color: white;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .vh-brand span {
            color: var(--vh-primary);
        }

        .vh-brand:hover {
            color: white;
        }

        .vh-navbar .nav-link {
            color: #dcebe1;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 13px;
            border-radius: 9px;
        }

        .vh-navbar .nav-link:hover,
        .vh-navbar .nav-link.active {
            background: rgba(255,255,255,.1);
            color: white;
        }

        .vh-menu-btn {
            background: transparent;
            border: 1px solid rgba(255,255,255,.45);
            color: white;
            border-radius: 9px;
            padding: 7px 12px;
        }

        /* ESTRUCTURA */

        .vh-container {
            max-width: 1400px;
            margin: auto;
            padding: 30px 20px 50px;
        }

        .vh-section-title {
            font-size: clamp(19px,2.5vw,24px);
            font-weight: 800;
            color: var(--vh-dark);
            margin-bottom: 8px;
        }

        .vh-muted {
            color: var(--vh-muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* HERO */

        .vh-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                115deg,
                #0d3b36,
                #1b5a49 65%,
                #367d51
            );
            color: white;
            padding: 40px;
            border-radius: 21px;
        }

        .vh-hero::after {
            content: "";
            position: absolute;
            right: -90px;
            top: -130px;
            width: 310px;
            height: 310px;
            border: 45px solid rgba(140,198,63,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .vh-hero-label {
            font-size: 11px;
            font-weight: 800;
            color: #c8ed9a;
            letter-spacing: 1.2px;
        }

        .vh-hero h1 {
            font-weight: 800;
            font-size: clamp(27px,4vw,39px);
            letter-spacing: -1px;
            margin: 13px 0;
            position: relative;
            z-index: 1;
        }

        .vh-hero p {
            color: #dfede2;
            font-size: 13px;
            line-height: 1.9;
            max-width: 700px;
            position: relative;
            z-index: 1;
        }

        /* TARJETAS */

        .vh-panel,
        .vh-stat,
        .vh-opportunity {
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 17px;
            box-shadow: 0 5px 22px rgba(13,59,54,.045);
        }

        .vh-panel {
            padding: 24px;
        }

        .vh-stat {
            padding: 20px;
            height: 100%;
        }

        .vh-stat-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .vh-stat-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--vh-muted);
        }

        .vh-stat-icon {
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #edf7e5;
            color: #5e8f38;
            font-size: 19px;
        }

        .vh-stat-number {
            font-size: 31px;
            font-weight: 800;
            color: var(--vh-dark);
            margin-top: 12px;
            overflow-wrap: anywhere;
        }

        /* FORMULARIOS */

        .vh-label {
            color: #4c6958;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .vh-input {
            border: 1px solid #dbe7db;
            border-radius: 10px;
            padding: 11px 12px;
            font-size: 13px;
            min-height: 45px;
        }

        .vh-input:focus {
            border-color: var(--vh-primary);
            box-shadow: 0 0 0 3px rgba(140,198,63,.15);
        }

        /* BOTONES */

        .vh-btn-primary,
        .vh-btn-outline {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            padding: 10px 14px;
            font-size: 12px;
            border-radius: 10px;
            font-weight: 800;
            transition: background .2s;
            cursor: pointer;
            text-align: center;
        }

        .vh-btn-primary {
            background: var(--vh-primary);
            border: 1px solid var(--vh-primary);
            color: #21391b;
        }

        .vh-btn-primary:hover {
            background: #a2d853;
            color: #21391b;
        }

        .vh-btn-outline {
            background: white;
            border: 1px solid #b9d3b0;
            color: #3a6b3d;
        }

        .vh-btn-outline:hover {
            background: #eef8e7;
            color: #285232;
        }

        .vh-btn-outline:focus-visible,
        .vh-btn-primary:focus-visible {
            outline: 3px solid #739c47;
            outline-offset: 2px;
        }

        /* MAPA */

        .vh-map-panel {
            position: relative;
            overflow: hidden;
        }

        .vh-map-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 17px;
        }

        .vh-map-frame {
            width: 100%;
            height: 440px;
            border: 0;
            display: block;
            border-radius: 13px;
            background: #eaf2e7;
        }

        .vh-map-selected {
            background: #f2f8ee;
            border: 1px solid #deedcf;
            border-radius: 11px;
            padding: 14px 16px;
            margin-top: 15px;
        }

        .vh-map-selected h3 {
            color: var(--vh-dark);
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .vh-map-selected p {
            color: #617468;
            font-size: 12px;
            margin-bottom: 0;
            overflow-wrap: anywhere;
        }

        .vh-map-empty {
            min-height: 300px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            gap: 12px;
            text-align: center;
            background: #f4f8f1;
            border-radius: 13px;
            padding: 25px;
        }

        .vh-map-empty i {
            font-size: 42px;
            color: #83af56;
        }

        /* TARJETAS DE OPORTUNIDADES */

        .vh-opportunity {
            height: 100%;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform .2s,box-shadow .2s;
        }

        .vh-opportunity:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(13,59,54,.08);
        }

        .vh-opportunity-image {
            height: 185px;
            overflow: hidden;
            background: #edf3e9;
            position: relative;
        }

        .vh-opportunity-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .vh-category {
            display: inline-flex;
            align-items: center;
            background: #edf7e5;
            color: #4d7936;
            border: 1px solid #dcebd1;
            border-radius: 20px;
            padding: 7px 11px;
            font-size: 11px;
            font-weight: 700;
        }

        .vh-opportunity-body {
            padding: 21px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .vh-opportunity-title {
            font-weight: 800;
            color: var(--vh-dark);
            font-size: 17px;
            line-height: 1.5;
        }

        .vh-opportunity-description {
            color: var(--vh-muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .vh-detail {
            font-size: 12px;
            color: #61756a;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .vh-detail i {
            color: #6b9d3c;
            margin-right: 7px;
        }

        .vh-location {
            background: #f1f8ec;
            border: 1px solid #e1efd8;
            border-radius: 11px;
            padding: 13px;
            margin: 12px 0 16px;
        }

        .vh-location strong {
            color: #315c3e;
            font-size: 11px;
        }

        .vh-location p {
            font-size: 12px;
            color: #4d6d55;
            margin: 6px 0 0;
            overflow-wrap: anywhere;
        }

        .vh-divider {
            border-top: 1px solid var(--vh-border);
            margin: 13px 0 17px;
        }

        /* SIN RESULTADOS */

        .vh-empty {
            padding: 45px 25px;
            text-align: center;
            background: #fbfdfa;
            border: 1px dashed #d1e1cc;
            border-radius: 15px;
        }

        .vh-empty i {
            color: #76a544;
            font-size: 39px;
        }

        .vh-empty h3 {
            font-size: 19px;
            color: var(--vh-dark);
            font-weight: 800;
            margin-top: 15px;
        }

        /* FOOTER */

        .vh-footer {
            background: var(--vh-dark);
            color: #c3d6c9;
            padding: 27px 15px;
            font-size: 12px;
            text-align: center;
        }

        /* RESPONSIVE */

        @media(max-width:991px) {
            .vh-container {
                padding: 22px 15px 40px;
            }

            .vh-hero {
                padding: 30px;
            }

            .vh-panel {
                padding: 20px;
            }

            .vh-map-frame {
                height: 350px;
            }
        }

        @media(max-width:575px) {
            .vh-container {
                padding: 16px 11px 35px;
            }

            .vh-hero {
                padding: 25px 19px;
            }

            .vh-stat {
                padding: 15px;
            }

            .vh-stat-number {
                font-size: 26px;
            }

            .vh-stat-icon {
                width: 35px;
                height: 35px;
                font-size: 16px;
            }

            .vh-panel {
                padding: 16px;
            }

            .vh-opportunity-image {
                height: 165px;
            }

            .vh-opportunity-body {
                padding: 17px;
            }

            .vh-map-frame {
                height: 280px;
            }
        }

        @media(prefers-reduced-motion:reduce) {
            *,
            *::before,
            *::after {
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>

<body>

@php
    /*
     * Datos preparados por MapaController.
     * Se conserva la paginación original.
     */

    $tarjetas = [
        [
            'titulo' => 'Oportunidades',
            'valor' => $estadisticasMapa['oportunidades'] ?? 0,
            'icono' => 'bi-geo-alt',
            'detalle' => 'Resultados con los filtros actuales'
        ],
        [
            'titulo' => 'Ubicaciones',
            'valor' => $estadisticasMapa['ubicaciones'] ?? 0,
            'icono' => 'bi-pin-map',
            'detalle' => 'Ubicaciones escritas diferentes'
        ],
        [
            'titulo' => 'Categorías',
            'valor' => $estadisticasMapa['categorias'] ?? 0,
            'icono' => 'bi-tags',
            'detalle' => 'Categorías presentes'
        ],
        [
            'titulo' => 'Cupos publicados',
            'valor' => $estadisticasMapa['cupos_totales'] ?? 0,
            'icono' => 'bi-people',
            'detalle' => 'Capacidad total, no cupos libres'
        ],
    ];

    /*
     * Seleccionamos la primera oportunidad de la
     * página actual que tenga una ubicación escrita.
     *
     * No inventamos coordenadas.
     */
    $primeraConUbicacion = $oportunidades
        ->getCollection()
        ->first(
            fn ($item) => filled($item->ubicacion)
        );

    $ubicacionInicial = $primeraConUbicacion
        ? trim((string) $primeraConUbicacion->ubicacion)
        : '';

    $tituloInicial = $primeraConUbicacion
        ? $primeraConUbicacion->titulo
        : '';

    $rutaInicial = $primeraConUbicacion
        ? route(
            'oportunidades.show',
            $primeraConUbicacion->getKey()
        )
        : '';
@endphp

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg vh-navbar">
    <div class="container-fluid px-3 px-lg-5">

        <a href="{{ route('home') }}"
           class="navbar-brand vh-brand">
            Volunt<span>Hub</span>
        </a>

        <button
            class="vh-menu-btn d-lg-none"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menuMapa"
            aria-controls="menuMapa"
            aria-expanded="false"
            aria-label="Mostrar menú">

            <i class="bi bi-list fs-4"></i>
        </button>

        <div class="collapse navbar-collapse"
             id="menuMapa">

            <div class="navbar-nav ms-lg-5 me-auto gap-lg-1">

                <a href="{{ route('home') }}"
                   class="nav-link">
                    Inicio
                </a>

                <a href="{{ route('oportunidades.index') }}"
                   class="nav-link">
                    Oportunidades
                </a>

                <a href="{{ route('calendario.index') }}"
                   class="nav-link">
                    Calendario
                </a>

                <a href="{{ route('mapa.index') }}"
                   class="nav-link active"
                   aria-current="page">
                    Mapa
                </a>

                <a href="{{ route('impacto.index') }}"
                   class="nav-link">
                    Impacto social
                </a>

            </div>

            <div class="mt-3 mt-lg-0">
                <a
                    href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                    class="btn btn-light btn-sm fw-bold px-3 py-2">

                    <i class="bi bi-person-circle me-1"></i>

                    {{ auth()->check() ? 'Mi panel' : 'Ingresar' }}

                </a>
            </div>

        </div>
    </div>
</nav>

<main class="vh-container">

    <!-- HERO -->

    <section class="vh-hero mb-4">

        <span class="vh-hero-label">

            <i class="bi bi-pin-map me-1"></i>
            EXPLORADOR DE VOLUNTARIADO

        </span>

        <h1>
            Encuentra dónde puedes ayudar.
        </h1>

        <p class="mb-4">

            Explora oportunidades de voluntariado,
            busca por ubicación y consulta el mapa
            de las actividades disponibles en VoluntHub.

        </p>

        <a href="#resultados"
           class="vh-btn-primary">

            <i class="bi bi-search"></i>
            Explorar oportunidades

        </a>

    </section>

    <!-- FILTROS -->

    <section class="vh-panel mb-4">

        <div class="mb-4">

            <h2 class="vh-section-title">

                <i class="bi bi-funnel me-1"></i>
                Buscar oportunidades

            </h2>

            <p class="vh-muted mb-0">

                Combina filtros para encontrar
                actividades relacionadas con tus intereses.

            </p>

        </div>

        <form
            method="GET"
            action="{{ route('mapa.index') }}">

            <div class="row g-3">

                <div class="col-md-6 col-xl-3">

                    <label for="buscar"
                           class="vh-label">
                        Buscar oportunidad
                    </label>

                    <input
                        type="search"
                        id="buscar"
                        name="buscar"
                        class="form-control vh-input"
                        maxlength="100"
                        value="{{ old('buscar', $buscar) }}"
                        placeholder="Ejemplo: reforestación">

                </div>

                <div class="col-md-6 col-xl-3">

                    <label for="ubicacion"
                           class="vh-label">
                        Ciudad, distrito o provincia
                    </label>

                    <input
                        type="search"
                        id="ubicacion"
                        name="ubicacion"
                        class="form-control vh-input"
                        maxlength="100"
                        value="{{ old('ubicacion', $ubicacion) }}"
                        placeholder="Ejemplo: Cusco">

                </div>

                <div class="col-md-6 col-xl-3">

                    <label for="categoria"
                           class="vh-label">
                        Categoría
                    </label>

                    <select
                        name="categoria"
                        id="categoria"
                        class="form-select vh-input">

                        <option value="">
                            Todas las categorías
                        </option>

                        @foreach($categorias as $categoria)

                            <option
                                value="{{ $categoria->getKey() }}"
                                @selected(
                                    (string) $categoriaSeleccionada
                                    === (string) $categoria->getKey()
                                )>

                                {{ $categoria->nombre }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-6 col-xl-3">

                    <label for="orden"
                           class="vh-label">
                        Ordenar resultados
                    </label>

                    <select
                        name="orden"
                        id="orden"
                        class="form-select vh-input">

                        <option
                            value="fecha_asc"
                            @selected($orden === 'fecha_asc')>

                            Fecha más próxima

                        </option>

                        <option
                            value="fecha_desc"
                            @selected($orden === 'fecha_desc')>

                            Fecha más lejana

                        </option>

                        <option
                            value="recientes"
                            @selected($orden === 'recientes')>

                            Publicaciones recientes

                        </option>

                    </select>

                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

                <p class="vh-muted mb-0">

                    <i class="bi bi-sliders me-1"></i>

                    {{ $filtrosActivos }}
                    filtros de búsqueda activos

                </p>

                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ route('mapa.index') }}"
                       class="vh-btn-outline">

                        <i class="bi bi-arrow-counterclockwise"></i>
                        Limpiar filtros

                    </a>

                    <button
                        type="submit"
                        class="vh-btn-primary">

                        <i class="bi bi-search"></i>
                        Aplicar filtros

                    </button>

                </div>

            </div>

        </form>

        @if($errors->any())

            <div class="alert alert-danger mt-3 mb-0">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

    </section>

    <!-- ESTADÍSTICAS -->

    <section class="mb-4">

        <div class="row g-3">

            @foreach($tarjetas as $tarjeta)

                <div class="col-6 col-xl-3">

                    <article class="vh-stat">

                        <div class="vh-stat-top">

                            <span class="vh-stat-label">

                                {{ $tarjeta['titulo'] }}

                            </span>

                            <span class="vh-stat-icon">

                                <i class="bi {{ $tarjeta['icono'] }}"></i>

                            </span>

                        </div>

                        <div class="vh-stat-number">

                            {{ number_format(
                                (int) $tarjeta['valor']
                            ) }}

                        </div>

                        <p class="vh-muted mb-0">

                            {{ $tarjeta['detalle'] }}

                        </p>

                    </article>

                </div>

            @endforeach

        </div>

    </section>

    <!-- MAPA INTEGRADO -->

    <section class="vh-panel vh-map-panel mb-4"
             id="mapa-interactivo">

        <div class="vh-map-header">

            <div>

                <h2 class="vh-section-title">

                    <i class="bi bi-map me-1"></i>
                    Mapa de actividades

                </h2>

                <p class="vh-muted mb-0">

                    Selecciona una oportunidad de los resultados
                    para consultar su ubicación en el mapa.

                </p>

            </div>

            <span class="vh-category">

                <i class="bi bi-geo-alt me-1"></i>
                Ubicaciones registradas

            </span>

        </div>

        @if($primeraConUbicacion)

            <iframe
                id="mapaFrame"
                class="vh-map-frame"
                src="https://maps.google.com/maps?q={{ urlencode($ubicacionInicial) }}&output=embed"
                title="Mapa de ubicación de la oportunidad seleccionada"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>

            <div class="vh-map-selected"
                 aria-live="polite">

                <h3 id="mapaTitulo">

                    <i class="bi bi-geo-alt me-1"></i>

                    {{ $tituloInicial }}

                </h3>

                <p id="mapaDireccion">

                    {{ $ubicacionInicial }}

                </p>

                <div class="d-flex flex-wrap gap-2 mt-3">

                    <a
                        id="mapaDetalle"
                        href="{{ $rutaInicial }}"
                        class="vh-btn-primary">

                        <i class="bi bi-eye"></i>
                        Ver actividad

                    </a>

                    <a
                        id="mapaGoogle"
                        href="https://www.google.com/maps/search/?api=1&query={{ urlencode($ubicacionInicial) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="vh-btn-outline">

                        <i class="bi bi-box-arrow-up-right"></i>
                        Abrir Google Maps

                    </a>

                    <a
                        id="mapaRuta"
                        href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($ubicacionInicial) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="vh-btn-outline">

                        <i class="bi bi-sign-turn-right"></i>
                        Cómo llegar

                    </a>

                </div>

            </div>

        @else

            <div class="vh-map-empty">

                <i class="bi bi-pin-map"></i>

                <strong>
                    No hay ubicaciones para mostrar
                </strong>

                <p class="vh-muted mb-0">

                    No encontramos actividades con una
                    ubicación registrada en esta página.
                    Prueba con otros filtros o revisa
                    la siguiente página de resultados.

                </p>

            </div>

        @endif

        <p class="vh-muted mt-3 mb-0">

            <i class="bi bi-info-circle me-1"></i>

            El mapa utiliza la ubicación escrita por
            cada organización. Google Maps interpreta
            ese texto para buscar el lugar, por lo
            que la posición mostrada podría ser aproximada.
            Confirma la dirección con la organización
            antes de asistir a una actividad.

        </p>

    </section>

    <!-- LISTADO DE OPORTUNIDADES -->

    <section id="resultados" class="mb-5">

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

            <div>

                <h2 class="vh-section-title">

                    Oportunidades disponibles

                </h2>

                <p class="vh-muted mb-0">

                    Actividades que coinciden con tus filtros.
                    Selecciona una para explorar su ubicación.

                </p>

            </div>

            <span class="vh-category">

                <i class="bi bi-list-check me-1"></i>

                {{ $oportunidades->total() }} resultados

            </span>

        </div>

        <div class="row g-4">

            @forelse($oportunidades as $oportunidad)

                @php
                    $imagen = $oportunidad->imagen
                        ? \Illuminate\Support\Facades\Storage::disk('public')
                            ->url($oportunidad->imagen)
                        : asset('img/bosques.jpeg');

                    $detalleUrl = route(
                        'oportunidades.show',
                        $oportunidad->getKey()
                    );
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

                        </div>

                        <div class="vh-opportunity-body">

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                                <span class="vh-category">

                                    {{ $oportunidad->categoria?->nombre ?? 'Voluntariado' }}

                                </span>

                                <span class="vh-muted">

                                    <i class="bi bi-calendar3 me-1"></i>

                                    {{ \Carbon\Carbon::parse(
                                        $oportunidad->fecha
                                    )->format('d/m/Y') }}

                                </span>

                            </div>

                            <!-- ORGANIZACIÓN -->

                            <p class="vh-muted fw-bold mb-2">

                                <i class="bi bi-building me-1"></i>

                                {{ $oportunidad->organizacion?->nombre ?? 'Organización' }}

                            </p>

                            <h3 class="vh-opportunity-title">

                                {{ $oportunidad->titulo }}

                            </h3>

                            <p class="vh-opportunity-description mb-3">

                                {{ \Illuminate\Support\Str::limit(
                                    $oportunidad->descripcion,
                                    115
                                ) }}

                            </p>

                            <!-- UBICACIÓN -->

                            <div class="vh-location">

                                <strong>

                                    <i class="bi bi-geo-alt me-1"></i>

                                    Ubicación registrada

                                </strong>

                                <p>

                                    {{ $oportunidad->ubicacion ?: 'Ubicación no especificada' }}

                                </p>

                            </div>

                            <!-- HORARIO -->

                            <div class="vh-detail">

                                <i class="bi bi-clock"></i>

                                {{ substr(
                                    (string) $oportunidad->hora_inicio,
                                    0,
                                    5
                                ) }}

                                -

                                {{ substr(
                                    (string) $oportunidad->hora_fin,
                                    0,
                                    5
                                ) }}

                            </div>

                            <!-- CUPOS -->

                            <div class="vh-detail">

                                <i class="bi bi-people"></i>

                                {{ $oportunidad->cupos }} cupos totales

                            </div>

                            <div class="vh-divider"></div>

                            <!-- ACCIONES -->

                            <div class="d-flex flex-wrap gap-2 mt-auto">

                                <a
                                    href="{{ $detalleUrl }}"
                                    class="vh-btn-primary">

                                    <i class="bi bi-eye"></i>

                                    Ver actividad

                                </a>

                                @if(filled($oportunidad->ubicacion))

                                    <button
                                        type="button"
                                        class="vh-btn-outline btn-ver-mapa"
                                        data-location="{{ $oportunidad->ubicacion }}"
                                        data-title="{{ $oportunidad->titulo }}"
                                        data-detail="{{ $detalleUrl }}">

                                        <i class="bi bi-map"></i>

                                        Ver en mapa

                                    </button>

                                    <a
                                        href="https://www.google.com/maps/search/?api=1&query={{ urlencode($oportunidad->ubicacion) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="vh-btn-outline">

                                        <i class="bi bi-box-arrow-up-right"></i>

                                        Google Maps

                                    </a>

                                    <a
                                        href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($oportunidad->ubicacion) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="vh-btn-outline">

                                        <i class="bi bi-sign-turn-right"></i>

                                        Cómo llegar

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
                            No encontramos oportunidades
                        </h3>

                        <p class="vh-muted mb-4">

                            No hay actividades disponibles que
                            coincidan con los filtros actuales.
                            Puedes modificar la búsqueda o
                            limpiar todos los filtros.

                        </p>

                        <a href="{{ route('mapa.index') }}"
                           class="vh-btn-primary">

                            <i class="bi bi-arrow-clockwise"></i>

                            Limpiar filtros

                        </a>

                    </div>

                </div>

            @endforelse

        </div>

        <!-- PAGINACIÓN -->

        @if($oportunidades->hasPages())

            <div class="mt-4 d-flex justify-content-center">

                {{ $oportunidades->links('pagination::bootstrap-5') }}

            </div>

        @endif

        <p class="vh-muted mt-3">

            Mostrando {{ $oportunidades->count() }}
            de {{ $oportunidades->total() }}
            oportunidades.

            El mapa permite seleccionar las ubicaciones
            de las actividades cargadas en esta página.

        </p>

    </section>

    <!-- INFORMACIÓN DE UBICACIONES -->

    <section class="vh-panel mb-4">

        <div class="d-flex align-items-start gap-3">

            <div class="vh-stat-icon">

                <i class="bi bi-shield-check"></i>

            </div>

            <div>

                <h2 class="vh-section-title">

                    Información importante sobre las ubicaciones

                </h2>

                <p class="vh-muted mb-2">

                    VoluntHub muestra los lugares registrados
                    por las organizaciones responsables de
                    cada convocatoria. Algunas ubicaciones
                    pueden ser referencias generales,
                    como un distrito o una ciudad,
                    y no una dirección exacta.

                </p>

                <p class="vh-muted mb-0">

                    Utiliza los botones de Google Maps para
                    consultar la zona o planificar tu recorrido.
                    Antes de desplazarte, confirma los detalles
                    de la actividad con la organización.

                </p>

            </div>

        </div>

    </section>

    <!-- ACCIÓN FINAL -->

    <div class="text-center py-4">

        <h2 class="vh-section-title">
            Descubre más oportunidades
        </h2>

        <p class="vh-muted mb-4">

            Explora todas las actividades disponibles
            y encuentra una causa que te interese.

        </p>

        <a
            href="{{ route('oportunidades.index') }}"
            class="vh-btn-primary">

            <i class="bi bi-arrow-right-circle"></i>

            Ver todas las oportunidades

        </a>

    </div>

</main>

<!-- FOOTER -->

<footer class="vh-footer">

    <strong>VoluntHub</strong>

    — Mapa y ubicaciones de oportunidades

</footer>

<!-- BOOTSTRAP JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<!-- MAPA INTERACTIVO -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | ELEMENTOS DEL MAPA
    |--------------------------------------------------------------------------
    */

    const mapa = document.getElementById('mapaFrame');

    const titulo = document.getElementById('mapaTitulo');

    const direccion = document.getElementById('mapaDireccion');

    const enlaceDetalle = document.getElementById('mapaDetalle');

    const enlaceGoogle = document.getElementById('mapaGoogle');

    const enlaceRuta = document.getElementById('mapaRuta');

    const seccionMapa = document.getElementById(
        'mapa-interactivo'
    );

    /*
     * Solo activamos la selección interactiva
     * cuando hay un mapa disponible.
     */
    if (
        !mapa
        || !titulo
        || !direccion
        || !enlaceDetalle
        || !enlaceGoogle
        || !enlaceRuta
    ) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | SELECCIONAR OPORTUNIDAD
    |--------------------------------------------------------------------------
    |
    | Google Maps interpreta el texto de ubicación.
    | No se generan coordenadas artificiales.
    |
    */

    document.querySelectorAll('.btn-ver-mapa')
        .forEach(function (boton) {

            boton.addEventListener('click', function () {

                const ubicacion = (
                    boton.dataset.location || ''
                ).trim();

                const nombre = (
                    boton.dataset.title || ''
                ).trim();

                const detalle = boton.dataset.detail || '';

                if (!ubicacion) {
                    return;
                }

                /*
                 * Construir URLs utilizando
                 * encodeURIComponent.
                 */
                const ubicacionCodificada =
                    encodeURIComponent(ubicacion);

                const urlMapa =
                    'https://maps.google.com/maps?q='
                    + ubicacionCodificada
                    + '&output=embed';

                const urlBusqueda =
                    'https://www.google.com/maps/search/?api=1&query='
                    + ubicacionCodificada;

                const urlIndicaciones =
                    'https://www.google.com/maps/dir/?api=1&destination='
                    + ubicacionCodificada;

                /*
                 * Cambiar el mapa mostrado.
                 */
                mapa.src = urlMapa;

                /*
                 * Actualizar título y dirección
                 * sin insertar HTML del usuario.
                 */
                titulo.textContent = nombre;

                direccion.textContent = ubicacion;

                /*
                 * Actualizar los enlaces externos.
                 */
                enlaceDetalle.href = detalle;

                enlaceGoogle.href = urlBusqueda;

                enlaceRuta.href = urlIndicaciones;

                /*
                 * Desplazarse al mapa.
                 */
                seccionMapa.scrollIntoView({
                    behavior: window.matchMedia(
                        '(prefers-reduced-motion: reduce)'
                    ).matches
                        ? 'auto'
                        : 'smooth',

                    block: 'start'
                });

            });

        });

});
</script>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
