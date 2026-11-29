@extends('layouts.app')

@section('title', 'Registrar Equipo')

@section('content')
    <h1>Registrar Equipo</h1>

    <form action="{{ route('equipos.store') }}" method="POST">
        @csrf

        <label for="codigo">Código</label>
        <input id="codigo" name="codigo" type="text" maxlength="30"
               value="{{ old('codigo') }}" required>

        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" maxlength="100"
               value="{{ old('nombre') }}" required>

        <label for="marca">Marca</label>
        <input id="marca" name="marca" type="text" maxlength="80"
               value="{{ old('marca') }}" required>

        <label for="fecha_adquisicion">Fecha de adquisición</label>
        <input id="fecha_adquisicion" name="fecha_adquisicion" type="date"
               value="{{ old('fecha_adquisicion') }}" required>

        <label for="estado">Estado</label>
        <select id="estado" name="estado" required>
            <option value="">-- Seleccione un estado --</option>
            <option value="disponible" {{ old('estado') === 'disponible' ? 'selected' : '' }}>Disponible</option>
            <option value="asignado" {{ old('estado') === 'asignado' ? 'selected' : '' }}>Asignado</option>
            <option value="mantenimiento" {{ old('estado') === 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
        </select>

        <br>
        <button type="submit">Guardar equipo</button>
        <a href="{{ route('equipos.index') }}" style="margin-left: 1rem;">Cancelar</a>
    </form>
@endsection