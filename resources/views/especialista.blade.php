<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="Panel del especialista DermaCheck: agenda, pacientes y disponibilidad" />
    <meta name="author" content="DermaCheck" />

    <title>DermaCheck - Especialista</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Fuentes e íconos -->
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
   





    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/panel.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('css/especialista.css') }}" rel="stylesheet">
</head>

<body>

@php
    $usuario = Auth::user();
    $nombreBase = trim($usuario->first_name . ' ' . $usuario->last_name);
    $nombreDoc = str_starts_with(strtolower($nombreBase), 'dr.') ? $nombreBase : 'Dr. ' . $nombreBase;

    $miDermId = \Illuminate\Support\Facades\DB::table('dermatologists')->where('user_id', Auth::id())->value('dermatologist_id') ?? 1;

    $filtraPres = \Illuminate\Support\Facades\Schema::hasColumn('in_person_appointments', 'dermatologist_id');
    $filtraVirt = \Illuminate\Support\Facades\Schema::hasColumn('virtual_consultations', 'dermatologist_id');
    $hayRequiere = \Illuminate\Support\Facades\Schema::hasColumn('virtual_consultations', 'requires_in_person');

    $estadoDeCita = function ($status) {
        return match (strtolower((string) $status)) {
            'attended', 'completed' => 'Atendida',
            'cancelled', 'canceled' => 'Cancelada',
            default => 'Pendiente',
        };
    };

    $citasPresenciales = \Illuminate\Support\Facades\DB::table('in_person_appointments as a')
        ->leftJoin('users as pac', 'a.user_id', '=', 'pac.user_id')
        ->when($filtraPres, function ($q) use ($miDermId) {
            return $q->where('a.dermatologist_id', $miDermId);
        })
        ->select(
            'a.appointment_id as id',
            'a.user_id',
            'a.appointment_date as fecha',
            'a.appointment_time as hora',
            'a.status',
            'a.observations',
            'pac.first_name',
            'pac.last_name',
            'pac.email'
        )
        ->get()
        ->map(function ($c) use ($estadoDeCita) {
            return [
                'origen' => 'presencial',
                'idNum' => (int) $c->id,
                'pacienteId' => (int) $c->user_id,
                'numero' => 'P-' . str_pad((string) $c->user_id, 4, '0', STR_PAD_LEFT),
                'nombre' => trim(($c->first_name ?? '') . ' ' . ($c->last_name ?? '')) ?: 'Paciente #' . $c->user_id,
                'correo' => $c->email ?? '',
                'fecha' => substr((string) $c->fecha, 0, 10),
                'hora' => substr((string) $c->hora, 0, 5),
                'estado' => $estadoDeCita($c->status),
                'observaciones' => $c->observations ?? '',
                'requierePresencial' => false,
            ];
        });

    $citasVirtuales = \Illuminate\Support\Facades\DB::table('virtual_consultations as v')
        ->leftJoin('users as pac', 'v.user_id', '=', 'pac.user_id')
        ->when($filtraVirt, function ($q) use ($miDermId) {
            return $q->where('v.dermatologist_id', $miDermId);
        })
        ->select(
            'v.virtual_consultation_id as id',
            'v.user_id',
            'v.consultation_date as fecha',
            'v.consultation_time as hora',
            'v.status',
            'v.observations',
            'pac.first_name',
            'pac.last_name',
            'pac.email'
        )
        ->when($hayRequiere, function ($q) {
            return $q->addSelect('v.requires_in_person');
        })
        ->get()
        ->map(function ($c) use ($estadoDeCita, $hayRequiere) {
            return [
                'origen' => 'virtual',
                'idNum' => (int) $c->id,
                'pacienteId' => (int) $c->user_id,
                'numero' => 'P-' . str_pad((string) $c->user_id, 4, '0', STR_PAD_LEFT),
                'nombre' => trim(($c->first_name ?? '') . ' ' . ($c->last_name ?? '')) ?: 'Paciente #' . $c->user_id,
                'correo' => $c->email ?? '',
                'fecha' => substr((string) $c->fecha, 0, 10),
                'hora' => substr((string) $c->hora, 0, 5),
                'estado' => $estadoDeCita($c->status),
                'observaciones' => $c->observations ?? '',
                'requierePresencial' => $hayRequiere ? (bool) ($c->requires_in_person ?? false) : false,
            ];
        });

    $citasEsp = $citasPresenciales->concat($citasVirtuales)->values();

    $historias = [];
    try {
        $idsPacientes = $citasEsp->pluck('pacienteId')->unique()->values()->all();

        if (count($idsPacientes) > 0 && \Illuminate\Support\Facades\Schema::hasTable('patient_medical_history')) {
            $filasHistoria = \Illuminate\Support\Facades\DB::table('patient_medical_history')
                ->whereIn('user_id', $idsPacientes)
                ->get();

            foreach ($filasHistoria as $h) {
                $historias[$h->user_id] = [
                    'tipoPiel' => data_get($h, 'skin_type'),
                    'fototipo' => data_get($h, 'phototype'),
                    'alergias' => data_get($h, 'allergies'),
                    'medicamentos' => data_get($h, 'current_medications'),
                    'enfermedades' => data_get($h, 'previous_diseases'),
                    'familiares' => data_get($h, 'family_history'),
                ];
            }
        }
    } catch (\Throwable $e) {
        $historias = [];
    }
@endphp

    <header class="pn-top">
        <a class="pn-brand" href="{{ url('/') }}">
            <img src="{{ asset('img/dermacheck-icon.png') }}" alt="" />
            <span>DermaCheck</span>
            <small>Especialista</small>
        </a>

        <div class="pn-top-actions">
            <span class="pn-user">{{ $nombreDoc }}</span>
            <a class="pn-logout" href="{{ url('/logout') }}"><i class="fa fa-sign-out-alt" aria-hidden="true"></i> Cerrar sesión</a>
        </div>
    </header>

    <nav class="pn-tabs" role="tablist" aria-label="Secciones del especialista">
        <button type="button" role="tab" class="pn-tab" data-tab="dashboard" id="t-dashboard" aria-controls="tab-dashboard">
            <i class="fa fa-chart-pie" aria-hidden="true"></i> Dashboard
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="agenda" id="t-agenda" aria-controls="tab-agenda">
            <i class="fa fa-calendar-alt" aria-hidden="true"></i> Mi agenda
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="pacientes" id="t-pacientes" aria-controls="tab-pacientes">
            <i class="fa fa-users" aria-hidden="true"></i> Mis pacientes
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="disponibilidad" id="t-disponibilidad" aria-controls="tab-disponibilidad">
            <i class="fa fa-clock" aria-hidden="true"></i> Mi disponibilidad
        </button>
    </nav>

    <main class="pn-main">
        <!-- ================= DASHBOARD ================= -->
        <section class="pn-section" id="tab-dashboard" role="tabpanel" aria-labelledby="t-dashboard" hidden>
            <div class="pn-head">
                <div>
                    @php
                        $sinTitulo = trim(preg_replace('/^(Dr\.|Dra\.)\s*/i', '', $nombreDoc));
                        $primerNombre = strtok($sinTitulo, ' ') ?: $sinTitulo;
                    @endphp
                    <h2>Hola, {{ $primerNombre }}</h2>
                    <p>Tu resumen de citas y pacientes.</p>
                </div>
            </div>
            <p class="db-fecha" id="dbFecha"></p>

            <div class="db-kpis">
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-calendar-day" aria-hidden="true"></i></span>
                    <div><strong id="kHoy">0</strong><span>Citas para hoy</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-calendar-week" aria-hidden="true"></i></span>
                    <div><strong id="kSemana">0</strong><span>Citas en los próximos 7 días</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-hourglass-half" aria-hidden="true"></i></span>
                    <div><strong id="kPendientes">0</strong><span>Pendientes por atender</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-user-check" aria-hidden="true"></i></span>
                    <div><strong id="kAtendidos">0</strong><span>Pacientes atendidos</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-percent" aria-hidden="true"></i></span>
                    <div><strong id="kAsistencia">—</strong><span>Asistencia (atendidas vs. canceladas)</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></span>
                    <div><strong id="kAlertas">0</strong><span>Requieren atención presencial</span></div>
                </article>
            </div>

            <div class="db-grid is-2">
                <div class="pn-card-box db-card">
                    <h3>Mis citas por estado</h3>
                    <div id="gEstado"></div>
                </div>
                <div class="pn-card-box db-card">
                    <h3>Carga de los próximos 7 días</h3>
                    <div id="gSemana"></div>
                </div>
            </div>

            <div class="db-grid is-2">
                <div class="pn-card-box db-card">
                    <h3>Tipo de consulta</h3>
                    <div id="gTipo"></div>
                </div>
                <div class="pn-card-box db-card">
                    <h3>Pacientes con más citas</h3>
                    <div id="gFrecuentes"></div>
                </div>
            </div>

            <div class="db-grid is-2">
                <div class="pn-card-box db-card">
                    <h3>Agenda de hoy</h3>
                    <div id="listaHoy"></div>
                </div>
                <div class="pn-card-box db-card">
                    <h3>Consultas virtuales que requieren atención presencial</h3>
                    <div id="listaPresencial"></div>
                </div>
            </div>
        </section>
        <!-- ================= MI AGENDA ================= -->
        <section class="pn-section" id="tab-agenda" role="tabpanel" aria-labelledby="t-agenda" hidden>
            <div class="pn-head">
                <div>
                    <h2>Mi agenda</h2>
                    <p>Citas agendadas contigo. Atiéndelas, deja indicaciones y emite fórmulas médicas.</p>
                </div>
                <select class="pn-input pn-select-sm" id="filtroAgenda" aria-label="Filtrar citas">
                    <option value="pendientes">Pendientes</option>
                    <option value="hoy">Hoy</option>
                    <option value="historial">Historial (atendidas y canceladas)</option>
                    <option value="todas">Todas</option>
                </select>
            </div>

            @if (session('consulta_ok'))
                <div class="alert alert-success" style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: #dcfce7; color: #15803d; font-weight: 600;">
                    <i class="fa fa-check-circle"></i> {{ session('consulta_ok') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: #fee2e2; color: #b91c1c; font-weight: 600;">
                    <i class="fa fa-exclamation-triangle"></i> {{ $errors->first() }}
                </div>
            @endif

            @php
                $pendPres = \Illuminate\Support\Facades\DB::table('in_person_appointments as a')
                    ->join('users as u', 'a.user_id', '=', 'u.user_id')
                    ->where('a.dermatologist_id', $miDermId)
                    ->whereIn('a.status', ['scheduled', 'pending'])
                    ->select('a.appointment_id as id', 'a.appointment_date as fecha', 'a.appointment_time as hora', 'u.first_name', 'u.last_name', \Illuminate\Support\Facades\DB::raw("'P' as tipo"));

                $pendVirt = \Illuminate\Support\Facades\DB::table('virtual_consultations as v')
                    ->join('users as u', 'v.user_id', '=', 'u.user_id')
                    ->where('v.dermatologist_id', $miDermId)
                    ->whereIn('v.status', ['scheduled', 'pending'])
                    ->select('v.virtual_consultation_id as id', 'v.consultation_date as fecha', 'v.consultation_time as hora', 'u.first_name', 'u.last_name', \Illuminate\Support\Facades\DB::raw("'V' as tipo"));

                $citasPendientesBD = $pendPres->unionAll($pendVirt)->orderBy('fecha')->orderBy('hora')->get();

                $productosRecetaBD = \Illuminate\Support\Facades\DB::table('products')
                    ->where('status', 1)
                    ->orderBy('name')
                    ->select('product_id', 'name')
                    ->get();
            @endphp

            <form method="POST" action="{{ url('/api/atender-consulta') }}" class="pn-card-box pn-form" style="margin-bottom: 20px;">
                @csrf
                <h3>Registrar consulta médica y receta</h3>
                            

                <p class="ac-agendar-sub">Selecciona una cita pendiente para guardar la valoración clínica, el tratamiento y emitir la fórmula médica.</p>

                <div class="ac-form-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:12px;">
                    <div>
                        <label class="pn-label" for="consCitaRef">Cita pendiente (Presencial o Virtual)</label>
                        <select class="pn-input" id="consCitaRef" name="cita_ref" required>
                            <option value="" selected disabled>Selecciona paciente y fecha</option>
                            @foreach ($citasPendientesBD as $cp)
                                <option value="{{ $cp->tipo }}-{{ $cp->id }}">
                                    {{ trim($cp->first_name . ' ' . $cp->last_name) }} — {{ $cp->fecha }} ({{ substr($cp->hora, 0, 5) }}) [{{ $cp->tipo === 'V' ? 'Virtual' : 'Presencial' }}]
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="pn-label" for="consExam">Examen físico</label>
                        <input type="text" class="pn-input" id="consExam" name="physical_examination"
                            placeholder="Ej. Lesión eritematosa localizada en mejilla...">
                    </div>
                </div>

                <div class="ac-form-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:12px; margin-top:12px;">
                    <div>
                        <label class="pn-label" for="consObs">Observaciones médicas *</label>
                        <textarea class="pn-input pn-textarea" id="consObs" name="observations" rows="2" required
                            placeholder="Diagnóstico clínico y hallazgos..."></textarea>
                    </div>
                    <div>
                        <label class="pn-label" for="consRec">Recomendaciones generales</label>
                        <textarea class="pn-input pn-textarea" id="consRec" name="recommendations" rows="2"
                            placeholder="Evitar exposición solar directa, usar protector FPS 50+..."></textarea>
                    </div>
                </div>

                <h4 style="margin:16px 0 8px; font-size:1rem; color:#0f172a;">Tratamiento y receta médica (Opcional)</h4>
                <div class="ac-form-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:12px;">
                    <div>
                        <label class="pn-label" for="tratNombre">Nombre del tratamiento</label>
                        <input type="text" class="pn-input" id="tratNombre" name="treatment_name"
                            placeholder="Ej. Terapia tópica hidratante">
                    </div>
                    <div>
                        <label class="pn-label" for="tratDias">Duración (días)</label>
                        <input type="number" class="pn-input" id="tratDias" name="treatment_days" value="15" min="1" max="365">
                    </div>
                    <div>
                        <label class="pn-label" for="recProd">Producto recetado</label>
                        <select class="pn-input" id="recProd" name="product_id">
                            <option value="">Sin producto</option>
                            @foreach ($productosRecetaBD as $pr)
                                <option value="{{ $pr->product_id }}">{{ $pr->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="pn-label" for="recDosis">Dosis</label>
                        <input type="text" class="pn-input" id="recDosis" name="dosage" placeholder="Ej. 2 gotas / capa fina">
                    </div>
                    <div>
                        <label class="pn-label" for="recFreq">Frecuencia</label>
                        <input type="text" class="pn-input" id="recFreq" name="frequency" placeholder="Ej. Cada 12 horas">
                    </div>
                    <div>
                        <label class="pn-label" for="recCant">Cantidad</label>
                        <input type="number" class="pn-input" id="recCant" name="quantity" value="1" min="1" max="50">
                    </div>
                </div>

                <div class="pn-form-actions" style="margin-top:14px;">
                    <button type="submit" class="pn-btn">
                        <i class="fa fa-notes-medical"></i> Guardar consulta y emitir receta
                    </button>
                </div>
            </form>
            @php
                $consultasVirtEsp = \Illuminate\Support\Facades\DB::table('virtual_consultations as v')
                    ->join('users as u', 'v.user_id', '=', 'u.user_id')
                    ->where('v.dermatologist_id', $miDermId)
                    ->orderByDesc('v.consultation_date')
                    ->select('v.virtual_consultation_id', 'v.consultation_date', 'v.consultation_time', 'u.first_name', 'u.last_name')
                    ->get();

                $ordenesPendientesEsp = \Illuminate\Support\Facades\DB::table('exam_orders as eo')
                    ->join('medical_exams as me', 'eo.exam_id', '=', 'me.exam_id')
                    ->join('virtual_consultations as vc', 'eo.virtual_consultation_id', '=', 'vc.virtual_consultation_id')
                    ->join('users as u', 'vc.user_id', '=', 'u.user_id')
                    ->where('vc.dermatologist_id', $miDermId)
                    ->orderByDesc('eo.exam_order_id')
                    ->select('eo.exam_order_id', 'eo.status', 'me.name as examen', 'u.first_name', 'u.last_name', 'vc.consultation_date')
                    ->get();
            @endphp

            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap:20px; margin-bottom:22px; align-items:start;">
                <form method="POST" action="{{ url('/api/examenes/ordenar') }}" class="pn-card-box" style="margin:0; padding:22px;">
                    @csrf
                    <h3 style="margin-top:0;">Ordenar examen médico</h3>
                    <p class="ac-agendar-sub">Solicita biopsias, laboratorios o estudios de imagen asociados a una consulta.</p>

                    <div style="margin-bottom:12px;">
                        <label class="pn-label" for="exConsultId">Consulta del paciente</label>
                        <select class="pn-input" id="exConsultId" name="virtual_consultation_id" required>
                            <option value="" selected disabled>Selecciona paciente y consulta</option>
                            @foreach ($consultasVirtEsp as $cv)
                                <option value="{{ $cv->virtual_consultation_id }}">
                                    {{ trim($cv->first_name . ' ' . $cv->last_name) }} — {{ $cv->consultation_date }} ({{ substr($cv->consultation_time, 0, 5) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display:grid; grid-template-columns: 2fr 1fr; gap:12px; margin-bottom:12px;">
                        <div>
                            <label class="pn-label" for="exNombre">Nombre del examen</label>
                            <input type="text" class="pn-input" id="exNombre" name="exam_name" required
                                placeholder="Ej. Biopsia de piel / Perfil hormonal">
                        </div>
                        <div>
                            <label class="pn-label" for="exTipo">Tipo</label>
                            <select class="pn-input" id="exTipo" name="exam_type" required>
                                <option value="laboratory">Laboratorio</option>
                                <option value="biopsy">Biopsia</option>
                                <option value="imaging">Imagen</option>
                                <option value="other">Otro</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-bottom:14px;">
                        <label class="pn-label" for="exInst">Indicaciones para el examen</label>
                        <textarea class="pn-input pn-textarea" id="exInst" name="instructions" rows="2"
                            placeholder="Ej. Acudir en ayunas de 8 horas, no aplicar cremas el día del examen..."></textarea>
                    </div>

                    <button type="submit" class="pn-btn">
                        <i class="fa fa-microscope"></i> Emitir orden de examen
                    </button>
                </form>

                <form method="POST" action="{{ url('/api/examenes/resultado') }}" class="pn-card-box" style="margin:0; padding:22px;">
                    @csrf
                    <h3 style="margin-top:0;">Registrar resultados de examen</h3>
                    <p class="ac-agendar-sub">Carga el informe clínico del examen para que el paciente pueda revisarlo.</p>

                    <div style="margin-bottom:12px;">
                        <label class="pn-label" for="resOrderId">Orden de examen</label>
                        <select class="pn-input" id="resOrderId" name="exam_order_id" required>
                            <option value="" selected disabled>Selecciona orden de examen</option>
                            @foreach ($ordenesPendientesEsp as $ord)
                                <option value="{{ $ord->exam_order_id }}">
                                    #{{ $ord->exam_order_id }} — {{ $ord->examen }} ({{ trim($ord->first_name . ' ' . $ord->last_name) }}) [{{ $ord->status === 'completed' ? 'Completado' : 'Pendiente' }}]
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; margin-bottom:12px;">
                        <div>
                            <label class="pn-label" for="resLab">Laboratorio</label>
                            <input type="text" class="pn-input" id="resLab" name="laboratory" placeholder="Ej. Lab. Dermatológico Central">
                        </div>
                        <div>
                            <label class="pn-label" for="resFile">Archivo / Código informe</label>
                            <input type="text" class="pn-input" id="resFile" name="file_url" placeholder="Ej. informe_biopsia_01.pdf">
                        </div>
                    </div>

                    <div style="margin-bottom:12px;">
                        <label class="pn-label" for="resTexto">Resultado del examen *</label>
                        <textarea class="pn-input pn-textarea" id="resTexto" name="result" rows="2" required
                            placeholder="Ej. Tejido epidérmico sin atipia celular, hallazgos benignos..."></textarea>
                    </div>

                    <div style="margin-bottom:14px;">
                        <label class="pn-label" for="resObs">Interpretación médica</label>
                        <input type="text" class="pn-input" id="resObs" name="observations" placeholder="Ej. Resultado normal, continuar hidratación">
                    </div>

                    <button type="submit" class="pn-btn">
                        <i class="fa fa-file-medical-alt"></i> Guardar resultados
                    </button>
                </form>
            </div>

            <form class="pn-card-box pn-form sp-atender" id="formAtender" hidden novalidate>
                <h3>Atender cita rápida</h3>
                <p class="ac-agendar-sub" id="atenderInfo"></p>

                <label class="pn-label" for="obsTexto">Observaciones e indicaciones para el paciente</label>
                <textarea class="pn-input pn-textarea" id="obsTexto" rows="4" maxlength="500"
                    placeholder="Valoración, tratamiento indicado, cuidados, próximo control…"></textarea>

                <div class="pn-form-actions">
                    <button type="submit" class="pn-btn">Guardar y marcar como atendida</button>
                    <button type="button" class="pn-btn pn-btn-ghost" id="btnCerrarAtender">Cerrar</button>
                </div>
            </form>

            <div class="pn-card-box pn-table-box" id="agendaBox">
                <div class="pn-table-wrap">
                    <table class="pn-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Paciente</th>
                                <th>Consulta</th>
                                <th>Estado</th>
                                <th><span class="pn-sr">Acciones</span></th>
                            </tr>
                        </thead>
                        <tbody id="tablaAgenda"></tbody>
                    </table>
                </div>
            </div>

            <p class="pn-empty" id="vacioAgenda" hidden></p>
        </section>
            <!-- ================= MIS PACIENTES ================= -->
        <section class="pn-section" id="tab-pacientes" role="tabpanel" aria-labelledby="t-pacientes" hidden>
            <div class="pn-head">
                <div>
                    <h2>Mis pacientes</h2>
                    <p>Pacientes que tienen o tuvieron citas contigo. Abre su ficha para ver su historia clínica.</p>
                </div>
                <div class="pn-search">
                    <i class="fa fa-search" aria-hidden="true"></i>
                    <input type="search" id="buscarPaciente" placeholder="Buscar por nombre, correo o N° de paciente" aria-label="Buscar paciente" />
                </div>
            </div>

            <div id="fichaBox" hidden></div>

            <div class="pn-card-box pn-table-box" id="pacientesBox">
                <div class="pn-table-wrap">
                    <table class="pn-table">
                        <thead>
                            <tr>
                                <th>N° paciente</th>
                                <th>Paciente</th>
                                <th>Citas contigo</th>
                                <th>Última cita</th>
                                <th><span class="pn-sr">Acciones</span></th>
                            </tr>
                        </thead>
                        <tbody id="tablaPacientes"></tbody>
                    </table>
                </div>
            </div>

            <p class="pn-empty" id="vacioPacientes" hidden></p>
        </section>

        <!-- ================= MI DISPONIBILIDAD ================= -->
        <section class="pn-section" id="tab-disponibilidad" role="tabpanel" aria-labelledby="t-disponibilidad" hidden>
            <div class="pn-head">
                <div>
                    <h2>Mi disponibilidad por mes y fechas</h2>
                    <p>Habilita las fechas exactas del mes en que atenderás (por ejemplo, una semana al mes) y visualízalas en tu calendario.</p>
                </div>
            </div>

            @if (session('disp_ok'))
                <div class="alert alert-success" style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: #dcfce7; color: #15803d; font-weight: 600;">
                    <i class="fa fa-check-circle"></i> {{ session('disp_ok') }}
                </div>
            @endif

            @php
                $fechasHabilitadas = \Illuminate\Support\Facades\DB::table('dermatologist_availability')
                    ->where('dermatologist_id', $miDermId)
                    ->where('status', 1)
                    ->whereNotNull('available_date')
                    ->orderBy('available_date')
                    ->get();

                $mapaFechasJson = $fechasHabilitadas->mapWithKeys(function ($f) {
                    return [
                        $f->available_date => [
                            'inicio'    => substr((string) $f->start_time, 0, 5),
                            'fin'       => substr((string) $f->end_time, 0, 5),
                            'modalidad' => $f->modality === 'virtual' ? 'Virtual' : 'Presencial',
                        ],
                    ];
                });

                $mesesEsp = [
                    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                ];
            @endphp

            <form method="POST" action="/api/disponibilidad" class="pn-card-box pn-form" style="margin-bottom: 20px;">
                @csrf
                <h3>Habilitar fechas en el calendario</h3>
                <div class="ac-form-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap:12px;">
                    <div>
                        <label class="pn-label" for="dispDesde">Desde fecha</label>
                        <input type="date" id="dispDesde" name="fecha_inicio" class="pn-input" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div>
                        <label class="pn-label" for="dispHasta">Hasta fecha</label>
                        <input type="date" id="dispHasta" name="fecha_fin" class="pn-input" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div>
                        <label class="pn-label" for="dispHoraIni">Hora inicio</label>
                        <input type="time" id="dispHoraIni" name="start_time" value="08:00" class="pn-input" required>
                    </div>
                    <div>
                        <label class="pn-label" for="dispHoraFin">Hora fin</label>
                        <input type="time" id="dispHoraFin" name="end_time" value="17:00" class="pn-input" required>
                    </div>
                    <div>
                        <label class="pn-label" for="dispMod">Modalidad</label>
                        <select id="dispMod" name="modality" class="pn-input">
                            <option value="in_person">Presencial</option>
                            <option value="virtual">Virtual</option>
                        </select>
                    </div>
                </div>

                <div class="pn-form-actions" style="margin-top: 14px;">
                    <button type="submit" class="pn-btn">
                        <i class="fa fa-calendar-check"></i> Habilitar fechas seleccionadas
                    </button>
                </div>
            </form>

            <div class="pn-card-box" style="margin-bottom: 20px; padding: 18px;">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
                    <button type="button" class="pn-btn pn-btn-ghost pn-btn-sm" id="btnMesPrev">
                        <i class="fa fa-chevron-left"></i> Mes anterior
                    </button>
                    <h3 id="tituloMesCalendario" style="margin:0; font-size:1.25rem; color:#0f172a; text-transform:capitalize;"></h3>
                    <button type="button" class="pn-btn pn-btn-ghost pn-btn-sm" id="btnMesNext">
                        Mes siguiente <i class="fa fa-chevron-right"></i>
                    </button>
                </div>

                <div class="pn-table-wrap">
                    <table class="pn-table" style="text-align:center; table-layout:fixed;">
                        <thead>
                            <tr>
                                <th style="text-align:center;">Lun</th>
                                <th style="text-align:center;">Mar</th>
                                <th style="text-align:center;">Mié</th>
                                <th style="text-align:center;">Jue</th>
                                <th style="text-align:center;">Vie</th>
                                <th style="text-align:center;">Sáb</th>
                                <th style="text-align:center;">Dom</th>
                            </tr>
                        </thead>
                        <tbody id="cuerpoCalendarioMensual"></tbody>
                    </table>
                </div>
            </div>

            <div class="pn-card-box pn-table-box">
                <div style="padding: 16px 16px 0;">
                    <h3>Fechas habilitadas actualmente ({{ $fechasHabilitadas->count() }})</h3>
                </div>
                @if ($fechasHabilitadas->isEmpty())
                    <p class="pn-empty">Aún no has habilitado fechas específicas. Usa el formulario de arriba para habilitar tus días de atención.</p>
                @else
                    <div class="pn-table-wrap">
                        <table class="pn-table">
                            <thead>
                                <tr>
                                    <th>Mes</th>
                                    <th>Fecha habilitada</th>
                                    <th>Horario</th>
                                    <th>Modalidad</th>
                                    <th>Estado</th>
                                    <th>Quitar</th>
                                </tr>
                            </thead>
                                                    <tbody>
                            @foreach ($fechasHabilitadas as $item)
                                @php
                                    $ts = strtotime($item->available_date);
                                    $numMes = (int) date('n', $ts);
                                    $nombreMes = $mesesEsp[$numMes] . ' ' . date('Y', $ts);
                                    $fechaLegible = date('d', $ts) . ' de ' . $mesesEsp[$numMes] . ' de ' . date('Y', $ts);
                                @endphp
                                <tr>
                                    <td><strong style="color:#0284c7;">{{ $nombreMes }}</strong></td>
                                    <td><strong>{{ $fechaLegible }}</strong></td>
                                    <td>{{ substr((string) $item->start_time, 0, 5) }} - {{ substr((string) $item->end_time, 0, 5) }}</td>
                                    <td>{{ $item->modality === 'virtual' ? 'Virtual' : 'Presencial' }}</td>
                                    <td>
                                        <span style="display:inline-block;padding:4px 12px;border-radius:99px;font-size:13px;font-weight:600;background:#dcfce7;color:#15803d;">
                                            Habilitado
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" action="/api/disponibilidad" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="availability_id" value="{{ $item->availability_id }}">
                                            <button type="submit" class="pn-icon-btn is-danger" title="Quitar fecha">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

    <div class="pn-toasts" id="toasts" aria-live="polite"></div>

    <script>
        window.DERMA_ESP = {
            nombre: @json($nombreDoc),
            citas: @json($citasEsp),
            historias: @json($historias),
            urlCitas: @json(url('/especialista/citas')),
            csrf: @json(csrf_token())
        };
    </script>

    <script src="{{ asset('js/charts.js') }}"></script>
    <script src="{{ asset('js/especialista.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var fechasMap = @json($mapaFechasJson);
            var mesesNombres = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
            var fechaActual = new Date();
            var anioVista = fechaActual.getFullYear();
            var mesVista = fechaActual.getMonth();

            var tituloEl = document.getElementById("tituloMesCalendario");
            var tbodyEl = document.getElementById("cuerpoCalendarioMensual");
            var btnPrev = document.getElementById("btnMesPrev");
            var btnNext = document.getElementById("btnMesNext");

            function dibujarMes() {
                if (!tituloEl || !tbodyEl) return;
                tituloEl.textContent = mesesNombres[mesVista] + " " + anioVista;

                var primerDia = new Date(anioVista, mesVista, 1);
                var ultimoDia = new Date(anioVista, mesVista + 1, 0).getDate();
                var offsetLunes = (primerDia.getDay() + 6) % 7;

                var html = "<tr>";
                for (var i = 0; i < offsetLunes; i++) {
                    html += '<td style="background:#f8fafc; height:74px;"></td>';
                }

                var col = offsetLunes;
                for (var dia = 1; dia <= ultimoDia; dia++) {
                    if (col === 7) {
                        html += "</tr><tr>";
                        col = 0;
                    }
                    var mm = String(mesVista + 1).padStart(2, "0");
                    var dd = String(dia).padStart(2, "0");
                    var iso = anioVista + "-" + mm + "-" + dd;
                    var info = fechasMap[iso];

                    if (info) {
                        html += '<td style="background:#dcfce7; border:1px solid #86efac; height:74px; vertical-align:top; padding:6px;">' +
                            '<div style="font-weight:700; color:#15803d; font-size:15px;">' + dia + '</div>' +
                            '<div style="font-size:11px; color:#166534; font-weight:600;">' + info.inicio + ' - ' + info.fin + '</div>' +
                            '<div style="font-size:10px; color:#15803d;">' + info.modalidad + '</div>' +
                            '</td>';
                    } else {
                        html += '<td style="border:1px solid #e2e8f0; height:74px; vertical-align:top; padding:6px; color:#64748b;">' +
                            '<div style="font-weight:600;">' + dia + '</div>' +
                            '</td>';
                    }
                    col++;
                }

                while (col > 0 && col < 7) {
                    html += '<td style="background:#f8fafc; height:74px;"></td>';
                    col++;
                }
                html += "</tr>";
                tbodyEl.innerHTML = html;
            }

            if (btnPrev) {
                btnPrev.addEventListener("click", function () {
                    mesVista--;
                    if (mesVista < 0) { mesVista = 11; anioVista--; }
                    dibujarMes();
                });
            }
            if (btnNext) {
                btnNext.addEventListener("click", function () {
                    mesVista++;
                    if (mesVista > 11) { mesVista = 0; anioVista++; }
                    dibujarMes();
                });
            }

            dibujarMes();
        });
    </script>
</body>

</html>
