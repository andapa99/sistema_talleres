-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-08-2025 a las 20:29:30
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sis_talleres`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_apoderado`
--

CREATE TABLE `tb_apoderado` (
  `idApoderado` int(11) NOT NULL,
  `apoderado_dni` int(11) NOT NULL,
  `apoderado_nombre` varchar(100) NOT NULL,
  `apoderado_apellido` varchar(100) NOT NULL,
  `apoderado_telefono` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_apoderado`
--

INSERT INTO `tb_apoderado` (`idApoderado`, `apoderado_dni`, `apoderado_nombre`, `apoderado_apellido`, `apoderado_telefono`) VALUES
(1, 0, '', '', ''),
(2, 0, '', '', ''),
(3, 0, '', '', ''),
(4, 0, '', '', ''),
(5, 0, '', '', ''),
(6, 0, '', '', ''),
(7, 0, '', '', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_bloque_horario`
--

CREATE TABLE `tb_bloque_horario` (
  `idBloque` int(11) NOT NULL,
  `tallerID` int(11) NOT NULL,
  `horaInicio` time NOT NULL,
  `horaFin` time NOT NULL,
  `turno` varchar(20) NOT NULL,
  `aula` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_bloque_horario`
--

INSERT INTO `tb_bloque_horario` (`idBloque`, `tallerID`, `horaInicio`, `horaFin`, `turno`, `aula`) VALUES
(1, 1, '00:00:00', '00:00:00', 'Mañana', 'Aula 1'),
(2, 1, '00:00:00', '00:00:00', 'Tarde', 'Aula 2'),
(3, 4, '00:00:00', '00:00:00', 'Tarde', 'Aula 3'),
(4, 4, '00:00:00', '00:00:00', 'Tarde', 'Aula 3'),
(5, 4, '00:00:00', '00:00:00', 'Mañana', 'Aula 3'),
(6, 2, '00:00:00', '00:00:00', 'Tarde', 'Aula 4'),
(7, 3, '00:00:00', '00:00:00', 'Mañana', 'aula 6'),
(8, 3, '00:00:00', '00:00:00', 'Tarde', 'Aula 6'),
(9, 1, '00:00:00', '00:00:00', 'Tarde', 'AULA 2'),
(10, 1, '00:00:00', '00:00:00', 'Mañana', 'AULA 3 '),
(11, 5, '00:00:00', '00:00:00', 'Mañana', '2do piso'),
(12, 6, '00:00:00', '00:00:00', 'Tarde', '2do piso'),
(13, 3, '00:00:00', '00:00:00', 'Tarde', '2do piso'),
(14, 4, '00:00:00', '00:00:00', 'Mañana', '2do piso'),
(15, 5, '00:00:00', '00:00:00', 'Tarde', '2do piso'),
(16, 4, '00:00:00', '00:00:00', 'Tarde', '2do piso'),
(17, 5, '00:00:00', '00:00:00', 'Tarde', '2do piso');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_certificado`
--

CREATE TABLE `tb_certificado` (
  `idCertificado` int(11) NOT NULL,
  `inscripcionID` int(11) NOT NULL,
  `codigo_verificacion` varchar(20) NOT NULL,
  `fecha_emision` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` varchar(20) DEFAULT 'VIGENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_certificado`
--

INSERT INTO `tb_certificado` (`idCertificado`, `inscripcionID`, `codigo_verificacion`, `fecha_emision`, `estado`) VALUES
(1, 2, '3E4155551E', '2025-07-27 18:18:13', 'VIGENTE'),
(2, 1, 'CC4144F7D4', '2025-07-27 18:23:38', 'VIGENTE'),
(3, 5, '20C53E9CAF', '2025-08-03 18:43:25', 'VIGENTE');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_dias_bloque`
--

CREATE TABLE `tb_dias_bloque` (
  `id` int(11) NOT NULL,
  `bloqueID` int(11) NOT NULL,
  `dia` varchar(20) NOT NULL,
  `horaInicio` time NOT NULL,
  `horaFin` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_dias_bloque`
--

INSERT INTO `tb_dias_bloque` (`id`, `bloqueID`, `dia`, `horaInicio`, `horaFin`) VALUES
(1, 1, 'Martes', '09:00:00', '12:00:00'),
(2, 1, 'Jueves', '09:00:00', '12:00:00'),
(3, 2, 'Martes', '15:00:00', '18:00:00'),
(4, 2, 'Jueves', '15:00:00', '18:00:00'),
(5, 3, 'Lunes', '14:30:00', '16:30:00'),
(6, 3, 'Miércoles', '14:30:00', '16:30:00'),
(7, 3, 'Viernes', '14:30:00', '16:30:00'),
(8, 4, 'Lunes', '16:30:00', '18:30:00'),
(9, 4, 'Miércoles', '16:30:00', '18:30:00'),
(10, 4, 'Viernes', '16:30:00', '18:30:00'),
(11, 5, 'Jueves', '09:00:00', '12:00:00'),
(12, 5, 'Viernes', '09:00:00', '12:00:00'),
(13, 6, 'Martes', '14:00:00', '17:00:00'),
(14, 6, 'Jueves', '14:00:00', '17:00:00'),
(15, 7, 'Lunes', '10:00:00', '12:00:00'),
(16, 7, 'Miércoles', '10:00:00', '12:00:00'),
(17, 7, 'Viernes', '10:00:00', '12:00:00'),
(18, 8, 'Lunes', '15:00:00', '18:00:00'),
(19, 8, 'Miércoles', '15:00:00', '18:00:00'),
(20, 8, 'Viernes', '15:00:00', '18:00:00'),
(21, 9, 'Lunes', '08:00:00', '12:00:00'),
(22, 9, 'Miércoles', '08:00:00', '12:00:00'),
(23, 10, 'Martes', '09:00:00', '12:00:00'),
(24, 10, 'Jueves', '09:00:00', '12:00:00'),
(25, 11, 'Jueves', '09:30:00', '12:00:00'),
(26, 11, 'Viernes', '08:30:00', '11:30:00'),
(27, 12, 'Lunes', '15:00:00', '18:00:00'),
(28, 12, 'Miércoles', '15:00:00', '18:00:00'),
(29, 12, 'Viernes', '15:00:00', '18:00:00'),
(30, 13, 'Lunes', '14:00:00', '17:00:00'),
(31, 13, 'Miércoles', '14:00:00', '17:00:00'),
(32, 14, 'Lunes', '09:00:00', '12:00:00'),
(33, 14, 'Jueves', '09:00:00', '12:00:00'),
(34, 15, 'Lunes', '14:00:00', '16:00:00'),
(35, 16, 'Viernes', '14:00:00', '16:00:00'),
(36, 17, 'Lunes', '14:00:00', '16:00:00'),
(37, 17, 'Miércoles', '14:00:00', '16:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_estudiante`
--

CREATE TABLE `tb_estudiante` (
  `idEstudiante` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `apellido` varchar(100) DEFAULT NULL,
  `dni` varchar(20) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `fechaNac` date DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `apoderadoID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_estudiante`
--

INSERT INTO `tb_estudiante` (`idEstudiante`, `nombre`, `apellido`, `dni`, `direccion`, `telefono`, `fechaNac`, `correo`, `foto`, `apoderadoID`) VALUES
(1, 'CARLOS ALBERTO', 'MERA VALERA', '44546387', 'Chjiclayo', '999999999', '1999-03-30', 'ejemplo1@gmail.com', '20250726222123_alumno.jpg', 1),
(2, 'MARITH MARLENE', 'AREVALO MALCA', '17430254', 'asdsadasdas', '999999999', '1999-03-30', 'ejemplo1@gmail.com', '20250727160304_profesor.jpg', 2),
(3, 'SEGUNDO', 'AREVALO ILMA', '17432939', 'asdasdasd', '999999999', '1999-03-30', 'ejemplo1@gmail.com', '20250729202122_horarios.jpg', 3),
(4, 'WILSON', 'DE LA CRUZ ZAMBRANO', '43534645', 'asdasdas', '999999999', '1999-03-30', 'asdasdas@gmail.com', '', 4),
(5, 'SERGIO DAVID', 'MALLQUI DEUDOR', '45656464', '4444sdf', '444444444', '1999-03-30', 'sdfsd@gmail.com', '', 5),
(6, 'NELVA DIANA', 'FLORES ARTEAGA', '43453453', 'Jose leonardo Ortiz', '999999999', '1999-03-30', 'ejemplo1@gmail.com', '20250803133253_testimonio-emma.png', 6),
(7, 'KEYLA ESTEFANIA', 'CASTRO ESPINOZA', '45645645', 'plaza de armas', '999999999', '1999-03-30', 'adpa@gmail.com', '', 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_inscripcion`
--

CREATE TABLE `tb_inscripcion` (
  `idInscripcion` int(11) NOT NULL,
  `estudianteID` int(11) DEFAULT NULL,
  `bloqueID` int(11) DEFAULT NULL,
  `usuarioID` int(11) DEFAULT NULL,
  `fechaInscripcion` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` enum('EN CURSO','APROBADO','DESAPROBADO') DEFAULT 'EN CURSO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_inscripcion`
--

INSERT INTO `tb_inscripcion` (`idInscripcion`, `estudianteID`, `bloqueID`, `usuarioID`, `fechaInscripcion`, `estado`) VALUES
(1, 1, 11, 1, '2025-07-26 22:21:27', 'APROBADO'),
(2, 2, 12, 1, '2025-07-27 16:03:10', 'APROBADO'),
(3, 3, 11, 3, '2025-07-29 20:21:28', 'EN CURSO'),
(4, 3, 12, 3, '2025-08-01 14:53:09', 'EN CURSO'),
(5, 4, 14, 1, '2025-08-01 15:05:05', 'APROBADO'),
(6, 5, 1, 3, '2025-08-03 13:24:34', 'EN CURSO'),
(7, 5, 6, 3, '2025-08-03 13:29:13', 'EN CURSO'),
(8, 6, 1, 1, '2025-08-03 13:33:09', 'EN CURSO'),
(9, 6, 2, 1, '2025-08-03 13:45:17', 'EN CURSO'),
(10, 2, 11, 1, '2025-08-04 12:03:59', 'EN CURSO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_pago`
--

CREATE TABLE `tb_pago` (
  `idPago` int(11) NOT NULL,
  `inscripcionID` int(11) DEFAULT NULL,
  `fechaPago` date DEFAULT NULL,
  `monto` decimal(10,2) DEFAULT NULL,
  `conceptoPago` enum('MATRICULA','PENSION') DEFAULT NULL,
  `metodoPago` enum('EFECTIVO','YAPE','TRANSFERENCIA') DEFAULT NULL,
  `usuarioID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_pago`
--

INSERT INTO `tb_pago` (`idPago`, `inscripcionID`, `fechaPago`, `monto`, `conceptoPago`, `metodoPago`, `usuarioID`) VALUES
(1, 1, '2025-07-26', 15.00, 'MATRICULA', 'YAPE', 1),
(2, 1, '2025-07-26', 60.00, 'PENSION', 'YAPE', 1),
(3, 1, '2025-07-26', 60.00, 'PENSION', 'EFECTIVO', 1),
(4, 1, '2025-07-26', 60.00, 'PENSION', 'EFECTIVO', 1),
(5, 1, '2025-07-26', 60.00, 'PENSION', 'EFECTIVO', 1),
(6, 1, '2025-07-26', 60.00, 'PENSION', 'EFECTIVO', 1),
(7, 1, '2025-07-26', 60.00, 'PENSION', 'EFECTIVO', 1),
(8, 1, '2025-07-26', 60.00, 'PENSION', 'EFECTIVO', 1),
(9, 1, '2025-07-26', 60.00, 'PENSION', 'EFECTIVO', 1),
(10, 1, '2025-07-26', 60.00, 'PENSION', 'EFECTIVO', 1),
(11, 1, '2025-07-26', 60.00, 'PENSION', 'YAPE', 1),
(12, 2, '2025-07-27', 15.00, 'MATRICULA', 'YAPE', 1),
(13, 2, '2025-07-27', 50.00, 'PENSION', 'YAPE', 1),
(14, 2, '2025-07-27', 50.00, 'PENSION', 'EFECTIVO', 1),
(15, 2, '2025-07-27', 50.00, 'PENSION', 'EFECTIVO', 1),
(16, 3, '2025-07-29', 15.00, 'MATRICULA', 'EFECTIVO', 3),
(17, 3, '2025-07-29', 60.00, 'PENSION', 'EFECTIVO', 3),
(18, 4, '2025-08-01', 15.00, 'MATRICULA', 'EFECTIVO', 3),
(19, 4, '2025-08-01', 50.00, 'PENSION', 'EFECTIVO', 3),
(20, 5, '2025-08-01', 50.00, 'MATRICULA', 'YAPE', 1),
(21, 5, '2025-08-01', 60.00, 'PENSION', 'YAPE', 1),
(22, 6, '2025-08-03', 15.00, 'MATRICULA', 'EFECTIVO', 3),
(23, 6, '2025-08-03', 60.00, 'PENSION', 'EFECTIVO', 3),
(24, 7, '2025-08-03', 15.00, 'MATRICULA', 'EFECTIVO', 3),
(25, 7, '2025-08-03', 60.00, 'PENSION', 'EFECTIVO', 3),
(26, 8, '2025-08-03', 15.00, 'MATRICULA', 'YAPE', 1),
(27, 8, '2025-08-03', 60.00, 'PENSION', 'YAPE', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_profesor`
--

CREATE TABLE `tb_profesor` (
  `idProfesor` int(11) NOT NULL,
  `nombreprof` varchar(100) DEFAULT NULL,
  `apellidoprof` varchar(100) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `DNI` int(11) NOT NULL,
  `estadoProf` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_profesor`
--

INSERT INTO `tb_profesor` (`idProfesor`, `nombreprof`, `apellidoprof`, `direccion`, `telefono`, `DNI`, `estadoProf`) VALUES
(1, 'SEGUNDO', 'AREVALO ILMA', 'Plaza de armas ', '987654321', 17432939, 1),
(2, 'MARCOS ANTONIO', 'CARRETERO CAMPOS', 'Congreso', '978667676', 17430354, 1),
(3, 'MARITH MARLENE', 'AREVALO MALCA', 'Jose leonardo ortiz', '987654321', 17430254, 1),
(4, 'ANGHELO DAVID', 'PALOMINO AREVALO', 'Picsi', '987654321', 71980438, 1),
(5, 'OLIVERA DENNIS MOISES', 'SANTA CRUZ', 'asdasdas', '213213123', 71980432, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_recibo_pago`
--

CREATE TABLE `tb_recibo_pago` (
  `idRecibo` int(11) NOT NULL,
  `correlativo` varchar(20) DEFAULT NULL,
  `fechaRecibo` datetime DEFAULT NULL,
  `inscripcionID` int(11) DEFAULT NULL,
  `conceptos` varchar(200) DEFAULT NULL,
  `montos` varchar(200) DEFAULT NULL,
  `metodos` varchar(100) DEFAULT NULL,
  `montoTotal` decimal(10,2) DEFAULT NULL,
  `montoLetras` varchar(100) DEFAULT NULL,
  `observacion` varchar(200) DEFAULT NULL,
  `nombreAlumno` varchar(100) DEFAULT NULL,
  `apellidoAlumno` varchar(100) DEFAULT NULL,
  `taller` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_recibo_pago`
--

INSERT INTO `tb_recibo_pago` (`idRecibo`, `correlativo`, `fechaRecibo`, `inscripcionID`, `conceptos`, `montos`, `metodos`, `montoTotal`, `montoLetras`, `observacion`, `nombreAlumno`, `apellidoAlumno`, `taller`) VALUES
(1, '2025-000001', '2025-07-26 22:21:31', 1, 'MATRICULA,PENSION', '15.00,60.00', 'YAPE,YAPE', 75.00, 'SETENTA Y CINCO CON 00/100 SOLES.', '', 'CARLOS ALBERTO', 'MERA VALERA', 'COMPUTACION'),
(2, '2025-000002', '2025-07-26 23:25:15', NULL, 'PENSION', '60.00', 'EFECTIVO', 60.00, 'SESENTA CON 00/100 Soles.', NULL, 'CARLOS ALBERTO', 'MERA VALERA', 'COMPUTACION'),
(3, '2025-000003', '2025-07-26 23:25:56', NULL, 'PENSION', '60.00', 'YAPE', 60.00, 'SESENTA CON 00/100 Soles.', NULL, 'CARLOS ALBERTO', 'MERA VALERA', 'COMPUTACION'),
(4, '2025-000004', '2025-07-27 16:03:13', 2, 'MATRICULA,PENSION', '15.00,50.00', 'YAPE,YAPE', 65.00, 'SESENTA Y CINCO CON 00/100 SOLES.', '', 'MARITH MARLENE', 'AREVALO MALCA', 'MANUALIDADES'),
(5, '2025-000005', '2025-07-27 16:04:09', NULL, 'PENSION', '50.00', 'EFECTIVO', 50.00, 'CINCUENTA CON 00/100 Soles.', NULL, 'MARITH MARLENE', 'AREVALO MALCA', 'MANUALIDADES'),
(6, '2025-000006', '2025-07-27 16:06:17', NULL, 'PENSION', '50.00', 'EFECTIVO', 50.00, 'CINCUENTA CON 00/100 Soles.', NULL, 'MARITH MARLENE', 'AREVALO MALCA', 'MANUALIDADES'),
(7, '2025-000007', '2025-07-29 20:21:30', 3, 'MATRICULA,PENSION', '15.00,60.00', 'EFECTIVO,EFECTIVO', 75.00, 'SETENTA Y CINCO CON 00/100 SOLES.', '', 'SEGUNDO', 'AREVALO ILMA', 'COMPUTACION'),
(8, '2025-000008', '2025-08-01 14:53:13', 4, 'MATRICULA,PENSION', '15.00,50.00', 'EFECTIVO,EFECTIVO', 65.00, 'SESENTA Y CINCO CON 00/100 SOLES.', '', 'SEGUNDO', 'AREVALO ILMA', 'MANUALIDADES'),
(9, '2025-000009', '2025-08-01 15:05:10', 5, 'MATRICULA,PENSION', '50.00,60.00', 'YAPE,YAPE', 110.00, 'CIENTO DIEZ CON 00/100 SOLES.', '', 'WILSON', 'DE LA CRUZ ZAMBRANO', 'CORTE'),
(10, '2025-000010', '2025-08-03 13:24:37', 6, 'MATRICULA,PENSION', '15.00,60.00', 'EFECTIVO,EFECTIVO', 75.00, 'SETENTA Y CINCO CON 00/100 SOLES.', '', 'SERGIO DAVID', 'MALLQUI DEUDOR', 'BARBERIA'),
(11, '2025-000011', '2025-08-03 13:29:15', 7, 'MATRICULA,PENSION', '15.00,60.00', 'EFECTIVO,EFECTIVO', 75.00, 'SETENTA Y CINCO CON 00/100 SOLES.', '', 'SERGIO DAVID', 'MALLQUI DEUDOR', 'INGLES'),
(12, '2025-000012', '2025-08-03 13:33:20', 8, 'MATRICULA,PENSION', '15.00,60.00', 'YAPE,YAPE', 75.00, 'SETENTA Y CINCO CON 00/100 SOLES.', '', 'NELVA DIANA', 'FLORES ARTEAGA', 'BARBERIA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_rol`
--

CREATE TABLE `tb_rol` (
  `idRol` int(11) NOT NULL,
  `nombreRol` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_rol`
--

INSERT INTO `tb_rol` (`idRol`, `nombreRol`, `descripcion`) VALUES
(1, 'ADMINISTRADOR', 'Acceso completo al sistema'),
(2, 'SECRETARIO', 'Gestión de inscripciones y pagos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_taller`
--

CREATE TABLE `tb_taller` (
  `idTaller` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `duracion` int(11) DEFAULT NULL,
  `profesorID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_taller`
--

INSERT INTO `tb_taller` (`idTaller`, `nombre`, `descripcion`, `duracion`, `profesorID`) VALUES
(1, 'BARBERIA', 'Fade, semi fade, pelado', 6, 1),
(2, 'INGLES', 'Intermedio Avanzado', 6, 2),
(3, 'REPOSTERIA', 'platos tipicos, postres', 12, 1),
(4, 'CORTE', 'pelado hongo', 6, 2),
(5, 'COMPUTACION', 'EXCEL WOD POWER POINT', 8, 3),
(6, 'MANUALIDADES', 'origamis papelitos', 6, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_tarifa`
--

CREATE TABLE `tb_tarifa` (
  `idTarifa` int(11) NOT NULL,
  `bloqueID` int(11) NOT NULL,
  `pension` decimal(10,2) DEFAULT NULL,
  `matricula` decimal(10,2) DEFAULT NULL,
  `fechaInicio` date DEFAULT NULL,
  `fechaTermino` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_tarifa`
--

INSERT INTO `tb_tarifa` (`idTarifa`, `bloqueID`, `pension`, `matricula`, `fechaInicio`, `fechaTermino`) VALUES
(1, 6, 60.00, 15.00, '2025-07-19', '2026-01-18'),
(2, 1, 60.00, 15.00, '2025-07-19', '2026-01-18'),
(3, 5, 50.00, 15.00, '2025-01-18', '2025-07-17'),
(4, 2, 60.00, 15.00, '2025-07-19', '2026-01-18'),
(5, 5, 50.00, 15.00, '2025-07-19', '2026-01-18'),
(6, 11, 60.00, 15.00, '2025-07-19', '2026-03-18'),
(7, 12, 50.00, 15.00, '2025-07-19', '2026-01-18'),
(8, 13, 60.00, 15.00, '2025-07-21', '2026-07-20'),
(9, 14, 60.00, 50.00, '2025-08-01', '2026-01-31'),
(10, 17, 60.00, 15.00, '2025-08-04', '2026-04-03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_usuario`
--

CREATE TABLE `tb_usuario` (
  `idUsuario` int(11) NOT NULL,
  `rolID` int(11) DEFAULT NULL,
  `dni` varchar(10) DEFAULT NULL,
  `usuario` varchar(50) DEFAULT NULL,
  `clave` varchar(255) DEFAULT NULL,
  `nombreUsu` varchar(100) DEFAULT NULL,
  `apellidoUsu` varchar(100) DEFAULT NULL,
  `telefono` int(20) DEFAULT NULL,
  `fyh_creacion` datetime DEFAULT NULL,
  `fyh_actualizacion` datetime DEFAULT NULL,
  `estadoUsu` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_usuario`
--

INSERT INTO `tb_usuario` (`idUsuario`, `rolID`, `dni`, `usuario`, `clave`, `nombreUsu`, `apellidoUsu`, `telefono`, `fyh_creacion`, `fyh_actualizacion`, `estadoUsu`) VALUES
(1, 1, '71980438', 'jlo71980438', '$2y$10$reNPdgm1eulBoIHGDEzAputtT7rW3lzrCMy735btVh1mHgbDkEis.', 'ANGHELO DAVID', 'PALOMINO AREVALO', 998538928, '2025-06-17 17:29:29', NULL, 1),
(2, 2, '72839473', 'jlo72839473', '$2y$10$reNPdgm1eulBoIHGDEzAputtT7rW3lzrCMy735btVh1mHgbDkEis.', 'Lucía', 'Ramírez', 2147483647, '2025-06-17 18:24:32', NULL, 1),
(3, 2, '73294857', 'jlo73294857', '$2y$10$reNPdgm1eulBoIHGDEzAputtT7rW3lzrCMy735btVh1mHgbDkEis.', 'CARLOS', 'MENDOZA', 987654323, '2025-06-17 18:24:32', NULL, 1),
(4, 1, '87654321', 'jlo87654321', '$2y$10$f9loLAMH7I5k91Phe1cxVuOFLk1RwKS82zE.jlBXzEFQ/lxS1bGcK', 'PEPITO', 'PAJARES', 2147483647, '2025-06-21 17:49:27', NULL, 0),
(5, 2, '77663322', 'jlo77663322', '$2y$10$reNPdgm1eulBoIHGDEzAputtT7rW3lzrCMy735btVh1mHgbDkEis.', 'Venecia', 'Pajares', 987654321, '2025-07-06 22:01:50', NULL, 1),
(8, 2, '34534534', 'jlo34534534', '$2y$10$ipWoOdAoq8EEJNGhUszRfuQwTgmcaY7GAlmtBGwp4aiyhlJHmiO8C', 'ejemplouser', 'ejemplouser', 999999999, '2025-07-26 21:05:35', NULL, 0),
(9, 2, '65765756', 'jlo65765756', '$2y$10$Q91TnszzSmZywDu55piN7.aBSUM5qDvqiLJXqg6wuzyuFfKvarY86', 'example user', 'example user', 989988989, '2025-07-26 21:19:31', NULL, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tb_apoderado`
--
ALTER TABLE `tb_apoderado`
  ADD PRIMARY KEY (`idApoderado`);

--
-- Indices de la tabla `tb_bloque_horario`
--
ALTER TABLE `tb_bloque_horario`
  ADD PRIMARY KEY (`idBloque`),
  ADD KEY `tallerID` (`tallerID`);

--
-- Indices de la tabla `tb_certificado`
--
ALTER TABLE `tb_certificado`
  ADD PRIMARY KEY (`idCertificado`),
  ADD UNIQUE KEY `codigo_verificacion` (`codigo_verificacion`),
  ADD KEY `inscripcionID` (`inscripcionID`);

--
-- Indices de la tabla `tb_dias_bloque`
--
ALTER TABLE `tb_dias_bloque`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bloqueID` (`bloqueID`);

--
-- Indices de la tabla `tb_estudiante`
--
ALTER TABLE `tb_estudiante`
  ADD PRIMARY KEY (`idEstudiante`),
  ADD UNIQUE KEY `documento` (`dni`),
  ADD KEY `fk_estu_apoderado` (`apoderadoID`);

--
-- Indices de la tabla `tb_inscripcion`
--
ALTER TABLE `tb_inscripcion`
  ADD PRIMARY KEY (`idInscripcion`),
  ADD KEY `estudianteID` (`estudianteID`),
  ADD KEY `usuarioID` (`usuarioID`),
  ADD KEY `fk_inscripcion_bloque` (`bloqueID`);

--
-- Indices de la tabla `tb_pago`
--
ALTER TABLE `tb_pago`
  ADD PRIMARY KEY (`idPago`),
  ADD KEY `inscripcionID` (`inscripcionID`),
  ADD KEY `fk_pago_usuario` (`usuarioID`);

--
-- Indices de la tabla `tb_profesor`
--
ALTER TABLE `tb_profesor`
  ADD PRIMARY KEY (`idProfesor`);

--
-- Indices de la tabla `tb_recibo_pago`
--
ALTER TABLE `tb_recibo_pago`
  ADD PRIMARY KEY (`idRecibo`);

--
-- Indices de la tabla `tb_rol`
--
ALTER TABLE `tb_rol`
  ADD PRIMARY KEY (`idRol`);

--
-- Indices de la tabla `tb_taller`
--
ALTER TABLE `tb_taller`
  ADD PRIMARY KEY (`idTaller`),
  ADD KEY `fk_taller_profesor` (`profesorID`);

--
-- Indices de la tabla `tb_tarifa`
--
ALTER TABLE `tb_tarifa`
  ADD PRIMARY KEY (`idTarifa`),
  ADD KEY `fk_tarifa_bloque` (`bloqueID`);

--
-- Indices de la tabla `tb_usuario`
--
ALTER TABLE `tb_usuario`
  ADD PRIMARY KEY (`idUsuario`),
  ADD UNIQUE KEY `dni` (`dni`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `fk_usuario_rol` (`rolID`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tb_apoderado`
--
ALTER TABLE `tb_apoderado`
  MODIFY `idApoderado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tb_bloque_horario`
--
ALTER TABLE `tb_bloque_horario`
  MODIFY `idBloque` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `tb_certificado`
--
ALTER TABLE `tb_certificado`
  MODIFY `idCertificado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tb_dias_bloque`
--
ALTER TABLE `tb_dias_bloque`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT de la tabla `tb_estudiante`
--
ALTER TABLE `tb_estudiante`
  MODIFY `idEstudiante` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tb_inscripcion`
--
ALTER TABLE `tb_inscripcion`
  MODIFY `idInscripcion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tb_pago`
--
ALTER TABLE `tb_pago`
  MODIFY `idPago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `tb_profesor`
--
ALTER TABLE `tb_profesor`
  MODIFY `idProfesor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tb_recibo_pago`
--
ALTER TABLE `tb_recibo_pago`
  MODIFY `idRecibo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `tb_rol`
--
ALTER TABLE `tb_rol`
  MODIFY `idRol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tb_taller`
--
ALTER TABLE `tb_taller`
  MODIFY `idTaller` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `tb_tarifa`
--
ALTER TABLE `tb_tarifa`
  MODIFY `idTarifa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tb_usuario`
--
ALTER TABLE `tb_usuario`
  MODIFY `idUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `tb_bloque_horario`
--
ALTER TABLE `tb_bloque_horario`
  ADD CONSTRAINT `tb_bloque_horario_ibfk_1` FOREIGN KEY (`tallerID`) REFERENCES `tb_taller` (`idTaller`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tb_certificado`
--
ALTER TABLE `tb_certificado`
  ADD CONSTRAINT `tb_certificado_ibfk_1` FOREIGN KEY (`inscripcionID`) REFERENCES `tb_inscripcion` (`idInscripcion`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `tb_dias_bloque`
--
ALTER TABLE `tb_dias_bloque`
  ADD CONSTRAINT `tb_dias_bloque_ibfk_1` FOREIGN KEY (`bloqueID`) REFERENCES `tb_bloque_horario` (`idBloque`);

--
-- Filtros para la tabla `tb_estudiante`
--
ALTER TABLE `tb_estudiante`
  ADD CONSTRAINT `fk_estu_apoderado` FOREIGN KEY (`apoderadoID`) REFERENCES `tb_apoderado` (`idApoderado`);

--
-- Filtros para la tabla `tb_inscripcion`
--
ALTER TABLE `tb_inscripcion`
  ADD CONSTRAINT `fk_inscripcion_bloque` FOREIGN KEY (`bloqueID`) REFERENCES `tb_bloque_horario` (`idBloque`) ON DELETE CASCADE,
  ADD CONSTRAINT `tb_inscripcion_ibfk_1` FOREIGN KEY (`estudianteID`) REFERENCES `tb_estudiante` (`idEstudiante`),
  ADD CONSTRAINT `tb_inscripcion_ibfk_3` FOREIGN KEY (`usuarioID`) REFERENCES `tb_usuario` (`idUsuario`);

--
-- Filtros para la tabla `tb_pago`
--
ALTER TABLE `tb_pago`
  ADD CONSTRAINT `fk_pago_usuario` FOREIGN KEY (`usuarioID`) REFERENCES `tb_usuario` (`idUsuario`),
  ADD CONSTRAINT `tb_pago_ibfk_1` FOREIGN KEY (`inscripcionID`) REFERENCES `tb_inscripcion` (`idInscripcion`);

--
-- Filtros para la tabla `tb_taller`
--
ALTER TABLE `tb_taller`
  ADD CONSTRAINT `fk_taller_profesor` FOREIGN KEY (`profesorID`) REFERENCES `tb_profesor` (`idProfesor`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `tb_tarifa`
--
ALTER TABLE `tb_tarifa`
  ADD CONSTRAINT `fk_tarifa_bloque` FOREIGN KEY (`bloqueID`) REFERENCES `tb_bloque_horario` (`idBloque`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tb_usuario`
--
ALTER TABLE `tb_usuario`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`rolID`) REFERENCES `tb_rol` (`idRol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
