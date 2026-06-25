-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 24, 2026 at 03:54 PM
-- Server version: 8.4.3
-- PHP Version: 8.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bitacora_permisos`
--

-- --------------------------------------------------------

--
-- Table structure for table `bitacora_permisos`
--

CREATE TABLE `bitacora_permisos` (
  `Id_Solicitud` int NOT NULL COMMENT 'Identificador único de la solicitud',
  `Fecha_Solicitud` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha y hora en que se realizó la solicitud',
  `Fin_Vigencia` date DEFAULT NULL COMMENT 'Fecha de expiración del permiso (solo para permisos temporales)',
  `Clave_Solicitante` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Clave/ID del empleado que solicita',
  `Nombre_Solicitante` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nombre completo del solicitante',
  `Departamento` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Departamento al que pertenece el solicitante',
  `Tipo_Cambio` enum('ALTA','BAJA','MODIFICACION','TEMPORAL') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tipo de cambio solicitado',
  `Recurso_Afectado` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Sistema, carpeta, base de datos o recurso afectado',
  `Permiso_Anterior` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nivel de permiso que tenía antes del cambio',
  `Permiso_Nuevo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nuevo nivel de permiso solicitado',
  `Status` enum('PENDIENTE','APROBADO','RECHAZADO','EJECUTADO','REVERTIDO') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE' COMMENT 'Estado actual de la solicitud',
  `Clave_Tecnico` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Clave del técnico que ejecutó el cambio',
  `Notas` text COLLATE utf8mb4_unicode_ci COMMENT 'Comentarios, justificación o detalles adicionales',
  `Fecha_Creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha de creación del registro',
  `Fecha_Modificacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Última modificación del registro'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bitácora de cambios de permisos solicitados por usuarios';

--
-- Dumping data for table `bitacora_permisos`
--

INSERT INTO `bitacora_permisos` (`Id_Solicitud`, `Fecha_Solicitud`, `Fin_Vigencia`, `Clave_Solicitante`, `Nombre_Solicitante`, `Departamento`, `Tipo_Cambio`, `Recurso_Afectado`, `Permiso_Anterior`, `Permiso_Nuevo`, `Status`, `Clave_Tecnico`, `Notas`, `Fecha_Creacion`, `Fecha_Modificacion`) VALUES
(1, '2026-06-23 07:11:16', '2026-07-19', 'EMP001', 'María Pérez', 'RH', 'ALTA', 'Sistema Nóminas', NULL, 'Consulta', 'EJECUTADO', 'TEC005', 'Acceso a nómina de junio', '2026-06-23 13:11:16', '2026-06-23 13:11:16'),
(2, '2026-06-23 07:11:16', NULL, 'EMP002', 'Carlos López', 'Finanzas', 'MODIFICACION', 'Carpeta FinanzasReportes', 'Solo Lectura', 'Lectura/Escritura', 'PENDIENTE', NULL, 'Requiere editar reportes mensuales', '2026-06-23 13:11:16', '2026-06-23 13:11:16'),
(3, '2026-06-23 07:11:16', '2026-06-30', 'EMP003', 'Ana Martínez', 'IT', 'TEMPORAL', 'Servidor FTP', 'Sin Acceso', 'Escritura', 'EJECUTADO', 'TEC002', 'Acceso temporal para migración', '2026-06-23 13:11:16', '2026-06-23 13:11:16'),
(4, '2026-06-23 07:11:16', NULL, 'EMP004', 'Juan Rodríguez', 'Ventas', 'BAJA', 'CRM', 'Administrador', 'Sin Acceso', 'RECHAZADO', NULL, 'No se aprobó por políticas de seguridad', '2026-06-23 13:11:16', '2026-06-23 13:11:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bitacora_permisos`
--
ALTER TABLE `bitacora_permisos`
  ADD PRIMARY KEY (`Id_Solicitud`),
  ADD KEY `idx_clave_solicitante` (`Clave_Solicitante`),
  ADD KEY `idx_status` (`Status`),
  ADD KEY `idx_fecha_solicitud` (`Fecha_Solicitud`),
  ADD KEY `idx_departamento` (`Departamento`),
  ADD KEY `idx_fin_vigencia` (`Fin_Vigencia`),
  ADD KEY `idx_tipo_cambio` (`Tipo_Cambio`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bitacora_permisos`
--
ALTER TABLE `bitacora_permisos`
  MODIFY `Id_Solicitud` int NOT NULL AUTO_INCREMENT COMMENT 'Identificador único de la solicitud', AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
