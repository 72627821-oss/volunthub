
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Reportes Administrativos | VoluntHub</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #f3f7f4;
            color: #26372e;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            padding: 25px 18px;
            background: #123f28;
            color: white;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #166534;
        }

        .main-content {
            padding: 35px;
        }

        .hero {
            background: linear-gradient(120deg, #14532d, #15803d);
            padding: 32px;
            color: white;
            border-radius: 18px;
        }

        .stat-card {
            border: none;
            height: 100%;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .stat-number {
            color: #15803d;
            font-size: 31px;
            font-weight: bold;
        }

        .content-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .table th {
            background: #ecfdf5;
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

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar">

            <h3 class="fw-bold mb-4">
                VoluntHub
            </h3>

            <p class="small text-white-50">
                REPORTES ADMINISTRATIVOS
            </p>

            <nav>
                <a href="{{ route('admin.index') }}">
                    Mi dashboard
                </a>

                <a href="{{ route('admin.reportes') }}">
                    Reportes
                </a>

                <a href="{{ route('impacto.index') }}">
                    Impacto social
                </a>

                <a href="{{ route('calendario.index') }}">
                    Calendario
                </a>

                <a href="{{ route('mapa.index') }}">
                    Ubicaciones
                </a>

                <a href="{{ route('home') }}">
                    Página principal
                </a>
            </nav>

            <hr>

            <form method="POST"
                  action="{{ route('logout') }}">
                @csrf

                <button class="btn btn-light w-100">
                    Cerrar sesión
                </button>
            </form>

        </aside>

        <main class="col-md-9 col-lg-10 main-content">

            <div class="hero mb-4">

                <h2 class="fw-bold">
                    Reportes de VoluntHub
                </h2>

                <p class="mb-0">
                    Consulta los indicadores de la plataforma
                    y descarga información para tus informes.
                </p>

            </div>

            <div class="d-flex flex-wrap
                        justify-content-between
                        align-items-center gap-3 mb-4">

                <h4 class="fw-bold mb-0">
                    Indicadores generales
                </h4>

                <div class="d-flex gap-2 flex-wrap">

                    <a href="{{ route('admin.reportes.resumen') }}"
                       class="btn btn-success">
                        Descargar resumen CSV
                    </a>

                    <a href="{{ route('admin.reportes.oportunidades') }}"
                       class="btn btn-outline-success">
                        Exportar oportunidades CSV
                    </a>

                </div>
            </div>

            @php
                $tarjetas = [
                    ['Voluntarios', $estadisticas['voluntarios']],
                    ['Organizaciones', $estadisticas['organizaciones']],
                    ['Organizaciones aprobadas', $estadisticas['organizaciones_aprobadas']],
                    ['Oportunidades', $estadisticas['oportunidades']],
                    ['Categorías', $estadisticas['categorias']],
                    ['Postulaciones', $estadisticas['postulaciones']],
                    ['Pendientes', $estadisticas['pendientes']],
                    ['Aceptadas', $estadisticas['aceptadas']],
                    ['Rechazadas', $estadisticas['rechazadas']],
                    ['Participaciones verificadas', $estadisticas['participaciones']],
                    ['Voluntarios participantes', $estadisticas['voluntarios_participantes']],
                    ['Horas verificadas', $estadisticas['horas']],
                    ['Certificados', $estadisticas['certificados']],
                ];
            @endphp

            <div class="row g-3 mb-5">

                @foreach($tarjetas as $tarjeta)

                    <div class="col-6 col-xl-3">

                        <div class="card stat-card">
                            <div class="card-body p-4">

                                <p class="small text-muted mb-2">
                                    {{ $tarjeta[0] }}
                                </p>

                                <div class="stat-number">
                                    {{ number_format((float) $tarjeta[1], 0) }}
                                </div>

                            </div>
                        </div>

                    </div>

                @endforeach

            </div>

            <div class="card content-card mb-5">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-2">
                        Evolución de la plataforma
                    </h4>

                    <p class="text-muted">
                        Registros creados durante los últimos
                        seis meses, agrupados por mes.
                    </p>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>Mes</th>
                                    <th>Postulaciones registradas</th>
                                    <th>Oportunidades publicadas</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($meses as $mes)

                                    <tr>
                                        <td>
                                            {{ $mes['nombre'] }}
                                        </td>

                                        <td>
                                            {{ $mes['postulaciones'] }}
                                        </td>

                                        <td>
                                            {{ $mes['oportunidades'] }}
                                        </td>
                                    </tr>

                                @endforeach
                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

            <div class="card content-card">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-2">
                        Impacto por oportunidad
                    </h4>

                    <p class="text-muted mb-4">
                        Participación y horas validadas por
                        las organizaciones.
                    </p>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>Actividad</th>
                                    <th>Categoría</th>
                                    <th>Estado</th>
                                    <th>Postulaciones</th>
                                    <th>Aceptadas</th>
                                    <th>Participantes verificados</th>
                                    <th>Horas</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($oportunidades as $oportunidad)

                                    <tr>
                                        <td>
                                            <a href="{{ route('oportunidades.show', $oportunidad->getKey()) }}"
                                               class="text-success text-decoration-none fw-bold">
                                                {{ $oportunidad->titulo }}
                                            </a>
                                        </td>

                                        <td>
                                            {{ $oportunidad->categoria?->nombre ?? 'General' }}
                                        </td>

                                        <td>
                                            <span class="badge
                                                {{ $oportunidad->estado === 'disponible' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ ucfirst($oportunidad->estado) }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $oportunidad->postulaciones_total }}
                                        </td>

                                        <td>
                                            {{ $oportunidad->aceptadas }}
                                        </td>

                                        <td>
                                            {{ $oportunidad->participantes_verificados }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $oportunidad->horas_verificadas ?? 0 }} h
                                            </strong>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7"
                                            class="text-center text-muted py-4">
                                            No existen oportunidades para mostrar.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{ $oportunidades->links('pagination::bootstrap-5') }}

                </div>
            </div>

            <div class="alert alert-light border mt-4">
                <strong>Información:</strong>
                los reportes muestran datos registrados
                en VoluntHub. Las horas de voluntariado
                solo se contabilizan cuando existe
                una asistencia validada.
            </div>

            <footer class="text-center text-muted small py-4">
                VoluntHub — Reportes Administrativos
            </footer>

        </main>

    </div>
</div>

</body>
</html>
