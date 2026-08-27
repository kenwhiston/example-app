<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Capacitaciones de {{ $persona->nombre }}</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <main class="container py-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <a href="{{ route('personas.index') }}" class="text-decoration-none">&larr; Volver a personas</a>
                    <h1 class="h2 mt-3 mb-1">Capacitaciones</h1>
                    <p class="text-secondary mb-0">Registros de {{ $persona->nombre }} {{ $persona->apellidos }}</p>
                </div>
                <a href="{{ route('personas.capacitaciones.crear', $persona) }}" class="btn btn-primary">Agregar capacitación</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    @if ($capacitaciones->isEmpty())
                        <div class="text-center py-5">
                            <h2 class="h5">No hay capacitaciones registradas</h2>
                            <p class="text-secondary mb-3">Agrega la primera capacitación de esta persona.</p>
                            <a href="{{ route('personas.capacitaciones.crear', $persona) }}" class="btn btn-primary">Agregar capacitación</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Capacitación</th>
                                        <th scope="col">Fecha</th>
                                        <th scope="col">Duración</th>
                                        <th scope="col" class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($capacitaciones as $certificado)
                                        <tr>
                                            <td class="fw-semibold">{{ $certificado->nombre }}</td>
                                            <td>{{ $certificado->fecha->format('d/m/Y') }}</td>
                                            <td>{{ $certificado->duracion }}</td>
                                            <td>
                                                <div class="d-flex justify-content-end gap-2">
                                                    <a href="{{ route('personas.capacitaciones.editar', [$persona, $certificado]) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                                    <form method="POST" action="{{ route('personas.capacitaciones.eliminar', [$persona, $certificado]) }}" onsubmit="return confirm('¿Eliminar esta capacitación?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </body>
</html>