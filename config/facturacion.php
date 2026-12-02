<?php

return [
    // Tasa del impuesto (IGV en Perú = 18%). Se aplica sobre el subtotal de la factura.
    'iva' => (float) env('FACTURACION_IVA', 0.18),

    'moneda' => env('FACTURACION_MONEDA', 'S/'),

    // Umbral por defecto para el reporte de stock bajo.
    'umbral_stock_bajo' => (int) env('FACTURACION_STOCK_MINIMO', 5),
];
