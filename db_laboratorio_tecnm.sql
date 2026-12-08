-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 08-12-2026 a las 18:34:28
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `db_laboratorio_tecnm`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`, `descripcion`, `activo`, `creado_en`) VALUES
(1, 'Laptop', 'Equipos portátiles de cómputo para prácticas de laboratorio', 1, '2026-12-07 15:09:31'),
(2, 'Proyector', 'Proyectores multimedia para aulas y laboratorios', 1, '2026-12-07 15:09:31'),
(3, 'Multímetro', 'Instrumentos de medición eléctrica y electrónica', 1, '2026-12-07 15:09:31'),
(4, 'Osciloscopio', 'Equipos de análisis de señales electrónicas', 1, '2026-12-07 15:09:31'),
(5, 'Fuente de poder', 'Fuentes reguladas de voltaje y corriente', 1, '2026-12-07 15:09:31'),
(6, 'Kit Arduino', 'Placas y componentes de prototipado electrónico', 1, '2026-12-07 15:09:31'),
(8, 'Sensores y Módulos', 'Sensores ultrasónicos, DHT11, relevadores y módulos electrónicos', 1, '2026-12-07 16:15:54'),
(9, 'Redes y Conectividad', 'Switches, routers, cables de red y herramientas de ponchado', 1, '2026-12-07 16:15:54'),
(10, 'Periféricos y Cables', 'Teclados, ratones, adaptadores HDMI y extensiones eléctricas', 1, '2026-12-07 16:15:54');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos`
--

CREATE TABLE `equipos` (
  `id_equipo` int(11) NOT NULL,
  `codigo_inventario` varchar(30) NOT NULL,
  `nombre_equipo` varchar(100) NOT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `categoria` varchar(50) NOT NULL,
  `existencias` int(11) NOT NULL DEFAULT 1,
  `stock_minimo` int(11) NOT NULL DEFAULT 1,
  `estado` enum('disponible','prestado','mantenimiento','baja') NOT NULL DEFAULT 'disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `equipos`
--

INSERT INTO `equipos` (`id_equipo`, `codigo_inventario`, `nombre_equipo`, `id_categoria`, `categoria`, `existencias`, `stock_minimo`, `estado`) VALUES
(1, 'LAB-LAP-001', 'Laptop Dell Latitude 5420', 1, 'Laptop', 1, 1, 'mantenimiento'),
(2, 'LAB-LAP-002', 'Laptop HP ProBook 450 G9', 1, 'Laptop', 6, 2, 'disponible'),
(3, 'LAB-LAP-003', 'Laptop Lenovo ThinkPad E14', 1, 'Laptop', 2, 2, 'prestado'),
(4, 'LAB-PRO-001', 'Proyector Epson PowerLite X49', 2, 'Proyector', 4, 1, 'disponible'),
(5, 'LAB-PRO-002', 'Proyector BenQ MS560', 2, 'Proyector', 1, 1, 'baja'),
(6, 'LAB-MUL-001', 'Multímetro Digital Fluke 115', 3, 'Multímetro', 10, 3, 'disponible'),
(7, 'LAB-MUL-002', 'Multímetro Steren MUL-285', 3, 'Multímetro', 2, 3, 'mantenimiento'),
(8, 'LAB-OSC-001', 'Osciloscopio Digital Rigol DS1054Z', 4, 'Osciloscopio', 3, 1, 'disponible'),
(9, 'LAB-FUE-001', 'Fuente de Poder Regulable 0-30V 5A', 5, 'Fuente de poder', 5, 2, 'disponible'),
(10, 'LAB-ARD-001', 'Kit Arduino Uno R3 Completo', 6, 'Kit Arduino', 15, 5, 'disponible'),
(11, 'LAB-SEN-001', 'Pack Sensores Ultrasónicos HC-SR04', 8, 'Sensores y Módulos', 20, 5, 'disponible'),
(12, 'LAB-RED-001', 'Switch Cisco Catalyst 2960 24 Puertos', 9, 'Redes y Conectividad', 2, 1, 'prestado'),
(13, 'LAB-PER-001', 'Adaptador USB-C a HDMI 4K', 10, 'Periféricos y Cables', 0, 3, 'disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimientos`
--

CREATE TABLE `mantenimientos` (
  `id_mantenimiento` int(11) NOT NULL,
  `id_equipo` int(11) NOT NULL,
  `tipo_falla` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `estatus` enum('en_revision','en_reparacion','reparado','no_funciona') NOT NULL DEFAULT 'en_revision',
  `fecha_reporte` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_resolucion` datetime DEFAULT NULL,
  `tecnico_responsable` varchar(120) DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mantenimientos`
--

INSERT INTO `mantenimientos` (`id_mantenimiento`, `id_equipo`, `tipo_falla`, `descripcion`, `estatus`, `fecha_reporte`, `fecha_resolucion`, `tecnico_responsable`, `observaciones`) VALUES
(1, 1, 'Falla reportada en devolución', 'Equipo marcado en mantenimiento en el inventario.', 'en_revision', '2026-12-07 15:09:31', NULL, 'Por asignar', NULL),
(2, 7, 'Fusible interno quemado', 'No mide corriente en rango de amperios; requiere cambio de fusible cerámico.', 'en_reparacion', '2026-12-02 10:00:00', NULL, 'Ing. Carlos Mendoza', 'Refacción en almacén técnico'),
(3, 5, 'Lámpara y placa principal dañadas', 'No proyecta imagen y presenta cortocircuito en fuente interna.', 'no_funciona', '2026-11-20 09:15:00', '2026-11-27 17:00:00', 'Ing. Carlos Mendoza', 'Reparación supera el costo del equipo; se da de baja definitiva'),
(4, 8, 'Descalibración de canal 2', 'Presentaba desfase en la señal de referencia de 1 kHz.', 'reparado', '2026-11-10 11:30:00', '2026-11-14 15:45:00', 'Ing. Sofía Ramírez', 'Calibración completa realizada con éxito'),
(5, 9, 'Perilla de voltaje floja', 'El potenciómetro de ajuste fino presentaba juego mecánico.', 'reparado', '2026-11-24 13:00:00', '2026-11-26 11:20:00', 'Ing. Sofía Ramírez', 'Se reemplazó potenciómetro y se probó bajo carga');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos`
--

CREATE TABLE `movimientos` (
  `id_movimiento` int(11) NOT NULL,
  `id_equipo` int(11) NOT NULL,
  `tipo` enum('entrada','salida') NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `motivo` varchar(200) NOT NULL,
  `responsable` varchar(120) NOT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_movimiento` datetime NOT NULL DEFAULT current_timestamp(),
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `movimientos`
--

INSERT INTO `movimientos` (`id_movimiento`, `id_equipo`, `tipo`, `cantidad`, `motivo`, `responsable`, `observaciones`, `fecha_movimiento`, `id_usuario`) VALUES
(1, 2, 'entrada', 6, 'Compra anual de equipamiento', 'AdminGG', 'Factura #F-2026-104', '2026-11-15 09:30:00', 1),
(2, 6, 'entrada', 12, 'Reposición de instrumentos de medición', 'AdminGG', 'Lote calibrado de fábrica', '2026-11-18 11:00:00', 1),
(3, 10, 'entrada', 20, 'Dotación para prácticas de Sistemas Embebidos', 'Pamela Vicario', 'Incluye protoboard y jumpers', '2026-11-20 10:15:00', 1),
(4, 11, 'entrada', 25, 'Compra de refacciones y sensores', 'Pamela Vicario', 'Entrega de proveedor local', '2026-11-22 14:00:00', 1),
(5, 4, 'entrada', 4, 'Asignación de dirección académica', 'AdminGG', 'Con maletín y cable HDMI', '2026-11-25 08:45:00', 1),
(6, 6, 'salida', 2, 'Traslado a Laboratorio de Electrónica B', 'Pamela Vicario', 'Autorizado por jefatura', '2026-11-28 13:20:00', 1),
(7, 10, 'salida', 5, 'Consumo en proyecto de residencias', 'AdminGG', 'Entrega con vale firmado', '2026-12-01 16:10:00', 1),
(8, 11, 'salida', 5, 'Práctica de robótica móvil', 'Pamela Vicario', 'Grupo 7mo semestre ISC', '2026-12-03 10:30:00', 1),
(9, 13, 'salida', 3, 'Instalación fija en aulas de cómputo', 'AdminGG', 'Quedó sin existencias, solicitar compra', '2026-12-05 12:00:00', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamos`
--

CREATE TABLE `prestamos` (
  `id_prestamo` int(11) NOT NULL,
  `id_equipo` int(11) NOT NULL,
  `no_control` varchar(20) NOT NULL,
  `nombre_solicitante` varchar(120) NOT NULL,
  `fecha_prestamo` datetime NOT NULL,
  `fecha_devolucion_estimada` datetime NOT NULL,
  `fecha_devolucion_real` datetime DEFAULT NULL,
  `estatus_prestamo` enum('activo','devuelto','retrasado') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `prestamos`
--

INSERT INTO `prestamos` (`id_prestamo`, `id_equipo`, `no_control`, `nombre_solicitante`, `fecha_prestamo`, `fecha_devolucion_estimada`, `fecha_devolucion_real`, `estatus_prestamo`) VALUES
(1, 1, 'C221250223', 'Pamela', '2026-11-29 04:03:00', '2026-11-30 13:00:00', '2026-11-29 04:09:39', 'devuelto'),
(2, 3, '21120415', 'Carlos Eduardo Morales', '2026-12-06 09:00:00', '2026-12-08 18:00:00', NULL, 'activo'),
(3, 12, '21120588', 'Andrea Guadalupe Torres', '2026-12-05 11:00:00', '2026-12-09 14:00:00', NULL, 'activo'),
(4, 4, '20120312', 'Luis Fernando Castillo', '2026-11-26 08:00:00', '2026-11-26 14:00:00', '2026-11-26 13:45:00', 'devuelto'),
(5, 8, '22120190', 'Mariana Jiménez Soto', '2026-11-30 10:00:00', '2026-12-01 12:00:00', '2026-12-02 09:30:00', 'retrasado'),
(6, 10, '22120744', 'Diego Alejandro Ruiz', '2026-12-01 15:00:00', '2026-12-03 15:00:00', '2026-12-03 14:10:00', 'devuelto');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','encargado') NOT NULL DEFAULT 'encargado',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `usuario`, `correo`, `password`, `rol`, `activo`, `creado_en`) VALUES
(1, 'AdminGG', 'admin', 'admin@tecnm.mx', '$2y$10$cveSdAJrKr8RQPDbnJtnr.O3njvQbnE7EsWHFM3xB5vEhUvzmNYsO', 'admin', 1, '2026-12-07 09:51:52'),
(3, 'Pamela Vicario', 'pam', 'pam@gmail.com', '$2y$10$BJa6g47Zb2PNUkYNDp1T4.kGAMIclNb/ZN7tzcVJwP49ZII1xdvJS', 'encargado', 1, '2026-12-07 09:54:48'),
(4, 'kasi', 'merito', 'kasimerito@gmail.com', '$2y$10$flEicCuAVRG4.XLPnfqre.9fcfWNAJ64jGO.4vjPtvndb1hGG0gnO', 'encargado', 1, '2026-12-07 10:23:24');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD PRIMARY KEY (`id_equipo`),
  ADD UNIQUE KEY `codigo_inventario` (`codigo_inventario`);

--
-- Indices de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD PRIMARY KEY (`id_mantenimiento`),
  ADD KEY `idx_mantenimientos_equipo` (`id_equipo`),
  ADD KEY `idx_mantenimientos_estatus` (`estatus`);

--
-- Indices de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `idx_movimientos_equipo` (`id_equipo`),
  ADD KEY `idx_movimientos_tipo` (`tipo`),
  ADD KEY `idx_movimientos_fecha` (`fecha_movimiento`);

--
-- Indices de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id_prestamo`),
  ADD KEY `id_equipo` (`id_equipo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `equipos`
--
ALTER TABLE `equipos`
  MODIFY `id_equipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  MODIFY `id_mantenimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  MODIFY `id_movimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `id_prestamo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD CONSTRAINT `mantenimientos_ibfk_1` FOREIGN KEY (`id_equipo`) REFERENCES `equipos` (`id_equipo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD CONSTRAINT `movimientos_ibfk_1` FOREIGN KEY (`id_equipo`) REFERENCES `equipos` (`id_equipo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD CONSTRAINT `prestamos_ibfk_1` FOREIGN KEY (`id_equipo`) REFERENCES `equipos` (`id_equipo`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
