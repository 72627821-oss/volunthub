<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $oportunidad->titulo }} | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f5f8f5;
            font-family: Arial, sans-serif;
            color: #20342b;
        }

        .navbar-custom {
            background: #14532d;
        }

        .detail-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(0,0,0,.06);
        }

        .cover-image {
            width: 100%;
            height: 330px;
            object-fit: cover;
        }

        .detail-box {
            background: #f0fdf4;
            border-radius: 12px;
            padding: 16px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">
</head>

<body class="vh-app">

<nav class="navbar navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand fw-bold"
           href="{{ route('home') }}">
            VoluntHub
        </a>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('oportunidades.index') }}"
               class="btn btn-outline-light btn-sm">
                Oportunidades
            </a>

            <a href="{{ route('mapa.index') }}"
               class="btn btn-outline-light btn-sm">
                Ubicaciones
            </a>

            <a href="{{ route('calendario.index') }}"
               class="btn btn-outline-light btn-sm">
                Calendario
            </a>
        </div>
    </div>
</nav>

<main class="container py-5" style="max-width:1000px">

    <a href="{{ route('oportunidades.index') }}"
       class="btn btn-outline-success mb-4">
        Volver a las oportunidades
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card detail-card">

        <img
            class="cover-image"
            src="{{ $oportunidad->imagen
                ? \Illuminate\Support\Facades\Storage::disk('public')->url($oportunidad->imagen)
                : asset('img/bosques.jpg') }}"
            alt="{{ $oportunidad->titulo }}">

        <div class="card-body p-4 p-lg-5">

            <span class="badge bg-success mb-3">
                {{ $oportunidad->categoria?->nombre ?? 'Voluntariado' }}
            </span>

            <p class="text-muted mb-1">
                {{ $oportunidad->organizacion?->nombre ?? 'Organización' }}
            </p>

            <h1 class="fw-bold mb-4">
                {{ $oportunidad->titulo }}
            </h1>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="detail-box">
                        <strong>Fecha</strong>
                        <p class="mb-0">{{ $oportunidad->fecha }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-box">
                        <strong>Horario</strong>
                        <p class="mb-0">
                            {{ substr((string) $oportunidad->hora_inicio, 0, 5) }}
                            -
                            {{ substr((string) $oportunidad->hora_fin, 0, 5) }}
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-box">
                        <strong>Cupos totales</strong>
                        <p class="mb-0">
                            {{ $oportunidad->cupos }}
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-box">
                        <strong>Estado</strong>
                        <p class="mb-0">
                            {{ ucfirst($oportunidad->estado ?? 'disponible') }}
                        </p>
                    </div>
                </div>
            </div>

            <h4 class="fw-bold">Sobre esta actividad</h4>

            <p class="text-muted mb-4"
               style="white-space:pre-line">{{ $oportunidad->descripcion }}</p>

            <section class="border rounded-4 p-4 mb-4">

                <h4 class="fw-bold">
                    Ubicación del voluntariado
                </h4>

                <p class="text-muted">
                    {{ $oportunidad->ubicacion }}
                </p>

                @if($oportunidad->ubicacion)
                    <div class="d-flex flex-wrap gap-2">
                        <a
                            href="https://www.google.com/maps/search/?api=1&query={{ urlencode($oportunidad->ubicacion) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-success">
                            Ver en Google Maps
                        </a>

                        <a
                            href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($oportunidad->ubicacion) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-outline-success">
                            Cómo llegar
                        </a>
                    </div>
                @endif

            </section>

            <div class="detail-box">

                <h5 class="fw-bold">
                    ¿Quieres participar?
                </h5>

                <p>
                    Postúlate y la organización podrá
                    revisar tu solicitud.
                </p>

                @auth
                    @if(auth()->user()->role === 'voluntario')

                        @if($yaPostulado)
                            <button class="btn btn-secondary" disabled>
                                Ya estás postulado
                            </button>
                        @elseif(
                            $oportunidad->estado === 'disponible'
                            && $oportunidad->fecha >= now()->toDateString()
                        )
                            <form method="POST"
                                  action="{{ route('oportunidades.postular', $oportunidad->getKey()) }}">
                                @csrf

                                <button class="btn btn-success">
                                    Quiero postularme
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary" disabled>
                                Convocatoria no disponible
                            </button>
                        @endif

                    @else
                        <p class="text-muted mb-0">
                            Solo los voluntarios pueden postularse.
                        </p>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="btn btn-success">
                        Iniciar sesión para postularme
                    </a>
                @endauth

            </div>
        </div>
    </div>
</main>

<footer class="text-center text-muted py-4">
    VoluntHub — Plataforma de voluntariado
</footer>

</body>
</html>
