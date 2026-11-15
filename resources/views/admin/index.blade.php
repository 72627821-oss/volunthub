<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración | VoluntHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <p class="text-success fw-semibold mb-1">VoluntHub</p>
                <h1 class="h2 mb-0">Panel de administración</h1>
                <p class="text-muted mb-0">Historial de organizaciones y usuarios inscritos</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-secondary" type="submit">Cerrar sesión</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        <section class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h2 class="h5 mb-0">Organizaciones inscritas</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Organización</th>
                            <th>Responsable</th>
                            <th>Contacto</th>
                            <th>Inscripción</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($organizaciones as $organizacion)
                            <tr>
                                <td>
                                    <strong>{{ $organizacion->nombre_organizacion ?: $organizacion->name }}</strong>
                                    <div class="small text-muted">{{ $organizacion->descripcion_organizacion ?: 'Sin descripción' }}</div>
                                </td>
                                <td>{{ $organizacion->name }}</td>
                                <td>
                                    <div>{{ $organizacion->email }}</div>
                                    <div class="small text-muted">{{ $organizacion->telefono ?: 'Sin teléfono' }}</div>
                                </td>
                                <td>{{ $organizacion->created_at?->format('d/m/Y') }}</td>
                                <td>
                                    @if($organizacion->organizacion_aprobada)
                                        <span class="badge text-bg-success">Aprobada</span>
                                    @else
                                        <span class="badge text-bg-warning">Pendiente</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        @unless($organizacion->organizacion_aprobada)
                                            <form action="{{ route('admin.organizaciones.aprobar', $organizacion) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-success" type="submit">Aceptar</button>
                                            </form>
                                        @endunless
                                        <form action="{{ route('admin.organizaciones.destroy', $organizacion) }}" method="POST" onsubmit="return confirm('¿Eliminar esta organización y su cuenta?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Aún no hay organizaciones inscritas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $organizaciones->links('pagination::bootstrap-5') }}</div>
        </section>

        <section class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h5 mb-0">Usuarios inscritos</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Correo electrónico</th>
                            <th>Teléfono</th>
                            <th>Inscripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usuarios as $usuario)
                            <tr>
                                <td>{{ $usuario->name }}</td>
                                <td>{{ $usuario->email }}</td>
                                <td>{{ $usuario->telefono ?: 'Sin teléfono' }}</td>
                                <td>{{ $usuario->created_at?->format('d/m/Y') }}</td>
                                <td>
                                    <form action="{{ route('admin.usuarios.destroy', $usuario) }}" method="POST" onsubmit="return confirm('¿Eliminar este usuario y sus datos asociados?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Aún no hay usuarios inscritos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $usuarios->links('pagination::bootstrap-5') }}</div>
        </section>
    </main>
</body>
</html>
