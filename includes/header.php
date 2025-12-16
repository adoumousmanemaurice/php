<?php
// ================================================
// HEADER RÉUTILISABLE AVEC BARRE DE RECHERCHE
// Fichier : includes/header.php
// À inclure dans chaque page avec : include 'includes/header.php';
// ================================================
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Ma Boutique'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- En-tête du site -->
    <header>
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <div class="header-logo">
                    <a href="index.php">
                        <h1>🛒 Ma Boutique</h1>
                    </a>
                </div>
                
                <!-- Barre de recherche rapide -->
                <form method="GET" action="recherche_rapide.php" class="search-bar">
                    <input type="text" 
                           name="q" 
                           placeholder="Rechercher un produit..." 
                           value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
                           required
                           autocomplete="off">
                    <button type="submit" class="search-btn" title="Rechercher">🔍</button>
                </form>

                <!-- Navigation -->
                <nav>
                    <a href="index.php">Accueil</a>
                    <a href="recherche.php">Recherche</a>
                    <a href="tri.php">Catégories</a>
                    <a href="panier.php">Panier 
                        <?php 
                        $nbArticles = count($_SESSION['panier']);
                        if ($nbArticles > 0) {
                            echo "<span class='badge'>$nbArticles</span>";
                        }
                        ?>
                    </a>
                    <?php if (estConnecte()): ?>
                        <a href="commandes.php">Mes commandes</a>
                        <a href="deconnexion.php">Déconnexion</a>
                    <?php else: ?>
                        <a href="connexion.php">Connexion</a>
                        <a href="inscription.php">Inscription</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>