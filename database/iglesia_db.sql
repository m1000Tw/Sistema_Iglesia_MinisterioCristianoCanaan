-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-12-2026 a las 22:23:45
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
-- Base de datos: `iglesia_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignaciones_equipos`
--

CREATE TABLE `asignaciones_equipos` (
  `id_asignacion` int(11) NOT NULL,
  `id_equipo` int(11) NOT NULL,
  `id_miembro` int(11) DEFAULT NULL,
  `id_ministerio` int(11) DEFAULT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `fecha_asignacion` date NOT NULL,
  `fecha_prevista` date DEFAULT NULL,
  `fecha_devolucion` date DEFAULT NULL,
  `fecha_retorno` date DEFAULT NULL,
  `estado` varchar(30) NOT NULL DEFAULT 'Asignado',
  `observaciones` varchar(255) DEFAULT NULL,
  `responsable_entrega` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `asignaciones_equipos`
--

INSERT INTO `asignaciones_equipos` (`id_asignacion`, `id_equipo`, `id_miembro`, `id_ministerio`, `cantidad`, `fecha_asignacion`, `fecha_prevista`, `fecha_devolucion`, `fecha_retorno`, `estado`, `observaciones`, `responsable_entrega`) VALUES
(1, 1, 1, NULL, 2, '2026-10-16', '2026-10-19', '2026-11-07', '2026-11-07', 'Devuelto', 'Se entregan 2 microfonos nuevos en caja a Rodolfo, se devuelven día lunes 19/10, número de serie: 123xxx, 1234xx', 'admin'),
(2, 1, 1, NULL, 2, '2026-10-16', '2026-10-19', '2026-11-07', '2026-11-07', 'Devuelto', '2 microfonos adicionales a Rodolfo', 'admin');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias`
--

CREATE TABLE `asistencias` (
  `id_asistencia` int(11) NOT NULL,
  `id_evento` int(11) NOT NULL,
  `asistio` tinyint(1) DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `registrada_en` datetime DEFAULT NULL,
  `id_miembro` int(11) NOT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` varchar(30) NOT NULL DEFAULT 'Presente',
  `observaciones` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `asistencias`
--

INSERT INTO `asistencias` (`id_asistencia`, `id_evento`, `asistio`, `observacion`, `registrada_en`, `id_miembro`, `fecha_registro`, `estado`, `observaciones`) VALUES
(1, 1, 1, NULL, '2026-10-25 12:32:54', 2, '2026-10-25 12:32:54', 'Presente', NULL),
(2, 1, 1, NULL, '2026-10-25 12:32:54', 1, '2026-10-25 12:32:54', 'Presente', NULL),
(3, 2, 1, NULL, '2026-11-10 17:49:09', 11, '2026-11-10 17:45:44', 'Presente', NULL),
(4, 2, 1, NULL, '2026-11-10 17:49:09', 6, '2026-11-10 17:45:56', 'Presente', NULL),
(5, 2, 1, NULL, '2026-11-10 17:49:09', 3, '2026-11-10 17:49:09', 'Presente', NULL),
(6, 2, 1, NULL, '2026-11-10 17:49:09', 4, '2026-11-10 17:49:09', 'Presente', NULL),
(7, 2, 1, NULL, '2026-11-10 17:49:09', 12, '2026-11-10 17:49:09', 'Presente', NULL),
(8, 2, 1, NULL, '2026-11-10 17:49:09', 5, '2026-11-10 17:49:09', 'Presente', NULL),
(9, 2, 1, NULL, '2026-11-10 17:49:09', 8, '2026-11-10 17:49:09', 'Presente', NULL),
(10, 2, 1, NULL, '2026-11-10 17:49:09', 10, '2026-11-10 17:49:09', 'Presente', NULL),
(11, 2, 1, NULL, '2026-11-10 17:49:09', 1, '2026-11-10 17:49:09', 'Presente', NULL),
(12, 2, 1, NULL, '2026-11-10 17:49:09', 9, '2026-11-10 17:49:09', 'Presente', NULL),
(13, 2, 1, NULL, '2026-11-10 17:49:09', 7, '2026-11-10 17:49:09', 'Presente', NULL),
(14, 3, 1, NULL, '2026-11-10 17:50:59', 3, '2026-11-10 17:50:59', 'Presente', NULL),
(15, 3, 1, NULL, '2026-11-10 17:50:59', 4, '2026-11-10 17:50:59', 'Presente', NULL),
(16, 3, 1, NULL, '2026-11-10 17:50:59', 11, '2026-11-10 17:50:59', 'Presente', NULL),
(17, 3, 1, NULL, '2026-11-10 17:50:59', 12, '2026-11-10 17:50:59', 'Presente', NULL),
(18, 3, 1, NULL, '2026-11-10 17:50:59', 5, '2026-11-10 17:50:59', 'Presente', NULL),
(19, 3, 1, NULL, '2026-11-10 17:50:59', 8, '2026-11-10 17:50:59', 'Presente', NULL),
(20, 3, 1, NULL, '2026-11-10 17:50:59', 6, '2026-11-10 17:50:59', 'Presente', NULL),
(21, 3, 1, NULL, '2026-11-10 17:50:59', 10, '2026-11-10 17:50:59', 'Presente', NULL),
(22, 3, 0, NULL, '2026-11-10 17:50:59', 1, '2026-11-10 17:50:59', 'Presente', NULL),
(23, 3, 0, NULL, '2026-11-10 17:50:59', 9, '2026-11-10 17:50:59', 'Presente', NULL),
(24, 3, 1, NULL, '2026-11-10 17:50:59', 7, '2026-11-10 17:50:59', 'Presente', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_visitantes`
--

CREATE TABLE `asistencias_visitantes` (
  `id_asistencia_visitante` int(11) NOT NULL,
  `id_evento` int(11) NOT NULL,
  `id_visitante` int(11) NOT NULL,
  `asistio` tinyint(1) NOT NULL DEFAULT 1,
  `observacion` varchar(255) DEFAULT NULL,
  `registrada_en` datetime NOT NULL DEFAULT current_timestamp()
) ;

--
-- Volcado de datos para la tabla `asistencias_visitantes`
--

INSERT INTO `asistencias_visitantes` (`id_asistencia_visitante`, `id_evento`, `id_visitante`, `asistio`, `observacion`, `registrada_en`) VALUES
(1, 3, 1, 1, NULL, '2026-11-10 19:25:38'),
(2, 3, 2, 1, NULL, '2026-11-10 19:25:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_equipos`
--

CREATE TABLE `categorias_equipos` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias_equipos`
--

INSERT INTO `categorias_equipos` (`id_categoria`, `nombre`, `descripcion`, `estado`) VALUES
(1, 'Sonido', NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos`
--

CREATE TABLE `equipos` (
  `id_equipo` int(11) NOT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `codigo_interno` varchar(50) DEFAULT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `marca` varchar(100) DEFAULT NULL,
  `modelo` varchar(100) DEFAULT NULL,
  `numero_serie` varchar(100) DEFAULT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `ubicacion` varchar(150) DEFAULT NULL,
  `estado` varchar(50) NOT NULL DEFAULT 'Disponible',
  `fecha_adquisicion` date DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `equipos`
--

INSERT INTO `equipos` (`id_equipo`, `id_categoria`, `codigo_interno`, `nombre`, `descripcion`, `marca`, `modelo`, `numero_serie`, `cantidad`, `ubicacion`, `estado`, `fecha_adquisicion`, `observaciones`, `fecha_registro`) VALUES
(1, 1, 'MIC-TEST-001', 'Micrófono inalámbrico', NULL, 'ESIT', 'ESIT-2026', '123456789', 5, 'Escenario', 'Disponible', '2026-10-16', NULL, '2026-10-16 17:11:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eventos`
--

CREATE TABLE `eventos` (
  `id_evento` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `tipo_evento` varchar(30) NOT NULL DEFAULT 'General',
  `coordinador` varchar(150) DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `imagen_evento` varchar(255) DEFAULT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time DEFAULT NULL,
  `hora_fin` time DEFAULT NULL,
  `lugar` varchar(150) DEFAULT NULL,
  `id_grupo` int(11) DEFAULT NULL,
  `estado` varchar(30) NOT NULL DEFAULT 'Programado',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `eventos`
--

INSERT INTO `eventos` (`id_evento`, `nombre`, `tipo_evento`, `coordinador`, `descripcion`, `imagen_evento`, `fecha`, `hora_inicio`, `hora_fin`, `lugar`, `id_grupo`, `estado`, `fecha_registro`) VALUES
(1, 'Retiro de Hombres', 'Reunión', 'Kelvin Rivas', 'Retiro de hombres, Rancho en la playa el Sunsal', 'uploads/eventos/evento_1f5a6f2b6c484a6bc0758b4fcf9cd9aff6df.jpg', '2026-10-24', '07:00:00', '19:50:00', 'Playa el Sunsal', NULL, 'Programado', '2026-10-25 17:49:59'),
(2, 'Curso de Excel y Admin Contable', 'Servicio', 'Kelvin Rivas', 'Mejora tus habilidades, impulsa tus proyectos y aporta con tus conocimientos.', 'uploads/eventos/evento_4f4e8ddc8e6d4908a7ec8a2d893f49e0aced.jpg', '2026-11-06', '08:30:00', '11:30:00', 'Red de Hombres Canaán', NULL, 'Realizado', '2026-11-10 22:48:11'),
(3, 'Curso de Ciberseguridad', 'Servicio', 'Kelvin Rivas', 'Protege tu información personal y familiar, evita fraudes y estafas en línea', 'uploads/eventos/evento_2bb6afc984737e2f11c0822d027f4f947d1d.jpg', '2026-11-08', '08:30:00', '11:30:00', 'Red de Hombres Canaán', NULL, 'Realizado', '2026-11-10 22:51:15'),
(4, 'Servicio de Acción de Gracias', 'Culto', 'Rafael Ernesto Martínez Flores', 'Culto congregacional de acción de gracias.', NULL, '2026-11-15', '09:00:00', '11:00:00', 'Templo principal', NULL, 'Programado', '2026-11-10 23:42:06'),
(5, 'Encuentro de Jóvenes', 'Juvenil', 'Valeria Sofía López Pérez', 'Reunión juvenil con dinámica, reflexión y música.', NULL, '2026-11-21', '16:00:00', '18:00:00', 'Salón de usos múltiples', NULL, 'Programado', '2026-11-10 23:42:06'),
(6, 'Jornada Comunitaria de Ayuda', 'Social', 'Samuel David Ramírez Aguilar', 'Entrega de apoyo y voluntariado social.', NULL, '2026-11-28', '08:00:00', '12:00:00', 'Comunidad cercana a la iglesia', NULL, 'Programado', '2026-11-10 23:42:06'),
(7, 'Celebración Familiar de Adviento', 'Familiar', 'Lucía Fernanda Martínez Flores', 'Actividad de convivencia y reflexión familiar.', NULL, '2026-12-06', '10:00:00', '12:00:00', 'Templo principal', NULL, 'Programado', '2026-11-10 23:42:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `familias`
--

CREATE TABLE `familias` (
  `id_familia` int(11) NOT NULL,
  `nombre_familia` varchar(100) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `familias`
--

INSERT INTO `familias` (`id_familia`, `nombre_familia`, `direccion`, `telefono`, `estado`, `fecha_registro`) VALUES
(1, 'Familia Urquilla', 'Soyapango', '72781203', 1, '2026-10-25 17:50:34'),
(2, 'Familia Hernández Ruiz', NULL, NULL, 1, '2026-11-10 23:42:05'),
(3, 'Familia Martínez Flores', NULL, NULL, 1, '2026-11-10 23:42:06'),
(4, 'Familia López Pérez', NULL, NULL, 1, '2026-11-10 23:42:06'),
(5, 'Familia Ramírez Aguilar', NULL, NULL, 1, '2026-11-10 23:42:06'),
(6, 'Familia González Mejía', NULL, NULL, 1, '2026-11-10 23:42:06'),
(7, 'Familia Rodríguez Castro', NULL, NULL, 1, '2026-11-10 23:42:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupos_pequenos`
--

CREATE TABLE `grupos_pequenos` (
  `id_grupo` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `lider` varchar(120) DEFAULT NULL,
  `dia_reunion` varchar(30) DEFAULT NULL,
  `hora_reunion` time DEFAULT NULL,
  `lugar` varchar(150) DEFAULT NULL,
  `estado` enum('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `grupos_pequenos`
--

INSERT INTO `grupos_pequenos` (`id_grupo`, `nombre`, `descripcion`, `lider`, `dia_reunion`, `hora_reunion`, `lugar`, `estado`, `creado_en`) VALUES
(1, 'Coordinadores Evento Retiro de Hombres', 'Kelvin coordinará el evento, asistencia y desarrollo del retiro de hombres', 'Kelvin Rivas', 'Domingo', '07:00:00', 'Playa el Sunsal', 'Activo', '2026-10-25 11:56:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupo_miembro`
--

CREATE TABLE `grupo_miembro` (
  `id_grupo` int(11) NOT NULL,
  `id_miembro` int(11) NOT NULL,
  `fecha_asignacion` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `grupo_miembro`
--

INSERT INTO `grupo_miembro` (`id_grupo`, `id_miembro`, `fecha_asignacion`) VALUES
(1, 2, '2026-10-25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimientos`
--

CREATE TABLE `mantenimientos` (
  `id_mantenimiento` int(11) NOT NULL,
  `id_equipo` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `tipo` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_mantenimiento` date NOT NULL,
  `fecha_finalizacion` date DEFAULT NULL,
  `responsable` varchar(150) DEFAULT NULL,
  `costo` decimal(10,2) DEFAULT 0.00,
  `estado` varchar(30) DEFAULT 'Realizado',
  `proximo_mantenimiento` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mantenimientos`
--

INSERT INTO `mantenimientos` (`id_mantenimiento`, `id_equipo`, `cantidad`, `tipo`, `descripcion`, `fecha_mantenimiento`, `fecha_finalizacion`, `responsable`, `costo`, `estado`, `proximo_mantenimiento`) VALUES
(1, 1, 1, 'Correctivo', 'Mantenimiento, cambio de baterias y limpieza general', '2026-10-16', '2026-11-07', 'Multi Soluciones Diversas', 10.00, 'Realizado', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `miembros`
--

CREATE TABLE `miembros` (
  `id_miembro` int(11) NOT NULL,
  `id_familia` int(11) DEFAULT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `sexo` varchar(20) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `estado` varchar(30) NOT NULL DEFAULT 'Activo',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `miembros`
--

INSERT INTO `miembros` (`id_miembro`, `id_familia`, `nombres`, `apellidos`, `fecha_nacimiento`, `sexo`, `telefono`, `correo`, `direccion`, `fecha_ingreso`, `estado`, `fecha_registro`) VALUES
(1, NULL, 'Rodolfo Ignacio', 'Mojica Urquilla', '2002-07-27', 'Masculino', '72781203', 'seu.messages@gmail.com', NULL, '2026-10-23', 'Activo', '2026-10-16 17:13:20'),
(2, 1, 'Ignacio', 'Mojica', '2002-07-27', 'Masculino', '72781203', 'mu21006@ues.edu.sv', 'Soyapango', '2026-10-25', 'Inactivo', '2026-10-25 17:51:10'),
(3, 2, 'Ana Patricia', 'Hernández Ruiz', '1989-04-18', 'Femenino', NULL, NULL, NULL, '2023-04-08', 'Activo', '2026-11-10 23:42:06'),
(4, 2, 'Carlos Daniel', 'Hernández Ruiz', '1992-09-22', 'Masculino', NULL, NULL, NULL, '2024-02-11', 'Activo', '2026-11-10 23:42:06'),
(5, 3, 'Lucía Fernanda', 'Martínez Flores', '1984-02-07', 'Femenino', NULL, NULL, NULL, '2022-07-17', 'Activo', '2026-11-10 23:42:06'),
(6, 3, 'Rafael Ernesto', 'Martínez Flores', '1982-12-11', 'Masculino', NULL, NULL, NULL, '2022-07-17', 'Activo', '2026-11-10 23:42:06'),
(7, 4, 'Valeria Sofía', 'López Pérez', '1998-08-09', 'Femenino', NULL, NULL, NULL, '2024-08-04', 'Activo', '2026-11-10 23:42:06'),
(8, 4, 'Mateo Alejandro', 'López Pérez', '2000-03-25', 'Masculino', NULL, NULL, NULL, '2024-08-04', 'Activo', '2026-11-10 23:42:06'),
(9, 5, 'Samuel David', 'Ramírez Aguilar', '1977-06-19', 'Masculino', NULL, NULL, NULL, '2021-03-14', 'Activo', '2026-11-10 23:42:06'),
(10, 5, 'Rebeca Isabel', 'Ramírez Aguilar', '1981-10-05', 'Femenino', NULL, NULL, NULL, '2021-03-14', 'Activo', '2026-11-10 23:42:06'),
(11, 6, 'Diego Andrés', 'González Mejía', '1993-01-29', 'Masculino', NULL, NULL, NULL, '2025-01-12', 'Activo', '2026-11-10 23:42:06'),
(12, 7, 'Gabriela Elena', 'Rodríguez Castro', '1996-11-03', 'Femenino', NULL, NULL, NULL, '2025-09-07', 'Activo', '2026-11-10 23:42:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `miembro_ministerio`
--

CREATE TABLE `miembro_ministerio` (
  `id_miembro_ministerio` int(11) NOT NULL,
  `id_miembro` int(11) NOT NULL,
  `id_ministerio` int(11) NOT NULL,
  `cargo` varchar(100) DEFAULT NULL,
  `fecha_asignacion` date DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `miembro_ministerio`
--

INSERT INTO `miembro_ministerio` (`id_miembro_ministerio`, `id_miembro`, `id_ministerio`, `cargo`, `fecha_asignacion`, `estado`) VALUES
(1, 3, 2, NULL, NULL, 1),
(2, 4, 5, NULL, NULL, 1),
(3, 5, 4, NULL, NULL, 1),
(4, 6, 2, NULL, NULL, 1),
(5, 7, 3, NULL, NULL, 1),
(6, 8, 3, NULL, NULL, 1),
(7, 9, 6, NULL, NULL, 1),
(8, 10, 4, NULL, NULL, 1),
(9, 11, 5, NULL, NULL, 1),
(10, 12, 7, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ministerios`
--

CREATE TABLE `ministerios` (
  `id_ministerio` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `responsable` varchar(150) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ministerios`
--

INSERT INTO `ministerios` (`id_ministerio`, `nombre`, `descripcion`, `responsable`, `estado`, `fecha_registro`) VALUES
(1, 'Ministerio de Informática', 'Encargado de Informática General', 'Rodolfo Urquilla', 1, '2026-10-25 17:51:37'),
(2, 'Alabanza y Adoración', 'Grupo de música, canto y adoración', NULL, 1, '2026-11-10 23:42:06'),
(3, 'Jóvenes', 'Formación y acompañamiento de jóvenes', NULL, 1, '2026-11-10 23:42:06'),
(4, 'Intercesión', 'Oración e intercesión', NULL, 1, '2026-11-10 23:42:06'),
(5, 'Evangelismo', 'Actividades de evangelismo y visita', NULL, 1, '2026-11-10 23:42:06'),
(6, 'Acción Social', 'Servicio a familias y comunidad', NULL, 1, '2026-11-10 23:42:06'),
(7, 'Ministerio Infantil', 'Atención y enseñanza a niños', NULL, 1, '2026-11-10 23:42:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id_notificacion` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_evento` int(11) NOT NULL,
  `tipo` varchar(30) NOT NULL,
  `titulo` varchar(180) NOT NULL,
  `detalle` varchar(255) DEFAULT NULL,
  `leida` tinyint(1) NOT NULL DEFAULT 0,
  `creada_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `notificaciones`
--

INSERT INTO `notificaciones` (`id_notificacion`, `id_usuario`, `id_evento`, `tipo`, `titulo`, `detalle`, `leida`, `creada_en`) VALUES
(1, 1, 1, 'nuevo', 'Nuevo evento: Retiro de Hombres', 'Fecha: 2026-10-24 · Playa el Sunsal', 1, '2026-10-25 11:49:59'),
(2, 1, 1, 'actualizado', 'Evento actualizado: Retiro de Hombres', 'Fecha: 2026-10-24 · Playa el Sunsal', 1, '2026-10-25 12:13:57'),
(3, 2, 1, 'actualizado', 'Evento actualizado: Retiro de Hombres', 'Fecha: 2026-10-24 · Playa el Sunsal', 0, '2026-10-25 12:13:57'),
(4, 3, 1, 'actualizado', 'Evento actualizado: Retiro de Hombres', 'Fecha: 2026-10-24 · Playa el Sunsal', 0, '2026-10-25 12:13:57'),
(5, 1, 2, 'nuevo', 'Nuevo evento: Curso de Excel y Admin Contable', 'Fecha: 2026-11-06 · Red de Hombres Canaán', 0, '2026-11-10 16:48:11'),
(6, 2, 2, 'nuevo', 'Nuevo evento: Curso de Excel y Admin Contable', 'Fecha: 2026-11-06 · Red de Hombres Canaán', 0, '2026-11-10 16:48:11'),
(7, 3, 2, 'nuevo', 'Nuevo evento: Curso de Excel y Admin Contable', 'Fecha: 2026-11-06 · Red de Hombres Canaán', 0, '2026-11-10 16:48:11'),
(8, 1, 3, 'nuevo', 'Nuevo evento: Curso de Ciberseguridad', 'Fecha: 2026-11-08 · Red de Hombres Canaán', 0, '2026-11-10 16:51:15'),
(9, 2, 3, 'nuevo', 'Nuevo evento: Curso de Ciberseguridad', 'Fecha: 2026-11-08 · Red de Hombres Canaán', 0, '2026-11-10 16:51:15'),
(10, 3, 3, 'nuevo', 'Nuevo evento: Curso de Ciberseguridad', 'Fecha: 2026-11-08 · Red de Hombres Canaán', 0, '2026-11-10 16:51:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes_crecimiento`
--

CREATE TABLE `reportes_crecimiento` (
  `id_reporte` int(11) NOT NULL,
  `id_grupo` int(11) NOT NULL,
  `periodo` char(7) NOT NULL,
  `datos` longtext NOT NULL,
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `actualizado_por` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `id_miembro` int(11) DEFAULT NULL,
  `nombre_usuario` varchar(80) NOT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(50) NOT NULL DEFAULT 'USUARIO',
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `ultimo_acceso` datetime DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_miembro`, `nombre_usuario`, `correo`, `password`, `rol`, `estado`, `ultimo_acceso`, `fecha_creacion`) VALUES
(1, NULL, 'admin', NULL, '$2y$10$h7v35gKjb5rEotlNORbLje8iSE9DVWO8kPt13hBLQnA0.65i9oxG6', 'ADMIN', 1, '2026-11-29 19:40:09', '2026-10-11 19:02:02'),
(2, NULL, 'Lector', NULL, '$2y$10$wWMBQ4BuY3BwiYIxsMFKpOw4a1zpH23hos8/.8tnjhi1PshK0omRe', 'LECTOR', 1, '2026-10-25 12:01:06', '2026-10-25 18:00:52'),
(3, NULL, 'Gestor', NULL, '$2y$10$clmaimPwgA3siCt8ZR4eI.WH3wPSBzeiiqNIzHw3e86m8i6BhME5y', 'GESTOR', 1, '2026-10-25 12:03:33', '2026-10-25 18:03:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `visitantes`
--

CREATE TABLE `visitantes` (
  `id_visitante` int(11) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `edad` tinyint(3) UNSIGNED DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `visitantes`
--

INSERT INTO `visitantes` (`id_visitante`, `nombres`, `apellidos`, `edad`, `telefono`, `observacion`, `fecha_registro`) VALUES
(1, 'Luis Eduardo', 'Vasquez Gonzales', 35, NULL, NULL, '2026-11-10 19:25:38'),
(2, 'Francisco Eduardo', 'Gonazales Mejivar', 27, NULL, NULL, '2026-11-10 19:25:38');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asignaciones_equipos`
--
ALTER TABLE `asignaciones_equipos`
  ADD PRIMARY KEY (`id_asignacion`),
  ADD KEY `fk_asignacion_equipo` (`id_equipo`),
  ADD KEY `fk_asignacion_miembro` (`id_miembro`),
  ADD KEY `fk_asignacion_ministerio` (`id_ministerio`);

--
-- Indices de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD PRIMARY KEY (`id_asistencia`),
  ADD UNIQUE KEY `uq_asistencia_evento_miembro` (`id_evento`,`id_miembro`),
  ADD KEY `fk_asistencia_miembro` (`id_miembro`);

--
-- Indices de la tabla `asistencias_visitantes`
--
ALTER TABLE `asistencias_visitantes`
  ADD PRIMARY KEY (`id_asistencia_visitante`),
  ADD UNIQUE KEY `uq_visitante_evento` (`id_evento`,`id_visitante`),
  ADD KEY `idx_av_visitante` (`id_visitante`);

--
-- Indices de la tabla `categorias_equipos`
--
ALTER TABLE `categorias_equipos`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD PRIMARY KEY (`id_equipo`),
  ADD UNIQUE KEY `codigo_interno` (`codigo_interno`),
  ADD KEY `fk_equipo_categoria` (`id_categoria`);

--
-- Indices de la tabla `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id_evento`);

--
-- Indices de la tabla `familias`
--
ALTER TABLE `familias`
  ADD PRIMARY KEY (`id_familia`);

--
-- Indices de la tabla `grupos_pequenos`
--
ALTER TABLE `grupos_pequenos`
  ADD PRIMARY KEY (`id_grupo`);

--
-- Indices de la tabla `grupo_miembro`
--
ALTER TABLE `grupo_miembro`
  ADD PRIMARY KEY (`id_grupo`,`id_miembro`),
  ADD KEY `fk_gm_miembro` (`id_miembro`);

--
-- Indices de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD PRIMARY KEY (`id_mantenimiento`),
  ADD KEY `fk_mantenimiento_equipo` (`id_equipo`);

--
-- Indices de la tabla `miembros`
--
ALTER TABLE `miembros`
  ADD PRIMARY KEY (`id_miembro`),
  ADD KEY `fk_miembro_familia` (`id_familia`);

--
-- Indices de la tabla `miembro_ministerio`
--
ALTER TABLE `miembro_ministerio`
  ADD PRIMARY KEY (`id_miembro_ministerio`),
  ADD KEY `fk_mm_miembro` (`id_miembro`),
  ADD KEY `fk_mm_ministerio` (`id_ministerio`);

--
-- Indices de la tabla `ministerios`
--
ALTER TABLE `ministerios`
  ADD PRIMARY KEY (`id_ministerio`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id_notificacion`),
  ADD UNIQUE KEY `uq_destinatario_evento_tipo` (`id_usuario`,`id_evento`,`tipo`),
  ADD KEY `idx_usuario_pendiente` (`id_usuario`,`leida`),
  ADD KEY `fk_notificacion_evento` (`id_evento`);

--
-- Indices de la tabla `reportes_crecimiento`
--
ALTER TABLE `reportes_crecimiento`
  ADD PRIMARY KEY (`id_reporte`),
  ADD UNIQUE KEY `uq_crecimiento_grupo_periodo` (`id_grupo`,`periodo`),
  ADD KEY `idx_crecimiento_periodo` (`periodo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `fk_usuario_miembro` (`id_miembro`);

--
-- Indices de la tabla `visitantes`
--
ALTER TABLE `visitantes`
  ADD PRIMARY KEY (`id_visitante`),
  ADD KEY `idx_visitantes_nombre` (`apellidos`,`nombres`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignaciones_equipos`
--
ALTER TABLE `asignaciones_equipos`
  MODIFY `id_asignacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  MODIFY `id_asistencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `asistencias_visitantes`
--
ALTER TABLE `asistencias_visitantes`
  MODIFY `id_asistencia_visitante` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `categorias_equipos`
--
ALTER TABLE `categorias_equipos`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `equipos`
--
ALTER TABLE `equipos`
  MODIFY `id_equipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id_evento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `familias`
--
ALTER TABLE `familias`
  MODIFY `id_familia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `grupos_pequenos`
--
ALTER TABLE `grupos_pequenos`
  MODIFY `id_grupo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  MODIFY `id_mantenimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `miembros`
--
ALTER TABLE `miembros`
  MODIFY `id_miembro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `miembro_ministerio`
--
ALTER TABLE `miembro_ministerio`
  MODIFY `id_miembro_ministerio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `ministerios`
--
ALTER TABLE `ministerios`
  MODIFY `id_ministerio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id_notificacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `reportes_crecimiento`
--
ALTER TABLE `reportes_crecimiento`
  MODIFY `id_reporte` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `visitantes`
--
ALTER TABLE `visitantes`
  MODIFY `id_visitante` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asignaciones_equipos`
--
ALTER TABLE `asignaciones_equipos`
  ADD CONSTRAINT `fk_asignacion_equipo` FOREIGN KEY (`id_equipo`) REFERENCES `equipos` (`id_equipo`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asignacion_miembro` FOREIGN KEY (`id_miembro`) REFERENCES `miembros` (`id_miembro`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asignacion_ministerio` FOREIGN KEY (`id_ministerio`) REFERENCES `ministerios` (`id_ministerio`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD CONSTRAINT `fk_asistencia_evento` FOREIGN KEY (`id_evento`) REFERENCES `eventos` (`id_evento`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asistencia_miembro` FOREIGN KEY (`id_miembro`) REFERENCES `miembros` (`id_miembro`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `asistencias_visitantes`
--
ALTER TABLE `asistencias_visitantes`
  ADD CONSTRAINT `fk_av_evento` FOREIGN KEY (`id_evento`) REFERENCES `eventos` (`id_evento`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_av_visitante` FOREIGN KEY (`id_visitante`) REFERENCES `visitantes` (`id_visitante`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD CONSTRAINT `fk_equipo_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_equipos` (`id_categoria`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `grupo_miembro`
--
ALTER TABLE `grupo_miembro`
  ADD CONSTRAINT `fk_gm_grupo` FOREIGN KEY (`id_grupo`) REFERENCES `grupos_pequenos` (`id_grupo`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_gm_miembro` FOREIGN KEY (`id_miembro`) REFERENCES `miembros` (`id_miembro`) ON DELETE CASCADE;

--
-- Filtros para la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD CONSTRAINT `fk_mantenimiento_equipo` FOREIGN KEY (`id_equipo`) REFERENCES `equipos` (`id_equipo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `miembros`
--
ALTER TABLE `miembros`
  ADD CONSTRAINT `fk_miembro_familia` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id_familia`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `miembro_ministerio`
--
ALTER TABLE `miembro_ministerio`
  ADD CONSTRAINT `fk_mm_miembro` FOREIGN KEY (`id_miembro`) REFERENCES `miembros` (`id_miembro`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mm_ministerio` FOREIGN KEY (`id_ministerio`) REFERENCES `ministerios` (`id_ministerio`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `fk_notificacion_evento` FOREIGN KEY (`id_evento`) REFERENCES `eventos` (`id_evento`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_notificacion_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuario_miembro` FOREIGN KEY (`id_miembro`) REFERENCES `miembros` (`id_miembro`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
