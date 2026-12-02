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
        Schema::create('articulo', function (Blueprint $table) {
            $table->increments('id_articulo');
            $table->string('descripcion', 30);
            $table->decimal('precio_venta', 10, 2);
            $table->decimal('precio_costo', 10, 2);
            $table->integer('stock')->default(0);
            $table->unsignedInteger('cod_tipo_articulo');
            $table->string('cod_proveedor', 20);
            $table->date('fecha_ingreso');

            $table->foreign('cod_tipo_articulo')
                ->references('id_tipoarticulo')
                ->on('tipo_articulo');

            $table->foreign('cod_proveedor')
                ->references('No_documento')
                ->on('proveedor');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articulo');
    }
};
