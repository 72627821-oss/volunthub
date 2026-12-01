<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Verificación de certificado | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>

<body class="vh-app bg-light">

<div class="container py-5" style="max-width:720px">

    <div class="card shadow-sm border-0">
        <div class="card-body p-5 text-center">

            <h2 class="fw-bold text-success mb-3">
                VoluntHub
            </h2>

            <h4>Verificación de certificado</h4>

            @if($valido)
                <div class="alert alert-success mt-4">
                    <h5 class="fw-bold">
                        Certificado válido
                    </h5>

                    <p class="mb-0">
                        Este código corresponde a una constancia
                        de participación registrada en VoluntHub.
                    </p>
                </div>
            @else
                <div class="alert alert-danger mt-4">
                    <h5 class="fw-bold">
                        Certificado no válido
                    </h5>

                    <p class="mb-0">
                        No se encontró una constancia válida
                        con el código proporcionado.
                    </p>
                </div>
            @endif

            <p class="text-muted small mt-4">
                Código consultado:
            </p>

            <p class="small text-break">
                {{ $codigo }}
            </p>

            <a href="{{ route('home') }}"
               class="btn btn-success mt-3">
                Ir a VoluntHub
            </a>

        </div>
    </div>
</div>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
