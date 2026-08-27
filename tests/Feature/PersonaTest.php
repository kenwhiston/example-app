<?php

use App\Models\Persona;

test('muestra el formulario para registrar una persona', function () {
    $response = $this->get(route('personas.crear'));

    $response->assertOk()
        ->assertViewIs('personas.create');
});

test('muestra el formulario al visitar personas', function () {
    $response = $this->get(route('personas.index'));

    $response->assertOk()
        ->assertViewIs('personas.create');
});

test('muestra los datos enviados en la pantalla de confirmación', function () {
    $response = $this->post(route('personas.guardar'), [
        'nombre' => 'Ana',
        'apellidos' => 'García',
        'email' => 'ana@example.com',
        'telefono' => '600123123',
    ]);

    $response->assertOk()
        ->assertViewIs('personas.confirmacion')
        ->assertSee('Ana')
        ->assertSee('García')
        ->assertSee('ana@example.com')
        ->assertSee('600123123');

    $this->assertDatabaseHas('personas', [
        'nombre' => 'Ana',
        'apellidos' => 'García',
        'email' => 'ana@example.com',
        'telefono' => '600123123',
    ]);

    expect(Persona::count())->toBe(1);
});

test('valida los datos obligatorios de la persona', function () {
    $response = $this->from(route('personas.crear'))
        ->post(route('personas.guardar'), []);

    $response->assertRedirect(route('personas.crear'))
        ->assertSessionHasErrors(['nombre', 'apellidos', 'email']);
});