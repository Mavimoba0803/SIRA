<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'clave' => 'required',
        ]);

        $usuario = Usuario::where('email', $request->email)->first();

        $valido = false;
        if ($usuario) {
            // Si la clave está cifrada se verifica con Hash; si es una clave vieja en texto plano, se compara directo
            $esHash = password_get_info($usuario->clave)['algo'] !== null;
            $valido = $esHash
                ? Hash::check($request->clave, $usuario->clave)
                : hash_equals((string) $usuario->clave, (string) $request->clave);
        }

        if ($valido) {
            $request->session()->regenerate();
            session(['usuario_id' => $usuario->idUsuario]);
            return redirect()->route('menu.index');
        }

        return back()->with('error', 'Correo o clave incorrectos')->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('usuario_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('inicio.index');
    }
}