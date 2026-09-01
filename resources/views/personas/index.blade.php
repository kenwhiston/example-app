<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Personas</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <main class="container py-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <span class="badge text-bg-primary mb-2">Directorio</span>
                    <h1 class="h2 mb-1">Personas</h1>
                    <p class="text-secondary mb-0">Administra los registros de personas.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('personas.crear') }}" class="btn btn-primary">Agregar persona</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary">Cerrar sesión</button>
                    </form>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('personas.index') }}" class="row g-2 mb-4">
                        <div class="col">
                            <label for="buscar" class="visually-hidden">Buscar personas</label>
                            <input id="buscar" name="buscar" type="search" value="{{ $buscar }}" class="form-control" placeholder="Buscar por nombre, correo o teléfono">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-outline-primary">Buscar</button>
                        </div>
                        @if ($buscar)
                            <div class="col-auto">
                                <a href="{{ route('personas.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                            </div>
                        @endif
                    </form>

                    @if ($personas->isEmpty())
                        <div class="text-center py-5">
                            <h2 class="h5">No hay personas para mostrar</h2>
                            <p class="text-secondary mb-3">Agrega un registro o cambia los criterios de búsqueda.</p>
                            <a href="{{ route('personas.crear') }}" class="btn btn-primary">Agregar primera persona</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Nombre completo</th>
                                        <th scope="col">Correo electrónico</th>
                                        <th scope="col">Teléfono</th>
                                        <th scope="col" class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($personas as $persona)
                                        <tr>
                                            <td class="fw-semibold">{{ $persona->nombre }} {{ $persona->apellidos }}</td>
                                            <td class="text-break">{{ $persona->email }}</td>
                                            <td>{{ $persona->telefono ?? 'No indicado' }}</td>
                                            <td>
                                                <div class="d-flex justify-content-end gap-2">
                                                    <a href="{{ route('personas.capacitaciones.index', $persona) }}" class="btn btn-sm btn-outline-success">Capacitaciones</a>
                                                    <a href="{{ route('personas.editar', $persona) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                                    <form method="POST" action="{{ route('personas.eliminar', $persona) }}" onsubmit="return confirm('¿Eliminar esta persona?');">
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