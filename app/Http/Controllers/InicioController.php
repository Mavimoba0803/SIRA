<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index()
    {
        $nombreProyecto = 'SIRA';

        $descripcion = 'Sistema de Inventario y Revista de Armamento diseñado para optimizar el control, registro y seguimiento del armamento dentro de la organización';

        $servicios = [
            [
                'titulo' => 'Inventario de Armamento',
                'texto'  => 'Permite registrar, consultar y actualizar la información del armamento disponible en la organización, manteniendo un control detallado y actualizado',
                'imagen' => 'img/inventarioarmamento.jpg'
            ],
            [
                'titulo' => 'Toma de improntas Digitales',
                'texto'  => 'Registro fotográfico de las improntas del armamento para garantizar trazabilidad, verificación y respaldo digital de cada arma',
                'imagen' => 'img/impronta.jpg'
            ],
            [
                'titulo' => 'Reporte de novedades',
                'texto'  => 'Permite informar cambios o inconsistencias como modificaciones en seriales, estado del arma o solicitudes de mantenimiento',
                'imagen' => 'img/novedades.jpg'
            ],
            [
                'titulo' => 'Control de Revista de Armamento',
                'texto'  => 'Facilita el seguimiento de las revistas realizadas por los supervisores, asegurando que el armamento sea verificado periódicamente',
                'imagen' => 'img/revista.jpg'
            ]
        ];

        return view('inicio', [
            'nombreProyecto' => $nombreProyecto,
            'descripcion'    => $descripcion,
            'servicios'      => $servicios
        ]);
    }
}
