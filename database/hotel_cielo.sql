-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 11-12-2026 a las 17:49:33
-- Versión del servidor: 8.4.7
-- Versión de PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `hotel_cielo`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consumo_servicios`
--

DROP TABLE IF EXISTS `consumo_servicios`;
CREATE TABLE IF NOT EXISTS `consumo_servicios` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `reservacion_id` bigint UNSIGNED NOT NULL,
  `servicio_id` bigint UNSIGNED NOT NULL,
  `cantidad` int UNSIGNED NOT NULL DEFAULT '1',
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `estado` enum('pendiente','cobrado','cancelado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `registrado_por` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `consumo_servicios_servicio_id_foreign` (`servicio_id`),
  KEY `consumo_servicios_registrado_por_foreign` (`registrado_por`),
  KEY `consumo_servicios_reservacion_id_estado_index` (`reservacion_id`,`estado`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `habitacions`
--

DROP TABLE IF EXISTS `habitacions`;
CREATE TABLE IF NOT EXISTS `habitacions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipo_habitacion_id` bigint UNSIGNED NOT NULL,
  `numero` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `piso` int UNSIGNED NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `estado` enum('disponible','ocupada','limpieza','mantenimiento') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'disponible',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `habitacions_numero_unique` (`numero`),
  KEY `habitacions_tipo_habitacion_id_foreign` (`tipo_habitacion_id`)
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `habitacions`
--

INSERT INTO `habitacions` (`id`, `tipo_habitacion_id`, `numero`, `piso`, `descripcion`, `estado`, `created_at`, `updated_at`) VALUES
(1, 1, '101', 1, 'Habitación 101', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(2, 1, '102', 1, 'Habitación 102', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(3, 1, '103', 1, 'Habitación 103', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(4, 1, '104', 1, 'Habitación 104', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(5, 1, '105', 1, 'Habitación 105', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(6, 1, '106', 1, 'Habitación 106', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(7, 1, '107', 1, 'Habitación 107', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(8, 1, '108', 1, 'Habitación 108', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(9, 2, '201', 2, 'Habitación 201', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(10, 2, '202', 2, 'Habitación 202', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(11, 2, '203', 2, 'Habitación 203', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(12, 2, '204', 2, 'Habitación 204', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(13, 2, '205', 2, 'Habitación 205', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(14, 2, '206', 2, 'Habitación 206', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(15, 2, '207', 2, 'Habitación 207', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(16, 2, '208', 2, 'Habitación 208', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(17, 2, '209', 2, 'Habitación 209', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(18, 2, '210', 2, 'Habitación 210', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(19, 3, '301', 3, 'Habitación 301', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(20, 3, '302', 3, 'Habitación 302', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(21, 3, '303', 3, 'Habitación 303', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(22, 3, '304', 3, 'Habitación 304', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(23, 3, '305', 3, 'Habitación 305', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(24, 3, '306', 3, 'Habitación 306', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(25, 3, '307', 3, 'Habitación 307', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(26, 3, '308', 3, 'Habitación 308', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(27, 4, '401', 4, 'Habitación 401', 'limpieza', '2026-11-10 04:50:49', '2026-12-03 19:14:02'),
(28, 4, '402', 4, 'Habitación 402', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(29, 4, '403', 4, 'Habitación 403', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49'),
(30, 4, '404', 4, 'Habitación 404', 'disponible', '2026-11-10 04:50:49', '2026-11-10 04:50:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `huespedes`
--

DROP TABLE IF EXISTS `huespedes`;
CREATE TABLE IF NOT EXISTS `huespedes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `dni` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombres` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `huespedes_dni_unique` (`dni`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `huespedes`
--

INSERT INTO `huespedes` (`id`, `dni`, `nombres`, `apellidos`, `telefono`, `email`, `direccion`, `created_at`, `updated_at`) VALUES
(3, '12345678', 'Juan Carlos', 'Prueba Hotel', '987654321', 'prueba@hotmail.com', 'Calle Marina', '2026-11-10 08:11:52', '2026-11-10 08:11:52'),
(4, '77128701', 'Jhuber', 'Huisa Arango', '900028225', 'jhuber.huisa123@gmail.com', 'Av aviacion', '2026-11-10 08:22:52', '2026-11-12 05:31:54'),
(5, '72345678', 'Raul', 'Mendoza Pérez', '987654321', 'jar056364@gmail.com', 'Calle Marina', '2026-11-12 05:02:13', '2026-11-12 05:02:13'),
(7, '85691354', 'Yaneth', 'Castillo Torres', '927945504', 'jar056364@gmail.com', 'Av Pacifico', '2026-11-12 06:52:31', '2026-11-12 06:52:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_09_233823_create_tipo_habitacions_table', 2),
(5, '2026_11_09_234711_create_habitacions_table', 3),
(6, '2026_11_09_235449_create_huespeds_table', 4),
(7, '2026_11_09_235659_create_reservacions_table', 5),
(8, '2026_11_11_001612_create_roles_table', 6),
(9, '2026_11_11_002231_add_role_id_to_users_table', 7),
(10, '2026_11_12_021026_add_cancellation_fields_to_reservacions_table', 8),
(11, '2026_11_12_022106_create_pagos_table', 9),
(12, '2026_11_27_165833_create_reembolsos_table', 10),
(13, '2026_11_29_181739_create_servicios_table', 11),
(14, '2026_11_29_190855_create_consumo_servicios_table', 12);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

DROP TABLE IF EXISTS `pagos`;
CREATE TABLE IF NOT EXISTS `pagos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `reservacion_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo_pago` enum('efectivo','tarjeta','transferencia','yape','plin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('pendiente','completado','fallido','reembolsado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `referencia` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `fecha_pago` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pagos_codigo_unique` (`codigo`),
  KEY `pagos_reservacion_id_estado_index` (`reservacion_id`,`estado`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id`, `reservacion_id`, `codigo`, `monto`, `metodo_pago`, `estado`, `referencia`, `observaciones`, `fecha_pago`, `created_at`, `updated_at`) VALUES
(1, 6, 'PAG-261127-NJ3RUY', 80.00, 'efectivo', 'completado', '0000005', 'retrasos en el trasporte', '2026-11-27 21:15:49', '2026-11-27 21:15:49', '2026-11-27 21:15:49'),
(2, 4, 'PAG-261127-GC1SM1', 300.00, 'tarjeta', 'reembolsado', '0000006', NULL, '2026-11-27 21:17:03', '2026-11-27 21:17:03', '2026-11-29 22:04:31'),
(3, 8, 'PAG-261129-HTGDDZ', 80.00, 'transferencia', 'completado', '2', NULL, '2026-11-30 02:06:57', '2026-11-30 02:06:57', '2026-11-30 02:06:57'),
(4, 9, 'PAG-261129-ESGQT5', 240.00, 'tarjeta', 'completado', '3', NULL, '2026-11-30 02:12:25', '2026-11-30 02:12:25', '2026-11-30 02:12:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reembolsos`
--

DROP TABLE IF EXISTS `reembolsos`;
CREATE TABLE IF NOT EXISTS `reembolsos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `pago_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `motivo` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metodo_reembolso` enum('efectivo','transferencia','tarjeta','yape','plin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `referencia` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('pendiente','completado','fallido') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `fecha_reembolso` timestamp NULL DEFAULT NULL,
  `administrador_id` bigint UNSIGNED NOT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reembolsos_codigo_unique` (`codigo`),
  KEY `reembolsos_administrador_id_foreign` (`administrador_id`),
  KEY `reembolsos_pago_id_estado_index` (`pago_id`,`estado`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reembolsos`
--

INSERT INTO `reembolsos` (`id`, `pago_id`, `codigo`, `monto`, `motivo`, `metodo_reembolso`, `referencia`, `estado`, `fecha_reembolso`, `administrador_id`, `observaciones`, `created_at`, `updated_at`) VALUES
(1, 2, 'REF-261127-Y9VIJQ', 300.00, 'El cliente indica que la avitacion no esta en condiciones de alojar, y por falta de evitaciones no se va a poder mover', 'efectivo', '0000001', 'completado', '2026-11-29 22:04:31', 1, NULL, '2026-11-27 22:34:18', '2026-11-29 22:04:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservacions`
--

DROP TABLE IF EXISTS `reservacions`;
CREATE TABLE IF NOT EXISTS `reservacions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `huesped_id` bigint UNSIGNED NOT NULL,
  `habitacion_id` bigint UNSIGNED NOT NULL,
  `fecha_entrada` date NOT NULL,
  `fecha_salida` date NOT NULL,
  `cantidad_huespedes` int UNSIGNED NOT NULL,
  `precio_noche` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` enum('pendiente','confirmada','cancelada','en_curso','finalizada','no_show') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `metodo_pago` enum('en_linea','en_hotel') COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado_pago` enum('pendiente','pagado','reembolsado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `estado_garantia` enum('no_requerida','pendiente','garantizada','fallida') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no_requerida',
  `referencia_garantia` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `motivo_cancelacion` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelada_en` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservacions_codigo_unique` (`codigo`),
  KEY `reservacions_huesped_id_foreign` (`huesped_id`),
  KEY `reservacions_fecha_entrada_fecha_salida_index` (`fecha_entrada`,`fecha_salida`),
  KEY `reservacions_habitacion_id_estado_index` (`habitacion_id`,`estado`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reservacions`
--

INSERT INTO `reservacions` (`id`, `codigo`, `huesped_id`, `habitacion_id`, `fecha_entrada`, `fecha_salida`, `cantidad_huespedes`, `precio_noche`, `total`, `estado`, `metodo_pago`, `estado_pago`, `estado_garantia`, `referencia_garantia`, `observaciones`, `created_at`, `updated_at`, `motivo_cancelacion`, `cancelada_en`) VALUES
(4, 'HC-261110-HBDGTK', 3, 9, '2026-11-20', '2026-11-25', 2, 60.00, 300.00, 'cancelada', 'en_hotel', 'pagado', 'pendiente', NULL, NULL, '2026-11-10 08:11:52', '2026-11-30 04:43:04', 'nunca llego', '2026-11-30 04:43:04'),
(5, 'HC-261110-11V7R4', 4, 10, '2026-12-31', '2027-01-01', 2, 60.00, 60.00, 'pendiente', 'en_linea', 'pendiente', 'no_requerida', NULL, NULL, '2026-11-10 08:22:52', '2026-11-30 04:42:46', NULL, NULL),
(6, 'HC-261112-PPUM02', 5, 27, '2026-11-12', '2026-11-13', 4, 80.00, 80.00, 'cancelada', 'en_hotel', 'pagado', 'pendiente', NULL, NULL, '2026-11-12 05:02:13', '2026-11-30 04:42:22', 'nunca llego', '2026-11-30 04:42:22'),
(7, 'HC-261112-PHRADX', 7, 20, '2026-11-14', '2026-11-15', 1, 60.00, 60.00, 'cancelada', 'en_hotel', 'pendiente', 'pendiente', NULL, 'planeaba alojarse solo por la noche pero termino quedándose asta el medio día', '2026-11-12 06:53:31', '2026-11-12 07:18:33', NULL, NULL),
(8, 'HC-261119-MAHCGQ', 5, 27, '2026-11-20', '2026-11-21', 2, 80.00, 80.00, 'cancelada', 'en_hotel', 'pagado', 'pendiente', NULL, NULL, '2026-11-19 19:31:03', '2026-11-30 04:42:02', 'nunca llego', '2026-11-30 04:42:02'),
(9, 'HC-261129-HJGKLX', 4, 27, '2026-11-29', '2026-12-02', 4, 80.00, 240.00, 'finalizada', 'en_linea', 'pagado', 'no_requerida', NULL, NULL, '2026-11-30 02:10:32', '2026-12-03 19:14:02', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_nombre_unique` (`nombre`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'Control total del sistema y del hotel.', '2026-11-11 05:29:22', '2026-11-11 05:29:22'),
(2, 'Recepcionista', 'Gestiona huéspedes y operaciones de recepción.', '2026-11-11 05:29:22', '2026-11-11 05:29:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

DROP TABLE IF EXISTS `servicios`;
CREATE TABLE IF NOT EXISTS `servicios` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL DEFAULT '0.00',
  `tipo_cobro` enum('gratuito','por_uso','por_noche','por_reservacion') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'gratuito',
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `servicios_nombre_unique` (`nombre`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id`, `nombre`, `descripcion`, `precio`, `tipo_cobro`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Alojamiento', 'Servicio de hospedaje en las habitaciones del hotel.', 0.00, 'por_noche', 1, '2026-11-29 23:22:11', '2026-11-29 23:22:11'),
(2, 'Reservaciones', 'Gestión de reservas de habitaciones.', 0.00, 'gratuito', 1, '2026-11-29 23:22:11', '2026-11-29 23:22:11'),
(3, 'Estacionamiento', 'Espacio de estacionamiento para huéspedes.', 20.00, 'por_uso', 1, '2026-11-29 23:22:11', '2026-11-29 23:45:45'),
(4, 'Servicio a la habitación', 'Atención y servicios solicitados directamente a la habitación.', 0.00, 'por_uso', 1, '2026-11-29 23:22:11', '2026-11-29 23:47:45'),
(5, 'Lavandería', 'Servicio de lavado y planchado de prendas', 5.00, 'por_uso', 1, '2026-11-29 23:42:26', '2026-11-29 23:45:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('JGAFevj5aCVcCHw0g2AW8uaGNiXrr5ptgllLzFO5', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 OPR/141.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiazFVellZNkM1V1llcW1hMkxRa0d5ZFptSENxOGNYTk5OV0dxb0pBdSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJjYzM4Mzc2ZjM1YmY4MzNhYTRhZDJmYmI1ZjMwOTQyNGUwYmIyZWIxOWNiZWVlZDllMTE3ZTY2MDgyMWI4YmFkIjt9', 1796911411),
('ysZ0cizh943vTYtimadLWzQLcWn5D7uxVwmNDFku', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 OPR/141.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMUo4UjkxS3VNUENmRjN2TDlpVFcyN0tsNXFNS0h6akFlMWlBN0Z3NCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo2OiJpbmljaW8iO319', 1797009635),
('JzbR52oTzLrzbT5jAxgGVFRdAkxXIve85JFYshIJ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 OPR/141.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiVHM4SDVoU2hMd3MyU1hHRWFJWnFBZkxFeE9iSDRiQWhnZzhUMGlLUSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9zZXJ2aWNpb3MiO3M6NToicm91dGUiO3M6MjE6ImFkbWluLnNlcnZpY2lvcy5pbmRleCI7fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6NDc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9oYWJpdGFjaW9uZXM/cGFnZT0yIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiY2MzODM3NmYzNWJmODMzYWE0YWQyZmJiNWYzMDk0MjRlMGJiMmViMTljYmVlZWQ5ZTExN2U2NjA4MjFiOGJhZCI7fQ==', 1796912591);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_habitacions`
--

DROP TABLE IF EXISTS `tipo_habitacions`;
CREATE TABLE IF NOT EXISTS `tipo_habitacions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `capacidad` int UNSIGNED NOT NULL,
  `cantidad_habitaciones` int UNSIGNED NOT NULL,
  `precio_noche` decimal(10,2) NOT NULL DEFAULT '0.00',
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tipo_habitacions_nombre_unique` (`nombre`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_habitacions`
--

INSERT INTO `tipo_habitacions` (`id`, `nombre`, `descripcion`, `capacidad`, `cantidad_habitaciones`, `precio_noche`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Individual', 'Habitación para una persona con una cama individual.', 1, 8, 50.00, 1, '2026-11-10 04:45:46', '2026-11-10 06:12:20'),
(2, 'Doble', 'Habitación para dos personas con dos camas individuales.', 2, 10, 60.00, 1, '2026-11-10 04:45:46', '2026-11-10 06:12:26'),
(3, 'Matrimonial', 'Habitación para dos personas con una cama matrimonial.', 2, 8, 60.00, 1, '2026-11-10 04:45:46', '2026-11-10 06:12:30'),
(4, 'Familiar', 'Habitación familiar con capacidad para cuatro personas.', 4, 4, 80.00, 1, '2026-11-10 04:45:46', '2026-11-10 06:12:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'Administrador Hotel Cielo', 'jhuberabelhuisa@gmail.com', NULL, '$2y$12$bP9dK7ES6DhoLxcMaLM9reYoa2QT0Ds2unje3QTa96m97cg/8aRDe', NULL, '2026-11-11 04:20:27', '2026-11-11 05:32:18'),
(2, 2, 'Carlos', 'carlos@ejemplo.com', NULL, '$2y$12$pCo3GNu5./Ci.mI.QnPzFOE0LQ/OyigVBtEf/wbp4EXMHB2YL.QN6', NULL, '2026-11-30 01:48:29', '2026-11-30 01:48:29');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
