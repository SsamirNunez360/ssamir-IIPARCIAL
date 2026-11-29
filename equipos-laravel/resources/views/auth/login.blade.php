@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <h1>Iniciar sesión</h1>

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <label for="usuario">Usuario</label>
        <input id="usuario" name="usuario" type="text" value="{{ old('usuario') }}" required autofocus>

        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" required>

        <br>
        <button type="submit">Ingresar</button>
    </form>
@endsection