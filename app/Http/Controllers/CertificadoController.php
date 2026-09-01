<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCertificadoRequest;
use App\Http\Requests\UpdateCertificadoRequest;
use App\Models\Certificado;
use App\Models\Persona;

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

    public function store(StoreCertificadoRequest $request, Persona $persona)
    {
        $persona->capacitaciones()->create($request->validated());

        return redirect()->route('personas.capacitaciones.index', $persona)
            ->with('success', 'La capacitación se agregó correctamente.');
    }

    public function edit(Persona $persona, Certificado $certificado)
    {
        abort_unless($certificado->persona_id === $persona->id, 404);

        return view('capacitaciones.edit', compact('persona', 'certificado'));
    }

    public function update(UpdateCertificadoRequest $request, Persona $persona, Certificado $certificado)
    {
        abort_unless($certificado->persona_id === $persona->id, 404);

        $certificado->update($request->validated());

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
}