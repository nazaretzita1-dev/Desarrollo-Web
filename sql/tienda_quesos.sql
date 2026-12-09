-- =====================================================================
--  Tienda de Quesos - Script de la base de datos (MySQL / MariaDB)
--  Crea la base tienda_quesos con sus tablas, claves foráneas y datos
--  de ejemplo. Incluye la tabla users con el usuario del sistema:
--      Correo:     admin@quesos.com
--      Contraseña: admin123
--  Uso: phpMyAdmin > pestaña SQL (o Importar) > pegar/elegir este archivo.
--  OJO: borra y vuelve a crear las tablas si ya existían.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS tienda_quesos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_quesos;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `devolucion`;
DROP TABLE IF EXISTS `detalle_factura`;
DROP TABLE IF EXISTS `factura`;
DROP TABLE IF EXISTS `articulo`;
DROP TABLE IF EXISTS `proveedor`;
DROP TABLE IF EXISTS `cliente`;
DROP TABLE IF EXISTS `tipo_articulo`;
DROP TABLE IF EXISTS `forma_de_pago`;
DROP TABLE IF EXISTS `ciudad`;
DROP TABLE IF EXISTS `tipo_documento`;
DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `users` VALUES
(1,'Administrador','admin@quesos.com',NULL,'$2y$12$q0StFyH8eTJUB4RQN5XLBel1kMu1/Sl3lX9xFeRAu.UBgAyKEovk.',NULL,'2026-12-08 03:24:02','2026-12-08 03:24:02');
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_12_01_233630_create_tipo_documento_table',1),
(5,'2026_12_01_233646_create_ciudad_table',1),
(6,'2026_12_01_233655_create_forma_de_pago_table',1),
(7,'2026_12_01_233706_create_tipo_articulo_table',1),
(8,'2026_12_01_233736_create_cliente_table',1),
(9,'2026_12_01_233740_create_proveedor_table',1),
(10,'2026_12_01_233754_create_articulo_table',1),
(11,'2026_12_01_233804_create_factura_table',1),
(12,'2026_12_01_233823_create_detalle_factura_table',1),
(13,'2026_12_01_233831_create_devolucion_table',1);
CREATE TABLE `tipo_documento` (
  `id_tipo_documento` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `Descripcion` varchar(10) NOT NULL,
  PRIMARY KEY (`id_tipo_documento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `tipo_documento` VALUES
(1,'DNI'),
(2,'RUC'),
(3,'CE'),
(4,'Pasaporte');
CREATE TABLE `ciudad` (
  `Codigo_ciudad` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `Nombre_ciudad` varchar(30) NOT NULL,
  PRIMARY KEY (`Codigo_ciudad`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `ciudad` VALUES
(1,'Lima'),
(2,'Arequipa'),
(3,'Cusco'),
(4,'Trujillo');
CREATE TABLE `forma_de_pago` (
  `id_formapago` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `Descripcion_formapago` varchar(20) NOT NULL,
  PRIMARY KEY (`id_formapago`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `forma_de_pago` VALUES
(1,'Efectivo'),
(2,'Tarjeta de débito'),
(3,'Tarjeta de crédito'),
(4,'Transferencia'),
(5,'Yape / Plin');
CREATE TABLE `tipo_articulo` (
  `id_tipoarticulo` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `descripcion_articulo` varchar(30) NOT NULL,
  PRIMARY KEY (`id_tipoarticulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `tipo_articulo` VALUES
(1,'Quesos frescos'),
(2,'Quesos semimaduros'),
(3,'Quesos maduros'),
(4,'Quesos untables');
CREATE TABLE `cliente` (
  `Documento` varchar(15) NOT NULL,
  `cod_tipo_documento` int(10) unsigned NOT NULL,
  `Nombres` varchar(30) NOT NULL,
  `Apellidos` varchar(30) NOT NULL,
  `Direccion` varchar(100) DEFAULT NULL,
  `cod_ciudad` int(10) unsigned NOT NULL,
  `Telefono` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`Documento`),
  KEY `cliente_cod_tipo_documento_foreign` (`cod_tipo_documento`),
  KEY `cliente_cod_ciudad_foreign` (`cod_ciudad`),
  CONSTRAINT `cliente_cod_ciudad_foreign` FOREIGN KEY (`cod_ciudad`) REFERENCES `ciudad` (`Codigo_ciudad`),
  CONSTRAINT `cliente_cod_tipo_documento_foreign` FOREIGN KEY (`cod_tipo_documento`) REFERENCES `tipo_documento` (`id_tipo_documento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `cliente` VALUES
('12345678',1,'María','Quispe Huanca','Jr. Lima 456',1,'987654321'),
('20512345678',2,'Restaurante','El Buen Sabor SAC','Calle Mercaderes 210',2,'054223344'),
('45678912',1,'José','Pérez Condori','Av. Ejército 1020',2,'958741236');
CREATE TABLE `proveedor` (
  `No_documento` varchar(20) NOT NULL,
  `cod_tipo_documento` int(10) unsigned NOT NULL,
  `Nombre` varchar(30) NOT NULL,
  `Apellido` varchar(30) DEFAULT NULL,
  `Nombre_comercial` varchar(30) NOT NULL,
  `direccion` varchar(100) DEFAULT NULL,
  `cod_ciudad` int(10) unsigned NOT NULL,
  `Telefono` varchar(15) DEFAULT NULL,
  PRIMARY KEY (`No_documento`),
  KEY `proveedor_cod_tipo_documento_foreign` (`cod_tipo_documento`),
  KEY `proveedor_cod_ciudad_foreign` (`cod_ciudad`),
  CONSTRAINT `proveedor_cod_ciudad_foreign` FOREIGN KEY (`cod_ciudad`) REFERENCES `ciudad` (`Codigo_ciudad`),
  CONSTRAINT `proveedor_cod_tipo_documento_foreign` FOREIGN KEY (`cod_tipo_documento`) REFERENCES `tipo_documento` (`id_tipo_documento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `proveedor` VALUES
('20459876543',2,'Rosa','Mamani','Quesería Cusqueña EIRL','Calle Saphi 789',3,'084333444'),
('20601234567',2,'Carlos','Huamán','Lácteos del Valle SAC','Av. Los Andes 123',2,'054111222');
CREATE TABLE `articulo` (
  `id_articulo` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(30) NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  `precio_costo` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `cod_tipo_articulo` int(10) unsigned NOT NULL,
  `cod_proveedor` varchar(20) NOT NULL,
  `fecha_ingreso` date NOT NULL,
  PRIMARY KEY (`id_articulo`),
  KEY `articulo_cod_tipo_articulo_foreign` (`cod_tipo_articulo`),
  KEY `articulo_cod_proveedor_foreign` (`cod_proveedor`),
  CONSTRAINT `articulo_cod_proveedor_foreign` FOREIGN KEY (`cod_proveedor`) REFERENCES `proveedor` (`No_documento`),
  CONSTRAINT `articulo_cod_tipo_articulo_foreign` FOREIGN KEY (`cod_tipo_articulo`) REFERENCES `tipo_articulo` (`id_tipoarticulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `articulo` VALUES
(1,'Queso fresco',18.50,12.00,40,1,'20601234567','2026-11-01'),
(2,'Mozzarella',22.00,14.50,30,1,'20601234567','2026-11-01'),
(3,'Queso paria',28.00,19.00,15,1,'20601234567','2026-11-03'),
(4,'Queso andino',35.00,24.00,12,2,'20601234567','2026-11-05'),
(5,'Gouda',42.00,29.00,8,2,'20601234567','2026-11-05'),
(6,'Parmesano',55.00,38.00,4,3,'20459876543','2026-11-10'),
(7,'Queso crema untable',12.00,8.00,3,4,'20601234567','2026-11-10');
CREATE TABLE `factura` (
  `Nmr_factura` varchar(20) NOT NULL,
  `cod_cliente` varchar(15) NOT NULL,
  `Nombre_empleado` varchar(30) NOT NULL,
  `Fecha_facturacion` date NOT NULL,
  `cod_formapago` int(10) unsigned NOT NULL,
  `total_factura` decimal(12,2) NOT NULL,
  `IVA` decimal(12,2) NOT NULL,
  PRIMARY KEY (`Nmr_factura`),
  KEY `factura_cod_cliente_foreign` (`cod_cliente`),
  KEY `factura_cod_formapago_foreign` (`cod_formapago`),
  CONSTRAINT `factura_cod_cliente_foreign` FOREIGN KEY (`cod_cliente`) REFERENCES `cliente` (`Documento`),
  CONSTRAINT `factura_cod_formapago_foreign` FOREIGN KEY (`cod_formapago`) REFERENCES `forma_de_pago` (`id_formapago`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `detalle_factura` (
  `cod_factura` varchar(20) NOT NULL,
  `cod_articulo` int(10) unsigned NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  PRIMARY KEY (`cod_factura`,`cod_articulo`),
  KEY `detalle_factura_cod_articulo_foreign` (`cod_articulo`),
  CONSTRAINT `detalle_factura_cod_articulo_foreign` FOREIGN KEY (`cod_articulo`) REFERENCES `articulo` (`id_articulo`),
  CONSTRAINT `detalle_factura_cod_factura_foreign` FOREIGN KEY (`cod_factura`) REFERENCES `factura` (`Nmr_factura`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `devolucion` (
  `id_devolucion` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `cod_detallefactura` varchar(20) NOT NULL,
  `cod_detallearticulo` int(10) unsigned NOT NULL,
  `Motivo` varchar(100) NOT NULL,
  `Fecha_devolucion` date NOT NULL,
  `cantidad` int(11) NOT NULL,
  PRIMARY KEY (`id_devolucion`),
  KEY `devolucion_cod_detallefactura_cod_detallearticulo_foreign` (`cod_detallefactura`,`cod_detallearticulo`),
  CONSTRAINT `devolucion_cod_detallefactura_cod_detallearticulo_foreign` FOREIGN KEY (`cod_detallefactura`, `cod_detallearticulo`) REFERENCES `detalle_factura` (`cod_factura`, `cod_articulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
