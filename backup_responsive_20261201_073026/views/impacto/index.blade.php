
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Impacto Social | VoluntHub</title>

    <!-- BOOTSTRAP -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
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
            --vh-primary-dark: #6eaa2e;
            --vh-dark: #0d3b36;
            --vh-dark-light: #1c5c4d;
            --vh-background: #f7faf6;
            --vh-white: #ffffff;
            --vh-text: #243a34;
            --vh-muted: #718178;
            --vh-border: #e3ebe3;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--vh-background);
            color: var(--vh-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        a {
            text-decoration: none;
        }

        /* NAVEGACIÓN */

        .vh-navbar {
            background: var(--vh-dark);
            padding: 15px 0;
            position: relative;
            z-index: 10;
        }

        .vh-brand {
            color: white;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .vh-brand span {
            color: var(--vh-primary);
        }

        .vh-brand:hover {
            color: white;
        }

        .vh-navbar .nav-link {
            color: #d8e9df;
            font-weight: 600;
            font-size: 13px;
            padding: 9px 13px;
            border-radius: 9px;
        }

        .vh-navbar .nav-link:hover,
        .vh-navbar .nav-link.active {
            background: rgba(255,255,255,.09);
            color: white;
        }

        .vh-menu-button {
            border: 1px solid rgba(255,255,255,.35);
            background: transparent;
            border-radius: 10px;
            padding: 8px 11px;
            color: white;
        }

        /* CONTENEDOR */

        .vh-container {
            max-width: 1380px;
            margin: 0 auto;
            padding: 30px 20px 50px;
        }

        /* HERO */

        .vh-hero {
            background: linear-gradient(
                115deg,
                #0d3b36 0%,
                #175547 62%,
                #32774b 100%
            );
            color: white;
            border-radius: 22px;
            padding: 43px;
            position: relative;
            overflow: hidden;
        }

        .vh-hero::after {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            border: 48px solid rgba(140,198,63,.11);
            border-radius: 50%;
            right: -95px;
            top: -145px;
            pointer-events: none;
        }

        .vh-eyebrow {
            color: #d4f3ad;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .vh-hero h1 {
            font-weight: 800;
            font-size: clamp(28px, 4vw, 41px);
            letter-spacing: -1.4px;
            margin: 15px 0;
            position: relative;
            z-index: 1;
        }

        .vh-hero p {
            color: #dcece2;
            font-size: 14px;
            line-height: 1.9;
            max-width: 760px;
            position: relative;
            z-index: 1;
        }

        .vh-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
            position: relative;
            z-index: 1;
        }

        /* SECCIONES */

        .vh-section {
            margin-top: 35px;
        }

        .vh-section-title {
            color: var(--vh-dark);
            font-size: clamp(19px, 2.5vw, 24px);
            font-weight: 800;
            letter-spacing: -.5px;
            margin-bottom: 7px;
        }

        .vh-subtitle {
            font-size: 13px;
            color: var(--vh-muted);
            line-height: 1.7;
        }

        /* TARJETAS ESTADÍSTICAS */

        .vh-stat-card {
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 17px;
            padding: 21px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(13,59,54,.04);
            transition: transform .2s, box-shadow .2s;
        }

        .vh-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 11px 25px rgba(13,59,54,.08);
        }

        .vh-stat-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .vh-stat-label {
            color: #687c71;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.6;
        }

        .vh-stat-icon {
            flex-shrink: 0;
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: #edf6e6;
            color: #648e35;
            font-size: 19px;
        }

        .vh-stat-number {
            font-size: clamp(27px, 3vw, 35px);
            font-weight: 800;
            color: var(--vh-dark);
            letter-spacing: -1px;
            margin: 16px 0 8px;
            overflow-wrap: anywhere;
        }

        .vh-stat-note {
            font-size: 11px;
            color: var(--vh-muted);
            margin-bottom: 0;
        }

        /* TARJETAS GENERALES */

        .vh-card {
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(13,59,54,.04);
            height: 100%;
            min-width: 0;
        }

        .vh-card-title {
            color: var(--vh-dark);
            font-weight: 800;
            font-size: 16px;
            margin-bottom: 6px;
        }

        .vh-card-description {
            color: var(--vh-muted);
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        /* BOTONES */

        .vh-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            border-radius: 10px;
            background: var(--vh-primary);
            border: 1px solid var(--vh-primary);
            color: #223719;
            font-size: 12px;
            font-weight: 800;
            transition: background .2s;
        }

        .vh-btn-primary:hover {
            background: #a0d554;
            border-color: #a0d554;
            color: #223719;
        }

        .vh-btn-outline-light {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(255,255,255,.55);
            color: white;
            padding: 11px 17px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .vh-btn-outline-light:hover {
            background: white;
            color: var(--vh-dark);
        }

        /* FILTRO DE PERÍODO */

        .vh-period-filter {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 5px;
            padding: 5px;
            background: #eff5ec;
            border-radius: 12px;
        }

        .vh-period-button {
            border: 0;
            background: transparent;
            color: #688073;
            border-radius: 9px;
            padding: 9px 13px;
            font-size: 12px;
            font-weight: 700;
        }

        .vh-period-button.active {
            background: white;
            color: var(--vh-dark);
            box-shadow: 0 2px 7px rgba(0,0,0,.07);
        }

        .vh-period-button:focus-visible {
            outline: 2px solid var(--vh-primary-dark);
            outline-offset: 2px;
        }

        /* GRÁFICOS */

        .vh-chart-wrap {
            position: relative;
            width: 100%;
            height: 300px;
            margin-top: 25px;
        }

        .vh-chart-wrap.tall {
            height: 330px;
        }

        .vh-empty-chart {
            text-align: center;
            background: #f7faf5;
            border: 1px dashed #d9e8d4;
            border-radius: 12px;
            padding: 17px;
            color: #6b8271;
            font-size: 12px;
        }

        /* RESUMEN DE CERTIFICACIÓN */

        .vh-summary-card {
            border: 1px solid #dce9d7;
            background: #f4f9ef;
            border-radius: 16px;
            padding: 22px;
            height: 100%;
        }

        .vh-summary-card h3 {
            font-size: 13px;
            font-weight: 700;
            color: #526a51;
        }

        .vh-summary-value {
            color: #23553c;
            font-size: 31px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .vh-summary-note {
            font-size: 11px;
            color: #748574;
            line-height: 1.7;
        }

        /* TABLA */

        .vh-search {
            width: 100%;
            max-width: 330px;
            border: 1px solid #dfe9df;
            border-radius: 11px;
            padding: 11px 13px;
            font-size: 12px;
            outline: none;
        }

        .vh-search:focus {
            border-color: var(--vh-primary);
            box-shadow: 0 0 0 3px rgba(140,198,63,.12);
        }

        .vh-table {
            min-width: 780px;
            margin-bottom: 0;
        }

        .vh-table thead th {
            background: #f1f7ee;
            color: #4a6857;
            font-size: 11px;
            font-weight: 800;
            border-bottom: 0;
            padding: 15px;
            white-space: nowrap;
        }

        .vh-table tbody td {
            font-size: 12px;
            color: #52675a;
            border-color: #eef1ec;
            padding: 15px;
            vertical-align: middle;
        }

        .vh-table tbody tr:hover {
            background: #fafdf8;
        }

        .vh-table a {
            color: #26613f;
            font-weight: 800;
        }

        .vh-table a:hover {
            color: #568e2e;
        }

        .vh-badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            background: #e8f6dc;
            color: #4d8130;
            font-size: 11px;
            font-weight: 800;
        }

        .vh-category {
            color: #53745d;
            background: #edf4ea;
            padding: 6px 9px;
            border-radius: 7px;
            font-weight: 700;
            display: inline-block;
        }

        /* EXPLICACIÓN */

        .vh-info-card {
            border: 1px solid #dce9d5;
            background: #f3f8ef;
            border-radius: 17px;
            padding: 25px;
        }

        .vh-info-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: #e4f1d8;
            color: #487a37;
            border-radius: 12px;
            font-size: 20px;
            flex-shrink: 0;
        }

        .vh-info-card h3 {
            font-size: 16px;
            font-weight: 800;
            color: #294f35;
        }

        .vh-info-card p {
            color: #5a745f;
            font-size: 12px;
            line-height: 1.9;
        }

        /* FOOTER */

        .vh-footer {
            background: var(--vh-dark);
            color: #b7cfc1;
            padding: 27px 15px;
            font-size: 12px;
            text-align: center;
        }

        .vh-footer strong {
            color: white;
        }

        /* RESPONSIVE */

        @media(max-width: 991.98px) {
            .vh-hero {
                padding: 32px;
            }

            .vh-card {
                padding: 21px;
            }

            .vh-chart-wrap {
                height: 270px;
            }
        }

        @media(max-width: 575.98px) {
            .vh-container {
                padding: 18px 12px 35px;
            }

            .vh-hero {
                padding: 26px 20px;
                border-radius: 17px;
            }

            .vh-hero p {
                font-size: 12px;
            }

            .vh-stat-card {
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

            .vh-stat-label {
                font-size: 11px;
            }

            .vh-card {
                padding: 17px;
            }

            .vh-chart-wrap,
            .vh-chart-wrap.tall {
                height: 255px;
            }

            .vh-search {
                max-width: 100%;
            }

            .vh-summary-value {
                font-size: 27px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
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
    |--------------------------------------------------------------------------
    | ESTADÍSTICAS
    |--------------------------------------------------------------------------
    |
    | Todas las cantidades se reciben desde
    | ImpactoController.
    |
    */

    $tarjetas = [
        [
            'titulo' => 'Voluntarios registrados',
            'valor' => $estadisticas['voluntarios'] ?? 0,
            'icono' => 'bi-people',
            'detalle' => 'Usuarios con rol voluntario'
        ],
        [
            'titulo' => 'Organizaciones aprobadas',
            'valor' => $estadisticas['organizaciones'] ?? 0,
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
            'titulo' => 'Actividades realizadas',
            'valor' => $estadisticas['actividades_realizadas'] ?? 0,
            'icono' => 'bi-calendar-check',
            'detalle' => 'Con participación verificada'
        ],
        [
            'titulo' => 'Voluntarios participantes',
            'valor' => $estadisticas['voluntarios_participantes'] ?? 0,
            'icono' => 'bi-person-check',
            'detalle' => 'Personas con participación validada'
        ],
        [
            'titulo' => 'Participaciones verificadas',
            'valor' => $estadisticas['participaciones'] ?? 0,
            'icono' => 'bi-clipboard2-check',
            'detalle' => 'Asistencias confirmadas'
        ],
        [
            'titulo' => 'Horas de voluntariado',
            'valor' => $estadisticas['horas'] ?? 0,
            'icono' => 'bi-clock-history',
            'detalle' => 'Horas de participación verificadas'
        ],
        [
            'titulo' => 'Certificados emitidos',
            'valor' => $estadisticas['certificados'] ?? 0,
            'icono' => 'bi-patch-check',
            'detalle' => 'Certificados digitales registrados'
        ],
    ];

    $horasCertificadas = (float) (
        $estadisticas['horas_certificadas'] ?? 0
    );

    $porcentajeCertificacion = (float) (
        $estadisticas['porcentaje_certificacion'] ?? 0
    );

    $totalParticipaciones = (int) (
        $estadisticas['participaciones'] ?? 0
    );

    $totalCertificados = (int) (
        $estadisticas['certificados'] ?? 0
    );

    $pendientesCertificacion = max(
        0,
        $totalParticipaciones - $totalCertificados
    );
@endphp

<!-- NAVEGACIÓN -->

<nav class="navbar navbar-expand-lg vh-navbar">
    <div class="container-fluid px-3 px-lg-5">

        <a href="{{ route('home') }}"
           class="navbar-brand vh-brand">

            Volunt<span>Hub</span>

        </a>

        <button
            class="vh-menu-button d-lg-none"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menuPrincipal"
            aria-controls="menuPrincipal"
            aria-expanded="false"
            aria-label="Mostrar navegación">

            <i class="bi bi-list fs-4"></i>

        </button>

        <div class="collapse navbar-collapse"
             id="menuPrincipal">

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
                   class="nav-link">

                    Mapa

                </a>

                <a href="{{ route('impacto.index') }}"
                   class="nav-link active"
                   aria-current="page">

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

        <div class="vh-eyebrow">

            <i class="bi bi-globe-americas me-2"></i>

            IMPACTO SOCIAL · VOLUNTHUB

        </div>

        <h1>
            Cada acción cuenta.<br>
            Cada participación transforma.
        </h1>

        <p class="mb-0">

            Descubre el impacto social registrado en VoluntHub:
            organizaciones, voluntarios, actividades realizadas,
            horas verificadas y certificados digitales.

            Estos indicadores se calculan a partir
            de los datos registrados en la plataforma.

        </p>

        <div class="vh-hero-actions">

            <a href="#estadisticas"
               class="vh-btn-primary">

                <i class="bi bi-bar-chart-line"></i>

                Explorar estadísticas

            </a>

            <a href="{{ route('oportunidades.index') }}"
               class="vh-btn-outline-light">

                <i class="bi bi-search"></i>

                Explorar oportunidades

            </a>

        </div>

    </section>

    <!-- ESTADÍSTICAS GENERALES -->

    <section id="estadisticas" class="vh-section">

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

            <div>

                <h2 class="vh-section-title">
                    VoluntHub en cifras
                </h2>

                <p class="vh-subtitle mb-0">

                    Indicadores acumulados registrados
                    en la plataforma.

                </p>

            </div>

            <span class="badge rounded-pill border text-success bg-white px-3 py-2">

                <i class="bi bi-database-check me-1"></i>

                Datos de la plataforma

            </span>

        </div>

        <div class="row g-3">

            @foreach($tarjetas as $tarjeta)

                <div class="col-6 col-lg-3">

                    <article class="vh-stat-card">

                        <div class="vh-stat-top">

                            <span class="vh-stat-label">

                                {{ $tarjeta['titulo'] }}

                            </span>

                            <div class="vh-stat-icon">

                                <i class="bi {{ $tarjeta['icono'] }}"></i>

                            </div>

                        </div>

                        <div class="vh-stat-number">

                            {{ number_format(
                                (float) $tarjeta['valor'],
                                0,
                                ',',
                                ','
                            ) }}

                        </div>

                        <p class="vh-stat-note">

                            {{ $tarjeta['detalle'] }}

                        </p>

                    </article>

                </div>

            @endforeach

        </div>

    </section>

    <!-- CERTIFICACIÓN -->

    <section class="vh-section">

        <div class="mb-4">

            <h2 class="vh-section-title">
                Participación y certificación
            </h2>

            <p class="vh-subtitle mb-0">

                Una mirada más detallada a las
                participaciones verificadas y sus certificados.

            </p>

        </div>

        <div class="row g-3">

            <div class="col-md-4">

                <div class="vh-summary-card">

                    <h3>
                        <i class="bi bi-award me-1"></i>
                        Horas asociadas a certificados
                    </h3>

                    <div class="vh-summary-value mt-3">

                        {{ number_format(
                            $horasCertificadas,
                            1,
                            ',',
                            '.'
                        ) }} h

                    </div>

                    <p class="vh-summary-note mb-0">

                        Suma de las horas verificadas
                        correspondientes a participaciones
                        que ya tienen certificado emitido.

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="vh-summary-card">

                    <h3>
                        <i class="bi bi-percent me-1"></i>
                        Participaciones certificadas
                    </h3>

                    <div class="vh-summary-value mt-3">

                        {{ number_format(
                            $porcentajeCertificacion,
                            1,
                            ',',
                            '.'
                        ) }}%

                    </div>

                    <p class="vh-summary-note mb-0">

                        Porcentaje de participaciones
                        verificadas que cuentan con
                        un certificado digital.

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="vh-summary-card">

                    <h3>
                        <i class="bi bi-hourglass-split me-1"></i>
                        Participaciones sin certificado
                    </h3>

                    <div class="vh-summary-value mt-3">

                        {{ number_format($pendientesCertificacion) }}

                    </div>

                    <p class="vh-summary-note mb-0">

                        Participaciones verificadas
                        que todavía no tienen un
                        certificado digital emitido.

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- ANÁLISIS TEMPORAL -->

    <section class="vh-section" id="graficos">

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

            <div>

                <h2 class="vh-section-title">
                    Evolución del impacto
                </h2>

                <p class="vh-subtitle mb-0">

                    Certificados emitidos y horas asociadas,
                    agrupados según el mes de emisión.

                </p>

            </div>

            <div class="vh-period-filter"
                 role="group"
                 aria-label="Seleccionar período">

                <button
                    type="button"
                    class="vh-period-button"
                    data-meses="3"
                    aria-pressed="false">

                    3 meses

                </button>

                <button
                    type="button"
                    class="vh-period-button"
                    data-meses="6"
                    aria-pressed="false">

                    6 meses

                </button>

                <button
                    type="button"
                    class="vh-period-button active"
                    data-meses="12"
                    aria-pressed="true">

                    12 meses

                </button>

            </div>

        </div>

        <div class="row g-4">

            <!-- CERTIFICADOS POR MES -->

            <div class="col-xl-6">

                <div class="vh-card">

                    <div class="d-flex justify-content-between align-items-start gap-3">

                        <div>

                            <h3 class="vh-card-title">

                                <i class="bi bi-patch-check me-1"></i>

                                Certificados emitidos

                            </h3>

                            <p class="vh-card-description">

                                Cantidad de certificados
                                emitidos durante cada mes.

                            </p>

                        </div>

                        <div class="vh-stat-icon">

                            <i class="bi bi-bar-chart"></i>

                        </div>

                    </div>

                    <div class="vh-chart-wrap">

                        <canvas
                            id="graficoCertificados"
                            role="img"
                            aria-label="Gráfico de barras con certificados emitidos por mes">

                        </canvas>

                    </div>

                    <div class="vh-empty-chart d-none"
                         id="sinDatosCertificados">

                        No hay certificados emitidos
                        durante este período.

                    </div>

                </div>

            </div>

            <!-- HORAS POR MES -->

            <div class="col-xl-6">

                <div class="vh-card">

                    <div class="d-flex justify-content-between align-items-start gap-3">

                        <div>

                            <h3 class="vh-card-title">

                                <i class="bi bi-clock-history me-1"></i>

                                Horas asociadas a certificados

                            </h3>

                            <p class="vh-card-description">

                                Horas verificadas asociadas a
                                certificados emitidos cada mes.

                            </p>

                        </div>

                        <div class="vh-stat-icon">

                            <i class="bi bi-graph-up-arrow"></i>

                        </div>

                    </div>

                    <div class="vh-chart-wrap">

                        <canvas
                            id="graficoHoras"
                            role="img"
                            aria-label="Gráfico de línea con horas certificadas por mes">

                        </canvas>

                    </div>

                    <div class="vh-empty-chart d-none"
                         id="sinDatosHoras">

                        No hay horas asociadas a certificados
                        durante este período.

                    </div>

                </div>

            </div>

        </div>

        <p class="vh-subtitle mt-3 mb-0">

            <i class="bi bi-info-circle me-1"></i>

            Los filtros de 3, 6 y 12 meses modifican
            solamente los gráficos temporales.
            Las cifras generales y la tabla muestran
            sus registros acumulados.

        </p>

    </section>

    <!-- OPORTUNIDADES DESTACADAS -->

    <section class="vh-section">

        <div class="mb-4">

            <h2 class="vh-section-title">
                Oportunidades con mayor participación
            </h2>

            <p class="vh-subtitle mb-0">

                Las cinco convocatorias con mayor cantidad
                de participaciones verificadas.

            </p>

        </div>

        <div class="vh-card">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                <div>

                    <h3 class="vh-card-title">
                        Comparación de participación
                    </h3>

                    <p class="vh-card-description">
                        Participaciones verificadas por oportunidad.
                    </p>

                </div>

                <span class="badge bg-light text-success border px-3 py-2">

                    <i class="bi bi-trophy me-1"></i>

                    Top 5

                </span>

            </div>

            <div class="vh-chart-wrap tall">

                <canvas
                    id="graficoTopOportunidades"
                    role="img"
                    aria-label="Gráfico horizontal de las oportunidades con más participaciones verificadas">

                </canvas>

            </div>

            <div class="vh-empty-chart d-none"
                 id="sinDatosTop">

                Todavía no existen participaciones
                verificadas para comparar.

            </div>

        </div>

    </section>

    <!-- TABLA DE IMPACTO -->

    <section class="vh-section" id="tabla-impacto">

        <div class="vh-card">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

                <div>

                    <h2 class="vh-section-title mb-2">

                        Impacto por oportunidad

                    </h2>

                    <p class="vh-subtitle mb-0">

                        Asistencias y horas verificadas
                        registradas en cada convocatoria.

                    </p>

                </div>

                <div class="w-100 w-md-auto">

                    <label for="buscarOportunidad"
                           class="visually-hidden">

                        Buscar en esta página

                    </label>

                    <input
                        type="search"
                        id="buscarOportunidad"
                        class="vh-search"
                        placeholder="Buscar en esta página...">

                </div>

            </div>

            <div class="table-responsive">

                <table class="table vh-table align-middle"
                       id="tablaOportunidades">

                    <thead>

                        <tr>

                            <th>Oportunidad</th>

                            <th>Categoría</th>

                            <th>Ubicación</th>

                            <th>Participantes</th>

                            <th>Horas verificadas</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($oportunidades as $oportunidad)

                            <tr class="fila-oportunidad">

                                <td>

                                    <a href="{{ route(
                                        'oportunidades.show',
                                        $oportunidad->getKey()
                                    ) }}">

                                        {{ $oportunidad->titulo }}

                                    </a>

                                </td>

                                <td>

                                    <span class="vh-category">

                                        {{ $oportunidad->categoria?->nombre ?? 'General' }}

                                    </span>

                                </td>

                                <td>

                                    <i class="bi bi-geo-alt me-1 text-success"></i>

                                    {{ $oportunidad->ubicacion }}

                                </td>

                                <td>

                                    <span class="vh-badge">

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
                                            $oportunidad
                                                ->horas_verificadas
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

                                <td colspan="5"
                                    class="text-center text-muted py-5">

                                    <i class="bi bi-inbox fs-2 d-block mb-3"></i>

                                    Todavía no existen oportunidades
                                    registradas.

                                </td>

                            </tr>

                        @endforelse

                        <tr id="sinResultadosBusqueda"
                            class="d-none">

                            <td colspan="5"
                                class="text-center text-muted py-4">

                                No se encontraron coincidencias
                                en esta página.

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

                <p class="vh-subtitle mb-0">

                    Mostrando {{ $oportunidades->count() }}
                    de {{ $oportunidades->total() }}
                    oportunidades.

                </p>

                <div>

                    {{ $oportunidades->links('pagination::bootstrap-5') }}

                </div>

            </div>

            <p class="vh-subtitle mt-3 mb-0">

                <i class="bi bi-info-circle me-1"></i>

                El buscador filtra únicamente las filas
                de la página actual.
                Para revisar otras oportunidades,
                utiliza la paginación.

            </p>

        </div>

    </section>

    <!-- EXPLICACIÓN METODOLÓGICA -->

    <section class="vh-section">

        <div class="vh-info-card">

            <div class="d-flex align-items-start gap-3">

                <div class="vh-info-icon">

                    <i class="bi bi-shield-check"></i>

                </div>

                <div>

                    <h3>
                        ¿Cómo calcula VoluntHub el impacto social?
                    </h3>

                    <p class="mb-2">

                        Una participación se considera
                        <strong>verificada</strong>
                        cuando su postulación fue aceptada,
                        la organización confirmó la asistencia
                        y registró más de cero horas validadas.

                    </p>

                    <p class="mb-2">

                        Las actividades realizadas corresponden
                        a oportunidades que tienen al menos
                        una participación verificada.
                        Los voluntarios participantes se
                        contabilizan sin duplicar personas.

                    </p>

                    <p class="mb-0">

                        Los certificados se contabilizan
                        cuando tienen código y fecha de emisión.
                        La evolución mensual utiliza la
                        <strong>fecha de emisión del certificado</strong>,
                        no necesariamente la fecha en que
                        ocurrió la actividad.

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- ACCIÓN FINAL -->

    <section class="text-center py-5">

        <h2 class="vh-section-title">
            Sé parte del próximo impacto
        </h2>

        <p class="vh-subtitle mb-4">

            Explora oportunidades y encuentra
            una actividad en la que puedas contribuir.

        </p>

        <a href="{{ route('oportunidades.index') }}"
           class="vh-btn-primary">

            <i class="bi bi-arrow-right-circle"></i>

            Explorar oportunidades

        </a>

    </section>

</main>

<!-- FOOTER -->

<footer class="vh-footer">

    <strong>VoluntHub</strong>

    <span class="mx-2">·</span>

    Plataforma de voluntariado con impacto social

</footer>

<!-- JAVASCRIPT -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<script
    src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js">
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | 1. DATOS REALES DEL CONTROLADOR
    |--------------------------------------------------------------------------
    |
    | Se utilizan los datos preparados por
    | ImpactoController.
    |
    | No se generan estadísticas ficticias.
    |
    */

    const datos = @json($graficosImpacto);

    const meses = datos.meses || [];

    const certificados = datos.certificadosMensuales || [];

    const horas = datos.horasMensuales || [];

    const oportunidades = datos.oportunidades || [];

    const participantes = datos.participantesPorOportunidad || [];

    /*
    |--------------------------------------------------------------------------
    | 2. CONFIGURACIÓN GENERAL
    |--------------------------------------------------------------------------
    */

    const verde = '#8cc63f';

    const verdeOscuro = '#0d3b36';

    const verdeTransparente = 'rgba(140,198,63,.16)';

    const fuente = 'Plus Jakarta Sans';

    const formatoNumero = new Intl.NumberFormat('es-PE', {
        maximumFractionDigits: 1
    });

    if (typeof Chart !== 'undefined') {

        Chart.defaults.font.family = fuente;

        Chart.defaults.color = '#718178';

    }

    function opcionesBase() {

        return {
            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    backgroundColor: verdeOscuro,

                    titleColor: '#ffffff',

                    bodyColor: '#ffffff',

                    padding: 12,

                    cornerRadius: 10
                }
            },

            scales: {
                x: {
                    grid: {
                        display: false
                    },

                    ticks: {
                        maxRotation: 0,
                        autoSkip: true
                    }
                },

                y: {
                    beginAtZero: true,

                    ticks: {
                        precision: 0
                    },

                    grid: {
                        color: '#edf2ea'
                    }
                }
            }
        };
    }

    /*
    |--------------------------------------------------------------------------
    | 3. MOSTRAR O ESCONDER MENSAJES SIN DATOS
    |--------------------------------------------------------------------------
    */

    function tieneValores(valores) {

        return valores.some(function (valor) {

            return Number(valor) > 0;

        });
    }

    function actualizarEstadoVacio(
        elementoId,
        valores
    ) {

        const mensaje = document.getElementById(
            elementoId
        );

        if (!mensaje) {
            return;
        }

        mensaje.classList.toggle(
            'd-none',
            tieneValores(valores)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 4. GRÁFICO DE CERTIFICADOS POR MES
    |--------------------------------------------------------------------------
    */

    let graficoCertificados = null;

    const canvasCertificados = document.getElementById(
        'graficoCertificados'
    );

    if (
        canvasCertificados
        && typeof Chart !== 'undefined'
    ) {

        graficoCertificados = new Chart(
            canvasCertificados,
            {
                type: 'bar',

                data: {
                    labels: meses,

                    datasets: [
                        {
                            label: 'Certificados emitidos',

                            data: certificados,

                            backgroundColor: verde,

                            borderColor: verde,

                            borderRadius: 8,

                            maxBarThickness: 48
                        }
                    ]
                },

                options: opcionesBase()
            }
        );

    }

    /*
    |--------------------------------------------------------------------------
    | 5. GRÁFICO DE HORAS POR MES
    |--------------------------------------------------------------------------
    */

    let graficoHoras = null;

    const canvasHoras = document.getElementById(
        'graficoHoras'
    );

    if (
        canvasHoras
        && typeof Chart !== 'undefined'
    ) {

        const opcionesHoras = opcionesBase();

        opcionesHoras.plugins.tooltip.callbacks = {
            label: function (context) {

                return 'Horas: '
                    + formatoNumero.format(
                        context.parsed.y
                    );
            }
        };

        opcionesHoras.scales.y.ticks.precision = 1;

        graficoHoras = new Chart(
            canvasHoras,
            {
                type: 'line',

                data: {
                    labels: meses,

                    datasets: [
                        {
                            label: 'Horas certificadas',

                            data: horas,

                            borderColor: verdeOscuro,

                            backgroundColor: verdeTransparente,

                            borderWidth: 3,

                            tension: .35,

                            fill: true,

                            pointBackgroundColor: verde,

                            pointBorderColor: verdeOscuro,

                            pointRadius: 4,

                            pointHoverRadius: 6
                        }
                    ]
                },

                options: opcionesHoras
            }
        );

    }

    /*
    |--------------------------------------------------------------------------
    | 6. FILTRO DE 3, 6 Y 12 MESES
    |--------------------------------------------------------------------------
    */

    const botonesPeriodo = document.querySelectorAll(
        '.vh-period-button'
    );

    function actualizarPeriodo(cantidad) {

        const cantidadMeses = Math.max(
            1,
            Math.min(cantidad, meses.length)
        );

        const etiquetasFiltradas = meses.slice(
            -cantidadMeses
        );

        const certificadosFiltrados = certificados.slice(
            -cantidadMeses
        );

        const horasFiltradas = horas.slice(
            -cantidadMeses
        );

        if (graficoCertificados) {

            graficoCertificados.data.labels =
                etiquetasFiltradas;

            graficoCertificados.data.datasets[0].data =
                certificadosFiltrados;

            graficoCertificados.update();

        }

        if (graficoHoras) {

            graficoHoras.data.labels =
                etiquetasFiltradas;

            graficoHoras.data.datasets[0].data =
                horasFiltradas;

            graficoHoras.update();

        }

        actualizarEstadoVacio(
            'sinDatosCertificados',
            certificadosFiltrados
        );

        actualizarEstadoVacio(
            'sinDatosHoras',
            horasFiltradas
        );

        botonesPeriodo.forEach(function (boton) {

            const activo = Number(
                boton.dataset.meses
            ) === cantidad;

            boton.classList.toggle(
                'active',
                activo
            );

            boton.setAttribute(
                'aria-pressed',
                String(activo)
            );

        });
    }

    botonesPeriodo.forEach(function (boton) {

        boton.addEventListener(
            'click',
            function () {

                actualizarPeriodo(
                    Number(boton.dataset.meses)
                );

            }
        );

    });

    /*
     * Período inicial: 12 meses.
     */
    actualizarPeriodo(12);

    /*
    |--------------------------------------------------------------------------
    | 7. GRÁFICO DE OPORTUNIDADES DESTACADAS
    |--------------------------------------------------------------------------
    */

    const canvasTop = document.getElementById(
        'graficoTopOportunidades'
    );

    if (
        canvasTop
        && typeof Chart !== 'undefined'
    ) {

        const opcionesTop = opcionesBase();

        opcionesTop.indexAxis = 'y';

        opcionesTop.scales.x.beginAtZero = true;

        opcionesTop.scales.x.ticks.precision = 0;

        opcionesTop.scales.y.grid.display = false;

        opcionesTop.scales.y.ticks = {
            autoSkip: false,

            callback: function (valor) {

                const etiqueta = this.getLabelForValue(
                    valor
                );

                if (etiqueta.length > 32) {

                    return etiqueta.substring(0, 29) + '...';

                }

                return etiqueta;
            }
        };

        opcionesTop.plugins.tooltip.callbacks = {
            title: function (items) {

                return items[0]?.label || '';
            },

            label: function (context) {

                return 'Participaciones verificadas: '
                    + context.parsed.x;
            }
        };

        new Chart(
            canvasTop,
            {
                type: 'bar',

                data: {
                    labels: oportunidades,

                    datasets: [
                        {
                            label: 'Participantes verificados',

                            data: participantes,

                            backgroundColor: verde,

                            borderRadius: 8,

                            maxBarThickness: 35
                        }
                    ]
                },

                options: opcionesTop
            }
        );

    }

    actualizarEstadoVacio(
        'sinDatosTop',
        participantes
    );

    /*
    |--------------------------------------------------------------------------
    | 8. BUSCADOR EN LA TABLA
    |--------------------------------------------------------------------------
    |
    | Este buscador actúa únicamente sobre las
    | filas cargadas en la página actual.
    |
    | La paginación de Laravel se conserva.
    |
    */

    const buscador = document.getElementById(
        'buscarOportunidad'
    );

    const filas = document.querySelectorAll(
        '.fila-oportunidad'
    );

    const sinResultados = document.getElementById(
        'sinResultadosBusqueda'
    );

    if (buscador) {

        buscador.addEventListener('input', function () {

            const termino = buscador.value
                .toLocaleLowerCase('es')
                .trim();

            let visibles = 0;

            filas.forEach(function (fila) {

                const contenido = fila.textContent
                    .toLocaleLowerCase('es');

                const mostrar = contenido.includes(
                    termino
                );

                fila.classList.toggle(
                    'd-none',
                    !mostrar
                );

                if (mostrar) {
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

});
</script>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
