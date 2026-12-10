@extends('layouts.botica')

@section('titulo', 'Nueva venta')

@section('contenido')
    <h1 class="h3 mb-3">Nueva venta / factura</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('facturas.store') }}" id="form-factura">
        @csrf

        <div class="card shadow-sm mb-3">
            <div class="card-header fw-semibold">Datos de la factura</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label mb-0">Cliente</label>
                            <div class="d-flex gap-2">
                                <a href="{{ route('clientes.create', ['desde_venta' => 1]) }}"
                                   id="btn-nuevo-cliente"
                                   target="_blank"
                                   rel="noopener"
                                   class="btn btn-sm btn-outline-primary">
                                    + Nuevo cliente
                                </a>
                                <button type="button" id="btn-refrescar-clientes" class="btn btn-sm btn-outline-secondary">
                                    Actualizar lista
                                </button>
                            </div>
                        </div>
                        <div class="position-relative mb-2">
                            <input type="text"
                                   id="buscar-cliente"
                                   placeholder="Buscar cliente por nombre, apellido o DNI/RUC..."
                                   autocomplete="off"
                                   class="form-control">
                            <div id="resultados-cliente"
                                 class="list-group position-absolute w-100 shadow d-none"
                                 style="z-index: 1050; max-height: 220px; overflow-y: auto;"></div>
                        </div>
                        <select name="cod_cliente" id="sel-cliente" class="form-select d-none @error('cod_cliente') is-invalid @enderror">
                            <option value="">Seleccione...</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->Documento }}" @selected(old('cod_cliente') == $cliente->Documento)>
                                    {{ $cliente->Documento }} · {{ $cliente->nombre_completo }}
                                </option>
                            @endforeach
                        </select>
                        <div id="estado-clientes" class="form-text text-success d-none">Lista de clientes actualizada.</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Forma de pago</label>
                        <select name="cod_formapago" class="form-select @error('cod_formapago') is-invalid @enderror">
                            <option value="">Seleccione...</option>
                            @foreach ($formasPago as $forma)
                                <option value="{{ $forma->id_formapago }}" @selected(old('cod_formapago') == $forma->id_formapago)>
                                    {{ $forma->Descripcion_formapago }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="Fecha_facturacion"
                               value="{{ old('Fecha_facturacion', now()->format('Y-m-d')) }}"
                               class="form-control @error('Fecha_facturacion') is-invalid @enderror">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Empleado que atiende</label>
                        <input type="text" name="Nombre_empleado" maxlength="30"
                               value="{{ old('Nombre_empleado', auth()->user()->name) }}"
                               class="form-control @error('Nombre_empleado') is-invalid @enderror">
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header fw-semibold">Artículos</div>
            <div class="card-body">
                <div class="row g-2 align-items-end mb-3">
                    <div class="col-md-7">
                        <label class="form-label">Artículo</label>
                        <select id="sel-articulo" class="form-select">
                            <option value="">Seleccione un artículo...</option>
                            @foreach ($articulos as $articulo)
                                <option value="{{ $articulo->id_articulo }}">
                                    {{ $articulo->descripcion }} — S/ {{ $articulo->precio_venta }} (stock: {{ $articulo->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Cantidad</label>
                        <input type="number" id="cantidad" min="1" step="1" value="1" class="form-control">
                    </div>
                    <div class="col-auto">
                        <button type="button" id="btn-agregar" class="btn btn-outline-success">Agregar</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Artículo</th>
                            <th class="text-end">P. unitario</th>
                            <th class="text-end">Cantidad</th>
                            <th class="text-end">Importe</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody id="lineas"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row justify-content-end">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Subtotal</span><span id="t-subtotal">S/ 0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>IVA ({{ config('farmacia.iva') * 100 }} %)</span><span id="t-iva">S/ 0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between fw-bold fs-5">
                            <span>Total</span><span id="t-total">S/ 0</span>
                        </li>
                    </ul>
                </div>
                <p class="small text-muted mt-2">Los importes finales los calcula el servidor al guardar.</p>
                <button type="submit" id="btn-guardar" class="btn btn-success w-100" disabled>Emitir factura</button>
                <a href="{{ route('facturas.index') }}" class="btn btn-outline-secondary w-100 mt-2">Cancelar</a>
            </div>
        </div>
    </form>

    <script>
        const ARTICULOS = @json($articulos->keyBy('id_articulo'));
        const TASA = @json((float) config('farmacia.iva'));

        let lineas = @json(old('items', []))
            .map(i => ({ id: parseInt(i.id_articulo), cantidad: parseInt(i.cantidad) }))
            .filter(l => ARTICULOS[l.id] && l.cantidad > 0);

        const fmt = n => 'S/ ' + Number(n).toLocaleString('es-PE');
        const esc = t => { const d = document.createElement('div'); d.textContent = t; return d.innerHTML; };

        function render() {
            const tbody = document.getElementById('lineas');
            tbody.innerHTML = '';
            let subtotal = 0;

            lineas.forEach((l, i) => {
                const a = ARTICULOS[l.id];
                const importe = a.precio_venta * l.cantidad;
                subtotal += importe;

                const tr = document.createElement('tr');
                tr.innerHTML =
                    '<td>' + esc(a.descripcion) +
                    '<input type="hidden" name="items[' + i + '][id_articulo]" value="' + l.id + '">' +
                    '<input type="hidden" name="items[' + i + '][cantidad]" value="' + l.cantidad + '"></td>' +
                    '<td class="text-end">' + fmt(a.precio_venta) + '</td>' +
                    '<td class="text-end">' + l.cantidad + '</td>' +
                    '<td class="text-end">' + fmt(importe) + '</td>' +
                    '<td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-quitar="' + i + '">Quitar</button></td>';
                tbody.appendChild(tr);
            });

            if (lineas.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Aún no agregó artículos.</td></tr>';
            }

            const iva = Math.round(subtotal * TASA);
            document.getElementById('t-subtotal').textContent = fmt(subtotal);
            document.getElementById('t-iva').textContent = fmt(iva);
            document.getElementById('t-total').textContent = fmt(subtotal + iva);
            document.getElementById('btn-guardar').disabled = lineas.length === 0;
        }

        document.getElementById('btn-agregar').addEventListener('click', () => {
            const sel = document.getElementById('sel-articulo');
            const inputCantidad = document.getElementById('cantidad');
            const id = parseInt(sel.value);
            const cantidad = parseInt(inputCantidad.value);

            if (!id) { alert('Seleccione un artículo.'); return; }
            if (!cantidad || cantidad < 1) { alert('Ingrese una cantidad válida.'); return; }

            const a = ARTICULOS[id];
            const existente = lineas.find(l => l.id === id);
            const nueva = (existente ? existente.cantidad : 0) + cantidad;

            if (nueva > a.stock) {
                alert('Stock insuficiente de ' + a.descripcion + '. Disponible: ' + a.stock + '.');
                return;
            }

            if (existente) { existente.cantidad = nueva; } else { lineas.push({ id: id, cantidad: cantidad }); }

            sel.value = '';
            inputCantidad.value = 1;
            render();
        });

        document.getElementById('lineas').addEventListener('click', e => {
            const btn = e.target.closest('[data-quitar]');
            if (!btn) return;
            lineas.splice(parseInt(btn.dataset.quitar), 1);
            render();
        });

        render();
    </script>
    <script>
        (function () {
            const btnRefrescar = document.getElementById('btn-refrescar-clientes');
            const btnNuevoCliente = document.getElementById('btn-nuevo-cliente');
            const selCliente = document.getElementById('sel-cliente');
            const estadoClientes = document.getElementById('estado-clientes');
            const inputBuscar = document.getElementById('buscar-cliente');
            const cajaResultados = document.getElementById('resultados-cliente');

            const CLAVE_DOCS_PREVIOS = 'docs_clientes_previos_venta';
            const CLAVE_ESPERANDO_NUEVO = 'esperando_actualizar_cliente_venta';

            if (!btnRefrescar || !selCliente || !inputBuscar || !cajaResultados) return;

            function obtenerClientes() {
                return Array.from(selCliente.options)
                    .filter(opt => opt.value)
                    .map(opt => ({
                        documento: String(opt.value).trim(),
                        texto: opt.textContent.trim()
                    }));
            }

            if (btnNuevoCliente) {
                btnNuevoCliente.addEventListener('click', () => {
                    const docsActuales = obtenerClientes().map(c => c.documento);
                    localStorage.setItem(CLAVE_DOCS_PREVIOS, JSON.stringify(docsActuales));
                    localStorage.setItem(CLAVE_ESPERANDO_NUEVO, '1');
                });
            }

            let clientesActivos = obtenerClientes();
            const rawPrevios = localStorage.getItem(CLAVE_DOCS_PREVIOS);

            if (rawPrevios) {
                try {
                    const setPrevios = new Set(JSON.parse(rawPrevios).map(d => String(d).trim()));
                    clientesActivos = clientesActivos.filter(c => setPrevios.has(c.documento));
                } catch (e) {}
            }

            function ocultarResultados() {
                cajaResultados.classList.add('d-none');
                cajaResultados.innerHTML = '';
            }

            function mostrarCoincidencias() {
                const termino = inputBuscar.value.trim().toLowerCase();
                selCliente.value = '';

                if (!termino) {
                    ocultarResultados();
                    return;
                }

                const exacta = clientesActivos.find(c =>
                    c.texto.toLowerCase() === termino ||
                    c.documento.toLowerCase() === termino
                );
                if (exacta) {
                    selCliente.value = exacta.documento;
                }

                const filtrados = clientesActivos.filter(c => c.texto.toLowerCase().includes(termino));
                cajaResultados.innerHTML = '';

                if (filtrados.length === 0) {
                    const vacio = document.createElement('div');
                    vacio.className = 'list-group-item text-muted small';
                    vacio.textContent = 'No hay clientes que coincidan.';
                    cajaResultados.appendChild(vacio);
                    cajaResultados.classList.remove('d-none');
                    return;
                }

                filtrados.forEach(c => {
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'list-group-item list-group-item-action text-start';
                    item.textContent = c.texto;
                    item.addEventListener('mousedown', e => {
                        e.preventDefault();
                        inputBuscar.value = c.texto;
                        selCliente.value = c.documento;
                        ocultarResultados();
                    });
                    cajaResultados.appendChild(item);
                });

                cajaResultados.classList.remove('d-none');
            }

            inputBuscar.addEventListener('input', mostrarCoincidencias);
            inputBuscar.addEventListener('focus', () => {
                if (inputBuscar.value.trim()) mostrarCoincidencias();
            });
            inputBuscar.addEventListener('blur', () => {
                setTimeout(ocultarResultados, 120);
            });

            btnRefrescar.addEventListener('click', async () => {
                const valorActual = selCliente.value;

                btnRefrescar.disabled = true;
                const textoOriginal = btnRefrescar.textContent;
                btnRefrescar.textContent = 'Actualizando...';

                try {
                    const resp = await fetch('{{ route('clientes.lista_rapida') }}', {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!resp.ok) throw new Error('Error al consultar clientes');

                    const clientes = await resp.json();

                    selCliente.innerHTML = '<option value="">Seleccione...</option>';
                    clientes.forEach(c => {
                        const opt = document.createElement('option');
                        opt.value = c.documento;
                        opt.textContent = c.texto;
                        selCliente.appendChild(opt);
                    });

                    clientesActivos = clientes.map(c => ({
                        documento: String(c.documento).trim(),
                        texto: String(c.texto).trim()
                    }));
                    localStorage.removeItem(CLAVE_ESPERANDO_NUEVO);
                    localStorage.removeItem(CLAVE_DOCS_PREVIOS);

                    if (valorActual) {
                        selCliente.value = valorActual;
                    }

                    if (inputBuscar.value.trim()) {
                        mostrarCoincidencias();
                    }

                    if (estadoClientes) {
                        estadoClientes.classList.remove('d-none');
                        setTimeout(() => estadoClientes.classList.add('d-none'), 2500);
                    }
                } catch (err) {
                    alert('No se pudo actualizar la lista de clientes. Intenta de nuevo.');
                } finally {
                    btnRefrescar.disabled = false;
                    btnRefrescar.textContent = textoOriginal;
                }
            });
        })();
    </script>
@endsection