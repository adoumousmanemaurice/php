<?php
// ================================================
// PAGE DE TRI PAR CATÉGORIE/TYPE
// Fichier : tri.php
// ================================================

require_once 'config.php';

// Récupérer toutes les catégories disponibles (types uniques)
$sql = "SELECT DISTINCT type FROM articles WHERE stock > 0 AND type IS NOT NULL ORDER BY type ASC";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Variable pour stocker la catégorie sélectionnée
$categorie_selectionnee = isset($_GET['type']) ? securiser($_GET['type']) : '';
$articles = [];
$tri_effectue = false;

// ================================================
// TRAITEMENT DU TRI
// ================================================

if (isset($_GET['filtrer']) && !empty($categorie_selectionnee)) {
    $tri_effectue = true;
    
    // Récupérer les articles de la catégorie sélectionnée
    $sql = "SELECT * FROM articles WHERE type = :type AND stock > 0 ORDER BY nom ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['type' => $categorie_selectionnee]);
    $articles = $stmt->fetchAll();
}

// Compter le nombre d'articles par catégorie
$sql = "SELECT type, COUNT(*) as nb_articles 
        FROM articles 
        WHERE stock > 0 AND type IS NOT NULL 
        GROUP BY type 
        ORDER BY type ASC";
$stmt = $pdo->query($sql);
$stats_categories = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories - Ma Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- En-tête du site -->
    <header>
        <div class="container">
            <div class="header-content">
                <h1>🛒 Ma Boutique</h1>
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
        <h2>📂 Parcourir par Catégories</h2>

        <?php afficherMessage(); ?>

        <div class="filter-layout">
            <!-- Sidebar des catégories -->
            <aside class="categories-sidebar">
                <h3>Catégories</h3>
                
                <div class="categories-list">
                    <!-- Toutes les catégories -->
                    <a href="index.php" class="category-item <?php echo empty($categorie_selectionnee) ? 'active' : ''; ?>">
                        <span class="category-name">🏠 Tous les produits</span>
                        <span class="category-count">
                            <?php 
                            $sql = "SELECT COUNT(*) FROM articles WHERE stock > 0";
                            echo $pdo->query($sql)->fetchColumn();
                            ?>
                        </span>
                    </a>

                    <?php foreach ($categories as $cat): ?>
                        <a href="tri.php?type=<?php echo urlencode($cat); ?>&filtrer=1" 
                           class="category-item <?php echo $categorie_selectionnee === $cat ? 'active' : ''; ?>">
                            <span class="category-name">
                                <?php 
                                // Icônes selon la catégorie
                                $icone = '📦';
                                if (stripos($cat, 'informatique') !== false) $icone = '💻';
                                elseif (stripos($cat, 'téléphonie') !== false || stripos($cat, 'telephonie') !== false) $icone = '📱';
                                elseif (stripos($cat, 'audio') !== false) $icone = '🎧';
                                elseif (stripos($cat, 'wearable') !== false) $icone = '⌚';
                                
                                echo $icone . ' ' . htmlspecialchars($cat);
                                ?>
                            </span>
                            <span class="category-count">
                                <?php echo isset($stats_categories[$cat]) ? $stats_categories[$cat] : 0; ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>

                <!-- Formulaire de sélection (version mobile/alternative) -->
                <div class="category-select-form">
                    <form method="GET" action="">
                        <div class="form-group">
                            <label for="type">Choisir une catégorie :</label>
                            <select id="type" name="type" class="category-select">
                                <option value="">-- Toutes les catégories --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>" 
                                            <?php echo $categorie_selectionnee === $cat ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat); ?> 
                                        (<?php echo isset($stats_categories[$cat]) ? $stats_categories[$cat] : 0; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" name="filtrer" class="btn btn-primary btn-full">
                            Filtrer
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Contenu principal : résultats -->
            <div class="filter-content">
                <?php if ($tri_effectue): ?>
                    <div class="filter-results">
                        <div class="results-header">
                            <h3>
                                <?php echo count($articles); ?> article<?php echo count($articles) > 1 ? 's' : ''; ?> 
                                dans la catégorie : <strong><?php echo htmlspecialchars($categorie_selectionnee); ?></strong>
                            </h3>
                            <a href="tri.php" class="btn btn-secondary btn-small">
                                Réinitialiser
                            </a>
                        </div>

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
                                            <h3><?php echo htmlspecialchars($article['nom']); ?></h3>
                                            
                                            <p class="article-type">
                                                <?php echo htmlspecialchars($article['type']); ?>
                                            </p>
                                            
                                            <p class="article-description">
                                                <?php 
                                                $description = htmlspecialchars($article['description']);
                                                echo strlen($description) > 100 
                                                    ? substr($description, 0, 100) . '...' 
                                                    : $description;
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
                                <img src="images/no-results.svg" alt="Aucun résultat" style="width: 150px; opacity: 0.5;">
                                <h4>Aucun article dans cette catégorie</h4>
                                <p>Essayez une autre catégorie.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <!-- Vue d'ensemble de toutes les catégories -->
                    <div class="categories-overview">
                        <h3>📋 Toutes nos catégories</h3>
                        <p>Sélectionnez une catégorie pour voir les articles disponibles.</p>

                        <div class="categories-grid">
                            <?php foreach ($categories as $cat): ?>
                                <a href="tri.php?type=<?php echo urlencode($cat); ?>&filtrer=1" class="category-card">
                                    <div class="category-icon">
                                        <?php 
                                        $icone = '📦';
                                        if (stripos($cat, 'informatique') !== false) $icone = '💻';
                                        elseif (stripos($cat, 'téléphonie') !== false || stripos($cat, 'telephonie') !== false) $icone = '📱';
                                        elseif (stripos($cat, 'audio') !== false) $icone = '🎧';
                                        elseif (stripos($cat, 'wearable') !== false) $icone = '⌚';
                                        
                                        echo $icone;
                                        ?>
                                    </div>
                                    <h4><?php echo htmlspecialchars($cat); ?></h4>
                                    <p class="category-card-count">
                                        <?php echo isset($stats_categories[$cat]) ? $stats_categories[$cat] : 0; ?> 
                                        article<?php echo (isset($stats_categories[$cat]) && $stats_categories[$cat] > 1) ? 's' : ''; ?>
                                    </p>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Pied de page -->
    <footer>
        <div class="container">
            <p>&copy; 2025 Ma Boutique - Projet ENASTIC</p>
        </div>
    </footer>
</body>
</html>