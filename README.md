# 🧀 Tienda de Quesos · Sistema de facturación e inventario

Proyecto Aplicativo Integrador · Desarrollo Web Integrado · IESTP "Pedro P. Díaz"

Aplicación web en **Laravel 12 + MySQL** para gestionar las ventas de una tienda de quesos: clientes, proveedores, artículos, facturación con IGV, control de stock, devoluciones, reportes y factura en PDF.

## Usuario de prueba

| Correo | Contraseña |
|---|---|
| admin@quesos.com | admin123 |

## Funcionalidades

- **Login** personalizado con iconos, mensajes de error/éxito y efectos (animación de entrada, sacudida si el ingreso falla, mostrar/ocultar contraseña, aviso de Bloq Mayús y botón con animación de carga).
- **Dashboard** con título, logo, menú lateral con iconos, indicadores (ventas del día y del mes, clientes, artículos), accesos rápidos, últimas ventas y alerta de stock bajo.
- **CRUD completo** (listar, buscar, crear, editar y eliminar) de **todas las tablas maestras**:
  - Con relaciones: Clientes, Proveedores y Artículos (usan tipo de documento, ciudad, tipo de artículo y proveedor).
  - Catálogos: Tipos de documento, Ciudades, Formas de pago y Tipos de artículo.
  - No se puede eliminar un registro que otra tabla está usando (por ejemplo, una ciudad con clientes): el sistema muestra un mensaje.
- **Ventas (transacción)**: formulario de venta con cálculo en vivo de **subtotal, IGV (18 %) y total**; al emitir se **descuenta el stock** y se puede **descargar la factura en PDF**.
- Devoluciones (reintegran el stock), actualización de stock y consultas (ventas por período, por cliente, más vendidos y stock bajo).

## Requisitos

- XAMPP con PHP 8.2 o superior (Apache y MySQL encendidos)
- Composer (solo si la carpeta `vendor/` no está, por ejemplo al clonar desde GitHub)

## Instalación

1. Crear la base de datos: en phpMyAdmin, pestaña **Importar**, elegir `sql/tienda_quesos.sql` y pulsar **Continuar**.
2. Si clonó desde GitHub: ejecutar `composer install`, copiar `.env.example` como `.env` y ejecutar `php artisan key:generate`.
3. Iniciar el servidor: `php artisan serve`
4. Abrir http://127.0.0.1:8000 e ingresar con el usuario de prueba.

Alternativa sin el script: crear la base vacía `tienda_quesos` y ejecutar `php artisan migrate:fresh --seed`.

## Estructura del proyecto

```
tienda-quesos/
├── app/
│   ├── Http/Controllers/     Controladores: reciben la petición, validan y devuelven la vista
│   │   ├── AuthController        Login y cierre de sesión
│   │   ├── DashboardController   Panel principal
│   │   ├── ClienteController, ProveedorController, ArticuloController   CRUD con relaciones
│   │   ├── TipoDocumentoController, CiudadController,
│   │   │   FormaDePagoController, TipoArticuloController                 CRUD de catálogos
│   │   ├── FacturaController     Ventas y PDF
│   │   ├── DevolucionController  Devoluciones
│   │   └── ConsultaController    Reportes
│   ├── Models/               Modelos Eloquent: una clase por tabla y sus relaciones
│   └── Services/
│       └── FacturacionService    Lógica de la venta: IGV, totales y descuento de stock en una transacción
├── config/facturacion.php    Tasa de IGV, moneda y umbral de stock bajo
├── database/
│   ├── migrations/           Creación de las tablas por código
│   └── seeders/              Datos de ejemplo y usuario administrador
├── lang/es/                  Mensajes de validación en español
├── public/
│   ├── css/estilos.css       Estilos propios del sistema
│   ├── img/logo.svg          Logo
│   └── vendor/               Bootstrap y Bootstrap Icons (funcionan sin internet)
├── resources/views/          Vistas Blade (HTML)
│   ├── layouts/app           Plantilla con el menú lateral
│   ├── auth/login            Pantalla de login
│   ├── dashboard/            Panel principal
│   ├── catalogos/            Listado y formulario compartidos por los 4 catálogos
│   └── clientes/, proveedores/, articulos/, facturas/, devoluciones/, consultas/
├── routes/web.php            Rutas (todas protegidas con login salvo /login)
└── sql/tienda_quesos.sql     Script de la base de datos
```

## Base de datos

10 tablas del modelo: `tipo_documento`, `ciudad`, `forma_de_pago`, `tipo_articulo`, `cliente`, `proveedor`, `articulo`, `factura`, `detalle_factura` y `devolucion`, más `users` para el login.

## Integrantes

Carhuas Cutipa, Paula Sarela
Quiña Mamani, Shayla Vanessa
Rodrigo Miranda, María Fernanda Guadalupe
Chilo Gordillo, Nazareth Belu

