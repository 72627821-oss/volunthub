
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administración | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --vh-primary: #8cc63f;
            --vh-primary-hover: #7bb436;
            --vh-dark: #0d3b36;
            --vh-background: #f7faf6;
            --vh-text: #1a2b27;
            --vh-muted: #6b7c72;
            --vh-border: #e5ede5;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--vh-background);
            color: var(--vh-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .dashboard-layout {
            display: grid;
            grid-template-columns: 255px minmax(0, 1fr);
            min-height: 100vh;
        }

        .sidebar {
            background: var(--vh-dark);
            color: #fff;
            padding: 26px 17px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-logo {
            font-size: 27px;
            font-weight: 800;
            color: #fff;
            margin: 0;
        }

        .sidebar-logo span { color: var(--vh-primary); }

        .sidebar-subtitle {
            color: #b8d2c5;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 7px 0 28px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e7f3ed;
            text-decoration: none;
            border-radius: 11px;
            padding: 12px 14px;
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(140, 198, 63, .17);
            color: #fff;
        }

        .sidebar a.active {
            border-left: 3px solid var(--vh-primary);
        }

        .sidebar hr { border-color: rgba(255,255,255,.18); }

        .sidebar .logout-btn {
            border-radius: 11px;
            padding: 11px;
            font-weight: 700;
        }

        .mobile-topbar { display: none; }

        .main-content {
            min-width: 0;
            padding: 30px;
        }

        .dashboard-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 23px;
        }

        .dashboard-heading h1 {
            font-size: clamp(23px, 3vw, 31px);
            font-weight: 800;
            margin: 0;
        }

        .dashboard-heading p {
            margin: 7px 0 0;
            color: var(--vh-muted);
            font-size: 13px;
        }

        .welcome {
            background: linear-gradient(115deg, #0d3b36, #235e47);
            color: white;
            border-radius: 21px;
            padding: 27px 30px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            right: -60px;
            top: -90px;
            background: rgba(140,198,63,.12);
            pointer-events: none;
        }

        .welcome h2 {
            font-weight: 800;
            font-size: 23px;
            margin-bottom: 9px;
        }

        .welcome p {
            font-size: 13px;
            color: #d7e9dd;
            max-width: 680px;
            margin: 0;
        }

        .section-title {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .stat-card,
        .content-card,
        .chart-card {
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 18px;
            box-shadow: 0 6px 24px rgba(13, 59, 54, .045);
            height: 100%;
        }

        .stat-card {
            padding: 21px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        @media (hover: hover) {
            .stat-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 12px 28px rgba(13,59,54,.085);
            }
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--vh-muted);
        }

        .stat-symbol {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: #edf7e3;
            color: #477d22;
            font-size: 16px;
        }

        .stat-number {
            font-size: clamp(27px, 3vw, 35px);
            font-weight: 800;
            line-height: 1.1;
            color: var(--vh-dark);
        }

        .stat-caption {
            font-size: 11px;
            color: #8a998f;
            margin-top: 9px;
        }

        .chart-card {
            padding: 22px;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }

        .chart-header h3 {
            margin: 0 0 6px;
            font-size: 16px;
            font-weight: 800;
        }

        .chart-header p {
            margin: 0;
            color: var(--vh-muted);
            font-size: 12px;
        }

        .chart-area {
            position: relative;
            height: 285px;
            width: 100%;
        }

        .chart-area.donut {
            height: 260px;
        }

        .chart-area canvas {
            max-width: 100%;
        }

        .period-filter {
            border: 1px solid #dce8d9;
            border-radius: 10px;
            padding: 8px 11px;
            background: #fff;
            color: var(--vh-dark);
            font-size: 12px;
            font-weight: 700;
        }

        .chart-empty {
            display: none;
            color: var(--vh-muted);
            font-size: 13px;
            text-align: center;
            padding: 16px;
        }

        .quick-link {
            display: block;
            height: 100%;
            background: #fff;
            border: 1px solid var(--vh-border);
            border-radius: 16px;
            padding: 20px;
            text-decoration: none;
            transition: background .2s ease;
        }

        .quick-link:hover {
            background: #f1f8ec;
        }

        .quick-link strong {
            display: block;
            color: var(--vh-dark);
            margin-bottom: 9px;
            font-size: 14px;
        }

        .quick-link small {
            color: var(--vh-muted);
            line-height: 1.6;
        }

        .content-card {
            padding: 24px;
            height: auto;
        }

        .search-box {
            background: #f7faf6;
            border: 1px solid var(--vh-border);
            border-radius: 13px;
            padding: 17px;
            margin-bottom: 20px;
        }

        .form-control,
        .form-select {
            border: 1px solid #dce7dd;
            border-radius: 10px;
            min-height: 41px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--vh-primary);
            box-shadow: 0 0 0 3px rgba(140,198,63,.15);
        }

        .btn-success {
            background: var(--vh-primary) !important;
            border-color: var(--vh-primary) !important;
            color: #182a16 !important;
            font-weight: 700;
        }

        .btn-success:hover {
            background: var(--vh-primary-hover) !important;
            border-color: var(--vh-primary-hover) !important;
        }

        .btn-outline-success {
            color: #38752e;
            border-color: #a9cf9b;
        }

        .btn-outline-success:hover {
            background: var(--vh-primary);
            border-color: var(--vh-primary);
            color: #182a16;
        }

        .table {
            font-size: 13px;
            vertical-align: middle;
        }

        .table th {
            background: #f1f8ed;
            color: #35543a;
            font-size: 12px;
            white-space: nowrap;
            padding: 14px;
        }

        .table td {
            padding: 13px 14px;
            border-color: #eef2ed;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }

        .action-buttons form {
            display: inline;
            margin: 0;
        }

        .action-buttons .btn {
            border-radius: 8px;
            font-size: 12px;
        }

        .status-pill {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-pill.success {
            background: #e8f5de;
            color: #357b2a;
        }

        .status-pill.pending {
            background: #fff3d7;
            color: #936400;
        }

        .status-pill.closed {
            background: #ecefec;
            color: #62736a;
        }

        .category-editor {
            min-width: 240px;
            max-width: 340px;
        }

        .category-editor summary {
            cursor: pointer;
        }

        .pagination {
            flex-wrap: wrap;
            gap: 3px;
        }

        .page-link {
            color: #366c33;
        }

        .page-item.active .page-link {
            background: var(--vh-primary);
            border-color: var(--vh-primary);
            color: #152516;
        }

        .page-footer {
            text-align: center;
            font-size: 12px;
            color: var(--vh-muted);
            padding: 26px 10px;
        }

        section[id] {
            scroll-margin-top: 25px;
        }

        @media (max-width: 991.98px) {
            .dashboard-layout {
                grid-template-columns: 1fr;
            }

            .mobile-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                background: var(--vh-dark);
                color: white;
                padding: 13px 17px;
                position: sticky;
                top: 0;
                z-index: 1050;
            }

            .mobile-topbar strong {
                font-size: 19px;
            }

            .mobile-topbar button {
                border: 1px solid #aac5b2;
                border-radius: 9px;
                padding: 7px 12px;
                background: transparent;
                color: white;
            }

            .sidebar {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: min(300px, 85vw);
                height: 100dvh;
                z-index: 1100;
                box-shadow: 10px 0 35px rgba(0,0,0,.18);
            }

            .sidebar.open {
                display: block;
            }

            .main-content {
                padding: 24px 18px;
            }
        }

        @media (max-width: 575.98px) {
            .main-content {
                padding: 17px 12px;
            }

            .welcome {
                padding: 21px 19px;
                border-radius: 16px;
            }

            .welcome h2 {
                font-size: 20px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-number {
                font-size: 27px;
            }

            .stat-label {
                font-size: 11px;
            }

            .stat-symbol {
                width: 31px;
                height: 31px;
            }

            .chart-card,
            .content-card {
                padding: 16px;
                border-radius: 15px;
            }

            .chart-area {
                height: 250px;
            }

            .chart-area.donut {
                height: 240px;
            }

            .table {
                font-size: 12px;
            }

            .section-title {
                font-size: 17px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition: none !important;
            }
        }
    
/* VOLUNTHUB-PANELES-RESPONSIVE-2026 */
.main-content,
.main-content > *,
.dashboard-layout,
.content-card,
.chart-card {
    min-width: 0;
}

.main-content .table-responsive {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.main-content .table {
    min-width: 640px;
}

.main-content canvas,
.chart-area canvas {
    max-width: 100%;
}

@media(max-width:991.98px) {
    .dashboard-layout {
        grid-template-columns: minmax(0, 1fr);
    }

    .main-content {
        width: 100%;
        min-width: 0;
        margin-left: 0;
    }

    .dashboard-heading {
        flex-wrap: wrap;
        gap: 12px;
    }
}

@media(max-width:575.98px) {
    .main-content {
        padding: 17px 12px;
    }

    .content-card,
    .chart-card {
        max-width: 100%;
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .search-box {
        max-width: 100%;
    }
}
/* FIN-VOLUNTHUB-PANELES-RESPONSIVE-2026 */
</style>
<link rel="stylesheet" href="{{ asset('css/vh-confirm-global.css') }}?v=1">
</head>

<body>

@php
    $resumen = [
        ['Voluntarios', $estadisticas['voluntarios'] ?? 0, '👥'],
        ['Organizaciones', $estadisticas['organizaciones'] ?? 0, '🏢'],
        ['Organizaciones aprobadas', $estadisticas['organizaciones_aprobadas'] ?? 0, '✓'],
        ['Organizaciones pendientes', $estadisticas['organizaciones_pendientes'] ?? 0, '⏳'],
        ['Oportunidades', $estadisticas['oportunidades'] ?? 0, '🌱'],
        ['Postulaciones pendientes', $estadisticas['postulaciones_pendientes'] ?? 0, '📋'],
        ['Categorías', $estadisticas['categorias'] ?? 0, '▦'],
    ];
@endphp

<!-- BARRA SUPERIOR MOVIL -->
<div class="mobile-topbar">
    <strong>VoluntHub</strong>
    <button type="button" id="abrirMenu" aria-controls="menuAdmin" aria-expanded="false">
        ☰ Menú
    </button>
</div>

<div class="dashboard-layout">

    <!-- BARRA LATERAL -->
    <aside class="sidebar" id="menuAdmin">

        <div class="d-flex justify-content-between align-items-center mb-1">
            <h2 class="sidebar-logo">Volunt<span>Hub</span></h2>

            <button type="button"
                    id="cerrarMenu"
                    class="btn btn-sm btn-outline-light d-lg-none">
                ✕
            </button>
        </div>

        <p class="sidebar-subtitle">PANEL DE ADMINISTRACIÓN</p>

        <nav aria-label="Navegación del administrador">
            <a href="#inicio" class="active">▦ Dashboard</a>
            <a href="#usuarios">👥 Voluntarios</a>
            <a href="#organizaciones">🏢 Organizaciones</a>
            <a href="#oportunidades">🌱 Oportunidades</a>
            <a href="#categorias">▤ Categorías</a>

            <hr>

            <a href="{{ route('admin.reportes') }}">📊 Reportes administrativos</a>
            <a href="{{ route('impacto.index') }}">📈 Impacto social</a>
            <a href="{{ route('calendario.index') }}">📅 Calendario</a>
            <a href="{{ route('mapa.index') }}">📍 Ubicaciones</a>
            <a href="{{ route('home') }}">⌂ Página principal</a>
        </nav>

        <hr>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-light w-100 logout-btn">
                Cerrar sesión
            </button>
        </form>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-content">

        <!-- DASHBOARD -->
        <section id="inicio" class="mb-5">

            <div class="dashboard-heading">
                <div>
                    <h1>Centro de control</h1>
                    <p>Información actualizada de la plataforma VoluntHub.</p>
                </div>

                <a href="{{ route('admin.reportes') }}"
                   class="btn btn-outline-success rounded-3">
                    Ver reportes
                </a>
            </div>

            <div class="welcome">
                <h2>Bienvenido, {{ auth()->user()->name }}.</h2>
                <p>
                    Administra tu comunidad, supervisa las oportunidades
                    y consulta los indicadores de participación social.
                </p>
            </div>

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
                    <strong>Revisa los siguientes datos:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- TARJETAS ESTADISTICAS -->
            <h2 class="section-title">Resumen general</h2>

            <div class="row g-3 mb-4">
                @foreach($resumen as $tarjeta)
                    <div class="col-6 col-md-4 col-xl-3">
                        <div class="stat-card">

                            <div class="stat-top">
                                <span class="stat-label">
                                    {{ $tarjeta[0] }}
                                </span>

                                <span class="stat-symbol" aria-hidden="true">
                                    {{ $tarjeta[2] }}
                                </span>
                            </div>

                            <div class="stat-number">
                                {{ number_format($tarjeta[1]) }}
                            </div>

                            <div class="stat-caption">
                                Registros actuales
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            <!-- GRAFICOS -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h2 class="section-title mb-0">Análisis estadístico</h2>

                <div class="d-flex align-items-center gap-2">
                    <label for="filtroPeriodo" class="small text-muted">
                        Período:
                    </label>

                    <select id="filtroPeriodo"
                            class="period-filter"
                            aria-label="Período de los gráficos">
                        <option value="3">Últimos 3 meses</option>
                        <option value="6" selected>Últimos 6 meses</option>
                        <option value="12">Últimos 12 meses</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">

                <!-- BARRAS -->
                <div class="col-12 col-xl-8">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <h3>Postulaciones y oportunidades</h3>
                                <p>Comparación de registros por mes</p>
                            </div>
                        </div>

                        <div class="chart-area">
                            <canvas id="graficoBarras"
                                    role="img"
                                    aria-label="Gráfico de barras de postulaciones y oportunidades"></canvas>
                        </div>
                    </div>
                </div>

                <!-- CIRCULAR -->
                <div class="col-12 col-xl-4">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <h3>Estados de postulaciones</h3>
                                <p>Distribución del historial completo</p>
                            </div>
                        </div>

                        <div class="chart-area donut">
                            <canvas id="graficoCircular"
                                    role="img"
                                    aria-label="Gráfico circular de estados de postulaciones"></canvas>
                        </div>

                        <p id="sinEstados"
                           class="chart-empty">
                            Todavía no existen postulaciones para mostrar.
                        </p>
                    </div>
                </div>

                <!-- LINEAS -->
                <div class="col-12">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <h3>Crecimiento de voluntarios</h3>
                                <p>Nuevos registros mensuales de voluntarios</p>
                            </div>
                        </div>

                        <div class="chart-area">
                            <canvas id="graficoLineas"
                                    role="img"
                                    aria-label="Gráfico de líneas de nuevos voluntarios por mes"></canvas>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ACCESOS RAPIDOS -->
            <h2 class="section-title">Módulos de la plataforma</h2>

            <div class="row g-3">
                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('admin.reportes') }}" class="quick-link">
                        <strong>📊 Reportes administrativos</strong>
                        <small>
                            Consulta estadísticas, horas verificadas,
                            certificados y exportaciones CSV.
                        </small>
                    </a>
                </div>

                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('impacto.index') }}" class="quick-link">
                        <strong>🌱 Impacto social</strong>
                        <small>
                            Consulta las participaciones,
                            las horas verificadas y los certificados emitidos.
                        </small>
                    </a>
                </div>

                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('calendario.index') }}" class="quick-link">
                        <strong>📅 Calendario</strong>
                        <small>
                            Revisa las oportunidades y actividades
                            organizadas por fecha.
                        </small>
                    </a>
                </div>

                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('mapa.index') }}" class="quick-link">
                        <strong>📍 Ubicaciones</strong>
                        <small>
                            Consulta los lugares de las actividades
                            y sus enlaces a Google Maps.
                        </small>
                    </a>
                </div>

                <div class="col-md-6 col-xl-4">
                    <a href="#usuarios" class="quick-link">
                        <strong>👥 Gestión de voluntarios</strong>
                        <small>
                            Busca voluntarios, consulta sus datos
                            y administra sus cuentas.
                        </small>
                    </a>
                </div>

                <div class="col-md-6 col-xl-4">
                    <a href="#organizaciones" class="quick-link">
                        <strong>🏢 Gestión de organizaciones</strong>
                        <small>
                            Consulta organizaciones registradas
                            y aprueba solicitudes pendientes.
                        </small>
                    </a>
                </div>
            </div>
        </section>

        <!-- GESTION DE VOLUNTARIOS -->
        <section id="usuarios" class="mb-5">
            <div class="content-card">

                <h2 class="section-title">Gestión de voluntarios</h2>

                <div class="search-box">
                    <form method="GET"
                          action="{{ route('admin.index') }}"
                          class="row g-2">

                        <div class="col-md-9">
                            <input type="text"
                                   name="buscar_usuarios"
                                   class="form-control"
                                   placeholder="Buscar por nombre, correo o teléfono"
                                   value="{{ $buscarUsuarios ?? '' }}">
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success w-100">
                                Buscar voluntario
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($usuarios as $usuario)
                                <tr>
                                    <td><strong>{{ $usuario->name }}</strong></td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>{{ $usuario->telefono ?? 'No registrado' }}</td>
                                    <td>{{ $usuario->created_at?->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.usuarios.show', $usuario->getKey()) }}"
                                               class="btn btn-sm btn-outline-success">
                                                Ver y editar
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('admin.usuarios.destroy', $usuario->getKey()) }}"
                                                  data-vh-confirm="&#191;Seguro que deseas eliminar este voluntario? Esta acci&#243;n no se puede deshacer.">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"
                                        class="text-center text-muted py-4">
                                        No se encontraron voluntarios.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $usuarios->appends(request()->except('pagina_usuarios'))->links('pagination::bootstrap-5') }}
            </div>
        </section>

        <!-- GESTION DE ORGANIZACIONES -->
        <section id="organizaciones" class="mb-5">
            <div class="content-card">

                <h2 class="section-title">Gestión de organizaciones</h2>

                <div class="search-box">
                    <form method="GET"
                          action="{{ route('admin.index') }}"
                          class="row g-2">

                        <div class="col-md-6">
                            <input type="text"
                                   name="buscar_organizaciones"
                                   class="form-control"
                                   placeholder="Buscar por nombre, correo o RUC"
                                   value="{{ $buscarOrganizaciones ?? '' }}">
                        </div>

                        <div class="col-md-3">
                            <select name="estado_organizacion"
                                    class="form-select">
                                <option value=""
                                    @selected(($estadoOrganizacion ?? '') === '')>
                                    Todos los estados
                                </option>
                                <option value="aprobada"
                                    @selected(($estadoOrganizacion ?? '') === 'aprobada')>
                                    Aprobadas
                                </option>
                                <option value="pendiente"
                                    @selected(($estadoOrganizacion ?? '') === 'pendiente')>
                                    Pendientes
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success w-100">
                                Buscar organización
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Organización</th>
                                <th>Responsable</th>
                                <th>Correo</th>
                                <th>RUC</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($organizaciones as $organizacion)
                                <tr>
                                    <td>
                                        <strong>
                                            {{ $organizacion->nombre_organizacion ?: $organizacion->name }}
                                        </strong>
                                    </td>

                                    <td>{{ $organizacion->name }}</td>
                                    <td>{{ $organizacion->email }}</td>
                                    <td>{{ $organizacion->ruc ?? '-' }}</td>

                                    <td>
                                        @if($organizacion->organizacion_aprobada)
                                            <span class="status-pill success">
                                                Aprobada
                                            </span>
                                        @else
                                            <span class="status-pill pending">
                                                Pendiente
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.usuarios.show', $organizacion->getKey()) }}"
                                               class="btn btn-sm btn-outline-success">
                                                Ver detalles
                                            </a>

                                            @unless($organizacion->organizacion_aprobada)
                                                <form method="POST"
                                                      action="{{ route('admin.organizaciones.aprobar', $organizacion->getKey()) }}">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-success">
                                                        Aprobar
                                                    </button>
                                                </form>
                                            @endunless

                                            <form method="POST"
                                                  action="{{ route('admin.organizaciones.destroy', $organizacion->getKey()) }}"
                                                  data-vh-confirm="&#191;Seguro que deseas eliminar esta organizaci&#243;n? Esta acci&#243;n no se puede deshacer.">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="text-center text-muted py-4">
                                        No se encontraron organizaciones.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $organizaciones->appends(request()->except('pagina_organizaciones'))->links('pagination::bootstrap-5') }}
            </div>
        </section>

        <!-- SUPERVISION DE OPORTUNIDADES -->
        <section id="oportunidades" class="mb-5">
            <div class="content-card">

                <h2 class="section-title">Supervisión de oportunidades</h2>

                <div class="search-box">
                    <form method="GET"
                          action="{{ route('admin.index') }}"
                          class="row g-2">

                        <div class="col-md-9">
                            <input type="text"
                                   name="buscar_oportunidades"
                                   class="form-control"
                                   placeholder="Buscar por título, ubicación o estado"
                                   value="{{ $buscarOportunidades ?? '' }}">
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success w-100">
                                Buscar oportunidad
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Oportunidad</th>
                                <th>Ubicación</th>
                                <th>Fecha</th>
                                <th>Cupos</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($oportunidades as $oportunidad)
                                <tr>
                                    <td>
                                        <strong>{{ $oportunidad->titulo }}</strong>
                                    </td>

                                    <td>{{ $oportunidad->ubicacion }}</td>
                                    <td>{{ $oportunidad->fecha }}</td>
                                    <td>{{ $oportunidad->cupos }}</td>

                                    <td>
                                        <span class="status-pill {{ $oportunidad->estado === 'disponible' ? 'success' : 'closed' }}">
                                            {{ ucfirst($oportunidad->estado ?? 'Sin estado') }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('oportunidades.show', $oportunidad->getKey()) }}"
                                               class="btn btn-sm btn-outline-success">
                                                Detalles
                                            </a>

                                            @if($oportunidad->ubicacion)
                                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($oportunidad->ubicacion) }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="btn btn-sm btn-outline-secondary">
                                                    Mapa
                                                </a>
                                            @endif

                                            <form method="POST"
                                                  action="{{ route('admin.oportunidades.estado', $oportunidad->getKey()) }}">
                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden"
                                                       name="estado"
                                                       value="{{ $oportunidad->estado === 'disponible' ? 'cerrada' : 'disponible' }}">

                                                <button type="submit"
                                                        class="btn btn-sm {{ $oportunidad->estado === 'disponible' ? 'btn-warning' : 'btn-success' }}">
                                                    {{ $oportunidad->estado === 'disponible' ? 'Cerrar' : 'Reabrir' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="text-center text-muted py-4">
                                        No se encontraron oportunidades.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $oportunidades->appends(request()->except('pagina_oportunidades'))->links('pagination::bootstrap-5') }}
            </div>
        </section>

        <!-- CATEGORIAS -->
        <section id="categorias" class="mb-5">
            <div class="content-card">

                <h2 class="section-title">Administración de categorías</h2>

                <p class="text-muted small">
                    Clasifica las oportunidades de voluntariado y administra
                    las categorías existentes.
                </p>

                <div class="search-box mb-4">
                    <h3 class="fs-6 fw-bold mb-3">
                        Crear nueva categoría
                    </h3>

                    <form method="POST"
                          action="{{ route('admin.categorias.store') }}">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="nuevaCategoria"
                                       class="form-label">
                                    Nombre
                                </label>

                                <input type="text"
                                       id="nuevaCategoria"
                                       name="nombre"
                                       class="form-control"
                                       maxlength="100"
                                       placeholder="Ejemplo: Medio ambiente"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="nuevaDescripcion"
                                       class="form-label">
                                    Descripción
                                </label>

                                <input type="text"
                                       id="nuevaDescripcion"
                                       name="descripcion"
                                       class="form-control"
                                       maxlength="500"
                                       placeholder="Descripción opcional">
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit"
                                        class="btn btn-success w-100">
                                    Crear
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($categorias as $categoria)
                                <tr>
                                    <td>
                                        <strong>{{ $categoria->nombre }}</strong>
                                    </td>

                                    <td>
                                        {{ $categoria->descripcion ?? 'Sin descripción' }}
                                    </td>

                                    <td>
                                        <details class="category-editor mb-2">
                                            <summary class="btn btn-sm btn-outline-success">
                                                Editar
                                            </summary>

                                            <form method="POST"
                                                  action="{{ route('admin.categorias.update', $categoria->getKey()) }}"
                                                  class="border rounded-3 p-3 mt-2">
                                                @csrf
                                                @method('PUT')

                                                <label class="form-label">
                                                    Nombre
                                                </label>

                                                <input type="text"
                                                       name="nombre"
                                                       class="form-control mb-2"
                                                       maxlength="100"
                                                       value="{{ $categoria->nombre }}"
                                                       required>

                                                <label class="form-label">
                                                    Descripción
                                                </label>

                                                <textarea name="descripcion"
                                                          class="form-control mb-3"
                                                          rows="2"
                                                          maxlength="500">{{ $categoria->descripcion }}</textarea>

                                                <button type="submit"
                                                        class="btn btn-success btn-sm">
                                                    Guardar cambios
                                                </button>
                                            </form>
                                        </details>

                                        <form method="POST"
                                              action="{{ route('admin.categorias.destroy', $categoria->getKey()) }}"
                                              data-vh-confirm="&#191;Seguro que deseas eliminar esta categor&#237;a? Esta acci&#243;n no se puede deshacer.">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3"
                                        class="text-center text-muted py-4">
                                        No existen categorías registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $categorias->appends(request()->except('pagina_categorias'))->links('pagination::bootstrap-5') }}
            </div>
        </section>

        <footer class="page-footer">
            VoluntHub — Panel de Administración
        </footer>

    </main>
</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // MENU MOVIL
    const menu = document.getElementById('menuAdmin');
    const abrir = document.getElementById('abrirMenu');
    const cerrar = document.getElementById('cerrarMenu');

    function cerrarSidebar() {
        menu.classList.remove('open');
        abrir.setAttribute('aria-expanded', 'false');
    }

    abrir.addEventListener('click', function () {
        const abierto = menu.classList.toggle('open');
        abrir.setAttribute('aria-expanded', String(abierto));
    });

    cerrar.addEventListener('click', cerrarSidebar);

    menu.querySelectorAll('a').forEach(function (enlace) {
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

    // DATOS REALES DESDE EL CONTROLADOR
    const datos = @json($graficos);

    if (typeof Chart === 'undefined') {
        document.querySelectorAll('.chart-area').forEach(function (elemento) {
            elemento.insertAdjacentHTML(
                'beforeend',
                '<p class="text-muted small">No se pudo cargar la librería de gráficos.</p>'
            );
        });
        return;
    }

    const verde = '#8cc63f';
    const verdeOscuro = '#0d3b36';
    const verdeSuave = 'rgba(140, 198, 63, 0.18)';
    const gris = '#9aa8a0';

    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#6b7c72';

    // BARRAS
    const graficoBarras = new Chart(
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
                        maxBarThickness: 28
                    },
                    {
                        label: 'Oportunidades',
                        data: [],
                        backgroundColor: verdeOscuro,
                        borderRadius: 7,
                        maxBarThickness: 28
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#edf2ed' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        }
    );

    // ESTADOS DE POSTULACIONES
    const estados = datos.estados.map(Number);
    const totalEstados = estados.reduce((a, b) => a + b, 0);

    let graficoCircular = null;

    if (totalEstados > 0) {
        graficoCircular = new Chart(
            document.getElementById('graficoCircular'),
            {
                type: 'doughnut',
                data: {
                    labels: ['Pendientes', 'Aceptadas', 'Rechazadas'],
                    datasets: [{
                        data: estados,
                        backgroundColor: ['#efb75e', verde, gris],
                        borderColor: '#ffffff',
                        borderWidth: 3,
                        hoverOffset: 6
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
        document.getElementById('graficoCircular').style.display = 'none';
        document.getElementById('sinEstados').style.display = 'block';
    }

    // LINEAS
    const graficoLineas = new Chart(
        document.getElementById('graficoLineas'),
        {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: 'Voluntarios nuevos',
                    data: [],
                    borderColor: verdeOscuro,
                    backgroundColor: verdeSuave,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointBackgroundColor: verde,
                    fill: true,
                    tension: 0.35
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
                        ticks: { precision: 0 },
                        grid: { color: '#edf2ed' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        }
    );

    // FILTRO INTERACTIVO: 3, 6 O 12 MESES
    function actualizarGraficos(cantidadMeses) {
        const inicio = -cantidadMeses;

        graficoBarras.data.labels = datos.etiquetas.slice(inicio);
        graficoBarras.data.datasets[0].data =
            datos.postulaciones.slice(inicio);
        graficoBarras.data.datasets[1].data =
            datos.oportunidades.slice(inicio);
        graficoBarras.update();

        graficoLineas.data.labels = datos.etiquetas.slice(inicio);
        graficoLineas.data.datasets[0].data =
            datos.voluntarios.slice(inicio);
        graficoLineas.update();
    }

    const filtroPeriodo = document.getElementById('filtroPeriodo');

    filtroPeriodo.addEventListener('change', function () {
        actualizarGraficos(Number(this.value));
    });

    actualizarGraficos(Number(filtroPeriodo.value));

});
</script>

<script defer src="{{ asset('js/vh-confirm-global.js') }}?v=1"></script>
</body>
</html>
