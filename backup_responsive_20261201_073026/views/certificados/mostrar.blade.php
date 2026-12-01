<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Certificado | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #edf4ef;
            font-family: Georgia, serif;
        }

        .certificado {
            max-width: 950px;
            margin: 45px auto;
            padding: 65px 45px;
            background: white;
            border: 12px double #166534;
            text-align: center;
        }

        .marca {
            color: #166534;
            font-family: Arial, sans-serif;
            font-weight: bold;
            font-size: 30px;
        }

        .nombre {
            font-size: 34px;
            font-weight: bold;
            color: #14532d;
            margin: 25px 0;
        }

        .codigo {
            overflow-wrap: anywhere;
            font-size: 12px;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            body {
                background: white;
            }

            .no-imprimir {
                display: none !important;
            }

            .certificado {
                margin: 0 auto;
                padding: 35px;
                border-width: 8px;
                box-shadow: none;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>

<body class="vh-app">

<div class="container no-imprimir text-center mt-4">
    <button onclick="window.print()"
            class="btn btn-success">
        Imprimir o guardar como PDF
    </button>

    <a href="{{ route('dashboard') }}"
       class="btn btn-outline-success">
        Volver al dashboard
    </a>
</div>

<div class="certificado">

    <div class="marca">VoluntHub</div>

    <p class="text-muted mt-2">
        Plataforma de Voluntariado con Impacto Social
    </p>

    <hr>

    <h2 class="mt-4">CERTIFICADO DE PARTICIPACIÓN</h2>

    <p class="mt-4">
        Se hace constar que:
    </p>

    <div class="nombre">
        {{ $postulacion->voluntario?->name }}
    </div>

    <p>
        Participó satisfactoriamente en la actividad de voluntariado:
    </p>

    <h3 class="fw-bold">
        {{ $postulacion->oportunidad?->titulo }}
    </h3>

    <p class="mt-4">
        Organizada por
        <strong>
            {{ $postulacion->oportunidad?->organizacion?->nombre ?? 'Organización participante' }}
        </strong>
    </p>

    <p>
        Lugar: {{ $postulacion->oportunidad?->ubicacion }}
    </p>

    <p>
        Fecha de actividad:
        {{ $postulacion->oportunidad?->fecha }}
    </p>

    <h4 class="mt-4 text-success">
        {{ $postulacion->horas_validadas }}
        horas de voluntariado verificadas
    </h4>

    <p class="mt-4">
        Emitido el
        {{ $postulacion->certificado_emitido_at
            ? \Carbon\Carbon::parse($postulacion->certificado_emitido_at)->format('d/m/Y')
            : 'Fecha no disponible' }}
    </p>

    <hr class="mt-4">

    <p class="codigo">
        Código único:
        <strong>{{ $postulacion->certificado_codigo }}</strong>
    </p>

    <p class="small">
        Verifica la autenticidad en:
    </p>

    <p class="codigo">
        {{ route('certificados.verificar', $postulacion->certificado_codigo) }}
    </p>

    <p class="text-muted small mt-3">
        Constancia electrónica generada por VoluntHub
        a partir de la asistencia validada por la organización.
    </p>

</div>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
