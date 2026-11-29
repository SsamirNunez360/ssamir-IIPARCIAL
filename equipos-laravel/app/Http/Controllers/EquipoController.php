<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::orderBy('id', 'asc')->get();
        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        return view('equipos.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:30', 'unique:equipos,codigo'],
            'nombre' => ['required', 'string', 'max:100'],
            'marca' => ['required', 'string', 'max:80'],
            'fecha_adquisicion' => ['required', 'date', 'before_or_equal:today'],
            'estado' => ['required', Rule::in(['disponible', 'asignado', 'mantenimiento'])],
        ]);

        Equipo::create($datos);

        return redirect()
            ->route('equipos.index')
            ->with('exito', 'Equipo registrado correctamente.');
    }
}