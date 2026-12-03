<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cliente', function (Blueprint $table) {
            // PK NO autoincremental: número de documento del cliente
            $table->string('Documento', 15)->primary();
            $table->integer('cod_tipo_documento');
            $table->string('Nombres', 30);
            $table->string('Apellidos', 30);
            $table->string('Direccion', 20)->nullable();
            $table->integer('cod_ciudad');
            $table->string('Telefono', 20)->nullable();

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
        Schema::dropIfExists('cliente');
    }
};
