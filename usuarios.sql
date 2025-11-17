-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-11-2025 a las 04:09:20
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
-- Base de datos: `login_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `password`, `fecha_registro`) VALUES
(7, 'Jhoan Socasi Saquinga', 'jhoan@gmail.com', '$2y$10$80nN0NxXE2iOkpLc6DL3B.sTUZqciVpMVLoLXGy9e7deHI/BL7N66', '2025-11-17 00:26:04'),
(8, 'Lady Socasi Saquinga', 'ladysocasi1@gmail.com', '$2y$10$SfTnwKji2OkXVwi6ctv0IuOAKGdQlbFB6d1xHW3zLoC73/6Cm7ztq', '2025-11-17 01:21:29'),
(9, 'Carmen Saquinga', 'carmen@gmail.com', '$2y$10$mHjd4MP9X5S9LRbvv/HXh.yLZ6yhYDlw0ZbML6EimXDZgOHFP4E36', '2025-11-17 02:09:17'),
(10, 'Jesus Socasi', 'jesus@gmail.com', '$2y$10$uxLImyiWwlJLQiYrTUXvN.N.ULZAwSHT/.7Ds0alk1WtfzEnJ4v/y', '2025-11-17 02:09:41'),
(11, 'Erick Socasi', 'erick@gmail.com', '$2y$10$Po5TQ6yiBRtyumGSdSyPm.iYnlsCBnXuHUCKUFI1ZungB9suPTw6O', '2025-11-17 02:10:06');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
