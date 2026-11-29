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
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay equipos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection