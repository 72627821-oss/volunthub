<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | VoluntHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>
<body class="vh-app bg-light">

    <!-- Navegación Superior -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="{{ route('home') }}">VoluntHub</a>
            <div class="navbar-nav ms-auto align-items-center">
                <a class="nav-link px-3" href="{{ route('home') }}">Inicio</a>
                <a class="nav-link px-3" href="{{ route('oportunidades.index') }}">Oportunidades</a>
                <a class="nav-link px-3" href="{{ route('nosotros') }}">Nosotros</a>
                <a class="nav-link px-3 fw-semibold text-dark ms-2" href="{{ route('login') }}">Iniciar sesión</a>
                <a class="btn text-white ms-2 px-3 fw-bold" style="background-color: #8cc63f; border: none;" href="{{ route('register') }}">Crear cuenta</a>
            </div>
        </div>
    </nav>

    <!-- Formulario e Interfaz -->
    <div class="container py-5">
        <div class="row align-items-center justify-content-between min-vh-75 py-4">
            
            <div class="col-lg-6 pe-lg-5 mb-5 mb-lg-0">
                <span class="text-uppercase text-muted small fw-bold">BIENVENIDO DE NUEVO</span>
                <h1 class="display-4 fw-bold mt-2 text-dark">
                    Sigue generando <br>
                    <span style="color: #8cc63f;">impacto con VoluntHub</span>
                </h1>
                <p class="lead text-secondary mt-3">
                    Inicia sesión para explorar oportunidades, gestionar tus postulaciones y continuar participando en iniciativas sociales.
                </p>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-lg p-4 rounded-4 bg-white">
                    <div class="card-body">
                        <span class="text-uppercase text-muted small fw-bold">ACCESO</span>
                        <h3 class="fw-bold text-dark mb-1">Iniciar sesión</h3>
                        <p class="text-muted small mb-4">Ingresa tus datos para continuar.</p>

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold text-muted">Correo electrónico</label>
                                <input type="email" name="email" id="email" class="form-control bg-light" placeholder="nombre@correo.com" value="{{ old('email') }}" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label small fw-semibold text-muted">Contraseña</label>
                                <input type="password" name="password" id="password" class="form-control bg-light" placeholder="Ingresa tu contraseña" required>
                            </div>

                            <button type="submit" class="btn w-100 py-3 fw-bold text-white rounded-3 mb-3" style="background-color: #8cc63f; border: none;">
                                Iniciar sesión
                            </button>

                            <div class="text-center">
                                <span class="small text-muted">¿Aún no tienes una cuenta? </span>
                                <a href="{{ route('register') }}" class="small fw-bold text-dark text-decoration-none">Crear cuenta</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>