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
        Schema::create('detalle_factura', function (Blueprint $table) {
            $table->string('cod_factura', 20);
            $table->unsignedInteger('cod_articulo');
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2); // precio congelado al momento de la venta
            $table->decimal('total', 12, 2);
            $table->primary(['cod_factura', 'cod_articulo']);

            $table->foreign('cod_factura')
                ->references('Nmr_factura')
                ->on('factura');

            $table->foreign('cod_articulo')
                ->references('id_articulo')
                ->on('articulo');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_factura');
    }
};
