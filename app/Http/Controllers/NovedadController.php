<?php

namespace App\Http\Controllers;

use App\Models\Novedad;
use App\Models\TipoNovedad;
use App\Support\Sira;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NovedadController extends Controller
{
    // Roles que pueden marcar una novedad como gestionada: 1 = Administrador, 3 = Encargado Logística
    private const ROLES_GESTION = [1, 3];

    public function index(Request $request)
    {
        $estado = $request->query('estado');
        $usuario = Sira::usuarioActual();

        return view('novedad', [
            'estado'          => $estado,
            'novedades'       => Sira::novedades($estado),
            'puedeGestionar'  => $usuario && in_array($usuario->id_rol, self::ROLES_GESTION),
        ]);
    }

    public function crear()
    {
        $armas = DB::table('arma')
            ->join('puesto', 'puesto.idPuesto', '=', 'arma.id_puesto')
            ->join('cliente', 'cliente.idCliente', '=', 'puesto.id_cliente')
            ->select('arma.idArma', 'arma.serial', 'puesto.nombre_puesto as puesto', 'cliente.razon_social as cliente')
            ->orderBy('arma.serial')
            ->get();

        return view('novedad_form', [
            'armas' => $armas,
            'tipos' => TipoNovedad::orderBy('nombre_Tiponovedad')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_Arma'        => 'required|exists:arma,idArma',
            'idTipo_novedad' => 'required|exists:tipo_novedad,idTipo_novedad',
            'descripcion'    => 'required|max:200',
        ]);

        $novedad = Novedad::create([
            'estado'         => 'Pendiente',
            'idUsuario'      => session('usuario_id'),
            'id_Arma'        => $datos['id_Arma'],
            'idTipo_novedad' => $datos['idTipo_novedad'],
            'descripcion'    => $datos['descripcion'],
            'fecha'          => now()->toDateString(),
        ]);

        Sira::auditar('Registró novedad', $novedad->id_novedad);

        return redirect()->route('novedad.index')->with('success', 'Novedad registrada con éxito');
    }

    public function gestionar($id)
    {
        $usuario = Sira::usuarioActual();

        if (!$usuario || !in_array($usuario->id_rol, self::ROLES_GESTION)) {
            return back()->withErrors(['Solo Logística o Administración pueden gestionar novedades.']);
        }

        $novedad = Novedad::findOrFail($id);
        $novedad->update(['estado' => 'Gestionada']);
        Sira::auditar('Gestionó novedad', $novedad->id_novedad);

        return back()->with('success', 'Novedad marcada como gestionada');
    }
}
