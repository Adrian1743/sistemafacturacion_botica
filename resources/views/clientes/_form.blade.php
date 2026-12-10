<form method="POST"
      action="{{ $cliente->exists ? route('clientes.update', $cliente) : route('clientes.store') }}">
    @csrf
    @csrf
    @if (!empty($desdeVenta))
        <input type="hidden" name="desde_venta" value="1">
    @endif
    @if ($cliente->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Tipo de documento</label>
            <select name="cod_tipo_documento" class="form-select @error('cod_tipo_documento') is-invalid @enderror">
                <option value="">Seleccione...</option>
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo->id_tipo_documento }}"
                        @selected(old('cod_tipo_documento', $cliente->cod_tipo_documento) == $tipo->id_tipo_documento)>
                        {{ $tipo->Descripcion }}
                    </option>
                @endforeach
            </select>
            @error('cod_tipo_documento') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">N.º de documento</label>
            <input type="text" name="Documento" maxlength="15"
                   value="{{ old('Documento', $cliente->Documento) }}"
                   @if ($cliente->exists) readonly @endif
                   class="form-control @error('Documento') is-invalid @enderror">
            @error('Documento') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Teléfono</label>
            <input type="text" name="Telefono" maxlength="20"
                   value="{{ old('Telefono', $cliente->Telefono) }}"
                   class="form-control @error('Telefono') is-invalid @enderror">
            @error('Telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Nombres</label>
            <input type="text" name="Nombres" maxlength="30"
                   value="{{ old('Nombres', $cliente->Nombres) }}"
                   class="form-control @error('Nombres') is-invalid @enderror">
            @error('Nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Apellidos</label>
            <input type="text" name="Apellidos" maxlength="30"
                   value="{{ old('Apellidos', $cliente->Apellidos) }}"
                   class="form-control @error('Apellidos') is-invalid @enderror">
            @error('Apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-8">
            <label class="form-label">Dirección</label>
            <input type="text" name="Direccion" maxlength="20"
                   value="{{ old('Direccion', $cliente->Direccion) }}"
                   class="form-control @error('Direccion') is-invalid @enderror">
            @error('Direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Ciudad</label>
            <select name="cod_ciudad" class="form-select @error('cod_ciudad') is-invalid @enderror">
                <option value="">Seleccione...</option>
                @foreach ($ciudades as $ciudad)
                    <option value="{{ $ciudad->Codigo_ciudad }}"
                        @selected(old('cod_ciudad', $cliente->cod_ciudad) == $ciudad->Codigo_ciudad)>
                        {{ $ciudad->Nombre_ciudad }}
                    </option>
                @endforeach
            </select>
            @error('cod_ciudad') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-success">{{ $cliente->exists ? 'Guardar cambios' : 'Registrar cliente' }}</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
