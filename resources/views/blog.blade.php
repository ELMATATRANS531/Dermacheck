<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <meta name="description" content="Inicio de sesión DermaCheck" />
    <meta name="author" content="DermaCheck" />

    <title>DERMACHECK - Iniciar sesión</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://w3.org' viewBox='0 0 50 52'%3E%3Cpath fill='%23FF2D20' d='M49.6 11.5c.2.3.3.7.3 1.1v19.2c0 .7-.4 1.4-1 1.7l-16.8 9.7v.1l-.2.1c-.4.2-.8.3-1.2.3-.4 0-.8-.1-1.2-.3l-.2-.1v-.1L12.5 33.5c-.6-.4-1-1-1-1.7V13.8l-7.6 4.4v17.9l15.8 9.1c.6.4 1 1 1 1.7s-.4 1.4-1 1.7c-.3.2-.7.3-1 .3-.3 0-.7-.1-1-.3L1 39c-.6-.4-1-1-1-1.7V17.1c0-.7.4-1.4 1-1.7L17.8 5.7c.6-.4 1.4-.4 2 0l8.7 5c.6.4 1 1 1 1.7v17.9l7.6-4.4V8c0-.7.4-1.4 1-1.7l8.7-5c.6-.4 1.4-.4 2 0l.8.2z'/%3E%3C/svg%3E">

    <!-- Fuentes e íconos -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link href="https://cloudflare.com" rel="stylesheet">

    <!-- Hojas de estilo -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/login.css" rel="stylesheet">

</head>

<body>

    <div class="dc-shell">

        <!-- PANEL VISUAL -->
        <aside class="dc-aside" aria-hidden="false">
            <div class="dc-brand">
                <span class="dc-brand-mark dc-brand-mark-img">
                    <img src="img/dermacheck-icon.png" alt="" />
                </span>
                DERMACHECK
            </div>

            <div class="dc-aside-copy">
                <h2>Tu piel, bajo el cuidado de especialistas.</h2>
                <p>Consulta tus citas, resultados y tratamientos en un solo lugar.</p>
            </div>

            <div class="dc-aside-note">
                <i class="fa fa-lock"></i>
                Tu información médica está protegida.
            </div>

            <div class="dc-lens" aria-hidden="true"></div>
        </aside>

        <!-- FORMULARIO -->
        <main class="dc-main">
            <div class="dc-panel">

                <!-- Logo -->
                <div class="dc-logo-lockup">
                    <img src="img/dermacheck-icon.png" alt="" class="dc-logo-icon" />
                    <span>DERMACHECK</span>
                </div>

                <h1>Iniciar sesión</h1>
                <p class="dc-sub">Bienvenido de nuevo. Ingresa tus datos para continuar.</p>

                <form id="loginForm" novalidate>

                    <!-- CORREO -->
                    <div class="dc-field">
                        <label class="dc-label" for="inputEmail">Correo electrónico</label>
                        <div class="dc-input-wrap">
                            <i class="fa fa-envelope dc-icon" aria-hidden="true"></i>
                            <input class="dc-input" id="inputEmail" type="email" placeholder="usuario@correo.com"
                                autocomplete="email" aria-describedby="emailError" />
                        </div>
                        <div id="emailError" class="error-message" role="alert"></div>
                    </div>

                    <!-- CONTRASEÑA -->
                    <div class="dc-field">
                        <label class="dc-label" for="inputPassword">Contraseña</label>
                        <div class="dc-input-wrap">
                            <i class="fa fa-lock dc-icon" aria-hidden="true"></i>
                            <input class="dc-input has-toggle" id="inputPassword" type="password"
                                placeholder="Tu contraseña" autocomplete="current-password"
                                aria-describedby="passwordError" />
                            <button type="button" class="dc-toggle" id="togglePassword" aria-label="Mostrar contraseña">
                                <i class="fa fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div id="passwordError" class="error-message" role="alert"></div>
                    </div>

                    <!-- RECORDAR + RECUPERAR -->
                    <div class="dc-row">
                        <label class="dc-check" for="inputRememberPassword">
                            <input id="inputRememberPassword" type="checkbox" />
                            Recordar mi correo
                        </label>

                        <a class="dc-link" href="password">¿Olvidaste tu contraseña?</a>
                    </div>

                    <!-- BOTÓN -->
                    <button type="submit" class="btn-login" id="btnLogin">Iniciar sesión</button>

                </form>

                <p class="dc-signup">
                    ¿Eres paciente nuevo?
                    <a href="register" class="dc-link">Registrarse</a>
                </p>

            </div>
        </main>

    </div>

    <!-- Bootstrap -->
   
    </script>

    <script src="js/login.js"></script>

</body>

</html>
