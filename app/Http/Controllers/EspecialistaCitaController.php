<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EspecialistaCitaController extends Controller
{
    /**
     * Las dos tablas de citas y el estado que significa "atendida" en cada una
     * (el mismo que usa la vista especialista.blade.php).
     */
    private const TABLAS = [
        'presencial' => [
            'tabla' => 'in_person_appointments',
            'clave' => 'appointment_id',
            'atendida' => 'attended',
        ],
        'virtual' => [
            'tabla' => 'virtual_consultations',
            'clave' => 'virtual_consultation_id',
            'atendida' => 'completed',
        ],
    ];

    /** Marca la cita como atendida y guarda las indicaciones para el paciente. */
    public function atender(Request $request, string $origen, int $id): JsonResponse
    {
        $config = $this->configuracion($origen);

        $datos = $request->validate([
            'observaciones' => ['nullable', 'string', 'max:500'],
        ]);

        return $this->actualizar($config, $id, [
            'status' => $config['atendida'],
            'observations' => $datos['observaciones'] ?? '',
        ]);
    }

    /** Cancela la cita. */
    public function cancelar(string $origen, int $id): JsonResponse
    {
        $config = $this->configuracion($origen);

        return $this->actualizar($config, $id, ['status' => 'cancelled']);
    }

    private function configuracion(string $origen): array
    {
        // Solo un dermatólogo puede cambiar el estado de las citas
        abort_unless(
            DB::table('dermatologists')->where('user_id', Auth::id())->exists(),
            403,
            'Solo los especialistas pueden atender citas.'
        );

        abort_unless(isset(self::TABLAS[$origen]), 404);

        return self::TABLAS[$origen];
    }

    private function actualizar(array $config, int $id, array $cambios): JsonResponse
    {
        $consulta = DB::table($config['tabla'])->where($config['clave'], $id);

        // Si la tabla guarda el dermatólogo, solo puede modificar sus propias citas
        if (Schema::hasColumn($config['tabla'], 'dermatologist_id')) {
            $miId = DB::table('dermatologists')->where('user_id', Auth::id())->value('dermatologist_id');
            $consulta->where('dermatologist_id', $miId);
        }

        if (! (clone $consulta)->exists()) {
            return response()->json(['ok' => false, 'mensaje' => 'No se encontró la cita.'], 404);
        }

        $consulta->update($cambios);

        return response()->json(['ok' => true]);
    }
}
