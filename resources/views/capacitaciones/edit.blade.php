<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Editar capacitación</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <main class="container py-5">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8 col-xl-7">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <div class="mb-4">
                                <span class="badge text-bg-warning mb-2">Editar capacitación</span>
                                <h1 class="h2 mb-2">Editar capacitación</h1>
                                <p class="text-secondary mb-0">Persona: {{ $persona->nombre }} {{ $persona->apellidos }}</p>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <h2 class="h6">Revisa los datos introducidos</h2>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @include('capacitaciones._form', ['action' => route('personas.capacitaciones.actualizar', [$persona, $certificado]), 'method' => 'PUT', 'submitText' => 'Guardar cambios'])
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>