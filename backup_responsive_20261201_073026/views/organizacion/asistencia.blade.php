<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Asistencia | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f7f5;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            background: #14532d;
            min-height: 100vh;
            padding: 25px;
            color: white;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #166534;
        }

        .card-custom {
            border: 0;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .numero {
            font-size: 30px;
            color: #15803d;
            font-weight: bold;
        }

        @media(max-width:767px) {
            .sidebar {
                min-height: auto;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>

<body class="vh-app">
<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar">
            <h3 class="fw-bold mb-4">VoluntHub</h3>

            <p>Gestión de voluntariado</p>

            <a href="{{ route('organizacion.panel') }}">
                Mi dashboard
            </a>

            <a href="{{ route('oportunidades.create') }}">
                Publicar oportunidad
            </a>

            <a href="{{ route('organizacion.asistencia') }}">
                Control de asistencia
            </a>

            <a href="{{ route('home') }}">
                Página principal
            </a>

            <hr>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button class="btn btn-light w-100">
                    Cerrar sesión
                </button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 p-4 p-lg-5">

            <h2 class="fw-bold mb-2">
                Control de asistencia
            </h2>

            <p class="text-muted mb-4">
                Registra la participación de los voluntarios,
                valida sus horas y emite certificados.
            </p>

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

            <div class="row g-3 mb-5">
                @php
                    $tarjetas = [
                        ['Voluntarios aceptados', $estadisticas['aceptados']],
                        ['Asistencias confirmadas', $estadisticas['asistieron']],
                        ['Horas verificadas', $estadisticas['horas']],
                        ['Certificados emitidos', $estadisticas['certificados']]
                    ];
                @endphp

                @foreach($tarjetas as $tarjeta)
                    <div class="col-6 col-xl-3">
                        <div class="card card-custom h-100">
                            <div class="card-body">
                                <p class="text-muted small">
                                    {{ $tarjeta[0] }}
                                </p>

                                <div class="numero">
                                    {{ $tarjeta[1] }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card card-custom mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        Buscar voluntario o actividad
                    </h5>

                    <form method="GET"
                          action="{{ route('organizacion.asistencia') }}"
                          class="row g-2">

                        <div class="col-md-9">
                            <input type="text"
                                   name="buscar"
                                   value="{{ $buscar }}"
                                   class="form-control"
                                   placeholder="Nombre, correo u oportunidad">
                        </div>

                        <div class="col-md-3">
                            <button class="btn btn-success w-100">
                                Buscar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card card-custom">
                <div class="card-body">

                    <h4 class="fw-bold mb-4">
                        Registro de participación
                    </h4>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-success">
                                <tr>
                                    <th>Voluntario</th>
                                    <th>Actividad</th>
                                    <th>Fecha</th>
                                    <th>Asistencia y horas</th>
                                    <th>Certificado</th>
                                </tr>
                            </thead>

                            <tbody>
                            @forelse($postulaciones as $postulacion)
                                <tr>
                                    <td>
                                        <strong>
                                            {{ $postulacion->voluntario?->name ?? 'No disponible' }}
                                        </strong>

                                        <div class="text-muted small">
                                            {{ $postulacion->voluntario?->email }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $postulacion->oportunidad?->titulo }}
                                    </td>

                                    <td>
                                        {{ $postulacion->oportunidad?->fecha }}
                                    </td>

                                    <td>
                                        @if($postulacion->certificado_codigo)
                                            <span class="badge bg-success">
                                                Participación certificada
                                            </span>

                                            <div class="small mt-2">
                                                Horas:
                                                {{ $postulacion->horas_validadas }}
                                            </div>
                                        @else
                                            <form method="POST"
                                                  action="{{ route('organizacion.asistencia.registrar', $postulacion->getKey()) }}">

                                                @csrf
                                                @method('PATCH')

                                                <select name="asistio"
                                                        class="form-select form-select-sm mb-2"
                                                        required>
                                                    <option value="0"
                                                        @selected(!$postulacion->asistio)>
                                                        No asistió
                                                    </option>

                                                    <option value="1"
                                                        @selected($postulacion->asistio)>
                                                        Sí asistió
                                                    </option>
                                                </select>

                                                <label class="form-label small">
                                                    Horas realizadas
                                                </label>

                                                <input type="number"
                                                       name="horas_validadas"
                                                       min="0"
                                                       max="24"
                                                       value="{{ $postulacion->horas_validadas ?? 0 }}"
                                                       class="form-control form-control-sm mb-2"
                                                       required>

                                                <button type="submit"
                                                        class="btn btn-success btn-sm">
                                                    Guardar asistencia
                                                </button>
                                            </form>
                                        @endif
                                    </td>

                                    <td>
                                        @if($postulacion->certificado_codigo)
                                            <a href="{{ route('certificados.mostrar', $postulacion->getKey()) }}"
                                               class="btn btn-outline-success btn-sm">
                                                Ver certificado
                                            </a>
                                        @elseif($postulacion->asistio && $postulacion->horas_validadas > 0)
                                            <form method="POST"
                                                  action="{{ route('organizacion.certificados.emitir', $postulacion->getKey()) }}">
                                                @csrf

                                                <button class="btn btn-primary btn-sm"
                                                        onclick="return confirm('¿Confirmas que la asistencia y las horas son correctas?')">
                                                    Emitir certificado
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted small">
                                                Pendiente de validación
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"
                                        class="text-center text-muted py-4">
                                        No hay voluntarios aceptados con estos filtros.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $postulaciones->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </main>
    </div>
</div>
    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
