
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Panel del Voluntario | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">

    <style>
        :root {
            --vh-green: #8cc63f;
            --vh-dark: #0d3b36;
            --vh-bg: #f7faf6;
            --vh-text: #1a2b27;
            --vh-muted: #718078;
            --vh-border: #e3ebe3;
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
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--vh-text);
        }

        .vh-layout {
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
            min-height: 100vh;
        }

        /* MENU LATERAL */

        .vh-sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            background: var(--vh-dark);
            color: white;
            padding: 26px 16px;
        }

        .vh-logo {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .vh-logo span {
            color: var(--vh-green);
        }

        .vh-sidebar-caption {
            font-size: 10px;
            letter-spacing: 1.5px;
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
            transition: .2s;
        }

        .vh-sidebar nav a i {
            font-size: 17px;
        }

        .vh-sidebar nav a:hover,
        .vh-sidebar nav a.active {
            background: rgba(140,198,63,.18);
            color: white;
        }

        .vh-sidebar nav a.active {
            box-shadow: inset 3px 0 var(--vh-green);
        }

        .vh-sidebar hr {
            border-color: rgba(255,255,255,.25);
        }

        .vh-mobile {
            display: none;
        }

        /* CONTENIDO PRINCIPAL */

        .vh-main {
            min-width: 0;
            padding: 30px;
        }

        .vh-title {
            font-size: clamp(23px, 3vw, 30px);
            font-weight: 800;
            margin-bottom: 5px;
        }

        .vh-muted {
            font-size: 13px;
            color: var(--vh-muted);
        }

        .vh-section-title {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        /* PERFIL */

        .vh-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e6f3d8;
            color: var(--vh-dark);
            font-size: 19px;
            font-weight: 800;
        }

        /* BIENVENIDA */

        .vh-welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, #0d3b36, #28634b);
            padding: 32px;
            border-radius: 20px;
            color: white;
        }

        .vh-welcome::after {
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

        .vh-welcome h2 {
            font-size: clamp(22px, 3vw, 29px);
            font-weight: 800;
        }

        .vh-welcome p {
            font-size: 13px;
            line-height: 1.8;
            color: #d7e9de;
            max-width: 620px;
        }

        /* TARJETAS */

        .vh-stat,
        .vh-card,
        .vh-chart,
        .vh-favorite,
        .vh-quick {
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 17px;
            box-shadow: 0 5px 22px rgba(13,59,54,.045);
        }

        .vh-stat {
            padding: 21px;
            height: 100%;
            transition: .2s;
        }

        .vh-stat:hover {
            transform: translateY(-3px);
        }

        .vh-stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--vh-muted);
        }

        .vh-stat-number {
            font-size: 34px;
            font-weight: 800;
            color: var(--vh-dark);
            margin-top: 12px;
        }

        .vh-stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #edf7e3;
            color: #50832e;
            font-size: 20px;
        }

        .vh-stat-caption {
            font-size: 11px;
            color: var(--vh-muted);
        }

        /* GRAFICOS */

        .vh-chart {
            padding: 23px;
            height: 100%;
        }

        .vh-chart h3 {
            font-size: 16px;
            font-weight: 800;
        }

        .vh-chart p {
            color: var(--vh-muted);
            font-size: 12px;
        }

        .vh-chart-area {
            position: relative;
            height: 280px;
        }

        .vh-chart-area.circular {
            height: 250px;
        }

        .vh-filter {
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 12px;
            color: var(--vh-dark);
        }

        /* CALENDARIO */

        .vh-calendar {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 5px;
        }

        .vh-calendar-week {
            font-size: 11px;
            text-align: center;
            font-weight: 700;
            color: var(--vh-muted);
            padding: 7px 0;
        }

        .vh-calendar-day {
            min-height: 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 3px;
            border-radius: 9px;
            font-size: 12px;
            background: #f7faf6;
        }

        .vh-calendar-day.today {
            background: var(--vh-dark);
            color: white;
            font-weight: 800;
        }

        .vh-calendar-day.event {
            background: #e4f2d5;
            color: #365d25;
            font-weight: 800;
        }

        .vh-calendar-day.today.event {
            background: var(--vh-dark);
            color: white;
        }

        .vh-event-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--vh-green);
        }

        /* ACCESOS RAPIDOS */

        .vh-quick {
            display: block;
            height: 100%;
            padding: 20px;
            text-decoration: none;
            transition: .2s;
        }

        .vh-quick:hover {
            transform: translateY(-3px);
            background: #f2f9eb;
        }

        .vh-quick i {
            display: block;
            font-size: 25px;
            color: #669c32;
            margin-bottom: 12px;
        }

        .vh-quick strong {
            display: block;
            color: var(--vh-dark);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .vh-quick small {
            color: var(--vh-muted);
            line-height: 1.7;
        }

        /* TABLAS */

        .vh-card {
            padding: 24px;
        }

        .vh-main .table {
            font-size: 13px;
        }

        .vh-main .table th {
            background: #eff6eb;
            color: #365a39;
            white-space: nowrap;
            padding: 14px;
            font-size: 12px;
        }

        .vh-main .table td {
            padding: 14px;
            vertical-align: middle;
            border-color: #edf2ed;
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
        }

        .vh-main .btn-outline-success:hover {
            background: var(--vh-green);
            border-color: var(--vh-green);
            color: var(--vh-dark);
        }

        /* FAVORITOS */

        .vh-favorite {
            overflow: hidden;
            height: 100%;
        }

        .vh-favorite-image {
            width: 100%;
            height: 170px;
            object-fit: cover;
        }

        .vh-favorite-body {
            padding: 21px;
        }

        .vh-favorite h3 {
            font-size: 16px;
            font-weight: 800;
        }

        /* NOTIFICACIONES */

        .vh-notification {
            padding: 16px;
            border: 1px solid var(--vh-border);
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .vh-notification.unread {
            background: #f0f9e9;
            border-color: #b9dba7;
        }

        .vh-empty {
            border: 1px dashed #cbdcca;
            background: #fafcf9;
            padding: 24px;
            border-radius: 13px;
            color: var(--vh-muted);
            text-align: center;
            font-size: 13px;
        }

        section[id] {
            scroll-margin-top: 25px;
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
                width: min(300px, 85vw);
                height: 100dvh;
                z-index: 1100;
                box-shadow: 10px 0 35px rgba(0,0,0,.2);
            }

            .vh-sidebar.open {
                display: block;
            }

            .vh-main {
                padding: 22px 17px;
            }

            section[id] {
                scroll-margin-top: 85px;
            }
        }

        @media(max-width: 575.98px) {
            .vh-main {
                padding: 16px 12px;
            }

            .vh-welcome {
                padding: 24px 19px;
            }

            .vh-stat,
            .vh-card,
            .vh-chart {
                padding: 16px;
            }

            .vh-stat-number {
                font-size: 28px;
            }

            .vh-chart-area {
                height: 240px;
            }

            .vh-stat-icon {
                width: 33px;
                height: 33px;
                font-size: 16px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    
/* VOLUNTHUB-PANELES-RESPONSIVE-2026 */
.vh-layout,
.vh-main,
.vh-main > *,
.vh-card,
.vh-chart,
.vh-stat,
.vh-favorite {
    min-width: 0;
}

.vh-main .table-responsive {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.vh-main .table {
    min-width: 620px;
}

.vh-chart canvas {
    max-width: 100%;
}

.vh-favorite img {
    max-width: 100%;
    object-fit: cover;
}

@media(max-width:991.98px) {
    .vh-layout {
        grid-template-columns: minmax(0,1fr);
    }

    .vh-main {
        width: 100%;
        min-width: 0;
        margin-left: 0;
    }
}

@media(max-width:575.98px) {
    .vh-main {
        padding: 16px 12px;
    }

    .vh-card,
    .vh-stat,
    .vh-chart,
    .vh-favorite {
        max-width: 100%;
    }

    .vh-calendar {
        max-width: 100%;
        overflow-x: auto;
    }

    .vh-main .btn {
        white-space: normal;
    }

    .vh-favorite-image {
        max-width: 100%;
    }
}
/* FIN-VOLUNTHUB-PANELES-RESPONSIVE-2026 */
</style>
<link rel="stylesheet" href="{{ asset('css/vh-confirm-global.css') }}?v=1">
</head>

<body class="vh-app">

@php
    $usuario = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | CONSULTAS ORIGINALES
    |--------------------------------------------------------------------------
    */

    $horasVerificadas = \App\Models\Postulacion::where(
        'user_id', $usuario->id
    )
        ->where('estado', 'aceptado')
        ->where('asistio', true)
        ->sum('horas_validadas');

    $misCertificados = \App\Models\Postulacion::with('oportunidad')
        ->where('user_id', $usuario->id)
        ->where('estado', 'aceptado')
        ->where('asistio', true)
        ->whereNotNull('certificado_codigo')
        ->whereNotNull('certificado_emitido_at')
        ->latest()
        ->get();

    $totalSinLeer = $usuario->unreadNotifications()->count();

    /*
    |--------------------------------------------------------------------------
    | TARJETAS ESTADISTICAS
    |--------------------------------------------------------------------------
    */

    $tarjetas = [
        [
            'Postulaciones',
            $estadisticasVoluntario['postulaciones'] ?? 0,
            'clipboard-check',
            'Solicitudes registradas'
        ],
        [
            'Aceptadas',
            $estadisticasVoluntario['aceptadas'] ?? 0,
            'check-circle',
            'Solicitudes aprobadas'
        ],
        [
            'Pendientes',
            $estadisticasVoluntario['pendientes'] ?? 0,
            'hourglass-split',
            'Esperando respuesta'
        ],
        [
            'Horas verificadas',
            $horasVerificadas,
            'clock-history',
            'Tiempo de participación'
        ],
        [
            'Certificados',
            $misCertificados->count(),
            'award',
            'Constancias obtenidas'
        ],
        [
            'Favoritos',
            $estadisticasVoluntario['favoritos'] ?? 0,
            'heart',
            'Oportunidades guardadas'
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | ESTADISTICAS PARA LOS GRAFICOS
    |--------------------------------------------------------------------------
    */

    $meses = collect(range(11, 0))
        ->map(fn ($n) => now()->startOfMonth()->subMonths($n));

    $fechaInicio = $meses->first();

    $registrosMensuales = \App\Models\Postulacion::query()
        ->where('user_id', $usuario->id)
        ->where('created_at', '>=', $fechaInicio)
        ->selectRaw("
            DATE_FORMAT(created_at, '%Y-%m') AS periodo,
            COUNT(*) AS total,
            SUM(CASE WHEN estado = 'aceptado' THEN 1 ELSE 0 END) AS aceptadas
        ")
        ->groupBy('periodo')
        ->get()
        ->keyBy('periodo');

    $estados = \App\Models\Postulacion::query()
        ->where('user_id', $usuario->id)
        ->selectRaw('estado, COUNT(*) AS total')
        ->groupBy('estado')
        ->pluck('total', 'estado');

    $otrosEstados = $estados
        ->reject(fn ($cantidad, $estado) =>
            in_array($estado, ['pendiente', 'aceptado', 'rechazado'], true)
        )
        ->sum();

    $acumulado = \App\Models\Postulacion::query()
        ->where('user_id', $usuario->id)
        ->where('created_at', '<', $fechaInicio)
        ->count();

    $evolucion = [];

    foreach ($meses as $mes) {
        $acumulado += (int) (
            $registrosMensuales->get($mes->format('Y-m'))?->total ?? 0
        );

        $evolucion[] = $acumulado;
    }

    $graficos = [
        'etiquetas' => $meses
            ->map(fn ($mes) => $mes->format('m/Y'))
            ->values()
            ->all(),

        'postulaciones' => $meses
            ->map(fn ($mes) => (int) (
                $registrosMensuales->get($mes->format('Y-m'))?->total ?? 0
            ))
            ->values()
            ->all(),

        'aceptadas' => $meses
            ->map(fn ($mes) => (int) (
                $registrosMensuales->get($mes->format('Y-m'))?->aceptadas ?? 0
            ))
            ->values()
            ->all(),

        'evolucion' => $evolucion,

        'estados' => [
            (int) ($estados['pendiente'] ?? 0),
            (int) ($estados['aceptado'] ?? 0),
            (int) ($estados['rechazado'] ?? 0),
            (int) $otrosEstados,
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | CALENDARIO PERSONAL
    |--------------------------------------------------------------------------
    */

    $eventosCalendario = \App\Models\Postulacion::query()
        ->where('user_id', $usuario->id)
        ->where('created_at', '>=', $fechaInicio)
        ->selectRaw("
            DATE(created_at) AS fecha,
            COUNT(*) AS total
        ")
        ->groupBy('fecha')
        ->pluck('total', 'fecha');

@endphp

<!-- MENU PARA CELULARES -->

<div class="vh-mobile">
    <strong>VoluntHub</strong>

    <button type="button"
            id="abrirMenu"
            class="btn btn-outline-light btn-sm"
            aria-controls="sidebarVoluntario"
            aria-expanded="false">

        <i class="bi bi-list"></i> Menú

    </button>
</div>

<div class="vh-layout">

    <!-- MENU LATERAL -->

    <aside class="vh-sidebar" id="sidebarVoluntario">

        <div class="d-flex justify-content-between align-items-center">

            <div class="vh-logo">
                Volunt<span>Hub</span>
            </div>

            <button type="button"
                    id="cerrarMenu"
                    class="btn btn-sm btn-outline-light d-lg-none">
                <i class="bi bi-x-lg"></i>
            </button>

        </div>

        <p class="vh-sidebar-caption">
            PANEL DEL VOLUNTARIO
        </p>

        <nav aria-label="Menú del voluntario">

            <div class="vh-menu-label">
                PRINCIPAL
            </div>

            <a href="#inicio" class="active">
                <i class="bi bi-grid"></i>
                Mi dashboard
            </a>

            <a href="#postulaciones">
                <i class="bi bi-clipboard-check"></i>
                Mis postulaciones
            </a>

            <a href="#certificados">
                <i class="bi bi-award"></i>
                Mis certificados
            </a>

            <a href="#favoritos">
                <i class="bi bi-heart"></i>
                Mis favoritos
            </a>

            <a href="{{ route('voluntario.notificaciones') }}">
                <i class="bi bi-bell"></i>
                Notificaciones

                @if($totalSinLeer > 0)
                    <span class="badge bg-warning text-dark ms-auto">
                        {{ $totalSinLeer }}
                    </span>
                @endif
            </a>

            <div class="vh-menu-label">
                EXPLORAR
            </div>

            <a href="{{ route('voluntario.recomendaciones') }}">
                <i class="bi bi-stars"></i>
                Recomendaciones
            </a>

            <a href="{{ route('oportunidades.index') }}">
                <i class="bi bi-search"></i>
                Oportunidades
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

            <hr>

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

        <section id="inicio" class="mb-5">

            <!-- ENCABEZADO -->

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h1 class="vh-title">
                        Mi dashboard
                    </h1>

                    <p class="vh-muted mb-0">
                        Gestiona tu participación y descubre nuevas oportunidades.
                    </p>
                </div>

                <div class="d-flex align-items-center gap-3">

                    <a href="{{ route('voluntario.notificaciones') }}"
                       class="btn btn-light border position-relative"
                       aria-label="Notificaciones">

                        <i class="bi bi-bell"></i>

                        @if($totalSinLeer > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $totalSinLeer }}
                            </span>
                        @endif

                    </a>

                    <div class="vh-avatar">
                        {{ mb_strtoupper(mb_substr($usuario->name, 0, 1)) }}
                    </div>

                    <div>
                        <strong class="small">
                            {{ $usuario->name }}
                        </strong>

                        <div class="vh-muted">
                            Voluntario
                        </div>
                    </div>

                </div>

            </div>

            <!-- BIENVENIDA -->

            <div class="vh-welcome mb-4">

                <div class="small mb-2">
                    <i class="bi bi-heart-fill me-1"></i>
                    TU IMPACTO COMIENZA AQUÍ
                </div>

                <h2>
                    ¡Bienvenido, {{ $usuario->name }}!
                </h2>

                <p>
                    Cada acción cuenta. Descubre nuevas causas,
                    participa en actividades de voluntariado
                    y contribuye al bienestar de tu comunidad.
                </p>

                <a href="{{ route('oportunidades.index') }}"
                   class="btn btn-light fw-bold">

                    Explorar oportunidades
                    <i class="bi bi-arrow-right ms-2"></i>

                </a>

            </div>

            <!-- MENSAJES -->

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

            <!-- ESTADISTICAS -->

            <h2 class="vh-section-title">
                Mi participación
            </h2>

            <div class="row g-3 mb-4">

                @foreach($tarjetas as $tarjeta)

                    <div class="col-6 col-md-4">

                        <div class="vh-stat">

                            <div class="d-flex justify-content-between align-items-start gap-2">

                                <span class="vh-stat-label">
                                    {{ $tarjeta[0] }}
                                </span>

                                <span class="vh-stat-icon">
                                    <i class="bi bi-{{ $tarjeta[2] }}"></i>
                                </span>

                            </div>

                            <div class="vh-stat-number">
                                {{ $tarjeta[1] }}
                            </div>

                            <div class="vh-stat-caption">
                                {{ $tarjeta[3] }}
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            <!-- FILTROS -->

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                <h2 class="vh-section-title mb-0">
                    Mis estadísticas
                </h2>

                <div class="d-flex align-items-center gap-2">

                    <label for="filtroPeriodo" class="vh-muted">
                        Período:
                    </label>

                    <select id="filtroPeriodo" class="vh-filter">

                        <option value="3">
                            Últimos 3 meses
                        </option>

                        <option value="6" selected>
                            Últimos 6 meses
                        </option>

                        <option value="12">
                            Últimos 12 meses
                        </option>

                    </select>

                </div>

            </div>

            <!-- GRAFICOS -->

            <div class="row g-3 mb-4">

                <div class="col-12 col-xl-8">

                    <div class="vh-chart">

                        <h3>Postulaciones mensuales</h3>

                        <p>
                            Solicitudes registradas y actualmente aceptadas.
                        </p>

                        <div class="vh-chart-area">
                            <canvas id="graficoBarras"></canvas>
                        </div>

                    </div>

                </div>

                <div class="col-12 col-xl-4">

                    <div class="vh-chart">

                        <h3>Estado de postulaciones</h3>

                        <p>
                            Distribución de todo mi historial.
                        </p>

                        <div class="vh-chart-area circular"
                             id="contenedorCircular">

                            <canvas id="graficoCircular"></canvas>

                        </div>

                        <div id="sinEstados"
                             class="vh-empty"
                             style="display:none">

                            Todavía no tienes postulaciones.

                        </div>

                    </div>

                </div>

                <div class="col-12 col-xl-8">

                    <div class="vh-chart">

                        <h3>Evolución de mi participación</h3>

                        <p>
                            Total acumulado de postulaciones registradas.
                        </p>

                        <div class="vh-chart-area">
                            <canvas id="graficoLineas"></canvas>
                        </div>

                    </div>

                </div>

                <!-- CALENDARIO PERSONAL -->

                <div class="col-12 col-xl-4">

                    <div class="vh-chart">

                        <h3>Mi calendario</h3>

                        <p>Historial de postulaciones por fecha.</p>

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <button type="button"
                                    class="btn btn-sm btn-outline-success"
                                    id="mesAnterior"
                                    aria-label="Mes anterior">

                                <i class="bi bi-chevron-left"></i>

                            </button>

                            <strong id="tituloMes" class="small"></strong>

                            <button type="button"
                                    class="btn btn-sm btn-outline-success"
                                    id="mesSiguiente"
                                    aria-label="Mes siguiente">

                                <i class="bi bi-chevron-right"></i>

                            </button>

                        </div>

                        <div class="vh-calendar" id="calendarioPersonal"></div>

                        <p class="mt-3 mb-2 small">
                            <i class="bi bi-circle-fill text-success me-1"></i>
                            Día con postulaciones registradas
                        </p>

                        <a href="{{ route('calendario.index') }}"
                           class="btn btn-sm btn-outline-success w-100">

                            Ver calendario de actividades

                        </a>

                    </div>

                </div>

            </div>

            <!-- ACCESOS RAPIDOS -->

            <h2 class="vh-section-title">
                Accesos rápidos
            </h2>

            @php
                $accesos = [
                    [
                        route('voluntario.recomendaciones'),
                        'stars',
                        'Recomendaciones',
                        'Encuentra oportunidades relacionadas con tus intereses y habilidades.'
                    ],
                    [
                        route('voluntario.notificaciones'),
                        'bell',
                        'Mis notificaciones',
                        'Revisa las respuestas de las organizaciones y marca los mensajes como leídos.'
                    ],
                    [
                        '#certificados',
                        'award',
                        'Mis certificados',
                        'Consulta las constancias de participación emitidas a tu nombre.'
                    ],
                    [
                        route('calendario.index'),
                        'calendar3',
                        'Calendario',
                        'Revisa las fechas de las actividades de voluntariado.'
                    ],
                    [
                        route('mapa.index'),
                        'geo-alt',
                        'Ubicaciones',
                        'Consulta las direcciones de las oportunidades y cómo llegar.'
                    ],
                    [
                        route('impacto.index'),
                        'bar-chart-line',
                        'Impacto social',
                        'Conoce la participación y las horas verificadas.'
                    ],
                ];
            @endphp

            <div class="row g-3">

                @foreach($accesos as $acceso)

                    <div class="col-md-6 col-xl-4">

                        <a href="{{ $acceso[0] }}" class="vh-quick">

                            <i class="bi bi-{{ $acceso[1] }}"></i>

                            <strong>{{ $acceso[2] }}</strong>

                            <small>{{ $acceso[3] }}</small>

                        </a>

                    </div>

                @endforeach

            </div>

        </section>

        <!-- POSTULACIONES -->

        <section id="postulaciones" class="mb-5">

            <div class="vh-card">

                <h2 class="vh-section-title">
                    <i class="bi bi-clipboard-check me-2"></i>
                    Mis postulaciones
                </h2>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Oportunidad</th>
                                <th>Fecha de postulación</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($postulaciones as $postulacion)

                                @php
                                    $colorEstado = match($postulacion->estado) {
                                        'aceptado' => 'success',
                                        'rechazado' => 'danger',
                                        'pendiente' => 'warning',
                                        default => 'secondary'
                                    };
                                @endphp

                                <tr>

                                    <td class="fw-semibold">

                                        {{ $postulacion->oportunidad?->titulo ?? 'Oportunidad no disponible' }}

                                    </td>

                                    <td>
                                        {{ $postulacion->created_at?->format('d/m/Y') }}
                                    </td>

                                    <td>

                                        <span class="badge rounded-pill bg-{{ $colorEstado }} {{ $colorEstado === 'warning' ? 'text-dark' : '' }}">

                                            {{ ucfirst($postulacion->estado) }}

                                        </span>

                                    </td>

                                    <td>

                                        <div class="d-flex flex-wrap gap-2">

                                            @if($postulacion->oportunidad)

                                                <a href="{{ route('oportunidades.show', $postulacion->oportunidad->getKey()) }}"
                                                   class="btn btn-sm btn-outline-success">

                                                    Ver actividad

                                                </a>

                                            @endif

                                            @if($postulacion->tieneCertificado())

                                                <a href="{{ route('certificados.mostrar', $postulacion->getKey()) }}"
                                                   class="btn btn-sm btn-success">

                                                    Certificado

                                                </a>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4"
                                        class="text-center text-muted py-4">

                                        Todavía no tienes postulaciones registradas.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{ $postulaciones->links('pagination::bootstrap-5') }}

            </div>

        </section>

        <!-- CERTIFICADOS -->

        <section id="certificados" class="mb-5">

            <div class="vh-card">

                <h2 class="vh-section-title">
                    <i class="bi bi-award me-2"></i>
                    Mis certificados
                </h2>

                <p class="vh-muted mb-4">

                    Los certificados aparecen después de que la
                    organización valida tu participación y los emite.

                </p>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Actividad</th>
                                <th>Horas</th>
                                <th>Emisión</th>
                                <th>Acción</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($misCertificados as $certificado)

                                <tr>

                                    <td class="fw-semibold">

                                        {{ $certificado->oportunidad?->titulo ?? 'Actividad no disponible' }}

                                    </td>

                                    <td>
                                        {{ $certificado->horas_validadas }} h
                                    </td>

                                    <td>
                                        {{ $certificado->certificado_emitido_at?->format('d/m/Y') }}
                                    </td>

                                    <td>

                                        <a href="{{ route('certificados.mostrar', $certificado->getKey()) }}"
                                           class="btn btn-sm btn-success">

                                            <i class="bi bi-printer me-1"></i>
                                            Ver e imprimir

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4"
                                        class="text-center text-muted py-4">

                                        Todavía no tienes certificados emitidos.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

        <!-- FAVORITOS -->

        <section id="favoritos" class="mb-5">

            <h2 class="vh-section-title">
                <i class="bi bi-heart me-2"></i>
                Mis oportunidades favoritas
            </h2>

            <div class="row g-3">

                @forelse($favoritos as $favorito)

                    <div class="col-md-6 col-xl-4">

                        <div class="vh-favorite">

                            @php
                                $imagenFavorito = $favorito->imagen
                                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($favorito->imagen)
                                    : asset('img/sin-imagen.svg');
                            @endphp

                            <img src="{{ $imagenFavorito }}"
                                 alt="{{ $favorito->titulo }}"
                                 class="vh-favorite-image"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='{{ asset('img/sin-imagen.svg') }}'">

                            <div class="vh-favorite-body">

                                <span class="badge bg-success mb-3">

                                    {{ $favorito->categoria?->nombre ?? 'Voluntariado' }}

                                </span>

                                <h3>
                                    {{ $favorito->titulo }}
                                </h3>

                                <p class="vh-muted">

                                    <i class="bi bi-geo-alt me-1"></i>

                                    {{ $favorito->ubicacion }}

                                </p>

                                <p class="small">

                                    <i class="bi bi-calendar3 me-1"></i>

                                    <strong>Fecha:</strong>

                                    {{ $favorito->fecha }}

                                </p>

                                <a href="{{ route('oportunidades.show', $favorito->getKey()) }}"
                                   class="btn btn-outline-success btn-sm">

                                    Ver oportunidad

                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="vh-empty">

                            <i class="bi bi-heart fs-3 d-block mb-2"></i>

                            Aún no tienes oportunidades favoritas.

                            <div class="mt-3">

                                <a href="{{ route('oportunidades.index') }}"
                                   class="btn btn-sm btn-success">

                                    Explorar oportunidades

                                </a>

                            </div>

                        </div>

                    </div>

                @endforelse

            </div>

        </section>

        <!-- NOTIFICACIONES -->

        <section id="notificaciones" class="mb-5">

            <div class="vh-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    <div>

                        <h2 class="vh-section-title mb-1">

                            <i class="bi bi-bell me-2"></i>
                            Notificaciones recientes

                        </h2>

                        <p class="vh-muted mb-0">

                            {{ $totalSinLeer }} sin leer

                        </p>

                    </div>

                    <a href="{{ route('voluntario.notificaciones') }}"
                       class="btn btn-success">

                        Ver todas las notificaciones

                    </a>

                </div>

                @forelse($notifications as $notification)

                    <div class="vh-notification {{ !$notification->read_at ? 'unread' : '' }}">

                        @if(!$notification->read_at)

                            <span class="badge bg-success mb-2">
                                Nueva
                            </span>

                        @endif

                        <p class="mb-1 fw-semibold">

                            {{ $notification->data['mensaje']
                                ?? 'Tienes una actualización en VoluntHub.' }}

                        </p>

                        <small class="text-muted">

                            {{ $notification->created_at?->format('d/m/Y H:i') }}

                        </small>

                    </div>

                @empty

                    <div class="vh-empty">

                        No tienes notificaciones.

                    </div>

                @endforelse

            </div>

        </section>

        <footer class="text-center text-muted small py-4">

            VoluntHub — Plataforma de Voluntariado con Impacto Social

        </footer>

    </main>

</div>

<!-- LIBRERIA DE GRAFICOS -->

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | MENU RESPONSIVO
    |--------------------------------------------------------------------------
    */

    const sidebar = document.getElementById('sidebarVoluntario');
    const abrir = document.getElementById('abrirMenu');
    const cerrar = document.getElementById('cerrarMenu');

    function cerrarSidebar() {
        sidebar.classList.remove('open');
        abrir.setAttribute('aria-expanded', 'false');
    }

    abrir.addEventListener('click', function () {
        const activo = sidebar.classList.toggle('open');
        abrir.setAttribute('aria-expanded', String(activo));
    });

    cerrar.addEventListener('click', cerrarSidebar);

    sidebar.querySelectorAll('nav a').forEach(function (enlace) {

        enlace.addEventListener('click', function () {

            if (enlace.getAttribute('href').startsWith('#')) {

                sidebar.querySelectorAll('nav a').forEach(function (item) {
                    item.classList.remove('active');
                });

                enlace.classList.add('active');
            }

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

    /*
    |--------------------------------------------------------------------------
    | CALENDARIO PERSONAL
    |--------------------------------------------------------------------------
    */

    const eventos = @json($eventosCalendario);
    const calendario = document.getElementById('calendarioPersonal');
    const tituloMes = document.getElementById('tituloMes');

    const hoy = new Date();
    const fechaActual = new Date(
        hoy.getFullYear(),
        hoy.getMonth(),
        1
    );

    let fechaCalendario = new Date(fechaActual);

    const fechaMinima = new Date(
        hoy.getFullYear(),
        hoy.getMonth() - 11,
        1
    );

    const nombresMeses = [
        'Enero', 'Febrero', 'Marzo',
        'Abril', 'Mayo', 'Junio',
        'Julio', 'Agosto', 'Septiembre',
        'Octubre', 'Noviembre', 'Diciembre'
    ];

    function renderizarCalendario() {

        calendario.innerHTML = '';

        const anio = fechaCalendario.getFullYear();
        const mes = fechaCalendario.getMonth();

        tituloMes.textContent = nombresMeses[mes] + ' ' + anio;

        ['Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sá', 'Do'].forEach(function (dia) {

            const elemento = document.createElement('div');

            elemento.className = 'vh-calendar-week';
            elemento.textContent = dia;

            calendario.appendChild(elemento);

        });

        const primerDia = (
            new Date(anio, mes, 1).getDay() + 6
        ) % 7;

        const totalDias = new Date(
            anio,
            mes + 1,
            0
        ).getDate();

        for (let i = 0; i < primerDia; i++) {

            calendario.appendChild(
                document.createElement('div')
            );

        }

        for (let dia = 1; dia <= totalDias; dia++) {

            const elemento = document.createElement('div');

            elemento.className = 'vh-calendar-day';
            elemento.textContent = dia;

            const fecha = anio + '-' +
                String(mes + 1).padStart(2, '0') + '-' +
                String(dia).padStart(2, '0');

            if (
                anio === hoy.getFullYear() &&
                mes === hoy.getMonth() &&
                dia === hoy.getDate()
            ) {
                elemento.classList.add('today');
            }

            if (Number(eventos[fecha] || 0) > 0) {

                elemento.classList.add('event');

                elemento.title =
                    eventos[fecha] + ' postulaciones registradas';

                const punto = document.createElement('span');

                punto.className = 'vh-event-dot';

                elemento.appendChild(punto);

            }

            calendario.appendChild(elemento);

        }

        document.getElementById('mesAnterior').disabled =
            fechaCalendario <= fechaMinima;

        document.getElementById('mesSiguiente').disabled =
            fechaCalendario >= fechaActual;

    }

    document.getElementById('mesAnterior')
        .addEventListener('click', function () {

            if (fechaCalendario > fechaMinima) {

                fechaCalendario.setMonth(
                    fechaCalendario.getMonth() - 1
                );

                renderizarCalendario();

            }

        });

    document.getElementById('mesSiguiente')
        .addEventListener('click', function () {

            if (fechaCalendario < fechaActual) {

                fechaCalendario.setMonth(
                    fechaCalendario.getMonth() + 1
                );

                renderizarCalendario();

            }

        });

    renderizarCalendario();

    /*
    |--------------------------------------------------------------------------
    | GRAFICOS INTERACTIVOS
    |--------------------------------------------------------------------------
    */

    const datos = @json($graficos);

    if (typeof Chart === 'undefined') {

        document.querySelectorAll('.vh-chart-area')
            .forEach(function (area) {

                const aviso = document.createElement('p');

                aviso.textContent =
                    'No se pudo cargar la librería de gráficos.';

                area.appendChild(aviso);

            });

        return;

    }

    const verde = '#8cc63f';
    const oscuro = '#0d3b36';

    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#718078';

    Chart.defaults.animation.duration =
        window.matchMedia('(prefers-reduced-motion: reduce)').matches
            ? 0
            : 600;

    /*
    | GRAFICO DE BARRAS
    */

    const barras = new Chart(
        document.getElementById('graficoBarras'),
        {
            type: 'bar',

            data: {
                labels: [],
                datasets: [
                    {
                        label: 'Postulaciones',
                        data: [],
                        backgroundColor: verde,
                        borderRadius: 7,
                        maxBarThickness: 35
                    },
                    {
                        label: 'Actualmente aceptadas',
                        data: [],
                        backgroundColor: oscuro,
                        borderRadius: 7,
                        maxBarThickness: 35
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#edf2ed'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        }
    );

    /*
    | GRAFICO CIRCULAR
    */

    const totalEstados = datos.estados.reduce(
        (suma, valor) => suma + Number(valor),
        0
    );

    if (totalEstados > 0) {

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
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 8
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',

                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true
                            }
                        }
                    }
                }
            }
        );

    } else {

        document.getElementById('contenedorCircular')
            .style.display = 'none';

        document.getElementById('sinEstados')
            .style.display = 'block';

    }

    /*
    | GRAFICO DE LINEAS
    */

    const lineas = new Chart(
        document.getElementById('graficoLineas'),
        {
            type: 'line',

            data: {
                labels: [],

                datasets: [{
                    label: 'Postulaciones acumuladas',
                    data: [],
                    borderColor: oscuro,
                    backgroundColor: 'rgba(140,198,63,.18)',
                    borderWidth: 3,
                    pointBackgroundColor: verde,
                    pointBorderColor: oscuro,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    fill: true,
                    tension: .35
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#edf2ed'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        }
    );

    /*
    | FILTROS DE 3, 6 Y 12 MESES
    */

    function actualizarGraficos(meses) {

        barras.data.labels =
            datos.etiquetas.slice(-meses);

        barras.data.datasets[0].data =
            datos.postulaciones.slice(-meses);

        barras.data.datasets[1].data =
            datos.aceptadas.slice(-meses);

        barras.update();

        lineas.data.labels =
            datos.etiquetas.slice(-meses);

        lineas.data.datasets[0].data =
            datos.evolucion.slice(-meses);

        lineas.update();

    }

    const filtro = document.getElementById('filtroPeriodo');

    filtro.addEventListener('change', function () {

        actualizarGraficos(Number(this.value));

    });

    actualizarGraficos(Number(filtro.value));

});
</script>

<script defer src="{{ asset('js/vh-confirm-global.js') }}?v=1"></script>
</body>
</html>
