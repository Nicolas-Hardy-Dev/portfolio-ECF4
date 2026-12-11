-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 09 déc. 2026 à 15:19
-- Version du serveur : 8.4.7
-- Version de PHP : 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `coursportfolio`
--

-- --------------------------------------------------------

--
-- Structure de la table `creation`
--

DROP TABLE IF EXISTS `creation`;
CREATE TABLE IF NOT EXISTS `creation` (
  `id_creation` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `picture` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_creation`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `creation`
--

INSERT INTO `creation` (`id_creation`, `title`, `description`, `created_at`, `picture`) VALUES
(1, 'CEFii Golf', 'Un site vitrine réalisé pendant ma formation au CEFii pour un club de golf fictif. Intégration d’une maquette en HTML et CSS, avec un menu de navigation déroulant, une page d’accueil mettant en avant les événements, les services et les actualités du club, ainsi qu’un formulaire d’inscription à la newsletter. Le site est responsive et s’adapte aux différentes tailles d\'écran.', '2026-10-21 00:00:00', 'images/site-CEFii-Golf.png'),
(2, 'Site Festival de musique', 'Site vitrine réalisé pendant ma formation au CEFii pour un festival de musique fictif. Intégration en HTML et CSS avec une ambiance sombre adaptée à l’univers des concerts, et un carrousel d’images en JavaScript pour mettre en avant les dates du festival. La page d’accueil présente les artistes à ne pas manquer et les dernières actualités, et intègre une carte Google Maps pour situer l’événement, une vidéo YouTube et un formulaire d’inscription à la newsletter.', '2026-10-21 00:00:00', 'images/site-festival.png');

-- --------------------------------------------------------

--
-- Structure de la table `portfolio_user`
--

DROP TABLE IF EXISTS `portfolio_user`;
CREATE TABLE IF NOT EXISTS `portfolio_user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `portfolio_user`
--

INSERT INTO `portfolio_user` (`id_user`, `username`, `password`) VALUES
(1, 'NicoH34', '$2y$12$q8kAp45tjJ3NZ3vUTZe.YuGhaGnApAgzNAVyrAYnEtH7k2I41S7YC');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
