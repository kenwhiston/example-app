<?php

use App\Models\Certificado;
use App\Models\Persona;

function crearPersonaParaCertificado(): Persona
{
    return Persona::create([
        'nombre' => 'Ana',
        'apellidos' => 'García',
        'email' => 'ana@example.com',
    ]);
}

test('la validación de la capacitación usa form request', function () {
    expect(class_exists(App\Http\Requests\StoreCertificadoRequest::class))
        ->toBeTrue()
        ->and(class_exists(App\Http\Requests\UpdateCertificadoRequest::class))
        ->toBeTrue();
});

test('muestra las capacitaciones de una persona', function () {
    $user = \App\Models\User::factory()->create();
    $persona = crearPersonaParaCertificado();
    $certificado = $persona->capacitaciones()->create([
        'nombre' => 'Laravel avanzado',
        'fecha' => '2026-08-20',
        'duracion' => '40 horas',
    ]);

    $response = $this->actingAs($user)->get(route('personas.capacitaciones.index', $persona));

    $response->assertOk()
        ->assertViewIs('capacitaciones.index')
        ->assertSee($certificado->nombre)
        ->assertSee('20/08/2026')
        ->assertSee($certificado->duracion);
});

test('registra una capacitación asociada a una persona', function () {
    $user = \App\Models\User::factory()->create();
    $persona = crearPersonaParaCertificado();

    $response = $this->actingAs($user)->post(route('personas.capacitaciones.guardar', $persona), [
        'nombre' => 'PHP moderno',
        'fecha' => '2026-08-21',
        'duracion' => '24 horas',
    ]);

    $response->assertRedirect(route('personas.capacitaciones.index', $persona));
    $this->assertDatabaseHas('certificados', [
        'persona_id' => $persona->id,
        'nombre' => 'PHP moderno',
    ]);
});

test('edita y elimina una capacitación de la persona correcta', function () {
    $user = \App\Models\User::factory()->create();
    $persona = crearPersonaParaCertificado();
    $certificado = $persona->capacitaciones()->create([
        'nombre' => 'HTML',
        'fecha' => '2026-08-20',
        'duracion' => '8 horas',
    ]);

    $this->actingAs($user)->get(route('personas.capacitaciones.editar', [$persona, $certificado]))
        ->assertOk()
        ->assertViewIs('capacitaciones.edit');

    $this->actingAs($user)->put(route('personas.capacitaciones.actualizar', [$persona, $certificado]), [
        'nombre' => 'HTML y CSS',
        'fecha' => '2026-08-22',
        'duracion' => '16 horas',
    ])->assertRedirect(route('personas.capacitaciones.index', $persona));

    $this->assertDatabaseHas('certificados', [
        'id' => $certificado->id,
        'nombre' => 'HTML y CSS',
    ]);

    $this->actingAs($user)->delete(route('personas.capacitaciones.eliminar', [$persona, $certificado]))
        ->assertRedirect(route('personas.capacitaciones.index', $persona));

    $this->assertDatabaseMissing('certificados', ['id' => $certificado->id]);
});

test('no permite manipular una capacitación de otra persona', function () {
    $user = \App\Models\User::factory()->create();
    $persona = crearPersonaParaCertificado();
    $otraPersona = Persona::create([
        'nombre' => 'Luis',
        'apellidos' => 'Pérez',
        'email' => 'luis@example.com',
    ]);
    $certificado = $persona->capacitaciones()->create([
        'nombre' => 'Seguridad',
        'fecha' => '2026-08-20',
        'duracion' => '8 horas',
    ]);

    $this->actingAs($user)->get(route('personas.capacitaciones.editar', [$otraPersona, $certificado]))
        ->assertNotFound();
});