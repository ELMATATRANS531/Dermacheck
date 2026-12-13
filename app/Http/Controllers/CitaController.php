<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CitaController extends Controller
{
    public function index()
    {
        $presenciales = DB::table('in_person_appointments as a')
            ->leftJoin('users as pac', 'a.user_id', '=', 'pac.user_id')
            ->leftJoin('dermatologists as d', 'a.dermatologist_id', '=', 'd.dermatologist_id')
            ->leftJoin('users as doc', 'd.user_id', '=', 'doc.user_id')
            ->select(
                'a.appointment_id as id_real',
                'a.user_id',
                'a.dermatologist_id',
                'a.appointment_date as fecha',
                'a.appointment_time as hora',
                'a.reason as motivo',
                'a.status',
                'a.observations',
                'pac.first_name as pac_nombre',
                'pac.last_name as pac_apellido',
                'pac.email as pac_email',
                'doc.first_name as doc_nombre',
                'doc.last_name as doc_apellido'
            )
            ->get()
            ->map(function ($c) {
                $paciente = trim(($c->pac_nombre ?? '') . ' ' . ($c->pac_apellido ?? ''));
                $doctor = trim(($c->doc_nombre ?? '') . ' ' . ($c->doc_apellido ?? ''));

                $estadoEspañol = match (strtolower((string) $c->status)) {
                    'attended', 'completed' => 'Atendida',
                    'cancelled'             => 'Cancelada',
                    'no_show'               => 'No asistió',
                    default                 => 'Pendiente',
                };

                return [
                    'appointment_id'   => 'P-' . $c->id_real,
                    'tipo_bd'          => 'presencial',
                    'user_id'          => $c->user_id,
                    'paciente'         => $paciente ?: 'Paciente #' . $c->user_id,
                    'correo'           => $c->pac_email ?? '',
                    'appointment_date' => $c->fecha,
                    'appointment_time' => substr((string) $c->hora, 0, 5),
                    'consulta'         => 'Consulta presencial',
                    'dermatologo'      => $doctor ?: 'Dermatólogo #' . $c->dermatologist_id,
                    'status'           => $estadoEspañol,
                    'observations'     => $c->observations,
                ];
            });

        $virtuales = DB::table('virtual_consultations as v')
            ->leftJoin('users as pac', 'v.user_id', '=', 'pac.user_id')
            ->leftJoin('dermatologists as d', 'v.dermatologist_id', '=', 'd.dermatologist_id')
            ->leftJoin('users as doc', 'd.user_id', '=', 'doc.user_id')
            ->select(
                'v.virtual_consultation_id as id_real',
                'v.user_id',
                'v.dermatologist_id',
                'v.consultation_date as fecha',
                'v.consultation_time as hora',
                'v.consultation_reason as motivo',
                'v.status',
                'v.observations',
                'pac.first_name as pac_nombre',
                'pac.last_name as pac_apellido',
                'pac.email as pac_email',
                'doc.first_name as doc_nombre',
                'doc.last_name as doc_apellido'
            )
            ->get()
            ->map(function ($c) {
                $paciente = trim(($c->pac_nombre ?? '') . ' ' . ($c->pac_apellido ?? ''));
                $doctor = trim(($c->doc_nombre ?? '') . ' ' . ($c->doc_apellido ?? ''));

                $estadoEspañol = match (strtolower((string) $c->status)) {
                    'completed', 'attended' => 'Atendida',
                    'cancelled'             => 'Cancelada',
                    'no_show'               => 'No asistió',
                    default                 => 'Pendiente',
                };

                return [
                    'appointment_id'   => 'V-' . $c->id_real,
                    'tipo_bd'          => 'virtual',
                    'user_id'          => $c->user_id,
                    'paciente'         => $paciente ?: 'Paciente #' . $c->user_id,
                    'correo'           => $c->pac_email ?? '',
                    'appointment_date' => $c->fecha,
                    'appointment_time' => substr((string) $c->hora, 0, 5),
                    'consulta'         => 'Consulta virtual',
                    'dermatologo'      => $doctor ?: 'Dermatólogo #' . $c->dermatologist_id,
                    'status'           => $estadoEspañol,
                    'observations'     => $c->observations,
                ];
            });

        $todas = $presenciales->concat($virtuales)
            ->sortByDesc(fn ($item) => $item['appointment_date'] . ' ' . $item['appointment_time'])
            ->values();

        return response()->json(['ok' => true, 'citas' => $todas]);
    }
    public function store(Request $request)
    {
        if (!Auth::check()) {


            return redirect('/login')->with('error', 'Debes iniciar sesión o registrarte para agendar una cita.');
        }

        $datos = $request->validate([
            'tipo_consulta'    => ['required', 'string'],
            'dermatologist_id' => ['required', 'integer'],
            'nombre'           => ['required', 'string', 'max:120'],
            'email'            => ['required', 'email'],
            'appointment_date' => ['required', 'date'],
            'appointment_time' => ['required'],
        ]);
        $mesCita = substr($datos['appointment_date'], 0, 7);
        $esConAutorizacion = $request->boolean('con_autorizacion');
        $motivoAutorizacion = trim((string) $request->input('motivo_autorizacion', ''));

        $citasEnMes = DB::table('in_person_appointments')
            ->where('user_id', Auth::id())
            ->where('status', '!=', 'cancelled')
            ->where('appointment_date', 'like', $mesCita . '%')
            ->count()
            + DB::table('virtual_consultations')
            ->where('user_id', Auth::id())
            ->where('status', '!=', 'cancelled')
            ->where('consultation_date', 'like', $mesCita . '%')
            ->count();

        if ($citasEnMes >= 1 && !$esConAutorizacion) {
            return redirect('/cuenta#citas')->withErrors([
                'cita' => 'Solo puedes agendar 1 cita regular por mes (' . $mesCita . '). Si necesitas otra cita este mes, marca "Cita con autorización del especialista".'
            ]);
        }

        if ($esConAutorizacion && $motivoAutorizacion === '') {
            return redirect('/cuenta#citas')->withErrors([
                'cita' => 'Escribe el motivo médico para solicitar la autorización del especialista.'
            ]);
        }

        $observacionCita = $esConAutorizacion
            ? '[AUTORIZACIÓN PENDIENTE] Motivo: ' . $motivoAutorizacion
            : 'Agendada desde la web por ' . $datos['nombre'];

        try {
            $user = Auth::user();
            $dermId = DB::table('dermatologists')->where('dermatologist_id', $datos['dermatologist_id'])->value('dermatologist_id')
                ?? DB::table('dermatologists')->value('dermatologist_id');

            if (!$dermId) {
                $dermId = DB::table('dermatologists')->insertGetId([
                    'user_id'        => $user->user_id,
                    'specialty'      => 'Dermatología Clínica',
                    'license_number' => 'DERM-001',
                    'status'         => 1,
                ]);
            }

            if ($datos['tipo_consulta'] === 'Consulta virtual') {
                DB::table('virtual_consultations')->insert([
                    'user_id'             => $user->user_id,
                    'dermatologist_id'    => $dermId,
                    'consultation_date'   => $datos['appointment_date'],
                    'consultation_time'   => $datos['appointment_time'],
                    'consultation_reason' => 'Consulta virtual',
                   'video_call_link'     => 'https://jit.si' . $user->user_id . '-' . time(),
                    'requires_in_person'  => 0,
                    'observations'        => 'Agendada desde la web por ' . $datos['nombre'],
                    'status'              => 'scheduled',
                ]);
            } else {
                DB::table('in_person_appointments')->insert([
                    'user_id'          => $user->user_id,
                    'dermatologist_id' => $dermId,
                    'appointment_date' => $datos['appointment_date'],
                    'appointment_time' => $datos['appointment_time'],
                    'reason'           => 'Consulta presencial',
                    'office'           => 'Consultorio 101',
                    'status'           => 'scheduled',
                    'observations'     => 'Agendada desde la web por ' . $datos['nombre'],
                ]);
            }

            $urlDestino = str_contains((string) url()->previous(), '/cuenta')
                ? url('/cuenta#citas')
                : url()->previous();

            return redirect($urlDestino)->with('cita_ok', '¡Cita agendada exitosamente!');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Error al guardar en BD: ' . $e->getMessage()])->withInput();
        }
    }

        public function update(Request $request, $id)
        {
            $datos = $request->validate([
                'status' => ['required', 'string', 'max:40'],
            ]);

            if (str_starts_with((string) $id, 'V-')) {
                $realId = (int) substr((string) $id, 2);
                $estadoVirtual = match (strtolower(trim($datos['status']))) {
                    'atendida', 'attended', 'completed' => 'completed',
                    'cancelada', 'cancelled'            => 'cancelled',
                    'no asistió', 'no_show'             => 'no_show',
                    default                             => 'scheduled',
                };
                DB::table('virtual_consultations')
                    ->where('virtual_consultation_id', $realId)
                    ->update(['status' => $estadoVirtual]);
            } else {
                $realId = str_starts_with((string) $id, 'P-') ? (int) substr((string) $id, 2) : (int) $id;
                $estadoPresencial = match (strtolower(trim($datos['status']))) {
                    'atendida', 'attended', 'completed' => 'attended',
                    'cancelada', 'cancelled'            => 'cancelled',
                    'no asistió', 'no_show'             => 'no_show',
                    default                             => 'scheduled',
                };
                DB::table('in_person_appointments')
                    ->where('appointment_id', $realId)
                    ->update(['status' => $estadoPresencial]);
            }

            return response()->json(['ok' => true]);
        }

    public function destroy($id)
    {
        if (str_starts_with((string) $id, 'V-')) {
            $realId = (int) substr((string) $id, 2);
            DB::table('virtual_consultations')->where('virtual_consultation_id', $realId)->delete();
        } else {
            $realId = str_starts_with((string) $id, 'P-') ? (int) substr((string) $id, 2) : (int) $id;
            DB::table('in_person_appointments')->where('appointment_id', $realId)->delete();
        }

            return response()->json(['ok' => true]);
    }
    public function guardarDisponibilidad(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userId = Auth::id();
        $dermId = DB::table('dermatologists')->where('user_id', $userId)->value('dermatologist_id');

        if (!$dermId) {
            $dermId = DB::table('dermatologists')->insertGetId([
                'user_id'        => $userId,
                'specialty'      => 'Dermatología Clínica',
                'license_number' => 'DERM-' . $userId,
                'status'         => 1,
            ]);
        }

        $accion = $request->input('accion', 'guardar');

        if ($accion === 'eliminar' && $request->filled('availability_id')) {
            DB::table('dermatologist_availability')
                ->where('availability_id', $request->input('availability_id'))
                ->where('dermatologist_id', $dermId)
                ->delete();

            return redirect('/especialista#disponibilidad')->with('disp_ok', 'Fecha eliminada de tu disponibilidad.');
        }

        $datos = $request->validate([
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin'    => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'start_time'   => ['required'],
            'end_time'     => ['required'],
            'modality'     => ['required', 'in:in_person,virtual'],
        ]);

        $mapaDias = [
            0 => 'sunday', 1 => 'monday', 2 => 'tuesday', 3 => 'wednesday',
            4 => 'thursday', 5 => 'friday', 6 => 'saturday',
        ];

        $cursor = new \DateTime($datos['fecha_inicio']);
        $fin = new \DateTime($datos['fecha_fin']);
        $guardados = 0;

        while ($cursor <= $fin && $guardados < 60) {
            $fechaStr = $cursor->format('Y-m-d');
            $weekday = $mapaDias[(int) $cursor->format('w')];

            $existe = DB::table('dermatologist_availability')
                ->where('dermatologist_id', $dermId)
                ->where('available_date', $fechaStr)
                ->first();

            if ($existe) {
                DB::table('dermatologist_availability')
                    ->where('availability_id', $existe->availability_id)
                    ->update([
                        'weekday'    => $weekday,
                        'start_time' => $datos['start_time'],
                        'end_time'   => $datos['end_time'],
                        'modality'   => $datos['modality'],
                        'office'     => $datos['modality'] === 'virtual' ? 'Teleconsulta' : 'Consultorio 101',
                        'status'     => 1,
                    ]);
            } else {
                DB::table('dermatologist_availability')->insert([
                    'dermatologist_id' => $dermId,
                    'available_date'   => $fechaStr,
                    'weekday'          => $weekday,
                    'start_time'       => $datos['start_time'],
                    'end_time'         => $datos['end_time'],
                    'modality'         => $datos['modality'],
                    'office'           => $datos['modality'] === 'virtual' ? 'Teleconsulta' : 'Consultorio 101',
                    'status'           => 1,
                ]);
            }

            $cursor->modify('+1 day');
            $guardados++;
        }

        return redirect('/especialista#disponibilidad')->with('disp_ok', '¡Fechas habilitadas correctamente en el calendario!');
    }
        public function guardarPerfilClinico(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $datos = $request->validate([
            'skin_type'           => ['nullable', 'in:normal,dry,oily,combination,sensitive'],
            'phototype'           => ['nullable', 'in:I,II,III,IV,V,VI'],
            'allergies'           => ['nullable', 'string', 'max:1000'],
            'previous_diseases'   => ['nullable', 'string', 'max:1000'],
            'current_medications' => ['nullable', 'string', 'max:1000'],
            'family_history'      => ['nullable', 'string', 'max:1000'],
        ]);

        $userId = Auth::id();
        $existe = DB::table('patient_medical_history')->where('user_id', $userId)->first();

        $payload = [
            'skin_type'           => $datos['skin_type'] ?? null,
            'phototype'           => $datos['phototype'] ?? null,
            'allergies'           => $datos['allergies'] ?? null,
            'previous_diseases'   => $datos['previous_diseases'] ?? null,
            'current_medications' => $datos['current_medications'] ?? null,
            'family_history'      => $datos['family_history'] ?? null,
            'update_date'         => now(),
        ];

        if ($existe) {
            DB::table('patient_medical_history')
                ->where('user_id', $userId)
                ->update($payload);
        } else {
            $payload['user_id'] = $userId;
            DB::table('patient_medical_history')->insert($payload);
        }

        return redirect('/cuenta#clinico')->with('clinico_ok', '¡Perfil clínico guardado correctamente en la base de datos!');
    }
    public function atenderConsulta(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $datos = $request->validate([
            'cita_ref'             => ['required', 'string'],
            'physical_examination' => ['nullable', 'string', 'max:1000'],
            'observations'         => ['required', 'string', 'max:1000'],
            'recommendations'      => ['nullable', 'string', 'max:1000'],
            'treatment_name'       => ['nullable', 'string', 'max:100'],
            'treatment_days'       => ['nullable', 'integer', 'min:1', 'max:365'],
            'product_id'           => ['nullable', 'integer'],
            'dosage'               => ['nullable', 'string', 'max:100'],
            'frequency'            => ['nullable', 'string', 'max:100'],
            'quantity'             => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        DB::beginTransaction();
        try {
            $ref = $datos['cita_ref'];
            $esVirtual = str_starts_with($ref, 'V-');
            $citaId = (int) preg_replace('/[^0-9]/', '', $ref);

            if ($esVirtual) {
                $citaVirt = DB::table('virtual_consultations')->where('virtual_consultation_id', $citaId)->first();
                DB::table('virtual_consultations')
                    ->where('virtual_consultation_id', $citaId)
                    ->update([
                        'status'       => 'completed',
                        'observations' => $datos['observations'],
                    ]);

                // Creamos o buscamos una cita presencial puente si no existe para enlazar consulta/receta en BD
                $appId = DB::table('in_person_appointments')->insertGetId([
                    'user_id'          => $citaVirt->user_id,
                    'dermatologist_id' => $citaVirt->dermatologist_id,
                    'appointment_date' => $citaVirt->consultation_date,
                    'appointment_time' => $citaVirt->consultation_time,
                    'reason'           => 'Consulta virtual atendida',
                     'office'           => 'Telemedicina / Virtual',
                    'status'           => 'attended',
                    'observations'     => '[Consulta Virtual] ' . $datos['observations'],
                ]);
            } else {
                $appId = $citaId;
                DB::table('in_person_appointments')
                    ->where('appointment_id', $appId)
                    ->update([
                        'status'       => 'attended',
                        'observations' => $datos['observations'],
                    ]);
            }

            $consultationId = DB::table('in_person_consultations')->insertGetId([
                'appointment_id'       => $appId,
                'physical_examination' => $datos['physical_examination'] ?? null,
                'observations'         => $datos['observations'],
                'recommendations'      => $datos['recommendations'] ?? null,
                'registration_date'    => now(),
            ]);

            if (!empty($datos['treatment_name']) || !empty($datos['product_id'])) {
                $dias = (int) ($datos['treatment_days'] ?? 15);
                $treatmentId = DB::table('treatments')->insertGetId([
                    'consultation_id' => $consultationId,
                    'name'            => $datos['treatment_name'] ?: 'Tratamiento dermatológico formulado',
                    'description'     => $datos['observations'],
                    'instructions'    => $datos['recommendations'] ?? $datos['observations'],
                    'start_date'      => date('Y-m-d'),
                    'end_date'        => date('Y-m-d', strtotime("+{$dias} days")),
                    'status'          => 'active',
                ]);

                $numReceta = 'RX-' . date('Ymd') . '-' . rand(100, 999);
                $prescriptionId = DB::table('prescriptions')->insertGetId([
                    'treatment_id'         => $treatmentId,
                    'prescription_number'  => $numReceta,
                    'expiration_date'      => date('Y-m-d', strtotime('+30 days')),
                    'general_instructions' => $datos['recommendations'] ?? $datos['observations'],
                    'status'               => 'valid',
                ]);

                if (!empty($datos['product_id']) || !empty($datos['dosage']) || !empty($datos['frequency'])) {
                    DB::table('prescription_details')->insert([
                        'prescription_id' => $prescriptionId,
                        'product_id'      => !empty($datos['product_id']) ? (int) $datos['product_id'] : null,
                        'dosage'          => $datos['dosage'] ?: 'Según indicación médica',
                        'frequency'       => $datos['frequency'] ?: 'Cada 12 horas',
                        'duration'        => $dias . ' días',
                        'quantity'        => (int) ($datos['quantity'] ?? 1),
                        'instructions'    => $datos['recommendations'] ?? $datos['observations'],
                    ]);
                }

            }
            $pacienteNotifId = $esVirtual
                ? ($citaVirt->user_id ?? null)
                : DB::table('in_person_appointments')->where('appointment_id', $appId)->value('user_id');

            if ($pacienteNotifId) {
                $tieneReceta = !empty($datos['treatment_name']) || !empty($datos['product_id']);
                DB::table('notifications')->insert([
                    'user_id' => $pacienteNotifId,
                    'title'   => $tieneReceta ? 'Consulta atendida y receta lista' : 'Consulta médica atendida',
                    'message' => $tieneReceta
                        ? 'Tu especialista finalizó la valoración y emitió tu fórmula médica. Revísala en Mis citas.'
                        : 'Tu especialista registró las observaciones de tu consulta. Revísalas en Mis citas.',
                    'type'    => $tieneReceta ? 'prescription' : 'consultation',
                    'is_read' => 0,
                ]);
            }

            DB::commit();
            return redirect('/especialista#agenda')->with('consulta_ok', '¡Consulta atendida, tratamiento y receta médica guardados!');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect('/especialista#agenda')->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()]);
        }
    }
        public function leerNotificaciones(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $notifId = $request->input('notification_id');
        if ($notifId) {
            DB::table('notifications')
                ->where('notification_id', (int) $notifId)
                ->where('user_id', Auth::id())
                ->update(['is_read' => 1]);
        } else {
            DB::table('notifications')
                ->where('user_id', Auth::id())
                ->update(['is_read' => 1]);
        }

        return redirect('/cuenta#notificaciones');
    }
    public function ordenarExamen(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $datos = $request->validate([
            'virtual_consultation_id' => ['required', 'integer'],
            'exam_name'               => ['required', 'string', 'max:100'],
            'exam_type'               => ['required', 'in:laboratory,biopsy,imaging,other'],
            'instructions'            => ['nullable', 'string', 'max:1000'],
        ]);

        $nombreExamen = trim($datos['exam_name']);
        $examen = DB::table('medical_exams')->where('name', $nombreExamen)->first();

        if ($examen) {
            $examId = $examen->exam_id;
        } else {
            $examId = DB::table('medical_exams')->insertGetId([
                'name'        => $nombreExamen,
                'description' => $datos['instructions'] ?? $nombreExamen,
                'type'        => $datos['exam_type'],
                'status'      => 1,
            ]);
        }

        DB::table('exam_orders')->insert([
            'virtual_consultation_id' => (int) $datos['virtual_consultation_id'],
            'exam_id'                 => $examId,
            'instructions'            => $datos['instructions'] ?? null,
            'status'                  => 'pending',
        ]);

        $pacienteId = DB::table('virtual_consultations')
            ->where('virtual_consultation_id', (int) $datos['virtual_consultation_id'])
            ->value('user_id');

        if ($pacienteId) {
            DB::table('notifications')->insert([
                'user_id' => $pacienteId,
                'title'   => 'Nueva orden de examen médico',
                'message' => 'Tu especialista ordenó el examen: ' . $nombreExamen . '. Revisa las indicaciones en Mis citas.',
                'type'    => 'exam',
                'is_read' => 0,
            ]);
        }

        return redirect('/especialista#agenda')->with('consulta_ok', '¡Orden de examen médico generada y notificada al paciente!');
    }

    public function guardarResultadoExamen(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $datos = $request->validate([
            'exam_order_id' => ['required', 'integer'],
            'laboratory'    => ['nullable', 'string', 'max:100'],
            'result'        => ['required', 'string', 'max:2000'],
            'observations'  => ['nullable', 'string', 'max:1000'],
            'file_url'      => ['nullable', 'string', 'max:255'],
        ]);

        $ordenId = (int) $datos['exam_order_id'];

        DB::table('exam_results')->updateOrInsert(
            ['exam_order_id' => $ordenId],
            [
                'file'         => !empty($datos['file_url']) ? trim($datos['file_url']) : 'resultado_examen_' . $ordenId . '.pdf',
                'laboratory'   => $datos['laboratory'] ?: 'Laboratorio Clínico DermaCheck',
                'result'       => $datos['result'],
                'observations' => $datos['observations'] ?? null,
                'result_date'  => date('Y-m-d'),
            ]
        );

        DB::table('exam_orders')
            ->where('exam_order_id', $ordenId)
            ->update(['status' => 'completed']);

        $pacienteId = DB::table('exam_orders as eo')
            ->join('virtual_consultations as vc', 'eo.virtual_consultation_id', '=', 'vc.virtual_consultation_id')
            ->where('eo.exam_order_id', $ordenId)
            ->value('vc.user_id');

        if ($pacienteId) {
            DB::table('notifications')->insert([
                'user_id' => $pacienteId,
                'title'   => 'Resultados de examen disponibles',
                'message' => 'Ya puedes consultar los resultados y observaciones de tu examen médico en Mis citas.',
                'type'    => 'exam',
                'is_read' => 0,
            ]);
        }

        return redirect('/especialista#agenda')->with('consulta_ok', '¡Resultados del examen guardados y enviados al paciente!');
    }
        public function registrarCompra(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $datos = $request->validate([
            'items_json'     => ['required', 'string'],
            'address'        => ['required', 'string', 'max:150'],
            'neighborhood'   => ['required', 'string', 'max:60'],
            'city'           => ['required', 'string', 'max:60'],
            'department'     => ['required', 'string', 'max:60'],
            'payment_name'   => ['required', 'string', 'max:45'],
            'titular_cuenta' => ['required', 'string', 'max:100'],
            'dato_cuenta'    => ['required', 'string', 'max:80'],
            'captcha_resp'   => ['required', 'integer'],
            'captcha_ok'     => ['required', 'integer'],
            'observations'   => ['nullable', 'string', 'max:500'],
        ]);

        if ((int) $datos['captcha_resp'] !== (int) $datos['captcha_ok']) {
            return redirect('/cuenta#productos')->withErrors(['compra' => 'Verificación humana incorrecta. Resuelve la suma de seguridad para continuar.']);
        }

        $items = json_decode($datos['items_json'], true);
        if (!is_array($items) || count($items) === 0) {
            return redirect('/cuenta#productos')->withErrors(['compra' => 'Tu carrito está vacío.']);
        }

        DB::beginTransaction();
        try {
            $addressId = DB::table('addresses')->insertGetId([
                'user_id'      => Auth::id(),
                'alias'        => 'Envío pedido',
                'address'      => $datos['address'],
                'neighborhood' => $datos['neighborhood'],
                'city'         => $datos['city'],
                'department'   => $datos['department'],
                'reference'    => $datos['observations'] ?? null,
                'is_primary'   => 1,
                'status'       => 1,
            ]);

            $metodoNombre = trim($datos['payment_name']);
            $metodo = DB::table('payment_methods')->where('name', $metodoNombre)->first();
            $paymentMethodId = $metodo
                ? $metodo->payment_method_id
                : DB::table('payment_methods')->insertGetId([
                    'name'        => $metodoNombre,
                    'description' => 'Pasarela en línea DermaCheck',
                    'status'      => 1,
                ]);

            $orderNumber = 'FAC-' . date('Ymd') . '-' . rand(1000, 9999);
            $ultimos4 = substr(preg_replace('/\s+/', '', $datos['dato_cuenta']), -4);
            $resumenPago = $metodoNombre . ' (Titular: ' . $datos['titular_cuenta'] . ' • Ref: ****' . $ultimos4 . ')';

            $orderId = DB::table('orders')->insertGetId([
                'user_id'      => Auth::id(),
                'address_id'   => $addressId,
                'order_number' => $orderNumber,
                'status'       => 'paid',
                'observations' => trim(($datos['observations'] ?? '') . ' | Pago: ' . $resumenPago, ' |'),
            ]);

            $totalOrden = 0;
            $lineasFactura = [];

            foreach ($items as $it) {
                $prodId = (int) ($it['id'] ?? 0);
                $cant = max(1, (int) ($it['qty'] ?? 1));
                $prod = DB::table('products')->where('product_id', $prodId)->first();

                if ($prod) {
                    $precio = (float) $prod->price;
                    $subtotal = $precio * $cant;
                    $totalOrden += $subtotal;
                    $lineasFactura[] = $prod->name . ' x' . $cant . ' ($' . number_format($subtotal, 0, ',', '.') . ')';

                    DB::table('order_details')->insert([
                        'order_id'               => $orderId,
                        'product_id'             => $prodId,
                        'prescription_detail_id' => null,
                        'quantity'               => $cant,
                        'unit_price'             => $precio,
                    ]);

                    if ((int) $prod->stock >= $cant) {
                        DB::table('products')->where('product_id', $prodId)->decrement('stock', $cant);
                    }
                }
            }

            $refPago = 'TRX-' . date('YmdHis') . '-' . rand(10, 99);
            DB::table('payments')->insert([
                'order_id'          => $orderId,
                'payment_method_id' => $paymentMethodId,
                'reference'         => $refPago,
                'amount'            => $totalOrden,
                'status'            => 'approved',
            ]);

            $textoFactura = "FACTURA ELECTRÓNICA {$orderNumber} | Transacción: {$refPago} | "
                . "Detalle: " . implode(', ', $lineasFactura) . " | "
                . "Medio de pago: {$resumenPago} | "
                . "Envío: {$datos['address']}, {$datos['neighborhood']} ({$datos['city']}) | "
                . "TOTAL PAGADO: $" . number_format($totalOrden, 0, ',', '.');

            DB::table('notifications')->insert([
                'user_id' => Auth::id(),
                'title'   => 'Factura electrónica ' . $orderNumber,
                'message' => $textoFactura,
                'type'    => 'order',
                'is_read' => 0,
            ]);

                                  DB::commit();
            return redirect('/seguimiento-pedido/' . $orderNumber)
                ->with('compra_ok', '¡Producto comprado exitosamente! Tu factura ' . $orderNumber . ' fue enviada a Notificaciones.');


        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect('/cuenta#productos')->withErrors(['compra' => 'No se pudo procesar el pago: ' . $e->getMessage()]);
        }
    }
        public function verSeguimientoPedido(Request $request, $order_number = null)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $query = DB::table('orders as o')
            ->leftJoin('payments as pay', 'o.order_id', '=', 'pay.order_id')
            ->leftJoin('payment_methods as pm', 'pay.payment_method_id', '=', 'pm.payment_method_id')
            ->leftJoin('addresses as addr', 'o.address_id', '=', 'addr.address_id')
            ->where('o.user_id', Auth::id())
            ->select(
                'o.order_id',
                'o.order_number',
                'o.order_date',
                'o.status',
                'o.observations',
                'pay.amount',
                'pay.reference as payment_ref',
                'pm.name as payment_method',
                'addr.address',
                'addr.neighborhood',
                'addr.city',
                'addr.department'
            );

        $pedido = $order_number
            ? (clone $query)->where('o.order_number', $order_number)->first()
            : (clone $query)->orderByDesc('o.order_id')->first();

        $detalles = $pedido
            ? DB::table('order_details as od')
                ->join('products as p', 'od.product_id', '=', 'p.product_id')
                ->where('od.order_id', $pedido->order_id)
                ->select('p.name', 'od.quantity', 'od.unit_price')
                ->get()
            : collect();

        $misPedidos = (clone $query)->orderByDesc('o.order_id')->get();

        return view('seguimiento', compact('pedido', 'detalles', 'misPedidos'));
    }
    public function guardarAnalisisPiel(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $datos = $request->validate([
            'foto_lesion' => ['required', 'image', 'max:5120'],
            'body_area'   => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:150'],
        ]);

        $archivo = $request->file('foto_lesion');
        $carpeta = public_path('uploads/analisis');
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0755, true);
        }

        $nombreArchivo = 'piel_' . Auth::id() . '_' . time() . '.' . $archivo->getClientOriginalExtension();
        $archivo->move($carpeta, $nombreArchivo);
        $rutaWeb = 'uploads/analisis/' . $nombreArchivo;

        $consultaVirt = DB::table('virtual_consultations')
            ->where('user_id', Auth::id())
            ->orderByDesc('virtual_consultation_id')
            ->first();

        if ($consultaVirt) {
            $virtualId = $consultaVirt->virtual_consultation_id;
        } else {
            $dermId = DB::table('dermatologists')->value('dermatologist_id') ?? 1;
            $virtualId = DB::table('virtual_consultations')->insertGetId([
                'user_id'           => Auth::id(),
                'dermatologist_id'  => $dermId,
                'consultation_date' => date('Y-m-d'),
                'consultation_time' => date('H:i:s'),
                'platform'          => 'DermaCheck IA',
                'status'            => 'completed',
                'observations'      => 'Autoanálisis dermatológico inicial',
            ]);
        }

        DB::table('consultation_images')->insert([
            'virtual_consultation_id' => $virtualId,
            'image_url'               => $rutaWeb,
            'body_area'               => $datos['body_area'],
            'description'             => $datos['description'],
        ]);

        DB::table('notifications')->insert([
            'user_id' => Auth::id(),
            'title'   => 'Análisis de piel guardado',
            'message' => 'Se registró tu imagen de la zona "' . $datos['body_area'] . '" en tu historial dermatológico.',
            'type'    => 'consultation',
            'is_read' => 0,
        ]);

        return redirect('/cuenta#historial')->with('analisis_ok', '¡Análisis de piel guardado en la base de datos!');
    }

}