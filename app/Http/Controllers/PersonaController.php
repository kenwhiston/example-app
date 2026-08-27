<?php

namespace App\Http\Controllers;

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

    public function store(Request $request)
    {
        $datos = $this->validarPersona($request);

        Persona::create($datos);

        return redirect()->route('personas.index')->with('success', 'La persona se agregó correctamente.');
    }

    public function edit(Persona $persona)
    {
        return view('personas.edit', compact('persona'));
    }

    public function update(Request $request, Persona $persona)
    {
        $persona->update($this->validarPersona($request));

        return redirect()->route('personas.index')->with('success', 'Los datos se actualizaron correctamente.');
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();

        return redirect()->route('personas.index')->with('success', 'La persona se eliminó correctamente.');
    }

    private function validarPersona(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
        ]);
    }
}