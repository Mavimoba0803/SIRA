<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIRA')</title>
    <link rel="icon" href="{{ asset('img/logoblanco.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <header>
        <div class="logo">
            <img src="{{ asset('img/logoblanco.jpg') }}" alt="Logo empresa">
        </div>
        <div class="header-right">
            <a href="{{ route('login') }}" class="btn-login">Iniciar sesión</a>
        </div>
    </header>

    @yield('content')

    <footer class="footerpg">
        <div class="footer-contact">
            <h4>Contacto</h4>
            <p>Dirección: Colombia, Risaralda- Pereira Avenida 30 de Agosto 48-42</p>
            <p>Teléfono: 318 770 0000</p>
            <p>Correo electrónico: mavimoba0000@gmail.com</p>
            <p>Proyecto académico ADSO 33 FICHA 3186699</p>
            <p>María Victoria Moreno Bautista - María Juliana Vallejo Bravo</p>
        </div>

        <div class="footer-social">
            <div class="social">
                <a href="#">F</a>
                <a href="#">I</a>
                <a href="#">T</a>
            </div>
        </div>
    </footer>

</body>
</html>