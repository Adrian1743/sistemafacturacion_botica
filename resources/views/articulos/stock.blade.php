@extends('layouts.botica')

@section('titulo', 'Actualizar stock')

@section('contenido')
    <h1 class="h3 mb-3">Actualizar stock</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h5 mb-1">{{ $articulo->descripcion }}</h2>
            <p class="text-muted mb-4">
                Stock actual: <strong>{{ $articulo->stock }}</strong> unidades ·
                Último ingreso: {{ $articulo->fecha_ingreso }}
            </p>

            <form method="POST" action="{{ route('articulos.stock.actualizar', $articulo) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="movimiento" id="mov_ingreso" value="ingreso"
                               @checked(old('movimiento', 'ingreso') === 'ingreso')>
                        <label class="form-check-label" for="mov_ingreso">
                            <strong>Ingreso de mercadería:</strong> suma las unidades recibidas al stock actual
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="movimiento" id="mov_ajuste" value="ajuste"
                               @checked(old('movimiento') === 'ajuste')>
                        <label class="form-check-label" for="mov_ajuste">
                            <strong>Ajuste por conteo físico:</strong> fija el stock exacto contado en botica
                        </label>
                    </div>
                    @error('movimiento') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3" style="max-width: 240px;">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="cantidad" min="0" step="1" value="{{ old('cantidad') }}"
                           class="form-control @error('cantidad') is-invalid @enderror" autofocus>
                    @error('cantidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button class="btn btn-success">Actualizar stock</button>
                <a href="{{ route('articulos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
