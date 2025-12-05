-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 05 déc. 2025 à 14:26
-- Version du serveur : 8.3.0
-- Version de PHP : 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `eviutilisateur`
--
CREATE DATABASE IF NOT EXISTS `eviutilisateur` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `eviutilisateur`;

-- --------------------------------------------------------

--
-- Structure de la table `annonce`
--

DROP TABLE IF EXISTS `annonce`;
CREATE TABLE IF NOT EXISTS `annonce` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auteur` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `mon_image_id` int DEFAULT NULL,
  `ma_categorie_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_F65593E534468917` (`mon_image_id`),
  KEY `IDX_F65593E591EB9951` (`ma_categorie_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `annonce`
--

INSERT INTO `annonce` (`id`, `titre`, `auteur`, `contenu`, `mon_image_id`, `ma_categorie_id`) VALUES
(1, 'Voiture', 'Pépito Oda', 'vend voiture rouge, peu utilisé ', 2, 1),
(2, 'Objet divers ', 'Sophie Dubois', 'Différents objets de décoration pour le salon ou une chambre, comme des tableaux, lampes ... ', 4, 3),
(4, 'Tome 100', 'Oda', '6 chapitres de op', 3, 2),
(7, 'touttttttttttttttt', 'jsppppppppppppp', 'tgsrthbrthdsthdtryhsdthggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggg', NULL, NULL),
(8, 'Livre 1322', 'Laurent', 'Livre collector de 1322', NULL, 2);

-- --------------------------------------------------------

--
-- Structure de la table `annonce_livraison`
--

DROP TABLE IF EXISTS `annonce_livraison`;
CREATE TABLE IF NOT EXISTS `annonce_livraison` (
  `annonce_id` int NOT NULL,
  `livraison_id` int NOT NULL,
  PRIMARY KEY (`annonce_id`,`livraison_id`),
  KEY `IDX_D32B748D8805AB2F` (`annonce_id`),
  KEY `IDX_D32B748D8E54FB25` (`livraison_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `annonce_livraison`
--

INSERT INTO `annonce_livraison` (`annonce_id`, `livraison_id`) VALUES
(8, 1),
(8, 2);

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

DROP TABLE IF EXISTS `categorie`;
CREATE TABLE IF NOT EXISTS `categorie` (
  `id` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id`, `libelle`) VALUES
(1, 'véhicule'),
(2, 'livre'),
(3, 'objet');

-- --------------------------------------------------------

--
-- Structure de la table `doctrine_migration_versions`
--

DROP TABLE IF EXISTS `doctrine_migration_versions`;
CREATE TABLE IF NOT EXISTS `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `doctrine_migration_versions`
--

INSERT INTO `doctrine_migration_versions` (`version`, `executed_at`, `execution_time`) VALUES
('DoctrineMigrations\\Version20251124082243', '2025-11-24 08:25:50', 165),
('DoctrineMigrations\\Version20251124083035', '2025-11-24 08:31:05', 24),
('DoctrineMigrations\\Version20251124093249', '2025-11-24 09:33:07', 65),
('DoctrineMigrations\\Version20251125102320', '2025-11-25 10:24:28', 274),
('DoctrineMigrations\\Version20251125110151', '2025-11-25 11:01:56', 32),
('DoctrineMigrations\\Version20251201095853', '2025-12-01 09:59:16', 349),
('DoctrineMigrations\\Version20251201102918', '2025-12-01 10:29:37', 49),
('DoctrineMigrations\\Version20251201103306', '2025-12-01 10:33:25', 357);

-- --------------------------------------------------------

--
-- Structure de la table `image`
--

DROP TABLE IF EXISTS `image`;
CREATE TABLE IF NOT EXISTS `image` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `image`
--

INSERT INTO `image` (`id`, `nom`) VALUES
(1, 'maison.jpg'),
(2, 'ferrarienzo.jpg'),
(3, 'tome100.jpg'),
(4, 'deco.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `livraison`
--

DROP TABLE IF EXISTS `livraison`;
CREATE TABLE IF NOT EXISTS `livraison` (
  `id` int NOT NULL AUTO_INCREMENT,
  `mode_livraison` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `livraison`
--

INSERT INTO `livraison` (`id`, `mode_livraison`) VALUES
(1, 'Poste'),
(2, 'Relais'),
(3, 'Boîte aux lettre');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur_appli`
--

DROP TABLE IF EXISTS `utilisateur_appli`;
CREATE TABLE IF NOT EXISTS `utilisateur_appli` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur_appli`
--

INSERT INTO `utilisateur_appli` (`id`, `nom`, `email`, `date`) VALUES
(1, 'Enzo', 'enzo@gmail.com', '2025-01-01'),
(2, 'Enzo', 'enzo@gmail.com', '2025-01-01');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `annonce`
--
ALTER TABLE `annonce`
  ADD CONSTRAINT `FK_F65593E534468917` FOREIGN KEY (`mon_image_id`) REFERENCES `image` (`id`),
  ADD CONSTRAINT `FK_F65593E591EB9951` FOREIGN KEY (`ma_categorie_id`) REFERENCES `categorie` (`id`);

--
-- Contraintes pour la table `annonce_livraison`
--
ALTER TABLE `annonce_livraison`
  ADD CONSTRAINT `FK_D32B748D8805AB2F` FOREIGN KEY (`annonce_id`) REFERENCES `annonce` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_D32B748D8E54FB25` FOREIGN KEY (`livraison_id`) REFERENCES `livraison` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
