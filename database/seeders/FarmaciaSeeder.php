<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FarmaciaSeeder extends Seeder
{
    /** Tasa de impuesto aplicada en los datos de prueba (18 %). */
    private const TASA_IMPUESTO = 0.18;

    public function run(): void
    {
        DB::transaction(function () {
            $this->catalogos();
            $this->clientes();
            $this->proveedores();
            $this->articulos();
            $this->ventasDePrueba();
        });
    }

    private function catalogos(): void
    {
        DB::table('tipo_de_documento')->insert([
            ['id_tipo_documento' => 1, 'Descripcion' => 'DNI'],
            ['id_tipo_documento' => 2, 'Descripcion' => 'RUC'],
            ['id_tipo_documento' => 3, 'Descripcion' => 'CE'],
            ['id_tipo_documento' => 4, 'Descripcion' => 'PASAPORTE'],
        ]);

        DB::table('ciudad')->insert([
            ['Codigo_ciudad' => 1, 'Nombre_ciudad' => 'Arequipa'],
            ['Codigo_ciudad' => 2, 'Nombre_ciudad' => 'Lima'],
            ['Codigo_ciudad' => 3, 'Nombre_ciudad' => 'Cusco'],
            ['Codigo_ciudad' => 4, 'Nombre_ciudad' => 'Tacna'],
            ['Codigo_ciudad' => 5, 'Nombre_ciudad' => 'Puno'],
            ['Codigo_ciudad' => 6, 'Nombre_ciudad' => 'Moquegua'],
        ]);

        DB::table('tipo_articulo')->insert([
            ['id_tipoarticulo' => 1, 'descripcion_articulo' => 'Medicamento genérico'],
            ['id_tipoarticulo' => 2, 'descripcion_articulo' => 'Medicamento comercial'],
            ['id_tipoarticulo' => 3, 'descripcion_articulo' => 'Cuidado personal'],
            ['id_tipoarticulo' => 4, 'descripcion_articulo' => 'Insumos y material médico'],
            ['id_tipoarticulo' => 5, 'descripcion_articulo' => 'Vitaminas y suplementos'],
        ]);

        DB::table('forma_de_pago')->insert([
            ['id_formapago' => 1, 'Descripcion_formapago' => 'Efectivo'],
            ['id_formapago' => 2, 'Descripcion_formapago' => 'Tarjeta de débito'],
            ['id_formapago' => 3, 'Descripcion_formapago' => 'Tarjeta de crédito'],
            ['id_formapago' => 4, 'Descripcion_formapago' => 'Yape / Plin'],
            ['id_formapago' => 5, 'Descripcion_formapago' => 'Transferencia'],
        ]);
    }

    private function clientes(): void
    {
        DB::table('cliente')->insert([
            ['Documento' => '45871236', 'cod_tipo_documento' => 1, 'Nombres' => 'María Elena', 'Apellidos' => 'Quispe Huamán', 'Direccion' => 'Av. Aviación 245', 'cod_ciudad' => 1, 'Telefono' => '959123456'],
            ['Documento' => '70123456', 'cod_tipo_documento' => 1, 'Nombres' => 'Luis Alberto', 'Apellidos' => 'Mamani Condori', 'Direccion' => 'Calle Ayacucho 310', 'cod_ciudad' => 1, 'Telefono' => '958234567'],
            ['Documento' => '29456781', 'cod_tipo_documento' => 1, 'Nombres' => 'Rosa Delia', 'Apellidos' => 'Cáceres Valdivia', 'Direccion' => 'Urb. Los Pinos B-12', 'cod_ciudad' => 1, 'Telefono' => '957345678'],
            ['Documento' => '41236587', 'cod_tipo_documento' => 1, 'Nombres' => 'Jorge Luis', 'Apellidos' => 'Paredes Núñez', 'Direccion' => 'Jr. Marqués 150', 'cod_ciudad' => 3, 'Telefono' => '984567123'],
            ['Documento' => '20601234567', 'cod_tipo_documento' => 2, 'Nombres' => 'Clínica Familiar Salud', 'Apellidos' => 'S.A.C.', 'Direccion' => 'Av. Dolores 500', 'cod_ciudad' => 1, 'Telefono' => '054-445566'],
            ['Documento' => '99999999', 'cod_tipo_documento' => 1, 'Nombres' => 'Cliente', 'Apellidos' => 'Mostrador', 'Direccion' => null, 'cod_ciudad' => 1, 'Telefono' => null],
        ]);
    }

    private function proveedores(): void
    {
        DB::table('proveedor')->insert([
            ['No_documento' => '20512345678', 'cod_tipo_documento' => 2, 'Nombre' => 'Carlos', 'Apellido' => 'Mendoza Ríos', 'Nombre_comercial' => 'Droguería Andina', 'direccion' => 'Av. Ejército 123', 'cod_ciudad' => 1, 'Telefono' => '054-258741'],
            ['No_documento' => '20523456789', 'cod_tipo_documento' => 2, 'Nombre' => 'Patricia', 'Apellido' => 'Salas Vega', 'Nombre_comercial' => 'Distrib. Farmasur', 'direccion' => 'Calle Mercaderes 88', 'cod_ciudad' => 1, 'Telefono' => '054-221199'],
            ['No_documento' => '20534567890', 'cod_tipo_documento' => 2, 'Nombre' => 'Ricardo', 'Apellido' => 'Flores Benavides', 'Nombre_comercial' => 'Laboratorios Vida', 'direccion' => 'Av. Industrial 450', 'cod_ciudad' => 2, 'Telefono' => '01-4456789'],
            ['No_documento' => '20545678901', 'cod_tipo_documento' => 2, 'Nombre' => 'Elena', 'Apellido' => 'Rojas Cutipa', 'Nombre_comercial' => 'Insumos MedPlus', 'direccion' => 'Jr. Lampa 215', 'cod_ciudad' => 3, 'Telefono' => '084-233210'],
        ]);
    }

    private function articulos(): void
    {
        $andina   = '20512345678'; // genéricos
        $farmasur = '20523456789'; // cuidado personal / vitaminas
        $vida     = '20534567890'; // comerciales
        $medplus  = '20545678901'; // insumos
        $fecha    = '2026-11-01';

        $filas = [
            // id, descripcion, venta, costo, stock, tipo, proveedor
            [1,  'Paracetamol 500 mg x 100',    18, 12, 120, 1, $andina],
            [2,  'Ibuprofeno 400 mg x 100',     35, 24,  80, 1, $andina],
            [3,  'Amoxicilina 500 mg x 100',    60, 42,  60, 1, $andina],
            [4,  'Loratadina 10 mg x 100',      30, 20,  70, 1, $andina],
            [5,  'Omeprazol 20 mg x 100',       28, 18,  90, 1, $andina],
            [6,  'Gripal Max x 24',             22, 15,  50, 2, $vida],
            [7,  'Dolorex 550 mg x 10',         12,  8, 100, 2, $vida],
            [8,  'Respiralivio ungüento 50 g',  15, 10,  40, 2, $vida],
            [9,  'Alcohol medicinal 250 ml',     6,  4, 150, 4, $medplus],
            [10, 'Gasa estéril 10x10 x 100',    25, 17,  45, 4, $medplus],
            [11, 'Jeringa descartable 5 ml x10', 5,  3, 200, 4, $medplus],
            [12, 'Mascarilla quirúrgica x 50',  20, 13,  60, 4, $medplus],
            [13, 'Shampoo anticaspa 400 ml',    24, 16,  35, 3, $farmasur],
            [14, 'Protector solar FPS 50',      45, 30,  25, 3, $farmasur],
            [15, 'Crema dental 100 g',           8,  5,  80, 3, $farmasur],
            [16, 'Vitamina C 1000 mg x 30',     32, 21,   3, 5, $farmasur], // stock bajo a propósito
            [17, 'Termómetro digital',          20, 13,  15, 4, $medplus],
            [18, 'Suero oral 500 ml',            5,  3, 100, 1, $andina],
        ];

        $registros = array_map(fn ($f) => [
            'id_articulo'       => $f[0],
            'descripcion'       => $f[1],
            'precio_venta'      => $f[2],
            'precio_costo'      => $f[3],
            'stock'             => $f[4],
            'cod_tipo_articulo' => $f[5],
            'cod_proveedor'     => $f[6],
            'fecha_ingreso'     => $fecha,
        ], $filas);

        DB::table('articulo')->insert($registros);
    }

    private function ventasDePrueba(): void
    {
        // [artículo, cantidad]
        $this->crearFactura('F001-000001', '45871236', 'Ana Torres', '2026-11-20', 1, [[1, 2], [5, 1], [9, 1]]);
        $this->crearFactura('F001-000002', '20601234567', 'Ana Torres', '2026-11-22', 5, [[12, 10], [10, 5], [11, 20]]);
        $this->crearFactura('F001-000003', '99999999', 'Luis Ramos', '2026-11-23', 4, [[14, 1], [15, 2], [18, 3]]);

        // Devolución de 2 mascarillas de la factura F001-000002
        DB::table('devolucion')->insert([
            'cod_detallefactura'  => 'F001-000002',
            'cod_detallearticulo' => 12,
            'Motivo'              => 'Empaque dañado',
            'Fecha_devolucion'    => '2026-11-24',
            'cantidad'            => 2,
        ]);
        DB::table('articulo')->where('id_articulo', 12)->increment('stock', 2);
    }

    /** Crea factura + detalle, calcula subtotal/IVA/total y descuenta stock. */
    private function crearFactura(string $numero, string $cliente, string $empleado, string $fecha, int $formaPago, array $lineas): void
    {
        DB::table('factura')->insert([
            'Nnm_factura'       => $numero,
            'cod_cliente'       => $cliente,
            'Nombre_empleado'   => $empleado,
            'Fecha_facturacion' => $fecha,
            'cod_formapago'     => $formaPago,
            'total_factura'     => 0,
            'IVA'               => 0,
        ]);

        $subtotal = 0;

        foreach ($lineas as [$idArticulo, $cantidad]) {
            $precio = (int) DB::table('articulo')->where('id_articulo', $idArticulo)->value('precio_venta');
            $total  = $precio * $cantidad;
            $subtotal += $total;

            DB::table('detalle_factura')->insert([
                'cod_factura'  => $numero,
                'cod_articulo' => $idArticulo,
                'cantidad'     => $cantidad,
                'total'        => $total,
            ]);

            DB::table('articulo')->where('id_articulo', $idArticulo)->decrement('stock', $cantidad);
        }

        $iva = round($subtotal * self::TASA_IMPUESTO);

        DB::table('factura')->where('Nnm_factura', $numero)->update([
            'IVA'           => $iva,
            'total_factura' => $subtotal + $iva,
        ]);
    }
}
