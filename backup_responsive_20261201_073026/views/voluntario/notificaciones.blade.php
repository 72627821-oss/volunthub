
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Mis notificaciones | VoluntHub</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- FUENTE -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- ESTILOS GENERALES -->
    <link rel="stylesheet"
          href="{{ asset('css/volunthub-global.css') }}?v=1">

    <style>
        :root {
            --vh-green: #8cc63f;
            --vh-dark: #0d3b36;
            --vh-background: #f7faf6;
            --vh-text: #1a2b27;
            --vh-muted: #718078;
            --vh-border: #e3ece3;
        }

        * {
            box-sizing: border-box;
        }

        body.vh-app {
            margin: 0;
            background: var(--vh-background);
            color: var(--vh-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
        }

        /* CABECERA */

        .vh-navbar {
            background: var(--vh-dark);
            padding: 17px 0;
        }

        .vh-brand {
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: 800;
        }

        .vh-brand:hover {
            color: white;
        }

        .vh-brand span {
            color: var(--vh-green);
        }

        /* CONTENEDOR */

        .vh-main {
            max-width: 980px;
            margin: 0 auto;
            padding: 35px 16px 65px;
        }

        .vh-page-title {
            font-size: clamp(24px, 4vw, 31px);
            font-weight: 800;
            margin-bottom: 8px;
        }

        .vh-muted {
            color: var(--vh-muted);
            font-size: 13px;
        }

        /* RESUMEN */

        .vh-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 23px;
        }

        .vh-summary-card {
            padding: 20px;
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(13,59,54,.04);
        }

        .vh-summary-card .label {
            font-size: 12px;
            color: var(--vh-muted);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .vh-summary-card .number {
            font-weight: 800;
            font-size: 29px;
            color: var(--vh-dark);
        }

        .vh-summary-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            background: #edf7e3;
            border-radius: 11px;
            color: #5b8d35;
            font-size: 18px;
        }

        /* PANEL PRINCIPAL */

        .vh-panel {
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 6px 25px rgba(13,59,54,.045);
        }

        .vh-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .vh-toolbar h2 {
            font-size: 19px;
            font-weight: 800;
            margin: 0;
        }

        /* FILTROS */

        .vh-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 21px;
            border-bottom: 1px solid var(--vh-border);
            padding-bottom: 17px;
        }

        .vh-filter {
            border: 1px solid #d8e5d5;
            background: white;
            color: var(--vh-dark);
            border-radius: 9px;
            padding: 9px 15px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .vh-filter:hover {
            background: #f0f8e9;
        }

        .vh-filter.active {
            background: var(--vh-dark);
            color: white;
            border-color: var(--vh-dark);
        }

        /* TARJETAS DE NOTIFICACIONES */

        .vh-notification {
            position: relative;
            border: 1px solid var(--vh-border);
            border-radius: 14px;
            padding: 19px;
            margin-bottom: 13px;
            background: white;
            transition: box-shadow .2s, border-color .2s;
        }

        .vh-notification:hover {
            box-shadow: 0 6px 18px rgba(13,59,54,.06);
        }

        .vh-notification.unread {
            background: #f1f9eb;
            border-color: #b9dba9;
            border-left: 4px solid var(--vh-green);
        }

        .vh-notification-row {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .vh-notification-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #e8f5de;
            color: #528530;
            font-size: 19px;
        }

        .vh-notification-content {
            min-width: 0;
            flex: 1;
        }

        .vh-notification-text {
            font-size: 13px;
            line-height: 1.7;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .vh-notification-date {
            color: var(--vh-muted);
            font-size: 11px;
        }

        .vh-status {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .vh-status.new {
            background: #dff0d5;
            color: #417a2c;
        }

        .vh-status.read {
            background: #eef1ed;
            color: #748078;
        }

        /* BOTONES */

        .btn-success {
            background: var(--vh-green) !important;
            border-color: var(--vh-green) !important;
            color: #1c2e15 !important;
            font-weight: 700;
        }

        .btn-success:hover {
            background: #79b431 !important;
            border-color: #79b431 !important;
        }

        .btn-outline-success {
            color: #447c30;
            border-color: #a8cd98;
            font-weight: 600;
        }

        .btn-outline-success:hover {
            background: var(--vh-green);
            border-color: var(--vh-green);
            color: #192b13;
        }

        /* ESTADO VACIO */

        .vh-empty {
            text-align: center;
            border: 1px dashed #ccdccc;
            border-radius: 15px;
            padding: 45px 20px;
            background: #fafcf9;
        }

        .vh-empty i {
            font-size: 40px;
            color: #80b44c;
        }

        .vh-empty h3 {
            margin-top: 15px;
            font-size: 17px;
            font-weight: 800;
        }

        .vh-empty p {
            font-size: 13px;
            color: var(--vh-muted);
        }

        .vh-hidden {
            display: none !important;
        }

        .page-link {
            color: #477e33;
        }

        .page-item.active .page-link {
            background: var(--vh-green);
            border-color: var(--vh-green);
            color: #172913;
        }

        /* CELULARES */

        @media (max-width: 767.98px) {
            .vh-main {
                padding: 23px 12px 45px;
            }

            .vh-panel {
                padding: 17px;
                border-radius: 16px;
            }

            .vh-summary {
                gap: 9px;
            }

            .vh-summary-card {
                padding: 13px;
                border-radius: 12px;
            }

            .vh-summary-card .label {
                font-size: 10px;
            }

            .vh-summary-card .number {
                font-size: 24px;
            }

            .vh-summary-icon {
                width: 30px;
                height: 30px;
                font-size: 15px;
            }

            .vh-notification {
                padding: 15px;
            }

            .vh-notification-row {
                gap: 10px;
            }

            .vh-notification-icon {
                width: 34px;
                height: 34px;
                font-size: 15px;
            }

            .vh-toolbar {
                align-items: flex-start;
            }

            .vh-toolbar form,
            .vh-toolbar form button {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>

<body class="vh-app">

<!-- NAVBAR -->
<header class="vh-navbar">
    <div class="container d-flex align-items-center justify-content-between gap-2">

        <a href="{{ route('home') }}" class="vh-brand">
            Volunt<span>Hub</span>
        </a>

        <a href="{{ route('dashboard') }}"
           class="btn btn-light btn-sm fw-bold">
            <i class="bi bi-arrow-left me-1"></i>
            Mi dashboard
        </a>

    </div>
</header>

<main class="vh-main">

    <!-- ENCABEZADO -->
    <div class="mb-4">
        <h1 class="vh-page-title">
            <i class="bi bi-bell me-2"></i>
            Mis notificaciones
        </h1>

        <p class="vh-muted mb-0">
            Revisa los mensajes y las actualizaciones de tu actividad
            en VoluntHub.
        </p>
    </div>

    <!-- TARJETAS -->
    <div class="vh-summary">

        <div class="vh-summary-card">
            <div class="d-flex justify-content-between align-items-start gap-1">
                <div class="label">Sin leer</div>
                <span class="vh-summary-icon">
                    <i class="bi bi-bell"></i>
                </span>
            </div>

            <div class="number">
                {{ $sinLeer }}
            </div>
        </div>

        <div class="vh-summary-card">
            <div class="d-flex justify-content-between align-items-start gap-1">
                <div class="label">En esta página</div>
                <span class="vh-summary-icon">
                    <i class="bi bi-envelope"></i>
                </span>
            </div>

            <div class="number">
                {{ $notificaciones->count() }}
            </div>
        </div>

        <div class="vh-summary-card">
            <div class="d-flex justify-content-between align-items-start gap-1">
                <div class="label">Total</div>
                <span class="vh-summary-icon">
                    <i class="bi bi-collection"></i>
                </span>
            </div>

            <div class="number">
                {{ $notificaciones->total() }}
            </div>
        </div>

    </div>

    <!-- PANEL -->
    <div class="vh-panel">

        <div class="vh-toolbar">

            <div>
                <h2>Centro de notificaciones</h2>

                <p class="vh-muted mb-0 mt-1">
                    {{ $sinLeer }}
                    {{ $sinLeer == 1 ? 'mensaje sin leer' : 'mensajes sin leer' }}
                </p>
            </div>

            @if($sinLeer > 0)
                <form method="POST"
                      action="{{ route('voluntario.notificaciones.todas') }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check2-all me-1"></i>
                        Marcar todas como leídas
                    </button>
                </form>
            @endif

        </div>

        <!-- MENSAJES -->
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
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FILTROS LOCALES -->
        <div class="vh-filters" role="group" aria-label="Filtrar notificaciones">

            <button type="button"
                    class="vh-filter active"
                    data-filter="todas"
                    aria-pressed="true">
                Todas
            </button>

            <button type="button"
                    class="vh-filter"
                    data-filter="sin-leer"
                    aria-pressed="false">
                Sin leer
            </button>

            <button type="button"
                    class="vh-filter"
                    data-filter="leidas"
                    aria-pressed="false">
                Leídas
            </button>

        </div>

        <div id="listaNotificaciones">

            @forelse($notificaciones as $notificacion)

                <article class="vh-notification {{ !$notificacion->read_at ? 'unread' : '' }}"
                         data-read="{{ $notificacion->read_at ? 'true' : 'false' }}">

                    <div class="vh-notification-row">

                        <div class="vh-notification-icon">
                            <i class="bi {{ !$notificacion->read_at ? 'bi-bell-fill' : 'bi-envelope-open' }}"></i>
                        </div>

                        <div class="vh-notification-content">

                            @if(!$notificacion->read_at)
                                <span class="vh-status new">
                                    <i class="bi bi-circle-fill me-1"
                                       style="font-size:7px;"></i>
                                    Nueva
                                </span>
                            @else
                                <span class="vh-status read">
                                    <i class="bi bi-check2 me-1"></i>
                                    Leída
                                </span>
                            @endif

                            <p class="vh-notification-text mb-2">
                                {{ $notificacion->data['mensaje']
                                    ?? 'Tienes una actualización en VoluntHub.' }}
                            </p>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                                <span class="vh-notification-date">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $notificacion->created_at?->format('d/m/Y H:i') }}
                                </span>

                                @if(!$notificacion->read_at)
                                    <form method="POST"
                                          action="{{ route('voluntario.notificaciones.leida', $notificacion->id) }}">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-check2 me-1"></i>
                                            Marcar como leída
                                        </button>
                                    </form>
                                @endif

                            </div>

                        </div>
                    </div>
                </article>

            @empty

                <div class="vh-empty">
                    <i class="bi bi-bell-slash"></i>

                    <h3>No tienes notificaciones</h3>

                    <p>
                        Cuando recibas novedades sobre tus postulaciones
                        aparecerán aquí.
                    </p>

                    <a href="{{ route('oportunidades.index') }}"
                       class="btn btn-success btn-sm">
                        Explorar oportunidades
                    </a>
                </div>

            @endforelse

        </div>

        <!-- MENSAJE AL FILTRAR -->
        <div id="sinResultadosFiltro"
             class="vh-empty vh-hidden"
             aria-live="polite">
            <i class="bi bi-search"></i>
            <h3>Sin resultados en esta página</h3>
            <p class="mb-0">
                No hay notificaciones que coincidan con el filtro seleccionado.
            </p>
        </div>

        <!-- PAGINACION -->
        <div class="mt-4">
            {{ $notificaciones->links('pagination::bootstrap-5') }}
        </div>

    </div>

    <!-- VOLVER -->
    <div class="text-center mt-4">
        <a href="{{ route('dashboard') }}"
           class="btn btn-outline-success">
            <i class="bi bi-arrow-left me-1"></i>
            Volver al dashboard
        </a>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const botones = document.querySelectorAll('.vh-filter');
    const notificaciones = document.querySelectorAll('.vh-notification');
    const sinResultados = document.getElementById('sinResultadosFiltro');

    function filtrarNotificaciones(filtro) {

        let visibles = 0;

        notificaciones.forEach(function (notificacion) {

            const leida = notificacion.dataset.read === 'true';

            const mostrar =
                filtro === 'todas' ||
                (filtro === 'sin-leer' && !leida) ||
                (filtro === 'leidas' && leida);

            notificacion.classList.toggle('vh-hidden', !mostrar);

            if (mostrar) {
                visibles++;
            }
        });

        sinResultados.classList.toggle(
            'vh-hidden',
            visibles > 0 || notificaciones.length === 0
        );

        botones.forEach(function (boton) {

            const activo = boton.dataset.filter === filtro;

            boton.classList.toggle('active', activo);

            boton.setAttribute(
                'aria-pressed',
                activo ? 'true' : 'false'
            );

        });
    }

    botones.forEach(function (boton) {
        boton.addEventListener('click', function () {
            filtrarNotificaciones(this.dataset.filter);
        });
    });

});
</script>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
