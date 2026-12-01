
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>Crear cuenta | VoluntHub Cusco</title>

    <!-- FUENTE -->
    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- ICONOS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- ESTILOS EXISTENTES -->
    <link
        rel="stylesheet"
        href="{{ asset('css/styles.css') }}?v=1">

    <link
        rel="stylesheet"
        href="{{ asset('css/volunthub-global.css') }}?v=1">

    <style>
        :root {
            --vh-green: #8cc63f;
            --vh-green-hover: #7bb532;
            --vh-dark: #0d3b36;
            --vh-bg: #f7faf6;
            --vh-text: #1a2b27;
            --vh-muted: #718178;
            --vh-border: #e1eae1;
        }

        * {
            box-sizing: border-box;
        }

        body.vh-app {
            margin: 0;
            min-height: 100vh;
            background: var(--vh-bg);
            color: var(--vh-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        a {
            text-decoration: none;
        }

        /* DISTRIBUCIÓN */

        .auth-layout {
            display: grid;
            grid-template-columns: minmax(0, 420px) minmax(0, 1fr);
            min-height: 100vh;
        }

        /* PANEL IZQUIERDO */

        .auth-aside {
            background: linear-gradient(
                155deg,
                #0d3b36 0%,
                #185b48 65%,
                #34784d 100%
            );
            color: white;
            padding: 48px 38px;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .auth-aside::after {
            content: "";
            position: absolute;
            width: 360px;
            height: 360px;
            border: 55px solid rgba(140,198,63,.13);
            border-radius: 50%;
            bottom: -180px;
            left: -120px;
            pointer-events: none;
        }

        .auth-logo {
            color: white;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1.3px;
            position: relative;
            z-index: 1;
        }

        .auth-logo span {
            color: var(--vh-green);
        }

        .auth-logo:hover {
            color: white;
        }

        .auth-aside-content {
            margin: auto 0;
            position: relative;
            z-index: 1;
        }

        .auth-eyebrow {
            font-size: 11px;
            font-weight: 800;
            color: #c9ecac;
            letter-spacing: 1.4px;
        }

        .auth-aside h1 {
            font-size: clamp(29px, 3.3vw, 41px);
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -1.2px;
            margin: 16px 0 22px;
        }

        .auth-aside-description {
            font-size: 13px;
            color: #d9eade;
            line-height: 1.9;
        }

        .auth-benefit {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin-top: 23px;
        }

        .auth-benefit-icon {
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: rgba(140,198,63,.17);
            color: #c8ed9f;
            font-size: 19px;
        }

        .auth-benefit strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .auth-benefit p {
            color: #d3e4d9;
            font-size: 11px;
            line-height: 1.8;
            margin: 0;
        }

        .auth-aside-footer {
            color: #c4d9ca;
            font-size: 11px;
            position: relative;
            z-index: 1;
        }

        /* ÁREA PRINCIPAL */

        .auth-main {
            padding: 34px 22px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 0;
        }

        .auth-card {
            width: 100%;
            max-width: 720px;
            background: white;
            border: 1px solid var(--vh-border);
            border-radius: 23px;
            padding: 35px;
            box-shadow: 0 12px 40px rgba(13,59,54,.06);
        }

        .auth-title {
            color: var(--vh-dark);
            font-weight: 800;
            font-size: clamp(24px, 3vw, 29px);
            letter-spacing: -.7px;
        }

        .auth-description {
            color: var(--vh-muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* SELECCIÓN DE ROLES */

        .auth-section-label {
            display: block;
            color: #405b49;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .role-option-box {
            display: block;
            height: 100%;
            padding: 20px 13px;
            border: 2px solid #e5eee5;
            background: white;
            border-radius: 15px;
            cursor: pointer;
            text-align: center;
            transition: border-color .2s, background .2s;
        }

        .role-option-box:hover {
            border-color: #accf90;
        }

        .role-option-box i {
            display: block;
            font-size: 29px;
            color: #588e3b;
            margin-bottom: 10px;
        }

        .role-option-box strong {
            display: block;
            font-size: 13px;
            color: var(--vh-dark);
            margin-bottom: 5px;
        }

        .role-option-box small {
            display: block;
            color: var(--vh-muted);
            font-size: 10px;
            line-height: 1.6;
        }

        .btn-check:checked + .role-option-box {
            border-color: var(--vh-green);
            background: #f0f8e9;
            box-shadow: 0 0 0 2px rgba(140,198,63,.08);
        }

        .btn-check:focus-visible + .role-option-box {
            outline: 3px solid #72a83d;
            outline-offset: 3px;
        }

        /* FORMULARIO */

        .auth-label {
            color: #354d40;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .auth-input {
            min-height: 46px;
            border: 1px solid #dde8db;
            border-radius: 11px;
            background: white;
            padding: 11px 13px;
            font-size: 13px;
            color: var(--vh-text);
        }

        .auth-input:focus {
            border-color: var(--vh-green);
            box-shadow: 0 0 0 3px rgba(140,198,63,.14);
        }

        textarea.auth-input {
            min-height: 90px;
            resize: vertical;
        }

        .auth-helper {
            font-size: 10px;
            color: var(--vh-muted);
            margin-top: 7px;
            line-height: 1.7;
        }

        .auth-required {
            color: #b44242;
        }

        .auth-section {
            background: #f6faf3;
            border: 1px solid #e1ecd9;
            border-radius: 14px;
            padding: 21px;
            margin-bottom: 22px;
        }

        .auth-section-heading {
            color: var(--vh-dark);
            font-size: 14px;
            font-weight: 800;
        }

        .auth-password-wrap {
            position: relative;
        }

        .auth-password-wrap .auth-input {
            padding-right: 47px;
        }

        .auth-toggle-password {
            position: absolute;
            top: 50%;
            right: 9px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            border-radius: 7px;
            padding: 6px;
            color: #688072;
        }

        .auth-toggle-password:hover {
            background: #edf5e8;
            color: var(--vh-dark);
        }

        .auth-password-meter {
            display: flex;
            gap: 5px;
            margin-top: 10px;
        }

        .auth-password-meter span {
            flex: 1;
            height: 5px;
            background: #e6ece3;
            border-radius: 10px;
            transition: background .2s;
        }

        .auth-password-meter span.active {
            background: var(--vh-green);
        }

        /* BOTONES */

        .auth-submit {
            width: 100%;
            border: none;
            background: var(--vh-green);
            color: #22361b;
            padding: 15px;
            font-size: 13px;
            font-weight: 800;
            border-radius: 12px;
            transition: background .2s;
        }

        .auth-submit:hover {
            background: var(--vh-green-hover);
        }

        .auth-submit:focus-visible {
            outline: 3px solid #568d2c;
            outline-offset: 3px;
        }

        .auth-login-link {
            color: #4d812f;
            font-weight: 800;
        }

        .auth-login-link:hover {
            color: #305a26;
        }

        .auth-back {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: #668071;
            font-weight: 600;
        }

        .auth-back:hover {
            color: #32683d;
        }

        /* RESPONSIVE */

        @media(max-width: 991.98px) {
            .auth-layout {
                grid-template-columns: 1fr;
            }

            .auth-aside {
                padding: 25px 22px;
            }

            .auth-aside-content,
            .auth-aside-footer {
                display: none;
            }

            .auth-main {
                padding: 25px 15px;
            }
        }

        @media(max-width: 575.98px) {
            .auth-main {
                padding: 14px 11px 25px;
            }

            .auth-card {
                padding: 22px 17px;
                border-radius: 17px;
            }

            .auth-section {
                padding: 15px;
            }

            .role-option-box {
                padding: 15px 8px;
            }

            .role-option-box i {
                font-size: 25px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/volunthub-responsive.css') }}?v=20261201">
</head>

<body class="vh-app">

<div class="auth-layout">

    <!-- PRESENTACIÓN -->

    <aside class="auth-aside">

        <a href="{{ route('home') }}"
           class="auth-logo">

            Volunt<span>Hub</span>

        </a>

        <div class="auth-aside-content">

            <div class="auth-eyebrow">

                <i class="bi bi-heart-fill me-1"></i>
                VOLUNTARIADO CON IMPACTO

            </div>

            <h1>
                Tu próxima gran acción comienza aquí.
            </h1>

            <p class="auth-aside-description">

                Únete a VoluntHub y conecta con
                oportunidades de voluntariado
                que aportan a nuestra comunidad.

            </p>

            <div class="auth-benefit">

                <div class="auth-benefit-icon">
                    <i class="bi bi-search-heart"></i>
                </div>

                <div>

                    <strong>
                        Descubre oportunidades
                    </strong>

                    <p>

                        Explora actividades relacionadas
                        con tus intereses y habilidades.

                    </p>

                </div>

            </div>

            <div class="auth-benefit">

                <div class="auth-benefit-icon">
                    <i class="bi bi-building-check"></i>
                </div>

                <div>

                    <strong>
                        Conecta organizaciones
                    </strong>

                    <p>

                        Publica convocatorias y gestiona
                        voluntarios después de la aprobación
                        administrativa.

                    </p>

                </div>

            </div>

            <div class="auth-benefit">

                <div class="auth-benefit-icon">
                    <i class="bi bi-patch-check"></i>
                </div>

                <div>

                    <strong>
                        Registra tu participación
                    </strong>

                    <p>

                        Tus asistencias pueden verificarse
                        y dar lugar a certificados digitales.

                    </p>

                </div>

            </div>

        </div>

        <div class="auth-aside-footer">

            VoluntHub · Cusco, Perú

        </div>

    </aside>

    <!-- FORMULARIO -->

    <main class="auth-main">

        <div class="auth-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                <a href="{{ route('home') }}"
                   class="auth-back">

                    <i class="bi bi-arrow-left"></i>
                    Volver al inicio

                </a>

                <span class="badge bg-light text-success border rounded-pill px-3 py-2">

                    <i class="bi bi-shield-check me-1"></i>
                    Registro de usuario

                </span>

            </div>

            <div class="mb-4">

                <h1 class="auth-title mb-2">
                    Crea tu cuenta
                </h1>

                <p class="auth-description mb-0">

                    Selecciona el tipo de perfil
                    con el que participarás en VoluntHub.

                </p>

            </div>

            <!-- ERRORES GENERALES -->

            @if($errors->any())

                <div
                    class="alert alert-danger rounded-3"
                    role="alert">

                    <strong class="small">

                        <i class="bi bi-exclamation-triangle me-1"></i>

                        Revisa los siguientes campos:

                    </strong>

                    <ul class="mb-0 mt-2 small ps-3">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            @if(session('success'))

                <div class="alert alert-success" role="status">

                    {{ session('success') }}

                </div>

            @endif

            <!--
                REGISTRO PERSONALIZADO
                Ruta: custom.register
                Método: POST
            -->

            <form
                id="registroForm"
                action="{{ route('custom.register') }}"
                method="POST">

                @csrf

                <!-- ROL -->

                <fieldset class="mb-4">

                    <legend class="auth-section-label">

                        Tipo de usuario

                        <span class="auth-required">*</span>

                    </legend>

                    <div class="row g-3">

                        <!-- VOLUNTARIO -->

                        <div class="col-6">

                            <input
                                type="radio"
                                class="btn-check"
                                name="role"
                                id="role_voluntario"
                                value="voluntario"
                                @checked(
                                    old('role', 'voluntario')
                                    === 'voluntario'
                                )>

                            <label
                                for="role_voluntario"
                                class="role-option-box">

                                <i class="bi bi-person-heart"></i>

                                <strong>
                                    Voluntario
                                </strong>

                                <small>
                                    Buscar actividades
                                    y postular
                                </small>

                            </label>

                        </div>

                        <!-- ORGANIZACIÓN -->

                        <div class="col-6">

                            <input
                                type="radio"
                                class="btn-check"
                                name="role"
                                id="role_organizacion"
                                value="organizacion"
                                @checked(
                                    old('role')
                                    === 'organizacion'
                                )>

                            <label
                                for="role_organizacion"
                                class="role-option-box">

                                <i class="bi bi-building"></i>

                                <strong>
                                    Organización
                                </strong>

                                <small>
                                    Publicar y gestionar
                                    oportunidades
                                </small>

                            </label>

                        </div>

                    </div>

                    @error('role')

                        <div class="text-danger small mt-2">

                            {{ $message }}

                        </div>

                    @enderror

                </fieldset>

                <!-- NOMBRE DEL REPRESENTANTE O VOLUNTARIO -->

                <div class="mb-3">

                    <label
                        for="name"
                        id="lbl-name"
                        class="auth-label">

                        Nombre completo

                        <span class="auth-required">*</span>

                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control auth-input @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        maxlength="255"
                        autocomplete="name"
                        required
                        placeholder="Ejemplo: Juan Pérez">

                    @error('name')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                <!-- CAMPOS DE ORGANIZACIÓN -->

                <div id="fields-organizacion"
                     class="auth-section"
                     hidden>

                    <div class="d-flex align-items-start gap-3 mb-4">

                        <div class="auth-benefit-icon"
                             style="color:#4b8133;background:#e7f2dc;">

                            <i class="bi bi-building"></i>

                        </div>

                        <div>

                            <h2 class="auth-section-heading mb-2">

                                Información de la organización

                            </h2>

                            <p class="auth-description mb-0">

                                Estos datos serán registrados
                                con la cuenta del representante.
                                La organización quedará pendiente
                                de aprobación administrativa.

                            </p>

                        </div>

                    </div>

                    <!-- NOMBRE DE ORGANIZACIÓN -->

                    <div class="mb-3">

                        <label
                            for="nombre_organizacion"
                            class="auth-label">

                            Nombre de la organización / ONG

                            <span class="auth-required">*</span>

                        </label>

                        <input
                            type="text"
                            id="nombre_organizacion"
                            name="nombre_organizacion"
                            class="form-control auth-input @error('nombre_organizacion') is-invalid @enderror"
                            value="{{ old('nombre_organizacion') }}"
                            maxlength="150"
                            placeholder="Ejemplo: Asociación Patitas Cusco">

                        @error('nombre_organizacion')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <!-- DESCRIPCIÓN -->

                    <div class="mb-3">

                        <label
                            for="descripcion_organizacion"
                            class="auth-label">

                            Descripción de la organización

                        </label>

                        <textarea
                            id="descripcion_organizacion"
                            name="descripcion_organizacion"
                            class="form-control auth-input @error('descripcion_organizacion') is-invalid @enderror"
                            rows="3"
                            maxlength="2000"
                            placeholder="Describe brevemente las actividades y objetivos de tu organización">{{ old('descripcion_organizacion') }}</textarea>

                        @error('descripcion_organizacion')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <!-- RUC -->

                    <div class="mb-3">

                        <label
                            for="ruc"
                            class="auth-label">

                            RUC de la organización

                            <span class="text-muted fw-normal">
                                (opcional)
                            </span>

                        </label>

                        <input
                            type="text"
                            id="ruc"
                            name="ruc"
                            class="form-control auth-input @error('ruc') is-invalid @enderror"
                            value="{{ old('ruc') }}"
                            inputmode="numeric"
                            pattern="[0-9]{11}"
                            maxlength="11"
                            autocomplete="off"
                            placeholder="11 dígitos">

                        <div class="auth-helper">

                            Si proporcionas el RUC,
                            debe contener exactamente
                            11 dígitos numéricos.

                        </div>

                        @error('ruc')

                            <div class="invalid-feedback d-block">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <!-- DIRECCIÓN -->

                    <div class="mb-0">

                        <label
                            for="direccion"
                            class="auth-label">

                            Dirección de la organización

                            <span class="text-muted fw-normal">
                                (opcional)
                            </span>

                        </label>

                        <input
                            type="text"
                            id="direccion"
                            name="direccion"
                            class="form-control auth-input @error('direccion') is-invalid @enderror"
                            value="{{ old('direccion') }}"
                            maxlength="255"
                            placeholder="Ejemplo: Av. de la Cultura, Cusco">

                        @error('direccion')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>

                <!-- CONTACTO -->

                <div class="row g-3 mb-3">

                    <div class="col-md-6">

                        <label
                            for="telefono"
                            class="auth-label">

                            Teléfono / WhatsApp

                            <span class="text-muted fw-normal">
                                (opcional)
                            </span>

                        </label>

                        <input
                            type="tel"
                            id="telefono"
                            name="telefono"
                            class="form-control auth-input @error('telefono') is-invalid @enderror"
                            value="{{ old('telefono') }}"
                            maxlength="20"
                            autocomplete="tel"
                            placeholder="Ejemplo: 987 654 321">

                        @error('telefono')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label
                            for="email"
                            class="auth-label">

                            Correo electrónico

                            <span class="auth-required">*</span>

                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control auth-input @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            maxlength="255"
                            autocomplete="email"
                            required
                            placeholder="correo@ejemplo.com">

                        @error('email')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>

                <!-- CONTRASEÑAS -->

                <div class="row g-3 mb-3">

                    <div class="col-md-6">

                        <label
                            for="password"
                            class="auth-label">

                            Contraseña

                            <span class="auth-required">*</span>

                        </label>

                        <div class="auth-password-wrap">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control auth-input @error('password') is-invalid @enderror"
                                minlength="8"
                                autocomplete="new-password"
                                required
                                placeholder="Crea una contraseña">

                            <button
                                type="button"
                                class="auth-toggle-password"
                                data-toggle-password="password"
                                aria-label="Mostrar contraseña">

                                <i class="bi bi-eye"></i>

                            </button>

                        </div>

                        @error('password')

                            <div class="text-danger small mt-2">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label
                            for="password_confirmation"
                            class="auth-label">

                            Confirmar contraseña

                            <span class="auth-required">*</span>

                        </label>

                        <div class="auth-password-wrap">

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control auth-input"
                                minlength="8"
                                autocomplete="new-password"
                                required
                                placeholder="Repite tu contraseña">

                            <button
                                type="button"
                                class="auth-toggle-password"
                                data-toggle-password="password_confirmation"
                                aria-label="Mostrar confirmación">

                                <i class="bi bi-eye"></i>

                            </button>

                        </div>

                    </div>

                </div>

                <!-- INDICADOR ORIENTATIVO -->

                <div class="mb-4">

                    <div class="auth-password-meter"
                         aria-hidden="true">

                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>

                    </div>

                    <p
                        id="passwordHint"
                        class="auth-helper mb-0"
                        aria-live="polite">

                        Utiliza una contraseña larga
                        y difícil de adivinar.
                        El mínimo del formulario es
                        de 8 caracteres.

                    </p>

                </div>

                <!-- MENSAJE DE ORGANIZACIÓN -->

                <div
                    id="mensajeOrganizacion"
                    class="alert alert-info small d-none">

                    <i class="bi bi-info-circle me-1"></i>

                    Las organizaciones deben ser aprobadas
                    por un administrador antes de publicar
                    oportunidades.

                </div>

                <!-- ENVÍO -->

                <button
                    type="submit"
                    id="btnRegistro"
                    class="auth-submit">

                    <i class="bi bi-person-plus me-2"></i>

                    Crear cuenta

                </button>

            </form>

            <!-- INICIAR SESIÓN -->

            <div class="text-center mt-4">

                <p class="auth-description mb-2">

                    ¿Ya tienes una cuenta?

                </p>

                <a
                    href="{{ route('login') }}"
                    class="auth-login-link">

                    <i class="bi bi-box-arrow-in-right me-1"></i>

                    Iniciar sesión

                </a>

            </div>

            <div class="text-center mt-4">

                <small class="text-muted">

                    VoluntHub · Plataforma de voluntariado
                    con impacto social

                </small>

            </div>

        </div>

    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | ELEMENTOS DEL FORMULARIO
    |--------------------------------------------------------------------------
    */

    const rolVoluntario = document.getElementById(
        'role_voluntario'
    );

    const rolOrganizacion = document.getElementById(
        'role_organizacion'
    );

    const camposOrganizacion = document.getElementById(
        'fields-organizacion'
    );

    const nombreOrganizacion = document.getElementById(
        'nombre_organizacion'
    );

    const etiquetaNombre = document.getElementById(
        'lbl-name'
    );

    const mensajeOrganizacion = document.getElementById(
        'mensajeOrganizacion'
    );

    /*
    |--------------------------------------------------------------------------
    | 1. MOSTRAR Y OCULTAR CAMPOS POR ROL
    |--------------------------------------------------------------------------
    |
    | Los campos de organización se desactivan
    | cuando el usuario selecciona voluntario.
    |
    | Esto evita enviar información oculta
    | innecesariamente.
    |
    | El backend valida el rol de todos modos.
    |
    */

    function actualizarCamposRol() {

        const esOrganizacion = rolOrganizacion.checked;

        camposOrganizacion.hidden = !esOrganizacion;

        /*
         * Nombre del usuario.
         */
        etiquetaNombre.innerHTML = esOrganizacion
            ? 'Nombre del representante <span class="auth-required">*</span>'
            : 'Nombre completo <span class="auth-required">*</span>';

        /*
         * Nombre obligatorio únicamente
         * para organizaciones.
         */
        nombreOrganizacion.required = esOrganizacion;

        /*
         * Desactivar campos que no aplican
         * al tipo de usuario seleccionado.
         */
        camposOrganizacion.querySelectorAll(
            'input, textarea, select'
        ).forEach(function (campo) {

            campo.disabled = !esOrganizacion;

        });

        mensajeOrganizacion.classList.toggle(
            'd-none',
            !esOrganizacion
        );

    }

    rolVoluntario.addEventListener(
        'change',
        actualizarCamposRol
    );

    rolOrganizacion.addEventListener(
        'change',
        actualizarCamposRol
    );

    actualizarCamposRol();

    /*
    |--------------------------------------------------------------------------
    | 2. MOSTRAR Y OCULTAR CONTRASEÑAS
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(
        '[data-toggle-password]'
    ).forEach(function (boton) {

        boton.addEventListener('click', function () {

            const idCampo = boton.getAttribute(
                'data-toggle-password'
            );

            const campo = document.getElementById(
                idCampo
            );

            if (!campo) {
                return;
            }

            const mostrar = campo.type === 'password';

            campo.type = mostrar
                ? 'text'
                : 'password';

            boton.setAttribute(
                'aria-label',
                mostrar
                    ? 'Ocultar contraseña'
                    : 'Mostrar contraseña'
            );

            boton.innerHTML = mostrar
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';

        });

    });

    /*
    |--------------------------------------------------------------------------
    | 3. INDICADOR ORIENTATIVO DE CONTRASEÑA
    |--------------------------------------------------------------------------
    |
    | Este indicador no sustituye la validación
    | de seguridad realizada por Laravel.
    |
    */

    const password = document.getElementById(
        'password'
    );

    const passwordHint = document.getElementById(
        'passwordHint'
    );

    const segmentos = document.querySelectorAll(
        '.auth-password-meter span'
    );

    function actualizarIndicador() {

        const valor = password.value;

        let puntuacion = 0;

        if (valor.length >= 8) {
            puntuacion++;
        }

        if (valor.length >= 12) {
            puntuacion++;
        }

        if (valor.length >= 16) {
            puntuacion++;
        }

        if (
            /[a-zA-Z]/.test(valor)
            && /[0-9]/.test(valor)
            && /[^a-zA-Z0-9]/.test(valor)
        ) {
            puntuacion++;
        }

        segmentos.forEach(function (segmento, indice) {

            segmento.classList.toggle(
                'active',
                indice < puntuacion
            );

        });

        if (valor.length === 0) {

            passwordHint.textContent =
                'Utiliza una contraseña larga y difícil de adivinar. '
                + 'El mínimo del formulario es de 8 caracteres.';

        } else if (valor.length < 8) {

            passwordHint.textContent =
                'La contraseña debe tener al menos 8 caracteres.';

        } else {

            passwordHint.textContent =
                'Puedes mejorar tu contraseña usando '
                + 'más caracteres y evitando frases comunes.';

        }

    }

    password.addEventListener(
        'input',
        actualizarIndicador
    );

    actualizarIndicador();

    /*
    |--------------------------------------------------------------------------
    | 4. ENVÍO DEL FORMULARIO
    |--------------------------------------------------------------------------
    |
    | El botón se desactiva cuando el navegador
    | ha validado el formulario y está enviándolo.
    |
    */

    const formulario = document.getElementById(
        'registroForm'
    );

    const botonRegistro = document.getElementById(
        'btnRegistro'
    );

    formulario.addEventListener('submit', function () {

        if (!formulario.checkValidity()) {
            return;
        }

        botonRegistro.disabled = true;

        botonRegistro.innerHTML =
            '<i class="bi bi-hourglass-split me-2"></i>'
            + 'Registrando cuenta...';

    });

});
</script>

    <script defer src="{{ asset('js/volunthub-responsive.js') }}?v=20261201"></script>
</body>
</html>
