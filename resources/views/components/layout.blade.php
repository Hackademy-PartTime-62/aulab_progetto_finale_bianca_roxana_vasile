<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>The Aulab Post</title>

    {{-- Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- Navbar --}}
    <x-navbar />

    {{-- Messaggi di sessione --}}
    @if(session('message'))
        <div class="container mt-3">
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        </div>
    @endif

    {{-- Contenuto pagina --}}
    <main class="flex-grow-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <x-footer />

</body>
</html>
