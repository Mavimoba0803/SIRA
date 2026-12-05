<?php

namespace App\Http\Controllers;

use App\Support\Sira;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CatalogoController extends Controller
{
    private function cfg($modulo): array
    {
        $c = config('catalogos.' . $modulo);
        abort_if(!$c, 404);
        return $c;
    }

    private function opciones(array $c): array
    {
        $ops = [];
        foreach ($c['campos'] as $campo) {
            if (isset($campo['select'])) {
                $s = $campo['select'];
                $ops[$campo['name']] = $s['modelo']::orderBy($s['texto'])->pluck($s['texto'], $s['valor'])->all();
            }
        }
        return $ops;
    }

    private function reglas(array $c, $id = null): array
    {
        $reglas = [];
        foreach ($c['campos'] as $campo) {
            $r = ['required'];
            if (isset($campo['max'])) {
                $r[] = 'max:' . $campo['max'];
            }
            if (isset($campo['select'])) {
                $r[] = 'exists:' . (new $campo['select']['modelo'])->getTable() . ',' . $campo['select']['valor'];
            }
            if ($campo['name'] === $c['buscar']) {
                $r[] = Rule::unique($c['tabla'], $campo['name'])->ignore($id, $c['pk']);
            }
            $reglas[$campo['name']] = $r;
        }
        return $reglas;
    }

    private function nombres(array $c): array
    {
        return collect($c['campos'])->pluck('label', 'name')->all();
    }

    private function vista($modulo, $registro = null, $error = null)
    {
        $c = $this->cfg($modulo);
        return view('catalogo', [
            'modulo'   => $modulo,
            'c'        => $c,
            'registro' => $registro,
            'error'    => $error,
            'filas'    => $c['modelo']::orderBy($c['pk'])->get(),
            'opciones' => $this->opciones($c),
        ]);
    }

    public function index(Request $request, $modulo)
    {
        $c = $this->cfg($modulo);
        $q = trim($request->query('q', ''));

        if ($q === '') {
            return $this->vista($modulo);
        }

        $registro = $c['modelo']::where($c['buscar'], $q)->first();

        if (!$registro) {
            return $this->vista($modulo, null, 'No encontrado. Puedes registrarlo con Guardar.');
        }

        return $this->vista($modulo, $registro);
    }

    public function store(Request $request, $modulo)
    {
        $c = $this->cfg($modulo);
        $datos = $request->validate($this->reglas($c), [], $this->nombres($c));

        $c['modelo']::create($datos);
        Sira::auditar('Creó ' . $c['singular']);

        return redirect()->route('catalogo.index', ['modulo' => $modulo, 'q' => $datos[$c['buscar']]])
            ->with('success', 'Registro agregado con éxito');
    }

    public function update(Request $request, $modulo, $id)
    {
        $c = $this->cfg($modulo);
        $registro = $c['modelo']::findOrFail($id);
        $datos = $request->validate($this->reglas($c, $id), [], $this->nombres($c));

        $registro->update($datos);
        Sira::auditar('Editó ' . $c['singular']);

        return redirect()->route('catalogo.index', ['modulo' => $modulo, 'q' => $datos[$c['buscar']]])
            ->with('success', 'Registro actualizado con éxito');
    }

    public function destroy($modulo, $id)
    {
        $c = $this->cfg($modulo);

        try {
            $c['modelo']::findOrFail($id)->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('catalogo.index', ['modulo' => $modulo])
                ->withErrors(['No se puede eliminar: tiene registros asociados.']);
        }

        Sira::auditar('Eliminó ' . $c['singular']);

        return redirect()->route('catalogo.index', ['modulo' => $modulo])
            ->with('success', 'Registro eliminado con éxito');
    }
}
