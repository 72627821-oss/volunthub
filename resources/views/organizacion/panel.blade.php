<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Panel de Organización | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f3f7f4;
            font-family: Arial, sans-serif;
            color: #26372e;
        }

        .sidebar {
            background: #14532d;
            color: white;
            min-height: 100vh;
            padding: 25px 18px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            padding: 12px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background: #166534;
        }

        .main-content {
            padding: 35px;
        }

        .welcome {
            background: linear-gradient(125deg, #14532d, #16a34a);
            color: white;
            padding: 30px;
            border-radius: 20px;
        }

        .stat-card,
        .content-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .stat-number {
            color: #15803d;
            font-weight: bold;
            font-size: 30px;
        }

        .quick-link {
            display: block;
            color: #14532d;
            text-decoration: none;
            border: 1px solid #ccebd5;
            background: #f0fdf4;
            border-radius: 13px;
            padding: 20px;
            height: 100%;
        }

        .quick-link:hover {
            background: #dcfce7;
        }

        .convocatoria {
            background: white;
            border: 1px solid #e1e8e3;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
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
                PANEL DE ORGANIZACIÓN
            </p>

            <nav>
                <a href="#inicio">Dashboard</a>
                <a href="#convocatorias">Mis convocatorias</a>
                <a href="#postulantes">Postulantes</a>

                <hr>

                <a href="{{ route('oportunidades.create') }}">
                    Publicar oportunidad
                </a>

                <a href="{{ route('organizacion.asistencia') }}">
                    Asistencia y certificados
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

            <form method="POST"
                  action="{{ route('logout') }}">
                @csrf

                <button class="btn btn-light w-100">
                    Cerrar sesión
                </button>
            </form>

        </aside>

        <main class="col-md-9 col-lg-10 main-content">

            <section id="inicio">

                <div class="welcome mb-4">

                    <h2 class="fw-bold">
                        {{ auth()->user()->nombre_organizacion ?: auth()->user()->name }}
                    </h2>

                    <p>
                        Administra tus convocatorias,
                        voluntarios y actividades de impacto social.
                    </p>

                    <a href="{{ route('oportunidades.create') }}"
                       class="btn btn-light">
                        + Publicar oportunidad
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

                <h4 class="fw-bold mb-3">
                    Estadísticas de mi organización
                </h4>

                <div class="row g-3 mb-5">

                    @php
                        $tarjetas = [
                            ['Oportunidades', $estadisticas['oportunidades']],
                            ['Disponibles', $estadisticas['disponibles']],
                            ['Postulaciones', $estadisticas['postulaciones']],
                            ['Pendientes', $estadisticas['pendientes']],
                            ['Aceptadas', $estadisticas['aceptadas']],
                        ];
                    @endphp

                    @foreach($tarjetas as $tarjeta)
                        <div class="col-6 col-xl">
                            <div class="card stat-card h-100">
                                <div class="card-body p-4">

                                    <p class="text-muted small">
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

                <h4 class="fw-bold mb-3">
                    Herramientas de mi organización
                </h4>

                <div class="row g-3 mb-5">

                    <div class="col-md-6 col-xl-3">
                        <a href="{{ route('oportunidades.create') }}"
                           class="quick-link">
                            <strong>Publicar oportunidad</strong>
                            <p class="small mb-0 mt-2">
                                Crea una actividad y establece
                                lugar, fecha y cupos.
                            </p>
                        </a>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <a href="{{ route('organizacion.asistencia') }}"
                           class="quick-link">
                            <strong>Asistencia y certificados</strong>
                            <p class="small mb-0 mt-2">
                                Valida horas y emite certificados
                                a tus voluntarios.
                            </p>
                        </a>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <a href="{{ route('calendario.index') }}"
                           class="quick-link">
                            <strong>Calendario</strong>
                            <p class="small mb-0 mt-2">
                                Consulta las próximas actividades
                                de voluntariado.
                            </p>
                        </a>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <a href="{{ route('impacto.index') }}"
                           class="quick-link">
                            <strong>Impacto social</strong>
                            <p class="small mb-0 mt-2">
                                Consulta horas y participaciones
                                verificadas en VoluntHub.
                            </p>
                        </a>
                    </div>

                </div>

            </section>

            <section id="convocatorias">

                <h4 class="fw-bold mb-3">
                    Gestión de convocatorias
                </h4>

                <div class="card content-card mb-4">
                    <div class="card-body p-4">

                        <form method="GET"
                              action="{{ route('organizacion.panel') }}"
                              class="row g-2">

                            <div class="col-md-7">
                                <input type="text"
                                       name="buscar"
                                       class="form-control"
                                       value="{{ $buscar }}"
                                       placeholder="Buscar por título o ubicación">
                            </div>

                            <div class="col-md-3">
                                <select name="estado"
                                        class="form-select">

                                    <option value="todas"
                                        @selected($estado === 'todas')>
                                        Todas
                                    </option>

                                    <option value="disponible"
                                        @selected($estado === 'disponible')>
                                        Disponibles
                                    </option>

                                    <option value="cerrada"
                                        @selected($estado === 'cerrada')>
                                        Cerradas
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <button class="btn btn-success w-100">
                                    Buscar
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                @forelse($convocatorias as $convocatoria)

                    @php
                        $aceptados = $convocatoria->postulaciones
                            ->where('estado', 'aceptado')
                            ->count();

                        $pendientes = $convocatoria->postulaciones
                            ->where('estado', 'pendiente')
                            ->count();

                        $cuposLibres = max(
                            0,
                            $convocatoria->cupos - $aceptados
                        );
                    @endphp

                    <article class="convocatoria">

                        <div class="d-flex flex-wrap
                                    justify-content-between
                                    gap-3 mb-3">

                            <div>
                                <span class="badge bg-success mb-2">
                                    {{ $convocatoria->categoria?->nombre ?? 'Voluntariado' }}
                                </span>

                                <h4 class="fw-bold">
                                    {{ $convocatoria->titulo }}
                                </h4>

                                <p class="text-muted mb-1">
                                    {{ $convocatoria->ubicacion }}
                                </p>

                                <p class="text-muted mb-1">
                                    Fecha: {{ $convocatoria->fecha }}
                                </p>

                                <p class="text-muted mb-2">
                                    Cupos:
                                    {{ $aceptados }}/{{ $convocatoria->cupos }}
                                </p>

                                <span class="badge
                                    {{ $convocatoria->estado === 'disponible' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($convocatoria->estado) }}
                                </span>
                            </div>

                            <div class="d-flex flex-column gap-2">

                                <a href="{{ route('oportunidades.show', $convocatoria->getKey()) }}"
                                   class="btn btn-outline-success btn-sm">
                                    Ver publicación
                                </a>

                                @if($convocatoria->ubicacion)
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($convocatoria->ubicacion) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-outline-primary btn-sm">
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

                                    <button class="btn btn-warning btn-sm w-100">
                                        {{ $convocatoria->estado === 'disponible' ? 'Cerrar' : 'Reabrir' }}
                                    </button>
                                </form>

                            </div>

                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="bg-light rounded p-3">
                                    <small>Cupos libres</small>
                                    <h5 class="mb-0">
                                        {{ $cuposLibres }}
                                    </h5>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="bg-light rounded p-3">
                                    <small>Aceptados</small>
                                    <h5 class="mb-0">
                                        {{ $aceptados }}
                                    </h5>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="bg-light rounded p-3">
                                    <small>Pendientes</small>
                                    <h5 class="mb-0">
                                        {{ $pendientes }}
                                    </h5>
                                </div>
                            </div>
                        </div>

                        <details class="mb-4">

                            <summary class="btn btn-outline-dark">
                                Editar oportunidad
                            </summary>

                            <form method="POST"
                                  action="{{ route('organizacion.oportunidades.actualizar', $convocatoria->getKey()) }}"
                                  class="border rounded p-3 mt-3">

                                @csrf
                                @method('PUT')

                                <div class="row g-3">

                                    <div class="col-md-8">
                                        <label class="form-label">
                                            Título
                                        </label>

                                        <input type="text"
                                               name="titulo"
                                               class="form-control"
                                               maxlength="150"
                                               value="{{ $convocatoria->titulo }}"
                                               required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">
                                            Cupos
                                        </label>

                                        <input type="number"
                                               name="cupos"
                                               class="form-control"
                                               min="1"
                                               value="{{ $convocatoria->cupos }}"
                                               required>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">
                                            Descripción
                                        </label>

                                        <textarea name="descripcion"
                                                  rows="3"
                                                  class="form-control"
                                                  required>{{ $convocatoria->descripcion }}</textarea>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">
                                            Ubicación
                                        </label>

                                        <input type="text"
                                               name="ubicacion"
                                               class="form-control"
                                               value="{{ $convocatoria->ubicacion }}"
                                               required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">
                                            Fecha
                                        </label>

                                        <input type="date"
                                               name="fecha"
                                               class="form-control"
                                               value="{{ $convocatoria->fecha }}"
                                               required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">
                                            Hora de inicio
                                        </label>

                                        <input type="time"
                                               name="hora_inicio"
                                               class="form-control"
                                               value="{{ substr((string) $convocatoria->hora_inicio, 0, 5) }}"
                                               required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">
                                            Hora de fin
                                        </label>

                                        <input type="time"
                                               name="hora_fin"
                                               class="form-control"
                                               value="{{ substr((string) $convocatoria->hora_fin, 0, 5) }}"
                                               required>
                                    </div>

                                    <div class="col-12">
                                        <button class="btn btn-success">
                                            Guardar cambios
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </details>

                        <div id="postulantes">

                            <h5 class="fw-bold mb-3">
                                Postulantes
                            </h5>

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
                                                {{ $postulacion->voluntario?->name ?? 'No disponible' }}
                                            </td>

                                            <td>
                                                {{ $postulacion->voluntario?->email ?? '-' }}

                                                <div class="small text-muted">
                                                    {{ $postulacion->voluntario?->telefono ?? '' }}
                                                </div>
                                            </td>

                                            <td>
                                                <span class="badge bg-{{ $color }}">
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

                                                            <button class="btn btn-success btn-sm"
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

                                                            <button class="btn btn-outline-danger btn-sm">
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
                                            <td colspan="4"
                                                class="text-center text-muted py-4">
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

                    <div class="alert alert-light border">
                        No se encontraron convocatorias.
                    </div>

                @endforelse

                {{ $convocatorias->links('pagination::bootstrap-5') }}

            </section>

            <footer class="text-center text-muted small py-4">
                VoluntHub — Gestión de Organizaciones
            </footer>

        </main>
    </div>
</div>

</body>
</html>
