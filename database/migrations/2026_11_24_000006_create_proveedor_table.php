<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proveedor', function (Blueprint $table) {
            // PK NO autoincremental: RUC / documento del proveedor
            $table->string('No_documento', 20)->primary();
            $table->integer('cod_tipo_documento');
            $table->string('Nombre', 20);
            $table->string('Apellido', 20);
            $table->string('Nombre_comercial', 20);
            $table->string('direccion', 20)->nullable();
            $table->integer('cod_ciudad');
            $table->string('Telefono', 15)->nullable();

            $table->foreign('cod_tipo_documento')
                ->references('id_tipo_documento')->on('tipo_de_documento')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('cod_ciudad')
                ->references('Codigo_ciudad')->on('ciudad')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedor');
    }
};
