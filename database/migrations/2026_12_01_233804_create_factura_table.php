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
        Schema::create('factura', function (Blueprint $table) {
            $table->string('Nmr_factura', 20)->primary();
            $table->string('cod_cliente', 15);
            $table->string('Nombre_empleado', 30);
            $table->date('Fecha_facturacion');
            $table->unsignedInteger('cod_formapago');
            $table->decimal('total_factura', 12, 2); // total a pagar (incluye IVA)
            $table->decimal('IVA', 12, 2);
            
            $table->foreign('cod_cliente')
                ->references('Documento')
                ->on('cliente');
            $table->foreign('cod_formapago')
                ->references('id_formapago')
                ->on('forma_de_pago');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factura');
    }
};
