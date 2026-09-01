<?php

use App\Models\Persona;

test('muestra el listado de personas como pantalla principal', function () {
    $persona = Persona::create([
        'nombre' => 'Ana',
        'apellidos' => 'García',
        'email' => 'ana@example.com',
        'telefono' => '600123123',
    ]);

    $response = $this->get(route('personas.index'));

    $response->assertOk()
        ->assertViewIs('personas.index')
        ->assertSee($persona->nombre)
        ->assertSee($persona->apellidos)
        ->assertSee($persona->email);
});

test('filtra personas por texto de búsqueda', function () {
    Persona::create([
        'nombre' => 'Ana',
        'apellidos' => 'García',
        'email' => 'ana@example.com',
    ]);
    Persona::create([
        'nombre' => 'Luis',
        'apellidos' => 'Pérez',
        'email' => 'luis@example.com',
    ]);

    $response = $this->get(route('personas.index', ['buscar' => 'Luis']));

    $response->assertOk()
        ->assertSee('Luis')
        ->assertDontSee('ana@example.com');
});

test('muestra el formulario para agregar una persona', function () {
    $response = $this->get(route('personas.crear'));

    $response->assertOk()
        ->assertViewIs('personas.create');
});

test('agrega una persona y vuelve al listado', function () {
    $response = $this->post(route('personas.guardar'), [
        'nombre' => 'Ana',
        'apellidos' => 'García',
        'email' => 'ana@example.com',
        'telefono' => '600123123',
    ]);

    $response->assertRedirect(route('personas.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('personas', [
        'nombre' => 'Ana',
        'apellidos' => 'García',
        'email' => 'ana@example.com',
        'telefono' => '600123123',
    ]);
});

test('edita y actualiza una persona', function () {
    $persona = Persona::create([
        'nombre' => 'Ana',
        'apellidos' => 'García',
        'email' => 'ana@example.com',
    ]);

    $this->get(route('personas.editar', $persona))
        ->assertOk()
        ->assertViewIs('personas.edit')
        ->assertSee('Ana');

    $response = $this->put(route('personas.actualizar', $persona), [
        'nombre' => 'María',
        'apellidos' => 'López',
        'email' => 'maria@example.com',
        'telefono' => '611111111',
    ]);

    $response->assertRedirect(route('personas.index'));
    $this->assertDatabaseHas('personas', [
        'id' => $persona->id,
        'nombre' => 'María',
        'apellidos' => 'López',
        'email' => 'maria@example.com',
        'telefono' => '611111111',
    ]);
});

test('elimina una persona', function () {
    $persona = Persona::create([
        'nombre' => 'Ana',
        'apellidos' => 'García',
        'email' => 'ana@example.com',
    ]);

    $response = $this->delete(route('personas.eliminar', $persona));

    $response->assertRedirect(route('personas.index'));
    $this->assertDatabaseMissing('personas', ['id' => $persona->id]);
});

test('la validación de la persona usa form request', function () {
    expect(class_exists(App\Http\Requests\StorePersonaRequest::class))
        ->toBeTrue()
        ->and(class_exists(App\Http\Requests\UpdatePersonaRequest::class))
        ->toBeTrue();
});

test('valida los datos obligatorios de la persona', function () {
    $response = $this->from(route('personas.crear'))
        ->post(route('personas.guardar'), []);

    $response->assertRedirect(route('personas.crear'))
        ->assertSessionHasErrors(['nombre', 'apellidos', 'email']);
});