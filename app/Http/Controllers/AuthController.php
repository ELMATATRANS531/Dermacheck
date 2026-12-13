<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $usuario = User::where('email', $request->email)->where('status', 1)->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password_hash)) {
            return back()->withErrors([
                'email' => 'Correo o contraseña incorrectos.',
            ])->onlyInput('email');
        }

        Auth::login($usuario, $request->boolean('remember'));
        $request->session()->regenerate();

        $rolNombre = DB::table('user_roles')
            ->join('roles', 'user_roles.role_id', '=', 'roles.role_id')
            ->where('user_roles.user_id', $usuario->user_id)
            ->value('roles.name') ?? 'paciente';

        return match (strtolower($rolNombre)) {
            'administrador' => redirect('/panel'),
            'dermatologo'   => redirect('/especialista'),
            default         => redirect('/cuenta'),
        };
    }

    public function register(Request $request)
    {
        $datos = $request->validate([
            'document_type'   => ['required', 'in:CC,TI,CE,PAS'],
            'document_number' => ['required', 'string', 'max:20', 'unique:users,document_number'],
            'first_name'      => ['required', 'string', 'max:60'],
            'last_name'       => ['required', 'string', 'max:60'],
            'email'           => ['required', 'email', 'max:100', 'unique:users,email'],
            'phone'           => ['nullable', 'string', 'max:20'],
            'password'        => ['required', 'min:6', 'confirmed'],
        ]);

        $usuario = User::create([
            'document_type'   => $datos['document_type'],
            'document_number' => $datos['document_number'],
            'first_name'      => $datos['first_name'],
            'last_name'       => $datos['last_name'],
            'email'           => $datos['email'],
            'phone'           => $datos['phone'] ?? null,
            'password_hash'   => Hash::make($datos['password']),
            'status'          => 1,
        ]);

        DB::table('user_roles')->insert([
            'user_id' => $usuario->user_id,
            'role_id' => 3,
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect('/cuenta');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
