<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestión de Equipos')</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ccc; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: 0.5rem; text-align: left; }
        .alert-success { background: #d4edda; color: #155724; padding: 0.75rem; margin-bottom: 1rem; border-radius: 4px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 0.75rem; margin-bottom: 1rem; border-radius: 4px; }
        form.inline { display: inline; }
        label { display: block; margin-top: 0.75rem; font-weight: 600; }
        input, select { width: 100%; max-width: 400px; padding: 0.45rem; margin-top: 0.25rem; }
        button { margin-top: 1rem; padding: 0.5rem 1rem; cursor: pointer; }
    </style>
</head>
<body>
    @auth
    <header>
        <strong>Sistema de Equipos Informáticos</strong>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" style="margin-top:0;">Cerrar sesión ({{ auth()->user()->usuario }})</button>
        </form>
    </header>
    @endauth

    @if (session('exito'))
        <div class="alert-success">{{ session('exito') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul style="margin:0; padding-left:1.2rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</body>
</html>