@extends('layouts.app')

@section('title', 'Listado de Equipos')

@section('content')
    <h1>Equipos Informáticos</h1>

    <p><a href="{{ route('equipos.create') }}">+ Registrar nuevo equipo</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Marca</th>
                <th>Fecha de adquisición</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->id }}</td>
                    <td>{{ $equipo->codigo }}</td>
                    <td>{{ $equipo->nombre }}</td>
                    <td>{{ $equipo->marca }}</td>
                    <td>{{ $equipo->fecha_adquisicion->format('Y-m-d') }}</td>
                    <td>{{ ucfirst($equipo->estado) }}</td>
                    <td>
                        <a href="{{ route('equipos.edit', $equipo->id) }}">Editar</a>

                        <form action="{{ route('equipos.destroy', $equipo->id) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('¿Está seguro de eliminar el equipo {{ $equipo->codigo }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="margin-top:0; margin-left:0.5rem;">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No hay equipos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection