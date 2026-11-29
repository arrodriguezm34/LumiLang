<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manual de Usuario - LumiLang</title>
    <link rel="icon" href="{{ asset('img/LogoSinFondo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        .manual-contenido h1, .manual-contenido h2, .manual-contenido h3 {
            margin-top: 1.5rem;
            color: #0d6efd;
        }
        .manual-contenido table {
            width: 100%;
            margin: 1rem 0;
            border-collapse: collapse;
        }
        .manual-contenido th, .manual-contenido td {
            border: 1px solid #dee2e6;
            padding: 8px 12px;
        }
        .manual-contenido th {
            background-color: #f8f9fa;
        }
        .manual-contenido pre {
            background-color: #212529;
            color: #00ffff;
            padding: 15px;
            border-radius: 6px;
            overflow-x: auto;
        }
        .manual-contenido code {
            color: #d63384;
            font-weight: bold;
        }
        .manual-contenido pre code {
            color: #00ffff;
            font-weight: normal;
        }
    </style>
</head>
<body class="bg-light">
    <header class="bg-primary p-2 shadow-sm d-flex justify-content-between align-items-center px-4">
        <a href="{{ url('/') }}" class="btn btn-light btn-sm">Volver al Compilador</a>
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('img/LetrasSinFondo.png') }}" alt="Texto LumiLang" style="height: 40px;">
            <img src="{{ asset('img/LogoSinFondo.png') }}" alt="Logo LumiLang" style="height: 50px;">
        </div>
        <a href="{{ asset('Manual_de_Usuario.md') }}" download class="btn btn-outline-light btn-sm">Descargar .md</a>
    </header>

    <main class="container my-4">
        <div class="card shadow-sm p-4 manual-contenido">
            {!! $htmlManual !!}
        </div>
    </main>
</body>
</html>