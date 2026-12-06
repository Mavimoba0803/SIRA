<?php

use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\Puesto;
use App\Models\Regional;
use App\Models\Rol;
use App\Models\TipoArma;
use App\Models\TipoNovedad;

/*
 * Cada módulo sencillo (cliente, puesto, regional...) se define aquí.
 * El primer campo es el que se usa para Buscar.
 */
return [

    'cliente' => [
        'titulo'   => 'Gestión de Clientes',
        'singular' => 'cliente',
        'modelo'   => Cliente::class,
        'tabla'    => 'cliente',
        'pk'       => 'idCliente',
        'buscar'   => 'nit_cliente',
        'campos'   => [
            ['name' => 'nit_cliente',    'label' => 'NIT',                  'max' => 15],
            ['name' => 'razon_social',   'label' => 'Razón social',         'max' => 80],
            ['name' => 'ubicacion_ppal', 'label' => 'Ubicación principal',  'max' => 30],
        ],
    ],

    'puesto' => [
        'titulo'   => 'Gestión de Puestos',
        'singular' => 'puesto',
        'modelo'   => Puesto::class,
        'tabla'    => 'puesto',
        'pk'       => 'idPuesto',
        'buscar'   => 'nombre_puesto',
        'repetible' => true,
        'campos'   => [
            ['name' => 'nombre_puesto',    'label' => 'Nombre del puesto', 'max' => 20],
            ['name' => 'ubicacion_puesto', 'label' => 'Ubicación',         'max' => 50],
            ['name' => 'id_cliente',       'label' => 'Cliente',
             'select' => ['modelo' => Cliente::class, 'valor' => 'idCliente', 'texto' => 'razon_social']],
            ['name' => 'id_ciudad',        'label' => 'Ciudad',
             'select' => ['modelo' => Ciudad::class, 'valor' => 'id_Ciudad', 'texto' => 'nombre_ciudad']],
        ],
    ],

    'regional' => [
        'titulo'   => 'Gestión de Regionales',
        'singular' => 'regional',
        'modelo'   => Regional::class,
        'tabla'    => 'regional',
        'pk'       => 'id_Regional',
        'buscar'   => 'codigo_reg',
        'campos'   => [
            ['name' => 'codigo_reg', 'label' => 'Código',          'max' => 5],
            ['name' => 'nombre_reg', 'label' => 'Nombre regional', 'max' => 60],
            ['name' => 'codigo_desde', 'label' => 'Código inicial de ciudades (ej. 1000)', 'numerico' => true],
            ['name' => 'codigo_hasta', 'label' => 'Código final de ciudades (ej. 1999)',   'numerico' => true],
        ],
    ],

    'ciudad' => [
        'titulo'   => 'Gestión de Ciudades',
        'singular' => 'ciudad',
        'modelo'   => Ciudad::class,
        'tabla'    => 'ciudad',
        'pk'       => 'id_Ciudad',
        'buscar'   => 'nombre_ciudad',
        'campos'   => [
            ['name' => 'nombre_ciudad', 'label' => 'Nombre ciudad', 'max' => 80],
            ['name' => 'id_regional',   'label' => 'Regional',
             'select' => ['modelo' => Regional::class, 'valor' => 'id_Regional', 'texto' => 'nombre_reg']],
            ['name' => 'codigo_ciudad', 'label' => 'Código (se asigna solo)', 'auto' => true],
        ],
    ],

    'tipoarma' => [
        'titulo'   => 'Gestión de Tipos de Arma',
        'singular' => 'tipo de arma',
        'modelo'   => TipoArma::class,
        'tabla'    => 'tipo_arma',
        'pk'       => 'idTipo_arma',
        'buscar'   => 'nombre_Tipoarma',
        'campos'   => [
            ['name' => 'nombre_Tipoarma', 'label' => 'Tipo de arma', 'max' => 45],
        ],
    ],

    'tiponovedad' => [
        'titulo'   => 'Gestión de Tipos de Novedad',
        'singular' => 'tipo de novedad',
        'modelo'   => TipoNovedad::class,
        'tabla'    => 'tipo_novedad',
        'pk'       => 'idTipo_novedad',
        'buscar'   => 'nombre_Tiponovedad',
        'campos'   => [
            ['name' => 'nombre_Tiponovedad', 'label' => 'Tipo de novedad', 'max' => 45],
        ],
    ],

    'rol' => [
        'titulo'   => 'Gestión de Roles',
        'singular' => 'rol',
        'modelo'   => Rol::class,
        'tabla'    => 'rol',
        'pk'       => 'id_rol',
        'buscar'   => 'tipo_rol',
        'campos'   => [
            ['name' => 'tipo_rol', 'label' => 'Nombre del rol', 'max' => 20],
        ],
    ],
];