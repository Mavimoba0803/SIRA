<?php

namespace App\Http\Controllers;

class MenuController extends Controller
{
    private function pagina(string $titulo, array $tarjetas)
    {
        // cada tarjeta: [texto, imagen, url]
        return view('submenu', compact('titulo', 'tarjetas'));
    }

    public function admin()
    {
        return $this->pagina('Gestión Administrador', [
            ['Gestión Usuario',         'gestionusuario.jpg',     route('usuario.index')],
            ['Gestión de Roles',        'gestionroles.jpg',       route('catalogo.index', ['modulo' => 'rol'])],
            ['Gestión Tipo de Arma',    'gestiontipoarma.jpg',    route('catalogo.index', ['modulo' => 'tipoarma'])],
            ['Gestión Tipo de Novedad', 'gestiontiponovedad.jpg', route('catalogo.index', ['modulo' => 'tiponovedad'])],
            ['Gestión Cliente',         'gestioncliente.jpg',     route('catalogo.index', ['modulo' => 'cliente'])],
            ['Gestión Puestos',         'gestionpuesto.jpg',      route('catalogo.index', ['modulo' => 'puesto'])],
            ['Gestión Regional',        'gestionregional.jpg',    route('catalogo.index', ['modulo' => 'regional'])],
            ['Gestión Ciudad',          'gestionciudad.jpg',      route('catalogo.index', ['modulo' => 'ciudad'])],
            ['Gestión de Auditoría',    'gestionauditoria.jpg',   route('auditoria.index')],
            ['Gestión Armamento', 'gestioninventario.jpg', route('arma.index')]
        ]);
    }

public function inventario()
{
    return $this->pagina('Inventario', [
        ['Consultar Inventario', 'consultarinventario.jpg', route('inventario.index')],
    ]);
}
    public function revista()
    {
        return $this->pagina('Revista Armamento', [
            ['Registrar Revista', 'registrarevista.jpg', route('revista.index')],
            ['Consultar Revista', 'consultarevista.jpg', route('revista.consulta')],
        ]);
    }

    public function novedades()
    {
        return $this->pagina('Novedades', [
            ['Registrar novedad',   'registranovedad.jpg',  route('novedad.crear')],
            ['Consultar novedades', 'revisarnovedad.jpg', route('novedad.index')],
        ]);
    }

    public function reportes()
    {
        return view('reportes', [
            'ciudades' => \App\Models\Ciudad::orderBy('nombre_ciudad')->get(),
            'mes'      => now()->format('Y-m'),
        ]);
    }
}
