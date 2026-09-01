<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePersonaRequest;
use App\Http\Requests\UpdatePersonaRequest;
use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->string('buscar')->trim()->toString();

        $personas = Persona::query()
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($query) use ($buscar) {
                    $query->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('apellidos', 'like', "%{$buscar}%")
                        ->orWhere('email', 'like', "%{$buscar}%")
                        ->orWhere('telefono', 'like', "%{$buscar}%");
                });
            })
            ->latest()
            ->get();

        return view('personas.index', compact('personas', 'buscar'));
    }

    public function create()
    {
        return view('personas.create');
    }

    public function store(StorePersonaRequest $request)
    {
        Persona::create($request->validated());

        return redirect()->route('personas.index')->with('success', 'La persona se agregó correctamente.');
    }

    public function edit(Persona $persona)
    {
        return view('personas.edit', compact('persona'));
    }

    public function update(UpdatePersonaRequest $request, Persona $persona)
    {
        $persona->update($request->validated());

        return redirect()->route('personas.index')->with('success', 'Los datos se actualizaron correctamente.');
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();

        return redirect()->route('personas.index')->with('success', 'La persona se eliminó correctamente.');
    }
}