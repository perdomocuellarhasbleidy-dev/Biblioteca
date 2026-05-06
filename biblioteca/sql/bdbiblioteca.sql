-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-04-2026 a las 20:24:12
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
-- Base de datos: `bdbiblioteca`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autor`
--

CREATE TABLE `autor` (
  `idautor` int(11) NOT NULL,
  `nombre` varchar(25) NOT NULL,
  `nacionalidad` varchar(45) NOT NULL,
  `librosescritos` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `autor`
--

INSERT INTO `autor` (`idautor`, `nombre`, `nacionalidad`, `librosescritos`) VALUES
(1, 'Gabriel García Márquez', 'Colombiana', 20),
(2, 'Jorge Luis Borges', 'Argentina', 25),
(3, 'Isabel Allende', 'Chilena', 18),
(4, 'Mario Vargas Llosa', 'Peruana', 22),
(5, 'Julio Cortázar', 'Argentina', 15),
(6, 'Pablo Neruda', 'Chilena', 30),
(7, 'Octavio Paz', 'Mexicana', 17),
(8, 'Carlos Fuentes', 'Mexicana', 19),
(9, 'Rubén Darío', 'Nicaragüense', 12),
(10, 'Alejo Carpentier', 'Cubana', 14);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_prestamo`
--

CREATE TABLE `detalle_prestamo` (
  `id_detalle_prestamo` int(11) NOT NULL,
  `id_prestamo` int(11) DEFAULT NULL,
  `id_libro` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `estado` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `devolucion`
--

CREATE TABLE `devolucion` (
  `iddevolucion` int(11) NOT NULL,
  `idlibro` int(11) NOT NULL,
  `fecha_devolucion` date NOT NULL,
  `estado` varchar(30) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `idprestamo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `devolucion`
--

INSERT INTO `devolucion` (`iddevolucion`, `idlibro`, `fecha_devolucion`, `estado`, `id_usuario`, `idprestamo`) VALUES
(1, 1, '2026-04-01', 'Devuelto', 1, 1),
(2, 2, '2026-04-02', 'Pendiente', 2, 2),
(3, 3, '2026-04-03', 'Devuelto', 3, 3),
(4, 4, '2026-04-04', 'Atrasado', 4, 4),
(5, 5, '2026-04-05', 'Devuelto', 5, 5),
(6, 6, '2026-04-06', 'Pendiente', 6, 6),
(7, 7, '2026-04-07', 'Devuelto', 7, 7),
(8, 8, '2026-04-08', 'Atrasado', 8, 8),
(9, 9, '2026-04-09', 'Devuelto', 9, 9),
(10, 10, '2026-04-10', 'Pendiente', 10, 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libro`
--

CREATE TABLE `libro` (
  `idlibro` int(11) NOT NULL,
  `idautor` int(11) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  `categoria` varchar(30) NOT NULL,
  `año_publicacion` year(4) DEFAULT NULL,
  `consultar_libro` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `libro`
--

INSERT INTO `libro` (`idlibro`, `idautor`, `titulo`, `categoria`, `año_publicacion`, `consultar_libro`) VALUES
(1, 1, 'Cien años de soledad', 'Novela', '1967', NULL),
(2, 2, 'Culpa mía', 'Cuentos', '1944', NULL),
(3, 3, 'La casa de los espíritus', 'Novela', '1982', NULL),
(4, 4, 'La ciudad y los perros', 'Novela', '1963', NULL),
(5, 5, 'Rayuela', 'Novela', '1963', NULL),
(6, 6, 'Veinte poemas de amor', 'Poesía', '1924', NULL),
(7, 7, 'El laberinto de la soledad', 'Ensayo', '1950', NULL),
(8, 8, 'Terra Nostra', 'Novela', '1975', NULL),
(9, 9, 'Azul', 'Poesía', '0000', NULL),
(10, 10, 'El siglo de las luces', 'Novela', '1962', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `multa`
--

CREATE TABLE `multa` (
  `idmulta` int(11) NOT NULL,
  `idprestamo` int(11) NOT NULL,
  `motivo` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  `valor` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `multa`
--

INSERT INTO `multa` (`idmulta`, `idprestamo`, `motivo`, `fecha`, `valor`) VALUES
(1, 2, 'Devolución tardía', '2024-02-12', 5000.00),
(2, 4, 'Libro dañado', '2024-02-22', 15000.00),
(3, 6, 'Devolución tardía', '2024-03-07', 5000.00),
(4, 8, 'Libro perdido', '2024-03-17', 50000.00),
(5, 10, 'Devolución tardía', '2024-04-02', 5000.00),
(6, 1, 'Libro dañado', '2024-04-10', 12000.00),
(7, 3, 'Devolución tardía', '2024-04-15', 5000.00),
(8, 5, 'Libro perdido', '2024-04-20', 50000.00),
(9, 7, 'Devolución tardía', '2024-04-25', 5000.00),
(10, 9, 'Libro dañado', '2024-04-30', 10000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamo`
--

CREATE TABLE `prestamo` (
  `idprestamo` int(11) NOT NULL,
  `idlibro` int(11) NOT NULL,
  `fecha_prestamo` date NOT NULL,
  `estado` varchar(30) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `prestamo`
--

INSERT INTO `prestamo` (`idprestamo`, `idlibro`, `fecha_prestamo`, `estado`, `id_usuario`) VALUES
(1, 1, '2024-01-06', 'Devuelto', 1),
(2, 2, '2024-01-11', 'Devuelto', 2),
(3, 3, '2024-01-16', 'Devuelto', 3),
(4, 4, '2024-01-21', 'Vencido', 4),
(5, 5, '2024-02-02', 'Devuelto', 5),
(6, 6, '2024-02-06', 'Activo', 6),
(7, 7, '2024-02-11', 'Devuelto', 7),
(8, 8, '2024-02-16', 'Vencido', 8),
(9, 9, '2024-03-02', 'Activo', 9),
(10, 10, '2024-03-11', 'Devuelto', 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `descripcion` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `descripcion`) VALUES
(1, 'Bibliotecario'),
(2, 'Usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `documento` varchar(20) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `contraseña` varchar(255) DEFAULT NULL,
  `id_rol` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `documento`, `telefono`, `email`, `contraseña`, `id_rol`) VALUES
(1, 'Ana Torres', '10234567', '3001234567', 'ana@mail.com', 'pass1234', 1),
(2, 'Luis Gómez', '20345678', '3202345678', 'luis@mail.com', 'gomez456', 2),
(3, 'María López', '30456789', '3003456789', 'maria@mail.com', 'maria789', 2),
(4, 'Carlos Ramos', '40567890', '3154567890', 'carlos@mail.com', 'carlos12', 2),
(5, 'Laura Díaz', '50678901', '3005678901', 'laura@mail.com', 'laura345', 2),
(6, 'Andrés Mora', '60789012', '3116789012', 'andres@mail.com', 'andres67', 2),
(7, 'Sofía Vargas', '70890123', '3007890123', 'sofia@mail.com', 'sofia890', 2),
(8, 'Felipe Castro', '80901234', '3208901234', 'felipe@mail.com', 'felipe23', 2),
(9, 'Valentina Ríos', '90012345', '3009012345', 'vale@mail.com', 'vale5678', 2),
(10, 'David Herrera', '10123456', '3110123456', 'david@mail.com', 'david901', 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `autor`
--
ALTER TABLE `autor`
  ADD PRIMARY KEY (`idautor`);

--
-- Indices de la tabla `detalle_prestamo`
--
ALTER TABLE `detalle_prestamo`
  ADD PRIMARY KEY (`id_detalle_prestamo`);

--
-- Indices de la tabla `devolucion`
--
ALTER TABLE `devolucion`
  ADD PRIMARY KEY (`iddevolucion`),
  ADD KEY `idlibro` (`idlibro`),
  ADD KEY `fk_devolucion_usuario` (`id_usuario`),
  ADD KEY `fk_devolucion_prestamo` (`idprestamo`);

--
-- Indices de la tabla `libro`
--
ALTER TABLE `libro`
  ADD PRIMARY KEY (`idlibro`),
  ADD KEY `idautor` (`idautor`);

--
-- Indices de la tabla `multa`
--
ALTER TABLE `multa`
  ADD PRIMARY KEY (`idmulta`),
  ADD KEY `idprestamo` (`idprestamo`);

--
-- Indices de la tabla `prestamo`
--
ALTER TABLE `prestamo`
  ADD PRIMARY KEY (`idprestamo`),
  ADD KEY `idlibro` (`idlibro`),
  ADD KEY `fk_prestamo_usuario` (`id_usuario`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `id_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `autor`
--
ALTER TABLE `autor`
  MODIFY `idautor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `detalle_prestamo`
--
ALTER TABLE `detalle_prestamo`
  MODIFY `id_detalle_prestamo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `devolucion`
--
ALTER TABLE `devolucion`
  MODIFY `iddevolucion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `libro`
--
ALTER TABLE `libro`
  MODIFY `idlibro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `multa`
--
ALTER TABLE `multa`
  MODIFY `idmulta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `prestamo`
--
ALTER TABLE `prestamo`
  MODIFY `idprestamo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `devolucion`
--
ALTER TABLE `devolucion`
  ADD CONSTRAINT `devolucion_ibfk_1` FOREIGN KEY (`idlibro`) REFERENCES `libro` (`idlibro`),
  ADD CONSTRAINT `fk_devolucion_prestamo` FOREIGN KEY (`idprestamo`) REFERENCES `prestamo` (`idprestamo`),
  ADD CONSTRAINT `fk_devolucion_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `libro`
--
ALTER TABLE `libro`
  ADD CONSTRAINT `libro_ibfk_1` FOREIGN KEY (`idautor`) REFERENCES `autor` (`idautor`);

--
-- Filtros para la tabla `multa`
--
ALTER TABLE `multa`
  ADD CONSTRAINT `multa_ibfk_1` FOREIGN KEY (`idprestamo`) REFERENCES `prestamo` (`idprestamo`);

--
-- Filtros para la tabla `prestamo`
--
ALTER TABLE `prestamo`
  ADD CONSTRAINT `fk_prestamo_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `prestamo_ibfk_1` FOREIGN KEY (`idlibro`) REFERENCES `libro` (`idlibro`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
