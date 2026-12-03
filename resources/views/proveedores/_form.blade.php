<form method="POST"
      action="{{ $proveedor->exists ? route('proveedores.update', $proveedor) : route('proveedores.store') }}">
    @csrf
    @if ($proveedor->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Tipo de documento</label>
            <select name="cod_tipo_documento" class="form-select @error('cod_tipo_documento') is-invalid @enderror">
                <option value="">Seleccione...</option>
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo->id_tipo_documento }}"
                        @selected(old('cod_tipo_documento', $proveedor->cod_tipo_documento) == $tipo->id_tipo_documento)>
                        {{ $tipo->Descripcion }}
                    </option>
                @endforeach
            </select>
            @error('cod_tipo_documento') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">N.º de documento (RUC)</label>
            <input type="text" name="No_documento" maxlength="20"
                   value="{{ old('No_documento', $proveedor->No_documento) }}"
                   @if ($proveedor->exists) readonly @endif
                   class="form-control @error('No_documento') is-invalid @enderror">
            @error('No_documento') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Teléfono</label>
            <input type="text" name="Telefono" maxlength="15"
                   value="{{ old('Telefono', $proveedor->Telefono) }}"
                   class="form-control @error('Telefono') is-invalid @enderror">
            @error('Telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Nombre comercial</label>
            <input type="text" name="Nombre_comercial" maxlength="20"
                   value="{{ old('Nombre_comercial', $proveedor->Nombre_comercial) }}"
                   class="form-control @error('Nombre_comercial') is-invalid @enderror">
            @error('Nombre_comercial') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Nombre del contacto</label>
            <input type="text" name="Nombre" maxlength="20"
                   value="{{ old('Nombre', $proveedor->Nombre) }}"
                   class="form-control @error('Nombre') is-invalid @enderror">
            @error('Nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Apellido del contacto</label>
            <input type="text" name="Apellido" maxlength="20"
                   value="{{ old('Apellido', $proveedor->Apellido) }}"
                   class="form-control @error('Apellido') is-invalid @enderror">
            @error('Apellido') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-8">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" maxlength="20"
                   value="{{ old('direccion', $proveedor->direccion) }}"
                   class="form-control @error('direccion') is-invalid @enderror">
            @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Ciudad</label>
            <select name="cod_ciudad" class="form-select @error('cod_ciudad') is-invalid @enderror">
                <option value="">Seleccione...</option>
                @foreach ($ciudades as $ciudad)
                    <option value="{{ $ciudad->Codigo_ciudad }}"
                        @selected(old('cod_ciudad', $proveedor->cod_ciudad) == $ciudad->Codigo_ciudad)>
                        {{ $ciudad->Nombre_ciudad }}
                    </option>
                @endforeach
            </select>
            @error('cod_ciudad') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-success">{{ $proveedor->exists ? 'Guardar cambios' : 'Registrar proveedor' }}</button>
        <a href="{{ route('proveedores.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
