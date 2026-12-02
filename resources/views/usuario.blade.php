@extends('layouts.menu')

@section('title', 'SIRA - Gestión de Usuarios')

@section('content')

<div class="content formulario-gestionUsuario">
    <div class="form">

        <h1 class="form-title">Gestión de Usuarios</h1>

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif
        @if(!empty($error))
            <p style="color: #b7791f;">{{ $error }}</p>
        @endif
        @if($errors->any())
            <ul style="color: red; text-align: left;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        @endif

        <form class="user-form" id="formUsuario" action="{{ route('usuario.store') }}" method="post">
            @csrf
            <input type="hidden" name="_method" id="metodo" value="POST">

            <div class="field">
                <label for="cedula">Número de Identificación:</label>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <input type="text" id="cedula" name="cedula" maxlength="15" inputmode="numeric" autocomplete="off"
                           placeholder="Escribe para consultar o crear"
                           value="{{ old('cedula', $usuario->cedula ?? '') }}" required>
                    <button type="button" id="btnConsultar" class="btn-guardar" style="padding: 6px 14px; font-size: 0.9rem;">Consultar</button>
                </div>
            </div>

            <div class="field">
                <label for="nombres">Nombres completos:</label>
                <input type="text" id="nombres" name="nombres" autocomplete="given-name"
                       value="{{ old('nombres', $usuario->nombres ?? '') }}" required>
            </div>

            <div class="field">
                <label for="apellido">Apellidos completos:</label>
                <input type="text" id="apellido" name="apellido" autocomplete="family-name"
                       value="{{ old('apellido', $usuario->apellido ?? '') }}" required>
            </div>

            <div class="field">
                <label for="email">Correo electrónico:</label>
                <input type="email" id="email" name="email" autocomplete="email"
                       value="{{ old('email', $usuario->email ?? '') }}" required>
            </div>

            @php $rolSel = old('id_rol', $usuario->id_rol ?? null); @endphp

            <div class="form-row form-row--dos">
                <div class="field">
                    <label for="celular">Celular:</label>
                    <input type="tel" id="celular" name="celular" inputmode="numeric"
                           pattern="3[0-9]{9}" maxlength="10" autocomplete="tel-national"
                           title="Celular de 10 dígitos, por ejemplo 3001234567"
                           value="{{ old('celular', $usuario->celular ?? '') }}" required>
                </div>

                <div class="field">
                    <label for="id_rol">Cargo:</label>
                    <select id="id_rol" name="id_rol" required>
                        <option value="" disabled {{ $rolSel ? '' : 'selected' }}>Seleccione un cargo</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->getKey() }}" {{ $rolSel == $r->getKey() ? 'selected' : '' }}>
                                {{ $r->tipo_rol }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="clave">Contraseña{{ !empty($usuario) ? ' (déjala vacía para no cambiarla)' : '' }}:</label>
                <input type="password" id="clave" name="clave" minlength="6" autocomplete="new-password"
                       {{ empty($usuario) ? 'required' : '' }}>
            </div>

            <div class="form-actions" style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button type="submit" id="btnGuardar" class="btn-guardar" {{ !empty($usuario) ? 'disabled' : '' }}>Guardar</button>
                <button type="button" id="btnActualizar" class="btn-guardar" style="background-color: #2c5282;" {{ empty($usuario) ? 'disabled' : '' }}>Actualizar</button>
                <button type="button" id="btnEliminar" class="btn-guardar" style="background-color: #9b2c2c;" {{ empty($usuario) ? 'disabled' : '' }}>Eliminar</button>
                <button type="button" id="btnLimpiar" class="btn-guardar" style="background-color: #718096;">Limpiar</button>
            </div>
        </form>

    </div>
</div>

<script>
    const form = document.getElementById('formUsuario');
    const metodo = document.getElementById('metodo');

    // Consultar
    document.getElementById('btnConsultar').addEventListener('click', function () {
        const cedula = document.getElementById('cedula').value;
        window.location = "{{ route('usuario.buscar') }}?cedula=" + encodeURIComponent(cedula);
    });

    // Limpiar
    document.getElementById('btnLimpiar').addEventListener('click', function () {
        window.location = "{{ route('usuario.index') }}";
    });

    @if(!empty($usuario))
    // Actualizar
    document.getElementById('btnActualizar').addEventListener('click', function () {
        if (!form.reportValidity()) return;
        form.action = "{{ route('usuario.update', $usuario->idUsuario) }}";
        metodo.value = 'PUT';
        form.submit();
    });

    // Eliminar
    document.getElementById('btnEliminar').addEventListener('click', function () {
        if (!confirm('¿Seguro que quieres eliminar este usuario?')) return;
        form.action = "{{ route('usuario.destroy', $usuario->idUsuario) }}";
        metodo.value = 'DELETE';
        form.submit();
    });
    @endif
</script>

@endsection