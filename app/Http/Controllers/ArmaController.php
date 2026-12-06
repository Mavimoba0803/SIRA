<?php

namespace App\Http\Controllers;

use App\Models\Arma;
use App\Models\TipoArma;
use App\Models\Auditoria;
use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\Puesto;
use App\Support\Sira;
use Illuminate\Http\Request;

class ArmaController extends Controller
{
    private function vista($armas, $arma = null, $error = null)
    {
        return view('arma', [
            'armas'    => $armas,
            'arma'     => $arma,
            'error'    => $error,
            'tipos'    => TipoArma::all(),
            'clientes' => Cliente::orderBy('razon_social')->get(),
            'ciudades' => Ciudad::orderBy('nombre_ciudad')->get(),
            'puestos'  => Puesto::orderBy('nombre_puesto')->get(),
        ]);
    }

    public function index()
    {
        return $this->vista(collect());
    }

    public function buscar(Request $request)
    {
        $serial = trim($request->query('serial', ''));

        if ($serial === '') {
            return $this->vista(collect(), null, 'Escribe un serial para buscar.');
        }

        $armas = Arma::where('serial', 'like', '%' . $serial . '%')->get();

        if ($armas->isEmpty()) {
            return $this->vista($armas, null, 'Arma no encontrada. Puedes registrarla con Guardar.');
        }

        $arma = $armas->firstWhere('serial', $serial)
            ?? ($armas->count() === 1 ? $armas->first() : null);

        return $this->vista($armas, $arma);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'serial'      => 'required|max:8|unique:arma,serial',
            'calibre'     => 'required|max:5',
            'id_Tipoarma' => 'required',
            'id_puesto'   => 'required',
        ]);

        Arma::create($datos);
        Sira::sincronizar();
        $this->auditar('Creó arma');

        return redirect()->route('arma.buscar', ['serial' => $datos['serial']])
            ->with('success', 'Arma agregada con éxito');
    }

    public function update(Request $request, $id)
    {
        $arma = Arma::findOrFail($id);

        $datos = $request->validate([
            'serial'      => 'required|max:8|unique:arma,serial,' . $id . ',idArma',
            'calibre'     => 'required|max:5',
            'id_Tipoarma' => 'required',
            'id_puesto'   => 'required',
        ]);

        $arma->update($datos);
        Sira::sincronizar();
        $this->auditar('Editó arma');

        return redirect()->route('arma.buscar', ['serial' => $datos['serial']])
            ->with('success', 'Arma actualizada con éxito');
    }

    public function destroy($id)
    {
        try {
            Arma::findOrFail($id)->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('arma.index')
                ->withErrors(['No se puede eliminar: el arma tiene historial (inventario, revistas o novedades).']);
        }
        $this->auditar('Eliminó arma');

        return redirect()->route('arma.index')->with('success', 'Arma eliminada con éxito');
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
