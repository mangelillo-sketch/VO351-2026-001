<!DOCTYPE html>
<hmtl lang=it>
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
</head>
<body>

    <header>
        <h1>Game Library</h1>
        <nav>
            <a href="/">Home</a>
            <a href="/videogiochi">Videogiochi</a>
            <a href="/contatti">Contatti</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>GameLibrary - Il mio primo progetto Laravel</p>
    </footer>

</body>
</html>

{{-- @yield indica una zona del layout che verrà riempita da una pagina specifica. --}}