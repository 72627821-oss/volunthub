<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Impacto Social | VoluntHub</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #f3f7f4;
            font-family: Arial, sans-serif;
            color: #26372e;
        }

        .navbar-custom {
            background: #14532d;
        }

        .hero {
            background: linear-gradient(
                135deg, #14532d, #15803d
            );
            color: white;
            border-radius: 20px;
            padding: 45px 35px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 15px;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .stat-number {
            font-size: 36px;
            font-weight: 800;
            color: #15803d;
        }

        .section-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .table thead th {
            background: #ecfdf5;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark navbar-custom">
    <div class="container">
        <a href="{{ route('home') }}"
           class="navbar-brand fw-bold">
            VoluntHub
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('oportunidades.index') }}"
               class="btn btn-outline-light btn-sm">
                Oportunidades
            </a>

            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
               class="btn btn-light btn-sm">
                {{ auth()->check() ? 'Mi panel' : 'Ingresar' }}
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <section class="hero mb-5">
        <h1 class="fw-bold">
            Nuestro impacto social
        </h1>

        <p class="lead mb-0">
            Cada participación cuenta.
            Conoce los resultados registrados
            por las organizaciones y voluntarios
            que forman parte de VoluntHub.
        </p>
    </section>

    <h3 class="fw-bold mb-4">
        VoluntHub en cifras
    </h3>

    @php
        $tarjetas = [
            [
                'Voluntarios registrados',
                $estadisticas['voluntarios']
            ],
            [
                'Organizaciones aprobadas',
                $estadisticas['organizaciones']
            ],
            [
                'Oportunidades publicadas',
                $estadisticas['oportunidades']
            ],
            [
                'Actividades con participación verificada',
                $estadisticas['actividades_realizadas']
            ],
            [
                'Voluntarios participantes',
                $estadisticas['voluntarios_participantes']
            ],
            [
                'Participaciones verificadas',
                $estadisticas['participaciones']
            ],
            [
                'Horas de voluntariado',
                $estadisticas['horas']
            ],
            [
                'Certificados emitidos',
                $estadisticas['certificados']
            ]
        ];
    @endphp

    <div class="row g-3 mb-5">

        @foreach($tarjetas as $tarjeta)

            <div class="col-6 col-lg-3">
                <div class="card stat-card">
                    <div class="card-body p-4">

                        <p class="text-muted small mb-2">
                            {{ $tarjeta[0] }}
                        </p>

                        <div class="stat-number">
                            {{ number_format($tarjeta[1]) }}
                        </div>

                    </div>
                </div>
            </div>

        @endforeach

    </div>

    <section class="card section-card mb-5">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-3">
                Impacto por oportunidad
            </h3>

            <p class="text-muted">
                Estas cifras reflejan únicamente
                la asistencia y las horas verificadas
                dentro de la plataforma.
            </p>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Oportunidad</th>
                            <th>Categoría</th>
                            <th>Ubicación</th>
                            <th>Participantes</th>
                            <th>Horas</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($oportunidades as $oportunidad)

                            <tr>
                                <td>
                                    <a href="{{ route('oportunidades.show', $oportunidad->getKey()) }}"
                                       class="text-success fw-semibold text-decoration-none">
                                        {{ $oportunidad->titulo }}
                                    </a>
                                </td>

                                <td>
                                    {{ $oportunidad->categoria?->nombre ?? 'General' }}
                                </td>

                                <td>
                                    {{ $oportunidad->ubicacion }}
                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ $oportunidad->participantes_verificados }}
                                    </span>
                                </td>

                                <td class="fw-bold">
                                    {{ $oportunidad->horas_verificadas ?? 0 }} h
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    Todavía no existen oportunidades registradas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            {{ $oportunidades->links('pagination::bootstrap-5') }}

        </div>
    </section>

    <div class="alert alert-success">
        <strong>¿Cómo se calcula el impacto?</strong>
        Las horas se contabilizan cuando una organización
        confirma que un voluntario participó y valida
        el tiempo de su actividad.
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('oportunidades.index') }}"
           class="btn btn-success btn-lg">
            Explorar oportunidades
        </a>
    </div>

</div>

<footer class="text-center text-muted small py-4">
    VoluntHub — Plataforma de Voluntariado con Impacto Social
</footer>

</body>
</html>
