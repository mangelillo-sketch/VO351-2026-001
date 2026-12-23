<!DOCTYPE html>
<html lang="it">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>

    {{-- Caricamento delle risorse CSS e JavaScript condivise. --}}
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])

</head>
<body>

    {{-- Intestazione condivisa dell'applicazione. --}}
    <header>
        <h1>PalestraPro</h1>
    </header>

    {{-- Contenuto dinamico fornito dalle singole view. --}}
    <main>
        @yield('content')
    </main>

    {{-- Piè di pagina condiviso dell'applicazione. --}}
    <footer>
        <p>Tutti i diritti sono riservati.</p>
    </footer>
</body>
</html>
