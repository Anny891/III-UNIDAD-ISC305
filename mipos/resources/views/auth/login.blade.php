<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
</head>
<body>
<main>
    <h1>Iniciar sesión</h1>
    <p>Accede al proyecto mipos.</p>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Correo electrónico</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
        @error('email') <div>{{ $message }}</div> @enderror

        <label for="password">Contraseña</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">
        @error('password') <div>{{ $message }}</div> @enderror

        <label><input type="checkbox" name="remember" value="1"> Recordarme</label>
        <button type="submit">Entrar</button>
    </form>
</main>
</body>
</html>
