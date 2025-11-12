-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-07-2025 a las 03:10:01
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
-- Base de datos: `restaurant`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dishes`
--

CREATE TABLE `dishes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `descuento` int(11) DEFAULT NULL,
  `imagen` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `dishes`
--

INSERT INTO `dishes` (`id`, `nombre`, `descripcion`, `precio`, `descuento`, `imagen`) VALUES
(1, 'Arroz con Pollo', 'Arroz cocido con trozos de pollo, cilantro, ají amarillo, cerveza y otras especias, acompañado de sa', 40.00, 10, 'plato-68479f3974ee7.'),
(2, 'Rocoto Relleno', 'Pimiento rocoto relleno con una mezcla de carne molida, cebolla, aceitunas, huevo y especias, hornea', 50.00, 20, 'plato-6847a3a313a47.'),
(3, 'Picarones', 'Rosquillas dulces hechas con una masa de zapallo, camote, harina, azúcar y levadura, fritas y servid', 35.00, 10, 'plato-6847a47de9bfd.'),
(4, 'Arroz Chaufa', ' Arroz salteado con trozos de pollo, cerdo o camarones, cebolla, cebollín, huevo y salsa de soja, un', 70.00, 20, 'plato-6847a4c78232a.'),
(5, 'Anticuchos', 'Brochetas de corazón de res marinadas en una mezcla de vinagre, ajo, comino y ají panca, asadas a la', 80.00, 15, 'plato-6847a5273f8fc.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `apellido` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) DEFAULT NULL,
  `perfil` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `nombre`, `apellido`, `email`, `password`, `perfil`) VALUES
(1, 'Omar', 'Vargas', 'omar.vargas26sv@gmail.com', '$2y$10$DOIyOzFLYSvnkeRSxqRBsOQYf1SuE18FEsAGrS.7hD5dbtoCV.wY.', 9),
(2, 'Ricardo', 'Vargas ', 'ricardo2625sv@gmail.com', '$2y$10$BYfHBzzh7B7HhpTBrOtHO.4TXrVx2xy0EUp3tUlfX12MbIXp1di0S', 1),
(3, 'Renzo', 'Vargas', 'renzo@gmail.com', '$2y$10$CJ8NtA20lOAn3mpYEBENT.TBE9/OXqXNwyl7oNT9aogBMYg5QrAuq', 1),
(4, 'Sttefany', 'Vargas', 'sttefany@gmail.com', '$2y$10$myzdL7X9YqEW2rGSVka9OeoyEf82nf2tE0dNqto3CNRC6YX/7aehq', 1),
(5, 'Synthia', 'Saldaña', 'saldanasynthia@gmail.com', '$2y$10$G5FgDPFqz4BpYZ.GC8ZcFOQh/LJ0z1NoNsZxfeoJ.buFKzfcgscE6', 1),
(6, 'Angel', 'Daniel Fuentes', 'angel.daniel.fuentes.segura@gmail.com', '$2y$10$NmOiuHy3DsffEVTbGbSfb.xgyX/xxGoElh5/zgO9hD6MTGmrlUnz.', 9),
(7, 'jose', 'vargas', 'jose.vargas@gmail.com', '$2y$10$2Rp1f4pAP8gTwFb.Ghuxze8Nw9bZ4JnlMxck2BuLv4/Z85D.XMq9G', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `dishes`
--
ALTER TABLE `dishes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `dishes`
--
ALTER TABLE `dishes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
