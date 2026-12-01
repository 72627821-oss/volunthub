<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud en revisión | VoluntHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>
<body class="vh-app bg-light">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <section class="card shadow-sm border-0 p-4 p-md-5 text-center" style="max-width: 640px">
            <div class="display-5 mb-3">🏛️</div>
            <h1 class="h3">Solicitud de organización recibida</h1>
            <p class="text-muted">La cuenta de {{ auth()->user()->nombre_organizacion ?: auth()->user()->name }} está pendiente de aprobación. Podrás publicar oportunidades cuando el equipo administrador la acepte.</p>
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">Ir al inicio</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-success" type="submit">Cerrar sesión</button>
                </form>
            </div>
        </section>
    </main>
    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
