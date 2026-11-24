<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Administración | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f3f7f4;
            font-family: Arial, sans-serif;
            color: #26372e;
        }

        .sidebar {
            background: #123f28;
            color: white;
            min-height: 100vh;
            padding: 26px 18px;
        }

        .sidebar .logo {
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #e5f5e9;
            text-decoration: none;
            padding: 12px 14px;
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
            color: white;
            border-radius: 20px;
            padding: 32px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 15px;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #15803d;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .quick-link {
            display: block;
            text-decoration: none;
            background: #f0fdf4;
            color: #14532d;
            border: 1px solid #d2ead8;
            border-radius: 14px;
            padding: 20px;
            height: 100%;
            transition: .2s;
        }

        .quick-link:hover {
            background: #dcfce7;
            color: #14532d;
            transform: translateY(-2px);
        }

        .quick-link strong {
            display: block;
            margin-bottom: 9px;
        }

        .table th {
            background: #ecfdf5;
            white-space: nowrap;
        }

        .section-title {
            font-weight: 800;
            margin-bottom: 18px;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .search-box {
            background: #f8faf8;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        html {
            scroll-behavior: smooth;
        }

        @media(max-width:767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 18px;
            }

            .welcome {
                padding: 24px;
            }
        }
    </style>
</head>

<body>

@php
    $resumen = [
        [
            'Voluntarios',
            $estadisticas['voluntarios'] ?? 0
        ],
        [
            'Organizaciones',
            $estadisticas['organizaciones'] ?? 0
        ],
        [
            'Aprobadas',
            $estadisticas['organizaciones_aprobadas'] ?? 0
        ],
        [
            'Pendientes',
            $estadisticas['organizaciones_pendientes'] ?? 0
        ],
        [
            'Oportunidades',
            $estadisticas['oportunidades'] ?? 0
        ],
        [
            'Postulaciones pendientes',
            $estadisticas['postulaciones_pendientes'] ?? 0
        ],
        [
            'Categorías',
            $estadisticas['categorias'] ?? 0
        ]
    ];
@endphp

<div class="container-fluid">
    <div class="row">

        <!-- BARRA LATERAL -->

        <aside class="col-md-3 col-lg-2 sidebar">

            <div class="logo">
                VoluntHub
            </div>

            <p class="small text-white-50">
                PANEL DE ADMINISTRACIÓN
            </p>

            <nav>

                <a href="#inicio">
                    Dashboard
                </a>

                <a href="#usuarios">
                    Voluntarios
                </a>

                <a href="#organizaciones">
                    Organizaciones
                </a>

                <a href="#oportunidades">
                    Oportunidades
                </a>

                <a href="#categorias">
                    Categorías
                </a>

                <hr>

                <a href="{{ route('admin.reportes') }}">
                    Reportes administrativos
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

                <button type="submit"
                        class="btn btn-light w-100">
                    Cerrar sesión
                </button>
            </form>

        </aside>

        <!-- CONTENIDO PRINCIPAL -->

        <main class="col-md-9 col-lg-10 main-content">

            <!-- INICIO -->

            <section id="inicio" class="mb-5">

                <div class="welcome mb-4">

                    <h2 class="fw-bold">
                        Panel de administración
                    </h2>

                    <p class="mb-0">
                        Bienvenido, {{ auth()->user()->name }}.
                        Administra los usuarios, organizaciones,
                        oportunidades y categorías de VoluntHub.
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

                        <strong>
                            Revisa los siguientes datos:
                        </strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif

                <!-- ESTADÍSTICAS -->

                <h4 class="section-title">
                    Resumen general
                </h4>

                <div class="row g-3 mb-5">

                    @foreach($resumen as $tarjeta)

                        <div class="col-6 col-xl-3">

                            <div class="card stat-card">

                                <div class="card-body p-4">

                                    <p class="small text-muted mb-2">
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

                <!-- ACCESOS RÁPIDOS -->

                <h4 class="section-title">
                    Módulos de la plataforma
                </h4>

                <div class="row g-3">

                    <!-- REPORTES ADMINISTRATIVOS -->

                    <div class="col-md-6 col-xl-4">

                        <a href="{{ route('admin.reportes') }}"
                           class="quick-link">

                            <strong>
                                Reportes administrativos
                            </strong>

                            <small>
                                Consulta estadísticas de voluntarios,
                                organizaciones y postulaciones.

                                Revisa las horas verificadas,
                                certificados y descarga reportes
                                en formato CSV.
                            </small>

                        </a>

                    </div>

                    <!-- IMPACTO SOCIAL -->

                    <div class="col-md-6 col-xl-4">

                        <a href="{{ route('impacto.index') }}"
                           class="quick-link">

                            <strong>
                                Estadísticas de impacto
                            </strong>

                            <small>
                                Consulta las horas verificadas,
                                participaciones y certificados
                                emitidos en VoluntHub.
                            </small>

                        </a>

                    </div>

                    <!-- CALENDARIO -->

                    <div class="col-md-6 col-xl-4">

                        <a href="{{ route('calendario.index') }}"
                           class="quick-link">

                            <strong>
                                Calendario
                            </strong>

                            <small>
                                Visualiza las actividades
                                programadas por fecha.
                            </small>

                        </a>

                    </div>

                    <!-- UBICACIONES -->

                    <div class="col-md-6 col-xl-4">

                        <a href="{{ route('mapa.index') }}"
                           class="quick-link">

                            <strong>
                                Ubicaciones
                            </strong>

                            <small>
                                Consulta las direcciones de las
                                oportunidades de voluntariado
                                y sus enlaces a Google Maps.
                            </small>

                        </a>

                    </div>

                    <!-- VOLUNTARIOS -->

                    <div class="col-md-6 col-xl-4">

                        <a href="#usuarios"
                           class="quick-link">

                            <strong>
                                Gestión de voluntarios
                            </strong>

                            <small>
                                Busca voluntarios, consulta
                                sus datos y administra
                                sus cuentas.
                            </small>

                        </a>

                    </div>

                    <!-- ORGANIZACIONES -->

                    <div class="col-md-6 col-xl-4">

                        <a href="#organizaciones"
                           class="quick-link">

                            <strong>
                                Gestión de organizaciones
                            </strong>

                            <small>
                                Consulta las organizaciones
                                registradas y aprueba
                                sus solicitudes.
                            </small>

                        </a>

                    </div>

                </div>

            </section>

            <!-- VOLUNTARIOS -->

            <section id="usuarios" class="mb-5">

                <div class="card content-card">

                    <div class="card-body p-4">

                        <h4 class="section-title">
                            Gestión de voluntarios
                        </h4>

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

                                    <button class="btn btn-success w-100">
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

                                            <td>
                                                <strong>
                                                    {{ $usuario->name }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $usuario->email }}
                                            </td>

                                            <td>
                                                {{ $usuario->telefono ?? 'No registrado' }}
                                            </td>

                                            <td>
                                                {{ $usuario->created_at?->format('d/m/Y') }}
                                            </td>

                                            <td>

                                                <div class="action-buttons">

                                                    <a href="{{ route('admin.usuarios.show', $usuario->getKey()) }}"
                                                       class="btn btn-sm btn-outline-success">
                                                        Ver y editar
                                                    </a>

                                                    <form method="POST"
                                                          action="{{ route('admin.usuarios.destroy', $usuario->getKey()) }}"
                                                          onsubmit="return confirm('¿Seguro que deseas eliminar este voluntario?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button class="btn btn-sm btn-outline-danger">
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

                </div>

            </section>

            <!-- ORGANIZACIONES -->

            <section id="organizaciones" class="mb-5">

                <div class="card content-card">

                    <div class="card-body p-4">

                        <h4 class="section-title">
                            Gestión de organizaciones
                        </h4>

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

                                    <button class="btn btn-success w-100">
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

                                            <td>
                                                {{ $organizacion->name }}
                                            </td>

                                            <td>
                                                {{ $organizacion->email }}
                                            </td>

                                            <td>
                                                {{ $organizacion->ruc ?? '-' }}
                                            </td>

                                            <td>

                                                @if($organizacion->organizacion_aprobada)

                                                    <span class="badge bg-success">
                                                        Aprobada
                                                    </span>

                                                @else

                                                    <span class="badge bg-warning text-dark">
                                                        Pendiente
                                                    </span>

                                                @endif

                                            </td>

                                            <td>

                                                <div class="action-buttons">

                                                    <a href="{{ route('admin.usuarios.show', $organizacion->getKey()) }}"
                                                       class="btn btn-sm btn-outline-primary">
                                                        Ver detalles
                                                    </a>

                                                    @unless($organizacion->organizacion_aprobada)

                                                        <form method="POST"
                                                              action="{{ route('admin.organizaciones.aprobar', $organizacion->getKey()) }}">

                                                            @csrf
                                                            @method('PATCH')

                                                            <button class="btn btn-sm btn-success">
                                                                Aprobar
                                                            </button>

                                                        </form>

                                                    @endunless

                                                    <form method="POST"
                                                          action="{{ route('admin.organizaciones.destroy', $organizacion->getKey()) }}"
                                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta organización?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button class="btn btn-sm btn-outline-danger">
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

                </div>

            </section>

            <!-- OPORTUNIDADES -->

            <section id="oportunidades" class="mb-5">

                <div class="card content-card">

                    <div class="card-body p-4">

                        <h4 class="section-title">
                            Supervisión de oportunidades
                        </h4>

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

                                    <button class="btn btn-success w-100">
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
                                                <strong>
                                                    {{ $oportunidad->titulo }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $oportunidad->ubicacion }}
                                            </td>

                                            <td>
                                                {{ $oportunidad->fecha }}
                                            </td>

                                            <td>
                                                {{ $oportunidad->cupos }}
                                            </td>

                                            <td>

                                                <span class="badge
                                                    {{ $oportunidad->estado === 'disponible' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ ucfirst($oportunidad->estado) }}
                                                </span>

                                            </td>

                                            <td>

                                                <div class="action-buttons">

                                                    <a href="{{ route('oportunidades.show', $oportunidad->getKey()) }}"
                                                       class="btn btn-sm btn-outline-primary">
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

                                                        <button class="btn btn-sm
                                                            {{ $oportunidad->estado === 'disponible' ? 'btn-warning' : 'btn-success' }}">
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

                </div>

            </section>

            <!-- CATEGORÍAS -->

            <section id="categorias" class="mb-5">

                <div class="card content-card">

                    <div class="card-body p-4">

                        <h4 class="section-title">
                            Administración de categorías
                        </h4>

                        <p class="text-muted">
                            Las categorías permiten clasificar
                            las oportunidades de voluntariado.
                        </p>

                        <!-- CREAR CATEGORÍA -->

                        <div class="border rounded-3 p-3 mb-4">

                            <h5 class="fw-bold mb-3">
                                Crear nueva categoría
                            </h5>

                            <form method="POST"
                                  action="{{ route('admin.categorias.store') }}">

                                @csrf

                                <div class="row g-3">

                                    <div class="col-md-4">

                                        <label class="form-label">
                                            Nombre
                                        </label>

                                        <input type="text"
                                               name="nombre"
                                               class="form-control"
                                               maxlength="100"
                                               placeholder="Ejemplo: Medio ambiente"
                                               required>

                                    </div>

                                    <div class="col-md-6">

                                        <label class="form-label">
                                            Descripción
                                        </label>

                                        <input type="text"
                                               name="descripcion"
                                               class="form-control"
                                               maxlength="500"
                                               placeholder="Descripción opcional">

                                    </div>

                                    <div class="col-md-2 d-flex align-items-end">

                                        <button class="btn btn-success w-100">
                                            Crear
                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>

                        <!-- LISTA DE CATEGORÍAS -->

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
                                                <strong>
                                                    {{ $categoria->nombre }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $categoria->descripcion ?? 'Sin descripción' }}
                                            </td>

                                            <td>

                                                <details class="mb-2">

                                                    <summary class="btn btn-sm btn-outline-primary">
                                                        Editar
                                                    </summary>

                                                    <form method="POST"
                                                          action="{{ route('admin.categorias.update', $categoria->getKey()) }}"
                                                          class="border rounded p-3 mt-2">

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

                                                        <button class="btn btn-success btn-sm">
                                                            Guardar cambios
                                                        </button>

                                                    </form>

                                                </details>

                                                <form method="POST"
                                                      action="{{ route('admin.categorias.destroy', $categoria->getKey()) }}"
                                                      onsubmit="return confirm('¿Eliminar esta categoría?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button class="btn btn-sm btn-outline-danger">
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

                </div>

            </section>

            <!-- PIE DE PÁGINA -->

            <footer class="text-center text-muted small py-4">
                VoluntHub — Panel de Administración
            </footer>

        </main>

    </div>
</div>

</body>
</html>
