<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ciudad', function (Blueprint $table) {
            // PK NO autoincremental (código asignado manualmente)
            $table->integer('Codigo_ciudad')->primary();
            $table->string('Nombre_ciudad', 30);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ciudad');
    }
};
