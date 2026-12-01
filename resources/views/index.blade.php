
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>VoluntHub | Voluntariado en Cusco</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=20261130">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif !important;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            color: #1a2b27;
        }

        .full-width-container {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            padding: 0 3rem;
        }

        /* CABECERA */
        .header-custom {
            width: 100%;
            background: #ffffff;
            border-bottom: 1px solid #eef2f0;
            padding: 1.25rem 0;
        }

        .volunthub-logo {
            width: 42px !important;
            height: 42px !important;
            max-width: 42px !important;
            max-height: 42px !important;
            object-fit: contain;
            flex-shrink: 0;
        }

        .volunthub-brand {
            font-size: 1.5rem;
            line-height: 1.2;
        }

        .nav-link-custom {
            font-size: 0.95rem;
            font-weight: 600;
            color: #4a5568;
            text-decoration: none;
            padding: 0.5rem 1rem;
            transition: all 0.2s;
            display: inline-block;
        }

        .nav-link-custom:hover {
            color: #477d22;
        }

        .nav-link-custom.active {
            color: #000000;
            border-bottom: 3px solid #8cc63f;
        }

        .btn-green-main {
            background-color: #8cc63f;
            color: #000000;
            font-weight: 700;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            display: inline-block;
            border: none;
            font-size: 0.95rem;
        }

        .btn-green-main:hover {
            background-color: #7bb436;
            color: #000000;
        }

        .volunthub-toggler {
            border: 1px solid #dbe8d5;
            border-radius: 10px;
            padding: 8px 11px;
            box-shadow: none !important;
        }

        /* HERO */
        .hero-custom {
            padding: 4rem 0 5rem;
            background: linear-gradient(180deg, #ffffff 0%, #f7faf6 100%);
        }

        .hero-title-custom {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -1.5px;
            color: #111827;
        }

        .hero-title-custom span {
            color: #8cc63f;
        }

        .card-gradient-hero {
            border-radius: 40px;
            min-height: 480px;
            width: 100%;
            position: relative;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .badge-floating-custom {
            background: #ffffff;
            border-radius: 16px;
            padding: 1rem 1.25rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            position: absolute;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            z-index: 2;
        }

        .badge-floating-custom.top-right {
            top: 40px;
            right: 20px;
        }

        .badge-floating-custom.bottom-left {
            bottom: 40px;
            left: 20px;
        }

        .icon-box-small {
            width: 36px;
            height: 36px;
            background: #f0fdf4;
            color: #8cc63f;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* OPORTUNIDADES */
        .card-opportunity {
            border-radius: 24px;
            overflow: hidden;
            border: none;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            height: 100%;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-opportunity:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.1);
        }

        .card-img-header {
            display: block;
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .like-heart-btn {
            width: 38px;
            height: 38px;
            background: #ffffff;
            border-radius: 50%;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            z-index: 5;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .like-heart-btn:hover {
            transform: scale(1.1);
        }

        .like-heart-btn.active svg {
            fill: #e63946;
            stroke: #e63946;
        }

        .step-card-custom {
            background: #ffffff;
            border-radius: 24px;
            padding: 2.5rem 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            height: 100%;
        }

        .footer-dark-custom {
            background-color: #0d3b36;
            color: #ffffff;
            padding: 5rem 0 3rem;
        }

        .ms-n2 {
            margin-left: -0.5rem !important;
        }

        /* TABLET */
        @media (max-width: 991.98px) {
            .full-width-container {
                padding-left: 24px;
                padding-right: 24px;
            }

            .header-custom {
                padding: 12px 0;
            }

            .header-custom .navbar-collapse {
                padding-top: 15px;
            }

            .header-custom .navbar-nav {
                align-items: stretch;
                gap: 5px;
            }

            .header-custom .nav-link-custom {
                display: block;
                padding: 12px 14px;
                border-radius: 10px;
            }

            .header-custom .nav-link-custom.active {
                background: #f0f8e8;
                border-bottom: none;
                color: #477d22;
            }

            .header-custom .btn-green-main {
                display: block;
                text-align: center;
                margin-top: 5px;
            }

            .header-custom form button {
                width: 100%;
                padding: 10px;
            }

            .hero-custom {
                padding: 40px 0 55px;
            }

            .hero-title-custom {
                font-size: clamp(2.4rem, 5.7vw, 3.6rem);
                line-height: 1.12;
                letter-spacing: -1px;
            }

            .card-gradient-hero {
                min-height: 380px;
                border-radius: 25px;
            }

            .step-card-custom {
                padding: 25px 20px;
            }

            .footer-dark-custom {
                padding: 55px 0 35px;
            }
        }

        /* CELULARES */
        @media (max-width: 575.98px) {
            .full-width-container {
                padding-left: 16px;
                padding-right: 16px;
            }

            .header-custom {
                padding: 10px 0;
            }

            .header-custom .volunthub-logo {
                width: 34px !important;
                height: 34px !important;
                max-width: 34px !important;
                max-height: 34px !important;
            }

            .header-custom .volunthub-brand {
                font-size: 1.2rem;
            }

            .hero-custom {
                padding: 35px 0 45px;
            }

            .hero-title-custom {
                font-size: clamp(2rem, 9vw, 2.7rem);
                line-height: 1.13;
                letter-spacing: -0.8px;
                margin-top: 10px;
                overflow-wrap: break-word;
            }

            .hero-title-custom br {
                display: none;
            }

            .hero-custom p {
                font-size: 15px !important;
                line-height: 1.65 !important;
            }

            .hero-buttons {
                flex-wrap: wrap;
                gap: 12px !important;
                margin-bottom: 30px !important;
            }

            .hero-buttons .btn-green-main {
                font-size: 14px !important;
                padding: 13px 18px !important;
            }

            .hero-buttons .btn-link {
                font-size: 14px !important;
                padding: 10px 0 !important;
            }

            .card-gradient-hero {
                min-height: 310px;
                border-radius: 20px;
            }

            .badge-floating-custom {
                padding: 9px 11px;
                gap: 8px;
                border-radius: 12px;
                max-width: 85%;
            }

            .badge-floating-custom.top-right {
                top: 14px;
                right: 12px;
            }

            .badge-floating-custom.bottom-left {
                bottom: 14px;
                left: 12px;
            }

            .badge-floating-custom strong {
                font-size: 11px !important;
            }

            .badge-floating-custom span {
                font-size: 10px !important;
            }

            .badge-floating-custom .icon-box-small {
                width: 30px;
                height: 30px;
                flex-shrink: 0;
            }

            .section-heading {
                font-size: clamp(1.7rem, 7vw, 2.3rem);
                line-height: 1.2;
            }

            .section-heading-row {
                align-items: flex-start !important;
                flex-direction: column;
                gap: 12px;
            }

            .card-opportunity {
                border-radius: 18px;
            }

            .card-img-header {
                height: 190px;
            }

            .step-card-custom {
                padding: 25px 20px;
                border-radius: 18px;
            }

            .footer-dark-custom {
                padding: 45px 0 25px;
            }

            .footer-stat {
                width: 100%;
                border-left: none !important;
                border-bottom: 1px solid rgba(255,255,255,0.12);
                padding: 15px 0;
            }

            .footer-links {
                flex-wrap: wrap;
                gap: 14px !important;
                justify-content: center;
            }
        }

        @media (max-width: 360px) {
            .full-width-container {
                padding-left: 12px;
                padding-right: 12px;
            }

            .hero-title-custom {
                font-size: 1.9rem;
            }

            .card-gradient-hero {
                min-height: 260px;
            }
        }
    
/* INICIO - RESPONSIVE CORREGIDO */

.header-custom .navbar {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    width: 100%;
}

.header-custom .navbar-brand {
    display: inline-flex !important;
    align-items: center;
    flex-shrink: 0;
    min-width: 0;
}

.header-custom .navbar-collapse {
    min-width: 0;
}

.header-custom .navbar-toggler {
    margin-left: auto;
    flex-shrink: 0;
}

@media (max-width: 991.98px) {

    .header-custom .navbar-collapse {
        flex-basis: 100%;
        width: 100%;
        margin-top: 12px;
    }

    .header-custom .navbar-nav {
        display: flex;
        flex-direction: column;
        align-items: stretch !important;
        gap: 5px;
        padding: 14px;
        background: white;
        border: 1px solid #e7eee5;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(0,0,0,.06);
    }

    .header-custom .nav-link-custom {
        display: block;
        width: 100%;
        text-align: center;
        padding: 12px;
    }

    .header-custom .btn-green-main {
        display: block;
        text-align: center;
        width: 100%;
    }

    .hero-custom .row > div {
        min-width: 0;
    }

    .hero-title-custom {
        overflow-wrap: break-word;
    }
}

@media (max-width: 575.98px) {

    .header-custom .volunthub-logo {
        width: 36px !important;
        height: 36px !important;
    }

    .header-custom .volunthub-brand {
        font-size: 1.15rem !important;
    }

    .hero-title-custom {
        font-size: clamp(1.8rem, 8vw, 2.4rem);
        line-height: 1.15;
    }

    .hero-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .hero-buttons a {
        max-width: 100%;
    }

    .card-gradient-hero {
        max-width: 100%;
    }
}

</style>
<link rel="stylesheet" href="{{ asset('css/vh-confirm-global.css') }}?v=1">
</head>

<body>

    <!-- HEADER -->
    <header class="header-custom">
        <div class="full-width-container">
            <nav class="navbar navbar-expand-lg p-0">

                <a href="{{ route('home') }}"
                   class="navbar-brand d-flex align-items-center text-decoration-none m-0">

                    <img src="{{ asset('img/logo.jpg') }}"
                         alt="VoluntHub"
                         width="42"
                         height="42"
                         class="volunthub-logo me-2"
                         onerror="this.style.display='none'">

                    <span class="fw-bold text-dark volunthub-brand">
                        VoluntHub
                    </span>
                </a>

                <button class="navbar-toggler volunthub-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#menuVoluntHub"
                        aria-controls="menuVoluntHub"
                        aria-expanded="false"
                        aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuVoluntHub">
                    <div class="navbar-nav ms-lg-auto align-items-lg-center gap-lg-3">

                        <a href="{{ route('home') }}"
                           class="nav-link-custom active">
                            Inicio
                        </a>

                        <a href="{{ route('oportunidades.index') }}"
                           class="nav-link-custom">
                            Oportunidades
                        </a>

                        <a href="{{ route('nosotros') }}"
                           class="nav-link-custom">
                            Nosotros
                        </a>

                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="nav-link-custom fw-bold text-success">
                                Mi Panel
                            </a>

                            <form method="POST"
                                  action="{{ route('logout') }}"
                                  class="m-0">
                                @csrf

                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm rounded-3">
                                    Cerrar sesión
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                               class="nav-link-custom">
                                Iniciar sesión
                            </a>

                            <a href="{{ route('register') }}"
                               class="btn-green-main">
                                Crear cuenta
                            </a>
                        @endauth

                    </div>
                </div>

            </nav>
        </div>
    </header>

    <main>

        <!-- HERO -->
        <section class="hero-custom">
            <div class="full-width-container">

                <div class="row align-items-center">

                    <div class="col-lg-6 pe-lg-5 mb-5 mb-lg-0">

                        <span class="fw-bold small text-uppercase mb-2 d-block"
                              style="color: #8cc63f;">
                            ✦ HAZ QUE TU TIEMPO CUENTE
                        </span>

                        <h1 class="hero-title-custom">
                            Conecta con causas <br>
                            <span>sociales en Cusco</span>
                        </h1>

                        <p class="fs-5 text-secondary mt-4 mb-4"
                           style="max-width: 520px; line-height: 1.6;">
                            Encuentra oportunidades cercanas, comparte tus talentos
                            y sé parte del cambio que nuestra comunidad necesita.
                        </p>

                        <div class="hero-buttons d-flex align-items-center gap-3 pt-2 mb-5">
                            <a href="{{ route('oportunidades.index') }}"
                               class="btn-green-main fs-6 px-4 py-3">
                                Buscar voluntariados &rarr;
                            </a>

                            <a href="{{ route('nosotros') }}"
                               class="btn btn-link text-dark fw-bold text-decoration-none px-3 fs-6">
                                Conoce cómo funciona
                            </a>
                        </div>

                        <div class="d-flex align-items-center pt-3">
                            <div class="d-flex me-3">
                                <span class="badge rounded-circle bg-warning text-dark p-2 border border-2 border-white shadow-sm">MC</span>
                                <span class="badge rounded-circle bg-info text-dark p-2 border border-2 border-white shadow-sm ms-n2">JP</span>
                                <span class="badge rounded-circle bg-secondary text-white p-2 border border-2 border-white shadow-sm ms-n2">AL</span>
                            </div>

                            <div>
                                <strong class="d-block text-dark small">
                                    Personas comprometidas
                                </strong>
                                <span class="text-muted extra-small">
                                    con causas sociales en Cusco
                                </span>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-6 ps-lg-4">

                        <div class="card-gradient-hero">

                            <img src="{{ asset('img/hero-cusco.jpeg') }}"
                                 alt="Voluntariado en Cusco"
                                 class="w-100 h-100 object-fit-cover position-absolute top-0 start-0"
                                 onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1526772662000-3f88f10405ff?w=800'">

                            <div class="badge-floating-custom top-right">
                                <div class="icon-box-small">✦</div>

                                <div>
                                    <strong class="d-block small text-dark">
                                        Nuevas oportunidades
                                    </strong>

                                    <span class="text-muted extra-small"
                                          style="font-size: 0.75rem;">
                                        Descubre cómo ayudar
                                    </span>
                                </div>
                            </div>

                            <div class="badge-floating-custom bottom-left">
                                <div class="icon-box-small">✓</div>

                                <div>
                                    <strong class="d-block small text-dark">
                                        Impacto social
                                    </strong>

                                    <span class="text-muted extra-small"
                                          style="font-size: 0.75rem;">
                                        Organizaciones locales
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- OPORTUNIDADES DESTACADAS -->
        <section class="py-5 bg-white">
            <div class="full-width-container py-4">

                <span class="fw-bold small text-uppercase d-block mb-1"
                      style="color: #8cc63f;">
                    OPORTUNIDADES DESTACADAS
                </span>

                <div class="section-heading-row d-flex justify-content-between align-items-end mb-4">
                    <h2 class="section-heading fw-bold text-dark display-5 mb-0">
                        Una causa está esperando por ti
                    </h2>

                    <a href="{{ route('oportunidades.index') }}"
                       class="text-muted fw-bold text-decoration-none">
                        Ver todas &rarr;
                    </a>
                </div>

                <div class="row g-4">

                    @php
                        $listaOportunidades = isset($oportunidades)
                            ? $oportunidades
                            : \App\Models\Oportunidad::take(3)->get();
                    @endphp

                    @forelse($listaOportunidades as $item)

                        @php
                            $itemId = $item->id ?? $item->id_oportunidad ?? $item->getKey();
                        @endphp

                        <div class="col-12 col-md-6 col-lg-4">

                            <div class="card-opportunity"
                                 onclick="if({{ $itemId ? 'true' : 'false' }}) location.href='{{ route('oportunidades.show', $itemId ?? 1) }}'">

                                <div class="position-relative">

                                    <img
                                        src="{{ $item->imagen ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->imagen) : asset('img/sin-imagen.svg') }}"
                                        alt="{{ $item->titulo }}"
                                        class="card-img-header"
                                        loading="lazy"
                                        decoding="async"
                                        onerror="this.onerror=null;this.src='{{ asset('img/sin-imagen.svg') }}'">

                                    <div class="position-absolute top-0 start-0 end-0 p-3 d-flex justify-content-between align-items-center">

                                        <span class="badge bg-white text-dark rounded-pill px-3 py-2 fw-normal shadow-sm">
                                            {{ $item->categoria?->nombre ?? 'Voluntariado' }}
                                        </span>

                                        @auth
                                            @php
                                                $esFavorito = false;

                                                try {
                                                    if (auth()->user()->favoritos) {
                                                        $esFavorito = auth()->user()
                                                            ->favoritos
                                                            ->pluck($item->getKeyName())
                                                            ->contains($itemId);
                                                    }
                                                } catch (\Exception $e) {
                                                    $esFavorito = false;
                                                }
                                            @endphp

                                            <button type="button"
                                                    class="like-heart-btn {{ $esFavorito ? 'active' : '' }}"
                                                    onclick="toggleHeart(event, {{ $itemId ?? 0 }}, this)">
                                        @else
                                            <button type="button"
                                                    class="like-heart-btn"
                                                    onclick="toggleHeart(event, {{ $itemId ?? 0 }}, this)">
                                        @endauth

                                            <svg width="18" height="18"
                                                 viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="#555"
                                                 stroke-width="2">
                                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                            </svg>

                                        </button>
                                    </div>
                                </div>

                                <div class="p-4">
                                    <span class="text-uppercase text-muted fw-bold"
                                          style="font-size: 0.75rem;">
                                        {{ $item->organizacion?->nombre ?? 'Organización' }}
                                    </span>

                                    <h4 class="fw-bold text-dark my-2 fs-5">
                                        {{ $item->titulo }}
                                    </h4>

                                    <p class="text-muted small mb-1">
                                        📅 {{ $item->fecha }}
                                    </p>

                                    <p class="text-muted small mb-1">
                                        🕒 {{ \Illuminate\Support\Str::substr($item->hora_inicio, 0, 5) }}
                                        -
                                        {{ \Illuminate\Support\Str::substr($item->hora_fin, 0, 5) }}
                                    </p>

                                    <p class="text-muted small mb-0">
                                        📍 {{ $item->ubicacion }}
                                    </p>
                                </div>

                            </div>
                        </div>

                    @empty

                        <div class="col-12 text-center text-muted py-5">
                            <p class="fs-5">
                                No hay oportunidades registradas todavía.
                            </p>
                        </div>

                    @endforelse

                </div>
            </div>
        </section>

        <!-- COMO FUNCIONA -->
        <section class="py-5" style="background-color: #f8faf7;">
            <div class="full-width-container text-center py-4">

                <span class="fw-bold small text-uppercase d-block mb-1"
                      style="color: #8cc63f;">
                    ¿CÓMO FUNCIONA?
                </span>

                <h2 class="section-heading fw-bold text-dark display-5 mb-2">
                    Empieza a generar impacto
                </h2>

                <p class="text-muted mb-5">
                    Encontrar una oportunidad de voluntariado puede ser sencillo con VoluntHub.
                </p>

                <div class="row g-4 text-start">

                    <div class="col-12 col-md-4">
                        <div class="step-card-custom">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="icon-box-small p-3"
                                     style="width: 48px; height: 48px;">
                                    👤
                                </div>

                                <span class="display-3 fw-bold text-muted opacity-25">
                                    01
                                </span>
                            </div>

                            <h4 class="fw-bold text-dark">
                                Crea tu cuenta
                            </h4>

                            <p class="text-muted small mb-0">
                                Regístrate como voluntario y completa tu información básica,
                                intereses y habilidades.
                            </p>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="step-card-custom">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="icon-box-small p-3"
                                     style="width: 48px; height: 48px;">
                                    🔍
                                </div>

                                <span class="display-3 fw-bold text-muted opacity-25">
                                    02
                                </span>
                            </div>

                            <h4 class="fw-bold text-dark">
                                Encuentra una causa
                            </h4>

                            <p class="text-muted small mb-0">
                                Busca oportunidades según la categoría, ubicación o disponibilidad
                                que mejor se adapte a ti.
                            </p>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="step-card-custom">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="icon-box-small p-3"
                                     style="width: 48px; height: 48px;">
                                    ♥
                                </div>

                                <span class="display-3 fw-bold text-muted opacity-25">
                                    03
                                </span>
                            </div>

                            <h4 class="fw-bold text-dark">
                                Participa
                            </h4>

                            <p class="text-muted small mb-0">
                                Postula a una oportunidad y forma parte de actividades
                                que buscan generar impacto social.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer-dark-custom">

        <div class="full-width-container">

            <div class="row align-items-center border-bottom border-secondary border-opacity-25 pb-5 mb-5">

                <div class="col-md-4 mb-4 mb-md-0">
                    <span class="text-uppercase text-white-50 fw-bold d-block mb-1"
                          style="font-size: 12px;">
                        NUESTRO IMPACTO
                    </span>

                    <h3 class="fw-bold mb-0 text-white fs-2">
                        Crece con cada persona
                    </h3>
                </div>

                <div class="col-md-8">
                    <div class="row text-center">

                        <div class="col-4 footer-stat border-start border-secondary border-opacity-25">
                            <h2 class="fw-bold display-5 mb-0" style="color: #8cc63f;">
                                +500
                            </h2>

                            <span class="small text-white-50">
                                Voluntarios registrados
                            </span>
                        </div>

                        <div class="col-4 footer-stat border-start border-secondary border-opacity-25">
                            <h2 class="fw-bold display-5 mb-0" style="color: #8cc63f;">
                                +30
                            </h2>

                            <span class="small text-white-50">
                                Organizaciones aliadas
                            </span>
                        </div>

                        <div class="col-4 footer-stat border-start border-secondary border-opacity-25">
                            <h2 class="fw-bold display-5 mb-0" style="color: #8cc63f;">
                                +1200
                            </h2>

                            <span class="small text-white-50">
                                Horas de voluntariado
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">

                <div class="mb-3 mb-md-0">
                    <span class="fw-bold fs-3 text-white">
                        VoluntHub
                    </span>

                    <p class="small text-white-50 mb-0 mt-1">
                        Conectamos personas con causas que transforman Cusco.
                    </p>
                </div>

                <div class="footer-links d-flex gap-4 small text-white-50">

                    <a href="{{ route('oportunidades.index') }}"
                       class="text-white-50 text-decoration-none">
                        Oportunidades
                    </a>

                    <a href="{{ route('nosotros') }}"
                       class="text-white-50 text-decoration-none">
                        Nosotros
                    </a>

                    <a href="#"
                       class="text-white-50 text-decoration-none">
                        Contacto
                    </a>

                    <span>© 2026 VoluntHub</span>
                </div>

            </div>

        </div>
    </footer>

    <!-- FAVORITOS: CONSERVAMOS TU FUNCION -->
    <script>
        function toggleHeart(event, id, btn) {
            event.stopPropagation();

            if (!id) return;

            fetch(`/favoritos/toggle/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(res => {
                if (res.status === 401) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                return res.json();
            })
            .then(data => {
                if (data && data.success) {
                    if (data.is_favorite) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                }
            });
        }
    </script>

    <!-- BOOTSTRAP JS PARA EL MENU MOVIL -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script defer src="{{ asset('js/vh-confirm-global.js') }}?v=1"></script>
</body>
</html>
