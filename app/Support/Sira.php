<?php

namespace App\Support;

use App\Models\Auditoria;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;

class Sira
{
    /** Devuelve un mes válido 'YYYY-MM' (por defecto el mes actual). */
    public static function mes($mes): string
    {
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $mes) ? $mes : now()->format('Y-m');
    }

    public static function usuarioActual(): ?Usuario
    {
        $id = session('usuario_id');
        return $id ? Usuario::find($id) : null;
    }

    public static function auditar(string $accion, $idNovedad = null): void
    {
        Auditoria::create([
            'codigo_auditoria'   => 'AUD-' . rand(100, 999),
            'fecha_modificacion' => now()->toDateString(),
            'campo_modificado'   => $accion,
            'idUsuario'          => session('usuario_id') ?? 1,
            'id_novedad'         => $idNovedad,
        ]);
    }

    /**
     * Guarda la "foto" del mes actual: en qué puesto está cada arma este mes y su revista.
     * Solo toca las filas del mes actual; los meses anteriores quedan como estaban.
     */
    public static function sincronizar(): void
    {
        $mes = now()->format('Y-m');

        DB::statement(
            "INSERT INTO inventario_armamento (mes, fecha, id_Arma, id_puesto, id_Revista)
             SELECT ?, ?, a.idArma, a.id_puesto,
                    (SELECT MAX(r.idRevista) FROM revista r
                      WHERE r.id_arma = a.idArma AND DATE_FORMAT(r.fechahora_revista, '%Y-%m') = ?)
               FROM arma a
             ON DUPLICATE KEY UPDATE
                    id_puesto  = VALUES(id_puesto),
                    id_Revista = VALUES(id_Revista),
                    fecha      = VALUES(fecha)",
            [$mes, now()->toDateString(), $mes]
        );
    }

    /** Inventario del mes: dónde estaba cada arma ese mes y si fue revisada. */
    public static function armas($ciudadId, string $mes, $regionalId = null)
    {
        if ($mes === now()->format('Y-m')) {
            self::sincronizar();
        }

        return DB::table('inventario_armamento as ia')
            ->join('arma', 'arma.idArma', '=', 'ia.id_Arma')
            ->join('puesto', 'puesto.idPuesto', '=', 'ia.id_puesto')
            ->join('cliente', 'cliente.idCliente', '=', 'puesto.id_cliente')
            ->join('ciudad', 'ciudad.id_Ciudad', '=', 'puesto.id_ciudad')
            ->leftJoin('tipo_arma', 'tipo_arma.idTipo_arma', '=', 'arma.id_Tipoarma')
            ->leftJoin('revista', 'revista.idRevista', '=', 'ia.id_Revista')
            ->where('ia.mes', $mes)
            ->when($ciudadId, fn ($q) => $q->where('ciudad.id_Ciudad', $ciudadId))
            ->when($regionalId, fn ($q) => $q->where('ciudad.id_regional', $regionalId))
            ->select(
                'arma.idArma', 'arma.serial', 'arma.calibre',
                'tipo_arma.nombre_Tipoarma as tipo',
                'puesto.nombre_puesto as puesto',
                'cliente.razon_social as cliente',
                'ciudad.nombre_ciudad as ciudad',
                'revista.idRevista', 'revista.fechahora_revista'
            )
            ->orderBy('ciudad.nombre_ciudad')
            ->orderBy('cliente.razon_social')
            ->orderBy('arma.serial')
            ->get();
    }

    /** Revistas hechas en un mes (y ciudad opcional). */
    public static function revistas($ciudadId, string $mes, $regionalId = null)
    {
        [$anio, $m] = explode('-', $mes);

        return DB::table('revista')
            ->join('arma', 'arma.idArma', '=', 'revista.id_arma')
            ->leftJoin('usuario', 'usuario.idUsuario', '=', 'revista.idusuario')
            ->leftJoin('puesto', 'puesto.idPuesto', '=', 'revista.id_puesto')
            ->leftJoin('cliente', 'cliente.idCliente', '=', 'puesto.id_cliente')
            ->leftJoin('ciudad', 'ciudad.id_Ciudad', '=', 'puesto.id_ciudad')
            ->whereYear('revista.fechahora_revista', $anio)
            ->whereMonth('revista.fechahora_revista', $m)
            ->when($ciudadId, fn ($q) => $q->where('ciudad.id_Ciudad', $ciudadId))
            ->when($regionalId, fn ($q) => $q->where('ciudad.id_regional', $regionalId))
            ->select(
                'revista.idRevista', 'revista.fechahora_revista', 'revista.aseo_arma',
                'revista.municion', 'revista.observaciones', 'revista.impronta_img',
                'arma.serial',
                'puesto.nombre_puesto as puesto',
                'cliente.razon_social as cliente',
                'ciudad.nombre_ciudad as ciudad',
                'usuario.nombres', 'usuario.apellido'
            )
            ->orderByDesc('revista.fechahora_revista')
            ->get();
    }

    public static function novedades($estado = null, $mes = null)
    {
        return DB::table('novedad')
            ->join('arma', 'arma.idArma', '=', 'novedad.id_Arma')
            ->leftJoin('tipo_novedad', 'tipo_novedad.idTipo_novedad', '=', 'novedad.idTipo_novedad')
            ->leftJoin('usuario', 'usuario.idUsuario', '=', 'novedad.idUsuario')
            ->leftJoin('puesto', 'puesto.idPuesto', '=', 'arma.id_puesto')
            ->when($estado, fn ($q) => $q->where('novedad.estado', $estado))
            ->when($mes, function ($q) use ($mes) {
                [$anio, $m] = explode('-', $mes);
                $q->whereYear('novedad.fecha', $anio)->whereMonth('novedad.fecha', $m);
            })
            ->select(
                'novedad.id_novedad', 'novedad.estado', 'novedad.descripcion', 'novedad.fecha',
                'arma.serial',
                'tipo_novedad.nombre_Tiponovedad as tipo',
                'puesto.nombre_puesto as puesto',
                'usuario.nombres', 'usuario.apellido'
            )
            ->orderByDesc('novedad.id_novedad')
            ->get();
    }

    public static function auditorias($fecha = null, $texto = null, $mes = null)
    {
        return DB::table('auditoria')
            ->leftJoin('usuario', 'usuario.idUsuario', '=', 'auditoria.idUsuario')
            ->when($fecha, fn ($q) => $q->where('auditoria.fecha_modificacion', $fecha))
            ->when($texto, fn ($q) => $q->where('auditoria.campo_modificado', 'like', '%' . $texto . '%'))
            ->when($mes, function ($q) use ($mes) {
                [$anio, $m] = explode('-', $mes);
                $q->whereYear('auditoria.fecha_modificacion', $anio)->whereMonth('auditoria.fecha_modificacion', $m);
            })
            ->select(
                'auditoria.id_Auditoria', 'auditoria.codigo_auditoria', 'auditoria.fecha_modificacion',
                'auditoria.campo_modificado', 'auditoria.id_novedad',
                'usuario.nombres', 'usuario.apellido'
            )
            ->orderByDesc('auditoria.id_Auditoria')
            ->limit(300)
            ->get();
    }
}
