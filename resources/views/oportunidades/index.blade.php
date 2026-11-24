<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Oportunidades | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    <style>
        body {
            background: #f6f9f6;
            font-family: Arial, sans-serif;
            color: #21372b;
        }

        .navbar-volunthub {
            background: white;
            border-bottom: 1px solid #e2eae4;
        }

        .brand {
            font-weight: 800;
            font-size: 25px;
            color: #14532d;
            text-decoration: none;
        }

        .brand:hover {
            color: #166534;
        }

        .hero {
            background: linear-gradient(120deg, #14532d, #16a34a);
            color: white;
            padding: 45px 25px;
            border-radius: 22px;
            margin-bottom: 30px;
        }

        .search-panel {
            background: white;
            padding: 22px;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .opportunity-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            height: 100%;
            border: 1px solid #e3eae5;
            box-shadow: 0 4px 18px rgba(0,0,0,.04);
            transition: transform .2s;
        }

        .opportunity-card:hover {
            transform: translateY(-4px);
        }

        .opportunity-image {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .favorite-button {
            background: white;
            border: none;
            border-radius: 50%;
            width: 42px;
            height: 42px;
            font-size: 24px;
            color: #8b9490;
            box-shadow: 0 3px 12px rgba(0,0,0,.15);
        }

        .favorite-button.active {
            color: #dc2626;
        }

        .favorite-button:hover {
            transform: scale(1.05);
        }

        .detail-button {
            background: #dcfce7;
            color: #14532d;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            padding: 12px 18px;
            display: block;
            text-align: center;
            text-decoration: none;
        }

        .detail-button:hover {
            background: #bbf7d0;
            color: #14532d;
        }

        .footer {
            background: #123f28;
            color: white;
            margin-top: 55px;
            padding: 35px 0;
        }

        @media(max-width:767px) {
            .hero {
                padding: 28px 20px;
            }

            .opportunity-image {
                height: 190px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-volunthub">
    <div class="container py-2">

        <a href="{{ route('home') }}" class="brand">
            VoluntHub
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal"
                aria-expanded="false"
                aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">

            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <a class="nav-link" href="{{ route('home') }}">
                    Inicio
                </a>

                <a class="nav-link active fw-bold"
                   href="{{ route('oportunidades.index') }}">
                    Oportunidades
                </a>

                <a class="nav-link" href="{{ route('nosotros') }}">
                    Nosotros
                </a>

                @auth
                    <a class="btn btn-outline-success"
                       href="{{ route('dashboard') }}">
                        Mi panel
                    </a>

                    <form method="POST"
                          action="{{ route('logout') }}">
                        @csrf

                        <button class="btn btn-outline-danger">
                            Cerrar sesión
                        </button>
                    </form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">
                        Iniciar sesión
                    </a>

                    <a class="btn btn-success"
                       href="{{ route('register') }}">
                        Crear cuenta
                    </a>
                @endauth

            </div>
        </div>
    </div>
</nav>

<main class="container py-5">

    <section class="hero">

        <span class="small fw-bold text-uppercase">
            VoluntHub · Comunidad y participación
        </span>

        <h1 class="display-5 fw-bold mt-2">
            Oportunidades de voluntariado
        </h1>

        <p class="mb-0">
            Explora actividades, encuentra causas que te
            interesen y participa en tu comunidad.
        </p>

    </section>

    <section class="search-panel mb-4">

        <form method="GET"
              action="{{ route('oportunidades.index') }}"
              class="row g-3 align-items-end">

            <div class="col-md-9">

                <label class="form-label fw-semibold">
                    Buscar oportunidades
                </label>

                <input type="search"
                       name="search"
                       class="form-control form-control-lg"
                       maxlength="100"
                       value="{{ $buscar }}"
                       placeholder="Título, categoría o ubicación">

            </div>

            <div class="col-md-3">

                <button class="btn btn-success btn-lg w-100">
                    Buscar
                </button>

            </div>

        </form>

        @if($buscar !== '')
            <div class="mt-3">
                <span class="text-muted">
                    Resultados para:
                    <strong>{{ $buscar }}</strong>
                </span>

                <a href="{{ route('oportunidades.index') }}"
                   class="ms-2 text-success">
                    Limpiar búsqueda
                </a>
            </div>
        @endif

    </section>

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-2 mb-4">

        <h2 class="h4 fw-bold mb-0">
            Actividades disponibles para explorar
        </h2>

        <span class="text-muted">
            {{ $oportunidades->total() }}
            oportunidades encontradas
        </span>

    </div>

    <div class="row g-4">

        @forelse($oportunidades as $item)

            @php
                $itemId = $item->getKey();

                $esFavorito = in_array(
                    $itemId,
                    $favoritosIds
                );

                $imagen = $item->imagen
                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->imagen)
                    : asset('img/bosques.jpg');

                $fechaPasada = $item->fecha
                    && $item->fecha < now()->toDateString();

                $disponible = $item->estado === 'disponible'
                    && !$fechaPasada;
            @endphp

            <div class="col-md-6 col-xl-4">

                <article class="opportunity-card d-flex flex-column">

                    <div class="position-relative">

                        <img src="{{ $imagen }}"
                             class="opportunity-image"
                             alt="Imagen de {{ $item->titulo }}"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='{{ asset('img/bosques.jpg') }}'">

                        <div class="position-absolute top-0 start-0
                                    end-0 p-3 d-flex justify-content-between
                                    align-items-start">

                            <span class="badge bg-light text-dark shadow-sm p-2">
                                {{ $item->categoria?->nombre ?? 'Voluntariado' }}
                            </span>

                            @auth
                                @if(auth()->user()->role === 'voluntario')

                                    <button type="button"
                                            class="favorite-button {{ $esFavorito ? 'active' : '' }}"
                                            data-id="{{ $itemId }}"
                                            data-url="{{ route('favoritos.toggle', $itemId) }}"
                                            aria-label="{{ $esFavorito ? 'Quitar de favoritos' : 'Agregar a favoritos' }}"
                                            title="Guardar en favoritos">
                                        ♥
                                    </button>

                                @endif
                            @endauth

                        </div>
                    </div>

                    <div class="p-4 d-flex flex-column flex-grow-1">

                        <div class="mb-2">
                            @if($disponible)

                                <span class="badge bg-success">
                                    Disponible
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    Cerrada o finalizada
                                </span>

                            @endif
                        </div>

                        <p class="small text-muted mb-1">
                            {{ $item->organizacion?->nombre ?? 'Organización' }}
                        </p>

                        <h3 class="h5 fw-bold">
                            {{ $item->titulo }}
                        </h3>

                        <p class="text-muted small">
                            {{ \Illuminate\Support\Str::limit($item->descripcion, 110) }}
                        </p>

                        <p class="small mb-2">
                            <strong>Fecha:</strong>
                            {{ $item->fecha }}
                        </p>

                        <p class="small mb-2">
                            <strong>Horario:</strong>
                            {{ substr((string)$item->hora_inicio, 0, 5) }}
                            -
                            {{ substr((string)$item->hora_fin, 0, 5) }}
                        </p>

                        <p class="small mb-4">
                            <strong>Ubicación:</strong>
                            {{ $item->ubicacion }}
                        </p>

                        <div class="mt-auto">

                            <a href="{{ route('oportunidades.show', $itemId) }}"
                               class="detail-button">
                                Ver detalles de la oportunidad
                            </a>

                        </div>
                    </div>

                </article>
            </div>

        @empty

            <div class="col-12">

                <div class="bg-white border rounded-4 p-5 text-center">

                    <h3 class="h4 fw-bold">
                        No encontramos oportunidades
                    </h3>

                    <p class="text-muted">
                        @if($buscar !== '')
                            No hay resultados que coincidan con tu búsqueda.
                            Prueba con otra palabra.
                        @else
                            Todavía no hay oportunidades registradas.
                        @endif
                    </p>

                    @if($buscar !== '')
                        <a href="{{ route('oportunidades.index') }}"
                           class="btn btn-outline-success">
                            Mostrar todas las oportunidades
                        </a>
                    @endif

                </div>

            </div>

        @endforelse

    </div>

    @if($oportunidades->hasPages())

        <div class="mt-5 d-flex justify-content-center">

            {{ $oportunidades->links('pagination::bootstrap-5') }}

        </div>

    @endif

</main>

<footer class="footer">

    <div class="container d-flex flex-wrap
                justify-content-between gap-3">

        <div>
            <h4 class="fw-bold">
                VoluntHub
            </h4>

            <p class="small mb-0">
                Conectamos personas con causas que transforman Cusco.
            </p>
        </div>

        <div class="d-flex align-items-center gap-3">

            <a href="{{ route('home') }}"
               class="text-white text-decoration-none">
                Inicio
            </a>

            <a href="{{ route('nosotros') }}"
               class="text-white text-decoration-none">
                Nosotros
            </a>

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.querySelectorAll('.favorite-button').forEach(button => {

        button.addEventListener('click', async function () {

            const url = this.dataset.url;
            const csrf = document.querySelector(
                'meta[name="csrf-token"]'
            ).content;

            this.disabled = true;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    }
                });

                if (response.status === 401) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                if (!response.ok) {
                    throw new Error('No se pudo actualizar el favorito.');
                }

                const data = await response.json();

                if (data.success) {
                    this.classList.toggle(
                        'active',
                        data.is_favorite
                    );

                    this.setAttribute(
                        'aria-label',
                        data.is_favorite
                            ? 'Quitar de favoritos'
                            : 'Agregar a favoritos'
                    );
                }

            } catch (error) {
                alert(
                    'No se pudo guardar el favorito. Inténtalo nuevamente.'
                );
            } finally {
                this.disabled = false;
            }

        });

    });
</script>

</body>
</html>
