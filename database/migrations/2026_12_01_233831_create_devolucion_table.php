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
        Schema::create('devolucion', function (Blueprint $table) {
            $table->increments('id_devolucion');
            $table->string('cod_detallefactura', 20);
            $table->unsignedInteger('cod_detallearticulo');
            $table->string('Motivo', 100);
            $table->date('Fecha_devolucion');
            $table->integer('cantidad');

            $table->foreign(['cod_detallefactura', 'cod_detallearticulo'])
                ->references(['cod_factura', 'cod_articulo'])
                ->on('detalle_factura');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devolucion');
    }
};
