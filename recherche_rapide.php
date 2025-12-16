<?php
// ================================================
// PAGE DE RECHERCHE RAPIDE PAR NOM
// Fichier : recherche_rapide.php
// ================================================

require_once 'config.php';

// Récupérer le terme de recherche
$terme = isset($_GET['q']) ? securiser($_GET['q']) : '';

$articles = [];
$recherche_effectuee = false;

// ================================================
// TRAITEMENT DE LA RECHERCHE
// ================================================

if (!empty($terme)) {
    $recherche_effectuee = true;
    
    // Rechercher dans le nom et la description des articles
    $sql = "SELECT * FROM articles 
            WHERE (nom LIKE :terme1 OR description LIKE :terme2) 
            AND stock > 0 
            ORDER BY nom ASC";
    
    $stmt = $pdo->prepare($sql);
    $terme_like = "%$terme%";
    $stmt->execute([
        'terme1' => $terme_like,
        'terme2' => $terme_like
    ]);
    $articles = $stmt->fetchAll();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche : <?php echo htmlspecialchars($terme); ?> - Ma Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- En-tête du site -->
    <header>
        <div class="container">
            <div class="header-content">
                <h1>🛒 Ma Boutique</h1>
                
                <!-- Barre de recherche rapide -->
                <form method="GET" action="recherche_rapide.php" class="search-bar">
                    <input type="text" 
                           name="q" 
                           placeholder="Rechercher un produit..." 
                           value="<?php echo htmlspecialchars($terme); ?>"
                           required
                           autocomplete="off">
                    <button type="submit" class="search-btn">🔍</button>
                </form>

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

    <!-- Contenu principal -->
    <main class="container">
        <?php if ($recherche_effectuee): ?>
            <div class="search-results">
                <h2>🔍 Résultats pour "<?php echo htmlspecialchars($terme); ?>"</h2>
                <p class="results-count">
                    <?php echo count($articles); ?> résultat<?php echo count($articles) > 1 ? 's' : ''; ?> trouvé<?php echo count($articles) > 1 ? 's' : ''; ?>
                </p>

                <?php if (count($articles) > 0): ?>
                    <div class="articles-grid">
                        <?php foreach ($articles as $article): ?>
                            <div class="article-card">
                                <!-- Image du produit -->
                                <div class="article-image">
                                    <?php if (!empty($article['image']) && file_exists($article['image'])): ?>
                                        <img src="<?php echo htmlspecialchars($article['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($article['nom']); ?>">
                                    <?php else: ?>
                                        <img src="images/placeholder.jpg" alt="Image non disponible">
                                    <?php endif; ?>
                                </div>

                                <!-- Informations du produit -->
                                <div class="article-info">
                                    <h3>
                                        <?php 
                                        // Mettre en évidence le terme recherché
                                        $nom = htmlspecialchars($article['nom']);
                                        $nom_highlight = str_ireplace($terme, '<mark>' . $terme . '</mark>', $nom);
                                        echo $nom_highlight;
                                        ?>
                                    </h3>
                                    
                                    <p class="article-type">
                                        <?php echo htmlspecialchars($article['type']); ?>
                                    </p>
                                    
                                    <p class="article-description">
                                        <?php 
                                        $description = htmlspecialchars($article['description']);
                                        // Mettre en évidence le terme dans la description
                                        $description_highlight = str_ireplace($terme, '<mark>' . $terme . '</mark>', $description);
                                        echo strlen($description) > 100 
                                            ? substr($description_highlight, 0, 150) . '...' 
                                            : $description_highlight;
                                        ?>
                                    </p>
                                    
                                    <div class="article-footer">
                                        <p class="article-prix">
                                            <?php echo number_format($article['prix'], 2, ',', ' '); ?> €
                                        </p>
                                        <p class="article-stock">
                                            Stock : <?php echo $article['stock']; ?>
                                        </p>
                                    </div>

                                    <a href="catalogue.php?id=<?php echo $article['id_article']; ?>" 
                                       class="btn btn-primary">
                                        Voir le produit
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <h3>😕 Aucun résultat trouvé</h3>
                        <p>Aucun article ne correspond à votre recherche "<strong><?php echo htmlspecialchars($terme); ?></strong>"</p>
                        
                        <div class="search-suggestions">
                            <h4>💡 Suggestions :</h4>
                            <ul>
                                <li>Vérifiez l'orthographe</li>
                                <li>Essayez des mots-clés plus généraux</li>
                                <li>Essayez avec moins de mots</li>
                            </ul>
                        </div>

                        <a href="index.php" class="btn btn-primary">Voir tous les produits</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="search-prompt">
                <h2>🔍 Recherche rapide</h2>
                <p>Utilisez la barre de recherche ci-dessus pour trouver un produit par son nom.</p>
                
                <div class="popular-searches">
                    <h3>Recherches populaires :</h3>
                    <div class="search-tags">
                        <a href="recherche_rapide.php?q=laptop" class="search-tag">Laptop</a>
                        <a href="recherche_rapide.php?q=casque" class="search-tag">Casque</a>
                        <a href="recherche_rapide.php?q=smartphone" class="search-tag">Smartphone</a>
                        <a href="recherche_rapide.php?q=clavier" class="search-tag">Clavier</a>
                        <a href="recherche_rapide.php?q=USB" class="search-tag">USB</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <!-- Pied de page -->
    <footer>
        <div class="container">
            <p>&copy; 2025 Ma Boutique - Projet ENASTIC</p>
        </div>
    </footer>
</body>
</html>