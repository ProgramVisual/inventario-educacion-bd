-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 05-12-2026 a las 13:36:50
-- Versión del servidor: 9.1.0
-- Versión de PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `inventario_educacion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_bienes`
--

DROP TABLE IF EXISTS `tbl_bienes`;
CREATE TABLE IF NOT EXISTS `tbl_bienes` (
  `id_bien` int NOT NULL AUTO_INCREMENT,
  `cod_bien` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom_bien` varchar(240) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ubi_bien` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `est_bien` enum('BUENO','MALO','REGULAR','EXCELENTE') COLLATE utf8mb4_unicode_ci NOT NULL,
  `usu_bien` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pro_bien` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_bien`),
  UNIQUE KEY `cod_bien` (`cod_bien`),
  KEY `fk_bienes_propietario` (`pro_bien`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_propietario_educacion`
--

DROP TABLE IF EXISTS `tbl_propietario_educacion`;
CREATE TABLE IF NOT EXISTS `tbl_propietario_educacion` (
  `id_propietario` int NOT NULL AUTO_INCREMENT,
  `ced_propietario` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ape_propietario` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom_propietario` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `car_propietario` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tel_propietario` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_propietario`),
  UNIQUE KEY `ced_propietario` (`ced_propietario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `tbl_bienes`
--
ALTER TABLE `tbl_bienes`
  ADD CONSTRAINT `fk_bienes_propietario` FOREIGN KEY (`pro_bien`) REFERENCES `tbl_propietario_educacion` (`ced_propietario`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
