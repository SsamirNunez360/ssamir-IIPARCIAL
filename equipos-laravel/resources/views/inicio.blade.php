@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <h1>Bienvenido, {{ auth()->user()->name }}</h1>
    <p>Sesión iniciada correctamente.</p>
@endsection