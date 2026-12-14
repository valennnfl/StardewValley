-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-12-2026 a las 14:42:43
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
-- Base de datos: `tienda`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`) VALUES
(1, 'semilla', 'Semillas, bulbos y retoños para plantar en tu granja.'),
(2, 'fertilizante', 'Mejoras de suelo para cultivos de mayor calidad y menos riego.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `etiquetas`
--

CREATE TABLE `etiquetas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `etiquetas`
--

INSERT INTO `etiquetas` (`id`, `nombre`) VALUES
(1, 'Primavera'),
(2, 'Hortaliza'),
(3, 'Flor'),
(4, 'Árbol frutal'),
(5, 'Mejora de suelo'),
(6, 'Cosecha rápida');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `precio` int(11) NOT NULL,
  `img` varchar(100) NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `descripcion` text NOT NULL,
  `id_categoria` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `precio`, `img`, `fecha_ingreso`, `descripcion`, `id_categoria`) VALUES
(1, 'Semillas de chirivía', 20, 'img/chirivia.png', '2026-09-22', 'Tardan 4 días en madurar.', 1),
(2, 'Iniciador de frijoles', 60, 'img/frijoles.png', '2026-09-22', 'Tardan 10 días en madurar, pero siguen produciendo después. Crecen en espaldera.', 1),
(3, 'Semillas de coliflor', 80, 'img/coliflor.png', '2026-09-22', 'Tardan 12 días en producir una coliflor grande.', 1),
(4, 'Semillas de papa', 50, 'img/papa.png', '2026-09-22', 'Tardan 6 días en madurar y tienen probabilidades de producir varias patatas en la cosecha.', 1),
(5, 'Bulbo de tulipán', 20, 'img/tulipan.png', '2026-09-22', 'Tarda 6 días en producir una flor colorida. Colores surtidos.', 1),
(6, 'Semillas de col rizada', 70, 'img/col_rizada.png', '2026-09-22', 'Tardan 6 días en madurar. Cosecha con la guadaña.', 1),
(7, 'Semillas de jazz', 30, 'img/jazz.png', '2026-09-22', 'Tarda 7 días en producir una flor azul en forma de bola.', 1),
(8, 'Semillas de ajo', 40, 'img/ajo.png', '2026-09-22', 'Maduran en 4 días.', 1),
(9, 'Brote de arroz', 40, 'img/arroz.png', '2026-09-22', 'Maduran en 8 días. Crecen más rápido si se plantan cerca de un cuerpo de agua.', 1),
(10, 'Retoño de cerezo', 3400, 'img/cerezo.png', '2026-09-22', 'Tarda 28 días en producir un cerezo maduro.', 1),
(11, 'Plántula de albaricoque', 2000, 'img/albaricoque.png', '2026-09-22', 'Tarda 28 días en producir un albaricoquero maduro.', 1),
(12, 'Fertilizante básico', 100, 'img/fertilizante_basico.png', '2026-09-01', 'Mejora ligeramente la calidad del suelo, aumentando las posibilidades de obtener cosechas de calidad.', 2),
(13, 'Fertilizante de calidad', 150, 'img/fertilizante_calidad.png', '2026-09-01', 'Mejora la calidad del suelo, aumentando las posibilidades de obtener cosechas de calidad.', 2),
(14, 'Suelo de retención básico', 100, 'img/retencion_basico.png', '2026-09-01', 'Este suelo tiene la posibilidad de permanecer húmedo durante la noche.', 2),
(15, 'Suelo de retención de calidad', 150, 'img/retencion_calidad.png', '2026-09-01', 'Este suelo tiene buenas probabilidades de mantenerse húmedo durante la noche.', 2),
(16, 'Grosor rápido', 100, 'img/grosor.png', '2026-09-01', 'Estimula la producción de hojas. Garantiza un aumento del crecimiento de al menos un 10%.', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_etiqueta`
--

CREATE TABLE `producto_etiqueta` (
  `id_producto` int(11) NOT NULL,
  `id_etiqueta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto_etiqueta`
--

INSERT INTO `producto_etiqueta` (`id_producto`, `id_etiqueta`) VALUES
(1, 1),
(1, 2),
(1, 6),
(2, 1),
(2, 2),
(3, 1),
(3, 2),
(4, 1),
(4, 2),
(5, 1),
(5, 3),
(5, 6),
(6, 1),
(6, 2),
(6, 6),
(7, 1),
(7, 3),
(8, 1),
(8, 2),
(8, 6),
(9, 1),
(9, 2),
(10, 1),
(10, 4),
(11, 1),
(11, 4),
(12, 5),
(13, 5),
(14, 5),
(15, 5),
(16, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre_usuario` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_completo` varchar(50) DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `rol` enum('usuario','admin','superadmin') NOT NULL DEFAULT 'usuario'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `etiquetas`
--
ALTER TABLE `etiquetas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Indices de la tabla `producto_etiqueta`
--
ALTER TABLE `producto_etiqueta`
  ADD PRIMARY KEY (`id_producto`,`id_etiqueta`),
  ADD KEY `id_etiqueta` (`id_etiqueta`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `etiquetas`
--
ALTER TABLE `etiquetas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id`);

--
-- Filtros para la tabla `producto_etiqueta`
--
ALTER TABLE `producto_etiqueta`
  ADD CONSTRAINT `producto_etiqueta_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `producto_etiqueta_ibfk_2` FOREIGN KEY (`id_etiqueta`) REFERENCES `etiquetas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
