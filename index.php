<?php
// ================================================
// PAGE D'ACCUEIL AVEC PAGINATION
// Fichier : index.php (VERSION AMÉLIORÉE)
// ================================================

require_once 'config.php';

// ================================================
// CONFIGURATION DE LA PAGINATION ET DU TRI
// ================================================

$articles_par_page = 12; // Nombre d'articles par page

// Récupérer la page actuelle (par défaut 1)
$page_actuelle = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page_actuelle < 1) {
    $page_actuelle = 1;
}

// Récupérer le type de tri
$tri = isset($_GET['tri']) ? $_GET['tri'] : 'recent';

// Définir l'ordre SQL selon le tri choisi
switch($tri) {
    case 'prix_asc':
        $order_by = "prix ASC";
        break;
    case 'prix_desc':
        $order_by = "prix DESC";
        break;
    case 'nom':
        $order_by = "nom ASC";
        break;
    case 'populaire':
        $order_by = "vues DESC";
        break;
    case 'recent':
    default:
        $order_by = "date_ajout DESC";
        break;
}

// Calculer l'offset (point de départ)
$offset = ($page_actuelle - 1) * $articles_par_page;

// ================================================
// COMPTER LE NOMBRE TOTAL D'ARTICLES
// ================================================

$sql_count = "SELECT COUNT(*) FROM articles WHERE stock > 0";
$total_articles = $pdo->query($sql_count)->fetchColumn();

// Calculer le nombre total de pages
$total_pages = ceil($total_articles / $articles_par_page);

// ================================================
// RÉCUPÉRER LES ARTICLES DE LA PAGE ACTUELLE
// ================================================

$sql = "SELECT * FROM articles WHERE stock > 0 ORDER BY $order_by LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':limit', $articles_par_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$articles = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique en ligne - Accueil</title>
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

    <!-- Contenu principal -->
    <main class="container">
        <div class="page-header">
            <div class="page-title-section">
                <h2>Nos Produits</h2>
                <p class="articles-count">
                    <?php echo $total_articles; ?> article<?php echo $total_articles > 1 ? 's' : ''; ?> disponible<?php echo $total_articles > 1 ? 's' : ''; ?>
                    <?php if ($total_pages > 1): ?>
                        - Page <?php echo $page_actuelle; ?> sur <?php echo $total_pages; ?>
                    <?php endif; ?>
                </p>
            </div>

            <!-- Sélecteur de tri -->
            <div class="sort-selector">
                <form method="GET" action="index.php" id="sortForm">
                    <label for="tri">Trier par :</label>
                    <select name="tri" id="tri" onchange="this.form.submit()">
                        <option value="recent" <?php echo $tri === 'recent' ? 'selected' : ''; ?>>➕ Plus récents</option>
                        <option value="populaire" <?php echo $tri === 'populaire' ? 'selected' : ''; ?>>🔥 Plus populaires</option>
                        <option value="prix_asc" <?php echo $tri === 'prix_asc' ? 'selected' : ''; ?>>💰 Prix croissant</option>
                        <option value="prix_desc" <?php echo $tri === 'prix_desc' ? 'selected' : ''; ?>>💎 Prix décroissant</option>
                        <option value="nom" <?php echo $tri === 'nom' ? 'selected' : ''; ?>>🔤 Nom (A-Z)</option>
                    </select>
                    <!-- Conserver la page actuelle lors du tri -->
                    <input type="hidden" name="page" value="<?php echo $page_actuelle; ?>">
                </form>
            </div>
        </div>
        
        <?php afficherMessage(); ?>

        <!-- Grille des articles -->
        <div class="articles-grid">
            <?php if (count($articles) > 0): ?>
                <?php foreach ($articles as $article): ?>
                    <div class="article-card">
                        <!-- Image du produit -->
                        <div class="article-image">
                            <?php if (!empty($article['image']) && file_exists($article['image'])): ?>
                                <img src="<?php echo htmlspecialchars($article['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($article['nom']); ?>">
                            <?php else: ?>
                                <img src="images/placeholder.jpg" 
                                     alt="Image non disponible">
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
                                <div class="article-meta">
                                    <p class="article-stock">
                                        Stock : <?php echo $article['stock']; ?>
                                    </p>
                                    <p class="article-views">
                                        👁️ <?php echo number_format($article['vues'], 0, ',', ' '); ?>
                                    </p>
                                </div>
                            </div>

                            <a href="catalogue.php?id=<?php echo $article['id_article']; ?>" 
                               class="btn btn-primary">
                                Voir le produit
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-products">Aucun produit disponible pour le moment.</p>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <!-- Bouton Précédent -->
                <?php if ($page_actuelle > 1): ?>
                    <a href="index.php?page=<?php echo $page_actuelle - 1; ?>&tri=<?php echo $tri; ?>" class="pagination-btn">
                        ← Précédent
                    </a>
                <?php else: ?>
                    <span class="pagination-btn disabled">← Précédent</span>
                <?php endif; ?>

                <!-- Numéros de page -->
                <div class="pagination-numbers">
                    <?php
                    // Afficher un maximum de 7 numéros de page
                    $debut = max(1, $page_actuelle - 3);
                    $fin = min($total_pages, $page_actuelle + 3);
                    
                    // Première page
                    if ($debut > 1) {
                        echo '<a href="index.php?page=1&tri=' . $tri . '" class="pagination-number">1</a>';
                        if ($debut > 2) {
                            echo '<span class="pagination-dots">...</span>';
                        }
                    }
                    
                    // Pages du milieu
                    for ($i = $debut; $i <= $fin; $i++) {
                        if ($i == $page_actuelle) {
                            echo '<span class="pagination-number active">' . $i . '</span>';
                        } else {
                            echo '<a href="index.php?page=' . $i . '&tri=' . $tri . '" class="pagination-number">' . $i . '</a>';
                        }
                    }
                    
                    // Dernière page
                    if ($fin < $total_pages) {
                        if ($fin < $total_pages - 1) {
                            echo '<span class="pagination-dots">...</span>';
                        }
                        echo '<a href="index.php?page=' . $total_pages . '&tri=' . $tri . '" class="pagination-number">' . $total_pages . '</a>';
                    }
                    ?>
                </div>

                <!-- Bouton Suivant -->
                <?php if ($page_actuelle < $total_pages): ?>
                    <a href="index.php?page=<?php echo $page_actuelle + 1; ?>&tri=<?php echo $tri; ?>" class="pagination-btn">
                        Suivant →
                    </a>
                <?php else: ?>
                    <span class="pagination-btn disabled">Suivant →</span>
                <?php endif; ?>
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