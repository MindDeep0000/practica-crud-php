-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307
-- Tiempo de generación: 13-04-2026 a las 04:44:40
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
-- Base de datos: `practica_web_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos_laboratorio`
--

CREATE TABLE `equipos_laboratorio` (
  `id` int(11) NOT NULL,
  `numero_serie` varchar(50) NOT NULL,
  `nombre_equipo` varchar(100) NOT NULL,
  `tipo` enum('Computadora','Proyector','Servidor','Redes') NOT NULL,
  `fecha_adquisicion` date NOT NULL,
  `estado_operativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `equipos_laboratorio`
--

INSERT INTO `equipos_laboratorio` (`id`, `numero_serie`, `nombre_equipo`, `tipo`, `fecha_adquisicion`, `estado_operativo`) VALUES
(2, 'SN-PC-002', 'Lenovo', 'Computadora', '2021-05-20', 1),
(3, 'SN-PC-003', 'Lenovo ThinkCentre M90q', 'Computadora', '2020-11-10', 0),
(4, 'SN-PC-004', 'Apple Mac Mini M2', 'Computadora', '2023-01-08', 1),
(5, 'SN-PC-005', 'Acer Veriton X4690G', 'Computadora', '2022-07-14', 1),
(6, 'SN-PY-001', 'Epson PowerLite 2247U', 'Proyector', '2020-08-25', 1),
(7, 'SN-PY-002', 'BenQ MH760', 'Proyector', '2019-04-18', 0),
(8, 'SN-PY-003', 'Optoma UHD35', 'Proyector', '2022-02-03', 1),
(9, 'SN-SV-001', 'Dell PowerEdge R750', 'Servidor', '2021-09-30', 1),
(10, 'SN-SV-002', 'HPE ProLiant DL380 Gen10', 'Servidor', '2020-12-01', 1),
(11, 'SN-SV-003', 'IBM Power9 S914', 'Servidor', '2019-06-22', 0),
(12, 'SN-RD-001', 'Cisco Catalyst 2960-X', 'Redes', '2020-03-11', 1),
(13, 'SN-RD-002', 'TP-Link TL-SG3428X', 'Redes', '2022-10-05', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eventos_academicos`
--

CREATE TABLE `eventos_academicos` (
  `id` int(11) NOT NULL,
  `titulo_evento` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_evento` datetime NOT NULL,
  `modalidad` enum('Presencial','Virtual','Híbrido') NOT NULL,
  `cupo_maximo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `eventos_academicos`
--

INSERT INTO `eventos_academicos` (`id`, `titulo_evento`, `descripcion`, `fecha_evento`, `modalidad`, `cupo_maximo`) VALUES
(1, 'Inteligencia Artificial', 'Taller práctico', '2025-02-10 09:00:00', 'Virtual', 12),
(2, 'Seguridad Informática Avanzada', 'Seminario sobre ciberseguridad, hacking ético y protección de datos.', '2025-02-18 10:00:00', 'Virtual', 50),
(3, 'Desarrollo Web con React', 'Curso intensivo de desarrollo frontend con React y TypeScript.', '2025-03-05 08:30:00', 'Híbrido', 25),
(4, 'Bases de Datos NoSQL', 'Introducción a MongoDB, Redis y casos de uso en producción.', '2025-03-12 14:00:00', 'Presencial', 20),
(5, 'Redes y Protocolos TCP/IP', 'Fundamentos de redes, modelo OSI y configuración de protocolos.', '2025-03-20 09:00:00', 'Presencial', 35),
(6, 'Computación en la Nube con AWS', 'Despliegue y gestión de servicios en Amazon Web Services.', '2025-04-02 10:00:00', 'Virtual', 60),
(7, 'Programación Orientada a Objetos en Java', 'Patrones de diseño y buenas prácticas en Java moderno.', '2025-04-10 08:00:00', 'Híbrido', 40),
(8, 'Ciencia de Datos con Python', 'Análisis y visualización de datos usando Pandas y Matplotlib.', '2025-04-22 09:30:00', 'Virtual', 45),
(9, 'Administración de Servidores Linux', 'Gestión de usuarios, servicios y seguridad en entornos Linux.', '2025-05-06 07:00:00', 'Presencial', 18),
(10, 'Arquitectura de Microservicios', 'Diseño e implementación de sistemas distribuidos con Docker y Kubernetes.', '2025-05-15 11:00:00', 'Híbrido', 30),
(11, 'Internet de las Cosas (IoT)', 'Proyectos prácticos con Arduino, Raspberry Pi y sensores.', '2025-05-28 08:00:00', 'Presencial', 22),
(12, 'Metodologías Ágiles: Scrum y Kanban', 'Gestión de proyectos de software con marcos ágiles.', '2025-06-04 10:00:00', 'Virtual', 70),
(13, 'Visión por Computadora con OpenCV', 'Procesamiento de imágenes y detección de objetos en tiempo real.', '2025-06-18 09:00:00', 'Híbrido', 20),
(14, 'Desarrollo de Aplicaciones Móviles', 'Creación de apps multiplataforma con Flutter y Dart.', '2025-07-03 08:30:00', 'Virtual', 55),
(17, ' seguridad de bases de datos', ' Administracion de servidores con bases de datos utilizando algoritmos de seguridad', '2026-01-31 16:16:00', 'Virtual', 40);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `equipos_laboratorio`
--
ALTER TABLE `equipos_laboratorio`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_serie` (`numero_serie`);

--
-- Indices de la tabla `eventos_academicos`
--
ALTER TABLE `eventos_academicos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `equipos_laboratorio`
--
ALTER TABLE `equipos_laboratorio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `eventos_academicos`
--
ALTER TABLE `eventos_academicos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
