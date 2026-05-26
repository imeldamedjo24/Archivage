-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:8889
-- Généré le : jeu. 08 mai 2025 à 13:02
-- Version du serveur : 8.0.40
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `project`
--

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `ID_cat` int NOT NULL,
  `nom_cat` varchar(30) NOT NULL,
  `date_création` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `utilisateur_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`ID_cat`, `nom_cat`, `date_création`, `utilisateur_id`) VALUES
(1, 'test', '2025-05-07 22:25:40', 1),
(2, 'werv', '2025-05-08 10:59:58', 3),
(3, 'jjwnnt', '2025-05-08 11:12:28', 3);

-- --------------------------------------------------------

--
-- Structure de la table `document`
--

CREATE TABLE `document` (
  `ID_doc` int NOT NULL,
  `nom_doc` varchar(40) NOT NULL,
  `date_ajout` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `lien_acces` varchar(255) NOT NULL,
  `type_doc` varchar(40) DEFAULT NULL,
  `emplacement` text,
  `categorie_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `document`
--

INSERT INTO `document` (`ID_doc`, `nom_doc`, `date_ajout`, `lien_acces`, `type_doc`, `emplacement`, `categorie_id`) VALUES
(1, 'test', '2025-05-07 22:32:22', '1671505927942785.pdf', 'numerique', '', 1),
(2, 'crud', '2025-05-07 22:33:14', '', 'physique', 'dfbgtb', 1),
(3, 'ttt', '2025-05-08 10:05:44', '', 'physique', 'dfbgtbvbv', 1),
(4, 'tttbhbh', '2025-05-08 10:13:00', 'data_base.sql', 'numerique', '', 1),
(5, 'testn', '2025-05-08 10:13:36', 'archive_app.zip', 'numerique', '', 1),
(6, 'revtr', '2025-05-08 10:41:38', 'Capture d’écran 2025-04-26 à 11.42.57.png', 'numerique', '', 1);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `ID_user` int NOT NULL,
  `nom_user` varchar(50) NOT NULL,
  `prenom_user` varchar(40) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_user` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`ID_user`, `nom_user`, `prenom_user`, `email`, `password`, `role_user`) VALUES
(1, 'imelda', 'kloe', 'imeldamedjo24@gmail.com', '123456789', 'Admin'),
(2, 'Fokam', 'Harold', 'haroldfokam@gmail.com', '130911', 'Gestionnaire'),
(3, 'toto', 'toto', 'toto@gmail.com', '1234', 'user');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`ID_cat`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `document`
--
ALTER TABLE `document`
  ADD PRIMARY KEY (`ID_doc`),
  ADD KEY `categorie_id` (`categorie_id`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`ID_user`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `ID_cat` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `document`
--
ALTER TABLE `document`
  MODIFY `ID_doc` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `ID_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD CONSTRAINT `categorie_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateur` (`ID_user`);

--
-- Contraintes pour la table `document`
--
ALTER TABLE `document`
  ADD CONSTRAINT `document_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categorie` (`ID_cat`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
