
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de Organización | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/volunthub-global.css') }}?v=1" rel="stylesheet">

    <style>
        :root {
            --vh-green: #8cc63f;
            --vh-dark: #0d3b36;
            --vh-bg: #f7faf6;
            --vh-text: #1a2b27;
            --vh-muted: #708078;
            --vh-border: #e3ece3;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body.vh-app {
            margin: 0;
            background: var(--vh-bg);
            color: var(--vh-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .layout {
            display: grid;
            grid-template-columns: 255px minmax(0, 1fr);
            min-height: 100vh;
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            padding: 26px 17px;
            background: var(--vh-dark);
            color: white;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
        }

        .brand span { color: var(--vh-green); }

        .sidebar-caption {
            font-size: 11px;
            letter-spacing: 1px;
            color: #b8d3c4;
            font-weight: 700;
            margin: 10px 0 28px;
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            margin-bottom: 5px;
            border-radius: 11px;
            color: #e5f0e9;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            color: white;
            background: rgba(140,198,63,.18);
        }

        .sidebar nav a.active {
            box-shadow: inset 3px 0 var(--vh-green);
        }

        .sidebar nav a i {
            width: 20px;
            font-size: 17px;
        }

        .sidebar hr {
            border-color: rgba(255,255,255,.2);
        }

        .mobile-bar { display: none; }

        .main {
            min-width: 0;
            padding: 30px;
        }

        .page-title {
            font-size: clamp(23px,3vw,30px);
            font-weight: 800;
        }

        .muted {
            color: var(--vh-muted);
            font-size: 13px;
        }

        .section-title {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .welcome {
            position: relative;
            overflow: hidden;
            padding: 31px;
            color: white;
            border-radius: 21px;
            background: linear-gradient(115deg,#0d3b36,#28634b);
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            right: -60px;
            top: -90px;
            border: 35px solid rgba(140,198,63,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome h2 {
            font-size: clamp(22px,3vw,28px);
            font-weight: 800;
        }

        .welcome p {
            color: #d9e9df;
            font-size: 13px;
            line-height: 1.8;
            max-width: 650px;
        }

        .stat-card,
        .panel-card,
        .graph-card,
        .quick-link,
        .convocatoria {
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 17px;
            box-shadow: 0 5px 22px rgba(13,59,54,.045);
        }

        .stat-card {
            height: 100%;
            padding: 21px;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            background: #edf7e3;
            color: #52882f;
            border-radius: 11px;
            font-size: 19px;
        }

        .stat-label {
            color: var(--vh-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .stat-number {
            color: var(--vh-dark);
            font-size: clamp(28px,3vw,35px);
            font-weight: 800;
            margin-top: 14px;
        }

        .stat-footer {
            color: #89988e;
            font-size: 11px;
        }

        .graph-card {
            height: 100%;
            padding: 22px;
        }

        .graph-card h3 {
            font-size: 16px;
            font-weight: 800;
        }

        .graph-card p {
            color: var(--vh-muted);
            font-size: 12px;
        }

        .graph-area {
            height: 275px;
            position: relative;
        }

        .graph-area.donut { height: 255px; }

        .filter-period {
            padding: 9px 11px;
            border: 1px solid #dce8d9;
            background: white;
            color: var(--vh-dark);
            border-radius: 10px;
            font-size: 12px;
        }

        .quick-link {
            display: block;
            text-decoration: none;
            height: 100%;
            padding: 20px;
            transition: background .2s, transform .2s;
        }

        .quick-link:hover {
            transform: translateY(-2px);
            background: #f1f9e9;
        }

        .quick-link i {
            display: block;
            color: #669d33;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .quick-link strong {
            display: block;
            color: var(--vh-dark);
            font-size: 14px;
            margin-bottom: 9px;
        }

        .quick-link small {
            color: var(--vh-muted);
            line-height: 1.7;
        }

        .panel-card,
        .convocatoria { padding: 23px; }

        .convocatoria { margin-bottom: 20px; }

        .convocatoria-title {
            font-size: 20px;
            font-weight: 800;
        }

        .mini-stat {
            background: #f4f9f0;
            border: 1px solid #e6efdf;
            border-radius: 12px;
            padding: 16px;
        }

        .mini-stat small {
            display: block;
            color: var(--vh-muted);
            margin-bottom: 7px;
        }

        .mini-stat strong {
            color: var(--vh-dark);
            font-size: 24px;
            font-weight: 800;
        }

        .table {
            font-size: 13px;
        }

        .table th {
            background: #eff6eb;
            color: #375b3c;
            padding: 13px;
            white-space: nowrap;
            font-size: 12px;
        }

        .table td {
            padding: 13px;
            vertical-align: middle;
            border-color: #edf1ec;
        }

        .btn-success {
            background: var(--vh-green) !important;
            border-color: var(--vh-green) !important;
            color: #1b2d16 !important;
            font-weight: 700;
        }

        .btn-success:hover {
            background: #79b432 !important;
        }

        .btn-outline-success {
            color: #467b31;
            border-color: #afd09f;
        }

        .btn-outline-success:hover {
            background: var(--vh-green);
            border-color: var(--vh-green);
            color: var(--vh-dark);
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border-color: #dce8da;
            min-height: 41px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--vh-green);
            box-shadow: 0 0 0 3px rgba(140,198,63,.15);
        }

        .calendar {
            display: grid;
            grid-template-columns: repeat(7,minmax(0,1fr));
            gap: 4px;
        }

        .calendar-head {
            color: var(--vh-muted);
            font-size: 10px;
            font-weight: 700;
            text-align: center;
            padding: 6px 0;
        }

        .calendar-day {
            display: grid;
            place-items: center;
            background: #f6faf4;
            min-height: 36px;
            border-radius: 8px;
            font-size: 12px;
        }

        .calendar-day.event {
            color: #35632b;
            background: #e1f2d2;
            font-weight: 800;
        }

        .calendar-day.today {
            outline: 2px solid var(--vh-dark);
            outline-offset: -2px;
        }

        .empty-state {
            border: 1px dashed #cbdcca;
            border-radius: 12px;
            background: #fafcf9;
            padding: 22px;
            text-align: center;
            color: var(--vh-muted);
            font-size: 13px;
        }

        .status-pill {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-pill.open {
            background: #e8f5de;
            color: #37772e;
        }

        .status-pill.closed {
            background: #edf0ec;
            color: #617168;
        }

        section[id] { scroll-margin-top: 25px; }

        @media(max-width:991.98px) {
            .layout { grid-template-columns: 1fr; }

            .mobile-bar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                position: sticky;
                top: 0;
                z-index: 1050;
                background: var(--vh-dark);
                color: white;
                padding: 13px 17px;
            }

            .sidebar {
                display: none;
                position: fixed;
                z-index: 1100;
                left: 0;
                top: 0;
                width: min(310px,85vw);
                height: 100dvh;
                box-shadow: 10px 0 30px rgba(0,0,0,.2);
            }

            .sidebar.open { display: block; }
            .main { padding: 23px 17px; }
            section[id] { scroll-margin-top: 85px; }
        }

        @media(max-width:575.98px) {
            .main { padding: 17px 12px; }
            .welcome { padding: 23px 19px; }

            .stat-card,
            .graph-card,
            .panel-card,
            .convocatoria { padding: 16px; }

            .stat-number { font-size: 28px; }
            .graph-area { height: 235px; }
        }

        @media(prefers-reduced-motion:reduce) {
            * {
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    
/* VOLUNTHUB-PANELES-RESPONSIVE-2026 */
.layout,
.main,
.main > *,
.panel-card,
.graph-card,
.stat-card,
.convocatoria {
    min-width: 0;
}

.main .table-responsive {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.main .table {
    min-width: 620px;
}

.graph-area canvas {
    max-width: 100%;
}

@media(max-width:991.98px) {
    .layout {
        grid-template-columns: minmax(0,1fr);
    }

    .main {
        width: 100%;
        min-width: 0;
        margin-left: 0;
    }

    .page-title {
        flex-wrap: wrap;
        gap: 12px;
    }
}

@media(max-width:575.98px) {
    .main {
        padding: 17px 12px;
    }

    .panel-card,
    .graph-card,
    .stat-card,
    .convocatoria {
        max-width: 100%;
    }

    .main .btn {
        white-space: normal;
    }

    .calendar {
        max-width: 100%;
        overflow-x: auto;
    }
}
/* FIN-VOLUNTHUB-PANELES-RESPONSIVE-2026 */
</style>
<link rel="stylesheet" href="{{ asset('css/vh-confirm-global.css') }}?v=1">
</head>

<body class="vh-app">

@php
    /*
     * Se mantienen las estadísticas generales del controlador.
     * Los gráficos se calculan usando convocatorias y postulaciones
     * de la página actual para evitar alterar la lógica existente.
     */
    $convocatoriasVisibles = collect($convocatorias->items());

    $postulacionesVisibles = $convocatoriasVisibles
        ->flatMap(fn ($oportunidad) => $oportunidad->postulaciones);

    $conteosEstado = $postulacionesVisibles->countBy('estado');

    $otrosEstados = $conteosEstado
        ->reject(fn ($cantidad, $estado) =>
            !in_array($estado, ['pendiente','aceptado','rechazado'], true)
        )
        ->sum();

    $meses = collect(range(11,0))
        ->map(fn ($n) => now()->startOfMonth()->subMonths($n));

    $graficosOrganizacion = [
        'convocatorias' => $convocatoriasVisibles
            ->map(fn ($o) => \Illuminate\Support\Str::limit($o->titulo, 22))
            ->values()->all(),

        'postulacionesPorConvocatoria' => $convocatoriasVisibles
            ->map(fn ($o) => $o->postulaciones->count())
            ->values()->all(),

        'aceptadosPorConvocatoria' => $convocatoriasVisibles
            ->map(fn ($o) => $o->postulaciones->where('estado','aceptado')->count())
            ->values()->all(),

        'estados' => [
            (int) ($conteosEstado['pendiente'] ?? 0),
            (int) ($conteosEstado['aceptado'] ?? 0),
            (int) ($conteosEstado['rechazado'] ?? 0),
            (int) $otrosEstados,
        ],

        'meses' => $meses
            ->map(fn ($mes) => $mes->format('m/Y'))
            ->values()->all(),

        'postulacionesPorMes' => $meses
            ->map(function ($mes) use ($postulacionesVisibles) {
                return $postulacionesVisibles
                    ->filter(fn ($p) =>
                        $p->created_at &&
                        $p->created_at->format('Y-m') === $mes->format('Y-m')
                    )->count();
            })
            ->values()->all(),

        'fechasActividades' => $convocatoriasVisibles
            ->filter(fn ($o) => !empty($o->fecha))
            ->groupBy(fn ($o) => substr((string) $o->fecha,0,10))
            ->map(fn ($items) => $items->count())
            ->all(),
    ];

    $tarjetas = [
        ['Oportunidades', $estadisticas['oportunidades'] ?? 0, 'megaphone'],
        ['Disponibles', $estadisticas['disponibles'] ?? 0, 'check-circle'],
        ['Postulaciones', $estadisticas['postulaciones'] ?? 0, 'people'],
        ['Pendientes', $estadisticas['pendientes'] ?? 0, 'hourglass-split'],
        ['Aceptadas', $estadisticas['aceptadas'] ?? 0, 'person-check'],
    ];
@endphp

<!-- BARRA MÓVIL -->
<div class="mobile-bar">
    <strong>VoluntHub</strong>

    <button type="button"
            id="abrirMenu"
            class="btn btn-sm btn-outline-light"
            aria-controls="menuOrganizacion"
            aria-expanded="false">
        <i class="bi bi-list"></i> Menú
    </button>
</div>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="menuOrganizacion">

        <div class="d-flex justify-content-between align-items-center">
            <h2 class="brand mb-0">Volunt<span>Hub</span></h2>

            <button type="button"
                    class="btn btn-sm btn-outline-light d-lg-none"
                    id="cerrarMenu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <p class="sidebar-caption">PANEL DE ORGANIZACIÓN</p>

        <nav aria-label="Menú de organización">
            <a href="#inicio" class="active">
                <i class="bi bi-grid"></i> Dashboard
            </a>

            <a href="#convocatorias">
                <i class="bi bi-megaphone"></i> Mis convocatorias
            </a>

            <a href="#postulantes">
                <i class="bi bi-people"></i> Postulantes
            </a>

            <hr>

            <a href="{{ route('oportunidades.create') }}">
                <i class="bi bi-plus-circle"></i> Publicar oportunidad
            </a>

            <a href="{{ route('organizacion.asistencia') }}">
                <i class="bi bi-award"></i> Asistencia y certificados
            </a>

            <a href="{{ route('calendario.index') }}">
                <i class="bi bi-calendar3"></i> Calendario
            </a>

            <a href="{{ route('mapa.index') }}">
                <i class="bi bi-geo-alt"></i> Ubicaciones
            </a>

            <a href="{{ route('impacto.index') }}">
                <i class="bi bi-graph-up"></i> Impacto social
            </a>

            <a href="{{ route('home') }}">
                <i class="bi bi-house"></i> Página principal
            </a>
        </nav>

        <hr>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="btn btn-light w-100 fw-semibold">
                <i class="bi bi-box-arrow-right me-2"></i>
                Cerrar sesión
            </button>
        </form>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main">

        <section id="inicio" class="mb-5">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h1 class="page-title mb-1">Mi organización</h1>
                    <p class="muted mb-0">
                        Gestiona convocatorias, voluntarios y participación.
                    </p>
                </div>

                <a href="{{ route('oportunidades.create') }}"
                   class="btn btn-success">
                    <i class="bi bi-plus-lg me-1"></i>
                    Nueva oportunidad
                </a>
            </div>

            <div class="welcome mb-4">
                <p class="small fw-bold mb-2">
                    <i class="bi bi-stars me-1"></i>
                    PANEL DE GESTIÓN
                </p>

                <h2>
                    {{ auth()->user()->nombre_organizacion ?: auth()->user()->name }}
                </h2>

                <p>
                    Administra tus actividades, revisa las solicitudes
                    de los voluntarios y fortalece el impacto social
                    de tu organización.
                </p>

                <a href="{{ route('oportunidades.create') }}"
                   class="btn btn-light fw-bold">
                    Publicar oportunidad
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

            <!-- ALERTAS -->
            @if(session('success'))
                <div class="alert alert-success">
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
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- ESTADÍSTICAS -->
            <h2 class="section-title">Estadísticas de mi organización</h2>

            <div class="row g-3 mb-4">
                @foreach($tarjetas as $tarjeta)
                    <div class="col-6 col-md-4 col-xl">
                        <div class="stat-card">

                            <div class="d-flex justify-content-between gap-2 align-items-start">
                                <span class="stat-label">
                                    {{ $tarjeta[0] }}
                                </span>

                                <span class="stat-icon">
                                    <i class="bi bi-{{ $tarjeta[2] }}"></i>
                                </span>
                            </div>

                            <div class="stat-number">
                                {{ $tarjeta[1] }}
                            </div>

                            <div class="stat-footer">
                                Registros de mi organización
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            <!-- GRÁFICOS -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

                <div>
                    <h2 class="section-title mb-1">Análisis de postulaciones</h2>
                    <p class="muted mb-0">
                        Gráficos de las {{ $convocatoriasVisibles->count() }}
                        convocatorias visibles en esta página.
                    </p>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <label for="periodoOrg" class="muted">
                        Período:
                    </label>

                    <select id="periodoOrg" class="filter-period">
                        <option value="3">3 meses</option>
                        <option value="6" selected>6 meses</option>
                        <option value="12">12 meses</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">

                <div class="col-12 col-xl-8">
                    <div class="graph-card">
                        <h3>Postulaciones por oportunidad</h3>
                        <p>Solicitudes totales y aceptadas por convocatoria.</p>

                        <div class="graph-area">
                            <canvas id="graficoBarras"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="graph-card">
                        <h3>Estados de postulaciones</h3>
                        <p>Distribución de solicitudes visibles.</p>

                        <div class="graph-area donut" id="areaCircular">
                            <canvas id="graficoCircular"></canvas>
                        </div>

                        <div class="empty-state d-none" id="sinEstados">
                            Todavía no hay postulaciones.
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-8">
                    <div class="graph-card">
                        <h3>Tendencia de postulaciones</h3>
                        <p>Solicitudes registradas durante los últimos meses.</p>

                        <div class="graph-area">
                            <canvas id="graficoLineas"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="graph-card">

                        <h3>Calendario de actividades</h3>
                        <p>Fechas programadas de las convocatorias visibles.</p>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <button type="button"
                                    id="mesAnterior"
                                    class="btn btn-sm btn-outline-success"
                                    aria-label="Mes anterior">
                                <i class="bi bi-chevron-left"></i>
                            </button>

                            <strong id="tituloMes" class="small"></strong>

                            <button type="button"
                                    id="mesSiguiente"
                                    class="btn btn-sm btn-outline-success"
                                    aria-label="Mes siguiente">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>

                        <div class="calendar" id="calendario"></div>

                        <p class="small mt-3">
                            Los días verdes tienen actividades.
                        </p>

                        <a href="{{ route('calendario.index') }}"
                           class="btn btn-sm btn-outline-success w-100">
                            Ver calendario completo
                        </a>

                    </div>
                </div>

            </div>

            <!-- ACCESOS RÁPIDOS -->
            <h2 class="section-title">Herramientas de mi organización</h2>

            <div class="row g-3">
                <div class="col-md-6 col-xl-3">
                    <a href="{{ route('oportunidades.create') }}" class="quick-link">
                        <i class="bi bi-plus-circle"></i>
                        <strong>Publicar oportunidad</strong>
                        <small>Crea una actividad y establece lugar, fecha y cupos.</small>
                    </a>
                </div>

                <div class="col-md-6 col-xl-3">
                    <a href="{{ route('organizacion.asistencia') }}" class="quick-link">
                        <i class="bi bi-award"></i>
                        <strong>Asistencia y certificados</strong>
                        <small>Valida horas y emite certificados a los voluntarios.</small>
                    </a>
                </div>

                <div class="col-md-6 col-xl-3">
                    <a href="{{ route('calendario.index') }}" class="quick-link">
                        <i class="bi bi-calendar3"></i>
                        <strong>Calendario</strong>
                        <small>Consulta las fechas de tus próximas actividades.</small>
                    </a>
                </div>

                <div class="col-md-6 col-xl-3">
                    <a href="{{ route('impacto.index') }}" class="quick-link">
                        <i class="bi bi-graph-up"></i>
                        <strong>Impacto social</strong>
                        <small>Revisa las horas y participaciones verificadas.</small>
                    </a>
                </div>
            </div>

        </section>

        <!-- GESTIÓN DE CONVOCATORIAS -->
        <section id="convocatorias" class="mb-5">

            <h2 class="section-title">Gestión de convocatorias</h2>

            <div class="panel-card mb-4">

                <form method="GET"
                      action="{{ route('organizacion.panel') }}"
                      class="row g-2">

                    <div class="col-md-7">
                        <input type="text"
                               name="buscar"
                               class="form-control"
                               placeholder="Buscar por título o ubicación"
                               value="{{ $buscar ?? '' }}">
                    </div>

                    <div class="col-md-3">
                        <select name="estado" class="form-select">

                            <option value="todas"
                                @selected(($estado ?? 'todas') === 'todas')>
                                Todas
                            </option>

                            <option value="disponible"
                                @selected(($estado ?? '') === 'disponible')>
                                Disponibles
                            </option>

                            <option value="cerrada"
                                @selected(($estado ?? '') === 'cerrada')>
                                Cerradas
                            </option>

                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">
                            Buscar
                        </button>
                    </div>

                </form>
            </div>

            <div id="postulantes"></div>

            @forelse($convocatorias as $convocatoria)

                @php
                    $aceptados = $convocatoria->postulaciones
                        ->where('estado','aceptado')->count();

                    $pendientes = $convocatoria->postulaciones
                        ->where('estado','pendiente')->count();

                    $cuposLibres = max(
                        0,
                        (int) $convocatoria->cupos - $aceptados
                    );
                @endphp

                <article class="convocatoria">

                    <!-- CABECERA -->
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

                        <div>
                            <span class="badge bg-success mb-3">
                                {{ $convocatoria->categoria?->nombre ?? 'Voluntariado' }}
                            </span>

                            <h3 class="convocatoria-title">
                                {{ $convocatoria->titulo }}
                            </h3>

                            <p class="muted mb-2">
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $convocatoria->ubicacion }}
                            </p>

                            <p class="muted mb-2">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $convocatoria->fecha }}
                            </p>

                            <p class="muted mb-3">
                                Cupos ocupados:
                                <strong>{{ $aceptados }}/{{ $convocatoria->cupos }}</strong>
                            </p>

                            <span class="status-pill {{ $convocatoria->estado === 'disponible' ? 'open' : 'closed' }}">
                                {{ ucfirst($convocatoria->estado ?? 'Sin estado') }}
                            </span>
                        </div>

                        <!-- ACCIONES -->
                        <div class="d-flex flex-column gap-2">

                            <a href="{{ route('oportunidades.show', $convocatoria->getKey()) }}"
                               class="btn btn-sm btn-outline-success">
                                Ver publicación
                            </a>

                            @if($convocatoria->ubicacion)
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($convocatoria->ubicacion) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-sm btn-outline-primary">
                                    Google Maps
                                </a>
                            @endif

                            <form method="POST"
                                  action="{{ route('organizacion.oportunidades.estado', $convocatoria->getKey()) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden"
                                       name="estado"
                                       value="{{ $convocatoria->estado === 'disponible' ? 'cerrada' : 'disponible' }}">

                                <button type="submit"
                                        class="btn btn-sm w-100 {{ $convocatoria->estado === 'disponible' ? 'btn-warning' : 'btn-success' }}">
                                    {{ $convocatoria->estado === 'disponible' ? 'Cerrar' : 'Reabrir' }}
                                </button>
                            </form>

                        </div>

                    </div>

                    <!-- RESUMEN -->
                    <div class="row g-3 mb-4">

                        <div class="col-md-4">
                            <div class="mini-stat">
                                <small>Cupos libres</small>
                                <strong>{{ $cuposLibres }}</strong>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mini-stat">
                                <small>Voluntarios aceptados</small>
                                <strong>{{ $aceptados }}</strong>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mini-stat">
                                <small>Solicitudes pendientes</small>
                                <strong>{{ $pendientes }}</strong>
                            </div>
                        </div>

                    </div>

                    <!-- EDITAR CONVOCATORIA -->
                    <details class="mb-4">

                        <summary class="btn btn-outline-dark">
                            <i class="bi bi-pencil-square me-1"></i>
                            Editar oportunidad
                        </summary>

                        <form method="POST"
                              action="{{ route('organizacion.oportunidades.actualizar', $convocatoria->getKey()) }}"
                              class="border rounded-3 p-3 mt-3">

                            @csrf
                            @method('PUT')

                            <div class="row g-3">

                                <div class="col-md-8">
                                    <label class="form-label">Título</label>

                                    <input type="text"
                                           name="titulo"
                                           class="form-control"
                                           maxlength="150"
                                           value="{{ $convocatoria->titulo }}"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Cupos</label>

                                    <input type="number"
                                           name="cupos"
                                           class="form-control"
                                           min="1"
                                           value="{{ $convocatoria->cupos }}"
                                           required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Descripción</label>

                                    <textarea name="descripcion"
                                              rows="3"
                                              class="form-control"
                                              required>{{ $convocatoria->descripcion }}</textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Ubicación</label>

                                    <input type="text"
                                           name="ubicacion"
                                           class="form-control"
                                           value="{{ $convocatoria->ubicacion }}"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Fecha</label>

                                    <input type="date"
                                           name="fecha"
                                           class="form-control"
                                           value="{{ $convocatoria->fecha }}"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Hora de inicio</label>

                                    <input type="time"
                                           name="hora_inicio"
                                           class="form-control"
                                           value="{{ substr((string) $convocatoria->hora_inicio,0,5) }}"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Hora de fin</label>

                                    <input type="time"
                                           name="hora_fin"
                                           class="form-control"
                                           value="{{ substr((string) $convocatoria->hora_fin,0,5) }}"
                                           required>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-success">
                                        Guardar cambios
                                    </button>
                                </div>

                            </div>
                        </form>
                    </details>

                    <!-- POSTULANTES -->
                    <div class="border-top pt-4">

                        <h4 class="section-title">
                            <i class="bi bi-people me-2"></i>
                            Postulantes
                        </h4>

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Voluntario</th>
                                        <th>Contacto</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($convocatoria->postulaciones as $postulacion)

                                        @php
                                            $color = match($postulacion->estado) {
                                                'aceptado' => 'success',
                                                'rechazado' => 'danger',
                                                default => 'warning'
                                            };
                                        @endphp

                                        <tr>
                                            <td>
                                                <strong>
                                                    {{ $postulacion->voluntario?->name ?? 'No disponible' }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $postulacion->voluntario?->email ?? '-' }}

                                                <div class="small text-muted">
                                                    {{ $postulacion->voluntario?->telefono ?? '' }}
                                                </div>
                                            </td>

                                            <td>
                                                <span class="badge bg-{{ $color }} {{ $color === 'warning' ? 'text-dark' : '' }}">
                                                    {{ ucfirst($postulacion->estado) }}
                                                </span>
                                            </td>

                                            <td>
                                                <div class="d-flex flex-wrap gap-2">

                                                    @if(
                                                        $postulacion->estado !== 'aceptado'
                                                        && !$postulacion->certificado_codigo
                                                    )

                                                        <form method="POST"
                                                              action="{{ route('organizacion.postulaciones.decidir', $postulacion->getKey()) }}">
                                                            @csrf
                                                            @method('PATCH')

                                                            <input type="hidden"
                                                                   name="estado"
                                                                   value="aceptado">

                                                            <button type="submit"
                                                                    class="btn btn-success btn-sm"
                                                                    @disabled($cuposLibres <= 0 || $convocatoria->estado !== 'disponible')>
                                                                Aceptar
                                                            </button>
                                                        </form>

                                                    @endif

                                                    @if(
                                                        $postulacion->estado !== 'rechazado'
                                                        && !$postulacion->certificado_codigo
                                                    )

                                                        <form method="POST"
                                                              action="{{ route('organizacion.postulaciones.decidir', $postulacion->getKey()) }}">
                                                            @csrf
                                                            @method('PATCH')

                                                            <input type="hidden"
                                                                   name="estado"
                                                                   value="rechazado">

                                                            <button type="submit"
                                                                    class="btn btn-outline-danger btn-sm">
                                                                Rechazar
                                                            </button>
                                                        </form>

                                                    @endif

                                                    @if($postulacion->certificado_codigo)

                                                        <a href="{{ route('certificados.mostrar', $postulacion->getKey()) }}"
                                                           class="btn btn-outline-success btn-sm">
                                                            Certificado
                                                        </a>

                                                    @endif

                                                </div>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">
                                                No hay postulantes registrados.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                        <a href="{{ route('organizacion.asistencia') }}"
                           class="btn btn-outline-success mt-2">
                            Gestionar asistencia y certificados
                        </a>

                    </div>

                </article>

            @empty
                <div class="empty-state">
                    No se encontraron convocatorias.
                </div>
            @endforelse

            <div class="mt-4">
                {{ $convocatorias->links('pagination::bootstrap-5') }}
            </div>

        </section>

        <footer class="text-center text-muted small py-4">
            VoluntHub — Gestión de Organizaciones
        </footer>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // MENU RESPONSIVO
    const sidebar = document.getElementById('menuOrganizacion');
    const abrir = document.getElementById('abrirMenu');
    const cerrar = document.getElementById('cerrarMenu');

    function cerrarSidebar() {
        sidebar.classList.remove('open');
        abrir.setAttribute('aria-expanded', 'false');
    }

    abrir.addEventListener('click', function () {
        const abierto = sidebar.classList.toggle('open');
        abrir.setAttribute('aria-expanded', String(abierto));
    });

    cerrar.addEventListener('click', cerrarSidebar);

    sidebar.querySelectorAll('nav a').forEach(function (a) {
        a.addEventListener('click', function () {
            if (window.innerWidth < 992) cerrarSidebar();
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') cerrarSidebar();
    });

    // DATOS DEL CONTROLADOR Y CONVOCATORIAS VISIBLES
    const datos = @json($graficosOrganizacion);

    // CALENDARIO DE ACTIVIDADES
    const calendario = document.getElementById('calendario');
    const tituloMes = document.getElementById('tituloMes');
    const hoy = new Date();

    let fechaCalendario = new Date(
        hoy.getFullYear(),
        hoy.getMonth(),
        1
    );

    function mostrarCalendario() {
        calendario.innerHTML = '';

        const anio = fechaCalendario.getFullYear();
        const mes = fechaCalendario.getMonth();

        tituloMes.textContent = fechaCalendario.toLocaleDateString(
            'es-PE',
            { month: 'long', year: 'numeric' }
        );

        ['Lu','Ma','Mi','Ju','Vi','Sá','Do'].forEach(function (nombre) {
            const celda = document.createElement('div');
            celda.className = 'calendar-head';
            celda.textContent = nombre;
            calendario.appendChild(celda);
        });

        const primerDia = (new Date(anio,mes,1).getDay() + 6) % 7;
        const dias = new Date(anio,mes+1,0).getDate();

        for (let i = 0; i < primerDia; i++) {
            calendario.appendChild(document.createElement('div'));
        }

        for (let dia = 1; dia <= dias; dia++) {
            const celda = document.createElement('div');
            celda.className = 'calendar-day';
            celda.textContent = dia;

            const clave = [
                anio,
                String(mes+1).padStart(2,'0'),
                String(dia).padStart(2,'0')
            ].join('-');

            if (Number(datos.fechasActividades[clave] || 0) > 0) {
                celda.classList.add('event');
                celda.title = datos.fechasActividades[clave] +
                    ' actividad(es) programada(s)';
            }

            if (
                anio === hoy.getFullYear() &&
                mes === hoy.getMonth() &&
                dia === hoy.getDate()
            ) {
                celda.classList.add('today');
            }

            calendario.appendChild(celda);
        }
    }

    document.getElementById('mesAnterior')
        .addEventListener('click', function () {
            fechaCalendario.setMonth(fechaCalendario.getMonth() - 1);
            mostrarCalendario();
        });

    document.getElementById('mesSiguiente')
        .addEventListener('click', function () {
            fechaCalendario.setMonth(fechaCalendario.getMonth() + 1);
            mostrarCalendario();
        });

    mostrarCalendario();

    // GRAFICOS CHART.JS
    if (typeof Chart === 'undefined') {
        document.querySelectorAll('.graph-area')
            .forEach(function (elemento) {
                elemento.insertAdjacentHTML(
                    'beforeend',
                    '<p class="muted">No se pudo cargar Chart.js.</p>'
                );
            });
        return;
    }

    const verde = '#8cc63f';
    const oscuro = '#0d3b36';

    Chart.defaults.color = '#708078';
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

    // BARRAS
    const barras = new Chart(
        document.getElementById('graficoBarras'),
        {
            type: 'bar',
            data: {
                labels: datos.convocatorias,
                datasets: [
                    {
                        label: 'Postulaciones',
                        data: datos.postulacionesPorConvocatoria,
                        backgroundColor: verde,
                        borderRadius: 6
                    },
                    {
                        label: 'Aceptados',
                        data: datos.aceptadosPorConvocatoria,
                        backgroundColor: oscuro,
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        }
    );

    // CIRCULAR
    const sumaEstados = datos.estados.reduce(
        (a,b) => a + Number(b),
        0
    );

    if (sumaEstados > 0) {
        new Chart(
            document.getElementById('graficoCircular'),
            {
                type: 'doughnut',
                data: {
                    labels: [
                        'Pendientes',
                        'Aceptadas',
                        'Rechazadas',
                        'Otros'
                    ],
                    datasets: [{
                        data: datos.estados,
                        backgroundColor: [
                            '#efb75e',
                            verde,
                            '#df8585',
                            '#9aa8a0'
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true }
                        }
                    }
                }
            }
        );
    } else {
        document.getElementById('areaCircular').style.display = 'none';
        document.getElementById('sinEstados').classList.remove('d-none');
    }

    // LÍNEAS
    const lineas = new Chart(
        document.getElementById('graficoLineas'),
        {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: 'Postulaciones mensuales',
                    data: [],
                    borderColor: oscuro,
                    backgroundColor: 'rgba(140,198,63,.18)',
                    borderWidth: 3,
                    pointBackgroundColor: verde,
                    pointRadius: 4,
                    fill: true,
                    tension: .35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        }
    );

    // FILTRO 3, 6 Y 12 MESES
    function actualizarPeriodo(cantidad) {
        lineas.data.labels = datos.meses.slice(-cantidad);
        lineas.data.datasets[0].data =
            datos.postulacionesPorMes.slice(-cantidad);
        lineas.update();
    }

    const selector = document.getElementById('periodoOrg');

    selector.addEventListener('change', function () {
        actualizarPeriodo(Number(this.value));
    });

    actualizarPeriodo(Number(selector.value));
});
</script>

<script defer src="{{ asset('js/vh-confirm-global.js') }}?v=1"></script>
</body>
</html>
