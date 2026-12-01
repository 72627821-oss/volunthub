<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Publicar oportunidad | VoluntHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f8f5;
            font-family: Arial, sans-serif;
            color: #24372d;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(0,0,0,.06);
        }

        .hero {
            background: linear-gradient(135deg, #14532d, #15803d);
            color: white;
            border-radius: 16px;
            padding: 25px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 11px;
        }

        .map-box {
            background: #eff8f0;
            border: 1px solid #d1e7d5;
            border-radius: 15px;
            padding: 20px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-global.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>

<body class="vh-app">
<div class="container py-5" style="max-width:850px">

    <div class="hero mb-4">
        <h2 class="fw-bold">Publicar nueva oportunidad</h2>

        <p class="mb-0">
            Crea una actividad de voluntariado e indica
            el lugar donde se realizará.
        </p>
    </div>

    <div class="card card-custom">
        <div class="card-body p-4 p-lg-5">

            <a href="{{ route('organizacion.panel') }}"
               class="btn btn-outline-success mb-4">
                Volver a mi panel
            </a>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('oportunidades.store') }}"
                  enctype="multipart/form-data">

                @csrf

                <h5 class="fw-bold mb-3">
                    Información de la actividad
                </h5>

                <div class="mb-3">
                    <label for="titulo" class="form-label">
                        Título de la oportunidad
                    </label>

                    <input type="text"
                           id="titulo"
                           name="titulo"
                           class="form-control"
                           maxlength="150"
                           value="{{ old('titulo') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label for="categoria" class="form-label">
                        Categoría
                    </label>

                    <select name="categoria"
                            id="categoria"
                            class="form-select"
                            required>
                        @foreach([
                            'Medio Ambiente',
                            'Educación',
                            'Protección Animal',
                            'Salud y Comunidad'
                        ] as $categoria)
                            <option value="{{ $categoria }}"
                                @selected(old('categoria') === $categoria)>
                                {{ $categoria }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="map-box mb-4">

                    <h5 class="fw-bold">
                        Ubicación del voluntariado
                    </h5>

                    <p class="text-muted small">
                        Escribe la dirección, distrito, provincia
                        y país donde se realizará la actividad.
                    </p>

                    <label for="ubicacion" class="form-label">
                        Dirección de la actividad
                    </label>

                    <input type="text"
                           id="ubicacion"
                           name="ubicacion"
                           class="form-control mb-3"
                           maxlength="150"
                           value="{{ old('ubicacion') }}"
                           placeholder="Ejemplo: Plaza de Armas, Cusco, Perú"
                           required>

                    <button type="button"
                            class="btn btn-outline-success"
                            onclick="buscarUbicacion()">
                        Buscar ubicación en Google Maps
                    </button>

                    <div id="resultadoMapa"
                         class="mt-3"
                         style="display:none">

                        <div class="alert alert-light border">
                            <strong>Dirección seleccionada:</strong>

                            <p id="direccionSeleccionada"
                               class="mb-2"></p>

                            <a id="abrirGoogleMaps"
                               href="#"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-success btn-sm">
                                Abrir y comprobar en Google Maps
                            </a>
                        </div>

                        <p class="small text-muted">
                            Comprueba que el resultado corresponda
                            al lugar correcto antes de publicar.
                        </p>
                    </div>
                </div>

                <h5 class="fw-bold mb-3">
                    Fecha y horario
                </h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="fecha" class="form-label">
                            Fecha
                        </label>

                        <input type="date"
                               id="fecha"
                               name="fecha"
                               class="form-control"
                               value="{{ old('fecha') }}"
                               min="{{ now()->format('Y-m-d') }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label for="hora_inicio" class="form-label">
                            Hora de inicio
                        </label>

                        <input type="time"
                               id="hora_inicio"
                               name="hora_inicio"
                               class="form-control"
                               value="{{ old('hora_inicio') }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label for="hora_fin" class="form-label">
                            Hora de finalización
                        </label>

                        <input type="time"
                               id="hora_fin"
                               name="hora_fin"
                               class="form-control"
                               value="{{ old('hora_fin') }}"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="cupos" class="form-label">
                        Número de voluntarios requeridos
                    </label>

                    <input type="number"
                           id="cupos"
                           name="cupos"
                           min="1"
                           max="10000"
                           class="form-control"
                           value="{{ old('cupos', 1) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label for="imagen" class="form-label">
                        Imagen de la oportunidad
                    </label>

                    <input type="file"
                           id="imagen"
                           name="imagen"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp">

                    <small class="text-muted">
                        JPG, PNG o WEBP. Máximo 2 MB.
                    </small>
                </div>

                <div class="mb-4">
                    <label for="descripcion" class="form-label">
                        Descripción de la actividad
                    </label>

                    <textarea id="descripcion"
                              name="descripcion"
                              rows="5"
                              class="form-control"
                              required>{{ old('descripcion') }}</textarea>
                </div>

                <button type="submit"
                        class="btn btn-success btn-lg w-100">
                    Publicar oportunidad
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function buscarUbicacion() {
    const campo = document.getElementById('ubicacion');
    const direccion = campo.value.trim();

    if (!direccion) {
        alert('Primero escribe la dirección.');
        campo.focus();
        return;
    }

    const url = 'https://www.google.com/maps/search/?api=1&query='
        + encodeURIComponent(direccion);

    document.getElementById('direccionSeleccionada')
        .textContent = direccion;

    document.getElementById('abrirGoogleMaps').href = url;

    document.getElementById('resultadoMapa')
        .style.display = 'block';
}
</script>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
