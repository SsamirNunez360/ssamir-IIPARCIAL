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

    public function edit(int $id)
    {
        $equipo = Equipo::findOrFail($id);
        return view('equipos.edit', compact('equipo'));
    }

    public function update(Request $request, int $id)
    {
        $equipo = Equipo::findOrFail($id);

        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:30', Rule::unique('equipos', 'codigo')->ignore($equipo->id)],
            'nombre' => ['required', 'string', 'max:100'],
            'marca' => ['required', 'string', 'max:80'],
            'fecha_adquisicion' => ['required', 'date', 'before_or_equal:today'],
            'estado' => ['required', Rule::in(['disponible', 'asignado', 'mantenimiento'])],
        ]);

        $equipo->update($datos);

        return redirect()
            ->route('equipos.index')
            ->with('exito', 'Equipo actualizado correctamente.');
    }

    public function destroy(int $id)
    {
        $equipo = Equipo::findOrFail($id);
        $equipo->delete();

        return redirect()
            ->route('equipos.index')
            ->with('exito', 'Equipo eliminado correctamente.');
    }
}