<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('index'); });
Route::get('/index', function () { return view('index'); });
Route::get('/about', function () { return view('about'); });
Route::get('/blog', function () { return view('blog'); });
Route::get('/contact', function () { return view('contact'); });
Route::get('/detail', function () { return view('detail'); });
Route::get('/login', function () { return view('login'); });
Route::get('/password', function () { return view('password'); });
Route::get('/price', function () { return view('price'); });
Route::get('/register', function () { return view('register'); });
Route::get('/search', function () { return view('search'); });
Route::get('/service', function () { return view('service'); });
Route::get('/team', function () { return view('team'); });
Route::get('/testimonial', function () { return view('testimonial'); });

/* Agendar cita: obliga a iniciar sesión o registrarse */
Route::get('/appointment', function () {
    if (!Auth::check()) {
        return redirect('/login')->with('error', 'Debes iniciar sesión o registrarte para agendar una cita.');
    }
    return view('appointment');
});

/* Dashboards protegidos por rol en MySQL */
Route::get('/panel', function () {
    if (!Auth::check()) return redirect('/login');
    $rol = DB::table('user_roles')->join('roles', 'user_roles.role_id', '=', 'roles.role_id')
        ->where('user_roles.user_id', Auth::id())->value('roles.name');
    if (strtolower($rol) !== 'administrador') return redirect('/index');
    return view('panel');
});

Route::get('/especialista', function () {
    if (!Auth::check()) return redirect('/login');
    $rol = DB::table('user_roles')->join('roles', 'user_roles.role_id', '=', 'roles.role_id')
        ->where('user_roles.user_id', Auth::id())->value('roles.name');
    if (strtolower($rol) !== 'dermatologo') return redirect('/index');
    return view('especialista');
   Route::post('/especialista/citas/{tipo}/{id}/{accion?}', function (\Illuminate\Http\Request $request, $tipo, $id, $accion = null) {
    try {
        $obs = $request->input('observaciones') ?? $request->input('observations');
        $esCancelar = ($accion === 'cancelar') || ($request->input('estado') === 'Cancelada');

        if ($tipo === 'virtual') {
            $cols = \Illuminate\Support\Facades\Schema::getColumnListing('virtual_consultations');
            $upd = ['status' => $esCancelar ? 'cancelled' : 'completed'];
            if ($obs !== null) {
                if (in_array('observations', $cols)) $upd['observations'] = $obs;
                elseif (in_array('notes', $cols)) $upd['notes'] = $obs;
                elseif (in_array('recommendations', $cols)) $upd['recommendations'] = $obs;
            }
            DB::table('virtual_consultations')->where('virtual_consultation_id', (int) $id)->update($upd);
        } else {
            $upd = ['status' => $esCancelar ? 'cancelled' : 'attended'];
            if ($obs !== null) $upd['observations'] = $obs;
            DB::table('in_person_appointments')->where('appointment_id', (int) $id)->update($upd);
        }

        return response()->json(['ok' => true]);
    } catch (\Throwable $e) {
        return response()->json(['ok' => false, 'error' => $e->getMessage()], 500);
    }
})->middleware('auth');


});

Route::get('/cuenta', function () {
    if (!Auth::check()) return redirect('/login');
    return view('cuenta');
});

/* Autenticación con base de datos MySQL */
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::post('/register', [AuthController::class, 'register']);

/* API Citas en MySQL */
Route::get('/api/citas', [CitaController::class, 'index']);
Route::post('/api/citas', [CitaController::class, 'store'])->middleware('auth');
Route::put('/api/citas/{id}', [CitaController::class, 'update']);
Route::delete('/api/citas/{id}', [CitaController::class, 'destroy']);

/* API Productos en MySQL */
Route::get('/api/productos', function () {
    $productos = \Illuminate\Support\Facades\DB::table('products as p')
        ->leftJoin('product_categories as pc', 'p.category_id', '=', 'pc.category_id')
        ->leftJoin('product_images as pi', function ($join) {
            $join->on('p.product_id', '=', 'pi.product_id')
                 ->where('pi.is_primary', '=', 1);
        })
        ->where('p.status', 1)
        ->where('p.price', '>=', 1000)
        ->select('p.*', 'pc.name as category_name', 'pi.url as raw_url')
        ->get()
        ->map(function ($p) {
            $ruta = $p->raw_url
                ?: \Illuminate\Support\Facades\DB::table('product_images')
                    ->where('product_id', $p->product_id)
                    ->value('url');

            $fullUrl = $ruta ? ltrim($ruta, '/') : '';

            $p->image_url = $fullUrl;
            $p->imagen    = $fullUrl;
            $p->image     = $fullUrl;
            $p->url       = $fullUrl;
            $p->foto      = $fullUrl;
            return $p;
        });

    return response()->json([
        'ok' => true,
        'productos' => $productos,
    ]);
});


Route::post('/api/productos', [ProductoController::class, 'store']);
Route::put('/api/productos/{id}', [ProductoController::class, 'update']);
Route::delete('/api/productos/{id}', [ProductoController::class, 'destroy']);
Route::post('/api/disponibilidad', [CitaController::class, 'guardarDisponibilidad'])->middleware('auth');
Route::post('/api/perfil-clinico', [CitaController::class, 'guardarPerfilClinico'])->middleware('auth');
Route::post('/api/atender-consulta', [CitaController::class, 'atenderConsulta'])->middleware('auth');
Route::post('/especialista/citas/{origen}/{id}/atender', [\App\Http\Controllers\EspecialistaCitaController::class, 'atender'])->middleware('auth');
Route::post('/especialista/citas/{origen}/{id}/cancelar', [\App\Http\Controllers\EspecialistaCitaController::class, 'cancelar'])->middleware('auth');
Route::post('/api/notificaciones/leer', [CitaController::class, 'leerNotificaciones'])->middleware('auth');
Route::post('/api/examenes/ordenar', [CitaController::class, 'ordenarExamen'])->middleware('auth');
Route::post('/api/examenes/resultado', [CitaController::class, 'guardarResultadoExamen'])->middleware('auth');
Route::post('/api/compras', [CitaController::class, 'registrarCompra'])->middleware('auth');
Route::get('/seguimiento-pedido/{order_number?}', [CitaController::class, 'verSeguimientoPedido'])->middleware('auth');
Route::post('/api/analisis-piel', [CitaController::class, 'guardarAnalisisPiel'])->middleware('auth');
Route::post('/api/citas/autorizar', [CitaController::class, 'autorizarCitaAdicional'])->middleware('auth');
