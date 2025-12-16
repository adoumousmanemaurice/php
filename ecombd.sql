-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 16 déc. 2025 à 16:27
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ecombd`
--

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

CREATE TABLE `articles` (
  `id_article` int(11) NOT NULL,
  `nom` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `vues` int(11) DEFAULT 0,
  `type` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `date_ajout` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`id_article`, `nom`, `description`, `prix`, `stock`, `vues`, `type`, `image`, `date_ajout`) VALUES
(1, 'Laptop HP 15\"', 'Ordinateur portable performant pour le travail et les études', 599.99, 15, 31, 'Informatique', 'images/laptop.jpg', '2025-12-15 15:14:44'),
(2, 'Smartphone Samsung A54', 'Téléphone Android avec excellent rapport qualité/prix', 349.99, 21, 67, 'Téléphonie', 'images/smartphone.jpg', '2025-12-15 15:14:44'),
(3, 'Casque Bluetooth Sony', 'Casque audio sans fil avec réduction de bruit', 89.99, 39, 33, 'Audio', 'images/casque.png', '2025-12-15 15:14:44'),
(4, 'Clavier mécanique RGB', 'Clavier gaming avec rétroéclairage personnalisable', 79.99, 30, 45, 'Informatique', 'images/clavier.jpg', '2025-12-15 15:14:44'),
(5, 'Souris sans fil Logitech', 'Souris ergonomique avec batterie longue durée', 29.99, 50, 24, 'Informatique', 'images/souris.webp', '2025-12-15 15:14:44'),
(6, 'Tablette iPad 10\"', 'Tablette Apple parfaite pour la créativité', 449.99, 12, 77, 'Informatique', 'images/tablette.jpg', '2025-12-15 15:14:44'),
(7, 'Écouteurs AirPods', 'Écouteurs sans fil Apple avec boîtier de charge', 159.99, 20, 101, 'Audio', 'images/airpod.webp', '2025-12-15 15:14:44'),
(8, 'Montre connectée Fitbit', 'Montre intelligente pour suivre votre activité', 199.99, 18, 64, 'Wearable', 'images/montre.jpg', '2025-12-15 15:14:44'),
(10, 'Router', 'Routeur CISCO 4G/5G', 25.00, 9, 109, 'Electronique', 'images/router.avif', '2025-12-15 16:45:10'),
(11, 'Imprimante HP LaserJet', 'Imprimante laser noir et blanc haute qualité', 199.99, 9, 46, 'Informatique', 'images/imprimante.jpg', '2025-12-15 16:52:05'),
(12, 'Webcam Logitech HD', 'Webcam 1080p pour visioconférences', 59.99, 32, 83, 'Informatique', 'images/camera.jpg', '2025-12-15 16:52:05'),
(13, 'Disque dur externe 2To', 'Stockage externe portable USB 3.0', 79.99, 25, 38, 'Informatique', 'images/disque.jpg', '2025-12-15 16:52:05'),
(14, 'Câble HDMI 2m', 'Câble HDMI haute vitesse pour 4K', 12.99, 100, 58, 'Informatique', 'images/hdmi.jpg', '2025-12-15 16:52:05'),
(15, 'Enceinte Bluetooth JBL', 'Enceinte portable waterproof', 89.99, 19, 66, 'Audio', 'images/jbl.jpg', '2025-12-15 16:52:05'),
(16, 'Micro USB Podcast', 'Microphone USB pour enregistrement professionnel', 129.99, 15, 36, 'Audio', 'images/Podcast.jpg', '2025-12-15 16:52:05'),
(17, 'Chargeur sans fil', 'Chargeur induction rapide Qi', 29.99, 45, 81, 'Téléphonie', 'images/Chargeur.jpg', '2025-12-15 16:52:05'),
(18, 'Coque iPhone 15', 'Coque de protection transparente', 19.99, 60, 87, 'Téléphonie', 'images/Coque.jpg', '2025-12-15 16:52:05'),
(19, 'Écran 27 pouces 4K', 'Moniteur IPS 4K HDR pour professionnels', 399.99, 8, 83, 'Informatique', 'images/Ecran.jpg', '2025-12-15 16:52:05'),
(20, 'Clé USB 128Go', 'Clé USB 3.0 ultra rapide', 24.99, 80, 50, 'Informatique', 'images/Cle_USB.jpg', '2025-12-15 16:52:05'),
(21, 'Batterie externe 20000mAh', 'Power bank charge rapide', 39.99, 30, 59, 'Téléphonie', 'images/Batterie_power.jpg', '2025-12-15 16:52:05'),
(22, 'Adaptateur USB-C Hub', 'Hub multiport avec HDMI et USB', 49.99, 21, 55, 'Informatique', 'images/Adaptateur_USB-C.jpg', '2025-12-15 16:52:05'),
(23, 'Lampe de bureau LED', 'Lampe réglable avec port USB', 34.99, 28, 82, 'Informatique', 'images/Lampe_bureau.jpg', '2025-12-15 16:52:05'),
(24, 'Support ordinateur portable', 'Support ergonomique réglable', 29.99, 35, 39, 'Informatique', 'images/Support_ordinateur.jpg', '2025-12-15 16:52:05'),
(25, 'Tapis de souris XXL', 'Tapis gaming grande taille', 19.99, 50, 42, 'Informatique', 'images/Tapis_souris.jpg', '2025-12-15 16:52:05'),
(26, 'Casque gaming RGB', 'Casque avec son surround 7.1', 79.99, 18, 82, 'Audio', 'images/casque_gam.jpg', '2025-12-15 16:52:05'),
(27, 'Hub USB 3.0 7 ports', 'Hub USB avec alimentation', 24.99, 40, 73, 'Informatique', 'images/Hub_USB.jpg', '2025-12-15 16:52:05'),
(28, 'Câble lightning 2m', 'Câble certifié MFi pour iPhone', 14.99, 70, 109, 'Téléphonie', 'images/cable_light.jpg', '2025-12-15 16:52:05'),
(29, 'Brassard sport smartphone', 'Brassard pour jogging avec smartphone', 12.99, 45, 19, 'Wearable', 'images/brassar_sport.jpg', '2025-12-15 16:52:05'),
(30, 'Protecteur écran verre trempé', 'Protection écran 9H ultra résistant', 9.99, 90, 59, 'Téléphonie', 'images/glass_phone.jpg', '2025-12-15 16:52:05');

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id_client` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `ville` varchar(100) DEFAULT NULL,
  `code_postal` varchar(10) DEFAULT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id_client`, `nom`, `prenom`, `email`, `mot_de_passe`, `telephone`, `adresse`, `ville`, `code_postal`, `date_inscription`) VALUES
(2, 'adoum', 'ousmane', 'adoum@gmail.com', '$2y$10$.9CQ29Y2QxbWpzZxbdJ3t.MX12MxDsLeSeEj4oX2FgMyczZiyBu92', '0066662222', '', '', '', '2025-12-15 15:45:46'),
(3, 'admin', 'admin', 'admin@gmail.com', 'admin', '0023568748674', 'WALIA', 'NDJAMENA', NULL, '2025-12-15 17:46:40');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id_commande` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `date_commande` timestamp NOT NULL DEFAULT current_timestamp(),
  `montant_total` decimal(10,2) NOT NULL,
  `statut` enum('en_attente','validee','expediee','livree','annulee') DEFAULT 'en_attente',
  `paiement_effectue` tinyint(1) DEFAULT 0,
  `adresse_livraison` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id_commande`, `id_client`, `date_commande`, `montant_total`, `statut`, `paiement_effectue`, `adresse_livraison`) VALUES
(6, 2, '2025-12-15 21:27:15', 179.98, 'validee', 0, 'kjh');

-- --------------------------------------------------------

--
-- Structure de la table `lignecommandes`
--

CREATE TABLE `lignecommandes` (
  `id_ligne` int(11) NOT NULL,
  `id_commande` int(11) NOT NULL,
  `id_article` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `lignecommandes`
--

INSERT INTO `lignecommandes` (`id_ligne`, `id_commande`, `id_article`, `quantite`, `prix_unitaire`) VALUES
(9, 6, 15, 1, 89.99),
(10, 6, 3, 1, 89.99);

-- --------------------------------------------------------

--
-- Structure de la table `paiements`
--

CREATE TABLE `paiements` (
  `id_paiement` int(11) NOT NULL,
  `id_commande` int(11) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `methode_paiement` varchar(50) DEFAULT 'carte_bancaire',
  `statut_paiement` enum('en_attente','reussi','echoue','rembourse') DEFAULT 'en_attente',
  `date_paiement` timestamp NOT NULL DEFAULT current_timestamp(),
  `derniers_chiffres` varchar(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id_article`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_prix` (`prix`);

--
-- Index pour la table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id_client`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_clients_email` (`email`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id_commande`),
  ADD KEY `idx_client` (`id_client`),
  ADD KEY `idx_date` (`date_commande`);

--
-- Index pour la table `lignecommandes`
--
ALTER TABLE `lignecommandes`
  ADD PRIMARY KEY (`id_ligne`),
  ADD KEY `idx_commande` (`id_commande`),
  ADD KEY `idx_article` (`id_article`);

--
-- Index pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD PRIMARY KEY (`id_paiement`),
  ADD KEY `idx_commande` (`id_commande`),
  ADD KEY `idx_statut` (`statut_paiement`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `articles`
--
ALTER TABLE `articles`
  MODIFY `id_article` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id_client` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id_commande` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `lignecommandes`
--
ALTER TABLE `lignecommandes`
  MODIFY `id_ligne` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `paiements`
--
ALTER TABLE `paiements`
  MODIFY `id_paiement` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id_client`) ON DELETE CASCADE;

--
-- Contraintes pour la table `lignecommandes`
--
ALTER TABLE `lignecommandes`
  ADD CONSTRAINT `lignecommandes_ibfk_1` FOREIGN KEY (`id_commande`) REFERENCES `commandes` (`id_commande`) ON DELETE CASCADE,
  ADD CONSTRAINT `lignecommandes_ibfk_2` FOREIGN KEY (`id_article`) REFERENCES `articles` (`id_article`) ON DELETE CASCADE;

--
-- Contraintes pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD CONSTRAINT `paiements_ibfk_1` FOREIGN KEY (`id_commande`) REFERENCES `commandes` (`id_commande`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
