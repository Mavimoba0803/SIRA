<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    private function vista($usuario = null, $error = null)
    {
        return view('usuario', [
            'usuario' => $usuario,
            'error'   => $error,
            'roles'   => Rol::all(),
        ]);
    }

    public function index()
    {
        return $this->vista();
    }

    public function buscar(Request $request)
    {
        $cedula = trim($request->query('cedula', ''));

        if ($cedula === '') {
            return $this->vista(null, 'Escribe un número de identificación para consultar.');
        }

        $usuario = Usuario::where('cedula', $cedula)->first();

        if (!$usuario) {
            return $this->vista(null, 'Usuario no encontrado. Puedes registrarlo con Guardar.');
        }

        return $this->vista($usuario);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cedula'   => 'required|max:15|unique:usuario,cedula',
            'apellido' => 'required',
            'nombres'  => 'required',
            'email'    => 'required|email',
            'celular'  => 'required',
            'id_rol'   => 'required',
            'clave'    => 'required|min:6',
        ]);

        $datos['clave'] = Hash::make($datos['clave']);

        Usuario::create($datos);
        $this->auditar('Creó usuario');

        return redirect()->route('usuario.buscar', ['cedula' => $datos['cedula']])
            ->with('success', 'Usuario agregado con éxito');
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        $datos = $request->validate([
            'cedula'   => 'required|max:15|unique:usuario,cedula,' . $id . ',idUsuario',
            'apellido' => 'required',
            'nombres'  => 'required',
            'email'    => 'required|email',
            'celular'  => 'required',
            'id_rol'   => 'required',
            'clave'    => 'nullable|min:6',
        ]);

        // Si la clave viene vacía, se conserva la que ya tenía
        if (!empty($datos['clave'])) {
            $datos['clave'] = Hash::make($datos['clave']);
        } else {
            unset($datos['clave']);
        }

        $usuario->update($datos);
        $this->auditar('Editó usuario');

        return redirect()->route('usuario.buscar', ['cedula' => $datos['cedula']])
            ->with('success', 'Usuario actualizado con éxito');
    }

    public function destroy($id)
    {
        try {
            Usuario::findOrFail($id)->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('usuario.index')
                ->withErrors(['No se puede eliminar: el usuario tiene registros asociados (auditoría, etc.).']);
        }

        $this->auditar('Eliminó usuario');

        return redirect()->route('usuario.index')->with('success', 'Usuario eliminado con éxito');
    }

    private function auditar($accion)
    {
        Auditoria::create([
            'codigo_auditoria'   => 'AUD-' . rand(100, 999),
            'fecha_modificacion' => now()->toDateString(),
            'campo_modificado'   => $accion,
            'idUsuario'          => auth()->id() ?? 1,
            'id_novedad'         => null,
        ]);
    }
}