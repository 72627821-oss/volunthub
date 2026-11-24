<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mapa de oportunidades | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f8f5;
            font-family: Arial, sans-serif;
        }

        .navbar-custom {
            background: #14532d;
        }

        .hero {
            background: linear-gradient(135deg, #14532d, #15803d);
            color: white;
            border-radius: 18px;
            padding: 36px;
        }

        .card-custom {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
            height: 100%;
        }

        .location {
            background: #ecfdf5;
            color: #166534;
            border-radius: 10px;
            padding: 12px;
        }

        .filter-card {
            border: none;
            border-radius: 15px;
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

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('oportunidades.index') }}"
               class="btn btn-outline-light btn-sm">
                Oportunidades
            </a>

            <a href="{{ route('calendario.index') }}"
               class="btn btn-outline-light btn-sm">
                Calendario
            </a>

            <a href="{{ route('impacto.index') }}"
               class="btn btn-outline-light btn-sm">
                Impacto
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="hero mb-4">
        <h1 class="fw-bold">
            Ubicaciones de voluntariado
        </h1>

        <p class="mb-0">
            Encuentra oportunidades de voluntariado
            y consulta dónde se desarrollará cada actividad.
        </p>
    </div>

    <div class="card filter-card shadow-sm mb-4">
        <div class="card-body p-4">

            <form method="GET"
                  action="{{ route('mapa.index') }}"
                  class="row g-3">

                <div class="col-md-5">
                    <label class="form-label">
                        Buscar oportunidad
                    </label>

                    <input type="text"
                           name="buscar"
                           class="form-control"
                           maxlength="100"
                           value="{{ $buscar }}"
                           placeholder="Ejemplo: reforestación">
                </div>

                <div class="col-md-5">
                    <label class="form-label">
                        Distrito, ciudad o provincia
                    </label>

                    <input type="text"
                           name="ubicacion"
                           class="form-control"
                           maxlength="100"
                           value="{{ $ubicacion }}"
                           placeholder="Ejemplo: Cusco">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-success w-100">
                        Buscar
                    </button>
                </div>
            </form>

        </div>
    </div>

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-2 mb-4">

        <h3 class="fw-bold mb-0">
            Oportunidades disponibles
        </h3>

        <span class="badge bg-success">
            {{ $oportunidades->total() }} resultados
        </span>
    </div>

    <div class="row g-4">

        @forelse($oportunidades as $oportunidad)

            <div class="col-md-6 col-xl-4">
                <div class="card card-custom">

                    <div class="card-body p-4">

                        <span class="badge bg-success mb-3">
                            {{ $oportunidad->categoria?->nombre ?? 'Voluntariado' }}
                        </span>

                        <h5 class="fw-bold">
                            {{ $oportunidad->titulo }}
                        </h5>

                        <p class="text-muted">
                            {{ \Illuminate\Support\Str::limit(
                                $oportunidad->descripcion,
                                110
                            ) }}
                        </p>

                        <div class="location mb-3">
                            <strong>Ubicación</strong>

                            <p class="mb-0 mt-1">
                                {{ $oportunidad->ubicacion }}
                            </p>
                        </div>

                        <p class="small mb-1">
                            <strong>Fecha:</strong>
                            {{ $oportunidad->fecha }}
                        </p>

                        <p class="small mb-3">
                            <strong>Horario:</strong>
                            {{ substr((string) $oportunidad->hora_inicio, 0, 5) }}
                            -
                            {{ substr((string) $oportunidad->hora_fin, 0, 5) }}
                        </p>

                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('oportunidades.show', $oportunidad->getKey()) }}"
                               class="btn btn-success btn-sm">
                                Ver actividad
                            </a>

                            @if($oportunidad->ubicacion)
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($oportunidad->ubicacion) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-outline-success btn-sm">
                                    Google Maps
                                </a>

                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($oportunidad->ubicacion) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-outline-primary btn-sm">
                                    Cómo llegar
                                </a>
                            @endif

                        </div>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-light border">
                    No encontramos oportunidades con
                    los filtros seleccionados.
                </div>
            </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $oportunidades->links('pagination::bootstrap-5') }}
    </div>

</div>

<footer class="text-center text-muted small py-4">
    VoluntHub — Ubicaciones de voluntariado
</footer>

</body>
</html>
