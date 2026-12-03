<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipo_articulo', function (Blueprint $table) {
            $table->integer('id_tipoarticulo')->autoIncrement();
            $table->string('descripcion_articulo', 30);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipo_articulo');
    }
};
