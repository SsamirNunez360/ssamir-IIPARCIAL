@extends('layouts.app')

@section('title', 'Editar Equipo')

@section('content')
    <h1>Editar Equipo #{{ $equipo->id }}</h1>

    <form action="{{ route('equipos.update', $equipo->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="codigo">Código</label>
        <input id="codigo" name="codigo" type="text" maxlength="30"
               value="{{ old('codigo', $equipo->codigo) }}" required>

        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" maxlength="100"
               value="{{ old('nombre', $equipo->nombre) }}" required>

        <label for="marca">Marca</label>
        <input id="marca" name="marca" type="text" maxlength="80"
               value="{{ old('marca', $equipo->marca) }}" required>

        <label for="fecha_adquisicion">Fecha de adquisición</label>
        <input id="fecha_adquisicion" name="fecha_adquisicion" type="date"
               value="{{ old('fecha_adquisicion', $equipo->fecha_adquisicion->format('Y-m-d')) }}" required>

        <label for="estado">Estado</label>
        <select id="estado" name="estado" required>
            @php $estadoActual = old('estado', $equipo->estado); @endphp
            <option value="disponible" {{ $estadoActual === 'disponible' ? 'selected' : '' }}>Disponible</option>
            <option value="asignado" {{ $estadoActual === 'asignado' ? 'selected' : '' }}>Asignado</option>
            <option value="mantenimiento" {{ $estadoActual === 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
        </select>

        <br>
        <button type="submit">Actualizar equipo</button>
        <a href="{{ route('equipos.index') }}" style="margin-left: 1rem;">Cancelar</a>
    </form>
@endsection