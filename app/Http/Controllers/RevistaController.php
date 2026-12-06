<?php

namespace App\Http\Controllers;

use App\Models\Arma;
use App\Models\Ciudad;
use App\Models\Regional;
use App\Models\Revista;
use App\Support\Sira;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RevistaController extends Controller
{
    private function yaRevisada($idArma): bool
    {
        return Revista::where('id_arma', $idArma)
            ->whereYear('fechahora_revista', now()->year)
            ->whereMonth('fechahora_revista', now()->month)
            ->exists();
    }

    // Registrar: armas de la ciudad con su estado en el mes
    public function index(Request $request)
    {
        $regionalId = $request->query('regional');
        $ciudadId = $request->query('ciudad');
        $mes = Sira::mes($request->query('mes'));

        return view('revista', [
            'regionales' => Regional::orderBy('nombre_reg')->get(),
            'regionalId' => $regionalId,
            'ciudades' => Ciudad::when($regionalId, fn ($q) => $q->where('id_regional', $regionalId))
                                ->orderBy('nombre_ciudad')->get(),
            'ciudadId' => $ciudadId,
            'mes'      => $mes,
            'armas'    => Sira::armas($ciudadId, $mes, $regionalId),
            'esMesActual' => $mes === now()->format('Y-m'),
        ]);
    }

    public function crear($idArma)
    {
        $arma = DB::table('arma')
            ->join('puesto', 'puesto.idPuesto', '=', 'arma.id_puesto')
            ->join('cliente', 'cliente.idCliente', '=', 'puesto.id_cliente')
            ->leftJoin('tipo_arma', 'tipo_arma.idTipo_arma', '=', 'arma.id_Tipoarma')
            ->where('arma.idArma', $idArma)
            ->select('arma.idArma', 'arma.serial', 'arma.calibre',
                     'tipo_arma.nombre_Tipoarma as tipo',
                     'puesto.nombre_puesto as puesto', 'cliente.razon_social as cliente')
            ->first();

        abort_if(!$arma, 404);

        if ($this->yaRevisada($idArma)) {
            return redirect()->route('revista.index')
                ->withErrors(['Esta arma ya tiene revista en el mes actual.']);
        }

        return view('revista_form', compact('arma'));
    }

    public function store(Request $request, $idArma)
    {
        $datos = $request->validate([
            'aseo_arma'     => 'required|in:SI,NO',
            'municion'      => 'required|in:SI,NO',
            'observaciones' => 'nullable|max:100',
            'impronta'      => 'nullable|image|max:4096',
        ]);

        $arma = Arma::findOrFail($idArma);

        if ($this->yaRevisada($idArma)) {
            return redirect()->route('revista.index')
                ->withErrors(['Esta arma ya tiene revista en el mes actual.']);
        }

        $ruta = $request->hasFile('impronta')
            ? $request->file('impronta')->store('improntas', 'public')
            : null;

        Revista::create([
            'fechahora_revista' => now(),
            'aseo_arma'         => $datos['aseo_arma'],
            'municion'          => $datos['municion'],
            'observaciones'     => $datos['observaciones'] ?? null,
            'impronta_img'      => $ruta,
            'id_arma'           => $arma->idArma,
            'idusuario'         => session('usuario_id'),
            'id_puesto'         => $arma->id_puesto,
        ]);

        Sira::sincronizar();
        Sira::auditar('Registró revista');

        return redirect()->route('revista.index')->with('success', 'Revista registrada con éxito');
    }

    // Consultar: revistas ya hechas
    public function consulta(Request $request)
    {
        $regionalId = $request->query('regional');
        $ciudadId = $request->query('ciudad');
        $mes = Sira::mes($request->query('mes'));

        return view('revista_consulta', [
            'regionales' => Regional::orderBy('nombre_reg')->get(),
            'regionalId' => $regionalId,
            'ciudades' => Ciudad::when($regionalId, fn ($q) => $q->where('id_regional', $regionalId))
                                ->orderBy('nombre_ciudad')->get(),
            'ciudadId' => $ciudadId,
            'mes'      => $mes,
            'revistas' => Sira::revistas($ciudadId, $mes, $regionalId),
        ]);
    }
}
