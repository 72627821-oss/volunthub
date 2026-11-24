<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mis notificaciones | VoluntHub</title>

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

        .panel {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
        }

        .notificacion {
            border: 1px solid #e3e9e5;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 12px;
        }

        .sin-leer {
            background: #ecfdf5;
            border-color: #86efac;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">
</head>

<body class="vh-app">

<nav class="navbar navbar-dark navbar-custom">
    <div class="container">
        <a href="{{ route('home') }}"
           class="navbar-brand fw-bold">
            VoluntHub
        </a>

        <a href="{{ route('dashboard') }}"
           class="btn btn-light btn-sm">
            Mi dashboard
        </a>
    </div>
</nav>

<main class="container py-5" style="max-width:850px">

    <div class="panel p-4">

        <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-3 mb-4">

            <div>
                <h2 class="fw-bold mb-1">
                    Mis notificaciones
                </h2>

                <p class="text-muted mb-0">
                    Tienes {{ $sinLeer }}
                    {{ $sinLeer == 1 ? 'notificación sin leer' : 'notificaciones sin leer' }}.
                </p>
            </div>

            @if($sinLeer > 0)
                <form method="POST"
                      action="{{ route('voluntario.notificaciones.todas') }}">
                    @csrf
                    @method('PATCH')

                    <button class="btn btn-success">
                        Marcar todas como leídas
                    </button>
                </form>
            @endif

        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @forelse($notificaciones as $notificacion)

            <div class="notificacion
                {{ !$notificacion->read_at ? 'sin-leer' : '' }}">

                <div class="d-flex flex-wrap
                            justify-content-between gap-3">

                    <div class="flex-grow-1">

                        @if(!$notificacion->read_at)
                            <span class="badge bg-success mb-2">
                                Nueva
                            </span>
                        @else
                            <span class="badge bg-secondary mb-2">
                                Leída
                            </span>
                        @endif

                        <p class="mb-2 fw-semibold">
                            {{ $notificacion->data['mensaje']
                                ?? 'Tienes una actualización en VoluntHub.' }}
                        </p>

                        <small class="text-muted">
                            {{ $notificacion->created_at?->format('d/m/Y H:i') }}
                        </small>

                    </div>

                    @if(!$notificacion->read_at)
                        <form method="POST"
                              action="{{ route('voluntario.notificaciones.leida', $notificacion->id) }}">

                            @csrf
                            @method('PATCH')

                            <button class="btn btn-outline-success btn-sm">
                                Marcar como leída
                            </button>
                        </form>
                    @endif

                </div>
            </div>

        @empty

            <div class="alert alert-light border">
                Todavía no tienes notificaciones.
            </div>

        @endforelse

        {{ $notificaciones->links('pagination::bootstrap-5') }}

    </div>

    <div class="text-center mt-4">
        <a href="{{ route('dashboard') }}"
           class="btn btn-outline-success">
            Volver al dashboard
        </a>
    </div>

</main>
</body>
</html>
