<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <meta name="description" content="Crear cuenta en DermaCheck" />
    <meta name="author" content="DermaCheck" />

    <title>DERMACHECK - Registrarse</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://w3.org' viewBox='0 0 50 52'%3E%3Cpath fill='%23FF2D20' d='M49.6 11.5c.2.3.3.7.3 1.1v19.2c0 .7-.4 1.4-1 1.7l-16.8 9.7v.1l-.2.1c-.4.2-.8.3-1.2.3-.4 0-.8-.1-1.2-.3l-.2-.1v-.1L12.5 33.5c-.6-.4-1-1-1-1.7V13.8l-7.6 4.4v17.9l15.8 9.1c.6.4 1 1 1 1.7s-.4 1.4-1 1.7c-.3.2-.7.3-1 .3-.3 0-.7-.1-1-.3L1 39c-.6-.4-1-1-1-1.7V17.1c0-.7.4-1.4 1-1.7L17.8 5.7c.6-.4 1.4-.4 2 0l8.7 5c.6.4 1 1 1 1.7v17.9l7.6-4.4V8c0-.7.4-1.4 1-1.7l8.7-5c.6-.4 1.4-.4 2 0l.8.2z'/%3E%3C/svg%3E">

    <!-- Fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Hojas de estilo -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/login.css" rel="stylesheet">
    <link href="css/register.css" rel="stylesheet">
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
                <h2>Crea tu cuenta y cuida tu piel con seguimiento.</h2>
                <p>Agenda tus citas y consulta tus resultados desde cualquier lugar.</p>
            </div>

            <div class="dc-aside-note">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:6px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Tu información médica está protegida.
            </div>

            <div class="dc-lens" aria-hidden="true"></div>
        </aside>


        <!-- FORMULARIO -->
        <main class="dc-main">
            <div class="dc-panel dc-panel-wide">

                <!-- Logo -->
                <div class="dc-logo-lockup">
                    <img src="img/dermacheck-icon.png" alt="" class="dc-logo-icon" />
                    <span>DERMACHECK</span>
                </div>

                <h1>Crear cuenta</h1>
                <p class="dc-sub">Completa tus datos para registrarte como paciente.</p>

                @if ($errors->any())
                    <div class="alert alert-danger" style="font-size: 0.9rem; margin-bottom: 15px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="/register">
                    @csrf

                    <!-- DOCUMENTO -->
                    <div class="row g-2">
                        <div class="col-4">
                            <div class="dc-field">
                                <label class="dc-label" for="document_type">Tipo Doc.</label>
                                <select class="dc-input" id="document_type" name="document_type" style="padding-left: 12px;" required>
                                    <option value="CC" {{ old('document_type') == 'CC' ? 'selected' : '' }}>CC</option>
                                    <option value="TI" {{ old('document_type') == 'TI' ? 'selected' : '' }}>TI</option>
                                    <option value="CE" {{ old('document_type') == 'CE' ? 'selected' : '' }}>CE</option>
                                    <option value="PAS" {{ old('document_type') == 'PAS' ? 'selected' : '' }}>PAS</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-8">
                            <div class="dc-field">
                                <label class="dc-label" for="document_number">Número de documento</label>
                                <div class="dc-input-wrap">
                                    <i class="dc-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="8" x2="17" y2="8"/><line x1="7" y1="12" x2="17" y2="12"/><line x1="7" y1="16" x2="13" y2="16"/></svg>
                                    </i>
                                    <input class="dc-input" id="document_number" name="document_number" type="text"
                                        value="{{ old('document_number') }}" placeholder="Ej. 1020304050" required />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- NOMBRE Y APELLIDO -->
                    <div class="row g-2">
                        <div class="col-md-6">
                            <div class="dc-field">
                                <label class="dc-label" for="first_name">Nombre</label>
                                <div class="dc-input-wrap">
                                    <i class="dc-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    </i>
                                    <input class="dc-input" id="first_name" name="first_name" type="text"
                                        value="{{ old('first_name') }}" placeholder="Tu nombre" required />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="dc-field">
                                <label class="dc-label" for="last_name">Apellido</label>
                                <div class="dc-input-wrap">
                                    <i class="dc-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    </i>
                                    <input class="dc-input" id="last_name" name="last_name" type="text"
                                        value="{{ old('last_name') }}" placeholder="Tu apellido" required />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CORREO -->
                    <div class="dc-field">
                        <label class="dc-label" for="inputEmail">Correo electrónico</label>
                        <div class="dc-input-wrap">
                            <i class="dc-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </i>
                            <input class="dc-input" id="inputEmail" name="email" type="email"
                                value="{{ old('email') }}" placeholder="usuario@correo.com" required />
                        </div>
                    </div>

                    <!-- TELÉFONO -->
                    <div class="dc-field">
                        <label class="dc-label" for="inputPhone">
                            Teléfono <span class="dc-optional">(opcional)</span>
                        </label>
                        <div class="dc-input-wrap">
                            <i class="dc-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </i>
                            <input class="dc-input" id="inputPhone" name="phone" type="tel"
                                value="{{ old('phone') }}" placeholder="300 123 4567" />
                        </div>
                    </div>

                    <!-- CONTRASEÑA -->
                    <div class="dc-field">
                        <label class="dc-label" for="inputPassword">Contraseña</label>
                        <div class="dc-input-wrap">
                            <i class="dc-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </i>
                            <input class="dc-input has-toggle" id="inputPassword" name="password" type="password"
                                placeholder="Crea una contraseña (mín. 6 caracteres)" required />
                            <button type="button" class="dc-toggle" aria-label="Mostrar contraseña"
                                onclick="const p=document.getElementById('inputPassword'); const v=p.type==='text'; p.type=v?'password':'text'; this.style.opacity=v?'0.65':'1';">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- CONFIRMAR CONTRASEÑA -->
                    <div class="dc-field">
                        <label class="dc-label" for="inputConfirm">Confirmar contraseña</label>
                        <div class="dc-input-wrap">
                            <i class="dc-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </i>
                            <input class="dc-input has-toggle" id="inputConfirm" name="password_confirmation" type="password"
                                placeholder="Repite tu contraseña" required />
                            <button type="button" class="dc-toggle" aria-label="Mostrar contraseña"
                                onclick="const p=document.getElementById('inputConfirm'); const v=p.type==='text'; p.type=v?'password':'text'; this.style.opacity=v?'0.65':'1';">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- TÉRMINOS -->
                    <div class="dc-field">
                        <label class="dc-check dc-check-top" for="inputTerms">
                            <input id="inputTerms" type="checkbox" required />
                            <span>
                                Acepto los <a class="dc-link" href="#">términos de uso</a> y la
                                <a class="dc-link" href="#">política de privacidad</a>.
                            </span>
                        </label>
                    </div>

                    <!-- BOTÓN -->
                    <button type="submit" class="btn-login" id="btnRegister">Crear cuenta</button>

                </form>

                <p class="dc-signup">
                    ¿Ya tienes cuenta?
                    <a href="login" class="dc-link">Inicia sesión</a>
                </p>

            </div>
        </main>

    </div>

</body>

</html>
