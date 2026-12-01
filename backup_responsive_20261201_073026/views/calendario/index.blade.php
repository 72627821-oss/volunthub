
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Calendario de voluntariado | VoluntHub</title>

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
            --vh-green: #8cc63f;
            --vh-dark: #0d3b36;
            --vh-bg: #f7faf6;
            --vh-text: #243a34;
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

        /* NAVBAR */

        .vh-navbar {
            background: var(--vh-dark);
            padding: 15px 0;
        }

        .vh-brand {
            font-size: 25px;
            font-weight: 800;
            color: white;
        }

        .vh-brand span {
            color: var(--vh-green);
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
            color: white;
            border: 1px solid rgba(255,255,255,.5);
            border-radius: 9px;
            padding: 7px 12px;
        }

        /* CONTENEDOR */

        .vh-container {
            max-width: 1390px;
            margin: auto;
            padding: 30px 20px 55px;
        }

        /* HERO */

        .vh-hero {
            background: linear-gradient(
                115deg,
                #0d3b36 0%,
                #1c614c 70%,
                #327c52 100%
            );
            color: white;
            border-radius: 22px;
            padding: 39px;
            position: relative;
            overflow: hidden;
        }

        .vh-hero::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 38px solid rgba(140,198,63,.12);
            border-radius: 50%;
            right: -80px;
            top: -100px;
            pointer-events: none;
        }

        .vh-hero-label {
            color: #c8eda0;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        .vh-hero h1 {
            font-weight: 800;
            font-size: clamp(26px, 4vw, 39px);
            letter-spacing: -1px;
            margin: 14px 0;
            position: relative;
            z-index: 1;
        }

        .vh-hero p {
            max-width: 690px;
            line-height: 1.8;
            color: #dcece3;
            font-size: 13px;
            position: relative;
            z-index: 1;
        }

        /* TITULOS */

        .vh-section-title {
            color: var(--vh-dark);
            font-size: clamp(19px, 2.5vw, 23px);
            font-weight: 800;
        }

        .vh-muted {
            color: var(--vh-muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* TARJETAS */

        .vh-stat,
        .vh-panel,
        .vh-event-card {
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(13,59,54,.045);
        }

        .vh-stat {
            height: 100%;
            padding: 20px;
        }

        .vh-stat-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--vh-muted);
        }

        .vh-stat-number {
            font-size: 31px;
            font-weight: 800;
            color: var(--vh-dark);
            margin-top: 12px;
        }

        .vh-stat-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #edf7e4;
            color: #5a8c32;
            font-size: 19px;
        }

        .vh-panel {
            padding: 24px;
        }

        /* BOTONES */

        .vh-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 16px;
            border-radius: 10px;
            background: var(--vh-green);
            color: #20351a;
            border: 1px solid var(--vh-green);
            font-size: 12px;
            font-weight: 800;
        }

        .vh-btn-primary:hover {
            background: #a2d856;
            color: #20351a;
        }

        .vh-btn-outline {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            padding: 10px 14px;
            border-radius: 10px;
            color: #3d743a;
            background: white;
            border: 1px solid #bad3af;
            font-size: 12px;
            font-weight: 700;
        }

        .vh-btn-outline:hover {
            background: #f0f8e9;
            color: #285b32;
        }

        /* FILTROS */

        .vh-filter-label {
            font-weight: 700;
            font-size: 12px;
            color: #536f5d;
            margin-bottom: 8px;
        }

        .vh-select {
            border-radius: 11px;
            border-color: #dce8d9;
            padding: 11px 13px;
            font-size: 13px;
        }

        .vh-select:focus {
            border-color: var(--vh-green);
            box-shadow: 0 0 0 3px rgba(140,198,63,.15);
        }

        /* CABECERA DEL CALENDARIO */

        .vh-month-title {
            font-weight: 800;
            font-size: clamp(19px,2.5vw,25px);
            color: var(--vh-dark);
            text-transform: capitalize;
            margin-bottom: 0;
        }

        .vh-nav-month {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .vh-calendar-scroll {
            width: 100%;
            overflow-x: auto;
            padding-bottom: 5px;
        }

        /* CALENDARIO */

        .vh-calendar {
            display: grid;
            grid-template-columns: repeat(7, minmax(0,1fr));
            gap: 7px;
            min-width: 720px;
        }

        .vh-day-header {
            text-align: center;
            padding: 13px 5px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            color: #4a7637;
            background: #edf6e6;
        }

        .vh-day {
            min-width: 0;
            min-height: 150px;
            background: white;
            border: 1px solid #e4ece3;
            border-radius: 12px;
            padding: 10px;
        }

        .vh-day-other {
            background: #f3f7f1;
        }

        .vh-day-today {
            border: 2px solid var(--vh-green);
            background: #fcfff8;
        }

        .vh-day-number {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4px;
            color: #4c6656;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .vh-today-label {
            font-size: 9px;
            background: var(--vh-green);
            padding: 3px 5px;
            border-radius: 5px;
            color: #274118;
        }

        .vh-event {
            display: block;
            background: #eef8e6;
            color: #28583a;
            padding: 8px;
            margin-bottom: 6px;
            border: 1px solid #dfefcf;
            border-radius: 8px;
            font-size: 10px;
            line-height: 1.5;
            overflow-wrap: anywhere;
            transition: background .2s;
        }

        .vh-event:hover {
            background: #dff1cf;
            color: #204a2d;
        }

        .vh-event-time {
            display: block;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .vh-event-title {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .vh-event-more {
            color: #4b8550;
            font-size: 10px;
            font-weight: 700;
        }

        /* ACTIVIDADES DESTACADAS */

        .vh-highlight {
            display: flex;
            gap: 13px;
            padding: 15px 0;
            border-bottom: 1px solid var(--vh-border);
        }

        .vh-highlight:last-child {
            border-bottom: 0;
        }

        .vh-highlight-date {
            flex-shrink: 0;
            width: 51px;
            min-height: 55px;
            border-radius: 11px;
            background: #edf6e6;
            color: #376d35;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .vh-highlight-date strong {
            font-size: 19px;
            font-weight: 800;
        }

        .vh-highlight-date span {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .vh-highlight-title {
            font-weight: 800;
            font-size: 12px;
            color: var(--vh-dark);
        }

        .vh-highlight-title:hover {
            color: #5b9636;
        }

        /* TARJETAS DE ACTIVIDADES */

        .vh-event-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            transition: transform .2s,box-shadow .2s;
        }

        .vh-event-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(13,59,54,.085);
        }

        .vh-event-image {
            height: 180px;
            background: #eaf2e6;
            overflow: hidden;
        }

        .vh-event-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .vh-event-body {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 21px;
        }

        .vh-category {
            display: inline-block;
            width: fit-content;
            background: #eaf6e1;
            border: 1px solid #dcebcf;
            border-radius: 20px;
            padding: 6px 11px;
            color: #477633;
            font-size: 11px;
            font-weight: 700;
        }

        .vh-event-card h3 {
            font-size: 17px;
            line-height: 1.5;
            color: var(--vh-dark);
            font-weight: 800;
        }

        .vh-detail {
            font-size: 12px;
            color: #62766b;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .vh-detail i {
            color: #70a23e;
            margin-right: 6px;
        }

        /* ESTADO VACÍO */

        .vh-empty {
            text-align: center;
            padding: 35px 20px;
            border-radius: 14px;
            border: 1px dashed #d3e3ce;
            background: #fafdf8;
        }

        .vh-empty i {
            display: block;
            font-size: 35px;
            margin-bottom: 12px;
            color: #70a63c;
        }

        .vh-empty h3 {
            font-size: 17px;
            font-weight: 800;
        }

        .vh-empty p {
            font-size: 12px;
            color: var(--vh-muted);
        }

        /* FOOTER */

        .vh-footer {
            background: var(--vh-dark);
            color: #bdd2c5;
            text-align: center;
            padding: 26px 15px;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 991px) {
            .vh-container {
                padding: 22px 15px 40px;
            }

            .vh-hero {
                padding: 28px;
            }

            .vh-panel {
                padding: 18px;
            }
        }

        @media(max-width: 575px) {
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
                width: 34px;
                height: 34px;
                font-size: 15px;
            }

            .vh-event-image {
                height: 165px;
            }

            .vh-event-body {
                padding: 17px;
            }

            .vh-nav-month {
                width: 100%;
            }

            .vh-nav-month a {
                flex: 1;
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

<body>

@php
    /*
     * Las variables siguientes provienen
     * del CalendarioController mejorado.
     */

    $filtroCategoria = $categoriaSeleccionada ?? null;

    $parametrosFiltro = $filtroCategoria
        ? ['categoria' => $filtroCategoria]
        : [];

    $tarjetas = [
        [
            'titulo' => 'Actividades del mes',
            'valor' => $estadisticasCalendario['actividades'] ?? 0,
            'icono' => 'bi-calendar-event',
            'detalle' => 'Convocatorias disponibles'
        ],
        [
            'titulo' => 'Días con actividades',
            'valor' => $estadisticasCalendario['dias_con_actividades'] ?? 0,
            'icono' => 'bi-calendar-check',
            'detalle' => 'Días diferentes con eventos'
        ],
        [
            'titulo' => 'Actividades próximas',
            'valor' => $estadisticasCalendario['proximas'] ?? 0,
            'icono' => 'bi-clock-history',
            'detalle' => 'Del mes que aún no han pasado'
        ],
        [
            'titulo' => 'Cupos totales',
            'valor' => $estadisticasCalendario['cupos_totales'] ?? 0,
            'icono' => 'bi-people',
            'detalle' => 'Capacidad publicada del mes'
        ]
    ];
@endphp

<!-- NAVEGACIÓN PRINCIPAL -->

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
            data-bs-target="#menuCalendario"
            aria-controls="menuCalendario"
            aria-expanded="false"
            aria-label="Mostrar menú">

            <i class="bi bi-list fs-4"></i>
        </button>

        <div class="collapse navbar-collapse"
             id="menuCalendario">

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
                   class="nav-link active"
                   aria-current="page">
                    Calendario
                </a>

                <a href="{{ route('mapa.index') }}"
                   class="nav-link">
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

        <div class="vh-hero-label">
            <i class="bi bi-calendar3 me-1"></i>
            CALENDARIO DE VOLUNTARIADO
        </div>

        <h1>
            Organiza tu próximo impacto.
        </h1>

        <p class="mb-4">

            Consulta las actividades de voluntariado,
            descubre nuevas oportunidades por fecha
            y encuentra causas a las que puedas contribuir.

        </p>

        <a href="#calendario"
           class="vh-btn-primary">

            <i class="bi bi-calendar-week"></i>
            Explorar calendario

        </a>

    </section>

    <!-- ENCABEZADO DE SECCIÓN -->

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

        <div>

            <h2 class="vh-section-title mb-2">
                Explora las actividades
            </h2>

            <p class="vh-muted mb-0">
                Visualiza convocatorias organizadas
                por fecha y categoría.
            </p>

        </div>

        <a href="{{ route('oportunidades.index') }}"
           class="vh-btn-outline">

            <i class="bi bi-search"></i>
            Todas las oportunidades

        </a>

    </div>

    <!-- FILTRO POR CATEGORÍA -->

    <section class="vh-panel mb-4">

        <form action="{{ route('calendario.index') }}"
              method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-md-5">

                    <label for="filtroCategoria"
                           class="vh-filter-label">

                        <i class="bi bi-tags me-1"></i>
                        Filtrar por categoría

                    </label>

                    <select
                        id="filtroCategoria"
                        name="categoria"
                        class="form-select vh-select">

                        <option value="">
                            Todas las categorías
                        </option>

                        @foreach($categorias as $categoria)

                            <option
                                value="{{ $categoria->getKey() }}"
                                @selected(
                                    (string) $filtroCategoria
                                    === (string) $categoria->getKey()
                                )>

                                {{ $categoria->nombre }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4">

                    <label for="filtroMes"
                           class="vh-filter-label">

                        <i class="bi bi-calendar3 me-1"></i>
                        Mes seleccionado

                    </label>

                    <input
                        type="month"
                        id="filtroMes"
                        name="mes"
                        value="{{ $mes }}"
                        min="2000-01"
                        max="2100-12"
                        class="form-control vh-select">

                </div>

                <div class="col-md-3">

                    <button
                        type="submit"
                        class="vh-btn-primary w-100">

                        <i class="bi bi-funnel"></i>
                        Aplicar filtros

                    </button>

                </div>

            </div>

        </form>

    </section>

    <!-- ESTADÍSTICAS -->

    <section class="mb-4">

        <div class="row g-3">

            @foreach($tarjetas as $tarjeta)

                <div class="col-6 col-xl-3">

                    <article class="vh-stat">

                        <div class="d-flex justify-content-between align-items-start gap-2">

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

    <!-- CALENDARIO -->

    <section id="calendario" class="vh-panel mb-4">

        <!-- NAVEGACIÓN ENTRE MESES -->

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>

                <p class="vh-muted fw-bold mb-1">

                    <i class="bi bi-calendar3 me-1"></i>
                    VISTA MENSUAL

                </p>

                <h2 class="vh-month-title">

                    {{ $nombreMes }}

                </h2>

            </div>

            <div class="vh-nav-month">

                <a
                    href="{{ route(
                        'calendario.index',
                        array_merge(
                            ['mes' => $mesAnterior],
                            $parametrosFiltro
                        )
                    ) }}"
                    class="vh-btn-outline"
                    aria-label="Ir al mes anterior">

                    <i class="bi bi-chevron-left"></i>
                    Anterior

                </a>

                <a
                    href="{{ route(
                        'calendario.index',
                        array_merge(
                            ['mes' => $mesActual],
                            $parametrosFiltro
                        )
                    ) }}"
                    class="vh-btn-outline">

                    <i class="bi bi-calendar-check"></i>
                    Hoy

                </a>

                <a
                    href="{{ route(
                        'calendario.index',
                        array_merge(
                            ['mes' => $mesSiguiente],
                            $parametrosFiltro
                        )
                    ) }}"
                    class="vh-btn-outline"
                    aria-label="Ir al mes siguiente">

                    Siguiente
                    <i class="bi bi-chevron-right"></i>

                </a>

            </div>

        </div>

        <p class="vh-muted mb-3">

            <i class="bi bi-info-circle me-1"></i>

            En pantallas pequeñas puedes desplazar
            el calendario horizontalmente.
            Selecciona una actividad para conocer sus detalles.

        </p>

        <!-- GRID MENSUAL -->

        <div class="vh-calendar-scroll"
             role="region"
             aria-label="Calendario mensual"
             tabindex="0">

            <div class="vh-calendar">

                <!-- NOMBRES DE LOS DÍAS -->

                @foreach([
                    'Lun',
                    'Mar',
                    'Mié',
                    'Jue',
                    'Vie',
                    'Sáb',
                    'Dom'
                ] as $nombre)

                    <div class="vh-day-header">

                        {{ $nombre }}

                    </div>

                @endforeach

                <!-- DÍAS Y ACTIVIDADES -->

                @foreach($dias as $dia)

                    @php
                        $fecha = $dia->format('Y-m-d');

                        $actividades = $actividadesPorDia->get(
                            $fecha,
                            collect()
                        );

                        $esOtroMes = !$dia->isSameMonth(
                            $primerDia
                        );

                        $esHoy = $dia->isToday();

                        $actividadesVisibles = $actividades->take(3);

                        $actividadesAdicionales = max(
                            0,
                            $actividades->count() - 3
                        );
                    @endphp

                    <div
                        class="vh-day
                        {{ $esOtroMes ? 'vh-day-other' : '' }}
                        {{ $esHoy ? 'vh-day-today' : '' }}"
                        aria-label="{{ $dia->locale('es')->translatedFormat('d F Y') }}">

                        <div class="vh-day-number">

                            <span>
                                {{ $dia->day }}
                            </span>

                            @if($esHoy)

                                <span class="vh-today-label">
                                    HOY
                                </span>

                            @endif

                        </div>

                        @foreach($actividadesVisibles as $actividad)

                            <a
                                class="vh-event"
                                href="{{ route(
                                    'oportunidades.show',
                                    $actividad->getKey()
                                ) }}"
                                title="{{ $actividad->titulo }}">

                                <span class="vh-event-time">

                                    <i class="bi bi-clock me-1"></i>

                                    {{ substr(
                                        (string) $actividad->hora_inicio,
                                        0,
                                        5
                                    ) }}

                                </span>

                                <span class="vh-event-title">

                                    {{ $actividad->titulo }}

                                </span>

                            </a>

                        @endforeach

                        @if($actividadesAdicionales > 0)

                            <a
                                class="vh-event-more"
                                href="#actividades-{{ $fecha }}">

                                +{{ $actividadesAdicionales }}
                                actividades más

                            </a>

                        @endif

                    </div>

                @endforeach

            </div>

        </div>

    </section>

    <!-- ACTIVIDADES DESTACADAS -->

    <section class="mb-4">

        <div class="row g-4">

            <div class="col-lg-5">

                <div class="vh-panel h-100">

                    <h2 class="vh-section-title mb-2">

                        <i class="bi bi-stars me-1"></i>
                        Próximas actividades

                    </h2>

                    <p class="vh-muted mb-3">

                        Hasta cinco actividades próximas
                        del mes seleccionado.

                    </p>

                    @forelse($actividadesDestacadas as $actividad)

                        @php
                            $fechaDestacada = \Carbon\Carbon::parse(
                                $actividad->fecha
                            );
                        @endphp

                        <div class="vh-highlight">

                            <div class="vh-highlight-date">

                                <strong>
                                    {{ $fechaDestacada->format('d') }}
                                </strong>

                                <span>
                                    {{ $fechaDestacada->locale('es')->translatedFormat('M') }}
                                </span>

                            </div>

                            <div class="flex-grow-1 min-w-0">

                                <a
                                    href="{{ route(
                                        'oportunidades.show',
                                        $actividad->getKey()
                                    ) }}"
                                    class="vh-highlight-title">

                                    {{ $actividad->titulo }}

                                </a>

                                <p class="vh-muted mb-1 mt-1">

                                    <i class="bi bi-geo-alt me-1"></i>

                                    {{ $actividad->ubicacion }}

                                </p>

                                <p class="vh-muted mb-0">

                                    <i class="bi bi-clock me-1"></i>

                                    {{ substr(
                                        (string) $actividad->hora_inicio,
                                        0,
                                        5
                                    ) }}

                                </p>

                            </div>

                        </div>

                    @empty

                        <div class="vh-empty">

                            <i class="bi bi-calendar-x"></i>

                            <h3>
                                Sin actividades próximas
                            </h3>

                            <p class="mb-0">

                                No hay actividades pendientes
                                para este mes y categoría.

                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

            <div class="col-lg-7">

                <div class="vh-panel h-100">

                    <h2 class="vh-section-title mb-2">

                        <i class="bi bi-lightbulb me-1"></i>
                        Organiza tu participación

                    </h2>

                    <p class="vh-muted mb-4">

                        Utiliza el calendario para encontrar
                        actividades relacionadas con tus intereses
                        y organizar mejor tu tiempo.

                    </p>

                    <div class="d-flex align-items-start gap-3 mb-4">

                        <div class="vh-stat-icon">

                            <i class="bi bi-search"></i>

                        </div>

                        <div>

                            <strong class="small">
                                Encuentra una actividad
                            </strong>

                            <p class="vh-muted mb-0 mt-1">

                                Filtra las oportunidades
                                por categoría o selecciona
                                una fecha del calendario.

                            </p>

                        </div>

                    </div>

                    <div class="d-flex align-items-start gap-3 mb-4">

                        <div class="vh-stat-icon">

                            <i class="bi bi-geo-alt"></i>

                        </div>

                        <div>

                            <strong class="small">
                                Consulta la ubicación
                            </strong>

                            <p class="vh-muted mb-0 mt-1">

                                Revisa los datos de la convocatoria
                                y abre la ubicación en Google Maps.

                            </p>

                        </div>

                    </div>

                    <div class="d-flex align-items-start gap-3 mb-4">

                        <div class="vh-stat-icon">

                            <i class="bi bi-person-check"></i>

                        </div>

                        <div>

                            <strong class="small">
                                Participa como voluntario
                            </strong>

                            <p class="vh-muted mb-0 mt-1">

                                Ingresa al detalle de una oportunidad
                                y envía tu postulación si cumples
                                los requisitos.

                            </p>

                        </div>

                    </div>

                    @auth

                        @if(auth()->user()->role === 'voluntario')

                            <a
                                href="{{ route('voluntario.recomendaciones') }}"
                                class="vh-btn-primary">

                                <i class="bi bi-stars"></i>

                                Ver mis recomendaciones

                            </a>

                        @else

                            <a
                                href="{{ route('oportunidades.index') }}"
                                class="vh-btn-primary">

                                <i class="bi bi-search"></i>

                                Explorar oportunidades

                            </a>

                        @endif

                    @else

                        <a
                            href="{{ route('oportunidades.index') }}"
                            class="vh-btn-primary">

                            <i class="bi bi-search"></i>

                            Explorar oportunidades

                        </a>

                    @endauth

                </div>

            </div>

        </div>

    </section>

    <!-- LISTADO COMPLETO DE ACTIVIDADES DEL MES -->

    <section id="actividades-mes" class="mb-5">

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

            <div>

                <h2 class="vh-section-title mb-2">

                    Actividades de {{ $nombreMes }}

                </h2>

                <p class="vh-muted mb-0">

                    Todas las actividades disponibles
                    del mes y categoría seleccionados.

                </p>

            </div>

            <span class="vh-category">

                <i class="bi bi-calendar-check me-1"></i>

                {{ $actividadesDelMes->count() }}
                actividades

            </span>

        </div>

        <div class="row g-4">

            @forelse($actividadesDelMes as $actividad)

                @php
                    $fechaActividad = \Carbon\Carbon::parse(
                        $actividad->fecha
                    );

                    $imagenActividad = $actividad->imagen
                        ? \Illuminate\Support\Facades\Storage::disk('public')
                            ->url($actividad->imagen)
                        : asset('img/bosques.jpeg');

                    $fechaId = $fechaActividad->format('Y-m-d');
                @endphp

                <div class="col-md-6 col-xl-4"
                     id="actividades-{{ $fechaId }}">

                    <article class="vh-event-card">

                        <!-- IMAGEN -->

                        <div class="vh-event-image">

                            <img
                                src="{{ $imagenActividad }}"
                                alt="{{ $actividad->titulo }}"
                                loading="lazy"
                                decoding="async"
                                onerror="this.onerror=null;this.src='{{ asset('img/bosques.jpeg') }}'">

                        </div>

                        <!-- CONTENIDO -->

                        <div class="vh-event-body">

                            <span class="vh-category mb-3">

                                {{ $actividad->categoria?->nombre ?? 'Voluntariado' }}

                            </span>

                            <h3 class="mb-3">

                                {{ $actividad->titulo }}

                            </h3>

                            <div class="vh-detail">

                                <i class="bi bi-building"></i>

                                {{ $actividad->organizacion?->nombre ?? 'Organización' }}

                            </div>

                            <div class="vh-detail">

                                <i class="bi bi-geo-alt"></i>

                                {{ $actividad->ubicacion }}

                            </div>

                            <div class="vh-detail">

                                <i class="bi bi-calendar3"></i>

                                {{ $fechaActividad->format('d/m/Y') }}

                            </div>

                            <div class="vh-detail">

                                <i class="bi bi-clock"></i>

                                {{ substr(
                                    (string) $actividad->hora_inicio,
                                    0,
                                    5
                                ) }}

                                -

                                {{ substr(
                                    (string) $actividad->hora_fin,
                                    0,
                                    5
                                ) }}

                            </div>

                            <div class="vh-detail mb-3">

                                <i class="bi bi-people"></i>

                                {{ $actividad->cupos }}
                                cupos totales

                            </div>

                            <div class="d-flex flex-wrap gap-2 mt-auto pt-2">

                                <a
                                    href="{{ route(
                                        'oportunidades.show',
                                        $actividad->getKey()
                                    ) }}"
                                    class="vh-btn-primary">

                                    <i class="bi bi-eye"></i>

                                    Ver actividad

                                </a>

                                @if($actividad->ubicacion)

                                    <a
                                        href="https://www.google.com/maps/search/?api=1&query={{ urlencode($actividad->ubicacion) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="vh-btn-outline">

                                        <i class="bi bi-geo-alt"></i>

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

                        <i class="bi bi-calendar-x"></i>

                        <h3>
                            No hay actividades disponibles
                        </h3>

                        <p class="mb-3">

                            No encontramos actividades para
                            el mes y la categoría seleccionados.
                            Puedes probar con otro mes
                            o eliminar el filtro.

                        </p>

                        <a
                            href="{{ route('calendario.index') }}"
                            class="vh-btn-primary">

                            <i class="bi bi-arrow-clockwise"></i>

                            Limpiar filtros

                        </a>

                    </div>

                </div>

            @endforelse

        </div>

    </section>

    <!-- MENSAJE FINAL -->

    <div class="text-center py-4">

        <h2 class="vh-section-title">
            Encuentra tu próxima oportunidad
        </h2>

        <p class="vh-muted mb-4">

            Explora todas las convocatorias publicadas
            y descubre cómo contribuir a tu comunidad.

        </p>

        <a
            href="{{ route('oportunidades.index') }}"
            class="vh-btn-primary">

            <i class="bi bi-arrow-right-circle"></i>

            Explorar todas las oportunidades

        </a>

    </div>

</main>

<!-- FOOTER -->

<footer class="vh-footer">

    <strong>VoluntHub</strong>

    — Calendario de oportunidades de voluntariado

</footer>

<!-- BOOTSTRAP JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
