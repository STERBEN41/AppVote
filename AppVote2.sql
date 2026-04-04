-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : sam. 04 avr. 2026 à 20:40
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `AppVote2`
--

-- --------------------------------------------------------

--
-- Structure de la table `candidature`
--

CREATE TABLE `candidature` (
  `id_candidature` int(11) NOT NULL,
  `programme` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_scrutin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `candidature`
--

INSERT INTO `candidature` (`id_candidature`, `programme`, `photo`, `id_user`, `id_scrutin`) VALUES
(1, 'Voter pour moi, je suis Matt', '69ce58ec2d81f.jpg', 2, 1),
(2, 'Voter pour moi, je suis Kev', '69ce595708dbd.jpg', 3, 1);

-- --------------------------------------------------------

--
-- Structure de la table `scrutin`
--

CREATE TABLE `scrutin` (
  `id_scrutin` int(11) NOT NULL,
  `titre` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date_debut` datetime DEFAULT NULL,
  `date_fin` datetime DEFAULT NULL,
  `statut` enum('actif','termine','brouillon') DEFAULT 'brouillon'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `scrutin`
--

INSERT INTO `scrutin` (`id_scrutin`, `titre`, `description`, `date_debut`, `date_fin`, `statut`) VALUES
(1, 'Test1', 'Premier scrutin de test application', '2026-04-02 11:43:00', '2026-04-06 11:43:00', 'actif');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','etudiant','candidat') DEFAULT 'etudiant'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id_user`, `nom`, `prenom`, `email`, `password`, `role`) VALUES
(1, 'toto', 'tata', 'toto@test.com', '$2y$10$boNLC6RxkpXFALc0noO9ZeS35RGedpY0EzfqlKxRusMIn8Kai56.O', 'admin'),
(2, 'HUGG', 'Matt', 'matt@test.com', 'passer4321', 'candidat'),
(3, 'YORK', 'Kev', 'york@test.com', 'passer1122', 'candidat'),
(4, 'PONT', 'Jules', 'jules@test.com', '$2y$10$aE9HGzWfowvYZVCbAApmguFTQKxTzZz7J4yg8rpfEuyoeAbZ2Vc86', 'etudiant');

-- --------------------------------------------------------

--
-- Structure de la table `vote`
--

CREATE TABLE `vote` (
  `id_vote` int(11) NOT NULL,
  `date_vote` datetime DEFAULT current_timestamp(),
  `id_user` int(11) DEFAULT NULL,
  `id_candidature` int(11) DEFAULT NULL,
  `id_scrutin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vote`
--

INSERT INTO `vote` (`id_vote`, `date_vote`, `id_user`, `id_candidature`, `id_scrutin`) VALUES
(1, '2026-04-02 12:05:24', 1, 1, 1),
(2, '2026-04-04 10:06:37', 4, 1, 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `candidature`
--
ALTER TABLE `candidature`
  ADD PRIMARY KEY (`id_candidature`),
  ADD UNIQUE KEY `id_user` (`id_user`,`id_scrutin`),
  ADD KEY `id_scrutin` (`id_scrutin`);

--
-- Index pour la table `scrutin`
--
ALTER TABLE `scrutin`
  ADD PRIMARY KEY (`id_scrutin`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `vote`
--
ALTER TABLE `vote`
  ADD PRIMARY KEY (`id_vote`),
  ADD UNIQUE KEY `id_user` (`id_user`,`id_scrutin`),
  ADD KEY `id_candidature` (`id_candidature`),
  ADD KEY `id_scrutin` (`id_scrutin`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `candidature`
--
ALTER TABLE `candidature`
  MODIFY `id_candidature` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `scrutin`
--
ALTER TABLE `scrutin`
  MODIFY `id_scrutin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `vote`
--
ALTER TABLE `vote`
  MODIFY `id_vote` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `candidature`
--
ALTER TABLE `candidature`
  ADD CONSTRAINT `candidature_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `candidature_ibfk_2` FOREIGN KEY (`id_scrutin`) REFERENCES `scrutin` (`id_scrutin`);

--
-- Contraintes pour la table `vote`
--
ALTER TABLE `vote`
  ADD CONSTRAINT `vote_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `vote_ibfk_2` FOREIGN KEY (`id_candidature`) REFERENCES `candidature` (`id_candidature`),
  ADD CONSTRAINT `vote_ibfk_3` FOREIGN KEY (`id_scrutin`) REFERENCES `scrutin` (`id_scrutin`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
