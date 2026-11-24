<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Mis recomendaciones | VoluntHub</title>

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
            min-height: 100vh;
            color: white;
            padding: 25px;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 12px;
            text-decoration: none;
            border-radius: 9px;
        }

        .sidebar a:hover {
            background: #166534;
        }

        .hero {
            background: linear-gradient(
                135deg, #14532d, #15803d
            );
            border-radius: 18px;
            padding: 30px;
            color: white;
        }

        .custom-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .match {
            background: #dcfce7;
            color: #166534;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        @media(max-width:767px) {
            .sidebar {
                min-height: auto;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">
</head>

<body class="vh-app">
<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar">
            <h3 class="fw-bold mb-4">VoluntHub</h3>

            <p>Panel del voluntario</p>

            <a href="{{ route('dashboard') }}">
                Mi dashboard
            </a>

            <a href="{{ route('voluntario.recomendaciones') }}">
                Recomendaciones
            </a>

            <a href="{{ route('oportunidades.index') }}">
                Explorar oportunidades
            </a>

            <a href="{{ route('calendario.index') }}">
                Calendario
            </a>

            <a href="{{ route('home') }}">
                Página principal
            </a>

            <hr>

            <form action="{{ route('logout') }}"
                  method="POST">
                @csrf
                <button class="btn btn-light w-100">
                    Cerrar sesión
                </button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 p-4 p-lg-5">

            <section class="hero mb-4">
                <h2 class="fw-bold">
                    Oportunidades para ti
                </h2>

                <p class="mb-0">
                    Descubre actividades relacionadas con
                    tus intereses y habilidades.
                </p>
            </section>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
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

            <div class="card custom-card mb-5">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-3">
                        Mi perfil de voluntariado
                    </h4>

                    <p class="text-muted">
                        Escribe tus intereses y habilidades
                        separados por comas.
                    </p>

                    <form method="POST"
                          action="{{ route('voluntario.preferencias.actualizar') }}">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Mis intereses
                            </label>

                            <textarea
                                name="intereses"
                                class="form-control"
                                rows="3"
                                maxlength="1000"
                                placeholder="Ejemplo: medio ambiente, educación, animales, salud">{{ old('intereses', $usuario->intereses) }}</textarea>

                            <div class="form-text">
                                Temas que te gustaría apoyar.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Mis habilidades
                            </label>

                            <textarea
                                name="habilidades"
                                class="form-control"
                                rows="3"
                                maxlength="1000"
                                placeholder="Ejemplo: informática, enseñanza, diseño, fotografía">{{ old('habilidades', $usuario->habilidades) }}</textarea>

                            <div class="form-text">
                                Actividades en las que puedes contribuir.
                            </div>
                        </div>

                        <button class="btn btn-success">
                            Guardar preferencias
                        </button>

                    </form>
                </div>
            </div>

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-2 mb-4">

                <div>
                    <h3 class="fw-bold mb-1">
                        Recomendaciones
                    </h3>

                    <p class="text-muted mb-0">
                        @if($tienePreferencias)
                            Ordenadas según su coincidencia
                            con tu perfil.
                        @else
                            Registra tus preferencias para
                            recibir recomendaciones más relevantes.
                        @endif
                    </p>
                </div>

                <a href="{{ route('oportunidades.index') }}"
                   class="btn btn-outline-success">
                    Ver todas
                </a>
            </div>

            <div class="row g-4">
                @forelse($recomendaciones as $item)

                    @php
                        $oportunidad = $item['oportunidad'];
                        $puntuacion = $item['puntuacion'];
                        $coincidencias = $item['coincidencias'];
                    @endphp

                    <div class="col-md-6 col-xl-4">
                        <div class="card custom-card h-100">

                            <div class="card-body p-4">

                                <div class="d-flex flex-wrap
                                            justify-content-between
                                            align-items-center gap-2 mb-3">

                                    <span class="badge bg-success">
                                        {{ $oportunidad->categoria?->nombre ?? 'Voluntariado' }}
                                    </span>

                                    @if($puntuacion > 0)
                                        <span class="match">
                                            {{ $puntuacion }}
                                            puntos de afinidad
                                        </span>
                                    @endif

                                </div>

                                <h5 class="fw-bold">
                                    {{ $oportunidad->titulo }}
                                </h5>

                                <p class="text-muted">
                                    {{ \Illuminate\Support\Str::limit(
                                        $oportunidad->descripcion,
                                        130
                                    ) }}
                                </p>

                                <p class="small mb-2">
                                    <strong>Ubicación:</strong>
                                    {{ $oportunidad->ubicacion }}
                                </p>

                                <p class="small mb-2">
                                    <strong>Fecha:</strong>
                                    {{ $oportunidad->fecha }}
                                </p>

                                <p class="small mb-3">
                                    <strong>Cupos totales:</strong>
                                    {{ $oportunidad->cupos }}
                                </p>

                                @if(count($coincidencias) > 0)
                                    <p class="small fw-semibold mb-2">
                                        Coincide con:
                                    </p>

                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        @foreach($coincidencias as $palabra)
                                            <span class="badge bg-light
                                                         text-success border">
                                                {{ $palabra }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="d-flex gap-2 flex-wrap">

                                    <a href="{{ route('oportunidades.show', $oportunidad->getKey()) }}"
                                       class="btn btn-success btn-sm">
                                        Ver oportunidad
                                    </a>

                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($oportunidad->ubicacion) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-outline-success btn-sm">
                                        Google Maps
                                    </a>

                                </div>

                            </div>
                        </div>
                    </div>

                @empty

                    <div class="col-12">
                        <div class="alert alert-light border">
                            No hay oportunidades disponibles
                            para recomendar actualmente.
                        </div>
                    </div>

                @endforelse
            </div>

            <footer class="text-center
                           text-muted small py-5">
                VoluntHub — Recomendaciones personalizadas
            </footer>

        </main>
    </div>
</div>
</body>
</html>
