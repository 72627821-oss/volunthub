
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Centro de Reportes | VoluntHub</title>

    <!-- BOOTSTRAP -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- ICONOS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- TIPOGRAFÍA -->
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- ESTILOS GLOBALES EXISTENTES -->
    <link
        rel="stylesheet"
        href="{{ asset('css/volunthub-global.css') }}?v=1">

    <style>
        :root {
            --vh-green: #8cc63f;
            --vh-dark: #0d3b36;
            --vh-bg: #f7faf6;
            --vh-text: #263a33;
            --vh-muted: #708078;
            --vh-border: #e2ebe3;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body.vh-app {
            background: var(--vh-bg);
            color: var(--vh-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
        }

        a {
            text-decoration: none;
        }

        /* DISTRIBUCIÓN GENERAL */

        .report-layout {
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
            min-height: 100vh;
        }

        /* MENÚ LATERAL */

        .report-sidebar {
            background: var(--vh-dark);
            color: white;
            padding: 27px 17px;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
        }

        .report-brand {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
            color: white;
        }

        .report-brand span {
            color: var(--vh-green);
        }

        .report-caption {
            font-size: 10px;
            letter-spacing: 1.3px;
            font-weight: 800;
            color: #b6cfc2;
            margin: 8px 0 30px;
        }

        .report-menu-heading {
            color: #9bb8aa;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            margin: 25px 12px 10px;
        }

        .report-sidebar nav a {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 12px 14px;
            color: #e4f0e9;
            font-size: 13px;
            font-weight: 600;
            border-radius: 11px;
            margin-bottom: 5px;
            transition: background .2s;
        }

        .report-sidebar nav a i {
            width: 20px;
            font-size: 17px;
        }

        .report-sidebar nav a:hover,
        .report-sidebar nav a.active {
            color: white;
            background: rgba(140,198,63,.18);
        }

        .report-sidebar nav a.active {
            box-shadow: inset 3px 0 var(--vh-green);
        }

        .report-sidebar hr {
            border-color: rgba(255,255,255,.18);
            margin: 25px 0;
        }

        .report-mobile-bar {
            display: none;
        }

        /* CONTENIDO PRINCIPAL */

        .report-main {
            min-width: 0;
            padding: 32px;
        }

        .report-heading {
            color: var(--vh-dark);
            font-size: clamp(24px,3vw,31px);
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .report-section-title {
            color: var(--vh-dark);
            font-size: clamp(18px,2vw,22px);
            font-weight: 800;
            margin-bottom: 7px;
        }

        .report-muted {
            color: var(--vh-muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* HERO */

        .report-hero {
            background: linear-gradient(
                115deg,
                #0d3b36,
                #1d5d4a 70%,
                #367b50
            );
            color: white;
            border-radius: 21px;
            padding: 32px;
            position: relative;
            overflow: hidden;
        }

        .report-hero::after {
            content: "";
            position: absolute;
            right: -80px;
            top: -110px;
            width: 280px;
            height: 280px;
            border: 40px solid rgba(140,198,63,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .report-hero-label {
            font-size: 10px;
            letter-spacing: 1.4px;
            font-weight: 800;
            color: #d0eda9;
        }

        .report-hero h2 {
            font-size: clamp(23px,3vw,29px);
            font-weight: 800;
            margin: 12px 0;
            position: relative;
            z-index: 1;
        }

        .report-hero p {
            color: #dcece3;
            font-size: 13px;
            line-height: 1.8;
            max-width: 670px;
            position: relative;
            z-index: 1;
        }

        /* BOTONES */

        .report-btn-primary,
        .report-btn-outline {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 11px 15px;
            font-size: 12px;
            font-weight: 800;
            border-radius: 10px;
            transition: background .2s;
            text-decoration: none;
        }

        .report-btn-primary {
            background: var(--vh-green);
            color: #243b19;
            border: 1px solid var(--vh-green);
        }

        .report-btn-primary:hover {
            background: #a2d858;
            color: #243b19;
        }

        .report-btn-outline {
            background: white;
            color: #3b7338;
            border: 1px solid #bbd7ae;
        }

        .report-btn-outline:hover {
            background: #f0f8e8;
            color: #28572c;
        }

        /* TARJETAS */

        .report-card,
        .report-stat {
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(13,59,54,.045);
        }

        .report-card {
            padding: 24px;
            min-width: 0;
        }

        .report-stat {
            padding: 20px;
            height: 100%;
            transition: transform .2s;
        }

        .report-stat:hover {
            transform: translateY(-3px);
        }

        .report-stat-label {
            color: var(--vh-muted);
            font-size: 11px;
            font-weight: 700;
            line-height: 1.6;
        }

        .report-stat-icon {
            display: grid;
            place-items: center;
            width: 41px;
            height: 41px;
            flex-shrink: 0;
            border-radius: 12px;
            color: #5c8935;
            background: #edf7e5;
            font-size: 18px;
        }

        .report-stat-number {
            font-size: clamp(25px,2.6vw,32px);
            font-weight: 800;
            color: var(--vh-dark);
            margin: 13px 0 7px;
            overflow-wrap: anywhere;
        }

        /* GRÁFICOS */

        .report-chart {
            position: relative;
            height: 300px;
            margin-top: 20px;
        }

        .report-chart.donut {
            height: 270px;
        }

        .report-chart-message {
            font-size: 12px;
            color: var(--vh-muted);
            padding: 14px;
            border-radius: 11px;
            background: #f5f9f3;
            border: 1px dashed #d8e6d4;
            text-align: center;
            margin-top: 14px;
        }

        .report-chart-legend {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        .report-legend-item {
            font-size: 11px;
            color: var(--vh-muted);
        }

        .report-legend-dot {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            margin-right: 5px;
        }

        /* TABLAS */

        .report-table {
            min-width: 830px;
            margin-bottom: 0;
        }

        .report-table thead th {
            background: #eef6ea;
            font-size: 11px;
            font-weight: 800;
            color: #466751;
            padding: 14px;
            white-space: nowrap;
            border-bottom: none;
        }

        .report-table tbody td {
            color: #52665b;
            font-size: 12px;
            padding: 14px;
            vertical-align: middle;
            border-color: #edf1ec;
        }

        .report-table tbody tr:hover {
            background: #fafff7;
        }

        .report-table a {
            color: #28623e;
            font-weight: 800;
        }

        .report-table a:hover {
            color: #598b33;
        }

        .report-badge {
            font-size: 10px;
            font-weight: 800;
            border-radius: 20px;
            padding: 7px 10px;
            display: inline-block;
        }

        .report-badge.green {
            background: #e9f6de;
            color: #44722c;
        }

        .report-badge.gray {
            background: #eef0ef;
            color: #64716a;
        }

        .report-search {
            padding: 11px 13px;
            border: 1px solid #dce8d9;
            border-radius: 11px;
            font-size: 12px;
            width: 100%;
            max-width: 340px;
        }

        .report-search:focus {
            outline: none;
            border-color: var(--vh-green);
            box-shadow: 0 0 0 3px rgba(140,198,63,.13);
        }

        /* EXPORTACIONES */

        .report-export {
            background: #f3f9ef;
            border: 1px solid #e0ecd7;
            border-radius: 15px;
            padding: 19px;
            height: 100%;
        }

        .report-export h3 {
            font-weight: 800;
            color: var(--vh-dark);
            font-size: 15px;
        }

        .report-export p {
            color: #657d6a;
            font-size: 12px;
            line-height: 1.8;
        }

        .report-export-icon {
            color: #5b9038;
            font-size: 25px;
            margin-bottom: 12px;
        }

        /* EXPLICACIÓN */

        .report-info {
            border: 1px solid #dcebd5;
            background: #f2f8ed;
            padding: 22px;
            border-radius: 15px;
        }

        .report-info h3 {
            font-size: 15px;
            font-weight: 800;
            color: #315b39;
        }

        .report-info p {
            font-size: 12px;
            color: #57715d;
            line-height: 1.85;
        }

        /* RESPONSIVO */

        @media(max-width:991.98px) {
            .report-layout {
                grid-template-columns: 1fr;
            }

            .report-mobile-bar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                position: sticky;
                top: 0;
                z-index: 1050;
                padding: 13px 17px;
                background: var(--vh-dark);
                color: white;
            }

            .report-sidebar {
                display: none;
                position: fixed;
                left: 0;
                top: 0;
                height: 100dvh;
                width: min(300px,85vw);
                z-index: 1100;
                box-shadow: 10px 0 40px rgba(0,0,0,.2);
            }

            .report-sidebar.open {
                display: block;
            }

            .report-main {
                padding: 23px 17px;
            }
        }

        @media(max-width:575.98px) {
            .report-main {
                padding: 17px 11px;
            }

            .report-hero {
                padding: 25px 20px;
            }

            .report-card {
                padding: 17px;
            }

            .report-stat {
                padding: 15px;
            }

            .report-stat-number {
                font-size: 25px;
            }

            .report-stat-icon {
                width: 35px;
                height: 35px;
                font-size: 16px;
            }

            .report-chart,
            .report-chart.donut {
                height: 255px;
            }

            .report-search {
                max-width: 100%;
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
    
/* VOLUNTHUB-PANELES-RESPONSIVE-2026 */
.report-layout,
.report-main,
.report-main > *,
.report-card,
.report-stat {
    min-width: 0;
}

.report-main .table-responsive {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.report-main .report-table {
    min-width: 640px;
}

.report-chart canvas {
    max-width: 100%;
}

@media(max-width:991.98px) {
    .report-layout {
        grid-template-columns: minmax(0,1fr);
    }

    .report-main {
        width: 100%;
        min-width: 0;
        margin-left: 0;
    }

    .report-heading {
        flex-wrap: wrap;
        gap: 12px;
    }
}

@media(max-width:575.98px) {
    .report-main {
        padding: 17px 12px;
    }

    .report-card,
    .report-stat,
    .report-export {
        max-width: 100%;
    }

    .report-btn-primary,
    .report-btn-outline {
        max-width: 100%;
        white-space: normal;
        text-align: center;
    }
}
/* FIN-VOLUNTHUB-PANELES-RESPONSIVE-2026 */
</style>
<link rel="stylesheet" href="{{ asset('css/vh-confirm-global.css') }}?v=1">
</head>

<body class="vh-app">

@php
    /*
    |--------------------------------------------------------------------------
    | DATOS PARA TARJETAS
    |--------------------------------------------------------------------------
    |
    | Se conservan todos los indicadores que
    | proporciona ReporteController.
    |
    */

    $tarjetas = [
        [
            'titulo' => 'Voluntarios registrados',
            'valor' => $estadisticas['voluntarios'] ?? 0,
            'icono' => 'bi-people',
            'detalle' => 'Usuarios voluntarios'
        ],
        [
            'titulo' => 'Organizaciones registradas',
            'valor' => $estadisticas['organizaciones'] ?? 0,
            'icono' => 'bi-building',
            'detalle' => 'Total de organizaciones'
        ],
        [
            'titulo' => 'Organizaciones aprobadas',
            'valor' => $estadisticas['organizaciones_aprobadas'] ?? 0,
            'icono' => 'bi-building-check',
            'detalle' => 'Organizaciones autorizadas'
        ],
        [
            'titulo' => 'Oportunidades publicadas',
            'valor' => $estadisticas['oportunidades'] ?? 0,
            'icono' => 'bi-megaphone',
            'detalle' => 'Convocatorias registradas'
        ],
        [
            'titulo' => 'Categorías',
            'valor' => $estadisticas['categorias'] ?? 0,
            'icono' => 'bi-tags',
            'detalle' => 'Categorías disponibles'
        ],
        [
            'titulo' => 'Postulaciones',
            'valor' => $estadisticas['postulaciones'] ?? 0,
            'icono' => 'bi-clipboard-check',
            'detalle' => 'Solicitudes registradas'
        ],
        [
            'titulo' => 'Postulaciones pendientes',
            'valor' => $estadisticas['pendientes'] ?? 0,
            'icono' => 'bi-hourglass-split',
            'detalle' => 'Esperando decisión'
        ],
        [
            'titulo' => 'Postulaciones aceptadas',
            'valor' => $estadisticas['aceptadas'] ?? 0,
            'icono' => 'bi-check-circle',
            'detalle' => 'Solicitudes aprobadas'
        ],
        [
            'titulo' => 'Postulaciones rechazadas',
            'valor' => $estadisticas['rechazadas'] ?? 0,
            'icono' => 'bi-x-circle',
            'detalle' => 'Solicitudes no aceptadas'
        ],
        [
            'titulo' => 'Participaciones verificadas',
            'valor' => $estadisticas['participaciones'] ?? 0,
            'icono' => 'bi-person-check',
            'detalle' => 'Asistencias validadas'
        ],
        [
            'titulo' => 'Voluntarios participantes',
            'valor' => $estadisticas['voluntarios_participantes'] ?? 0,
            'icono' => 'bi-people-fill',
            'detalle' => 'Personas sin duplicar'
        ],
        [
            'titulo' => 'Horas verificadas',
            'valor' => $estadisticas['horas'] ?? 0,
            'icono' => 'bi-clock-history',
            'detalle' => 'Horas de participación'
        ],
        [
            'titulo' => 'Certificados emitidos',
            'valor' => $estadisticas['certificados'] ?? 0,
            'icono' => 'bi-award',
            'detalle' => 'Certificados digitales'
        ],
    ];

    /*
     * Suma de estados conocidos.
     */
    $estadosConocidos =
        (int) ($estadisticas['pendientes'] ?? 0)
        + (int) ($estadisticas['aceptadas'] ?? 0)
        + (int) ($estadisticas['rechazadas'] ?? 0);

    /*
     * Si existen estados adicionales,
     * los representamos como "Otros".
     */
    $otrosEstados = max(
        0,
        (int) ($estadisticas['postulaciones'] ?? 0)
        - $estadosConocidos
    );
@endphp

<!-- BARRA MÓVIL -->

<div class="report-mobile-bar">

    <strong>VoluntHub</strong>

    <button
        type="button"
        id="abrirMenuReportes"
        class="btn btn-sm btn-outline-light"
        aria-controls="menuReportes"
        aria-expanded="false">

        <i class="bi bi-list"></i>
        Menú

    </button>

</div>

<div class="report-layout">

    <!-- SIDEBAR -->

    <aside class="report-sidebar"
           id="menuReportes">

        <div class="d-flex justify-content-between align-items-center">

            <a href="{{ route('home') }}"
               class="report-brand">

                Volunt<span>Hub</span>

            </a>

            <button
                type="button"
                id="cerrarMenuReportes"
                class="btn btn-sm btn-outline-light d-lg-none"
                aria-label="Cerrar menú">

                <i class="bi bi-x-lg"></i>

            </button>

        </div>

        <p class="report-caption">

            ADMINISTRACIÓN · REPORTES

        </p>

        <nav aria-label="Navegación administrativa">

            <p class="report-menu-heading">
                PRINCIPAL
            </p>

            <a href="{{ route('admin.index') }}">

                <i class="bi bi-grid"></i>
                Mi dashboard

            </a>

            <a href="{{ route('admin.reportes') }}"
               class="active"
               aria-current="page">

                <i class="bi bi-file-earmark-bar-graph"></i>
                Centro de reportes

            </a>

            <a href="#indicadores">

                <i class="bi bi-bar-chart"></i>
                Indicadores

            </a>

            <a href="#evolucion">

                <i class="bi bi-graph-up"></i>
                Evolución

            </a>

            <a href="#exportaciones">

                <i class="bi bi-download"></i>
                Exportaciones

            </a>

            <a href="#impacto-oportunidades">

                <i class="bi bi-table"></i>
                Impacto por oportunidad

            </a>

            <p class="report-menu-heading">
                EXPLORAR
            </p>

            <a href="{{ route('impacto.index') }}">

                <i class="bi bi-globe-americas"></i>
                Impacto social

            </a>

            <a href="{{ route('calendario.index') }}">

                <i class="bi bi-calendar3"></i>
                Calendario

            </a>

            <a href="{{ route('mapa.index') }}">

                <i class="bi bi-geo-alt"></i>
                Ubicaciones

            </a>

            <a href="{{ route('home') }}">

                <i class="bi bi-house"></i>
                Página principal

            </a>

        </nav>

        <hr>

        <form
            action="{{ route('logout') }}"
            method="POST">

            @csrf

            <button
                type="submit"
                class="btn btn-light w-100 fw-semibold">

                <i class="bi bi-box-arrow-right me-2"></i>

                Cerrar sesión

            </button>

        </form>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->

    <main class="report-main">

        <!-- TÍTULO -->

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>

                <h1 class="report-heading mb-1">

                    Centro de reportes

                </h1>

                <p class="report-muted mb-0">

                    Consulta indicadores, analiza tendencias
                    y exporta información de VoluntHub.

                </p>

            </div>

            <a href="{{ route('admin.index') }}"
               class="report-btn-outline">

                <i class="bi bi-arrow-left"></i>
                Volver al dashboard

            </a>

        </div>

        <!-- HERO -->

        <section class="report-hero mb-4">

            <div class="report-hero-label">

                <i class="bi bi-bar-chart-line me-1"></i>

                ANALÍTICA ADMINISTRATIVA

            </div>

            <h2>

                Información para tomar mejores decisiones.

            </h2>

            <p class="mb-4">

                Supervisa el crecimiento de la plataforma,
                analiza postulaciones, consulta el impacto
                del voluntariado y descarga reportes
                para la gestión administrativa.

            </p>

            <a
                href="#exportaciones"
                class="report-btn-primary">

                <i class="bi bi-file-earmark-arrow-down"></i>

                Descargar reportes

            </a>

        </section>

        <!-- INDICADORES -->

        <section id="indicadores" class="mb-5">

            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

                <div>

                    <h2 class="report-section-title">

                        Indicadores generales

                    </h2>

                    <p class="report-muted mb-0">

                        Resumen acumulado de los registros
                        de la plataforma.

                    </p>

                </div>

                <span class="badge bg-white text-success border px-3 py-2 rounded-pill">

                    <i class="bi bi-database-check me-1"></i>

                    Datos del sistema

                </span>

            </div>

            <div class="row g-3">

                @foreach($tarjetas as $tarjeta)

                    <div class="col-6 col-xl-3">

                        <article class="report-stat">

                            <div class="d-flex justify-content-between align-items-start gap-2">

                                <span class="report-stat-label">

                                    {{ $tarjeta['titulo'] }}

                                </span>

                                <span class="report-stat-icon">

                                    <i class="bi {{ $tarjeta['icono'] }}"></i>

                                </span>

                            </div>

                            <div class="report-stat-number">

                                {{ number_format(
                                    (float) $tarjeta['valor'],
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                            <p class="report-muted mb-0">

                                {{ $tarjeta['detalle'] }}

                            </p>

                        </article>

                    </div>

                @endforeach

            </div>

        </section>

        <!-- GRÁFICOS -->

        <section id="evolucion" class="mb-5">

            <div class="mb-4">

                <h2 class="report-section-title">

                    Evolución de la plataforma

                </h2>

                <p class="report-muted mb-0">

                    Nuevas postulaciones y oportunidades
                    registradas durante los últimos seis meses.

                </p>

            </div>

            <div class="row g-4">

                <!-- CRECIMIENTO MENSUAL -->

                <div class="col-xl-7">

                    <div class="report-card h-100">

                        <h3 class="fs-6 fw-bold mb-2">

                            <i class="bi bi-graph-up-arrow me-2"></i>

                            Crecimiento mensual

                        </h3>

                        <p class="report-muted mb-0">

                            Compara la cantidad de postulaciones
                            y oportunidades registradas cada mes.

                        </p>

                        <div class="report-chart">

                            <canvas
                                id="graficoCrecimiento"
                                role="img"
                                aria-label="Gráfico de líneas de postulaciones y oportunidades por mes">

                            </canvas>

                        </div>

                        <div
                            id="mensajeCrecimiento"
                            class="report-chart-message d-none">

                            Todavía no hay registros de crecimiento
                            durante este período.

                        </div>

                        <div class="report-chart-legend">

                            <span class="report-legend-item">

                                <span
                                    class="report-legend-dot"
                                    style="background:#8cc63f;">
                                </span>

                                Postulaciones

                            </span>

                            <span class="report-legend-item">

                                <span
                                    class="report-legend-dot"
                                    style="background:#0d3b36;">
                                </span>

                                Oportunidades

                            </span>

                        </div>

                    </div>

                </div>

                <!-- ESTADOS DE POSTULACIONES -->

                <div class="col-xl-5">

                    <div class="report-card h-100">

                        <h3 class="fs-6 fw-bold mb-2">

                            <i class="bi bi-pie-chart me-2"></i>

                            Estados de las postulaciones

                        </h3>

                        <p class="report-muted mb-0">

                            Distribución acumulada de las
                            decisiones registradas.

                        </p>

                        <div class="report-chart donut">

                            <canvas
                                id="graficoEstados"
                                role="img"
                                aria-label="Gráfico circular de estados de postulaciones">

                            </canvas>

                        </div>

                        <div
                            id="mensajeEstados"
                            class="report-chart-message d-none">

                            Aún no hay postulaciones registradas.

                        </div>

                        <div class="report-chart-legend">

                            <span class="report-legend-item">

                                <span class="report-legend-dot"
                                      style="background:#e8b34d;"></span>

                                Pendientes

                            </span>

                            <span class="report-legend-item">

                                <span class="report-legend-dot"
                                      style="background:#8cc63f;"></span>

                                Aceptadas

                            </span>

                            <span class="report-legend-item">

                                <span class="report-legend-dot"
                                      style="background:#df7777;"></span>

                                Rechazadas

                            </span>

                            @if($otrosEstados > 0)

                                <span class="report-legend-item">

                                    <span class="report-legend-dot"
                                          style="background:#9ba9a1;"></span>

                                    Otros

                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- EVOLUCIÓN TABULADA -->

        <section class="report-card mb-5">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

                <div>

                    <h2 class="report-section-title">

                        Resumen mensual

                    </h2>

                    <p class="report-muted mb-0">

                        Datos numéricos que respaldan
                        el gráfico de evolución.

                    </p>

                </div>

                <span class="badge bg-light text-success border">

                    Últimos 6 meses

                </span>

            </div>

            <div class="table-responsive">

                <table class="table report-table table-hover">

                    <thead>

                        <tr>

                            <th>Mes</th>

                            <th>Postulaciones registradas</th>

                            <th>Oportunidades publicadas</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($meses as $mes)

                            <tr>

                                <td class="fw-semibold">

                                    {{ $mes['nombre'] }}

                                </td>

                                <td>

                                    {{ number_format(
                                        (int) $mes['postulaciones']
                                    ) }}

                                </td>

                                <td>

                                    {{ number_format(
                                        (int) $mes['oportunidades']
                                    ) }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3"
                                    class="text-center text-muted py-4">

                                    No hay información mensual.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <!-- EXPORTACIONES -->

        <section id="exportaciones" class="mb-5">

            <div class="mb-4">

                <h2 class="report-section-title">

                    Descargar reportes

                </h2>

                <p class="report-muted mb-0">

                    Exporta información en formato CSV
                    para utilizarla en Excel u otras
                    herramientas de análisis.

                </p>

            </div>

            <div class="row g-3">

                <div class="col-lg-6">

                    <article class="report-export">

                        <div class="report-export-icon">

                            <i class="bi bi-file-earmark-spreadsheet"></i>

                        </div>

                        <h3>

                            Resumen general de VoluntHub

                        </h3>

                        <p>

                            Incluye usuarios, organizaciones,
                            oportunidades, estados de postulaciones,
                            participaciones verificadas,
                            horas y certificados digitales.

                        </p>

                        <a
                            href="{{ route('admin.reportes.resumen') }}"
                            class="report-btn-primary">

                            <i class="bi bi-download"></i>

                            Descargar resumen CSV

                        </a>

                    </article>

                </div>

                <div class="col-lg-6">

                    <article class="report-export">

                        <div class="report-export-icon">

                            <i class="bi bi-file-earmark-bar-graph"></i>

                        </div>

                        <h3>

                            Reporte de oportunidades

                        </h3>

                        <p>

                            Exporta las convocatorias con
                            categoría, ubicación, cupos,
                            estados de postulaciones,
                            participantes verificados
                            y horas registradas.

                        </p>

                        <a
                            href="{{ route('admin.reportes.oportunidades') }}"
                            class="report-btn-outline">

                            <i class="bi bi-download"></i>

                            Exportar oportunidades CSV

                        </a>

                    </article>

                </div>

            </div>

            <p class="report-muted mt-3 mb-0">

                <i class="bi bi-info-circle me-1"></i>

                Los archivos CSV incluyen los registros
                disponibles al momento de solicitar la descarga.
                No se modifican los datos del sistema.

            </p>

        </section>

        <!-- IMPACTO POR OPORTUNIDAD -->

        <section id="impacto-oportunidades"
                 class="report-card mb-4">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

                <div>

                    <h2 class="report-section-title">

                        Impacto por oportunidad

                    </h2>

                    <p class="report-muted mb-0">

                        Participación, postulaciones
                        y horas verificadas por actividad.

                    </p>

                </div>

                <div class="w-100 w-lg-auto">

                    <label
                        for="buscarReporte"
                        class="visually-hidden">

                        Buscar en la página actual

                    </label>

                    <input
                        type="search"
                        id="buscarReporte"
                        class="report-search"
                        placeholder="Buscar en esta página...">

                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-hover report-table"
                       id="tablaReporte">

                    <thead>

                        <tr>

                            <th>Actividad</th>

                            <th>Categoría</th>

                            <th>Estado</th>

                            <th>Postulaciones</th>

                            <th>Aceptadas</th>

                            <th>Pendientes</th>

                            <th>Participantes verificados</th>

                            <th>Horas</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($oportunidades as $oportunidad)

                            <tr class="fila-reporte">

                                <td>

                                    <a
                                        href="{{ route(
                                            'oportunidades.show',
                                            $oportunidad->getKey()
                                        ) }}">

                                        {{ $oportunidad->titulo }}

                                    </a>

                                </td>

                                <td>

                                    {{ $oportunidad->categoria?->nombre ?? 'General' }}

                                </td>

                                <td>

                                    @if($oportunidad->estado === 'disponible')

                                        <span class="report-badge green">

                                            <i class="bi bi-check-circle me-1"></i>

                                            Disponible

                                        </span>

                                    @else

                                        <span class="report-badge gray">

                                            <i class="bi bi-lock me-1"></i>

                                            {{ ucfirst($oportunidad->estado) }}

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    {{ number_format(
                                        (int) (
                                            $oportunidad->postulaciones_total ?? 0
                                        )
                                    ) }}

                                </td>

                                <td>

                                    {{ number_format(
                                        (int) ($oportunidad->aceptadas ?? 0)
                                    ) }}

                                </td>

                                <td>

                                    {{ number_format(
                                        (int) ($oportunidad->pendientes ?? 0)
                                    ) }}

                                </td>

                                <td>

                                    <span class="report-badge green">

                                        {{ number_format(
                                            (int) (
                                                $oportunidad
                                                    ->participantes_verificados
                                                ?? 0
                                            )
                                        ) }}

                                    </span>

                                </td>

                                <td class="fw-bold">

                                    {{ number_format(
                                        (float) (
                                            $oportunidad->horas_verificadas
                                            ?? 0
                                        ),
                                        1,
                                        ',',
                                        '.'
                                    ) }} h

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="8"
                                    class="text-center text-muted py-5">

                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                                    No existen oportunidades
                                    para mostrar.

                                </td>

                            </tr>

                        @endforelse

                        <tr id="sinResultadosReporte"
                            class="d-none">

                            <td colspan="8"
                                class="text-center text-muted py-4">

                                No se encontraron coincidencias
                                en esta página.

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

                <p class="report-muted mb-0">

                    Mostrando {{ $oportunidades->count() }}
                    de {{ $oportunidades->total() }}
                    oportunidades.

                </p>

                <div>

                    {{ $oportunidades->links('pagination::bootstrap-5') }}

                </div>

            </div>

            <p class="report-muted mb-0 mt-3">

                <i class="bi bi-info-circle me-1"></i>

                El buscador filtra únicamente la página actual.
                Para localizar oportunidades de otras páginas,
                utiliza la paginación o exporta el reporte completo.

            </p>

        </section>

        <!-- NOTA METODOLÓGICA -->

        <section class="report-info mb-4">

            <h3>

                <i class="bi bi-shield-check me-2"></i>

                ¿Cómo se calculan los reportes?

            </h3>

            <p class="mb-2">

                Los indicadores se obtienen de los registros
                almacenados en VoluntHub. Una participación
                se considera verificada cuando la postulación
                está aceptada, la organización confirmó
                la asistencia y existen horas validadas
                mayores que cero.

            </p>

            <p class="mb-0">

                El gráfico mensual representa las nuevas
                postulaciones y oportunidades según su fecha
                de registro. El gráfico de estados muestra
                la distribución acumulada de las postulaciones,
                mientras que la tabla permite consultar
                los indicadores de cada oportunidad.

            </p>

        </section>

        <!-- FOOTER -->

        <footer class="text-center text-muted small py-4">

            VoluntHub — Centro de Reportes Administrativos

        </footer>

    </main>

</div>

<!-- CHART.JS -->
<script
    src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js">
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | 1. DATOS DEL CONTROLADOR
    |--------------------------------------------------------------------------
    |
    | Utilizamos las variables reales enviadas
    | desde ReporteController.
    |
    */

    @php
    $vhMesesNombres = collect($meses)
        ->pluck('nombre')->values()->all();

    $vhPostulacionesMensuales = collect($meses)
        ->pluck('postulaciones')->values()->all();

    $vhOportunidadesMensuales = collect($meses)
        ->pluck('oportunidades')->values()->all();

    $vhEstados = [
        (int) ($estadisticas['pendientes'] ?? 0),
        (int) ($estadisticas['aceptadas'] ?? 0),
        (int) ($estadisticas['rechazadas'] ?? 0),
        (int) $otrosEstados
    ];
@endphp

    const meses = @json($vhMesesNombres);

    const postulacionesMensuales = @json($vhPostulacionesMensuales);

    const oportunidadesMensuales = @json($vhOportunidadesMensuales);

    const estados = @json($vhEstados);

    /*
    |--------------------------------------------------------------------------
    | 2. ESTILOS DE GRÁFICOS
    |--------------------------------------------------------------------------
    */

    const verde = '#8cc63f';

    const oscuro = '#0d3b36';

    const coloresEstados = [
        '#e8b34d',
        '#8cc63f',
        '#df7777',
        '#9ba9a1'
    ];

    if (typeof Chart !== 'undefined') {

        Chart.defaults.font.family = 'Plus Jakarta Sans';

        Chart.defaults.color = '#718178';

        /*
        |--------------------------------------------------------------------------
        | 3. GRÁFICO DE EVOLUCIÓN
        |--------------------------------------------------------------------------
        */

        const canvasCrecimiento = document.getElementById(
            'graficoCrecimiento'
        );

        if (canvasCrecimiento) {

            new Chart(canvasCrecimiento, {

                type: 'line',

                data: {
                    labels: meses,

                    datasets: [
                        {
                            label: 'Postulaciones',

                            data: postulacionesMensuales,

                            borderColor: verde,

                            backgroundColor: 'rgba(140,198,63,.14)',

                            borderWidth: 3,

                            tension: .3,

                            fill: true,

                            pointRadius: 4,

                            pointBackgroundColor: verde
                        },
                        {
                            label: 'Oportunidades',

                            data: oportunidadesMensuales,

                            borderColor: oscuro,

                            backgroundColor: 'rgba(13,59,54,.08)',

                            borderWidth: 3,

                            tension: .3,

                            fill: false,

                            pointRadius: 4,

                            pointBackgroundColor: oscuro
                        }
                    ]
                },

                options: {
                    responsive: true,

                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            backgroundColor: oscuro,
                            padding: 12
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,

                            ticks: {
                                precision: 0
                            },

                            grid: {
                                color: '#edf2ea'
                            }
                        },

                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

        }

        /*
        |--------------------------------------------------------------------------
        | 4. GRÁFICO DE ESTADOS
        |--------------------------------------------------------------------------
        */

        const canvasEstados = document.getElementById(
            'graficoEstados'
        );

        if (canvasEstados) {

            new Chart(canvasEstados, {

                type: 'doughnut',

                data: {
                    labels: [
                        'Pendientes',
                        'Aceptadas',
                        'Rechazadas',
                        'Otros'
                    ],

                    datasets: [
                        {
                            data: estados,

                            backgroundColor: coloresEstados,

                            borderWidth: 4,

                            borderColor: '#ffffff',

                            hoverOffset: 6
                        }
                    ]
                },

                options: {
                    responsive: true,

                    maintainAspectRatio: false,

                    cutout: '67%',

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            backgroundColor: oscuro,
                            padding: 12
                        }
                    }
                }
            });

        }
    }

    /*
    |--------------------------------------------------------------------------
    | 5. MENSAJES CUANDO NO HAY DATOS
    |--------------------------------------------------------------------------
    */

    function tieneValores(arreglo) {

        return arreglo.some(function (valor) {

            return Number(valor) > 0;

        });
    }

    const mensajeCrecimiento = document.getElementById(
        'mensajeCrecimiento'
    );

    if (mensajeCrecimiento) {

        const hayDatos =
            tieneValores(postulacionesMensuales)
            || tieneValores(oportunidadesMensuales);

        mensajeCrecimiento.classList.toggle(
            'd-none',
            hayDatos
        );
    }

    const mensajeEstados = document.getElementById(
        'mensajeEstados'
    );

    if (mensajeEstados) {

        mensajeEstados.classList.toggle(
            'd-none',
            tieneValores(estados)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 6. BUSCADOR DE OPORTUNIDADES
    |--------------------------------------------------------------------------
    |
    | Filtra únicamente las filas de la página
    | actual del paginador.
    |
    */

    const buscador = document.getElementById(
        'buscarReporte'
    );

    const filas = document.querySelectorAll(
        '.fila-reporte'
    );

    const sinResultados = document.getElementById(
        'sinResultadosReporte'
    );

    if (buscador) {

        buscador.addEventListener('input', function () {

            const termino = buscador.value
                .toLocaleLowerCase('es')
                .trim();

            let visibles = 0;

            filas.forEach(function (fila) {

                const coincide = fila.textContent
                    .toLocaleLowerCase('es')
                    .includes(termino);

                fila.classList.toggle(
                    'd-none',
                    !coincide
                );

                if (coincide) {
                    visibles++;
                }

            });

            if (sinResultados) {

                sinResultados.classList.toggle(
                    'd-none',
                    visibles > 0 || filas.length === 0
                );

            }

        });
    }

    /*
    |--------------------------------------------------------------------------
    | 7. MENÚ RESPONSIVO
    |--------------------------------------------------------------------------
    */

    const sidebar = document.getElementById(
        'menuReportes'
    );

    const abrir = document.getElementById(
        'abrirMenuReportes'
    );

    const cerrar = document.getElementById(
        'cerrarMenuReportes'
    );

    function cerrarSidebar() {

        if (!sidebar || !abrir) {
            return;
        }

        sidebar.classList.remove('open');

        abrir.setAttribute(
            'aria-expanded',
            'false'
        );
    }

    if (sidebar && abrir && cerrar) {

        abrir.addEventListener('click', function () {

            const abierto = sidebar.classList.toggle(
                'open'
            );

            abrir.setAttribute(
                'aria-expanded',
                String(abierto)
            );
        });

        cerrar.addEventListener(
            'click',
            cerrarSidebar
        );

        sidebar.querySelectorAll('nav a')
            .forEach(function (enlace) {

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
    }

});
</script>

<script defer src="{{ asset('js/vh-confirm-global.js') }}?v=1"></script>
</body>
</html>
