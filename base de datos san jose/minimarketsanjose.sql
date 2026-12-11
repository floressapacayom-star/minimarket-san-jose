-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 11-12-2026 a las 18:31:02
-- Versión del servidor: 8.4.7
-- Versión de PHP: 8.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `minimarketsanjose`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ajustes_inventario`
--

DROP TABLE IF EXISTS `ajustes_inventario`;
CREATE TABLE IF NOT EXISTS `ajustes_inventario` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `fecha_at` datetime NOT NULL,
  `motivo` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `idempotencia` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ajustes_inventario_idempotencia_unique` (`idempotencia`),
  KEY `ajustes_inventario_usuario_id_foreign` (`usuario_id`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ajustes_inventario`
--

INSERT INTO `ajustes_inventario` (`id`, `usuario_id`, `fecha_at`, `motivo`, `tipo`, `idempotencia`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-11-19 01:12:54', 'Bolsa dañada', 'MERMA', 'dfbb20b2-4a3f-4bed-b383-11d61fe138d5', '2026-11-19 06:12:54', '2026-11-19 06:12:54'),
(2, 1, '2026-11-19 01:14:22', 'Perdida', 'CONTEO', 'c06558a5-4bf9-4118-9b6a-10c7eca05a26', '2026-11-19 06:14:22', '2026-11-19 06:14:22'),
(3, 1, '2026-11-19 01:24:57', 'Conte 18', 'CONTEO', '9138989a-f74b-4de5-9b35-2c873352e6a5', '2026-11-19 06:24:57', '2026-11-19 06:24:57'),
(4, 1, '2026-11-19 04:08:49', 'Separacion', 'INICIAL', '4bb5bd68-965b-4d92-b201-fd2a5ba8ab59', '2026-11-19 09:08:49', '2026-11-19 09:08:49'),
(5, 1, '2026-12-03 00:35:12', 'En fisico', 'INICIAL', 'ec33b75f-42ae-4e78-b4c8-36699ef91564', '2026-12-03 05:35:12', '2026-12-03 05:35:12'),
(6, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'b89c3694-e365-4ec1-9f32-7c9cfcf3e8d1', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(7, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '623264d6-2974-4815-9a95-7b5e545a4cbb', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(8, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'e6d2bcfd-cbff-45d6-a1b9-01fa1ba69934', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(9, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '86a27445-2ef3-4d86-a1a1-117b7ab5589e', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(10, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '50dbc99f-55ca-4d88-ba80-ac703c948728', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(11, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '15acd8e4-c760-4e8e-9f14-641cd4c431d0', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(12, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '3382ea81-7678-4e17-bbf8-d193e3de2ad5', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(13, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'ba201562-ca85-4137-b6d1-d19122ce790b', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(14, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'eaaace6c-aefe-472f-aa22-ee966d3a58d1', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(15, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'aa60676c-69b5-4504-998e-b9c093d08a3f', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(16, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '20d1ab4f-ae68-4e55-9343-00f66c0f7de6', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(17, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'e74277aa-4915-4b9b-a535-70d5af8a74c7', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(18, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'c68f45bb-a734-42e1-b8b1-79f05314621a', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(19, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'f10bc746-1fd0-4295-825d-83ba24e00351', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(20, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '900b8679-9fad-4701-8f5a-6d3e2772222a', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(21, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '4c7c3fbf-da57-41d6-8b38-82ee85ab5386', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(22, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'cfb6c334-640a-4ef9-b6ef-3f2e0048b3b5', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(23, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '07197701-b7b2-44d6-bd2f-cfcd60a3621b', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(24, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '7b3f3376-952f-4bed-8916-77f37f97e4e1', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(25, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '8be7c606-e7cd-4491-b4ba-a005e52e4572', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(26, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '0ba629e6-9637-4e2e-99ae-c6df95be3dcd', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(27, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'ed0b524d-204d-417e-92cf-d103680102ec', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(28, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'a7a963cb-f43b-48dd-b787-ec816e8de86c', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(29, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '6b50720c-ff98-49e6-b510-19979bb96b99', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(30, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '41a28c99-687b-45d5-8c0e-aa566be3d9be', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(31, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'ac55cf7a-af57-4476-b6cf-1ced8bd4b11a', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(32, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'e63efb00-d4d8-41e1-a2c7-57747ea6fbe7', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(33, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'fafd70d5-b39b-4c7d-92b3-64bb391f065a', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(34, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'ea588705-db66-4322-a4d9-f1e4ad17f751', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(35, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'e376c7fe-6f10-4fe0-a185-b6ed423e0332', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(36, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '1f91ad9b-c936-4498-8e11-1eb85e514980', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(37, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '07e3d0ca-c507-4f86-8f08-0336efebcdeb', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(38, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '413524f2-70d8-455a-a1dd-0495a9b3e5ec', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(39, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '6265724f-a06c-4059-aa80-9ff0ac1aa03e', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(40, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '9254b4c1-2f1b-4886-8d21-d983e20d1cb7', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(41, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '02654f7b-cc21-48db-ad3a-cd9b367d2cd3', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(42, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', '0b25965b-8e6e-480b-bbab-3f640bf06e6b', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(43, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'ae58e7f5-6e22-4f0a-93ed-d8069749a408', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(44, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'f7cc3b4b-3f7e-4fb2-aa0c-1a34ddce3404', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(45, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'c741e5d8-99c5-4cb5-8538-5304f8ff68e2', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(46, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'd40be1ab-db53-456c-8150-027a020fdfcf', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(47, 1, '2026-12-03 00:39:18', 'Inventario inicial de demostracion. Cantidades, costos y fechas simulados.', 'INICIAL', 'edbe2432-2e47-4c27-a78f-82fb99f2354e', '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(48, 1, '2026-12-03 01:03:18', 'Fisico', 'INICIAL', '8765e441-890b-4692-a0a7-0a624c42ad95', '2026-12-03 06:03:18', '2026-12-03 06:03:18'),
(49, 1, '2026-12-03 02:17:30', 'AÑADIDO EXTRA', 'INICIAL', '752f4a24-98c8-4286-b941-6b9d10ccfaa8', '2026-12-03 07:17:30', '2026-12-03 07:17:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignaciones_venta_lote`
--

DROP TABLE IF EXISTS `asignaciones_venta_lote`;
CREATE TABLE IF NOT EXISTS `asignaciones_venta_lote` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `detalle_venta_id` bigint UNSIGNED NOT NULL,
  `lote_id` bigint UNSIGNED NOT NULL,
  `cantidad` int UNSIGNED NOT NULL,
  `costo_unitario` decimal(12,4) NOT NULL,
  `importe_asignado` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asignaciones_venta_lote_detalle_venta_id_foreign` (`detalle_venta_id`),
  KEY `asignaciones_venta_lote_lote_id_foreign` (`lote_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `asignaciones_venta_lote`
--

INSERT INTO `asignaciones_venta_lote` (`id`, `detalle_venta_id`, `lote_id`, `cantidad`, `costo_unitario`, `importe_asignado`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 3.2000, 9.00, '2026-11-19 04:48:36', '2026-11-19 04:48:36'),
(2, 2, 1, 2, 3.2000, 9.00, '2026-11-19 05:07:01', '2026-11-19 05:07:01'),
(3, 3, 1, 2, 3.2000, 9.00, '2026-11-19 05:55:27', '2026-11-19 05:55:27'),
(4, 4, 18, 2, 1.0500, 3.00, '2026-12-03 06:49:54', '2026-12-03 06:49:54'),
(5, 5, 18, 2, 1.0500, 2.50, '2026-12-03 07:32:54', '2026-12-03 07:32:54'),
(6, 6, 49, 2, 2.0000, 7.00, '2026-12-03 20:06:00', '2026-12-03 20:06:00'),
(7, 7, 14, 2, 2.3800, 6.80, '2026-12-03 20:06:00', '2026-12-03 20:06:00'),
(8, 8, 21, 2, 3.1500, 9.00, '2026-12-03 20:06:35', '2026-12-03 20:06:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditorias`
--

DROP TABLE IF EXISTS `auditorias`;
CREATE TABLE IF NOT EXISTS `auditorias` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `accion` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entidad` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entidad_id` bigint UNSIGNED NOT NULL,
  `fecha_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `auditorias_usuario_id_foreign` (`usuario_id`),
  KEY `auditorias_fecha_at_index` (`fecha_at`)
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `auditorias`
--

INSERT INTO `auditorias` (`id`, `usuario_id`, `accion`, `entidad`, `entidad_id`, `fecha_at`) VALUES
(1, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 4, '2026-11-19 04:08:49'),
(2, 1, 'USUARIO_ACTUALIZADO', 'users', 4, '2026-11-19 14:09:27'),
(3, 1, 'USUARIO_ACTUALIZADO', 'users', 2, '2026-11-19 14:19:51'),
(4, 1, 'USUARIO_CREADO', 'users', 5, '2026-11-19 14:32:08'),
(5, 1, 'USUARIO_ACTUALIZADO', 'users', 3, '2026-11-19 14:38:25'),
(6, 2, 'CIERRE_CAJA', 'sesiones_caja', 2, '2026-11-19 14:48:31'),
(7, 4, 'APERTURA_CAJA', 'sesiones_caja', 3, '2026-11-19 14:59:16'),
(8, 2, 'APERTURA_CAJA', 'sesiones_caja', 4, '2026-11-19 14:59:49'),
(9, 1, 'CONFIGURACION_ACTUALIZADA', 'configuraciones', 0, '2026-11-19 15:41:01'),
(10, 1, 'CIERRE_CAJA', 'sesiones_caja', 4, '2026-11-27 17:45:50'),
(11, 1, 'CIERRE_CAJA', 'sesiones_caja', 3, '2026-11-27 17:46:05'),
(12, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 5, '2026-12-03 00:35:12'),
(13, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 6, '2026-12-03 00:39:18'),
(14, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 7, '2026-12-03 00:39:18'),
(15, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 8, '2026-12-03 00:39:18'),
(16, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 9, '2026-12-03 00:39:18'),
(17, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 10, '2026-12-03 00:39:18'),
(18, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 11, '2026-12-03 00:39:18'),
(19, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 12, '2026-12-03 00:39:18'),
(20, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 13, '2026-12-03 00:39:18'),
(21, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 14, '2026-12-03 00:39:18'),
(22, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 15, '2026-12-03 00:39:18'),
(23, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 16, '2026-12-03 00:39:18'),
(24, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 17, '2026-12-03 00:39:18'),
(25, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 18, '2026-12-03 00:39:18'),
(26, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 19, '2026-12-03 00:39:18'),
(27, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 20, '2026-12-03 00:39:18'),
(28, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 21, '2026-12-03 00:39:18'),
(29, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 22, '2026-12-03 00:39:18'),
(30, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 23, '2026-12-03 00:39:18'),
(31, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 24, '2026-12-03 00:39:18'),
(32, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 25, '2026-12-03 00:39:18'),
(33, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 26, '2026-12-03 00:39:18'),
(34, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 27, '2026-12-03 00:39:18'),
(35, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 28, '2026-12-03 00:39:18'),
(36, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 29, '2026-12-03 00:39:18'),
(37, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 30, '2026-12-03 00:39:18'),
(38, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 31, '2026-12-03 00:39:18'),
(39, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 32, '2026-12-03 00:39:18'),
(40, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 33, '2026-12-03 00:39:18'),
(41, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 34, '2026-12-03 00:39:18'),
(42, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 35, '2026-12-03 00:39:18'),
(43, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 36, '2026-12-03 00:39:18'),
(44, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 37, '2026-12-03 00:39:18'),
(45, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 38, '2026-12-03 00:39:18'),
(46, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 39, '2026-12-03 00:39:18'),
(47, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 40, '2026-12-03 00:39:18'),
(48, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 41, '2026-12-03 00:39:18'),
(49, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 42, '2026-12-03 00:39:18'),
(50, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 43, '2026-12-03 00:39:18'),
(51, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 44, '2026-12-03 00:39:18'),
(52, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 45, '2026-12-03 00:39:18'),
(53, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 46, '2026-12-03 00:39:18'),
(54, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 47, '2026-12-03 00:39:18'),
(55, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 48, '2026-12-03 01:03:18'),
(56, 1, 'COMPRA_RECIBIDA', 'compras', 4, '2026-12-03 01:15:28'),
(57, 2, 'APERTURA_CAJA', 'sesiones_caja', 5, '2026-12-03 01:48:06'),
(58, 2, 'VENTA_CONFIRMADA', 'ventas', 4, '2026-12-03 01:49:54'),
(59, 1, 'CIERRE_CAJA', 'sesiones_caja', 5, '2026-12-03 02:04:19'),
(60, 1, 'INVENTARIO_INICIAL', 'ajustes_inventario', 49, '2026-12-03 02:17:30'),
(61, 2, 'APERTURA_CAJA', 'sesiones_caja', 6, '2026-12-03 02:21:19'),
(62, 1, 'VENTA_ANULADA', 'devoluciones', 3, '2026-12-03 02:24:25'),
(63, 1, 'AUTORIZACION_DESCUENTO', 'autorizaciones_descuento', 1, '2026-12-03 02:31:28'),
(64, 2, 'VENTA_CONFIRMADA', 'ventas', 5, '2026-12-03 02:32:54'),
(65, 1, 'GASTO_CAJA', 'gastos', 2, '2026-12-03 02:34:36'),
(66, 2, 'CIERRE_CAJA', 'sesiones_caja', 6, '2026-12-03 02:37:07'),
(67, 1, 'CONFIGURACION_ACTUALIZADA', 'configuraciones', 0, '2026-12-03 14:12:22'),
(68, 1, 'CONFIGURACION_ACTUALIZADA', 'configuraciones', 0, '2026-12-03 14:12:34'),
(69, 2, 'APERTURA_CAJA', 'sesiones_caja', 7, '2026-12-03 15:04:44'),
(70, 2, 'VENTA_CONFIRMADA', 'ventas', 6, '2026-12-03 15:06:00'),
(71, 2, 'VENTA_CONFIRMADA', 'ventas', 7, '2026-12-03 15:06:35'),
(72, 1, 'AUTORIZACION_DESCUENTO', 'autorizaciones_descuento', 2, '2026-12-03 15:09:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autorizaciones_descuento`
--

DROP TABLE IF EXISTS `autorizaciones_descuento`;
CREATE TABLE IF NOT EXISTS `autorizaciones_descuento` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `administrador_id` bigint UNSIGNED NOT NULL,
  `cajero_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `detalle_venta_id` bigint UNSIGNED DEFAULT NULL,
  `importe` decimal(12,2) NOT NULL,
  `motivo` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expira_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `autorizaciones_descuento_detalle_venta_id_unique` (`detalle_venta_id`),
  KEY `autorizaciones_descuento_administrador_id_foreign` (`administrador_id`),
  KEY `autorizaciones_descuento_producto_id_foreign` (`producto_id`),
  KEY `autorizaciones_descuento_cajero_id_expira_at_index` (`cajero_id`,`expira_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `autorizaciones_descuento`
--

INSERT INTO `autorizaciones_descuento` (`id`, `administrador_id`, `cajero_id`, `producto_id`, `detalle_venta_id`, `importe`, `motivo`, `expira_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 15, 5, 0.50, 'Promoción de ayer', '2026-12-03 03:01:28', '2026-12-03 07:31:28', '2026-12-03 07:32:54'),
(2, 1, 2, 4, NULL, 1.00, 'Promoción', '2026-12-03 15:39:38', '2026-12-03 20:09:38', '2026-12-03 20:09:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cajas`
--

DROP TABLE IF EXISTS `cajas`;
CREATE TABLE IF NOT EXISTS `cajas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cajas_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cajas`
--

INSERT INTO `cajas` (`id`, `codigo`, `nombre`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'CAJA-01', 'Caja 01', 1, '2026-11-19 04:33:49', '2026-11-19 04:33:49'),
(2, 'CAJA-02', 'Caja 02', 1, '2026-11-19 19:58:20', '2026-11-19 19:58:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categorias_codigo_unique` (`codigo`),
  UNIQUE KEY `categorias_nombre_unique` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `codigo`, `nombre`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'ABA', 'Abarrotes', 1, '2026-11-19 03:49:18', '2026-11-26 20:14:26'),
(2, 'BEB', 'Bebidas', 1, '2026-11-26 20:07:34', '2026-11-26 20:07:34'),
(3, 'LAC', 'Lacteos', 1, '2026-11-26 20:07:45', '2026-11-26 20:07:45'),
(4, 'CAR', 'Carnes', 1, '2026-11-26 20:07:59', '2026-11-26 20:07:59'),
(5, 'PAN', 'Panaderia', 1, '2026-11-26 20:08:13', '2026-11-26 20:08:13'),
(6, 'FRU', 'Frutas', 1, '2026-11-26 20:08:24', '2026-11-26 20:08:24'),
(7, 'VER', 'Verduras', 1, '2026-11-26 20:08:34', '2026-11-26 20:08:34'),
(8, 'HIG', 'Higiene personal', 1, '2026-11-26 20:08:53', '2026-11-26 20:08:53'),
(9, 'LIC', 'Licores', 1, '2026-11-26 20:09:02', '2026-11-26 20:09:02'),
(10, 'LIM', 'Limpieza del hogas', 1, '2026-11-26 20:09:35', '2026-11-26 20:09:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

DROP TABLE IF EXISTS `clientes`;
CREATE TABLE IF NOT EXISTS `clientes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipo_documento` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero_documento` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clientes_tipo_documento_numero_documento_unique` (`tipo_documento`,`numero_documento`),
  KEY `clientes_nombre_index` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `tipo_documento`, `numero_documento`, `nombre`, `telefono`, `email`, `direccion`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'DNI', '73444455', 'Mario', '923421456', 'mario@gmail.com', 'Lima', 1, '2026-11-19 05:52:35', '2026-12-03 19:51:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

DROP TABLE IF EXISTS `compras`;
CREATE TABLE IF NOT EXISTS `compras` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `proveedor_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `referencia` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BORRADOR',
  `total` decimal(12,2) NOT NULL,
  `recepcion_at` datetime DEFAULT NULL,
  `idempotencia` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observacion` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `compras_proveedor_id_referencia_unique` (`proveedor_id`,`referencia`),
  UNIQUE KEY `compras_idempotencia_unique` (`idempotencia`),
  KEY `compras_usuario_id_foreign` (`usuario_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `proveedor_id`, `usuario_id`, `referencia`, `estado`, `total`, `recepcion_at`, `idempotencia`, `observacion`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Arroz 100 kg', 'CANCELADA', 300.00, NULL, NULL, NULL, '2026-11-19 04:16:01', '2026-11-19 04:16:31'),
(2, 1, 1, 'Arroz', 'RECIBIDA', 32.00, '2026-11-18 23:18:43', 'fccfa58b-f4f6-4efa-b015-bca9ac7a4f1e', NULL, '2026-11-19 04:17:05', '2026-11-19 04:18:43'),
(3, 1, 1, 'Arroz kG', 'RECIBIDA', 90.00, '2026-11-19 01:23:01', 'ddf32e37-068f-47ca-8e4e-df53c1f77567', NULL, '2026-11-19 06:22:38', '2026-11-19 06:23:01'),
(4, 1, 1, 'Botellas de agua', 'RECIBIDA', 9.00, '2026-12-03 01:15:28', 'eb1e575d-c917-4153-9acd-6990c7d94b14', NULL, '2026-12-03 06:14:59', '2026-12-03 06:15:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuraciones`
--

DROP TABLE IF EXISTS `configuraciones`;
CREATE TABLE IF NOT EXISTS `configuraciones` (
  `clave` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `valor` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `configuraciones`
--

INSERT INTO `configuraciones` (`clave`, `valor`) VALUES
('direccion', 'Peru'),
('nombre', 'Minimarket San José'),
('pie_ticket', 'Gracias por su compra.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ajustes`
--

DROP TABLE IF EXISTS `detalle_ajustes`;
CREATE TABLE IF NOT EXISTS `detalle_ajustes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `ajuste_id` bigint UNSIGNED NOT NULL,
  `lote_id` bigint UNSIGNED NOT NULL,
  `cantidad_delta` int NOT NULL,
  `costo_unitario` decimal(12,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detalle_ajustes_ajuste_id_foreign` (`ajuste_id`),
  KEY `detalle_ajustes_lote_id_foreign` (`lote_id`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_ajustes`
--

INSERT INTO `detalle_ajustes` (`id`, `ajuste_id`, `lote_id`, `cantidad_delta`, `costo_unitario`, `created_at`, `updated_at`) VALUES
(1, 1, 1, -1, 3.2000, '2026-11-19 06:12:54', '2026-11-19 06:12:54'),
(2, 2, 1, -2, 3.2000, '2026-11-19 06:14:22', '2026-11-19 06:14:22'),
(3, 3, 2, -2, 4.5000, '2026-11-19 06:24:57', '2026-11-19 06:24:57'),
(4, 4, 3, 14, 4.6000, '2026-11-19 09:08:49', '2026-11-19 09:08:49'),
(5, 5, 4, 200, 3.5000, '2026-12-03 05:35:12', '2026-12-03 05:35:12'),
(6, 6, 5, 230, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(7, 7, 6, 250, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(8, 8, 7, 250, 1.4000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(9, 9, 8, 250, 2.1000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(10, 10, 9, 250, 0.3500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(11, 11, 10, 250, 3.5000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(12, 12, 11, 250, 0.7000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(13, 13, 12, 200, 3.8500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(14, 14, 13, 250, 2.8000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(15, 15, 14, 250, 2.3800, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(16, 16, 15, 250, 8.4000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(17, 17, 16, 250, 2.6600, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(18, 18, 17, 250, 0.8400, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(19, 19, 18, 280, 1.0500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(20, 20, 19, 280, 1.7500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(21, 21, 20, 200, 8.0500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(22, 22, 21, 240, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(23, 23, 22, 240, 2.1000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(24, 24, 23, 280, 2.9400, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(25, 25, 24, 240, 4.5500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(26, 26, 25, 200, 12.6000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(27, 27, 26, 200, 8.0500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(28, 28, 27, 240, 3.8500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(29, 29, 28, 200, 2.4500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(30, 30, 29, 280, 4.5500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(31, 31, 30, 240, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(32, 32, 31, 240, 1.0500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(33, 33, 32, 240, 2.4500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(34, 34, 33, 240, 3.5000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(35, 35, 34, 280, 1.7500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(36, 36, 35, 240, 2.1000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(37, 37, 36, 240, 2.8000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(38, 38, 37, 280, 4.2000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(39, 39, 38, 240, 2.1000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(40, 40, 39, 240, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(41, 41, 40, 240, 0.8400, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(42, 42, 41, 280, 3.8500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(43, 43, 42, 240, 2.4500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(44, 44, 43, 240, 2.8000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(45, 45, 44, 280, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(46, 46, 45, 240, 4.9000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(47, 47, 46, 200, 12.6000, '2026-12-03 05:39:18', '2026-12-03 05:39:18'),
(48, 48, 47, 10, 3.5000, '2026-12-03 06:03:18', '2026-12-03 06:03:18'),
(49, 49, 49, 25, 2.0000, '2026-12-03 07:17:30', '2026-12-03 07:17:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_compras`
--

DROP TABLE IF EXISTS `detalle_compras`;
CREATE TABLE IF NOT EXISTS `detalle_compras` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `compra_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `cantidad` int UNSIGNED NOT NULL,
  `costo_unitario` decimal(12,4) NOT NULL,
  `codigo_lote` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vencimiento` date DEFAULT NULL,
  `importe` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detalle_compras_compra_id_foreign` (`compra_id`),
  KEY `detalle_compras_producto_id_foreign` (`producto_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_compras`
--

INSERT INTO `detalle_compras` (`id`, `compra_id`, `producto_id`, `cantidad`, `costo_unitario`, `codigo_lote`, `vencimiento`, `importe`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 100, 3.0000, '', NULL, 300.00, '2026-11-19 04:16:01', '2026-11-19 04:16:01'),
(2, 2, 1, 10, 3.2000, '001', '2026-11-18', 32.00, '2026-11-19 04:17:05', '2026-11-19 04:18:43'),
(3, 3, 1, 20, 4.5000, 'ARROZ-3', '2026-11-18', 90.00, '2026-11-19 06:22:38', '2026-11-19 06:23:01'),
(4, 4, 15, 10, 0.9000, 'MINILOTEAGUA', '2028-12-30', 9.00, '2026-12-03 06:14:59', '2026-12-03 06:15:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_devoluciones`
--

DROP TABLE IF EXISTS `detalle_devoluciones`;
CREATE TABLE IF NOT EXISTS `detalle_devoluciones` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `devolucion_id` bigint UNSIGNED NOT NULL,
  `asignacion_venta_lote_id` bigint UNSIGNED NOT NULL,
  `cantidad` int UNSIGNED NOT NULL,
  `destino` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `importe` decimal(12,2) NOT NULL,
  `costo` decimal(14,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `det_dev_asignacion_unique` (`devolucion_id`,`asignacion_venta_lote_id`),
  KEY `det_dev_asignacion_fk` (`asignacion_venta_lote_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_devoluciones`
--

INSERT INTO `detalle_devoluciones` (`id`, `devolucion_id`, `asignacion_venta_lote_id`, `cantidad`, `destino`, `importe`, `costo`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, 'REINTEGRAR', 4.50, 3.2000, '2026-11-19 06:36:55', '2026-11-19 06:36:55'),
(2, 2, 2, 2, 'REINTEGRAR', 9.00, 6.4000, '2026-11-19 06:44:06', '2026-11-19 06:44:06'),
(3, 3, 4, 2, 'REINTEGRAR', 3.00, 2.1000, '2026-12-03 07:24:25', '2026-12-03 07:24:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

DROP TABLE IF EXISTS `detalle_ventas`;
CREATE TABLE IF NOT EXISTS `detalle_ventas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `venta_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `sku_historico` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_historico` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad` int UNSIGNED NOT NULL,
  `precio_unitario` decimal(12,2) NOT NULL,
  `descuento` decimal(12,2) NOT NULL DEFAULT '0.00',
  `importe` decimal(12,2) NOT NULL,
  `costo_total` decimal(14,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detalle_ventas_venta_id_foreign` (`venta_id`),
  KEY `detalle_ventas_producto_id_foreign` (`producto_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id`, `venta_id`, `producto_id`, `sku_historico`, `nombre_historico`, `cantidad`, `precio_unitario`, `descuento`, `importe`, `costo_total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'ARR-001', 'Arroz de 1kg', 2, 4.50, 0.00, 9.00, 6.4000, '2026-11-19 04:48:36', '2026-11-19 04:48:36'),
(2, 2, 1, 'ARR-001', 'Arroz de 1kg', 2, 4.50, 0.00, 9.00, 6.4000, '2026-11-19 05:07:01', '2026-11-19 05:07:01'),
(3, 3, 1, 'ARR-001', 'Arroz de 1kg', 2, 4.50, 0.00, 9.00, 6.4000, '2026-11-19 05:55:27', '2026-11-19 05:55:27'),
(4, 4, 15, '015', 'Agua sin gas 625 ml', 2, 1.50, 0.00, 3.00, 2.1000, '2026-12-03 06:49:54', '2026-12-03 06:49:54'),
(5, 5, 15, '015', 'Agua sin gas 625 ml', 2, 1.50, 0.50, 2.50, 2.1000, '2026-12-03 07:32:54', '2026-12-03 07:32:54'),
(6, 6, 4, '004', 'Aceite', 2, 3.50, 0.00, 7.00, 4.0000, '2026-12-03 20:06:00', '2026-12-03 20:06:00'),
(7, 6, 11, '011', 'Avena tradicional 300 g', 2, 3.40, 0.00, 6.80, 4.7600, '2026-12-03 20:06:00', '2026-12-03 20:06:00'),
(8, 7, 18, '018', 'Jugo en caja 1 L', 2, 4.50, 0.00, 9.00, 6.3000, '2026-12-03 20:06:35', '2026-12-03 20:06:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `devoluciones`
--

DROP TABLE IF EXISTS `devoluciones`;
CREATE TABLE IF NOT EXISTS `devoluciones` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `venta_id` bigint UNSIGNED NOT NULL,
  `sesion_caja_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `tipo` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DEVOLUCION',
  `fecha_at` datetime NOT NULL,
  `motivo` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `aceptacion_efectivo` tinyint(1) NOT NULL,
  `idempotencia` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `huella_solicitud` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `devoluciones_idempotencia_unique` (`idempotencia`),
  KEY `devoluciones_venta_id_foreign` (`venta_id`),
  KEY `devoluciones_sesion_caja_id_foreign` (`sesion_caja_id`),
  KEY `devoluciones_usuario_id_foreign` (`usuario_id`),
  KEY `devoluciones_fecha_at_index` (`fecha_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `devoluciones`
--

INSERT INTO `devoluciones` (`id`, `venta_id`, `sesion_caja_id`, `usuario_id`, `tipo`, `fecha_at`, `motivo`, `total`, `aceptacion_efectivo`, `idempotencia`, `huella_solicitud`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 1, 'DEVOLUCION', '2026-11-19 01:36:55', 'Cambio de decisión', 4.50, 1, '73997ae2-9136-4632-803e-a03f9c85ab5a', '399dd90d60fb23142148ca10c20b5a2f946a7c8a7d957599c7481bd2641014ff', '2026-11-19 06:36:55', '2026-11-19 06:36:55'),
(2, 2, 2, 1, 'ANULACION', '2026-11-19 01:44:06', 'Problemas de atención', 9.00, 1, '2cfb86fc-de25-4ac6-92a1-93257017df9c', 'eedb2db091ff9310bc22232f3ab03dc42a73494a90b19edaf7b2b07db3f7b029', '2026-11-19 06:44:06', '2026-11-19 06:44:06'),
(3, 4, 6, 1, 'ANULACION', '2026-12-03 02:24:25', 'No quizo', 3.00, 1, 'c0190f3b-d0d6-468f-9f17-7163e73593c2', '935a68793b2ff206fe77e1303b77e00500f0aa3d6c5ebfd3632b3270f34b230d', '2026-12-03 07:24:25', '2026-12-03 07:24:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gastos`
--

DROP TABLE IF EXISTS `gastos`;
CREATE TABLE IF NOT EXISTS `gastos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `sesion_caja_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `fecha_at` datetime NOT NULL,
  `concepto` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `importe` decimal(12,2) NOT NULL,
  `idempotencia` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gastos_idempotencia_unique` (`idempotencia`),
  KEY `gastos_sesion_caja_id_foreign` (`sesion_caja_id`),
  KEY `gastos_usuario_id_foreign` (`usuario_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gastos`
--

INSERT INTO `gastos` (`id`, `sesion_caja_id`, `usuario_id`, `fecha_at`, `concepto`, `importe`, `idempotencia`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '2026-11-19 01:04:54', 'Materiales para la limpieza', 4.50, 'cf129c8e-1062-4fb6-82b5-673cd8625d49', '2026-11-19 06:04:54', '2026-11-19 06:04:54'),
(2, 6, 1, '2026-12-03 02:34:36', 'Gastos para bolsas', 1.00, '38f558c3-1bdf-4c24-af2f-ac3ae991a49b', '2026-12-03 07:34:36', '2026-12-03 07:34:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lotes`
--

DROP TABLE IF EXISTS `lotes`;
CREATE TABLE IF NOT EXISTS `lotes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `producto_id` bigint UNSIGNED NOT NULL,
  `detalle_compra_id` bigint UNSIGNED DEFAULT NULL,
  `codigo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vencimiento` date DEFAULT NULL,
  `ingreso_at` datetime NOT NULL,
  `costo_unitario` decimal(12,4) NOT NULL,
  `cantidad_disponible` int UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lotes_producto_id_codigo_unique` (`producto_id`,`codigo`),
  UNIQUE KEY `lotes_detalle_compra_id_unique` (`detalle_compra_id`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `lotes`
--

INSERT INTO `lotes` (`id`, `producto_id`, `detalle_compra_id`, `codigo`, `vencimiento`, `ingreso_at`, `costo_unitario`, `cantidad_disponible`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '001', '2026-11-18', '2026-11-18 23:18:43', 3.2000, 4, '2026-11-19 04:18:43', '2026-11-19 06:44:06'),
(2, 1, 3, 'ARROZ-3', '2026-11-18', '2026-11-19 01:23:01', 4.5000, 18, '2026-11-19 06:23:01', '2026-11-19 06:24:57'),
(3, 1, NULL, 'AR', '2026-11-18', '2026-11-19 04:08:49', 4.6000, 14, '2026-11-19 09:08:49', '2026-11-19 09:08:49'),
(4, 4, NULL, 'LOTEACEITE', '2028-12-23', '2026-12-03 00:35:12', 3.5000, 200, '2026-12-03 05:35:12', '2026-12-03 05:35:12'),
(5, 1, NULL, 'LOTEARROZ', '2028-12-23', '2026-12-03 00:39:18', 3.1500, 230, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(6, 2, NULL, 'LOTEAZUCAR', '2028-12-23', '2026-12-03 00:39:18', 3.1500, 250, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(7, 3, NULL, 'LOTESAL', '2028-12-23', '2026-12-03 00:39:18', 1.4000, 250, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(8, 5, NULL, 'LOTEFIDEOS', '2028-12-23', '2026-12-03 00:39:18', 2.1000, 250, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(9, 6, NULL, 'LOTEHUEVOS', '2028-12-23', '2026-12-03 00:39:18', 0.3500, 250, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(10, 7, NULL, 'LOTEMANTEQUILLA', '2028-12-23', '2026-12-03 00:39:18', 3.5000, 250, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(11, 8, NULL, 'LOTEPAN', '2028-12-23', '2026-12-03 00:39:18', 0.7000, 250, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(12, 9, NULL, 'LOTEATUNENTROZOS', '2028-12-23', '2026-12-03 00:39:18', 3.8500, 200, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(13, 10, NULL, 'LOTELENTEJAS500G', '2028-12-23', '2026-12-03 00:39:18', 2.8000, 250, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(14, 11, NULL, 'LOTEAVENATRADICIONAL300G', '2028-12-23', '2026-12-03 00:39:18', 2.3800, 248, '2026-12-03 05:39:18', '2026-12-03 20:06:00'),
(15, 12, NULL, 'LOTECAFEINSTANTANEO', '2028-12-23', '2026-12-03 00:39:18', 8.4000, 250, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(16, 13, NULL, 'LOTEMAYONESA200G', '2028-12-23', '2026-12-03 00:39:18', 2.6600, 250, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(17, 14, NULL, 'LOTEGALLETASDESODA', '2028-12-23', '2026-12-03 00:39:18', 0.8400, 250, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(18, 15, NULL, 'LOTEAGUASINGAS625ML', '2028-12-23', '2026-12-03 00:39:18', 1.0500, 278, '2026-12-03 05:39:18', '2026-12-03 07:32:54'),
(19, 16, NULL, 'LOTEGASEOSAPERSONAL500ML', '2028-12-23', '2026-12-03 00:39:18', 1.7500, 280, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(20, 17, NULL, 'LOTEGASEOSAFAMILIAR3L', '2028-12-23', '2026-12-03 00:39:18', 8.0500, 200, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(21, 18, NULL, 'LOTEJUGOENCAJA1L', '2028-12-23', '2026-12-03 00:39:18', 3.1500, 238, '2026-12-03 05:39:18', '2026-12-03 20:06:35'),
(22, 19, NULL, 'LOTEBEBIDAREHIDRATANTE500ML', '2028-12-23', '2026-12-03 00:39:18', 2.1000, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(23, 20, NULL, 'LOTELECHEEVAPORADAGRANDE', '2028-12-23', '2026-12-03 00:39:18', 2.9400, 280, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(24, 21, NULL, 'LOTEYOGURBEBIBLE1L', '2028-12-23', '2026-12-03 00:39:18', 4.5500, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(25, 22, NULL, 'LOTEQUESOFRESCO', '2028-12-23', '2026-12-03 00:39:18', 12.6000, 200, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(26, 23, NULL, 'LOTEPOLLOENTEROTROZADO', '2028-12-23', '2026-12-03 00:39:18', 8.0500, 200, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(27, 24, NULL, 'LOTEHOTDOGSALCHICHA', '2028-12-23', '2026-12-03 00:39:18', 3.8500, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(28, 25, NULL, 'LOTEJAMONADA', '2028-12-23', '2026-12-03 00:39:18', 2.4500, 200, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(29, 26, NULL, 'LOTEPANDEMOLDEBLANCO', '2028-12-23', '2026-12-03 00:39:18', 4.5500, 280, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(30, 27, NULL, 'LOTETOSTADASINTEGRALES', '2028-12-23', '2026-12-03 00:39:18', 3.1500, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(31, 28, NULL, 'LOTEQUEQUEBIZCOCHOINDIVIDUAL', '2028-12-23', '2026-12-03 00:39:18', 1.0500, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(32, 29, NULL, 'LOTEPLATANODESEDA', '2028-12-23', '2026-12-03 00:39:18', 2.4500, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(33, 30, NULL, 'LOTEMANZANAROJA', '2028-12-23', '2026-12-03 00:39:18', 3.5000, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(34, 31, NULL, 'LOTEPAPABLANCA', '2028-12-23', '2026-12-03 00:39:18', 1.7500, 280, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(35, 32, NULL, 'LOTECEBOLLAROJA', '2028-12-23', '2026-12-03 00:39:18', 2.1000, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(36, 33, NULL, 'LOTETOMATE', '2028-12-23', '2026-12-03 00:39:18', 2.8000, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(37, 34, NULL, 'LOTEPAPELHIGIENICOX4ROLLOS', '2028-12-23', '2026-12-03 00:39:18', 4.2000, 280, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(38, 35, NULL, 'LOTEJABONDETOCADOR', '2028-12-23', '2026-12-03 00:39:18', 2.1000, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(39, 36, NULL, 'LOTEPASTADENTAL', '2028-12-23', '2026-12-03 00:39:18', 3.1500, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(40, 37, NULL, 'LOTECHAMPU', '2028-12-23', '2026-12-03 00:39:18', 0.8400, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(41, 38, NULL, 'LOTEDETERGENTEENPOLVO500G', '2028-12-23', '2026-12-03 00:39:18', 3.8500, 280, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(42, 39, NULL, 'LOTELEJIA1L', '2028-12-23', '2026-12-03 00:39:18', 2.4500, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(43, 40, NULL, 'LOTELAVAVAJILLAENPASTA', '2028-12-23', '2026-12-03 00:39:18', 2.8000, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(44, 41, NULL, 'LOTECERVEZAENLATA355ML', '2028-12-23', '2026-12-03 00:39:18', 3.1500, 280, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(45, 42, NULL, 'LOTECERVEZAENBOTELLA620ML', '2028-12-23', '2026-12-03 00:39:18', 4.9000, 240, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(46, 43, NULL, 'LOTEVINOTINTO750ML', '2028-12-23', '2026-12-03 00:39:18', 12.6000, 200, '2026-12-03 05:39:18', '2026-12-03 05:40:45'),
(47, 4, NULL, 'MINILOTEACEITE', '2028-12-30', '2026-12-03 01:03:18', 3.5000, 10, '2026-12-03 06:03:18', '2026-12-03 06:03:18'),
(48, 15, 4, 'MINILOTEAGUA', '2028-12-30', '2026-12-03 01:15:28', 0.9000, 10, '2026-12-03 06:15:28', '2026-12-03 06:15:28'),
(49, 4, NULL, 'LOTE_ACEITE', '2027-12-31', '2026-12-03 02:17:30', 2.0000, 23, '2026-12-03 07:17:30', '2026-12-03 20:06:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_18_222811_create_roles_and_add_role_to_users', 2),
(5, '2026_11_18_230000_create_catalogos_tables', 3),
(6, '2026_11_18_230100_create_productos_table', 4),
(7, '2026_11_18_230200_create_proveedores_table', 5),
(8, '2026_11_18_230300_create_compras_e_inventario_tables', 6),
(9, '2026_11_18_230400_create_cajas_tables', 7),
(10, '2026_11_18_230500_create_ventas_tables', 8),
(11, '2026_11_18_230600_create_clientes_table', 9),
(12, '2026_11_18_230700_create_gastos_table', 10),
(13, '2026_11_18_230800_create_ajustes_inventario', 11),
(14, '2026_11_18_230900_create_devoluciones_tables', 12),
(15, '2026_11_18_231000_create_control_administrativo', 13);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_caja`
--

DROP TABLE IF EXISTS `movimientos_caja`;
CREATE TABLE IF NOT EXISTS `movimientos_caja` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `sesion_caja_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `fecha_at` datetime NOT NULL,
  `tipo` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `importe_delta` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pago_venta_id` bigint UNSIGNED DEFAULT NULL,
  `gasto_id` bigint UNSIGNED DEFAULT NULL,
  `devolucion_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `movimientos_caja_pago_venta_id_unique` (`pago_venta_id`),
  UNIQUE KEY `movimientos_caja_gasto_id_unique` (`gasto_id`),
  UNIQUE KEY `movimientos_caja_devolucion_id_unique` (`devolucion_id`),
  KEY `movimientos_caja_sesion_caja_id_foreign` (`sesion_caja_id`),
  KEY `movimientos_caja_usuario_id_foreign` (`usuario_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `movimientos_caja`
--

INSERT INTO `movimientos_caja` (`id`, `sesion_caja_id`, `usuario_id`, `fecha_at`, `tipo`, `importe_delta`, `created_at`, `updated_at`, `pago_venta_id`, `gasto_id`, `devolucion_id`) VALUES
(1, 1, 2, '2026-11-18 23:37:54', 'APERTURA', 100.00, '2026-11-19 04:37:54', '2026-11-19 04:37:54', NULL, NULL, NULL),
(2, 2, 2, '2026-11-18 23:47:56', 'APERTURA', 100.00, '2026-11-19 04:47:56', '2026-11-19 04:47:56', NULL, NULL, NULL),
(3, 2, 2, '2026-11-18 23:48:36', 'COBRO', 9.00, '2026-11-19 04:48:36', '2026-11-19 04:48:36', 1, NULL, NULL),
(4, 2, 2, '2026-11-19 00:07:01', 'COBRO', 4.00, '2026-11-19 05:07:01', '2026-11-19 05:07:01', 3, NULL, NULL),
(5, 2, 2, '2026-11-19 00:55:27', 'COBRO', 3.00, '2026-11-19 05:55:27', '2026-11-19 05:55:27', 6, NULL, NULL),
(6, 2, 1, '2026-11-19 01:04:54', 'GASTO', -4.50, '2026-11-19 06:04:54', '2026-11-19 06:04:54', NULL, 1, NULL),
(7, 2, 1, '2026-11-19 01:36:55', 'REEMBOLSO', -4.50, '2026-11-19 06:36:55', '2026-11-19 06:36:55', NULL, NULL, 1),
(8, 2, 1, '2026-11-19 01:44:06', 'REEMBOLSO', -9.00, '2026-11-19 06:44:06', '2026-11-19 06:44:06', NULL, NULL, 2),
(9, 3, 4, '2026-11-19 14:59:16', 'APERTURA', 10.00, '2026-11-19 19:59:16', '2026-11-19 19:59:16', NULL, NULL, NULL),
(10, 4, 2, '2026-11-19 14:59:49', 'APERTURA', 27.00, '2026-11-19 19:59:49', '2026-11-19 19:59:49', NULL, NULL, NULL),
(11, 5, 2, '2026-12-03 01:48:06', 'APERTURA', 50.00, '2026-12-03 06:48:06', '2026-12-03 06:48:06', NULL, NULL, NULL),
(12, 5, 2, '2026-12-03 01:49:54', 'COBRO', 3.00, '2026-12-03 06:49:54', '2026-12-03 06:49:54', 7, NULL, NULL),
(13, 6, 2, '2026-12-03 02:21:19', 'APERTURA', 20.00, '2026-12-03 07:21:19', '2026-12-03 07:21:19', NULL, NULL, NULL),
(14, 6, 1, '2026-12-03 02:24:25', 'REEMBOLSO', -3.00, '2026-12-03 07:24:25', '2026-12-03 07:24:25', NULL, NULL, 3),
(15, 6, 2, '2026-12-03 02:32:54', 'COBRO', 2.50, '2026-12-03 07:32:54', '2026-12-03 07:32:54', 8, NULL, NULL),
(16, 6, 1, '2026-12-03 02:34:36', 'GASTO', -1.00, '2026-12-03 07:34:36', '2026-12-03 07:34:36', NULL, 2, NULL),
(17, 7, 2, '2026-12-03 15:04:44', 'APERTURA', 10.00, '2026-12-03 20:04:44', '2026-12-03 20:04:44', NULL, NULL, NULL),
(18, 7, 2, '2026-12-03 15:06:00', 'COBRO', 13.80, '2026-12-03 20:06:00', '2026-12-03 20:06:00', 9, NULL, NULL),
(19, 7, 2, '2026-12-03 15:06:35', 'COBRO', 9.00, '2026-12-03 20:06:35', '2026-12-03 20:06:35', 10, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_inventario`
--

DROP TABLE IF EXISTS `movimientos_inventario`;
CREATE TABLE IF NOT EXISTS `movimientos_inventario` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `lote_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `detalle_compra_id` bigint UNSIGNED DEFAULT NULL,
  `fecha_at` datetime NOT NULL,
  `tipo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad_delta` int NOT NULL,
  `saldo_posterior` int UNSIGNED NOT NULL,
  `costo_unitario` decimal(12,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `asignacion_venta_lote_id` bigint UNSIGNED DEFAULT NULL,
  `detalle_ajuste_id` bigint UNSIGNED DEFAULT NULL,
  `detalle_devolucion_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `movimientos_inventario_detalle_compra_id_unique` (`detalle_compra_id`),
  UNIQUE KEY `mov_inv_asignacion_unique` (`asignacion_venta_lote_id`),
  UNIQUE KEY `movimientos_inventario_detalle_ajuste_id_unique` (`detalle_ajuste_id`),
  UNIQUE KEY `mov_inv_dev_unique` (`detalle_devolucion_id`),
  KEY `movimientos_inventario_usuario_id_foreign` (`usuario_id`),
  KEY `movimientos_inventario_lote_id_fecha_at_id_index` (`lote_id`,`fecha_at`,`id`)
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `movimientos_inventario`
--

INSERT INTO `movimientos_inventario` (`id`, `lote_id`, `usuario_id`, `detalle_compra_id`, `fecha_at`, `tipo`, `cantidad_delta`, `saldo_posterior`, `costo_unitario`, `created_at`, `updated_at`, `asignacion_venta_lote_id`, `detalle_ajuste_id`, `detalle_devolucion_id`) VALUES
(1, 1, 1, 2, '2026-11-18 23:18:43', 'COMPRA', 10, 10, 3.2000, '2026-11-19 04:18:43', '2026-11-19 04:18:43', NULL, NULL, NULL),
(2, 1, 2, NULL, '2026-11-18 23:48:36', 'VENTA', -2, 8, 3.2000, '2026-11-19 04:48:36', '2026-11-19 04:48:36', 1, NULL, NULL),
(3, 1, 2, NULL, '2026-11-19 00:07:01', 'VENTA', -2, 6, 3.2000, '2026-11-19 05:07:01', '2026-11-19 05:07:01', 2, NULL, NULL),
(4, 1, 2, NULL, '2026-11-19 00:55:27', 'VENTA', -2, 4, 3.2000, '2026-11-19 05:55:27', '2026-11-19 05:55:27', 3, NULL, NULL),
(5, 1, 1, NULL, '2026-11-19 01:12:54', 'AJUSTE', -1, 3, 3.2000, '2026-11-19 06:12:54', '2026-11-19 06:12:54', NULL, 1, NULL),
(6, 1, 1, NULL, '2026-11-19 01:14:22', 'AJUSTE', -2, 1, 3.2000, '2026-11-19 06:14:22', '2026-11-19 06:14:22', NULL, 2, NULL),
(7, 2, 1, 3, '2026-11-19 01:23:01', 'COMPRA', 20, 20, 4.5000, '2026-11-19 06:23:01', '2026-11-19 06:23:01', NULL, NULL, NULL),
(8, 2, 1, NULL, '2026-11-19 01:24:57', 'AJUSTE', -2, 18, 4.5000, '2026-11-19 06:24:57', '2026-11-19 06:24:57', NULL, 3, NULL),
(9, 1, 1, NULL, '2026-11-19 01:36:55', 'DEVOLUCION', 1, 2, 3.2000, '2026-11-19 06:36:55', '2026-11-19 06:36:55', NULL, NULL, 1),
(10, 1, 1, NULL, '2026-11-19 01:44:06', 'DEVOLUCION', 2, 4, 3.2000, '2026-11-19 06:44:06', '2026-11-19 06:44:06', NULL, NULL, 2),
(11, 3, 1, NULL, '2026-11-19 04:08:49', 'AJUSTE', 14, 14, 4.6000, '2026-11-19 09:08:49', '2026-11-19 09:08:49', NULL, 4, NULL),
(12, 4, 1, NULL, '2026-12-03 00:35:12', 'AJUSTE', 200, 200, 3.5000, '2026-12-03 05:35:12', '2026-12-03 05:35:12', NULL, 5, NULL),
(13, 5, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 230, 230, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 6, NULL),
(14, 6, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 250, 250, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 7, NULL),
(15, 7, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 250, 250, 1.4000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 8, NULL),
(16, 8, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 250, 250, 2.1000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 9, NULL),
(17, 9, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 250, 250, 0.3500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 10, NULL),
(18, 10, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 250, 250, 3.5000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 11, NULL),
(19, 11, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 250, 250, 0.7000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 12, NULL),
(20, 12, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 200, 200, 3.8500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 13, NULL),
(21, 13, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 250, 250, 2.8000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 14, NULL),
(22, 14, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 250, 250, 2.3800, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 15, NULL),
(23, 15, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 250, 250, 8.4000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 16, NULL),
(24, 16, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 250, 250, 2.6600, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 17, NULL),
(25, 17, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 250, 250, 0.8400, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 18, NULL),
(26, 18, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 280, 280, 1.0500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 19, NULL),
(27, 19, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 280, 280, 1.7500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 20, NULL),
(28, 20, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 200, 200, 8.0500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 21, NULL),
(29, 21, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 22, NULL),
(30, 22, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 2.1000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 23, NULL),
(31, 23, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 280, 280, 2.9400, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 24, NULL),
(32, 24, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 4.5500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 25, NULL),
(33, 25, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 200, 200, 12.6000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 26, NULL),
(34, 26, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 200, 200, 8.0500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 27, NULL),
(35, 27, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 3.8500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 28, NULL),
(36, 28, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 200, 200, 2.4500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 29, NULL),
(37, 29, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 280, 280, 4.5500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 30, NULL),
(38, 30, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 31, NULL),
(39, 31, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 1.0500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 32, NULL),
(40, 32, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 2.4500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 33, NULL),
(41, 33, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 3.5000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 34, NULL),
(42, 34, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 280, 280, 1.7500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 35, NULL),
(43, 35, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 2.1000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 36, NULL),
(44, 36, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 2.8000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 37, NULL),
(45, 37, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 280, 280, 4.2000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 38, NULL),
(46, 38, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 2.1000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 39, NULL),
(47, 39, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 40, NULL),
(48, 40, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 0.8400, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 41, NULL),
(49, 41, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 280, 280, 3.8500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 42, NULL),
(50, 42, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 2.4500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 43, NULL),
(51, 43, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 2.8000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 44, NULL),
(52, 44, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 280, 280, 3.1500, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 45, NULL),
(53, 45, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 240, 240, 4.9000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 46, NULL),
(54, 46, 1, NULL, '2026-12-03 00:39:18', 'AJUSTE', 200, 200, 12.6000, '2026-12-03 05:39:18', '2026-12-03 05:39:18', NULL, 47, NULL),
(55, 47, 1, NULL, '2026-12-03 01:03:18', 'AJUSTE', 10, 10, 3.5000, '2026-12-03 06:03:18', '2026-12-03 06:03:18', NULL, 48, NULL),
(56, 48, 1, 4, '2026-12-03 01:15:28', 'COMPRA', 10, 10, 0.9000, '2026-12-03 06:15:28', '2026-12-03 06:15:28', NULL, NULL, NULL),
(57, 18, 2, NULL, '2026-12-03 01:49:54', 'VENTA', -2, 278, 1.0500, '2026-12-03 06:49:54', '2026-12-03 06:49:54', 4, NULL, NULL),
(58, 49, 1, NULL, '2026-12-03 02:17:30', 'AJUSTE', 25, 25, 2.0000, '2026-12-03 07:17:30', '2026-12-03 07:17:30', NULL, 49, NULL),
(59, 18, 1, NULL, '2026-12-03 02:24:25', 'DEVOLUCION', 2, 280, 1.0500, '2026-12-03 07:24:25', '2026-12-03 07:24:25', NULL, NULL, 3),
(60, 18, 2, NULL, '2026-12-03 02:32:54', 'VENTA', -2, 278, 1.0500, '2026-12-03 07:32:54', '2026-12-03 07:32:54', 5, NULL, NULL),
(61, 49, 2, NULL, '2026-12-03 15:06:00', 'VENTA', -2, 23, 2.0000, '2026-12-03 20:06:00', '2026-12-03 20:06:00', 6, NULL, NULL),
(62, 14, 2, NULL, '2026-12-03 15:06:00', 'VENTA', -2, 248, 2.3800, '2026-12-03 20:06:00', '2026-12-03 20:06:00', 7, NULL, NULL),
(63, 21, 2, NULL, '2026-12-03 15:06:35', 'VENTA', -2, 238, 3.1500, '2026-12-03 20:06:35', '2026-12-03 20:06:35', 8, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos_venta`
--

DROP TABLE IF EXISTS `pagos_venta`;
CREATE TABLE IF NOT EXISTS `pagos_venta` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `venta_id` bigint UNSIGNED NOT NULL,
  `metodo` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `monto_aplicado` decimal(12,2) NOT NULL,
  `monto_recibido` decimal(12,2) NOT NULL,
  `vuelto` decimal(12,2) NOT NULL,
  `referencia` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pagos_venta_venta_id_foreign` (`venta_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pagos_venta`
--

INSERT INTO `pagos_venta` (`id`, `venta_id`, `metodo`, `monto_aplicado`, `monto_recibido`, `vuelto`, `referencia`, `created_at`, `updated_at`) VALUES
(1, 1, 'EFECTIVO', 9.00, 10.00, 1.00, NULL, '2026-11-19 04:48:36', '2026-11-19 04:48:36'),
(2, 2, 'TRANSFERENCIA', 5.00, 5.00, 0.00, 'TRANSF-DEMO-001', '2026-11-19 05:07:01', '2026-11-19 05:07:01'),
(3, 2, 'EFECTIVO', 4.00, 4.00, 0.00, NULL, '2026-11-19 05:07:01', '2026-11-19 05:07:01'),
(4, 3, 'TARJETA', 2.00, 2.00, 0.00, 'TARJE-1', '2026-11-19 05:55:27', '2026-11-19 05:55:27'),
(5, 3, 'TRANSFERENCIA', 4.00, 4.00, 0.00, 'TRANSF-DEMO-002', '2026-11-19 05:55:27', '2026-11-19 05:55:27'),
(6, 3, 'EFECTIVO', 3.00, 3.00, 0.00, NULL, '2026-11-19 05:55:27', '2026-11-19 05:55:27'),
(7, 4, 'EFECTIVO', 3.00, 5.00, 2.00, NULL, '2026-12-03 06:49:54', '2026-12-03 06:49:54'),
(8, 5, 'EFECTIVO', 2.50, 3.00, 0.50, NULL, '2026-12-03 07:32:54', '2026-12-03 07:32:54'),
(9, 6, 'EFECTIVO', 13.80, 20.00, 6.20, NULL, '2026-12-03 20:06:00', '2026-12-03 20:06:00'),
(10, 7, 'EFECTIVO', 9.00, 9.00, 0.00, NULL, '2026-12-03 20:06:35', '2026-12-03 20:06:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

DROP TABLE IF EXISTS `productos`;
CREATE TABLE IF NOT EXISTS `productos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `categoria_id` bigint UNSIGNED NOT NULL,
  `unidad_id` bigint UNSIGNED NOT NULL,
  `sku` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo_barras` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio_venta` decimal(12,2) NOT NULL,
  `stock_minimo` int UNSIGNED NOT NULL DEFAULT '0',
  `control_vencimiento` tinyint(1) NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `productos_sku_unique` (`sku`),
  UNIQUE KEY `productos_codigo_barras_unique` (`codigo_barras`),
  KEY `productos_categoria_id_foreign` (`categoria_id`),
  KEY `productos_unidad_id_foreign` (`unidad_id`),
  KEY `productos_nombre_index` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `categoria_id`, `unidad_id`, `sku`, `codigo_barras`, `nombre`, `precio_venta`, `stock_minimo`, `control_vencimiento`, `activo`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '001', NULL, 'Arroz', 4.50, 20, 1, 1, '2026-11-19 04:02:08', '2026-12-03 05:14:44'),
(2, 1, 1, '002', NULL, 'Azúcar', 4.50, 30, 1, 1, '2026-12-03 05:14:06', '2026-12-03 05:14:06'),
(3, 1, 1, '003', NULL, 'Sal', 2.00, 30, 1, 1, '2026-12-03 05:14:33', '2026-12-03 05:14:40'),
(4, 1, 5, '004', NULL, 'Aceite', 3.50, 30, 1, 1, '2026-12-03 05:15:13', '2026-12-03 05:15:13'),
(5, 1, 5, '005', NULL, 'Fideos', 3.00, 30, 1, 1, '2026-12-03 05:15:57', '2026-12-03 05:16:06'),
(6, 3, 8, '006', NULL, 'Huevos', 0.50, 50, 1, 1, '2026-12-03 05:18:12', '2026-12-03 05:18:12'),
(7, 3, 8, '007', NULL, 'Mantequilla', 5.00, 30, 1, 1, '2026-12-03 05:18:53', '2026-12-03 05:18:53'),
(8, 5, 1, '008', NULL, 'Pan', 1.00, 30, 1, 1, '2026-12-03 05:20:15', '2026-12-03 05:20:15'),
(9, 1, 2, '009', NULL, 'Atún en trozos', 5.50, 10, 1, 1, '2026-12-03 05:22:13', '2026-12-03 05:22:13'),
(10, 1, 1, '010', NULL, 'Lentejas 500 g', 4.00, 30, 1, 1, '2026-12-03 05:22:47', '2026-12-03 05:22:47'),
(11, 1, 1, '011', NULL, 'Avena tradicional 300 g', 3.40, 30, 1, 1, '2026-12-03 05:23:15', '2026-12-03 05:23:15'),
(12, 1, 3, '012', NULL, 'Café instantáneo', 12.00, 30, 1, 1, '2026-12-03 05:24:36', '2026-12-03 05:24:36'),
(13, 1, 9, '013', NULL, 'Mayonesa 200 g', 3.80, 30, 1, 1, '2026-12-03 05:25:29', '2026-12-03 05:25:29'),
(14, 1, 9, '014', NULL, 'Galletas de soda', 1.20, 30, 1, 1, '2026-12-03 05:25:54', '2026-12-03 05:25:54'),
(15, 2, 5, '015', NULL, 'Agua sin gas 625 ml', 1.50, 20, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(16, 2, 5, '016', NULL, 'Gaseosa personal 500 ml', 2.50, 20, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(17, 2, 5, '017', NULL, 'Gaseosa familiar 3 L', 11.50, 10, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(18, 2, 8, '018', NULL, 'Jugo en caja 1 L', 4.50, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(19, 2, 5, '019', NULL, 'Bebida rehidratante 500 ml', 3.00, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(20, 3, 2, '020', NULL, 'Leche evaporada grande', 4.20, 20, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(21, 3, 5, '021', NULL, 'Yogur bebible 1 L', 6.50, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(22, 3, 6, '022', NULL, 'Queso fresco', 18.00, 10, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(23, 4, 6, '023', NULL, 'Pollo entero / trozado', 11.50, 10, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(24, 4, 9, '024', NULL, 'Hot dog / Salchicha', 5.50, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(25, 4, 7, '025', NULL, 'Jamonada', 3.50, 10, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(26, 5, 1, '026', NULL, 'Pan de molde blanco', 6.50, 20, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(27, 5, 9, '027', NULL, 'Tostadas integrales', 4.50, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(28, 5, 8, '028', NULL, 'Queque / Bizcocho individual', 1.50, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(29, 6, 6, '029', NULL, 'Plátano de seda', 3.50, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(30, 6, 6, '030', NULL, 'Manzana roja', 5.00, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(31, 7, 6, '031', NULL, 'Papa blanca', 2.50, 20, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(32, 7, 6, '032', NULL, 'Cebolla roja', 3.00, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(33, 7, 6, '033', NULL, 'Tomate', 4.00, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(34, 8, 9, '034', NULL, 'Papel higiénico (x4 rollos)', 6.00, 20, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(35, 8, 8, '035', NULL, 'Jabón de tocador', 3.00, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(36, 8, 8, '036', NULL, 'Pasta dental', 4.50, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(37, 8, 4, '037', NULL, 'Champú', 1.20, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(38, 10, 1, '038', NULL, 'Detergente en polvo 500 g', 5.50, 20, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(39, 10, 5, '039', NULL, 'Lejía 1 L', 3.50, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(40, 10, 8, '040', NULL, 'Lavavajilla en pasta', 4.00, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(41, 9, 2, '041', NULL, 'Cerveza en lata 355 ml', 4.50, 20, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(42, 9, 5, '042', NULL, 'Cerveza en botella 620 ml', 7.00, 15, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08'),
(43, 9, 5, '043', NULL, 'Vino tinto 750 ml', 18.00, 10, 0, 1, '2026-12-03 05:27:19', '2026-12-03 00:29:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

DROP TABLE IF EXISTS `proveedores`;
CREATE TABLE IF NOT EXISTS `proveedores` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipo_documento` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero_documento` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `razon_social` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `proveedores_tipo_documento_numero_documento_unique` (`tipo_documento`,`numero_documento`),
  KEY `proveedores_razon_social_index` (`razon_social`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `tipo_documento`, `numero_documento`, `razon_social`, `telefono`, `email`, `direccion`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'DNI', '87654321', 'Proveedor One', '987654321', 'provee@gmail.com', 'Peru', 1, '2026-11-19 04:05:51', '2026-12-03 05:17:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `codigo`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'ADMINISTRADOR', 'Administrador', NULL, NULL),
(2, 'CAJERO', 'Cajero', NULL, NULL),
(3, 'ALMACENERO', 'Almacenero', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sesiones_caja`
--

DROP TABLE IF EXISTS `sesiones_caja`;
CREATE TABLE IF NOT EXISTS `sesiones_caja` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `caja_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `estado` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apertura_at` datetime NOT NULL,
  `cierre_at` datetime DEFAULT NULL,
  `fondo_inicial` decimal(12,2) NOT NULL,
  `efectivo_esperado` decimal(12,2) DEFAULT NULL,
  `efectivo_declarado` decimal(12,2) DEFAULT NULL,
  `diferencia` decimal(12,2) DEFAULT NULL,
  `observacion` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caja_abierta_key` bigint UNSIGNED GENERATED ALWAYS AS ((case when (`estado` = _utf8mb4'ABIERTA') then `caja_id` else NULL end)) STORED,
  `usuario_abierto_key` bigint UNSIGNED GENERATED ALWAYS AS ((case when (`estado` = _utf8mb4'ABIERTA') then `usuario_id` else NULL end)) STORED,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sesiones_caja_caja_abierta_key_unique` (`caja_abierta_key`),
  UNIQUE KEY `sesiones_caja_usuario_abierto_key_unique` (`usuario_abierto_key`),
  KEY `sesiones_caja_caja_id_foreign` (`caja_id`),
  KEY `sesiones_caja_usuario_id_foreign` (`usuario_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sesiones_caja`
--

INSERT INTO `sesiones_caja` (`id`, `caja_id`, `usuario_id`, `estado`, `apertura_at`, `cierre_at`, `fondo_inicial`, `efectivo_esperado`, `efectivo_declarado`, `diferencia`, `observacion`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'CERRADA', '2026-11-18 23:37:54', '2026-11-18 23:38:30', 100.00, 100.00, 100.00, 0.00, NULL, '2026-11-19 04:37:54', '2026-11-19 04:38:30'),
(2, 1, 2, 'CERRADA', '2026-11-18 23:47:56', '2026-11-19 14:48:31', 100.00, 98.00, 27.00, -71.00, NULL, '2026-11-19 04:47:56', '2026-11-19 19:48:31'),
(3, 2, 4, 'CERRADA', '2026-11-19 14:59:16', '2026-11-27 17:46:05', 10.00, 10.00, 0.00, -10.00, NULL, '2026-11-19 19:59:16', '2026-11-27 22:46:05'),
(4, 1, 2, 'CERRADA', '2026-11-19 14:59:49', '2026-11-27 17:45:50', 27.00, 27.00, 0.00, -27.00, NULL, '2026-11-19 19:59:49', '2026-11-27 22:45:50'),
(5, 1, 2, 'CERRADA', '2026-12-03 01:48:06', '2026-12-03 02:04:19', 50.00, 53.00, 53.00, 0.00, NULL, '2026-12-03 06:48:06', '2026-12-03 07:04:19'),
(6, 1, 2, 'CERRADA', '2026-12-03 02:21:19', '2026-12-03 02:37:07', 20.00, 18.50, 19.50, 1.00, NULL, '2026-12-03 07:21:19', '2026-12-03 07:37:07'),
(7, 1, 2, 'ABIERTA', '2026-12-03 15:04:44', NULL, 10.00, NULL, NULL, NULL, NULL, '2026-12-03 20:04:44', '2026-12-03 20:04:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('jdtSzY7g73fmNO6f4v3sWOaEls2Ehbe1oEN3EYy0', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZUhCaThVQThzMjU4Z2ZaRVh0dzBjRjlvMExrZjFkcjlrbnp5VDVoeSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly9sb2NhbGhvc3QvTWFya2V0U2FuSm9zZS9wdWJsaWMvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO319', 1796311091),
('ufinGGDt8ES8TuieoG1qN993pGb32yA4DdMTaHs2', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiblNIa0lWYTNCWmdPbXp6aHN6WXUxQ0VOSUhJZUlQTlZUS3JLWXZnYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly9sb2NhbGhvc3QvTWFya2V0U2FuSm9zZS9wdWJsaWMvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjM6InVybCI7YToxOntzOjg6ImludGVuZGVkIjtzOjQ3OiJodHRwOi8vbG9jYWxob3N0L01hcmtldFNhbkpvc2UvcHVibGljL2Rhc2hib2FyZCI7fX0=', 1796309578),
('zmkFM3wox8Y2h6Ew5hQbnPRe41gjScHAXuTVrpnH', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVzVZbWFxRlRIODRuekJ1cmRNRU9OSFEyTGVocXpqRHVEVFJFMGo2UCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly9sb2NhbGhvc3QvTWFya2V0U2FuSm9zZS9wdWJsaWMvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO319', 1796311002);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidades`
--

DROP TABLE IF EXISTS `unidades`;
CREATE TABLE IF NOT EXISTS `unidades` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unidades_codigo_unique` (`codigo`),
  UNIQUE KEY `unidades_nombre_unique` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `unidades`
--

INSERT INTO `unidades` (`id`, `codigo`, `nombre`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'BOL', 'Bolsa', 1, '2026-11-19 03:49:25', '2026-11-19 03:49:25'),
(2, 'LAT', 'Lata', 1, '2026-11-26 20:11:25', '2026-11-26 20:11:25'),
(3, 'FRA', 'Frasco', 1, '2026-11-26 20:11:43', '2026-11-26 20:11:43'),
(4, 'SOB', 'Sobre', 1, '2026-11-26 20:11:51', '2026-11-26 20:11:51'),
(5, 'BOT', 'Botella', 1, '2026-11-26 20:12:11', '2026-11-26 20:12:11'),
(6, 'KIL', 'Kilogramos', 1, '2026-11-26 20:12:57', '2026-11-26 20:12:57'),
(7, 'GRA', 'Gramos', 1, '2026-11-26 20:13:06', '2026-11-26 20:13:17'),
(8, 'UNI', 'Unidad', 1, '2026-11-26 20:13:51', '2026-11-26 20:13:51'),
(9, 'PAQ', 'Paquete', 1, '2026-11-26 20:14:12', '2026-11-26 20:14:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role_id` bigint UNSIGNED DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `activo`) VALUES
(1, 'San Jose', 'josefino@gmail.com', NULL, '$2y$12$kfkWYmPVNf016RLpDtnut.6OTIbN5VOLJKCi6nyeVtbJtOM5WhTaq', NULL, '2026-11-19 03:38:01', '2026-11-19 03:38:01', 1, 1),
(2, 'Samuel Sien', 'samuelporce@gmail.com', NULL, '$2y$12$YcC0hLJXizPOaWIc9RZGI.mctZ6yAT2nB57xjk8OCRmTcHr7F5OKG', NULL, '2026-11-19 04:36:42', '2026-11-19 19:19:51', 2, 1),
(3, 'Bartolo Gran', 'bartolgigad@gmail.com', NULL, '$2y$12$hhpF6XZP8RWyMpIJLdpvx.WT5c.IGx28836/ED5P9DyjhpPK1lGZW', NULL, '2026-11-19 06:52:46', '2026-11-19 19:38:25', 2, 1),
(4, 'Cesar Raul', 'raulcer@gmail.com', NULL, '$2y$12$cShcCBAN/.3EkppK1dqfu.BAPbV98Puq9AQOGt.mKXzwwWnGM3qae', NULL, '2026-11-19 07:00:00', '2026-11-19 19:09:27', 2, 1),
(5, 'Riel Caminos', 'caminrieles@gmail.com', NULL, '$2y$12$bCWw6DNh6zK.0BSM7d2BCeiX9hwj000ZwBZEHxbMXWj2QM8OqFjty', NULL, '2026-11-19 19:32:08', '2026-11-19 19:32:08', 3, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

DROP TABLE IF EXISTS `ventas`;
CREATE TABLE IF NOT EXISTS `ventas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `sesion_caja_id` bigint UNSIGNED NOT NULL,
  `folio` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'CONFIRMADA',
  `fecha_at` datetime NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `descuento_total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total` decimal(12,2) NOT NULL,
  `idempotencia` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `huella_solicitud` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `cliente_id` bigint UNSIGNED DEFAULT NULL,
  `cliente_nombre` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ventas_folio_unique` (`folio`),
  UNIQUE KEY `ventas_idempotencia_unique` (`idempotencia`),
  KEY `ventas_sesion_caja_id_foreign` (`sesion_caja_id`),
  KEY `ventas_fecha_at_index` (`fecha_at`),
  KEY `ventas_cliente_id_foreign` (`cliente_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `sesion_caja_id`, `folio`, `estado`, `fecha_at`, `subtotal`, `descuento_total`, `total`, `idempotencia`, `huella_solicitud`, `created_at`, `updated_at`, `cliente_id`, `cliente_nombre`) VALUES
(1, 2, 'V-CURNMEVPVBNXJLTKJPSUZ2DQ', 'CONFIRMADA', '2026-11-18 23:48:36', 9.00, 0.00, 9.00, 'e56824da-a228-4aca-b170-725a7b0e1210', '397a49f04a3edfcd6ee79bd1e35fb77e847b45e6e16717ab71b8be29108a1974', '2026-11-19 04:48:36', '2026-11-19 04:48:36', NULL, NULL),
(2, 2, 'V-XAUAHOBEIDCMDYYRLFFFMQRX', 'ANULADA', '2026-11-19 00:07:01', 9.00, 0.00, 9.00, '1ad40cff-74db-47b8-b362-b370aa7e4764', 'e97dc21dabfd9d43545b91bc0df3ade220b18ef079c26efb29a4d53d36acf43c', '2026-11-19 05:07:01', '2026-11-19 06:44:06', NULL, NULL),
(3, 2, 'V-VXN8NGCLMLIKPAN7DEW53DBI', 'CONFIRMADA', '2026-11-19 00:55:27', 9.00, 0.00, 9.00, 'b3692afe-dba7-419e-a65e-04de6cf5fcb7', 'fbaebd447e6f96049d7c15feb88fdbee45540ac26a3f0aedb8c968152cf4cd0f', '2026-11-19 05:55:27', '2026-11-19 05:55:27', 1, 'Mario'),
(4, 5, 'V-D9IYHTLXWT5ZUC1RC6RF6HEO', 'ANULADA', '2026-12-03 01:49:54', 3.00, 0.00, 3.00, '366d369b-318f-45b4-9c8b-83f792d2621b', 'c66dfd0385e570f3c5bc54318fd8b398bcccc0ce144514366f4c1321d11dd621', '2026-12-03 06:49:54', '2026-12-03 07:24:25', NULL, NULL),
(5, 6, 'V-KRXLQ3MQDTYOWT85L2UM2QCV', 'CONFIRMADA', '2026-12-03 02:32:54', 3.00, 0.50, 2.50, '062e4c87-e4fd-48ec-bd64-8219c66477f3', '3fd381943dcefd181a03c30f15d3cc3bd1833229489f9f80e246550f76aadb42', '2026-12-03 07:32:54', '2026-12-03 07:32:54', NULL, NULL),
(6, 7, 'V-TT9NDICXM3SKXNF9RHYNC4SA', 'CONFIRMADA', '2026-12-03 15:06:00', 13.80, 0.00, 13.80, 'fe42df0d-26a0-437f-9181-43de0f6f8ed5', 'e86c9c11f9fd5a9bf016a87a35b271c277c1b34d483755599b8749b22201ab39', '2026-12-03 20:06:00', '2026-12-03 20:06:00', NULL, NULL),
(7, 7, 'V-ZUB2MARWAVFRZ4PBBWRMMAYT', 'CONFIRMADA', '2026-12-03 15:06:35', 9.00, 0.00, 9.00, '2076e6a3-cdc6-4e09-b0e5-0dae4f60be82', '7ea9fdbeaffff0525544951a9219f1d86a5d1cffe2a74971e243c5648c2a9e53', '2026-12-03 20:06:35', '2026-12-03 20:06:35', NULL, NULL);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ajustes_inventario`
--
ALTER TABLE `ajustes_inventario`
  ADD CONSTRAINT `ajustes_inventario_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `asignaciones_venta_lote`
--
ALTER TABLE `asignaciones_venta_lote`
  ADD CONSTRAINT `asignaciones_venta_lote_detalle_venta_id_foreign` FOREIGN KEY (`detalle_venta_id`) REFERENCES `detalle_ventas` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `asignaciones_venta_lote_lote_id_foreign` FOREIGN KEY (`lote_id`) REFERENCES `lotes` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `auditorias`
--
ALTER TABLE `auditorias`
  ADD CONSTRAINT `auditorias_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `autorizaciones_descuento`
--
ALTER TABLE `autorizaciones_descuento`
  ADD CONSTRAINT `autorizaciones_descuento_administrador_id_foreign` FOREIGN KEY (`administrador_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `autorizaciones_descuento_cajero_id_foreign` FOREIGN KEY (`cajero_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `autorizaciones_descuento_detalle_venta_id_foreign` FOREIGN KEY (`detalle_venta_id`) REFERENCES `detalle_ventas` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `autorizaciones_descuento_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_proveedor_id_foreign` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `compras_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `detalle_ajustes`
--
ALTER TABLE `detalle_ajustes`
  ADD CONSTRAINT `detalle_ajustes_ajuste_id_foreign` FOREIGN KEY (`ajuste_id`) REFERENCES `ajustes_inventario` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `detalle_ajustes_lote_id_foreign` FOREIGN KEY (`lote_id`) REFERENCES `lotes` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD CONSTRAINT `detalle_compras_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `detalle_compras_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `detalle_devoluciones`
--
ALTER TABLE `detalle_devoluciones`
  ADD CONSTRAINT `det_dev_asignacion_fk` FOREIGN KEY (`asignacion_venta_lote_id`) REFERENCES `asignaciones_venta_lote` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `detalle_devoluciones_devolucion_id_foreign` FOREIGN KEY (`devolucion_id`) REFERENCES `devoluciones` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `detalle_ventas_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `devoluciones`
--
ALTER TABLE `devoluciones`
  ADD CONSTRAINT `devoluciones_sesion_caja_id_foreign` FOREIGN KEY (`sesion_caja_id`) REFERENCES `sesiones_caja` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `devoluciones_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `devoluciones_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `gastos`
--
ALTER TABLE `gastos`
  ADD CONSTRAINT `gastos_sesion_caja_id_foreign` FOREIGN KEY (`sesion_caja_id`) REFERENCES `sesiones_caja` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `gastos_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `lotes`
--
ALTER TABLE `lotes`
  ADD CONSTRAINT `lotes_detalle_compra_id_foreign` FOREIGN KEY (`detalle_compra_id`) REFERENCES `detalle_compras` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `lotes_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `movimientos_caja`
--
ALTER TABLE `movimientos_caja`
  ADD CONSTRAINT `movimientos_caja_devolucion_id_foreign` FOREIGN KEY (`devolucion_id`) REFERENCES `devoluciones` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_caja_gasto_id_foreign` FOREIGN KEY (`gasto_id`) REFERENCES `gastos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_caja_pago_venta_id_foreign` FOREIGN KEY (`pago_venta_id`) REFERENCES `pagos_venta` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_caja_sesion_caja_id_foreign` FOREIGN KEY (`sesion_caja_id`) REFERENCES `sesiones_caja` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_caja_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  ADD CONSTRAINT `mov_inv_ajuste_fk` FOREIGN KEY (`detalle_ajuste_id`) REFERENCES `detalle_ajustes` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `mov_inv_asignacion_fk` FOREIGN KEY (`asignacion_venta_lote_id`) REFERENCES `asignaciones_venta_lote` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `mov_inv_dev_fk` FOREIGN KEY (`detalle_devolucion_id`) REFERENCES `detalle_devoluciones` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_inventario_detalle_compra_id_foreign` FOREIGN KEY (`detalle_compra_id`) REFERENCES `detalle_compras` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_inventario_lote_id_foreign` FOREIGN KEY (`lote_id`) REFERENCES `lotes` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_inventario_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `pagos_venta`
--
ALTER TABLE `pagos_venta`
  ADD CONSTRAINT `pagos_venta_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `productos_unidad_id_foreign` FOREIGN KEY (`unidad_id`) REFERENCES `unidades` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `sesiones_caja`
--
ALTER TABLE `sesiones_caja`
  ADD CONSTRAINT `sesiones_caja_caja_id_foreign` FOREIGN KEY (`caja_id`) REFERENCES `cajas` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `sesiones_caja_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `ventas_sesion_caja_id_foreign` FOREIGN KEY (`sesion_caja_id`) REFERENCES `sesiones_caja` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
