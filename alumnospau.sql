-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-11-2025 a las 16:01:49
-- Versión del servidor: 10.4.20-MariaDB
-- Versión de PHP: 7.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `alumnospau`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `id_alumno` int(5) NOT NULL,
  `nombre` varchar(15) DEFAULT NULL,
  `apellido` varchar(15) DEFAULT NULL,
  `direccion` varchar(20) DEFAULT NULL,
  `email` varchar(20) DEFAULT NULL,
  `fecha_na` date DEFAULT NULL,
  `telefono` int(10) DEFAULT NULL,
  `sexo` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`id_alumno`, `nombre`, `apellido`, `direccion`, `email`, `fecha_na`, `telefono`, `sexo`) VALUES
(0, 'Paulina Alvarez', 'alvarez', 'SC SN', 'aaqp080109mmclnla0@s', '2025-11-20', 2147483647, 'M'),
(80001, 'Lucía', 'Vilchis', 'Sabana de San Jeroni', 'luci@mail.com', '2008-08-09', 2147483647, 'H'),
(80002, 'Paulina', 'Alvarez', 'Ejido Sabana', 'pau@gmail.com', '2008-01-09', 2147483647, 'M'),
(80003, 'Kevin', 'Bernal', 'Donato Guerra', 'kevin@gmail.com', '2008-06-09', 2147483647, 'H'),
(80008, 'Angela', 'Calixto', 'San Martín', 'ang@.com', '2008-04-04', 2147483647, 'M'),
(80015, 'Grecia', 'Colín', 'Ranchería', 'grec@gmail.com', '2008-03-11', 2147483647, 'M'),
(80020, 'Joselyn', 'Jordan', 'Ranchería', 'joselyne@mail.com', '2008-06-08', 2147483647, 'M'),
(80022, 'Brianda', 'Rivera', 'Mesas de San Martín', 'brianda@gmail.com', '2008-12-03', 2147483647, 'M'),
(80025, 'Luis Rey', 'Vidal', 'San Antonio', 'luisrey@mail.com', '2008-08-12', 2147483647, 'H'),
(80035, 'Monica', 'Ramirez', 'Ranchería', 'mini@mail.com', '2008-02-11', 2147483647, 'M'),
(80039, 'Fredy', 'Arriaga', 'Mesas de San Martín', 'fredy2@gamail.com', '2008-05-03', 2147483647, 'H'),
(80042, 'David', 'Casiano', 'San Lucas', 'david@555.com', '2008-04-18', 2147483647, 'H'),
(80043, 'Yaretzi', 'Castillo', 'Ejido Sabana', 'yare@555.com', '2008-04-12', 729248364, 'M'),
(80045, 'Abril', 'Lopéz', 'Ixtla', 'lopez@mail.com', '2008-07-10', 2147483647, 'M'),
(80046, 'Jonathan', 'Ramiréz', 'Ixtla', 'jonathan@mail.com', '2008-05-12', 2147483647, 'H'),
(80048, 'Citlali', 'Cifuentes', 'San Lucas', 'citla@gmail.com', '2008-03-06', 2147483647, 'M'),
(80050, 'Juan José', 'Carbajal', 'Cerro de Guadalupe', 'juan@gmail.com', '2008-05-03', 2147483647, 'H'),
(80051, 'Estrella', 'Castillo', 'Ejido Sabana de San ', 'estre@gmail.com', '2008-04-13', 2147483647, 'M'),
(80058, 'Hernan', 'Berros', 'Ixtla', 'herna34@45.com', '2008-05-12', 729356789, 'H'),
(80059, 'Oswaldo', 'Lopéz', 'Sabana del Rosario', 'lopez@mail.com', '2008-01-06', 2147483647, 'H'),
(80062, 'Oziel', 'Villegas', 'San Lucas', 'oziel@mail.com', '2008-11-07', 2147483647, 'H'),
(80064, 'Adair', 'Sanchéz', 'San Antonio', 'ada@mail.com', '2008-05-12', 2147483647, 'H'),
(80065, 'Yaneth', 'Reyes', 'Sabana', 'yan@mail.com', '2008-03-10', 729240683, 'M'),
(80070, 'Citlali ', 'Barrientos', 'Rancheria', 'cit@gmail.com', '2008-02-11', 722145678, 'M'),
(80071, 'Antonio', 'Leon', 'Ranchería', 'antonio@mail.com', '2008-01-14', 2147483647, 'H'),
(80072, 'Jesus', 'Colín', 'Ranchería', 'jesus@gmail.com', '2008-02-08', 2147483647, 'H'),
(80081, 'José Angel', 'Hernadéz', 'San Lucas', 'jose@gmail.com', '2008-05-12', 2147483647, 'H'),
(80088, 'José Miguel', 'Miranda', 'San Lucas', 'jos@mail.com', '2008-05-02', 2147483647, 'H'),
(80094, 'Aurora', 'Guzman', 'Ixtla', 'guzmanaurora@mail.co', '2008-11-06', 2147483647, 'M'),
(80097, 'Roberto', 'Barrientos', 'Rancheria', 'robert@gmail.com', '2008-02-10', 234567852, 'H'),
(80100, 'Luis Angel', 'Lopéz', 'Ranchería', 'luis@mail.com', '0000-00-00', 2147483647, 'H'),
(80102, 'Annet Mareli', 'Santana', 'Sabana del Rosario', 'mare@mail.com', '2008-12-02', 2147483647, 'M');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones`
--

CREATE TABLE `calificaciones` (
  `id_calificacion` int(5) NOT NULL,
  `fecha_captura` date DEFAULT NULL,
  `id_docente` int(5) DEFAULT NULL,
  `id_materia` int(5) DEFAULT NULL,
  `id_alumno` int(5) DEFAULT NULL,
  `calificacion` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `calificaciones`
--

INSERT INTO `calificaciones` (`id_calificacion`, `fecha_captura`, `id_docente`, `id_materia`, `id_alumno`, `calificacion`) VALUES
(0, '2025-11-12', 204, 105, 80045, 5.6),
(100, '2025-10-05', 201, 102, 80002, 9.5),
(112, '2025-10-05', 201, 101, 80002, 9.2),
(113, '2025-10-05', 201, 101, 80001, 8.5),
(114, '2025-10-05', 201, 102, 80001, 8.4),
(115, '2025-10-05', 201, 101, 80003, 8.4),
(116, '2025-10-05', 201, 102, 80003, 9.2),
(117, '2025-10-05', 201, 101, 80008, 9.2),
(118, '2025-10-05', 201, 102, 80008, 9),
(119, '2025-10-05', 201, 101, 80015, 9),
(120, '2025-10-05', 201, 102, 80015, 9.6),
(121, '2025-10-05', 201, 102, 80020, 8.9),
(122, '2025-10-05', 201, 101, 80020, 8.9),
(123, '2025-10-05', 201, 101, 80065, 8.7),
(124, '2025-10-05', 201, 102, 80022, 9.7),
(125, '2025-10-05', 201, 101, 80025, 7.7),
(126, '2025-10-05', 201, 102, 80025, 8.8),
(127, '2025-10-05', 201, 101, 80035, 8.2),
(128, '2025-10-05', 201, 102, 80035, 9.2),
(129, '2025-10-05', 201, 101, 80039, 7.2),
(130, '2025-10-05', 201, 102, 80039, 5.2),
(131, '2025-10-05', 201, 101, 80042, 6.2),
(132, '2025-10-05', 201, 102, 80042, 8.3),
(133, '2025-10-05', 201, 101, 80043, 9.9),
(134, '2025-10-05', 201, 102, 80043, 9.9),
(135, '2025-10-05', 201, 101, 80045, 7.9),
(136, '0000-00-00', 201, 102, 80045, 8.4),
(137, '0000-00-00', 201, 101, 80046, 9.4),
(138, '0000-00-00', 201, 101, 80046, 8.6),
(139, '0000-00-00', 201, 101, 80048, 8.7),
(140, '0000-00-00', 201, 102, 80048, 8.2),
(141, '0000-00-00', 204, 103, 80002, 9.5),
(142, '0000-00-00', 208, 104, 80002, 9.5),
(143, '0000-00-00', 206, 106, 80002, 9.4),
(167, '0000-00-00', 204, 103, 80001, 8.8),
(168, '0000-00-00', 208, 104, 80001, 8.6),
(169, '0000-00-00', 206, 106, 80001, 9.2),
(170, '0000-00-00', 204, 103, 80002, 9.2),
(171, '0000-00-00', 208, 104, 80002, 9.2),
(172, '0000-00-00', 206, 106, 80002, 9.6),
(173, '0000-00-00', 204, 103, 80008, 9.6),
(174, '0000-00-00', 208, 104, 80008, 9.3),
(175, '0000-00-00', 206, 106, 80008, 9.8),
(176, '0000-00-00', 204, 103, 80015, 9.8),
(177, '0000-00-00', 208, 104, 80015, 9.7),
(178, '0000-00-00', 206, 106, 80015, 9.9),
(179, '0000-00-00', 204, 103, 80020, 9.9),
(180, '0000-00-00', 208, 104, 80020, 9.2),
(181, '0000-00-00', 206, 106, 80020, 8.2),
(182, '0000-00-00', 204, 103, 80022, 8.2),
(183, '0000-00-00', 208, 104, 80022, 9.2),
(184, '0000-00-00', 206, 106, 80022, 9.8),
(185, '0000-00-00', 204, 103, 80025, 9.8),
(186, '0000-00-00', 208, 104, 80025, 9.2),
(187, '0000-00-00', 206, 106, 80025, 8.2),
(188, '0000-00-00', 204, 103, 80035, 8.2),
(189, '0000-00-00', 208, 104, 80035, 9.2),
(190, '0000-00-00', 206, 106, 80035, 9.7),
(191, '0000-00-00', 204, 103, 80039, 9.7),
(192, '0000-00-00', 208, 104, 80039, 8.7),
(193, '0000-00-00', 206, 106, 80039, 8.7),
(194, '0000-00-00', 204, 103, 80042, 8.7),
(195, '0000-00-00', 208, 104, 80042, 9.7),
(196, '0000-00-00', 206, 106, 80042, 8.3),
(197, '0000-00-00', 204, 103, 80043, 9.3),
(198, '0000-00-00', 208, 104, 80043, 9.3),
(199, '0000-00-00', 206, 106, 80043, 9.3),
(200, '0000-00-00', 204, 103, 80045, 9.3),
(201, '0000-00-00', 208, 104, 80045, 9),
(202, '0000-00-00', 206, 106, 80045, 8.2),
(203, '0000-00-00', 204, 103, 80046, 8.2),
(204, '0000-00-00', 208, 104, 80046, 9.3),
(205, '0000-00-00', 206, 106, 80046, 8.3),
(206, '0000-00-00', 204, 103, 80048, 9.3),
(207, '0000-00-00', 208, 104, 80048, 8.3),
(208, '0000-00-00', 206, 106, 80048, 9.8),
(209, '0000-00-00', 204, 103, 80071, 9.8),
(210, '0000-00-00', 208, 104, 80071, 9.3),
(211, '0000-00-00', 206, 106, 80071, 8.5),
(212, '0000-00-00', 208, 104, 80071, 9.5),
(213, '0000-00-00', 204, 103, 80064, 8.5),
(214, '0000-00-00', 208, 104, 80064, 9.5),
(215, '0000-00-00', 206, 106, 80064, 8.2),
(7868, '0000-00-00', 201, 102, 80071, 8.9),
(7894, '2025-10-05', 201, 101, 80064, 9.7),
(8001, '2025-10-05', 201, 101, 80064, 9.7),
(8021, '0000-00-00', 201, 102, 80071, 8.9);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `docentes`
--

CREATE TABLE `docentes` (
  `id_docente` int(5) NOT NULL,
  `nombre` varchar(15) DEFAULT NULL,
  `apellido` varchar(15) DEFAULT NULL,
  `especialidad` varchar(20) DEFAULT NULL,
  `telefono` int(10) DEFAULT NULL,
  `fecha_cont` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `docentes`
--

INSERT INTO `docentes` (`id_docente`, `nombre`, `apellido`, `especialidad`, `telefono`, `fecha_cont`) VALUES
(0, 'Jaqueline', 'Ferrer', 'Ingles', 2147483647, '2025-11-14'),
(201, 'Eduardo', 'García', 'programación', 2147483647, '2018-02-16'),
(202, 'Diana', 'Consuelo', 'programación', 2147483647, '2019-08-16'),
(203, 'Victor Alfonso', 'Avila', 'programación', 2147483647, '2015-02-16'),
(204, 'Jorge Luis', 'Rodriguez', 'matemáticas', 2147483647, '2015-02-16'),
(205, 'Rodrigo', 'Vidal', 'matemáticas', 2147483647, '2021-08-16'),
(206, 'Alfredo', 'Cienfuegos', 'ciencias experimenta', 2147483647, '2016-03-01'),
(207, 'Ariadne', 'Alvarado', 'programación', 2147483647, '2012-02-16'),
(208, 'Francisco', 'Almaraz', 'inglés', 2147483647, '2021-08-24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `docente_materia`
--

CREATE TABLE `docente_materia` (
  `id_docente` int(5) DEFAULT NULL,
  `id_materia` int(5) DEFAULT NULL,
  `fecha_asignacion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `docente_materia`
--

INSERT INTO `docente_materia` (`id_docente`, `id_materia`, `fecha_asignacion`) VALUES
(201, 101, '2025-09-01'),
(201, 101, '2025-09-01'),
(202, 101, '2025-09-01'),
(202, 102, '2025-09-01'),
(206, 106, '2025-09-01'),
(204, 103, '2025-09-01'),
(206, 106, '2025-11-12'),
(203, 102, '2025-11-12'),
(205, 103, '2025-11-12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materias`
--

CREATE TABLE `materias` (
  `id_materia` int(15) NOT NULL,
  `nombre` varchar(40) DEFAULT NULL,
  `descripcion` varchar(30) DEFAULT NULL,
  `creditos` varchar(50) DEFAULT NULL,
  `horas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `materias`
--

INSERT INTO `materias` (`id_materia`, `nombre`, `descripcion`, `creditos`, `horas`) VALUES
(101, 'construye bases de datos', 'submodulo 1', '12', 8),
(102, 'desarrolla paginas web', 'submodulo 2', '12', 6),
(103, 'temas selectos de M2', 'Matemáticas', '4', 5),
(104, 'InglésV', 'Idioma inglés', '10', 5),
(105, 'Conciencia Historica', 'Historia en el expansionismos', '3', 6),
(106, 'La energía en los procesos', 'Ciencias Experimentales', '4', 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tabla`
--

CREATE TABLE `tabla` (
  `id_alumno` int(5) NOT NULL,
  `nombre` varchar(30) DEFAULT NULL,
  `edad` int(5) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tabla`
--

INSERT INTO `tabla` (`id_alumno`, `nombre`, `edad`, `telefono`) VALUES
(1, 'Paulina', 14, '7261020202');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`id_alumno`);

--
-- Indices de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD PRIMARY KEY (`id_calificacion`),
  ADD KEY `id_docente` (`id_docente`),
  ADD KEY `id_materia` (`id_materia`),
  ADD KEY `id_alumno` (`id_alumno`);

--
-- Indices de la tabla `docentes`
--
ALTER TABLE `docentes`
  ADD PRIMARY KEY (`id_docente`);

--
-- Indices de la tabla `docente_materia`
--
ALTER TABLE `docente_materia`
  ADD KEY `id_materia` (`id_materia`),
  ADD KEY `id_docente` (`id_docente`);

--
-- Indices de la tabla `materias`
--
ALTER TABLE `materias`
  ADD PRIMARY KEY (`id_materia`);

--
-- Indices de la tabla `tabla`
--
ALTER TABLE `tabla`
  ADD PRIMARY KEY (`id_alumno`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tabla`
--
ALTER TABLE `tabla`
  MODIFY `id_alumno` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD CONSTRAINT `calificaciones_ibfk_1` FOREIGN KEY (`id_docente`) REFERENCES `docentes` (`id_docente`),
  ADD CONSTRAINT `calificaciones_ibfk_2` FOREIGN KEY (`id_materia`) REFERENCES `materias` (`id_materia`),
  ADD CONSTRAINT `calificaciones_ibfk_3` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id_alumno`);

--
-- Filtros para la tabla `docente_materia`
--
ALTER TABLE `docente_materia`
  ADD CONSTRAINT `docente_materia_ibfk_1` FOREIGN KEY (`id_materia`) REFERENCES `materias` (`id_materia`),
  ADD CONSTRAINT `docente_materia_ibfk_2` FOREIGN KEY (`id_docente`) REFERENCES `docentes` (`id_docente`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
