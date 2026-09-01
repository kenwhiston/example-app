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
        <div class="col-md-6">
            <label for="nombre" class="form-label">Nombre</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $persona?->nombre) }}" class="form-control @error('nombre') is-invalid @enderror" required>
            @error('nombre')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="apellidos" class="form-label">Apellidos</label>
            <input id="apellidos" name="apellidos" type="text" value="{{ old('apellidos', $persona?->apellidos) }}" class="form-control @error('apellidos') is-invalid @enderror" required>
            @error('apellidos')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label">Correo electrónico</label>
            <input id="email" name="email" type="email" value="{{ old('email', $persona?->email) }}" class="form-control @error('email') is-invalid @enderror" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="telefono" class="form-label">Teléfono <span class="text-secondary">(opcional)</span></label>
            <input id="telefono" name="telefono" type="tel" value="{{ old('telefono', $persona?->telefono) }}" class="form-control @error('telefono') is-invalid @enderror">
            @error('telefono')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4">
        <a href="{{ route('personas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary px-4">{{ $submitText }}</button>
    </div>
</form>