<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_factura', function (Blueprint $table) {
            $table->string('cod_factura', 20);
            $table->integer('cod_articulo');
            $table->integer('cantidad');
            $table->decimal('total', 10, 0)->nullable()->default(0);

            // PK compuesta
            $table->primary(['cod_factura', 'cod_articulo']);

            $table->foreign('cod_factura')
                ->references('Nnm_factura')->on('factura')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('cod_articulo')
                ->references('id_articulo')->on('articulo')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_factura');
    }
};
