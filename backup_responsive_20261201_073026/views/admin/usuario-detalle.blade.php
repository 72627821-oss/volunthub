<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Detalle de usuario | VoluntHub</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #f3f7f4;
            color: #26372e;
            font-family: Arial, sans-serif;
        }

        .navbar-custom {
            background: #14532d;
        }

        .hero {
            background: linear-gradient(120deg, #14532d, #15803d);
            border-radius: 18px;
            padding: 30px;
            color: white;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .info-box {
            background: #f0fdf4;
            border: 1px solid #d2ead8;
            border-radius: 12px;
            padding: 15px;
        }

        .info-label {
            color: #66756b;
            font-size: 13px;
        }

        .info-value {
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .table th {
            background: #ecfdf5;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>

<body class="vh-app">

@php
    $esOrganizacion = $user->role === 'organizacion';
    $esVoluntario = $user->role === 'voluntario';

    $organizacion = $esOrganizacion
        ? $user->organizacion
        : null;

    $postulaciones = $esVoluntario
        ? $user->postulaciones()
            ->with('oportunidad')
            ->latest()
            ->paginate(10)
        : null;

    $oportunidades = $organizacion
        ? $organizacion->oportunidades()
            ->latest()
            ->paginate(10)
        : null;
@endphp

<nav class="navbar navbar-dark navbar-custom">
    <div class="container">

        <a href="{{ route('admin.index') }}"
           class="navbar-brand fw-bold">
            VoluntHub
        </a>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.index') }}"
               class="btn btn-outline-light btn-sm">
                Administración
            </a>

            <a href="{{ route('admin.reportes') }}"
               class="btn btn-light btn-sm">
                Reportes
            </a>
        </div>

    </div>
</nav>

<main class="container py-5" style="max-width:1100px">

    <a href="{{ route('admin.index') }}"
       class="btn btn-outline-success mb-4">
        Volver al administrador
    </a>

    <section class="hero mb-4">

        <span class="badge bg-light text-success mb-3">
            {{ $esOrganizacion ? 'Organización' : ($esVoluntario ? 'Voluntario' : 'Administrador') }}
        </span>

        <h2 class="fw-bold mb-2">
            {{ $esOrganizacion
                ? ($user->nombre_organizacion ?: $user->name)
                : $user->name }}
        </h2>

        <p class="mb-0">
            Información y gestión de la cuenta registrada
            en VoluntHub.
        </p>

    </section>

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

    <div class="row g-4 mb-4">

        <div class="col-lg-5">

            <div class="card content-card h-100">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">
                        Datos de la cuenta
                    </h4>

                    <div class="row g-3">

                        <div class="col-12">
                            <div class="info-box">
                                <div class="info-label">
                                    Nombre del responsable
                                </div>

                                <div class="info-value">
                                    {{ $user->name }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="info-box">
                                <div class="info-label">
                                    Correo electrónico
                                </div>

                                <div class="info-value">
                                    {{ $user->email }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="info-box">
                                <div class="info-label">
                                    Teléfono
                                </div>

                                <div class="info-value">
                                    {{ $user->telefono ?: 'No registrado' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="info-box">
                                <div class="info-label">
                                    Fecha de registro
                                </div>

                                <div class="info-value">
                                    {{ $user->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                                </div>
                            </div>
                        </div>

                        @if($esOrganizacion)

                            <div class="col-12">
                                <div class="info-box">
                                    <div class="info-label">
                                        RUC
                                    </div>

                                    <div class="info-value">
                                        {{ $user->ruc ?: 'No registrado' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="info-box">
                                    <div class="info-label">
                                        Estado de aprobación
                                    </div>

                                    <div class="mt-1">
                                        <span class="badge
                                            {{ $user->organizacion_aprobada ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $user->organizacion_aprobada ? 'Aprobada' : 'Pendiente' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                        @endif

                    </div>

                </div>
            </div>

        </div>

        <div class="col-lg-7">

            <div class="card content-card h-100">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-3">
                        Editar información
                    </h4>

                    <p class="text-muted">
                        Puedes actualizar el nombre, correo y teléfono
                        sin modificar la contraseña ni el rol.
                    </p>

                    <form method="POST"
                          action="{{ route('admin.usuarios.update', $user->getKey()) }}">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nombre
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $user->name) }}"
                                   maxlength="255"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Correo electrónico
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $user->email) }}"
                                   maxlength="255"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Teléfono
                            </label>

                            <input type="text"
                                   name="telefono"
                                   class="form-control"
                                   value="{{ old('telefono', $user->telefono) }}"
                                   maxlength="30">
                        </div>

                        <button class="btn btn-success">
                            Guardar cambios
                        </button>

                    </form>

                    @if($esOrganizacion && !$user->organizacion_aprobada)

                        <hr class="my-4">

                        <h5 class="fw-bold">
                            Aprobar organización
                        </h5>

                        <p class="text-muted">
                            Comprueba los datos de la organización
                            antes de habilitar sus publicaciones.
                        </p>

                        <form method="POST"
                              action="{{ route('admin.organizaciones.aprobar', $user->getKey()) }}"
                              onsubmit="return confirm('¿Confirmas la aprobación de esta organización?')">

                            @csrf
                            @method('PATCH')

                            <button class="btn btn-outline-success">
                                Aprobar organización
                            </button>
                        </form>

                    @endif

                </div>
            </div>

        </div>

    </div>

    @if($esVoluntario)

        <section class="card content-card mb-4">
            <div class="card-body p-4">

                <h4 class="fw-bold mb-3">
                    Historial de postulaciones
                </h4>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Oportunidad</th>
                                <th>Estado</th>
                                <th>Horas</th>
                                <th>Certificado</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($postulaciones as $postulacion)
                                <tr>
                                    <td>
                                        {{ $postulacion->oportunidad?->titulo ?? 'No disponible' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($postulacion->estado) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $postulacion->horas_validadas ?? 0 }}
                                    </td>

                                    <td>
                                        @if($postulacion->tieneCertificado())
                                            <a href="{{ route('certificados.mostrar', $postulacion->getKey()) }}"
                                               class="btn btn-sm btn-outline-success">
                                                Ver certificado
                                            </a>
                                        @else
                                            <span class="text-muted small">
                                                No emitido
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4"
                                        class="text-center text-muted py-4">
                                        Este voluntario no tiene postulaciones.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $postulaciones->links('pagination::bootstrap-5') }}

            </div>
        </section>

    @endif

    @if($esOrganizacion)

        <section class="card content-card mb-4">
            <div class="card-body p-4">

                <h4 class="fw-bold mb-3">
                    Información de la organización
                </h4>

                <p>
                    <strong>Nombre:</strong>
                    {{ $organizacion?->nombre ?? $user->nombre_organizacion ?? 'No registrado' }}
                </p>

                <p>
                    <strong>Descripción:</strong>
                    {{ $organizacion?->descripcion ?? $user->descripcion_organizacion ?? 'Sin descripción' }}
                </p>

                <h5 class="fw-bold mt-4">
                    Oportunidades publicadas
                </h5>

                @if($oportunidades)

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Oportunidad</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($oportunidades as $oportunidad)
                                    <tr>
                                        <td>{{ $oportunidad->titulo }}</td>
                                        <td>{{ $oportunidad->fecha }}</td>
                                        <td>{{ ucfirst($oportunidad->estado) }}</td>
                                        <td>
                                            <a href="{{ route('oportunidades.show', $oportunidad->getKey()) }}"
                                               class="btn btn-sm btn-outline-success">
                                                Ver
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4"
                                            class="text-center text-muted py-4">
                                            No hay oportunidades publicadas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $oportunidades->links('pagination::bootstrap-5') }}

                @else

                    <div class="alert alert-light border">
                        Esta cuenta todavía no tiene un registro
                        de organización vinculado.
                    </div>

                @endif

            </div>
        </section>

    @endif

</main>

<footer class="text-center text-muted small py-4">
    VoluntHub — Administración de usuarios y organizaciones
</footer>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
