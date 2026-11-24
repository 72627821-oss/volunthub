<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Panel del Voluntario | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f3f7f4;
            font-family: Arial, sans-serif;
            color: #26372e;
            margin: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        .sidebar {
            background: #14532d;
            color: white;
            min-height: 100vh;
            padding: 26px 18px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #e8f5e9;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background: #166534;
            color: white;
        }

        .main-content {
            padding: 34px;
        }

        .welcome {
            background: linear-gradient(125deg, #14532d, #16a34a);
            padding: 30px;
            border-radius: 20px;
            color: white;
        }

        .stat-card,
        .content-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .stat-card {
            height: 100%;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #15803d;
        }

        .quick-link {
            display: block;
            color: #14532d;
            background: #f0fdf4;
            border: 1px solid #d2ead8;
            border-radius: 14px;
            padding: 20px;
            text-decoration: none;
            height: 100%;
            transition: .2s;
        }

        .quick-link:hover {
            color: #14532d;
            background: #dcfce7;
            transform: translateY(-2px);
        }

        .quick-link strong {
            display: block;
            margin-bottom: 8px;
        }

        .table th {
            background: #ecfdf5;
        }

        .favorite-card {
            border: 1px solid #e1e8e3;
            border-radius: 14px;
            padding: 22px;
            height: 100%;
            background: white;
        }

        .notification-item {
            border: 1px solid #e2e8e4;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
        }

        .notification-unread {
            background: #ecfdf5;
            border-color: #86efac;
        }

        @media(max-width:767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 18px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">
</head>

<body class="vh-app">

@php
    $usuario = auth()->user();

    $horasVerificadas = \App\Models\Postulacion::where(
        'user_id', $usuario->id
    )
        ->where('estado', 'aceptado')
        ->where('asistio', true)
        ->sum('horas_validadas');

    $misCertificados = \App\Models\Postulacion::with(
        'oportunidad'
    )
        ->where('user_id', $usuario->id)
        ->where('estado', 'aceptado')
        ->where('asistio', true)
        ->whereNotNull('certificado_codigo')
        ->whereNotNull('certificado_emitido_at')
        ->latest()
        ->get();

    $totalSinLeer = $usuario->unreadNotifications()
        ->count();
@endphp

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar">

            <div class="logo">
                VoluntHub
            </div>

            <p class="small text-white-50">
                PANEL DEL VOLUNTARIO
            </p>

            <nav>

                <a href="#inicio">
                    Mi dashboard
                </a>

                <a href="#postulaciones">
                    Mis postulaciones
                </a>

                <a href="#certificados">
                    Mis certificados
                </a>

                <a href="#favoritos">
                    Mis favoritos
                </a>

                <a href="{{ route('voluntario.notificaciones') }}">
                    Notificaciones

                    @if($totalSinLeer > 0)
                        <span class="badge bg-warning text-dark">
                            {{ $totalSinLeer }}
                        </span>
                    @endif
                </a>

                <hr>

                <a href="{{ route('voluntario.recomendaciones') }}">
                    Recomendaciones
                </a>

                <a href="{{ route('oportunidades.index') }}">
                    Explorar oportunidades
                </a>

                <a href="{{ route('calendario.index') }}">
                    Calendario
                </a>

                <a href="{{ route('mapa.index') }}">
                    Ubicaciones
                </a>

                <a href="{{ route('impacto.index') }}">
                    Impacto social
                </a>

                <a href="{{ route('home') }}">
                    Página principal
                </a>

            </nav>

            <hr>

            <form action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="btn btn-light w-100">
                    Cerrar sesión
                </button>

            </form>

        </aside>

        <main class="col-md-9 col-lg-10 main-content">

            <!-- BIENVENIDA -->

            <section id="inicio" class="mb-5">

                <div class="welcome mb-4">

                    <h2 class="fw-bold">
                        ¡Bienvenido, {{ $usuario->name }}!
                    </h2>

                    <p>
                        Descubre oportunidades, participa
                        en actividades y conoce tu impacto
                        en la comunidad.
                    </p>

                    <a href="{{ route('oportunidades.index') }}"
                       class="btn btn-light">
                        Explorar oportunidades
                    </a>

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
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- ESTADISTICAS -->

                <h4 class="fw-bold mb-3">
                    Mi participación
                </h4>

                @php
                    $tarjetas = [
                        [
                            'Postulaciones',
                            $estadisticasVoluntario['postulaciones'] ?? 0
                        ],
                        [
                            'Aceptadas',
                            $estadisticasVoluntario['aceptadas'] ?? 0
                        ],
                        [
                            'Pendientes',
                            $estadisticasVoluntario['pendientes'] ?? 0
                        ],
                        [
                            'Horas verificadas',
                            $horasVerificadas
                        ],
                        [
                            'Certificados',
                            $misCertificados->count()
                        ],
                        [
                            'Favoritos',
                            $estadisticasVoluntario['favoritos'] ?? 0
                        ],
                    ];
                @endphp

                <div class="row g-3 mb-5">

                    @foreach($tarjetas as $tarjeta)

                        <div class="col-6 col-xl-4">

                            <div class="card stat-card">

                                <div class="card-body p-4">

                                    <p class="text-muted small mb-2">
                                        {{ $tarjeta[0] }}
                                    </p>

                                    <div class="stat-number">
                                        {{ $tarjeta[1] }}
                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <!-- ACCESOS RAPIDOS -->

                <h4 class="fw-bold mb-3">
                    Accesos rápidos
                </h4>

                <div class="row g-3">

                    <div class="col-md-6 col-xl-4">
                        <a href="{{ route('voluntario.recomendaciones') }}"
                           class="quick-link">

                            <strong>
                                Recomendaciones
                            </strong>

                            <small>
                                Encuentra oportunidades relacionadas
                                con tus intereses y habilidades.
                            </small>

                        </a>
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <a href="{{ route('voluntario.notificaciones') }}"
                           class="quick-link">

                            <strong>
                                Mis notificaciones
                            </strong>

                            <small>
                                Revisa las respuestas de las
                                organizaciones y marca los
                                mensajes como leídos.
                            </small>

                        </a>
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <a href="#certificados"
                           class="quick-link">

                            <strong>
                                Mis certificados
                            </strong>

                            <small>
                                Consulta las constancias de
                                participación emitidas a tu nombre.
                            </small>

                        </a>
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <a href="{{ route('calendario.index') }}"
                           class="quick-link">

                            <strong>
                                Calendario
                            </strong>

                            <small>
                                Revisa las fechas de las
                                actividades de voluntariado.
                            </small>

                        </a>
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <a href="{{ route('mapa.index') }}"
                           class="quick-link">

                            <strong>
                                Ubicaciones
                            </strong>

                            <small>
                                Consulta las direcciones de
                                las oportunidades y cómo llegar.
                            </small>

                        </a>
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <a href="{{ route('impacto.index') }}"
                           class="quick-link">

                            <strong>
                                Impacto social
                            </strong>

                            <small>
                                Conoce la participación
                                y las horas verificadas.
                            </small>

                        </a>
                    </div>

                </div>

            </section>

            <!-- POSTULACIONES -->

            <section id="postulaciones" class="mb-5">

                <div class="card content-card">

                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-4">
                            Mis postulaciones
                        </h4>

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
                                        $colorEstado = match(
                                            $postulacion->estado
                                        ) {
                                            'aceptado' => 'success',
                                            'rechazado' => 'danger',
                                            'pendiente' => 'warning',
                                            default => 'secondary'
                                        };
                                    @endphp

                                    <tr>

                                        <td>
                                            {{ $postulacion->oportunidad?->titulo ?? 'Oportunidad no disponible' }}
                                        </td>

                                        <td>
                                            {{ $postulacion->created_at?->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            <span class="badge bg-{{ $colorEstado }}">
                                                {{ ucfirst($postulacion->estado) }}
                                            </span>
                                        </td>

                                        <td>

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

                </div>

            </section>

            <!-- CERTIFICADOS -->

            <section id="certificados" class="mb-5">

                <div class="card content-card">

                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-3">
                            Mis certificados
                        </h4>

                        <p class="text-muted">
                            Los certificados aparecen después
                            de que la organización valida
                            tu participación y los emite.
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

                                        <td>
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

                </div>

            </section>

            <!-- FAVORITOS -->

            <section id="favoritos" class="mb-5">

                <h4 class="fw-bold mb-4">
                    Mis oportunidades favoritas
                </h4>

                <div class="row g-3">

                    @forelse($favoritos as $favorito)

                        <div class="col-md-6 col-xl-4">

                            <div class="favorite-card">

                                <span class="badge bg-success mb-3">
                                    {{ $favorito->categoria?->nombre ?? 'Voluntariado' }}
                                </span>

                                <h5 class="fw-bold">
                                    {{ $favorito->titulo }}
                                </h5>

                                <p class="text-muted">
                                    {{ $favorito->ubicacion }}
                                </p>

                                <p class="small">
                                    <strong>Fecha:</strong>
                                    {{ $favorito->fecha }}
                                </p>

                                <a href="{{ route('oportunidades.show', $favorito->getKey()) }}"
                                   class="btn btn-outline-success btn-sm">
                                    Ver oportunidad
                                </a>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="alert alert-light border">
                                Aún no tienes oportunidades favoritas.
                            </div>

                        </div>

                    @endforelse

                </div>

            </section>

            <!-- NOTIFICACIONES RECIENTES -->

            <section id="notificaciones" class="mb-5">

                <div class="card content-card">

                    <div class="card-body p-4">

                        <div class="d-flex flex-wrap
                                    justify-content-between
                                    align-items-center gap-3 mb-4">

                            <div>
                                <h4 class="fw-bold mb-1">
                                    Notificaciones recientes
                                </h4>

                                <p class="text-muted mb-0">
                                    {{ $totalSinLeer }}
                                    sin leer
                                </p>
                            </div>

                            <a href="{{ route('voluntario.notificaciones') }}"
                               class="btn btn-success">
                                Ver todas las notificaciones
                            </a>

                        </div>

                        @forelse($notifications as $notification)

                            <div class="notification-item
                                {{ !$notification->read_at ? 'notification-unread' : '' }}">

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

                            <div class="alert alert-light border">
                                No tienes notificaciones.
                            </div>

                        @endforelse

                    </div>

                </div>

            </section>

            <footer class="text-center text-muted small py-4">
                VoluntHub — Plataforma de Voluntariado
                con Impacto Social
            </footer>

        </main>

    </div>
</div>

</body>
</html>
