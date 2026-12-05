<?php

namespace App\Http\Controllers;

use App\Support\Sira;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    // CSV con ; y BOM UTF-8 para que Excel (configuración regional de Colombia) lo abra bien
    private function csv(string $archivo, array $cabecera, $filas, callable $fila)
    {
        return response()->streamDownload(function () use ($cabecera, $filas, $fila) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $cabecera, ';');
            foreach ($filas as $f) {
                fputcsv($out, $fila($f), ';');
            }
            fclose($out);
        }, $archivo, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function revistas(Request $request)
    {
        $mes = Sira::mes($request->query('mes'));

        return $this->csv("revistas_$mes.csv",
            ['Fecha', 'Ciudad', 'Cliente', 'Puesto', 'Serial', 'Aseo', 'Munición', 'Observaciones', 'Supervisor'],
            Sira::revistas($request->query('ciudad'), $mes),
            fn ($r) => [$r->fechahora_revista, $r->ciudad, $r->cliente, $r->puesto, $r->serial,
                        $r->aseo_arma, $r->municion, $r->observaciones, trim($r->nombres . ' ' . $r->apellido)]
        );
    }

    public function inventario(Request $request)
    {
        $mes = Sira::mes($request->query('mes'));

        return $this->csv("inventario_$mes.csv",
            ['Mes', 'Ciudad', 'Cliente', 'Puesto', 'Serial', 'Tipo', 'Calibre', 'Revista', 'Fecha revista'],
            Sira::armas($request->query('ciudad'), $mes),
            fn ($a) => [$mes, $a->ciudad, $a->cliente, $a->puesto, $a->serial, $a->tipo, $a->calibre,
                        $a->idRevista ? 'Revisada' : 'Pendiente', $a->fechahora_revista]
        );
    }

    public function auditoria(Request $request)
    {
        $mes = Sira::mes($request->query('mes'));

        return $this->csv("auditoria_$mes.csv",
            ['Código', 'Fecha', 'Acción', 'Usuario', 'Novedad'],
            Sira::auditorias(null, null, $mes),
            fn ($a) => [$a->codigo_auditoria, $a->fecha_modificacion, $a->campo_modificado,
                        trim($a->nombres . ' ' . $a->apellido), $a->id_novedad]
        );
    }

    public function novedades(Request $request)
    {
        $mes = Sira::mes($request->query('mes'));

        return $this->csv("novedades_$mes.csv",
            ['Fecha', 'Serial', 'Puesto', 'Tipo', 'Descripción', 'Estado', 'Reportó'],
            Sira::novedades(null, $mes),
            fn ($n) => [$n->fecha, $n->serial, $n->puesto, $n->tipo, $n->descripcion, $n->estado,
                        trim($n->nombres . ' ' . $n->apellido)]
        );
    }
}
