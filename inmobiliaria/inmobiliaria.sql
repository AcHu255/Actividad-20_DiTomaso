-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-10-2025 a las 02:17:24
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `inmobiliaria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viviendas`
--

CREATE TABLE `viviendas` (
  `id` int(3) NOT NULL,
  `tipo` varchar(15) DEFAULT NULL,
  `zona` varchar(15) DEFAULT NULL,
  `direccion` varchar(30) DEFAULT NULL,
  `dormitorios` int(1) DEFAULT NULL,
  `precio` float(10,2) DEFAULT NULL,
  `tamano` int(5) DEFAULT NULL,
  `extras` set('Piscina','Jardín','Garage') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `viviendas`
--

INSERT INTO `viviendas` (`id`, `tipo`, `zona`, `direccion`, `dormitorios`, `precio`, `tamano`, `extras`) VALUES
(1, 'Casa', 'Norte', 'Av. Libertador 1234', 3, 250000.00, 120, 'Piscina,Jardín,Garage'),
(2, 'Departamento', 'Centro', 'Belgrano 456', 2, 150000.00, 70, 'Garage'),
(3, 'Dúplex', 'Sur', 'San Martín 789', 3, 180000.00, 95, 'Jardín'),
(4, 'Casa', 'Norte', 'Maipú 2345', 4, 320000.00, 160, 'Piscina,Jardín'),
(5, 'Departamento', 'Centro', 'Rivadavia 876', 1, 90000.00, 45, ''),
(6, 'Casa', 'Oeste', 'Mitre 345', 2, 130000.00, 85, 'Garage'),
(7, 'Departamento', 'Norte', 'Cabildo 567', 2, 140000.00, 60, ''),
(8, 'Casa', 'Sur', 'Sarmiento 654', 3, 210000.00, 110, 'Jardín'),
(9, 'Dúplex', 'Oeste', 'Dorrego 321', 2, 160000.00, 80, 'Garage'),
(10, 'Departamento', 'Sur', 'Brandsen 999', 3, 175000.00, 75, 'Piscina'),
(11, 'Casa', 'Centro', 'Triunvirato 100', 5, 400000.00, 200, 'Piscina,Jardín,Garage'),
(12, 'Casa', 'Norte', 'Paraná 200', 3, 260000.00, 125, 'Jardín,Garage'),
(13, 'Departamento', 'Oeste', 'Perón 350', 2, 120000.00, 55, ''),
(14, 'Dúplex', 'Centro', 'Lavalle 780', 3, 190000.00, 100, 'Piscina,Jardín');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `viviendas`
--
ALTER TABLE `viviendas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `viviendas`
--
ALTER TABLE `viviendas`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
