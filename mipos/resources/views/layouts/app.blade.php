<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'mipos')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <nav class="bg-slate-900 px-6 py-4 text-white">
        <a href="{{ route('dashboard') }}" class="font-bold">mipos</a>
        <a href="{{ route('productos.index') }}" class="ml-6">Productos</a>
        <form method="POST" action="{{ route('logout') }}" class="float-right">
            @csrf
            <button type="submit">Salir</button>
        </form>
    </nav>
    <main class="mx-auto max-w-6xl p-6">
        @if (session('status'))
            <div class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
