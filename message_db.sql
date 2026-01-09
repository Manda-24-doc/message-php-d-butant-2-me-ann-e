-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 21 juil. 2025 à 19:37
-- Version du serveur : 8.0.31
-- Version de PHP : 8.1.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `message_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `chat`
--

DROP TABLE IF EXISTS `chat`;
CREATE TABLE IF NOT EXISTS `chat` (
  `id_message` int NOT NULL AUTO_INCREMENT,
  `id_conversation` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `message` text NOT NULL,
  `date_envoi` datetime DEFAULT CURRENT_TIMESTAMP,
  `notification` enum('lu','non lu') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'non lu',
  PRIMARY KEY (`id_message`),
  KEY `id_conversation` (`id_conversation`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=MyISAM AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `chat`
--

INSERT INTO `chat` (`id_message`, `id_conversation`, `id_utilisateur`, `message`, `date_envoi`, `notification`) VALUES
(1, 1, 1, 'Bonjour, je suis Manda', '2024-12-22 10:00:00', 'lu'),
(2, 1, 2, 'Je vais bien, et toi ?', '2024-12-22 10:05:00', 'non lu'),
(3, 2, 1, 'Rendez-vous demain à 10h.', '2024-12-22 11:00:00', 'non lu'),
(4, 2, 3, 'D’accord, je serai là.', '2024-12-22 11:15:00', 'non lu'),
(5, 1, 1, 'je me sens mieux!', '2025-01-03 18:03:36', 'non lu'),
(6, 1, 2, 'cool!! Oh! j\'ai oublié de me presenter après toi, je suis Nandresy.', '2025-01-03 18:05:20', 'non lu'),
(7, 2, 3, 'je peux pas y aller les gars!! J\'ai un match obligatoire demain.', '2025-01-03 18:11:09', 'non lu'),
(8, 2, 1, 'Ah, zut!! Okey, je gère ce contre temps!', '2025-01-03 18:13:13', 'non lu'),
(9, 2, 1, 'Hey!!', '2025-01-03 18:33:42', 'non lu'),
(10, 1, 1, 'Enhcanté Nandresy!', '2025-01-03 19:42:22', 'non lu'),
(11, 3, 1, 'Bonjour Lalaina', '2025-01-04 08:26:43', 'non lu'),
(12, 3, 4, 'Bonjour toi!', '2025-01-04 08:27:26', 'non lu'),
(13, 1, 1, 'salut Nandresy!', '2025-01-05 12:44:51', 'non lu'),
(14, 2, 1, 'Benjara aa!!', '2025-01-05 12:45:32', 'non lu'),
(15, 3, 1, 'ça va toi?', '2025-01-05 12:46:08', 'non lu'),
(16, 1, 2, 'Bonjour Manda ?', '2025-01-05 12:47:12', 'non lu'),
(17, 1, 2, 'Bonjour Manda ?', '2025-01-05 12:48:13', 'non lu'),
(18, 2, 3, 'Nouveau?', '2025-01-05 16:08:55', 'non lu'),
(19, 3, 4, 'Hey oooh!!', '2025-01-05 16:39:40', 'non lu'),
(20, 2, 3, 'Qu\'est ce que tu veux', '2025-01-05 16:40:44', 'non lu'),
(21, 2, 3, 'Qu\'est ce que tu veux', '2025-01-05 16:45:39', 'non lu'),
(22, 3, 1, 'Bye bye!', '2025-01-05 16:53:32', 'non lu'),
(23, 3, 1, 'j\'ai dit bye.', '2025-01-05 16:53:54', 'non lu'),
(24, 2, 1, 'je veux qu\'on va se coder!', '2025-01-05 16:54:28', 'non lu'),
(25, 2, 1, 'c\'est compris?', '2025-01-05 16:54:45', 'non lu'),
(26, 1, 2, 'pourquoi tu réponds pas?', '2025-01-05 16:56:50', 'non lu'),
(27, 2, 3, 'c\'est compris!', '2025-01-05 16:57:29', 'non lu'),
(28, 2, 3, 'on va s\'amuser', '2025-01-05 16:57:41', 'non lu'),
(29, 3, 4, 'tu réponds pas, c\'est habituel.', '2025-01-05 16:58:54', 'non lu'),
(30, 1, 1, 'soyez  patient!', '2025-01-05 17:00:08', 'non lu'),
(31, 1, 1, 'je suis là maintenant!', '2025-01-05 17:00:26', 'non lu'),
(32, 3, 1, 'je suis désolé!', '2025-01-05 17:00:55', 'non lu'),
(33, 2, 1, 'peut-être bien', '2025-01-05 17:01:22', 'non lu'),
(34, 1, 1, 'hey oooh', '2025-01-05 17:15:50', 'non lu'),
(35, 1, 1, 'Bonsoir', '2025-01-07 17:43:04', 'non lu'),
(36, 1, 2, 'Bonsoir, désolé de n\'avoir pas là pour toi!\r\n', '2025-01-07 17:44:55', 'non lu'),
(37, 1, 2, 'hey', '2025-01-16 07:43:16', 'non lu'),
(38, 1, 2, 'hey hey', '2025-01-16 07:43:28', 'non lu'),
(39, 3, 4, 'c\'étais rien', '2025-01-17 15:19:22', 'non lu'),
(40, 2, 1, 'njara aaa!!', '2025-01-21 06:57:07', 'non lu'),
(41, 1, 2, 'coucou', '2025-02-11 15:29:05', 'non lu'),
(42, 1, 1, 'je t\'aime Manda', '2025-04-03 11:55:22', 'non lu'),
(43, 5, 5, 'coucou valy', '2025-04-03 11:58:04', 'non lu'),
(44, 5, 1, 'Zakako anie cousine an\'lah eeee!!!!', '2025-04-03 11:58:39', 'non lu');

-- --------------------------------------------------------

--
-- Structure de la table `conversations`
--

DROP TABLE IF EXISTS `conversations`;
CREATE TABLE IF NOT EXISTS `conversations` (
  `id_conversation` int NOT NULL AUTO_INCREMENT,
  `nom_conversation` varchar(255) DEFAULT NULL,
  `dernier_message` text,
  `date_dernier_message` datetime DEFAULT CURRENT_TIMESTAMP,
  `type` enum('prive','groupe') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'prive',
  PRIMARY KEY (`id_conversation`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `conversations`
--

INSERT INTO `conversations` (`id_conversation`, `nom_conversation`, `dernier_message`, `date_dernier_message`, `type`) VALUES
(1, 'Discussion Manda et Nandresy', 'je t\'aime Manda', '2025-04-03 11:55:22', 'prive'),
(4, 'discu_valy_njara', 'Démarrer discussion', '2025-04-03 11:56:26', 'prive'),
(2, 'Groupe Travail', 'njara aaa!!', '2025-01-21 06:57:07', 'prive'),
(3, 'Conversation avec lalaina', 'c\'étais rien', '2025-01-17 15:19:22', 'prive'),
(5, 'Fianakaviana tsara i Manda', 'Zakako anie cousine an\'lah eeee!!!!', '2025-04-03 11:58:39', 'prive');

-- --------------------------------------------------------

--
-- Structure de la table `participants`
--

DROP TABLE IF EXISTS `participants`;
CREATE TABLE IF NOT EXISTS `participants` (
  `id_participant` int NOT NULL AUTO_INCREMENT,
  `id_conversation` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `date_rejoindre` datetime DEFAULT CURRENT_TIMESTAMP,
  `Membre` enum('membre','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'membre',
  PRIMARY KEY (`id_participant`),
  KEY `id_conversation` (`id_conversation`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `participants`
--

INSERT INTO `participants` (`id_participant`, `id_conversation`, `id_utilisateur`, `date_rejoindre`, `Membre`) VALUES
(1, 1, 1, '2024-12-20 00:00:00', 'membre'),
(2, 1, 2, '2024-12-20 00:00:00', 'membre'),
(3, 2, 1, '2024-12-21 00:00:00', 'membre'),
(4, 2, 3, '2024-12-21 00:00:00', 'membre'),
(5, 3, 1, '2025-01-04 08:25:05', 'membre'),
(6, 3, 4, '2025-01-04 08:25:05', 'membre'),
(7, 4, 2, '2025-04-03 11:56:26', 'membre'),
(8, 5, 5, '2025-04-03 11:57:55', 'membre'),
(9, 5, 1, '2025-04-03 11:57:55', 'membre');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id_utilisateur` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(155) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `mdp` varchar(255) NOT NULL,
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `nom`, `mdp`) VALUES
(1, 'Manda', 'manda'),
(2, 'Nandresy', 'nandresy'),
(3, 'Njara', 'njara'),
(4, 'Lalaina', 'lalaina'),
(5, 'valy njara', 'njara');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
