<?php

namespace App\Http\Controllers;

use App\Models\Certificado;
use App\Models\Persona;
use Illuminate\Http\Request;

class CertificadoController extends Controller
{
    public function index(Persona $persona)
    {
        $capacitaciones = $persona->capacitaciones()->latest('fecha')->get();

        return view('capacitaciones.index', compact('persona', 'capacitaciones'));
    }

    public function create(Persona $persona)
    {
        return view('capacitaciones.create', compact('persona'));
    }

    public function store(Request $request, Persona $persona)
    {
        $persona->capacitaciones()->create($this->validarCapacitacion($request));

        return redirect()->route('personas.capacitaciones.index', $persona)
            ->with('success', 'La capacitación se agregó correctamente.');
    }

    public function edit(Persona $persona, Certificado $certificado)
    {
        abort_unless($certificado->persona_id === $persona->id, 404);

        return view('capacitaciones.edit', compact('persona', 'certificado'));
    }

    public function update(Request $request, Persona $persona, Certificado $certificado)
    {
        abort_unless($certificado->persona_id === $persona->id, 404);

        $certificado->update($this->validarCapacitacion($request));

        return redirect()->route('personas.capacitaciones.index', $persona)
            ->with('success', 'La capacitación se actualizó correctamente.');
    }

    public function destroy(Persona $persona, Certificado $certificado)
    {
        abort_unless($certificado->persona_id === $persona->id, 404);

        $certificado->delete();

        return redirect()->route('personas.capacitaciones.index', $persona)
            ->with('success', 'La capacitación se eliminó correctamente.');
    }

    private function validarCapacitacion(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date'],
            'duracion' => ['required', 'string', 'max:100'],
        ]);
    }
}