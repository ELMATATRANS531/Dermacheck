<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="Mi cuenta DermaCheck: análisis de piel, perfil clínico, productos, historial y notificaciones" />
    <meta name="author" content="DermaCheck" />

    <title>DermaCheck - Mi cuenta</title>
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
    <link href="css/panel.css" rel="stylesheet">
    <link href="css/cuenta.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
</head>
<body>

    <!-- ENCABEZADO -->
    <header class="pn-top">
        <a class="pn-brand" href="index">
            <img src="img/dermacheck-icon.png" alt="" />
            <span>DermaCheck</span>
            <small>Mi cuenta</small>
        </a>

        <div class="pn-top-actions">
            <button type="button" class="pn-logout" id="btnLogout"><i class="fa fa-sign-out-alt" aria-hidden="true"></i> Cerrar sesión</button>
            <button type="button" class="pn-cart-btn" id="btnCartTop" aria-label="Ir al carrito">
                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                <span class="pn-badge" id="cartCount">0</span>
            </button>
        </div>
    </header>

    <!-- SALUDO -->
    <section class="ac-hero">
        <div class="ac-hero-in">
            @php
    $primerNombrePac = strtok(trim(Auth::user()->first_name ?? ''), ' ') ?: 'Usuario';
    $inicialPac = mb_strtoupper(mb_substr($primerNombrePac, 0, 1));
@endphp
<span class="ac-avatar" id="avatar" aria-hidden="true">{{ $inicialPac }}</span>
<div class="ac-hero-text">
    <h1 id="saludo">Hola, {{ $primerNombrePac }}</h1>
                <p>Tu cuenta DermaCheck: tus análisis, citas y compras en un solo lugar.</p>
            </div>
            <dl class="ac-hero-meta">
                <div><dt>Tipo de cuenta</dt><dd id="metaRol">Paciente</dd></div>
                <div><dt>Correo</dt><dd id="metaCorreo">{{ Auth::user()->email }}</dd></div>    
            </dl>
        </div>
    </section>

    <!-- PESTAÑAS -->
    <nav class="pn-tabs" role="tablist" aria-label="Secciones de mi cuenta">
        <button type="button" role="tab" class="pn-tab" data-tab="resumen" id="t-resumen" aria-controls="tab-resumen">
            <i class="fa fa-home" aria-hidden="true"></i> Resumen
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="analizar" id="t-analizar" aria-controls="tab-analizar">
            <i class="fa fa-search" aria-hidden="true"></i> Análisis de piel
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="historial" id="t-historial" aria-controls="tab-historial">
            <i class="fa fa-list" aria-hidden="true"></i> Historial de análisis
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="clinico" id="t-clinico" aria-controls="tab-clinico">
            <i class="fa fa-book-open" aria-hidden="true"></i> Mi perfil clínico
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="educacion" id="t-educacion" aria-controls="tab-educacion">
            <i class="fa fa-exclamation-circle" aria-hidden="true"></i> Educación
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="productos" id="t-productos" aria-controls="tab-productos">
            <i class="fa fa-pills" aria-hidden="true"></i> Productos
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="notificaciones" id="t-notificaciones" aria-controls="tab-notificaciones">
            <i class="fa fa-bell" aria-hidden="true"></i> Notificaciones
            <span class="pn-tab-count" id="notifCount" hidden>0</span>
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="citas" id="t-citas" aria-controls="tab-citas">
            <i class="fa fa-calendar-alt" aria-hidden="true"></i> Mis citas
        </button>
                <button type="button" role="tab" class="pn-tab" data-tab="recetas" id="t-recetas" aria-controls="tab-recetas">
            <i class="fa fa-prescription" aria-hidden="true"></i> Fórmulas y tratamientos
        </button>

    </nav>

    <main class="pn-main">

        <div class="ac-banner" id="bannerCita" role="status" hidden>
            <i class="fa fa-calendar-check" aria-hidden="true"></i>
            <div>
                <strong>Tienes una cita agendada</strong>
                <span id="bannerTxt"></span>
            </div>
            <button type="button" class="pn-btn pn-btn-ghost pn-btn-sm" data-go="citas">Ver mis citas</button>
        </div>
        <!-- ================= RESUMEN ================= -->
        <section class="pn-section" id="tab-resumen" role="tabpanel" aria-labelledby="t-resumen">
        
                            @php
                $totalCitasRes = \Illuminate\Support\Facades\DB::table('in_person_appointments')->where('user_id', Auth::id())->count()
                    + \Illuminate\Support\Facades\DB::table('virtual_consultations')->where('user_id', Auth::id())->count();

                $proximaCitaP = \Illuminate\Support\Facades\DB::table('in_person_appointments as a')
                    ->leftJoin('dermatologists as d', 'a.dermatologist_id', '=', 'd.dermatologist_id')
                    ->leftJoin('users as u', 'd.user_id', '=', 'u.user_id')
                    ->where('a.user_id', Auth::id())
                    ->whereIn('a.status', ['pending', 'confirmed', 'scheduled'])
                    ->whereDate('a.appointment_date', '>=', date('Y-m-d'))
                    ->orderBy('a.appointment_date')
                    ->orderBy('a.appointment_time')
                    ->select(
                        'a.appointment_date as fecha',
                        'a.appointment_time as hora',
                        'a.status',
                        'a.observations',
                        'u.first_name as doc_nombre',
                        'u.last_name as doc_apellido',
                        \Illuminate\Support\Facades\DB::raw("'Consulta presencial' as modalidad")
                    )
                    ->first();

                $proximaCitaV = \Illuminate\Support\Facades\DB::table('virtual_consultations as v')
                    ->leftJoin('dermatologists as d', 'v.dermatologist_id', '=', 'd.dermatologist_id')
                    ->leftJoin('users as u', 'd.user_id', '=', 'u.user_id')
                    ->where('v.user_id', Auth::id())
                    ->whereIn('v.status', ['pending', 'confirmed', 'scheduled'])
                    ->whereDate('v.consultation_date', '>=', date('Y-m-d'))
                    ->orderBy('v.consultation_date')
                    ->orderBy('v.consultation_time')
                    ->select(
                        'v.consultation_date as fecha',
                        'v.consultation_time as hora',
                        'v.status',
                        'v.observations',
                        'u.first_name as doc_nombre',
                        'u.last_name as doc_apellido',
                        \Illuminate\Support\Facades\DB::raw("'Consulta virtual' as modalidad")
                    )
                    ->first();

                $proximaCitaRes = collect([$proximaCitaP, $proximaCitaV])
                    ->filter()
                    ->sortBy(fn ($c) => $c->fecha . ' ' . $c->hora)
                    ->first();

                $totalAnalisisRes = \Illuminate\Support\Facades\DB::table('consultation_images as ci')
                    ->join('virtual_consultations as vc', 'ci.virtual_consultation_id', '=', 'vc.virtual_consultation_id')
                    ->where('vc.user_id', Auth::id())
                    ->count();

                $totalComprasRes = \Illuminate\Support\Facades\DB::table('orders')->where('user_id', Auth::id())->count();
                $ultimasNotifsRes = \Illuminate\Support\Facades\DB::table('notifications')
                    ->where('user_id', Auth::id())
                    ->orderByDesc('notification_id')
                    ->limit(3)
                    ->get();
            @endphp

            <!-- 4 indicadores principales (clicables) -->
            <div class="pn-stats">
                <article class="pn-stat" data-goto="historial" style="cursor:pointer;">
                    <span class="pn-stat-ico"><i class="fa fa-search"></i></span>
                    <div>
                        <strong id="stTotal">{{ $totalAnalisisRes }}</strong>
                        <span>Análisis realizados</span>
                    </div>
                </article>
                <article class="pn-stat" id="cardProximaCita" style="cursor:pointer;"
                    @if ($proximaCitaRes)
                        onclick="document.getElementById('modalProximaCita').style.display='block';"
                    @else
                        data-goto="citas"
                    @endif>
                    <span class="pn-stat-ico"><i class="fa fa-calendar-check"></i></span>
                    <div>
                        <strong id="stNext">{{ $proximaCitaRes ? $proximaCitaRes->fecha : '—' }}</strong>
                        <span>Próxima cita ({{ $totalCitasRes }})</span>
                    </div>
                </article>
                <article class="pn-stat" data-goto="productos" style="cursor:pointer;">
                    <span class="pn-stat-ico"><i class="fa fa-shopping-cart"></i></span>
                    <div><strong id="stCart">0</strong><span>Productos en el carrito</span></div>
                </article>
                <article class="pn-stat" data-goto="productos" style="cursor:pointer;">
                    <span class="pn-stat-ico"><i class="fa fa-shopping-bag"></i></span>
                    <div><strong id="stOrders">{{ $totalComprasRes }}</strong><span>Compras realizadas</span></div>
                </article>
            </div>


            

            <!-- Accesos directos únicos -->
            <div class="ac-quick" aria-label="Accesos rápidos">
                <button type="button" class="ac-qbtn" data-goto="analizar"><i class="fa fa-search"></i> Análisis de piel</button>
                <button type="button" class="ac-qbtn" data-goto="clinico"><i class="fa fa-book-medical"></i> Mi perfil clínico</button>
                <button type="button" class="ac-qbtn" data-goto="educacion"><i class="fa fa-exclamation-circle"></i> Educación y señales de alerta</button>
                <button type="button" class="ac-qbtn" data-goto="productos"><i class="fa fa-capsules"></i> Productos y tienda</button>
                <button type="button" class="ac-qbtn" data-goto="historial"><i class="fa fa-list-ul"></i> Historial de análisis</button>
                <button type="button" class="ac-qbtn" data-goto="notificaciones"><i class="fa fa-bell"></i> Notificaciones</button>
            </div>

            <!-- Actividad reciente única -->
            <article class="pn-card-box" style="margin-top: 18px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <h3 style="margin:0;">Actividad reciente</h3>
                    <button type="button" class="pn-btn pn-btn-ghost pn-btn-sm" data-goto="notificaciones">Ver todo</button>
                </div>
                <ul class="pn-activity" id="activityList" style="margin:0; padding-left:18px; font-size:14px; color:#334155; display:flex; flex-direction:column; gap:6px;">
                    @forelse ($ultimasNotifsRes as $nRes)
                        <li><strong>{{ $nRes->title }}:</strong> {{ \Illuminate\Support\Str::limit($nRes->message, 95) }}</li>
                    @empty
                        <li>Tu cuenta en DermaCheck está lista. Usa los accesos de arriba para agendar citas o revisar productos.</li>
                    @endforelse
                </ul>
            </article>
        </section>
        @if (!empty($proximaCitaRes))
            @php
                $docProx = trim(($proximaCitaRes->doc_nombre ?? '') . ' ' . ($proximaCitaRes->doc_apellido ?? ''));
            @endphp
            <div id="modalProximaCita" onclick="if(event.target===this) this.style.display='none';"
                style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; padding:24px 12px;">
                <div class="pn-card-box" style="max-width:480px; margin:60px auto; padding:24px; background:#ffffff; border-top:4px solid #0284c7;">
                    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #e2e8f0; padding-bottom:12px; margin-bottom:16px;">
                        <h3 style="margin:0; color:#0f172a;"><i class="fa fa-calendar-check" style="color:#0284c7;"></i> Detalle de tu próxima cita</h3>
                        <button type="button" class="pn-btn pn-btn-ghost pn-btn-sm" onclick="document.getElementById('modalProximaCita').style.display='none';">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:10px; font-size:15px; color:#334155;">
                        <div><strong>Fecha:</strong> {{ $proximaCitaRes->fecha }}</div>
                        <div><strong>Hora:</strong> {{ substr((string) $proximaCitaRes->hora, 0, 5) }}</div>
                        <div><strong>Modalidad:</strong> {{ $proximaCitaRes->modalidad }}</div>
                        <div><strong>Especialista:</strong> {{ $docProx !== '' ? 'Dr. ' . $docProx : 'Dr. Juan Martínez' }}</div>
                        <div>
                            <strong>Estado:</strong>
                            <span style="padding:3px 10px; border-radius:99px; font-size:12px; font-weight:700; background:#fef9c3; color:#a16207;">Pendiente</span>
                        </div>
                        @if (!empty($proximaCitaRes->observations))
                            <div><strong>Notas:</strong> {{ $proximaCitaRes->observations }}</div>
                        @endif
                    </div>

                    <div style="margin-top:18px; display:flex; justify-content:flex-end; gap:10px;">
                        <button type="button" class="pn-btn pn-btn-ghost pn-btn-sm" onclick="document.getElementById('modalProximaCita').style.display='none';">Cerrar</button>
                      <button type="button" class="pn-btn pn-btn-sm"
    onclick="document.getElementById('modalProximaCita').style.display='none'; var t=document.getElementById('t-citas'); if(t) t.click(); setTimeout(function(){ var sub=document.querySelector('#tab-citas .ac-subtitle'); if(sub) sub.scrollIntoView({behavior:'smooth', block:'start'}); }, 120);">
    Ver todas mis citas
</button>

                    </div>
                </div>
            </div>
        @endif



        <!-- ================= ANÁLISIS DE PIEL ================= -->
        <section class="pn-section" id="tab-analizar" role="tabpanel" aria-labelledby="t-analizar" hidden>
            <div class="pn-head">
                <div>
                    <h2>Análisis de piel</h2>
                    <p>Responde el cuestionario y recibe una orientación inicial sobre las características de tu piel.</p>
                </div>
            </div>

            <form class="pn-card-box ac-quiz" id="formAnalisis" novalidate>

                <fieldset class="ac-q" data-q="preocupacion">
                    <legend><span class="ac-qn">1</span> ¿Qué te preocupa de tu piel?</legend>
                    <div class="ac-opts">
                        <label class="ac-opt"><input type="radio" name="preocupacion" value="acne"><span>Acné o granitos</span></label>
                        <label class="ac-opt"><input type="radio" name="preocupacion" value="manchas"><span>Manchas en la piel</span></label>
                        <label class="ac-opt"><input type="radio" name="preocupacion" value="lunares"><span>Lunares o cambios en un lunar</span></label>
                        <label class="ac-opt"><input type="radio" name="preocupacion" value="resequedad"><span>Resequedad o picazón</span></label>
                        <label class="ac-opt"><input type="radio" name="preocupacion" value="enrojecimiento"><span>Enrojecimiento o irritación</span></label>
                        <label class="ac-opt"><input type="radio" name="preocupacion" value="otro"><span>Otra preocupación</span></label>
                    </div>
                    <p class="ac-q-error" hidden>Elige una opción.</p>
                </fieldset>

                <fieldset class="ac-q" data-q="zonas">
                    <legend><span class="ac-qn">2</span> ¿En qué zonas? <span class="pn-sub ac-inline">(puedes elegir varias)</span></legend>
                    <div class="ac-opts">
                        <label class="ac-opt"><input type="checkbox" name="zonas" value="Rostro"><span>Rostro</span></label>
                        <label class="ac-opt"><input type="checkbox" name="zonas" value="Cuello"><span>Cuello</span></label>
                        <label class="ac-opt"><input type="checkbox" name="zonas" value="Pecho o espalda"><span>Pecho o espalda</span></label>
                        <label class="ac-opt"><input type="checkbox" name="zonas" value="Brazos"><span>Brazos</span></label>
                        <label class="ac-opt"><input type="checkbox" name="zonas" value="Piernas"><span>Piernas</span></label>
                        <label class="ac-opt"><input type="checkbox" name="zonas" value="Manos o pies"><span>Manos o pies</span></label>
                        <label class="ac-opt"><input type="checkbox" name="zonas" value="Cuero cabelludo"><span>Cuero cabelludo</span></label>
                    </div>
                    <p class="ac-q-error" hidden>Elige al menos una zona.</p>
                </fieldset>

                <fieldset class="ac-q" data-q="duracion">
                    <legend><span class="ac-qn">3</span> ¿Hace cuánto lo notas?</legend>
                    <div class="ac-opts">
                        <label class="ac-opt"><input type="radio" name="duracion" value="Menos de 1 semana"><span>Menos de 1 semana</span></label>
                        <label class="ac-opt"><input type="radio" name="duracion" value="1 a 4 semanas"><span>1 a 4 semanas</span></label>
                        <label class="ac-opt"><input type="radio" name="duracion" value="1 a 6 meses"><span>1 a 6 meses</span></label>
                        <label class="ac-opt"><input type="radio" name="duracion" value="Más de 6 meses"><span>Más de 6 meses</span></label>
                    </div>
                    <p class="ac-q-error" hidden>Elige una opción.</p>
                </fieldset>

                <fieldset class="ac-q" data-q="tipoPiel">
                    <legend><span class="ac-qn">4</span> ¿Cómo describirías tu piel normalmente?</legend>
                    <div class="ac-opts">
                        <label class="ac-opt"><input type="radio" name="tipoPiel" value="Seca"><span>Seca</span></label>
                        <label class="ac-opt"><input type="radio" name="tipoPiel" value="Grasa"><span>Grasa</span></label>
                        <label class="ac-opt"><input type="radio" name="tipoPiel" value="Mixta"><span>Mixta</span></label>
                        <label class="ac-opt"><input type="radio" name="tipoPiel" value="Normal"><span>Normal</span></label>
                        <label class="ac-opt"><input type="radio" name="tipoPiel" value="Sensible"><span>Sensible</span></label>
                        <label class="ac-opt"><input type="radio" name="tipoPiel" value="No lo sé"><span>No lo sé</span></label>
                    </div>
                    <p class="ac-q-error" hidden>Elige una opción.</p>
                </fieldset>

                <fieldset class="ac-q" data-q="exposicion">
                    <legend><span class="ac-qn">5</span> ¿Cuánto tiempo te da el sol cada día?</legend>
                    <div class="ac-opts">
                        <label class="ac-opt"><input type="radio" name="exposicion" value="poca"><span>Poca (menos de 1 hora)</span></label>
                        <label class="ac-opt"><input type="radio" name="exposicion" value="moderada"><span>Moderada (1 a 3 horas)</span></label>
                        <label class="ac-opt"><input type="radio" name="exposicion" value="mucha"><span>Mucha (más de 3 horas)</span></label>
                    </div>
                    <p class="ac-q-error" hidden>Elige una opción.</p>
                </fieldset>

                <fieldset class="ac-q" data-q="protector">
                    <legend><span class="ac-qn">6</span> ¿Usas protector solar?</legend>
                    <div class="ac-opts">
                        <label class="ac-opt"><input type="radio" name="protector" value="nunca"><span>Nunca</span></label>
                        <label class="ac-opt"><input type="radio" name="protector" value="aveces"><span>A veces</span></label>
                        <label class="ac-opt"><input type="radio" name="protector" value="siempre"><span>Todos los días</span></label>
                    </div>
                    <p class="ac-q-error" hidden>Elige una opción.</p>
                </fieldset>

                <fieldset class="ac-q" data-q="sintomas">
                    <legend><span class="ac-qn">7</span> ¿Tienes alguno de estos síntomas? <span class="pn-sub ac-inline">(puedes elegir varios)</span></legend>
                    <div class="ac-opts">
                        <label class="ac-opt"><input type="checkbox" name="sintomas" value="picazon"><span>Picazón</span></label>
                        <label class="ac-opt"><input type="checkbox" name="sintomas" value="dolor"><span>Dolor o ardor</span></label>
                        <label class="ac-opt"><input type="checkbox" name="sintomas" value="sangrado"><span>Sangrado o secreción</span></label>
                        <label class="ac-opt"><input type="checkbox" name="sintomas" value="cambios"><span>Cambios de tamaño, forma o color</span></label>
                        <label class="ac-opt"><input type="checkbox" name="sintomas" value="descamacion"><span>Descamación</span></label>
                        <label class="ac-opt"><input type="checkbox" name="sintomas" value="ninguno" data-exclusivo><span>Ninguno de estos</span></label>
                    </div>
                    <p class="ac-q-error" hidden>Elige al menos una opción.</p>
                </fieldset>

                <fieldset class="ac-q" data-q="productos">
                    <legend><span class="ac-qn">8</span> ¿Has usado algún producto o medicamento para esto? <span class="pn-sub ac-inline">(opcional)</span></legend>
                    <input class="pn-input" id="qProductos" type="text" maxlength="160" placeholder="Ej. crema hidratante, antibiótico, ninguno" />
                </fieldset>

                <p class="ac-form-error" id="quizError" role="alert" hidden></p>

                <div class="pn-form-actions">
                    <button type="submit" class="pn-btn"><i class="fa fa-search" aria-hidden="true"></i> Obtener mi orientación</button>
                </div>  
            </form>

            <div id="resultadoAnalisis" hidden></div>
        </section>


               <!-- ================= HISTORIAL DE ANÁLISIS ================= -->
        <section class="pn-section" id="tab-historial" role="tabpanel" aria-labelledby="t-historial" hidden>
            <div class="pn-head">
                <div>
                    <h2>Historial de análisis</h2>
                    <p>Tus análisis anteriores, resultados y recomendaciones para hacer seguimiento.</p>
                </div>
                <div class="ac-head-actions">
                    <select class="pn-input pn-select-sm" id="filtroAnalisis" aria-label="Filtrar por nivel">
                        <option value="">Todos los niveles</option>
                        <option value="Bajo">Riesgo bajo</option>
                        <option value="Medio">Riesgo medio</option>
                        <option value="Alto">Riesgo alto</option>
                    </select>
                    
                </div>
            </div>

            <div class="ac-list" id="listaAnalisis"></div>

            <div class="pn-card-box" id="vacioAnalisis" style="padding:32px; text-align:center;">
                <i class="fa fa-search" style="font-size:28px; color:#0284c7; margin-bottom:10px; display:block;" aria-hidden="true"></i>
                <p id="vacioAnalisisTxt" style="color:#475569; font-size:15px; margin:0 0 14px;">Aún no tienes análisis registrados.</p>
                <button type="button" class="pn-btn" data-goto="analizar">Nuevo análisis</button>
            </div>
        </section>



        <!-- ================= MI PERFIL CLÍNICO ================= -->
                <!-- ================= MI PERFIL CLÍNICO ================= -->
        <section class="pn-section" id="tab-clinico" role="tabpanel" aria-labelledby="t-clinico" hidden>
            <div class="pn-head">
                <div>
                    <h2>Mi perfil clínico</h2>
                    <p>Completa tu historial dermatológico para que tu especialista tenga contexto antes de atenderte.</p>
                </div>
            </div>

            @if (session('clinico_ok'))
                <div class="alert alert-success" style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: #dcfce7; color: #15803d; font-weight: 600;">
                    <i class="fa fa-check-circle"></i> {{ session('clinico_ok') }}
                </div>
            @endif

            @php
                $perfilClinicoBD = \Illuminate\Support\Facades\DB::table('patient_medical_history')
                    ->where('user_id', Auth::id())
                    ->first();
            @endphp

                        @if ($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: #fee2e2; color: #b91c1c; font-weight: 600;">
                    <i class="fa fa-exclamation-triangle"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ url('/api/perfil-clinico') }}" class="pn-card-box pn-form" id="formClinicoMySQL">
                @csrf
                <div class="ac-form-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:14px;">
                    <div>
                        <label class="pn-label" for="clPiel">Tipo de piel</label>
                        <select class="pn-input" id="clPiel" name="skin_type">
                            <option value="">Selecciona</option>
                            <option value="normal" {{ ($perfilClinicoBD->skin_type ?? '') === 'normal' ? 'selected' : '' }}>Normal</option>
                            <option value="dry" {{ ($perfilClinicoBD->skin_type ?? '') === 'dry' ? 'selected' : '' }}>Seca</option>
                            <option value="oily" {{ ($perfilClinicoBD->skin_type ?? '') === 'oily' ? 'selected' : '' }}>Grasa</option>
                            <option value="combination" {{ ($perfilClinicoBD->skin_type ?? '') === 'combination' ? 'selected' : '' }}>Mixta</option>
                            <option value="sensitive" {{ ($perfilClinicoBD->skin_type ?? '') === 'sensitive' ? 'selected' : '' }}>Sensible</option>
                        </select>
                    </div>

                    <div>
                        <label class="pn-label" for="clFototipo">Fototipo (Fitzpatrick)</label>
                        <select class="pn-input" id="clFototipo" name="phototype">
                            <option value="">Selecciona</option>
                            <option value="I" {{ ($perfilClinicoBD->phototype ?? '') === 'I' ? 'selected' : '' }}>I (Muy clara, siempre se quema)</option>
                            <option value="II" {{ ($perfilClinicoBD->phototype ?? '') === 'II' ? 'selected' : '' }}>II (Clara, se quema fácil)</option>
                            <option value="III" {{ ($perfilClinicoBD->phototype ?? '') === 'III' ? 'selected' : '' }}>III (Intermedia)</option>
                            <option value="IV" {{ ($perfilClinicoBD->phototype ?? '') === 'IV' ? 'selected' : '' }}>IV (Morena clara)</option>
                            <option value="V" {{ ($perfilClinicoBD->phototype ?? '') === 'V' ? 'selected' : '' }}>V (Morena oscura)</option>
                            <option value="VI" {{ ($perfilClinicoBD->phototype ?? '') === 'VI' ? 'selected' : '' }}>VI (Muy oscura)</option>
                        </select>
                    </div>
                </div>

                <label class="pn-label" for="clAlergias" style="margin-top:12px;">Alergias conocidas (medicamentos, cremas, componentes)</label>
                <textarea class="pn-input pn-textarea" id="clAlergias" name="allergies" rows="2"
                    placeholder="Ej. Penicilina, fragancias, ácido salicílico…">{{ $perfilClinicoBD->allergies ?? '' }}</textarea>

                <label class="pn-label" for="clEnfermedades" style="margin-top:12px;">Enfermedades previas o condiciones dermatológicas</label>
                <textarea class="pn-input pn-textarea" id="clEnfermedades" name="previous_diseases" rows="2"
                    placeholder="Ej. Dermatitis atópica, rosácea, acné severo…">{{ $perfilClinicoBD->previous_diseases ?? '' }}</textarea>

                <label class="pn-label" for="clMedicamentos" style="margin-top:12px;">Medicamentos o tratamientos actuales</label>
                <textarea class="pn-input pn-textarea" id="clMedicamentos" name="current_medications" rows="2"
                    placeholder="Ej. Isotretinoína, protector solar medicado…">{{ $perfilClinicoBD->current_medications ?? '' }}</textarea>

                <label class="pn-label" for="clFamilia" style="margin-top:12px;">Antecedentes familiares (cáncer de piel, melanoma, psoriasis)</label>
                <textarea class="pn-input pn-textarea" id="clFamilia" name="family_history" rows="2"
                    placeholder="Ej. Ninguno / Familiar directo con melanoma…">{{ $perfilClinicoBD->family_history ?? '' }}</textarea>

                <div class="pn-form-actions" style="margin-top:14px;">
                    <button type="submit" class="pn-btn">Guardar perfil clínico</button>
                </div>
            </form>
        </section>



        <!-- ================= EDUCACIÓN Y SEÑALES DE ALERTA ================= -->
        <section class="pn-section" id="tab-educacion" role="tabpanel" aria-labelledby="t-educacion" hidden>
            <div class="pn-head">
                <div>
                    <h2>Educación y señales de alerta</h2>
                    <p>Cuidados de la piel, prevención y señales que requieren atención profesional.</p>
                </div>
            </div>

            <h3 class="ac-subtitle ac-subtitle-first">Cuidados básicos</h3>
            <div class="ac-edu">
                <article class="pn-card-box">
                    <i class="fa fa-soap" aria-hidden="true"></i>
                    <h4>Limpieza suave</h4>
                    <p>Lava tu rostro mañana y noche con un limpiador suave y agua tibia. Frotar fuerte o usar agua muy caliente irrita la piel.</p>
                </article>
                <article class="pn-card-box">
                    <i class="fa fa-tint" aria-hidden="true"></i>
                    <h4>Hidratación diaria</h4>
                    <p>Aplica una crema hidratante después del baño, cuando la piel aún está ligeramente húmeda. Elige fórmulas sin fragancia si tu piel es sensible.</p>
                </article>
                <article class="pn-card-box">
                    <i class="fa fa-sun" aria-hidden="true"></i>
                    <h4>Protección solar</h4>
                    <p>Usa protector solar de SPF 30 o más todos los días y reaplícalo cada 2 a 3 horas al aire libre. Complementa con sombrero y ropa protectora.</p>
                </article>
                <article class="pn-card-box">
                    <i class="fa fa-search" aria-hidden="true"></i>
                    <h4>Revisión periódica</h4>
                    <p>Observa tu piel y tus lunares una vez al mes, y acude a control dermatológico al menos una vez al año.</p>
                </article>
            </div>

            <h3 class="ac-subtitle">Señales de alerta</h3>
            <div class="ac-alerts">
                <details class="pn-card-box">
                    <summary>Regla ABCDE de los lunares</summary>
                    <ul>
                        <li><strong>A · Asimetría:</strong> una mitad del lunar no se parece a la otra.</li>
                        <li><strong>B · Bordes:</strong> irregulares, borrosos o dentados.</li>
                        <li><strong>C · Color:</strong> varios tonos (café, negro, rojo, azul o blanco) en el mismo lunar.</li>
                        <li><strong>D · Diámetro:</strong> mayor a 6 mm, aproximadamente el tamaño de un borrador de lápiz.</li>
                        <li><strong>E · Evolución:</strong> cambia de tamaño, forma o color, o empieza a picar o sangrar.</li>
                    </ul>
                    <p>Si notas una o más de estas señales, agenda una valoración con un dermatólogo.</p>
                </details>
                <details class="pn-card-box">
                    <summary>Heridas o lesiones que no cicatrizan</summary>
                    <ul>
                        <li>Una herida o mancha que no cierra en 4 semanas.</li>
                        <li>Una lesión que sangra, forma costra repetidamente o crece con el tiempo.</li>
                        <li>Un bulto nuevo, brillante o con aspecto de perla.</li>
                    </ul>
                </details>
                <details class="pn-card-box">
                    <summary>Cambios en la piel con otros síntomas</summary>
                    <ul>
                        <li>Enrojecimiento que se extiende rápido, con dolor, calor o fiebre.</li>
                        <li>Ampollas dolorosas o erupción extensa.</li>
                        <li>Picazón intensa que no te deja dormir o no mejora con cuidados básicos.</li>
                    </ul>
                    <p>Busca atención médica pronto.</p>
                </details>
                <details class="pn-card-box ac-alert-urgent">
                    <summary>Cuándo acudir a urgencias de inmediato</summary>
                    <ul>
                        <li>Hinchazón de labios, lengua, cara o garganta.</li>
                        <li>Dificultad para respirar junto con ronchas o erupción.</li>
                        <li>Erupción generalizada con fiebre alta y compromiso del estado general.</li>
                    </ul>
                    <p>No esperes una cita: acude a urgencias o llama a la línea de emergencias.</p>
                </details>
            </div>

            <div class="ac-callout">
                <div>
                    <strong>¿Notaste alguna de estas señales?</strong>
                    <span>Agenda una cita para que un dermatólogo revise tu caso.</span>
                </div>
                <button type="button" class="pn-btn" data-go="citas" onclick="var t = document.getElementById('t-citas'); if(t) t.click();">
    Agendar una cita
</button>
            </div>

            <p class="ac-note">Esta información es educativa y no reemplaza la valoración de un profesional de la salud.</p>
        </section>


                <!-- ================= PRODUCTOS ================= -->
        <section class="pn-section" id="tab-productos" role="tabpanel" aria-labelledby="t-productos" hidden>
            @php
                                    $productosTiendaBD = \Illuminate\Support\Facades\DB::table('products as p')
                    ->leftJoin('product_images as pi', function ($join) {
                        $join->on('p.product_id', '=', 'pi.product_id')
                             ->where('pi.is_primary', '=', 1);
                    })
                    ->where('p.status', 1)
                    ->where('p.price', '>=', 1000)
                    ->where('p.name', 'not like', 'Carrera 35%')
                    ->orderBy('p.name')
                    ->select('p.*', 'pi.url as image_url')
                    ->get();


                $comprasPacBD = \Illuminate\Support\Facades\DB::table('orders as o')
                    ->leftJoin('payments as pay', 'o.order_id', '=', 'pay.order_id')
                    ->leftJoin('addresses as addr', 'o.address_id', '=', 'addr.address_id')
                    ->where('o.user_id', Auth::id())
                    ->orderByDesc('o.order_id')
                    ->select(
                        'o.order_id',
                        'o.order_number',
                        'o.order_date',
                        'o.status',
                        'pay.amount as total',
                        'addr.address',
                        'addr.city'
                    )
                    ->get();
            @endphp

            <div class="pn-head">
                <div>
                    <h2>Productos y tienda dermatológica</h2>
                    <p>Agrega productos a tu pedido, ingresa tu dirección de envío y finaliza tu compra en línea.</p>
                </div>
            </div>

            @if (session('compra_ok'))
                <div class="alert alert-success" style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: #dcfce7; color: #15803d; font-weight: 600;">
                    <i class="fa fa-check-circle"></i> {{ session('compra_ok') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: #fee2e2; color: #b91c1c; font-weight: 600;">
                    <i class="fa fa-exclamation-triangle"></i> {{ $errors->first() }}
                </div>
            @endif

            <!-- Catálogo real desde MySQL -->
            <h3 class="ac-subtitle ac-subtitle-first">Catálogo disponible ({{ $productosTiendaBD->count() }})</h3>
            @if ($productosTiendaBD->isEmpty())
                <p class="pn-empty">Todavía no hay productos activos en la base de datos.</p>
            @else
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:16px; margin-bottom:24px;">
                    @foreach ($productosTiendaBD as $prod)
                        <article class="pn-card-box" style="padding:18px; display:flex; flex-direction:column; justify-content:space-between;">
                            <div>
                                                                @if (!empty($prod->image_url))
                                    <img src="{{ asset($prod->image_url) }}" alt="{{ $prod->name }}"
                                        style="width:100%; height:170px; object-fit:cover; border-radius:10px; margin-bottom:10px; border:1px solid #e2e8f0;">
                                @endif

                                <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:8px;">
                                    <span style="font-size:11px; font-weight:700; padding:3px 9px; border-radius:99px; background:#e0f2fe; color:#0369a1;">
                                        {{ $prod->product_type === 'medication' ? 'Medicamento' : 'Dermocosmético' }}
                                    </span>
                                    <small style="color:#64748b;">Stock: {{ $prod->stock }}</small>
                                </div>
                                <h4 style="margin:0 0 6px; font-size:16px; color:#0f172a;">{{ $prod->name }}</h4>
                                <p style="font-size:13px; color:#475569; margin:0 0 8px;">{{ $prod->description ?: $prod->presentation }}</p>
                                @if (!empty($prod->laboratory))
                                    <small style="display:block; color:#64748b; margin-bottom:8px;">Lab: {{ $prod->laboratory }}</small>
                                @endif
                            </div>

                            <div style="border-top:1px solid #e2e8f0; padding-top:10px; margin-top:8px; display:flex; justify-content:space-between; align-items:center;">
                                <strong style="font-size:17px; color:#0f172a;">$ {{ number_format((float) $prod->price, 0, ',', '.') }}</strong>
                                @if ((int) $prod->stock > 0)
                                    <button type="button" class="pn-btn pn-btn-sm btn-add-mysql"
                                        data-id="{{ $prod->product_id }}"
                                        data-name="{{ $prod->name }}"
                                        data-price="{{ (float) $prod->price }}">
                                        <i class="fa fa-cart-plus"></i> Agregar
                                    </button>
                                @else
                                    <span style="font-size:12px; color:#b91c1c; font-weight:600;">Agotado</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
                        <!-- Modal emergente de Carrito y Checkout (se abre al dar clic en el carrito superior) -->
            <div id="modalCarritoMySQL" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.65); z-index:9999; overflow-y:auto; padding:24px 12px;">
                <div class="pn-card-box" style="max-width:780px; margin:20px auto; padding:24px; position:relative; background:#ffffff;">
                    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #e2e8f0; padding-bottom:12px; margin-bottom:16px;">
                        <h3 style="margin:0; color:#0f172a;"><i class="fa fa-shopping-cart" style="color:#0284c7;"></i> Mi carrito y datos de envío</h3>
                        <button type="button" id="btnCerrarModalCarrito" class="pn-btn pn-btn-ghost pn-btn-sm" title="Cerrar">
                            <i class="fa fa-times"></i> Cerrar
                        </button>
                    </div>

                    <form method="POST" action="{{ url('/api/compras') }}" id="formCheckoutMySQL">
                        @csrf
                        <input type="hidden" name="items_json" id="itemsJsonMySQL" value="[]">

                        <div id="listaCarritoMySQL" style="margin-bottom:16px;">
                            <p style="color:#64748b; margin:0;">Aún no has agregado productos del catálogo a tu pedido.</p>
                        </div>

                        <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 14px; background:#f8fafc; border-radius:10px; margin-bottom:18px;">
                            <strong>Total a pagar:</strong>
                            <strong id="totalCarritoMySQL" style="font-size:18px; color:#0284c7;">$ 0</strong>
                        </div>

                        <h4 style="margin:0 0 10px; font-size:15px; color:#0f172a;">1. Datos de entrega</h4>
                        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:12px; margin-bottom:18px;">
                            <div>
                                <label class="pn-label" for="envDir">Dirección de entrega *</label>
                                <input type="text" class="pn-input" id="envDir" name="address" required placeholder="Ej. Calle 45 # 12-30 Apto 402">
                            </div>
                            <div>
                                <label class="pn-label" for="envBarrio">Barrio *</label>
                                <input type="text" class="pn-input" id="envBarrio" name="neighborhood" required placeholder="Ej. Chapinero">
                            </div>
                            <div>
                                <label class="pn-label" for="envCiudad">Ciudad *</label>
                                <input type="text" class="pn-input" id="envCiudad" name="city" value="Bogotá" required>
                            </div>
                            <div>
                                <label class="pn-label" for="envDepto">Departamento *</label>
                                <input type="text" class="pn-input" id="envDepto" name="department" value="Cundinamarca" required>
                            </div>
                            <div>
                                <label class="pn-label" for="envObs">Nota de entrega</label>
                                <input type="text" class="pn-input" id="envObs" name="observations" placeholder="Ej. Dejar en portería">
                            </div>
                        </div>

                        <h4 style="margin:0 0 10px; font-size:15px; color:#0f172a;">2. Información de pago y cuenta</h4>
                        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:12px; margin-bottom:18px;">
                            <div>
                                <label class="pn-label" for="envPago">Método de pago *</label>
                                <select class="pn-input" id="envPago" name="payment_name" required>
                                    <option value="Tarjeta de Crédito / Débito">Tarjeta de Crédito / Débito</option>
                                    <option value="PSE">PSE (Cuenta Ahorros / Corriente)</option>
                                    <option value="Nequi / Daviplata">Nequi / Daviplata</option>
                                </select>
                            </div>
                            <div>
                                <label class="pn-label" for="payTitular">Nombre del titular de la cuenta *</label>
                                <input type="text" class="pn-input" id="payTitular" name="titular_cuenta" value="{{ Auth::user()->first_name . ' ' . Auth::user()->last_name }}" required>
                            </div>
                            <div>
                                <label class="pn-label" id="lblDatoCuenta" for="payCuenta">Número de tarjeta (16 dígitos) *</label>
                                <input type="text" class="pn-input" id="payCuenta" name="dato_cuenta" required placeholder="4532 •••• •••• 8890" maxlength="30">
                            </div>
                            <div id="boxExtraTarjeta" style="display:grid; grid-template-columns: 1fr 1fr; gap:8px;">
                                <div>
                                    <label class="pn-label" for="payExp">Vencimiento</label>
                                    <input type="text" class="pn-input" id="payExp" placeholder="MM/AA" maxlength="5">
                                </div>
                                <div>
                                    <label class="pn-label" for="payCvv">CVV</label>
                                    <input type="password" class="pn-input" id="payCvv" placeholder="123" maxlength="4">
                                </div>
                            </div>
                        </div>

                        <h4 style="margin:0 0 10px; font-size:15px; color:#0f172a;">3. Verificación de seguridad (No soy un robot)</h4>
                        @php
                            $numA = rand(2, 9);
                            $numB = rand(1, 9);
                        @endphp
                        <div style="display:flex; align-items:center; flex-wrap:wrap; gap:14px; padding:14px; border:1px solid #cbd5e1; border-radius:10px; background:#f8fafc;">
                            <label style="display:flex; align-items:center; gap:8px; margin:0; font-weight:600; color:#0f172a; cursor:pointer;">
                                <input type="checkbox" id="chkHumano" required style="width:18px; height:18px;">
                                <span>Confirmo que soy humano</span>
                            </label>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <span style="font-size:14px; color:#334155;">Resuelve: <strong>{{ $numA }} + {{ $numB }} =</strong></span>
                                <input type="hidden" name="captcha_ok" value="{{ $numA + $numB }}">
                                <input type="number" class="pn-input" name="captcha_resp" required placeholder="?" style="width:85px;">
                            </div>
                        </div>

                        <div class="pn-form-actions" style="margin-top:16px;">
                            <button type="submit" class="pn-btn" id="btnConfirmarCompraMySQL" disabled>
                                <i class="fa fa-lock"></i> Autorizar pago y generar factura
                            </button>
                            <button type="button" class="pn-btn pn-btn-ghost" id="btnLimpiarCarritoMySQL">Vaciar carrito</button>
                        </div>
                    </form>
                </div>
            </div>

                       @php
                $pedidoRastreoNum = session('pedido_rastreo') ?: request()->query('pedido') ?: ($comprasPacBD->first()->order_number ?? null);
                $pedidoActivo = $pedidoRastreoNum
                    ? $comprasPacBD->firstWhere('order_number', $pedidoRastreoNum)
                    : null;
            @endphp


            @if ($pedidoActivo)
                @php
                    $pasoActual = match ($pedidoActivo->status) {
                        'delivered' => 4,
                        'shipped'   => 3,
                        'paid'      => 2,
                        default     => 1,
                    };
                    $guiaEnvio = 'DCK-' . strtoupper(substr(md5($pedidoActivo->order_number), 0, 8));
                @endphp
                <div id="seguimiento-pedido" class="pn-card-box" style="padding:22px; margin-bottom:24px; border:2px solid #0284c7; background:#f0f9ff;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
                        <div>
                            <span style="font-size:12px; font-weight:700; color:#0284c7; text-transform:uppercase;">Seguimiento en vivo del pedido</span>
                            <h3 style="margin:2px 0 0; color:#0f172a;">Pedido {{ $pedidoActivo->order_number }} • Guía {{ $guiaEnvio }}</h3>
                        </div>
                        <a href="{{ url('/cuenta#notificaciones') }}" class="pn-btn pn-btn-sm">
                            <i class="fa fa-file-invoice-dollar"></i> Ver factura en Notificaciones
                        </a>
                    </div>

                    <!-- Barra de progreso de 4 etapas -->
                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap:12px; margin:16px 0;">
                        <div style="padding:12px; border-radius:10px; background:#dcfce7; border:1px solid #86efac; color:#15803d;">
                            <strong>1. Pago aprobado</strong><br>
                            <small><i class="fa fa-check-circle"></i> Completado</small>
                        </div>
                        <div style="padding:12px; border-radius:10px; background:{{ $pasoActual >= 2 ? '#dcfce7' : '#ffffff' }}; border:1px solid {{ $pasoActual >= 2 ? '#86efac' : '#cbd5e1' }}; color:{{ $pasoActual >= 2 ? '#15803d' : '#64748b' }};">
                            <strong>2. Alistando pedido</strong><br>
                            <small><i class="fa fa-box-open"></i> {{ $pasoActual >= 2 ? 'En farmacia DermaCheck' : 'Pendiente' }}</small>
                        </div>
                        <div style="padding:12px; border-radius:10px; background:{{ $pasoActual >= 3 ? '#dcfce7' : '#ffffff' }}; border:1px solid {{ $pasoActual >= 3 ? '#86efac' : '#cbd5e1' }}; color:{{ $pasoActual >= 3 ? '#15803d' : '#64748b' }};">
                            <strong>3. En camino</strong><br>
                            <small><i class="fa fa-truck"></i> {{ $pasoActual >= 3 ? 'Repartidor asignado' : 'Próximo paso' }}</small>
                        </div>
                        <div style="padding:12px; border-radius:10px; background:{{ $pasoActual >= 4 ? '#dcfce7' : '#ffffff' }}; border:1px solid {{ $pasoActual >= 4 ? '#86efac' : '#cbd5e1' }}; color:{{ $pasoActual >= 4 ? '#15803d' : '#64748b' }};">
                            <strong>4. Entregado</strong><br>
                            <small><i class="fa fa-home"></i> {{ $pasoActual >= 4 ? 'Recibido' : 'Estimado: 24-48h' }}</small>
                        </div>
                    </div>

                    <div style="font-size:14px; color:#334155; background:#ffffff; padding:12px 14px; border-radius:8px; border:1px solid #bae6fd;">
                        <strong>Dirección de destino:</strong> {{ $pedidoActivo->address }}{{ $pedidoActivo->city ? ', ' . $pedidoActivo->city : '' }} &nbsp;|&nbsp;
                        <strong>Total pagado:</strong> $ {{ number_format((float) ($pedidoActivo->total ?? 0), 0, ',', '.') }}
                    </div>
                </div>
            @endif

            <!-- Historial real de compras desde MySQL -->
            <h3 class="ac-subtitle">Mis compras realizadas ({{ $comprasPacBD->count() }})</h3>
            <div class="pn-card-box pn-table-box">
                @if ($comprasPacBD->isEmpty())
                    <p class="pn-empty">Aún no has realizado compras en DermaCheck.</p>
                @else
                    <div class="pn-table-wrap">
                        <table class="pn-table">
                            <thead>
                                <tr>
                                    <th>N° Pedido</th>
                                    <th>Fecha</th>
                                    <th>Productos</th>
                                    <th>Entrega</th>
                                    <th>Total pagado</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($comprasPacBD as $ord)
                                    @php
                                        $detallesOrd = \Illuminate\Support\Facades\DB::table('order_details as od')
                                            ->join('products as p', 'od.product_id', '=', 'p.product_id')
                                            ->where('od.order_id', $ord->order_id)
                                            ->select('p.name', 'od.quantity')
                                            ->get()
                                            ->map(fn ($d) => $d->name . ' (x' . $d->quantity . ')')
                                            ->implode(', ');
                                    @endphp
                                    <tr>
                                        <td><strong style="color:#0284c7;">{{ $ord->order_number }}</strong></td>
                                        <td>{{ substr((string) $ord->order_date, 0, 16) }}</td>
                                        <td>{{ $detallesOrd ?: 'Productos dermatológicos' }}</td>
                                        <td>{{ $ord->address }}{{ $ord->city ? ', ' . $ord->city : '' }}</td>
                                        <td><strong>$ {{ number_format((float) ($ord->total ?? 0), 0, ',', '.') }}</strong></td>
                                        <td>
                                            <span style="display:inline-block;padding:4px 10px;border-radius:99px;font-size:12px;font-weight:600;background:#dcfce7;color:#15803d;">
                                                {{ $ord->status === 'paid' ? 'Pagado' : ucfirst($ord->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    var carrito = [];
                    var listaEl = document.getElementById("listaCarritoMySQL");
                    var totalEl = document.getElementById("totalCarritoMySQL");
                    var jsonEl = document.getElementById("itemsJsonMySQL");
                    var btnComprar = document.getElementById("btnConfirmarCompraMySQL");
                    var btnVaciar = document.getElementById("btnLimpiarCarritoMySQL");
                    var badgeTop = document.getElementById("cartCount");

                    function pintarCarrito() {
                        if (!listaEl) return;
                        jsonEl.value = JSON.stringify(carrito);
                        var total = 0;
                        var totalItems = 0;

                        if (carrito.length === 0) {
                            listaEl.innerHTML = '<p style="color:#64748b; margin:0;">Aún no has agregado productos del catálogo a tu pedido.</p>';
                            totalEl.textContent = "$ 0";
                            btnComprar.disabled = true;
                            if (badgeTop) badgeTop.textContent = "0";
                            return;
                        }

                        var html = '<div style="display:flex; flex-direction:column; gap:8px;">';
                        carrito.forEach(function (item, idx) {
                            var sub = item.price * item.qty;
                            total += sub;
                            totalItems += item.qty;
                            html += '<div style="display:flex; justify-content:space-between; align-items:center; padding:8px 12px; border:1px solid #e2e8f0; border-radius:8px;">' +
                                '<div><strong>' + item.name + '</strong> <small style="color:#64748b;">($ ' + item.price.toLocaleString("es-CO") + ' c/u)</small></div>' +
                                '<div style="display:flex; align-items:center; gap:8px;">' +
                                '<span>Cant: <strong>' + item.qty + '</strong></span>' +
                                '<strong>$ ' + sub.toLocaleString("es-CO") + '</strong>' +
                                '<button type="button" class="pn-icon-btn is-danger btn-del-item" data-idx="' + idx + '" title="Quitar"><i class="fa fa-trash"></i></button>' +
                                '</div></div>';
                        });
                        html += '</div>';

                        listaEl.innerHTML = html;
                        totalEl.textContent = "$ " + total.toLocaleString("es-CO");
                        btnComprar.disabled = false;
                        if (badgeTop) badgeTop.textContent = String(totalItems);

                        listaEl.querySelectorAll(".btn-del-item").forEach(function (b) {
                            b.addEventListener("click", function () {
                                carrito.splice(parseInt(b.dataset.idx, 10), 1);
                                pintarCarrito();
                            });
                        });
                    }

                    document.querySelectorAll(".btn-add-mysql").forEach(function (btn) {
                        btn.addEventListener("click", function () {
                            var id = parseInt(btn.dataset.id, 10);
                            var name = btn.dataset.name;
                            var price = parseFloat(btn.dataset.price);
                            var existente = carrito.find(function (c) { return c.id === id; });
                            if (existente) {
                                existente.qty += 1;
                            } else {
                                carrito.push({ id: id, name: name, price: price, qty: 1 });
                            }
                            pintarCarrito();
                        });
                    });

                    if (btnVaciar) {
                        btnVaciar.addEventListener("click", function () {
                            carrito = [];
                            pintarCarrito();
                        });
                    }
                });
            </script>
        </section>


        <!-- ================= NOTIFICACIONES ================= -->
                <!-- ================= NOTIFICACIONES ================= -->
        <section class="pn-section" id="tab-notificaciones" role="tabpanel" aria-labelledby="t-notificaciones" hidden>
            @php
                $notifsBD = \Illuminate\Support\Facades\DB::table('notifications')
                    ->where('user_id', Auth::id())
                    ->orderByDesc('notification_date')
                    ->orderByDesc('notification_id')
                    ->get();

                $sinLeerCount = $notifsBD->where('is_read', 0)->count();
            @endphp

            <div class="pn-head">
                <div>
                    <h2>Notificaciones ({{ $sinLeerCount }} sin leer)</h2>
                    <p>Alertas automáticas sobre tus citas, recetas médicas y compras.</p>
                </div>
                @if ($sinLeerCount > 0)
                    <form method="POST" action="{{ url('/api/notificaciones/leer') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="pn-btn pn-btn-ghost pn-btn-sm">
                            <i class="fa fa-check-double"></i> Marcar todas como leídas
                        </button>
                    </form>
                @endif
            </div>

            <div class="pn-card-box" style="padding: 16px;">
                @if ($notifsBD->isEmpty())
                    <p class="pn-empty">No tienes notificaciones aún. Aquí aparecerán avisos cuando agendes citas o recibas fórmulas médicas.</p>
                @else
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        @foreach ($notifsBD as $n)
                            @php
                                $noLeida = (int) $n->is_read === 0;
                                $icono = match ($n->type) {
                                    'prescription' => 'fa-prescription',
                                    'consultation' => 'fa-stethoscope',
                                    'order'        => 'fa-shopping-bag',
                                    'exam'         => 'fa-microscope',
                                    default        => 'fa-calendar-check',
                                };
                            @endphp
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; padding:14px; border-radius:10px; border:1px solid {{ $noLeida ? '#7dd3fc' : '#e2e8f0' }}; background:{{ $noLeida ? '#f0f9ff' : '#ffffff' }};">
                                <div style="display:flex; align-items:flex-start; gap:12px;">
                                    <span style="width:38px; height:38px; border-radius:10px; background:{{ $noLeida ? '#0284c7' : '#e2e8f0' }}; color:{{ $noLeida ? '#fff' : '#475569' }}; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                                        <i class="fa {{ $icono }}"></i>
                                    </span>
                                    <div>
                                        <strong style="color:#0f172a; font-size:15px;">{{ $n->title }}</strong>
                                        @if ($noLeida)
                                            <span style="margin-left:6px; font-size:11px; padding:2px 8px; border-radius:99px; background:#0284c7; color:#fff; font-weight:600;">Nueva</span>
                                        @endif
                                        <p style="margin:4px 0; color:#334155; font-size:14px;">{{ $n->message }}</p>
                                        <small style="color:#64748b;">{{ $n->notification_date }}</small>
                                    </div>
                                </div>

                                @if ($noLeida)
                                    <form method="POST" action="{{ url('/api/notificaciones/leer') }}" style="margin:0; flex-shrink:0;">
                                        @csrf
                                        <input type="hidden" name="notification_id" value="{{ $n->notification_id }}">
                                        <button type="submit" class="pn-btn pn-btn-sm" title="Marcar como leída">
                                            <i class="fa fa-check"></i> Leída
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>



        <!-- ================= MIS CITAS ================= -->
        <section class="pn-section" id="tab-citas" role="tabpanel" aria-labelledby="t-citas" hidden>
            <div class="pn-head">
                <div>
                    <h2>Mis citas</h2>
                    <p>Agenda una cita y revisa tus próximas consultas.</p>
                </div>
            </div>

                               <div class="pn-card-box ac-agendar" id="agendarBox">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
                    <div>
                        <h3 style="margin:0;">Agendar una cita</h3>
                        <p class="ac-agendar-sub" style="margin:4px 0 0;">Se agenda con los datos de tu cuenta: <strong id="agendarDatos">{{ Auth::user()->first_name . ' ' . Auth::user()->last_name }} ({{ Auth::user()->email }})</strong></p>
                    </div>
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <button type="button" class="pn-btn pn-btn-sm" id="btnModoNormal"
                            onclick="document.getElementById('panelCitaNormal').style.display='block'; document.getElementById('panelCitaAutorizacion').style.display='none'; this.classList.remove('pn-btn-ghost'); document.getElementById('btnModoAut').classList.add('pn-btn-ghost');">
                            <i class="fa fa-calendar-plus"></i> Cita 
                        </button>
                        <button type="button" class="pn-btn pn-btn-ghost pn-btn-sm" id="btnModoAut"
                            onclick="document.getElementById('panelCitaNormal').style.display='none'; document.getElementById('panelCitaAutorizacion').style.display='block'; this.classList.remove('pn-btn-ghost'); document.getElementById('btnModoNormal').classList.add('pn-btn-ghost');">
                            <i class="fa fa-user-shield"></i> Cita con autorización
                        </button>
                    </div>
                </div>

                @if (session('cita_ok'))
                    <div class="alert alert-success" style="margin-bottom: 15px; padding:12px 16px; border-radius:10px; background:#dcfce7; color:#15803d; font-weight:600;">
                        <i class="fa fa-check-circle"></i> {{ session('cita_ok') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" style="margin-bottom: 15px; padding:12px 16px; border-radius:10px; background:#fee2e2; color:#b91c1c; font-weight:600;">
                        <i class="fa fa-exclamation-triangle"></i> {{ $errors->first() }}
                    </div>
                @endif

                <!-- OPCIÓN 1: CITA NORMAL (1 POR MES) -->
                <div id="panelCitaNormal">
                    <form method="POST" action="/api/citas" id="formCitaRango">
                        @csrf
                        <input type="hidden" name="nombre" value="{{ Auth::user()->first_name . ' ' . Auth::user()->last_name }}">
                        <input type="hidden" name="email" value="{{ Auth::user()->email }}">
                        <input type="hidden" id="agFecha" name="appointment_date" required>
                        <input type="hidden" id="agHora" name="appointment_time" required>

                        <div class="ac-form-grid">
                            <div>
                                <label class="pn-label" for="agTipo">Tipo de consulta</label>
                                <select class="pn-input" id="agTipo" name="tipo_consulta" required>
                                    <option value="" selected disabled>Selecciona</option>
                                    <option value="Consulta virtual">Consulta virtual</option>
                                    <option value="Consulta presencial">Consulta presencial</option>
                                </select>
                            </div>
                            <div>
                                <label class="pn-label" for="agDerm">Dermatólogo</label>
                                <select class="pn-input" id="agDerm" name="dermatologist_id" required>
                                    <option value="" selected disabled>Selecciona</option>
                                    <option value="1">Dr. Juan Martínez</option>
                                    <option value="1">Dra. Laura Rodríguez</option>
                                </select>
                            </div>
                            <div>
                                <label class="pn-label" for="agFechaInicio">Desde (Fecha inicial)</label>
                                <input class="pn-input" id="agFechaInicio" type="date" min="{{ date('Y-m-d') }}" />
                            </div>
                            <div>
                                <label class="pn-label" for="agFechaFin">Hasta (Fecha final)</label>
                                <input class="pn-input" id="agFechaFin" type="date" min="{{ date('Y-m-d') }}" />
                            </div>
                        </div>

                        <div id="msgLimiteMensual" style="display:none; margin-top:16px; padding:14px 18px; border-radius:10px; background:#fef3c7; color:#92400e; font-weight:600; border:1px solid #fcd34d;">
                            <i class="fa fa-exclamation-circle"></i> Ya alcanzaste el límite de <strong>1 cita regular en este mes</strong>. Si necesitas una consulta adicional, cambia arriba a la opción <strong>"Cita con autorización"</strong>.
                        </div>

                        <div id="msgSinCitasRango" style="display:none; margin-top:16px; padding:14px 18px; border-radius:10px; background:#dcfce7; color:#15803d; font-weight:600; border:1px solid #86efac;">
                            <i class="fa fa-calendar-times"></i> No hay citas disponibles en el rango de fechas seleccionado. Prueba con otras fechas.
                        </div>

                        <div id="contenedorCalendarioCitas" style="display:none; margin-top:18px;">
                            <p class="pn-label" style="margin-bottom:8px;">Calendario de disponibilidad (haz clic en una hora):</p>
                            <div class="pn-table-wrap" style="border:1px solid #cbd5e1; border-radius:12px; overflow-x:auto; background:#ffffff;">
                                <table class="pn-table" id="tablaCalendarioCitas" style="margin:0; text-align:center;">
                                    <thead id="cabeceraCalendarioCitas"></thead>
                                    <tbody id="cuerpoCalendarioCitas"></tbody>
                                </table>
                            </div>
                            <div id="resumenSeleccionCita" style="display:none; margin-top:12px; padding:12px 16px; border-radius:10px; background:#eff6ff; color:#1d4ed8; font-weight:600; border:1px solid #bfdbfe;"></div>
                        </div>

                        <div class="pn-form-actions" id="boxAccionCita" style="margin-top:16px; display:none;">
                            <button type="button" class="pn-btn pn-btn-ghost" id="btnBuscarDisponibilidad">
                                <i class="fa fa-search" aria-hidden="true"></i> Buscar citas disponibles
                            </button>
                        </div>
                    </form>
                </div>
                <!-- OPCIÓN 2: CITA CON AUTORIZACIÓN -->
                <div id="panelCitaAutorizacion" style="display:none; border-top:1px solid #e2e8f0; padding-top:14px;">
                    <div style="padding:10px 14px; border-radius:8px; background:#eff6ff; color:#1e40af; font-size:13px; margin-bottom:14px;">
                        <i class="fa fa-user-shield"></i> Usa esta opción si ya agendaste tu cita regular del mes y necesitas una consulta adicional autorizada por el especialista.
                    </div>
                    <form method="POST" action="/api/citas">
                        @csrf
                        <input type="hidden" name="nombre" value="{{ Auth::user()->first_name . ' ' . Auth::user()->last_name }}">
                        <input type="hidden" name="email" value="{{ Auth::user()->email }}">
                        <input type="hidden" name="con_autorizacion" value="1">

                        <div class="ac-form-grid">
                            <div>
                                <label class="pn-label" for="autTipo">Tipo de consulta *</label>
                                <select class="pn-input" id="autTipo" name="tipo_consulta" required>
                                    <option value="Consulta virtual">Consulta virtual</option>
                                    <option value="Consulta presencial">Consulta presencial</option>
                                </select>
                            </div>
                            <div>
                                <label class="pn-label" for="autDerm">Especialista que autoriza *</label>
                                <select class="pn-input" id="autDerm" name="dermatologist_id" required>
                                    <option value="1">Dr. Juan Martínez</option>
                                    <option value="1">Dra. Laura Rodríguez</option>
                                </select>
                            </div>
                            <div>
                                <label class="pn-label" for="autFecha">Fecha solicitada *</label>
                                <input class="pn-input" id="autFecha" name="appointment_date" type="date" min="{{ date('Y-m-d') }}" required />
                            </div>
                            <div>
                                <label class="pn-label" for="autHora">Hora solicitada *</label>
                                <select class="pn-input" id="autHora" name="appointment_time" required>
                                    <option value="09:00">09:00</option>
                                    <option value="10:00">10:00</option>
                                    <option value="11:00">11:00</option>
                                    <option value="14:00">14:00</option>
                                    <option value="15:00">15:00</option>
                                    <option value="16:00">16:00</option>
                                </select>
                            </div>
                        </div>

                        <div style="margin-top:12px;">
                            <label class="pn-label" for="autMotivo">Motivo médico para autorización del especialista *</label>
                            <textarea class="pn-input pn-textarea" id="autMotivo" name="motivo_autorizacion" rows="2" required maxlength="250"
                                placeholder="Ej. Reacción cutánea aguda, empeoramiento de lesión o control urgente indicado por el doctor..."></textarea>
                        </div>

                        <div class="pn-form-actions" style="margin-top:14px;">
                            <button type="submit" class="pn-btn">
                                <i class="fa fa-paper-plane"></i> Solicitar cita con autorización
                            </button>
                        </div>
                    </form>
                </div>
            </div>


                              @php
                $presencialesBD = \Illuminate\Support\Facades\DB::table('in_person_appointments as a')
                    ->leftJoin('dermatologists as d', 'a.dermatologist_id', '=', 'd.dermatologist_id')
                    ->leftJoin('users as doc', 'd.user_id', '=', 'doc.user_id')
                    ->where('a.user_id', Auth::id())
                    ->select(
                        'a.appointment_date as fecha',
                        'a.appointment_time as hora',
                        'a.status',
                        'a.observations',
                        'doc.first_name as doc_nombre',
                        'doc.last_name as doc_apellido'
                    )
                    ->get()
                    ->map(function ($c) {
                        $c->tipo_consulta = 'Consulta presencial';
                        return $c;
                    });

                $virtualesBD = \Illuminate\Support\Facades\DB::table('virtual_consultations as v')
                    ->leftJoin('dermatologists as d', 'v.dermatologist_id', '=', 'd.dermatologist_id')
                    ->leftJoin('users as doc', 'd.user_id', '=', 'doc.user_id')
                    ->where('v.user_id', Auth::id())
                    ->select(
                        'v.consultation_date as fecha',
                        'v.consultation_time as hora',
                        'v.status',
                        'v.observations',
                        'doc.first_name as doc_nombre',
                        'doc.last_name as doc_apellido'
                    )
                    ->get()
                    ->map(function ($c) {
                        $c->tipo_consulta = 'Consulta virtual';
                        return $c;
                    });

                // Orden ascendente: la cita más cercana (02) sale de primera arriba
                $misCitasBD = $presencialesBD->concat($virtualesBD)
                    ->sortBy(fn ($item) => $item->fecha . ' ' . $item->hora)
                    ->values();
            @endphp

            <h3 class="ac-subtitle">Mis próximas citas <small style="font-weight:400; color:#64748b; font-size:13px;">(haz clic en una cita para ver su detalle)</small></h3>

            @if ($misCitasBD->isEmpty())
                <p class="pn-empty">Todavía no tienes citas agendadas. Usa el formulario de arriba para agendar la primera.</p>
            @else
                <div class="pn-card-box pn-table-box">
                    <div class="pn-table-wrap">
                        <table class="pn-table">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Consulta</th>
                                    <th>Dermatólogo</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($misCitasBD as $cita)
                                    @php
                                        $estadoTxt = match (strtolower((string) $cita->status)) {
                                            'attended', 'completed' => 'Atendida',
                                            'cancelled'             => 'Cancelada',
                                            'no_show'               => 'No asistió',
                                            'confirmed'             => 'Autorizada / Confirmada',
                                            default                 => 'Pendiente',
                                        };
                                        $docNombre = trim(($cita->doc_nombre ?? '') . ' ' . ($cita->doc_apellido ?? ''));
                                        $docFinal = $docNombre !== '' ? 'Dr. ' . $docNombre : 'Dr. Juan Martínez';
                                        $horaCorta = substr((string) $cita->hora, 0, 5);
                                        $obsTexto = (string) ($cita->observations ?? 'Agendada en DermaCheck');
                                    @endphp
                                    <tr style="cursor:pointer;" title="Haz clic para ver el detalle de esta cita"
                                        onclick="abrirDetalleCitaFila({{ json_encode($cita->fecha) }}, {{ json_encode($horaCorta) }}, {{ json_encode($cita->tipo_consulta) }}, {{ json_encode($docFinal) }}, {{ json_encode($estadoTxt) }}, {{ json_encode($obsTexto) }})">
                                        <td><strong>{{ $cita->fecha }}</strong></td>
                                        <td>{{ $horaCorta }}</td>
                                        <td>{{ $cita->tipo_consulta }}</td>
                                        <td>{{ $docFinal }}</td>
                                        <td>
                                            <span style="display:inline-block;padding:4px 12px;border-radius:99px;font-size:13px;font-weight:600;
                                                {{ $estadoTxt === 'Atendida' || $estadoTxt === 'Autorizada / Confirmada' ? 'background:#dcfce7;color:#15803d;' : ($estadoTxt === 'Cancelada' ? 'background:#fee2e2;color:#b91c1c;' : 'background:#fef9c3;color:#a16207;') }}">
                                                {{ $estadoTxt }}
                                            </span>
                                            @if (str_contains($obsTexto, '[AUTORIZACIÓN PENDIENTE]'))
                                                <br><small style="color:#b45309; font-weight:600;"><i class="fa fa-user-shield"></i> Esperando autorización</small>
                                            @elseif (str_contains($obsTexto, '[AUTORIZADA POR ESPECIALISTA]'))
                                                <br><small style="color:#0284c7; font-weight:600;"><i class="fa fa-check-double"></i> Autorizada por especialista</small>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Modal detalle de cita al hacer clic en cualquier fila -->
            <div id="modalDetalleCitaFila" onclick="if(event.target===this) this.style.display='none';"
                style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; padding:24px 12px;">
                <div class="pn-card-box" style="max-width:480px; margin:60px auto; padding:24px; background:#ffffff; border-top:4px solid #0284c7;">
                    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #e2e8f0; padding-bottom:12px; margin-bottom:16px;">
                        <h3 style="margin:0; color:#0f172a;"><i class="fa fa-calendar-check" style="color:#0284c7;"></i> Información de la cita</h3>
                        <button type="button" class="pn-btn pn-btn-ghost pn-btn-sm" onclick="document.getElementById('modalDetalleCitaFila').style.display='none';">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:10px; font-size:15px; color:#334155;">
                        <div><strong>Fecha:</strong> <span id="detCitaFecha"></span></div>
                        <div><strong>Hora:</strong> <span id="detCitaHora"></span></div>
                        <div><strong>Modalidad:</strong> <span id="detCitaTipo"></span></div>
                        <div><strong>Especialista:</strong> <span id="detCitaDoc"></span></div>
                        <div><strong>Estado:</strong> <span id="detCitaEstado" style="padding:3px 10px; border-radius:99px; font-size:12px; font-weight:700; background:#e0f2fe; color:#0369a1;"></span></div>
                        <div style="background:#f8fafc; padding:10px 12px; border-radius:8px; border-left:3px solid #0284c7;">
                            <strong>Observaciones / Detalle:</strong>
                            <p id="detCitaObs" style="margin:4px 0 0; font-size:14px; color:#0f172a;"></p>
                        </div>
                    </div>
                    <div style="margin-top:18px; text-align:right;">
                        <button type="button" class="pn-btn pn-btn-sm" onclick="document.getElementById('modalDetalleCitaFila').style.display='none';">Cerrar</button>
                    </div>
                </div>
            </div>

            <script>
                function abrirDetalleCitaFila(fecha, hora, tipo, doc, estado, obs) {
                    document.getElementById("detCitaFecha").textContent = fecha;
                    document.getElementById("detCitaHora").textContent = hora;
                    document.getElementById("detCitaTipo").textContent = tipo;
                    document.getElementById("detCitaDoc").textContent = doc;
                    document.getElementById("detCitaEstado").textContent = estado;
                    document.getElementById("detCitaObs").textContent = obs || "Sin observaciones adicionales";
                    document.getElementById("modalDetalleCitaFila").style.display = "block";
                }
            </script>

                                <!-- ================= FÓRMULAS Y TRATAMIENTOS ================= -->
        <section class="pn-section" id="tab-recetas" role="tabpanel" aria-labelledby="t-recetas" hidden>
            @php
                $recetasPres = \Illuminate\Support\Facades\DB::table('prescriptions as p')
                    ->join('treatments as t', 'p.treatment_id', '=', 't.treatment_id')
                    ->join('in_person_consultations as c', 't.consultation_id', '=', 'c.consultation_id')
                    ->join('in_person_appointments as a', 'c.appointment_id', '=', 'a.appointment_id')
                    ->leftJoin('prescription_details as pd', 'p.prescription_id', '=', 'pd.prescription_id')
                    ->leftJoin('products as prod', 'pd.product_id', '=', 'prod.product_id')
                    ->where('a.user_id', Auth::id())
                    ->select(
                        'p.prescription_id',
                        'p.prescription_number',
                        'p.expiration_date',
                        'p.general_instructions',
                        't.name as tratamiento',
                        'c.physical_examination as examen_fisico',
                        'c.observations as observaciones_medicas',
                        'c.recommendations as recomendaciones',
                        'prod.name as producto',
                        'pd.dosage',
                        'pd.frequency',
                        'pd.duration',
                        'pd.quantity'
                    )
                    ->get();

                $recetasVirt = \Illuminate\Support\Facades\DB::table('prescriptions as p')
                    ->join('treatments as t', 'p.treatment_id', '=', 't.treatment_id')
                    ->join('virtual_consultations as vc', 't.virtual_consultation_id', '=', 'vc.virtual_consultation_id')
                    ->leftJoin('prescription_details as pd', 'p.prescription_id', '=', 'pd.prescription_id')
                    ->leftJoin('products as prod', 'pd.product_id', '=', 'prod.product_id')
                    ->where('vc.user_id', Auth::id())
                    ->select(
                        'p.prescription_id',
                        'p.prescription_number',
                        'p.expiration_date',
                        'p.general_instructions',
                        't.name as tratamiento',
                        \Illuminate\Support\Facades\DB::raw("'' as examen_fisico"),
                        'vc.observations as observaciones_medicas',
                        'p.general_instructions as recomendaciones',
                        'prod.name as producto',
                        'pd.dosage',
                        'pd.frequency',
                        'pd.duration',
                        'pd.quantity'
                    )
                    ->get();

                $recetasPac = $recetasPres->concat($recetasVirt)->sortByDesc('prescription_id')->values();
            @endphp

            <div class="pn-head">
                <div>
                    <h2>Fórmulas y tratamientos</h2>
                    <p>Revisa qué producto aplicar o tomar, cómo usarlo y las recomendaciones completas de tu especialista.</p>
                </div>
            </div>

            <div class="pn-card-box pn-table-box">
                @if ($recetasPac->isEmpty())
                    <p class="pn-empty">Aún no tienes fórmulas ni tratamientos emitidos.</p>
                @else
                    <div class="pn-table-wrap">
                        <table class="pn-table">
                            <thead>
                                <tr>
                                    <th>N° Fórmula</th>
                                    <th>Tratamiento y producto</th>
                                    <th>Cómo usar (Dosis y frecuencia)</th>
                                    <th>Válida hasta</th>
                                    <th>Detalle</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recetasPac as $idx => $rec)
                                    <tr>
                                        <td><strong style="color:#0284c7;">{{ $rec->prescription_number }}</strong></td>
                                        <td>
                                            <strong>{{ $rec->tratamiento }}</strong><br>
                                            <span style="color:#0f172a; font-size:13px;">
                                                {{ $rec->producto ? $rec->producto . ($rec->quantity ? ' (x' . $rec->quantity . ')' : '') : 'Tratamiento tópico / cuidados en casa' }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>{{ $rec->dosage ?: 'Aplicar según indicación' }}</strong><br>
                                            <small style="color:#475569;">{{ $rec->frequency ?: 'Ver instrucciones completas' }} {{ $rec->duration ? '• ' . $rec->duration : '' }}</small>
                                        </td>
                                        <td>{{ $rec->expiration_date }}</td>
                                        <td>
                                            <button type="button" class="pn-btn pn-btn-sm"
                                                onclick="var f = document.getElementById('formula-detalle-{{ $idx }}'); f.hidden = !f.hidden;">
                                                <i class="fa fa-file-medical"></i> Abrir fórmula
                                            </button>
                                        </td>
                                    </tr>
                                    <tr id="formula-detalle-{{ $idx }}" hidden style="background:#f8fafc;">
                                        <td colspan="5" style="padding:16px;">
                                            <div style="border:1px solid #cbd5e1; border-left:4px solid #13c5dd; border-radius:10px; background:#fff; padding:16px;">
                                                <h4 style="margin:0 0 10px; color:#0f172a;">
                                                    <i class="fa fa-prescription" style="color:#13c5dd;"></i> Fórmula Médica {{ $rec->prescription_number }}
                                                </h4>
                                                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:10px; font-size:14px;">
                                                    <div><strong>Tratamiento:</strong> {{ $rec->tratamiento }}</div>
                                                    <div><strong>Producto:</strong> {{ $rec->producto ?? 'Cuidados tópicos formulados' }} ({{ $rec->quantity ?? 1 }} und.)</div>
                                                    <div><strong>Dosis:</strong> {{ $rec->dosage ?? 'Aplicar capa fina / según indicación' }}</div>
                                                    <div><strong>Frecuencia:</strong> {{ $rec->frequency ?? 'Cada 12 horas' }}</div>
                                                    <div><strong>Duración:</strong> {{ $rec->duration ?? 'Según evolución clínica' }}</div>
                                                    <div><strong>Vencimiento:</strong> {{ $rec->expiration_date }}</div>
                                                </div>
                                                @if (!empty($rec->examen_fisico))
                                                    <div style="margin-top:10px; font-size:14px;">
                                                        <strong>Examen físico:</strong> {{ $rec->examen_fisico }}
                                                    </div>
                                                @endif
                                                @if (!empty($rec->observaciones_medicas))
                                                    <div style="margin-top:8px; font-size:14px;">
                                                        <strong>Diagnóstico y observaciones:</strong> {{ $rec->observaciones_medicas }}
                                                    </div>
                                                @endif
                                                <div style="margin-top:10px; padding-top:10px; border-top:1px solid #e2e8f0; font-size:14px;">
                                                    <strong>Indicaciones y recomendaciones de uso:</strong>
                                                    <p style="margin:4px 0 0; color:#334155;">{{ $rec->recomendaciones ?: $rec->general_instructions }}</p>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>


    </main>

    <div class="pn-toasts" id="toasts" aria-live="polite"></div>

              <script>
        sessionStorage.setItem("dermacheck_sesion", JSON.stringify({
            id: {{ Auth::user()->user_id }},
            nombre: "{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}",
            correo: "{{ Auth::user()->email }}",
            rol: "paciente"
        }));
    </script>
    <script src="js/datos-respaldo.js"></script>
    <script src="js/auth.js"></script>
        <script src="js/cuenta.js"></script>
    

    @php
        $ocupadasPresencial = \Illuminate\Support\Facades\DB::table('in_person_appointments')
            ->where('status', '!=', 'cancelled')
            ->get(['dermatologist_id', 'appointment_date as fecha', 'appointment_time as hora']);

        $ocupadasVirtual = \Illuminate\Support\Facades\DB::table('virtual_consultations')
            ->where('status', '!=', 'cancelled')
            ->get(['dermatologist_id', 'consultation_date as fecha', 'consultation_time as hora']);

        $citasOcupadas = $ocupadasPresencial->concat($ocupadasVirtual)->map(function ($c) {
            return [
                'derm'  => (string) $c->dermatologist_id,
                'fecha' => (string) $c->fecha,
                'hora'  => substr((string) $c->hora, 0, 5),
            ];
        })->values();

        $disponibilidadBD = \Illuminate\Support\Facades\DB::table('dermatologist_availability')
            ->where('status', 1)
            ->whereNotNull('available_date')
            ->get()
            ->map(function ($d) {
                return [
                    'derm'       => (string) $d->dermatologist_id,
                    'fecha'      => (string) $d->available_date,
                    'start_time' => substr((string) $d->start_time, 0, 5),
                    'end_time'   => substr((string) $d->end_time, 0, 5),
                    'modality'   => (string) $d->modality,
                ];
            })->values();
    @endphp

    <script>
        document.addEventListener("DOMContentLoaded", function () {
          var abrirClinico = window.location.hash === "#clinico" || {{ session('clinico_ok') ? 'true' : 'false' }};
var abrirCitas = window.location.hash === "#citas" || {{ session('cita_ok') ? 'true' : 'false' }};
var tabDestino = abrirClinico ? "clinico" : (abrirCitas ? "citas" : "resumen");

            var btnTab = document.querySelector('[data-tab="' + tabDestino + '"]');
            if (btnTab) btnTab.click();

            var secTab = document.getElementById("tab-" + tabDestino);
            if (secTab) secTab.removeAttribute("hidden");

            var citasOcupadas = @json($citasOcupadas);
            var disponibilidadBD = @json($disponibilidadBD);
            var nombresDias = ["Dom", "Lun", "Mar", "Mié", "Jue", "Vie", "Sáb"];
            var nombresMeses = ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"];

            var selDerm = document.getElementById("agDerm");
            var inpInicio = document.getElementById("agFechaInicio");
            var inpFin = document.getElementById("agFechaFin");
            var inpFechaFinal = document.getElementById("agFecha");
            var inpHoraFinal = document.getElementById("agHora");
            var btnAgendar = document.getElementById("btnAgendar");
            var msgSinCitas = document.getElementById("msgSinCitasRango");
            var msgLimiteMes = document.getElementById("msgLimiteMensual");
                       @php
                $mesesConCitaArr = $misCitasBD->where('status', '!=', 'cancelled')
                    ->map(function ($c) { return substr((string) $c->fecha, 0, 7); })
                    ->unique()
                    ->values();
            @endphp
            var mesesConCita = @json($mesesConCitaArr);

            var boxCalendario = document.getElementById("contenedorCalendarioCitas");
            var theadCalendario = document.getElementById("cabeceraCalendarioCitas");
            var tbodyCalendario = document.getElementById("cuerpoCalendarioCitas");
            var resumenSel = document.getElementById("resumenSeleccionCita");

            function generarHorasEntre(inicio, fin) {
                var lista = [];
                var pIni = String(inicio).split(":");
                var pFin = String(fin).split(":");
                var hIni = parseInt(pIni, 10);
                var hFin = parseInt(pFin, 10);
                for (var h = hIni; h < hFin; h++) {
                    lista.push(String(h).padStart(2, "0") + ":00");
                }
                return lista;
            }

            function limpiarSeleccion() {
                if (inpFechaFinal) inpFechaFinal.value = "";
                if (inpHoraFinal) inpHoraFinal.value = "";
                if (btnAgendar) btnAgendar.disabled = true;
                if (resumenSel) {
                    resumenSel.style.display = "none";
                    resumenSel.textContent = "";
                }
            }

            function renderizarCalendarioRango() {
                limpiarSeleccion();
                if (msgSinCitas) msgSinCitas.style.display = "none";
                if (boxCalendario) boxCalendario.style.display = "none";
                if (theadCalendario) theadCalendario.innerHTML = "";
                if (tbodyCalendario) tbodyCalendario.innerHTML = "";

                if (!selDerm || !selDerm.value || !inpInicio || !inpInicio.value || !inpFin || !inpFin.value) {
                    return;
                }

                var fInicio = new Date(inpInicio.value + "T00:00:00");
                var fFin = new Date(inpFin.value + "T00:00:00");
                var hoy = new Date();
                hoy.setHours(0, 0, 0, 0);

                if (fFin < fInicio) {
                    if (msgSinCitas) msgSinCitas.style.display = "block";
                    return;
                }

                var diasDisponibles = [];
                var cursor = new Date(fInicio);
                var iteraciones = 0;

                while (cursor <= fFin && iteraciones < 45) {
                    var yyyy = cursor.getFullYear();
                    var mm = String(cursor.getMonth() + 1).padStart(2, "0");
                    var dd = String(cursor.getDate()).padStart(2, "0");
                    var fechaISO = yyyy + "-" + mm + "-" + dd;

                    var configFecha = disponibilidadBD.find(function (d) {
                        return d.derm === String(selDerm.value) && d.fecha === fechaISO;
                    });

                    if (configFecha && cursor >= hoy) {
                        var etiqueta = nombresDias[cursor.getDay()] + " " + dd + " " + nombresMeses[cursor.getMonth()];
                        var horasPosibles = generarHorasEntre(configFecha.start_time, configFecha.end_time);

                        var horasLibres = horasPosibles.filter(function (h) {
                            return !citasOcupadas.some(function (oc) {
                                return oc.derm === String(selDerm.value) && oc.fecha === fechaISO && oc.hora === h;
                            });
                        });

                        if (horasLibres.length > 0) {
                            diasDisponibles.push({
                                fechaISO: fechaISO,
                                etiqueta: etiqueta,
                                horas: horasLibres
                            });
                        }
                    }

                    cursor.setDate(cursor.getDate() + 1);
                    iteraciones++;
                }

                if (diasDisponibles.length === 0) {
                    if (msgSinCitas) msgSinCitas.style.display = "block";
                    return;
                }

                var headerHtml = "<tr>" + diasDisponibles.map(function (d) {
                    return '<th style="min-width:135px; background:#dcfce7; border-right:1px solid #86efac; text-align:center;">' +
                        '<div style="font-size:14px; color:#15803d; font-weight:700;">' + d.etiqueta + '</div>' +
                        '<div style="font-size:11px; color:#166534; font-weight:500;">' + d.fechaISO + '</div>' +
                        '</th>';
                }).join("") + "</tr>";
                theadCalendario.innerHTML = headerHtml;

                var celdasHtml = "<tr>" + diasDisponibles.map(function (d) {
                    var botones = d.horas.map(function (h) {
                        return '<button type="button" class="btn-slot-hora" data-fecha="' + d.fechaISO + '" data-etiqueta="' + d.etiqueta + '" data-hora="' + h + '" ' +
                            'style="display:block; width:100%; margin-bottom:6px; padding:7px 10px; border-radius:8px; border:1px solid #16a34a; background:#dcfce7; color:#15803d; font-weight:700; cursor:pointer;">' +
                            h + '</button>';
                    }).join("");

                    return '<td style="vertical-align:top; padding:10px; background:#f0fdf4; border-right:1px solid #bbf7d0;">' + botones + '</td>';
                }).join("") + "</tr>";
                tbodyCalendario.innerHTML = celdasHtml;

                boxCalendario.style.display = "block";

                tbodyCalendario.querySelectorAll(".btn-slot-hora").forEach(function (btn) {
                    btn.addEventListener("click", function () {
                        tbodyCalendario.querySelectorAll(".btn-slot-hora").forEach(function (b) {
                            b.style.background = "#dcfce7";
                            b.style.color = "#15803d";
                        });
                        btn.style.background = "#16a34a";
                        btn.style.color = "#ffffff";

                        inpFechaFinal.value = btn.dataset.fecha;
                        inpHoraFinal.value = btn.dataset.hora;
                        btnAgendar.disabled = false;

                        resumenSel.innerHTML = '<i class="fa fa-check-circle"></i> Cita elegida: <strong>' + btn.dataset.etiqueta + ' (' + btn.dataset.fecha + ')</strong> a las <strong>' + btn.dataset.hora + '</strong>';
                        resumenSel.style.display = "block";
                    });
                });
            }

                                   var boxAccionCita = document.getElementById("boxAccionCita");
            var btnBuscarDisp = document.getElementById("btnBuscarDisponibilidad");
            var formCitaRango = document.getElementById("formCitaRango");

            function actualizarEstadoFechas() {
                                if (msgLimiteMes) msgLimiteMes.style.display = "none";
                if (inpInicio && inpInicio.value) {
                    var mesElegido = inpInicio.value.substring(0, 7);
                    if (mesesConCita.indexOf(mesElegido) !== -1) {
                        if (msgLimiteMes) msgLimiteMes.style.display = "block";
                        if (boxAccionCita) boxAccionCita.style.display = "none";
                        return;
                    }
                }

                limpiarSeleccion();
                if (msgSinCitas) msgSinCitas.style.display = "none";
                if (boxCalendario) boxCalendario.style.display = "none";

                var tieneDatos = selDerm && selDerm.value && inpInicio && inpInicio.value && inpFin && inpFin.value;
                if (boxAccionCita) {
                    boxAccionCita.style.display = tieneDatos ? "block" : "none";
                }
                if (btnBuscarDisp) {
                    btnBuscarDisp.classList.add("pn-btn-ghost");
                    btnBuscarDisp.innerHTML = '<i class="fa fa-search" aria-hidden="true"></i> Buscar citas disponibles';
                }
            }

            if (selDerm && inpInicio && inpFin) {
                selDerm.addEventListener("change", actualizarEstadoFechas);

                inpInicio.addEventListener("change", function () {
                    if (inpInicio.value) {
                        inpFin.min = inpInicio.value;
                        if (!inpFin.value || inpFin.value < inpInicio.value) {
                            inpFin.value = inpInicio.value;
                        }
                    }
                    actualizarEstadoFechas();
                });

                inpFin.addEventListener("change", actualizarEstadoFechas);
            }

            if (btnBuscarDisp) {
                btnBuscarDisp.addEventListener("click", function (e) {
                    e.preventDefault();

                    if (boxCalendario && boxCalendario.style.display === "block") {
                        if (!inpFechaFinal.value || !inpHoraFinal.value) {
                            alert("Haz clic primero en una de las horas verdes disponibles.");
                            return;
                        }
                        formCitaRango.submit();
                        return;
                    }

                    renderizarCalendarioRango();
                    if (boxCalendario && boxCalendario.style.display === "block") {
                        btnBuscarDisp.classList.remove("pn-btn-ghost");
                        btnBuscarDisp.innerHTML = '<i class="fa fa-calendar-check" aria-hidden="true"></i> Agendar cita';
                    }
                });
            }
        });
    </script>

    </script>

         <script>
        document.addEventListener("DOMContentLoaded", function () {
            var tabs = document.querySelectorAll(".pn-tab");
            var sections = document.querySelectorAll(".pn-section");

            function abrirPestanaCuenta(nombre) {
                var target = document.getElementById("tab-" + nombre);
                if (!target) return;

                tabs.forEach(function (t) {
                    var activa = t.getAttribute("data-tab") === nombre;
                    t.classList.toggle("is-active", activa);
                    t.setAttribute("aria-selected", activa ? "true" : "false");
                });
                sections.forEach(function (s) {
                    s.hidden = (s.id !== "tab-" + nombre);
                });
            }

            tabs.forEach(function (t) {
                t.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    var nombre = t.getAttribute("data-tab");
                    history.replaceState(null, "", "#" + nombre);
                    abrirPestanaCuenta(nombre);
                }, true);
            });

            var hashActual = window.location.hash.replace("#", "");
            if (hashActual && document.getElementById("tab-" + hashActual)) {
                abrirPestanaCuenta(hashActual);
            }
        });
                    var hashActual = window.location.hash.replace("#", "");
            if (hashActual === "seguimiento-pedido" || window.location.search.indexOf("pedido=") !== -1) {
                abrirPestanaCuenta("productos");
                var boxSeg = document.getElementById("seguimiento-pedido");
                if (boxSeg) boxSeg.scrollIntoView({ behavior: "smooth" });
            } else if (hashActual && document.getElementById("tab-" + hashActual)) {
                abrirPestanaCuenta(hashActual);
            }

    </script>
           <script>
        window.addEventListener("load", function () {
            var tabs = document.querySelectorAll(".pn-tab");
            var sections = document.querySelectorAll(".pn-section");
                        document.querySelectorAll("[data-goto]").forEach(function (btn) {
                btn.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    var destino = btn.getAttribute("data-goto");
                    history.replaceState(null, "", "#" + destino);
                    abrirPestana(destino);
                    window.scrollTo({ top: 0, behavior: "smooth" });
                }, true);
            });


            function abrirPestana(nombre) {
                var target = document.getElementById("tab-" + nombre);
                if (!target) return;

                tabs.forEach(function (t) {
                    var activa = t.getAttribute("data-tab") === nombre;
                    t.classList.toggle("is-active", activa);
                    t.setAttribute("aria-selected", activa ? "true" : "false");
                });
                sections.forEach(function (s) {
                    s.hidden = (s.id !== "tab-" + nombre);
                });
            }

            tabs.forEach(function (t) {
                t.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    var nombre = t.getAttribute("data-tab");
                    history.replaceState(null, "", "#" + nombre);
                    abrirPestana(nombre);
                }, true);
            });

            var irACitas = {{ session('cita_ok') ? 'true' : 'false' }} || window.location.hash === "#citas";
            var irAClinico = {{ session('clinico_ok') ? 'true' : 'false' }} || window.location.hash === "#clinico";
            var irAProductos = {{ session('compra_ok') ? 'true' : 'false' }} || window.location.hash === "#productos";
            var hashActual = window.location.hash.replace("#", "");

            if (irACitas) {
                abrirPestana("citas");
            } else if (irAClinico) {
                abrirPestana("clinico");
            } else if (irAProductos) {
                abrirPestana("productos");
            } else if (hashActual && document.getElementById("tab-" + hashActual)) {
                abrirPestana(hashActual);
            }
        });
    </script>
    <script>
        window.addEventListener("load", function () {
            var tabs = document.querySelectorAll(".pn-tab");
            var sections = document.querySelectorAll(".pn-section");

            function abrirPestana(nombre) {
                var target = document.getElementById("tab-" + nombre);
                if (!target) return;

                tabs.forEach(function (t) {
                    var activa = t.getAttribute("data-tab") === nombre;
                    t.classList.toggle("is-active", activa);
                    t.setAttribute("aria-selected", activa ? "true" : "false");
                });
                sections.forEach(function (s) {
                    s.hidden = (s.id !== "tab-" + nombre);
                });

                if (nombre === "historial") {
                    setTimeout(verificarHistorialVacio, 80);
                }
            }

            function verificarHistorialVacio() {
                var lista = document.getElementById("listaAnalisis");
                var vacio = document.getElementById("vacioAnalisis");
                if (lista && vacio) {
                    var tieneItems = lista.children.length > 0;
                    vacio.style.display = tieneItems ? "none" : "block";
                    vacio.hidden = tieneItems;
                }
            }

            tabs.forEach(function (t) {
                t.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    var nombre = t.getAttribute("data-tab");
                    history.replaceState(null, "", "#" + nombre);
                    abrirPestana(nombre);
                }, true);
            });

            document.querySelectorAll("[data-goto], [data-go]").forEach(function (btn) {
                btn.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    var destino = btn.getAttribute("data-goto") || btn.getAttribute("data-go");
                    history.replaceState(null, "", "#" + destino);
                    abrirPestana(destino);
                    window.scrollTo({ top: 0, behavior: "smooth" });
                }, true);
            });

            var modalCarrito = document.getElementById("modalCarritoMySQL");
            var btnCartTop = document.getElementById("btnCartTop");
            var btnCerrarModal = document.getElementById("btnCerrarModalCarrito");

            if (btnCartTop && modalCarrito) {
                btnCartTop.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    modalCarrito.style.display = "block";
                }, true);
            }
            if (btnCerrarModal && modalCarrito) {
                btnCerrarModal.addEventListener("click", function () {
                    modalCarrito.style.display = "none";
                });
                modalCarrito.addEventListener("click", function (e) {
                    if (e.target === modalCarrito) modalCarrito.style.display = "none";
                });
            }

            var filtroAn = document.getElementById("filtroAnalisis");
            if (filtroAn) {
                filtroAn.addEventListener("change", function () {
                    setTimeout(verificarHistorialVacio, 80);
                });
            }

            var irACitas = {{ session('cita_ok') ? 'true' : 'false' }} || window.location.hash === "#citas";
            var irAClinico = {{ session('clinico_ok') ? 'true' : 'false' }} || window.location.hash === "#clinico";
            var irAProductos = {{ session('compra_ok') ? 'true' : 'false' }} || window.location.hash === "#productos";
            var hashActual = window.location.hash.replace("#", "");

            if (irACitas) {
                abrirPestana("citas");
            } else if (irAClinico) {
                abrirPestana("clinico");
            } else if (irAProductos) {
                abrirPestana("productos");
            } else if (hashActual && document.getElementById("tab-" + hashActual)) {
                abrirPestana(hashActual);
            }

            verificarHistorialVacio();
        });
    </script>
</body>
</html>

