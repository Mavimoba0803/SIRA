@extends('layouts.menu')

@section('title', 'SIRA - Reportes')

@section('content')

<div class="efforts">

    <h1>Reportes</h1>
    <p>Elige el mes (y la ciudad, si aplica) y descarga el reporte en Excel (CSV).</p>

    <form method="get" style="width: 100%; max-width: 700px;">
        <div class="form-row form-row--dos">
            <div class="field">
                <label for="ciudad">Ciudad (revistas e inventario):</label>
                <select id="ciudad" name="ciudad">
                    <option value="">Todas</option>
                    @foreach($ciudades as $ci)
                        <option value="{{ $ci->id_Ciudad }}">{{ $ci->nombre_ciudad }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="mes">Mes:</label>
                <input type="month" id="mes" name="mes" value="{{ $mes }}" required>
            </div>
        </div>

        <div class="menu-cards">
            <button type="submit" formaction="{{ route('reporte.revistas') }}" class="menu-card" style="border: 0; cursor: pointer; font-family: inherit;">
                <img src="{{ asset('img/reporterevistas.jpg') }}" class="icon" alt="Revistas"
                     onerror="this.onerror=null;this.src='{{ asset('img/logoblanco.jpg') }}'">
                Reporte Revistas
            </button>

            <button type="submit" formaction="{{ route('reporte.inventario') }}" class="menu-card" style="border: 0; cursor: pointer; font-family: inherit;">
                <img src="{{ asset('img/reporteinventario.jpg') }}" class="icon" alt="Inventario"
                     onerror="this.onerror=null;this.src='{{ asset('img/logoblanco.jpg') }}'">
                Reporte Inventario
            </button>

            <button type="submit" formaction="{{ route('reporte.auditoria') }}" class="menu-card" style="border: 0; cursor: pointer; font-family: inherit;">
                <img src="{{ asset('img/reporteauditoria.jpg') }}" class="icon" alt="Auditoría"
                     onerror="this.onerror=null;this.src='{{ asset('img/logoblanco.jpg') }}'">
                Reporte Auditoría
            </button>

            <button type="submit" formaction="{{ route('reporte.novedades') }}" class="menu-card" style="border: 0; cursor: pointer; font-family: inherit;">
                <img src="{{ asset('img/reportenovedades.jpg') }}" class="icon" alt="Novedades"
                     onerror="this.onerror=null;this.src='{{ asset('img/logoblanco.jpg') }}'">
                Reporte Novedades
            </button>
        </div>
    </form>

</div>

@endsection
