<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factura', function (Blueprint $table) {
            // PK NO autoincremental: número de factura (ej. F001-000001)
            $table->string('Nnm_factura', 20)->primary();
            $table->string('cod_cliente', 15);
            $table->string('Nombre_empleado', 30);
            $table->string('Fecha_facturacion', 15);
            $table->integer('cod_formapago');
            $table->decimal('total_factura', 10, 0)->nullable()->default(0);
            $table->decimal('IVA', 10, 0)->nullable()->default(0);

            $table->foreign('cod_cliente')
                ->references('Documento')->on('cliente')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('cod_formapago')
                ->references('id_formapago')->on('forma_de_pago')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factura');
    }
};
