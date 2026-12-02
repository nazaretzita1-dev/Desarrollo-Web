<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('proveedor', function (Blueprint $table) {
            $table->string('No_documento', 20)->primary();
            $table->unsignedInteger('cod_tipo_documento');
            $table->string('Nombre', 30);
            $table->string('Apellido', 30)->nullable();
            $table->string('Nombre_comercial', 30);
            $table->string('direccion', 100)->nullable();
            $table->unsignedInteger('cod_ciudad');
            $table->string('Telefono', 15)->nullable();

            $table->foreign('cod_tipo_documento')
                ->references('id_tipo_documento')
                ->on('tipo_documento');

            $table->foreign('cod_ciudad')
                ->references('Codigo_ciudad')
                ->on('ciudad');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proveedor');
    }
};
