-- C?pia completa do banco AutoCar: autocar
-- Gerada a partir do banco local configurado em .env.
-- Importe em um banco vazio; as imagens ficam em public/images/cars.

CREATE DATABASE IF NOT EXISTS `autocar` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `autocar`;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

-- Estrutura e registros de marcas
CREATE TABLE `marcas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `marcas` (`id`, `nome`) VALUES ('1', 'Toyota');
INSERT INTO `marcas` (`id`, `nome`) VALUES ('2', 'Honda');
INSERT INTO `marcas` (`id`, `nome`) VALUES ('3', 'Volkswagen');
INSERT INTO `marcas` (`id`, `nome`) VALUES ('4', 'Chevrolet');
INSERT INTO `marcas` (`id`, `nome`) VALUES ('5', 'Fiat');

-- Estrutura e registros de migrations
CREATE TABLE `migrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('1', '2026-12-14-000001', 'App\\Database\\Migrations\\AddVehicleImage', 'default', 'App', '1797294190', '1');

-- Estrutura e registros de modelos
CREATE TABLE `modelos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `marca_id` int NOT NULL,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `marca_id` (`marca_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `modelos` (`id`, `marca_id`, `nome`) VALUES ('1', '1', 'Corolla');
INSERT INTO `modelos` (`id`, `marca_id`, `nome`) VALUES ('2', '1', 'Yaris');
INSERT INTO `modelos` (`id`, `marca_id`, `nome`) VALUES ('3', '2', 'Civic');
INSERT INTO `modelos` (`id`, `marca_id`, `nome`) VALUES ('4', '2', 'City');
INSERT INTO `modelos` (`id`, `marca_id`, `nome`) VALUES ('5', '3', 'Carro do Rafael Wendel');
INSERT INTO `modelos` (`id`, `marca_id`, `nome`) VALUES ('6', '3', 'Nivus');
INSERT INTO `modelos` (`id`, `marca_id`, `nome`) VALUES ('7', '4', 'Onix');
INSERT INTO `modelos` (`id`, `marca_id`, `nome`) VALUES ('8', '4', 'Tracker');
INSERT INTO `modelos` (`id`, `marca_id`, `nome`) VALUES ('9', '5', 'Argo');
INSERT INTO `modelos` (`id`, `marca_id`, `nome`) VALUES ('10', '5', 'Pulse');

-- Estrutura e registros de usuarios
CREATE TABLE `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `senha` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`) VALUES ('1', 'matheus', 'matheusroccogg@gmail.com', '$2y$10$2Mx8YcD8uw1nmMRIUrXbiO31OWPjJtEv34Ku5YiVK/o9M9Vl7tKe.');
INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`) VALUES ('2', 'Rafael Wendel', 'rafaelwendel@gmail.com', '$2y$10$AqvYCssk8jD7UVc8e26a8.BHrv5WDO82wPzbeWEEayFLP1tWCt27u');

-- Estrutura e registros de veiculos
CREATE TABLE `veiculos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `modelo_id` int NOT NULL,
  `ano` int NOT NULL,
  `imagem` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `modelo_id` (`modelo_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('1', '1', '2025', 'images/cars/toyota-corolla.webp', '145000.00');
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('2', '1', '2024', 'images/cars/toyota-corolla.webp', '132000.00');
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('3', '2', '2025', 'images/cars/toyota-yaris.webp', '98000.00');
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('4', '3', '2025', 'images/cars/honda-civic.webp', '158000.00');
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('5', '4', '2024', 'images/cars/honda-city.webp', '125000.00');
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('6', '5', '2025', 'images/cars/rafael-carro-fudido.webp', '1.00');
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('7', '6', '2024', 'images/cars/volkswagen-nivus.webp', '135000.00');
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('8', '7', '2025', 'images/cars/chevrolet-onix.webp', '92000.00');
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('9', '8', '2024', 'images/cars/chevrolet-tracker.webp', '128000.00');
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('10', '9', '2025', 'images/cars/fiat-argo.webp', '89000.00');
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('11', '10', '2025', 'images/cars/fiat-pulse.webp', '115000.00');
INSERT INTO `veiculos` (`id`, `modelo_id`, `ano`, `imagem`, `preco`) VALUES ('12', '1147', '1998', NULL, '45.00');

SET FOREIGN_KEY_CHECKS=1;
