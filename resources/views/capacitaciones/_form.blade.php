<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-12">
            <label for="nombre" class="form-label">Nombre de la capacitación</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $certificado?->nombre) }}" class="form-control @error('nombre') is-invalid @enderror" required>
            @error('nombre')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="fecha" class="form-label">Fecha</label>
            <input id="fecha" name="fecha" type="date" value="{{ old('fecha', $certificado?->fecha?->format('Y-m-d')) }}" class="form-control @error('fecha') is-invalid @enderror" required>
            @error('fecha')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="duracion" class="form-label">Duración</label>
            <input id="duracion" name="duracion" type="text" value="{{ old('duracion', $certificado?->duracion) }}" class="form-control @error('duracion') is-invalid @enderror" placeholder="Ej. 40 horas" required>
            @error('duracion')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4">
        <a href="{{ route('personas.capacitaciones.index', $persona) }}" class="btn btn-outline-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary px-4">{{ $submitText }}</button>
    </div>
</form>