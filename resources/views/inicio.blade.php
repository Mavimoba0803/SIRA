@extends('layouts.app')
@section('title','SIRA')
@section('content')
    
<section id="nosotros" class="hero">
    <div class="hero-img">
        <img src="{{ asset('img/armasiras.jpg') }}" alt="Sistema SIRA">
    </div>

    <div class="hero-text">
        <h1>Bienvenido a SIRA</h1>
        <p>Sistema de Inventario y Revista de Armamento diseñado para optimizar el control, registro y seguimiento del armamento dentro de la organización</p>
    </div>
</section>

<main class="servicios">
    <h2>Sistema de Inventario y Revista de Armamento</h2>
    <div class="tarjetas">
        <div class="tarjeta">
            <img src="{{ asset('img/inventarioarmamento.jpg') }}" alt="inventario-de-armamento">
            <h3>Inventario de Armamento</h3>
            <p>Permite registrar, consultar y actualizar la información del armamento disponible en la organización, manteniendo un control detallado y actualizado</p>
        </div>

        <div class="tarjeta">
            <img src="{{ asset('img/impronta.jpg') }}" alt="impronta">
            <h3>Toma de improntas Digitales</h3>
            <p>Registro fotográfico de las improntas del armamento para garantizar trazabilidad, verificación y respaldo digital de cada arma</p>
        </div>

        <div class="tarjeta">
            <img src="{{ asset('img/novedades.jpg') }}" alt="novedades">
            <h3>Reporte de novedades</h3>
            <p>Permite informar cambios o inconsistencias como modificaciones en seriales, estado del arma o solicitudes de mantenimiento</p>
        </div>

        <div class="tarjeta">
            <img src="{{ asset('img/revista.jpg') }}" alt="revista">
            <h3>Control de Revista de Armamento</h3>
            <p>Facilita el seguimiento de las revistas realizadas por los supervisores, asegurando que el armamento sea verificado periódicamente</p>
        </div>
    </div>
</main>

@endsection