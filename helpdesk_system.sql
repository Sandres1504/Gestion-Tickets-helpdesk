-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-03-2026 a las 16:37:20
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
-- Base de datos: `helpdesk_system`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int(11) NOT NULL,
  `ticket_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `mensaje` text DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comentarios`
--

INSERT INTO `comentarios` (`id`, `ticket_id`, `usuario_id`, `mensaje`, `fecha`) VALUES
(1, 1, 1, 'Hola Juan, ya estoy revisando el driver de la impresora. Voy para allá en 10 min.', '2026-03-25 22:41:23'),
(2, 1, 2, 'Perfecto, gracias. Estaré en mi puesto.', '2026-03-25 22:41:23'),
(3, 4, 1, 'Software instalado exitosamente. Por favor confirmar si abre correctamente.', '2026-03-25 22:41:23'),
(4, 4, 3, 'Todo listo, muchas gracias por la rapidez.', '2026-03-25 22:41:23'),
(5, 5, 1, 'Yo menos', '2026-03-25 22:43:40'),
(6, 5, 1, 'Entonces quien si??', '2026-03-25 22:43:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tickets`
--

CREATE TABLE `tickets` (
  `id` int(11) NOT NULL,
  `titulo` varchar(150) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `prioridad` enum('Baja','Media','Alta') DEFAULT 'Media',
  `estado` enum('Abierto','En Proceso','Resuelto','Cerrado') DEFAULT 'Abierto',
  `usuario_id` int(11) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tickets`
--

INSERT INTO `tickets` (`id`, `titulo`, `descripcion`, `prioridad`, `estado`, `usuario_id`, `fecha_creacion`) VALUES
(1, 'Error en impresora piso 2', 'La impresora HP no reconoce los cartuchos nuevos y sale error 50.4.', 'Alta', 'En Proceso', 2, '2026-03-25 22:41:22'),
(2, 'Solicitud de nuevo monitor', 'Necesito un segundo monitor para diseño gráfico, mi laptop es muy pequeña.', 'Baja', 'Abierto', 3, '2026-03-25 22:41:22'),
(3, 'Acceso a VPN bloqueado', 'Mi usuario no puede conectar a la VPN desde ayer, dice credenciales inválidas.', 'Alta', 'Abierto', 2, '2026-03-25 22:41:22'),
(4, 'Instalación de software', 'Requiero la instalación de Adobe Suite para el proyecto de marketing.', 'Media', 'Resuelto', 3, '2026-03-25 22:41:22'),
(5, 'Hola', 'No se', 'Media', 'Abierto', 1, '2026-03-25 22:43:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `rol_id` int(11) DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol_id`) VALUES
(1, 'Santiago Perez', 'prueba@gmail.com', '$2y$10$1nq4mZ7.tak3rpEOp.F2v.cOQuV.z6Ajek4QO3AW2rkgC7hgvLmpq', 2),
(2, 'Administrador Global', 'admin@sistema.com', '$2y$10$8WvYp2.pD8f4JzP.n5XvO.qP6L5W.zK7G9J5Q4R3T2S1uV0wXyZa.', 1),
(3, 'Juan Pérez', 'juan@correo.com', '$2y$10$vI8qO.n5XvO.qP6L5W.zK7G9J5Q4R3T2S1uV0wXyZa.P8f4Jz', 2),
(4, 'María García', 'maria@correo.com', '$2y$10$vI8qO.n5XvO.qP6L5W.zK7G9J5Q4R3T2S1uV0wXyZa.P8f4Jz', 2),
(5, 'Admin Sistemas', 'admin@correo.com', '$2y$10$nTW0OYFzk9mVlhxe9qZ8rO.WCF6kUTvxdo.wwA0zzaBZfskkuag66', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_id` (`ticket_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`),
  ADD CONSTRAINT `comentarios_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
