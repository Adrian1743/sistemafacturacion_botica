<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devolucion', function (Blueprint $table) {
            $table->string('cod_detallefactura', 20);
            $table->integer('cod_detallearticulo');
            $table->string('Motivo', 15);
            $table->string('Fecha_devolucion', 10);
            $table->integer('cantidad');

            // PK compuesta
            $table->primary(['cod_detallefactura', 'cod_detallearticulo']);

            // FK compuesta hacia la PK compuesta de detalle_factura
            $table->foreign(['cod_detallefactura', 'cod_detallearticulo'])
                ->references(['cod_factura', 'cod_articulo'])->on('detalle_factura')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devolucion');
    }
};
