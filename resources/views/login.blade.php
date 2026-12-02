<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión - SIRA</title>
    <link rel="icon" href="{{ asset('img/logoblanco.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="login-page">
    <div class="login-box">
        <div id="icono">
            <img src="{{ asset('img/logoazul.jpg') }}" alt="Logo empresa">
        </div>
        <h3 class="login-title">SIRA</h3>

        @if(session('error'))
            <p style="color: red;">{{ session('error') }}</p>
        @endif
        @if($errors->any())
            <ul style="color: red; text-align: left; font-size: 0.9rem;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('login.post') }}" method="post">
            @csrf
            <input class="form-control mb-3" type="email" name="email" placeholder="Correo electrónico" value="{{ old('email') }}" required>
            <input class="form-control mb-3" type="password" name="clave" placeholder="Contraseña" required>
            <button type="submit" class="btn btn-primary w-100">Ingresar</button>
        </form>

        <a href="/restablecer">Restablecer Contraseña</a>
    </div>
</body>
</html>