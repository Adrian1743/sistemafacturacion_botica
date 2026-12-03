<form method="POST"
      action="{{ $articulo->exists ? route('articulos.update', $articulo) : route('articulos.store') }}">
    @csrf
    @if ($articulo->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Descripción</label>
            <input type="text" name="descripcion" maxlength="30"
                   value="{{ old('descripcion', $articulo->descripcion) }}"
                   class="form-control @error('descripcion') is-invalid @enderror">
            @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Tipo de artículo</label>
            <select name="cod_tipo_articulo" class="form-select @error('cod_tipo_articulo') is-invalid @enderror">
                <option value="">Seleccione...</option>
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo->id_tipoarticulo }}"
                        @selected(old('cod_tipo_articulo', $articulo->cod_tipo_articulo) == $tipo->id_tipoarticulo)>
                        {{ $tipo->descripcion_articulo }}
                    </option>
                @endforeach
            </select>
            @error('cod_tipo_articulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Precio de costo (S/)</label>
            <input type="number" name="precio_costo" min="0" step="1"
                   value="{{ old('precio_costo', $articulo->precio_costo) }}"
                   class="form-control @error('precio_costo') is-invalid @enderror">
            @error('precio_costo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Precio de venta (S/)</label>
            <input type="number" name="precio_venta" min="0" step="1"
                   value="{{ old('precio_venta', $articulo->precio_venta) }}"
                   class="form-control @error('precio_venta') is-invalid @enderror">
            @error('precio_venta') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Stock {{ $articulo->exists ? '(actual)' : 'inicial' }}</label>
            @if ($articulo->exists)
                <input type="text" value="{{ $articulo->stock }}" readonly class="form-control">
                <div class="form-text">Para cambiarlo usa «Stock» en el listado.</div>
            @else
                <input type="number" name="stock" min="0" step="1"
                       value="{{ old('stock', 0) }}"
                       class="form-control @error('stock') is-invalid @enderror">
                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @endif
        </div>

        <div class="col-md-8">
            <label class="form-label">Proveedor</label>
            <select name="cod_proveedor" class="form-select @error('cod_proveedor') is-invalid @enderror">
                <option value="">Seleccione...</option>
                @foreach ($proveedores as $proveedor)
                    <option value="{{ $proveedor->No_documento }}"
                        @selected(old('cod_proveedor', $articulo->cod_proveedor) == $proveedor->No_documento)>
                        {{ $proveedor->Nombre_comercial }} ({{ $proveedor->No_documento }})
                    </option>
                @endforeach
            </select>
            @error('cod_proveedor') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Fecha de ingreso</label>
            <input type="date" name="fecha_ingreso"
                   value="{{ old('fecha_ingreso', $articulo->fecha_ingreso ?? now()->format('Y-m-d')) }}"
                   class="form-control @error('fecha_ingreso') is-invalid @enderror">
            @error('fecha_ingreso') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-success">{{ $articulo->exists ? 'Guardar cambios' : 'Registrar artículo' }}</button>
        <a href="{{ route('articulos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
