<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Calendario | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
            background: linear-gradient(135deg, #14532d, #15803d);
            color: white;
            padding: 35px;
            border-radius: 18px;
        }

        .calendar {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 8px;
        }

        .day-header {
            text-align: center;
            font-weight: bold;
            padding: 12px 3px;
            background: #dcfce7;
            border-radius: 8px;
        }

        .day {
            min-height: 145px;
            background: white;
            border: 1px solid #e1e8e3;
            border-radius: 12px;
            padding: 10px;
            min-width: 0;
        }

        .other-month {
            background: #e9efeb;
            opacity: .65;
        }

        .today {
            border: 2px solid #15803d;
        }

        .day-number {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .event {
            display: block;
            background: #dcfce7;
            color: #14532d;
            border-radius: 7px;
            padding: 7px;
            margin-bottom: 6px;
            text-decoration: none;
            overflow-wrap: anywhere;
            font-size: 12px;
        }

        .event:hover {
            background: #bbf7d0;
            color: #14532d;
        }

        .event-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        @media(max-width: 767px) {
            .calendar {
                gap: 3px;
            }

            .day {
                padding: 5px;
                min-height: 75px;
                border-radius: 5px;
            }

            .day-header {
                font-size: 11px;
                padding: 6px 1px;
            }

            .event {
                font-size: 10px;
                padding: 4px;
            }

            .day-number {
                font-size: 12px;
            }

            .hero {
                padding: 25px 18px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark navbar-custom">
    <div class="container">
        <a href="{{ route('home') }}"
           class="navbar-brand fw-bold">
            VoluntHub
        </a>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('oportunidades.index') }}"
               class="btn btn-outline-light btn-sm">
                Oportunidades
            </a>

            <a href="{{ route('impacto.index') }}"
               class="btn btn-outline-light btn-sm">
                Impacto social
            </a>

            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
               class="btn btn-light btn-sm">
                Mi panel
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <section class="hero mb-4">
        <h1 class="fw-bold">
            Calendario de voluntariado
        </h1>

        <p class="mb-0">
            Descubre las actividades disponibles
            y organiza tu participación.
        </p>
    </section>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">

            <div class="d-flex flex-wrap
                        align-items-center
                        justify-content-between
                        gap-3 mb-4">

                <a href="{{ route('calendario.index', ['mes' => $mesAnterior]) }}"
                   class="btn btn-outline-success">
                    Mes anterior
                </a>

                <h3 class="fw-bold text-capitalize mb-0">
                    {{ $primerDia->locale('es')->translatedFormat('F Y') }}
                </h3>

                <a href="{{ route('calendario.index', ['mes' => $mesSiguiente]) }}"
                   class="btn btn-outline-success">
                    Mes siguiente
                </a>

            </div>

            <div class="calendar">

                @foreach(['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $nombre)
                    <div class="day-header">
                        {{ $nombre }}
                    </div>
                @endforeach

                @foreach($dias as $dia)

                    @php
                        $fecha = $dia->format('Y-m-d');

                        $actividades = $actividadesPorDia->get(
                            $fecha,
                            collect()
                        );

                        $esOtroMes = !$dia->isSameMonth(
                            $primerDia
                        );
                    @endphp

                    <div class="day
                        {{ $esOtroMes ? 'other-month' : '' }}
                        {{ $dia->isToday() ? 'today' : '' }}">

                        <div class="day-number">
                            {{ $dia->day }}
                        </div>

                        @foreach($actividades as $actividad)

                            <a class="event"
                               title="{{ $actividad->titulo }}"
                               href="{{ route('oportunidades.show', $actividad->getKey()) }}">

                                <strong>
                                    {{ substr((string) $actividad->hora_inicio, 0, 5) }}
                                </strong>

                                <div>
                                    {{ $actividad->titulo }}
                                </div>

                            </a>

                        @endforeach

                    </div>

                @endforeach

            </div>
        </div>
    </div>

    <h3 class="fw-bold mb-3">
        Actividades del calendario
    </h3>

    <div class="row g-3">

        @php
            $total = 0;
        @endphp

        @foreach($dias as $dia)

            @if($dia->isSameMonth($primerDia))

                @foreach($actividadesPorDia->get($dia->format('Y-m-d'), collect()) as $actividad)

                    @php
                        $total++;
                    @endphp

                    <div class="col-md-6 col-lg-4">
                        <div class="card event-card h-100">
                            <div class="card-body p-4">

                                <span class="badge bg-success mb-3">
                                    {{ $actividad->categoria?->nombre ?? 'Voluntariado' }}
                                </span>

                                <h5 class="fw-bold">
                                    {{ $actividad->titulo }}
                                </h5>

                                <p class="text-muted">
                                    {{ $actividad->ubicacion }}
                                </p>

                                <p class="mb-1">
                                    <strong>Fecha:</strong>
                                    {{ $dia->format('d/m/Y') }}
                                </p>

                                <p class="mb-1">
                                    <strong>Horario:</strong>
                                    {{ substr((string) $actividad->hora_inicio, 0, 5) }}
                                    -
                                    {{ substr((string) $actividad->hora_fin, 0, 5) }}
                                </p>

                                <p>
                                    <strong>Cupos totales:</strong>
                                    {{ $actividad->cupos }}
                                </p>

                                <div class="d-flex flex-wrap gap-2">

                                    <a href="{{ route('oportunidades.show', $actividad->getKey()) }}"
                                       class="btn btn-success btn-sm">
                                        Ver actividad
                                    </a>

                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($actividad->ubicacion) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-outline-success btn-sm">
                                        Google Maps
                                    </a>

                                </div>

                            </div>
                        </div>
                    </div>

                @endforeach

            @endif

        @endforeach

        @if($total === 0)
            <div class="col-12">
                <div class="alert alert-light border">
                    No hay actividades disponibles para este mes.
                    Puedes explorar otros meses.
                </div>
            </div>
        @endif

    </div>

    <div class="text-center mt-5">
        <a href="{{ route('oportunidades.index') }}"
           class="btn btn-outline-success">
            Ver todas las oportunidades
        </a>
    </div>

</div>

<footer class="text-center text-muted small py-4">
    VoluntHub — Calendario de oportunidades
</footer>

</body>
</html>
