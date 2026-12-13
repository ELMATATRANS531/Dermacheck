<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <meta name="description" content="Recuperar contraseña DermaCheck" />
    <meta name="author" content="DermaCheck" />

    <title>DERMACHECK - Recuperar contraseña</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://w3.org' viewBox='0 0 50 52'%3E%3Cpath fill='%23FF2D20' d='M49.6 11.5c.2.3.3.7.3 1.1v19.2c0 .7-.4 1.4-1 1.7l-16.8 9.7v.1l-.2.1c-.4.2-.8.3-1.2.3-.4 0-.8-.1-1.2-.3l-.2-.1v-.1L12.5 33.5c-.6-.4-1-1-1-1.7V13.8l-7.6 4.4v17.9l15.8 9.1c.6.4 1 1 1 1.7s-.4 1.4-1 1.7c-.3.2-.7.3-1 .3-.3 0-.7-.1-1-.3L1 39c-.6-.4-1-1-1-1.7V17.1c0-.7.4-1.4 1-1.7L17.8 5.7c.6-.4 1.4-.4 2 0l8.7 5c.6.4 1 1 1 1.7v17.9l7.6-4.4V8c0-.7.4-1.4 1-1.7l8.7-5c.6-.4 1.4-.4 2 0l.8.2z'/%3E%3C/svg%3E">

    <!-- Fuentes e íconos -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">

    <!-- Hojas de estilo -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/login.css" rel="stylesheet">
    <link href="css/password.css" rel="stylesheet">
</head>

<body>

    <div class="dc-shell">

        <!-- PANEL VISUAL -->
        <aside class="dc-aside">
            <div class="dc-brand">
                <span class="dc-brand-mark dc-brand-mark-img">
                    <img src="img/dermacheck-icon.png" alt="" />
                </span>
                DERMACHECK
            </div>

            <div class="dc-aside-copy">
                <h2>Recupera el acceso a tu cuenta.</h2>
                <p>Te enviaremos un enlace por correo para que crees una contraseña nueva.</p>
            </div>

            <div class="dc-aside-note">
                <i class="fa fa-lock"></i>
                Tu información médica está protegida.
            </div>

            <div class="dc-lens" aria-hidden="true"></div>
        </aside>


        <!-- CONTENIDO -->
        <main class="dc-main">
            <div class="dc-panel">

                <!-- Logo -->
                <div class="dc-logo-lockup">
                    <img src="img/dermacheck-icon.png" alt="" class="dc-logo-icon" />
                    <span>DERMACHECK</span>
                </div>

                <!-- PASO 1: pedir correo -->
                <section id="stepForm">

                    <h1>Recuperar contraseña</h1>
                    <p class="dc-sub">Ingresa el correo con el que te registraste y te enviaremos el enlace.</p>

                    <form id="passwordForm" novalidate>

                        <div class="dc-field">
                            <label class="dc-label" for="inputEmail">Correo electrónico</label>
                            <div class="dc-input-wrap">
                                <i class="fa fa-envelope dc-icon" aria-hidden="true"></i>
                                <input class="dc-input" id="inputEmail" type="email" placeholder="usuario@correo.com"
                                    autocomplete="email" aria-describedby="emailError" />
                            </div>
                            <div id="emailError" class="error-message" role="alert"></div>
                        </div>

                        <button type="submit" class="btn-login" id="btnSend">Enviar enlace</button>

                    </form>

                    <p class="dc-signup">
                        <a href="login" class="dc-link"><i class="fa fa-arrow-left"></i> Volver a iniciar
                            sesión</a>
                    </p>

                </section>


                <!-- PASO 2: confirmación -->
                <section id="stepDone" class="dc-done" hidden>

                    <span class="dc-done-icon" aria-hidden="true"><i class="fa fa-check"></i></span>

                    <h1>Revisa tu correo</h1>
                    <p class="dc-sub">
                        Si <strong id="sentTo"></strong> está registrado, recibirás un enlace para crear una
                        contraseña nueva. Puede tardar unos minutos; revisa también la carpeta de spam.
                    </p>

                    <a href="login" class="btn-login dc-btn-link">Volver a iniciar sesión</a>

                    <p class="dc-signup">
                        ¿No te llegó?
                        <button type="button" class="dc-link dc-link-btn" id="btnResend">Reenviar enlace</button>
                    </p>

                </section>

            </div>
        </main>

    </div>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>

    <script src="js/password.js"></script>

</body>

</html>