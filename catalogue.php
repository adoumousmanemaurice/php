<?php
// ================================================
// PAGE DÉTAIL D'UN ARTICLE + AJOUT AU PANIER
// Fichier : catalogue.php
// ================================================

require_once 'config.php';

// Vérifier si un ID d'article est passé dans l'URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    rediriger('index.php', 'Article non trouvé.', 'error');
}

$id_article = (int)$_GET['id'];

// Récupérer les informations de l'article
$sql = "SELECT * FROM articles WHERE id_article = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id_article]);
$article = $stmt->fetch();

// Si l'article n'existe pas
if (!$article) {
    rediriger('index.php', 'Cet article n\'existe pas.', 'error');
}

// ================================================
// INCRÉMENTER LE COMPTEUR DE VUES
// ================================================

$sql_update_vues = "UPDATE articles SET vues = vues + 1 WHERE id_article = :id";
$stmt_vues = $pdo->prepare($sql_update_vues);
$stmt_vues->execute(['id' => $id_article]);

// Mettre à jour les vues dans la variable $article
$article['vues'] = $article['vues'] + 1;

// ================================================
// RÉCUPÉRER LES PRODUITS SIMILAIRES
// ================================================

// Récupérer 4 produits de la même catégorie (type), excluant l'article actuel
$sql_similaires = "SELECT * FROM articles 
                   WHERE type = :type 
                   AND id_article != :id 
                   AND stock > 0 
                   ORDER BY RAND() 
                   LIMIT 4";

$stmt_similaires = $pdo->prepare($sql_similaires);
$stmt_similaires->execute([
    'type' => $article['type'],
    'id' => $id_article
]);
$produits_similaires = $stmt_similaires->fetchAll();

// ================================================
// TRAITEMENT DE L'AJOUT AU PANIER
// ================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_panier'])) {
    
    // Récupérer et valider la quantité
    $quantite = isset($_POST['quantite']) ? (int)$_POST['quantite'] : 1;
    
    // Vérifications
    if ($quantite <= 0) {
        $erreur = "La quantité doit être supérieure à 0.";
    } elseif ($quantite > $article['stock']) {
        $erreur = "Stock insuffisant. Disponible : " . $article['stock'];
    } else {
        // Vérifier si l'article est déjà dans le panier
        if (isset($_SESSION['panier'][$id_article])) {
            // Vérifier que la quantité totale ne dépasse pas le stock
            $quantite_totale = $_SESSION['panier'][$id_article]['quantite'] + $quantite;
            
            if ($quantite_totale > $article['stock']) {
                $erreur = "Vous ne pouvez pas ajouter cette quantité. Stock disponible : " . $article['stock'];
            } else {
                // Augmenter la quantité
                $_SESSION['panier'][$id_article]['quantite'] += $quantite;
                $succes = "Quantité mise à jour dans le panier !";
            }
        } else {
            // Ajouter le nouvel article au panier
            $_SESSION['panier'][$id_article] = [
                'id' => $id_article,
                'nom' => $article['nom'],
                'prix' => $article['prix'],
                'quantite' => $quantite,
                'image' => $article['image']
            ];
            $succes = "Article ajouté au panier avec succès !";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['nom']); ?> - Ma Boutique</title>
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
        <!-- Fil d'Ariane -->
        <div class="breadcrumb">
            <a href="index.php">Accueil</a> &raquo; 
            <span><?php echo htmlspecialchars($article['nom']); ?></span>
        </div>

        <!-- Messages de succès ou d'erreur -->
        <?php if (isset($succes)): ?>
            <div class="message message-success"><?php echo $succes; ?></div>
        <?php endif; ?>
        
        <?php if (isset($erreur)): ?>
            <div class="message message-error"><?php echo $erreur; ?></div>
        <?php endif; ?>

        <!-- Détail de l'article -->
        <div class="product-detail">
            <!-- Image du produit -->
            <div class="product-image">
                <?php if (!empty($article['image']) && file_exists($article['image'])): ?>
                    <img src="<?php echo htmlspecialchars($article['image']); ?>" 
                         alt="<?php echo htmlspecialchars($article['nom']); ?>">
                <?php else: ?>
                    <img src="images/placeholder.jpg" alt="Image non disponible">
                <?php endif; ?>
            </div>

            <!-- Informations du produit -->
            <div class="product-info">
                <h2><?php echo htmlspecialchars($article['nom']); ?></h2>
                
                <p class="product-type">
                    Catégorie : <strong><?php echo htmlspecialchars($article['type']); ?></strong>
                </p>

                <p class="product-price">
                    <?php echo number_format($article['prix'], 2, ',', ' '); ?> €
                </p>

                <div class="product-stock">
                    <?php if ($article['stock'] > 0): ?>
                        <span class="stock-available">
                            ✓ En stock (<?php echo $article['stock']; ?> disponible<?php echo $article['stock'] > 1 ? 's' : ''; ?>)
                        </span>
                    <?php else: ?>
                        <span class="stock-unavailable">✗ Rupture de stock</span>
                    <?php endif; ?>
                </div>

                <!-- Compteur de vues -->
                <div class="product-views">
                    <span class="views-icon">👁️</span>
                    <span class="views-count"><?php echo number_format($article['vues'], 0, ',', ' '); ?></span>
                    <span class="views-text">vue<?php echo $article['vues'] > 1 ? 's' : ''; ?></span>
                </div>

                <div class="product-description">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($article['description'])); ?></p>
                </div>

                <!-- Formulaire d'ajout au panier -->
                <?php if ($article['stock'] > 0): ?>
                    <form method="POST" action="" class="add-to-cart-form">
                        <div class="quantity-selector">
                            <label for="quantite">Quantité :</label>
                            <input type="number" 
                                   id="quantite" 
                                   name="quantite" 
                                   value="1" 
                                   min="1" 
                                   max="<?php echo $article['stock']; ?>" 
                                   required>
                        </div>
                        
                        <button type="submit" name="ajouter_panier" class="btn btn-primary">
                            🛒 Ajouter au panier
                        </button>
                    </form>
                <?php else: ?>
                    <p class="out-of-stock-message">Ce produit n'est actuellement pas disponible.</p>
                <?php endif; ?>

                <!-- Bouton retour -->
                <a href="index.php" class="btn btn-secondary">← Retour aux produits</a>
            </div>
        </div>

        <!-- Section Produits similaires -->
        <?php if (count($produits_similaires) > 0): ?>
            <div class="similar-products-section">
                <h3>🔗 Produits similaires</h3>
                <p class="similar-products-subtitle">
                    Découvrez d'autres articles dans la catégorie <strong><?php echo htmlspecialchars($article['type']); ?></strong>
                </p>

                <div class="similar-products-grid">
                    <?php foreach ($produits_similaires as $produit): ?>
                        <div class="similar-product-card">
                            <!-- Image du produit -->
                            <div class="similar-product-image">
                                <?php if (!empty($produit['image']) && file_exists($produit['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($produit['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($produit['nom']); ?>">
                                <?php else: ?>
                                    <img src="images/placeholder.jpg" alt="Image non disponible">
                                <?php endif; ?>
                            </div>

                            <!-- Informations du produit -->
                            <div class="similar-product-info">
                                <h4><?php echo htmlspecialchars($produit['nom']); ?></h4>
                                
                                <p class="similar-product-price">
                                    <?php echo number_format($produit['prix'], 2, ',', ' '); ?> €
                                </p>

                                <div class="similar-product-meta">
                                    <span class="similar-product-stock">
                                        ✓ En stock
                                    </span>
                                    <span class="similar-product-views">
                                        👁️ <?php echo number_format($produit['vues'], 0, ',', ' '); ?>
                                    </span>
                                </div>

                                <a href="catalogue.php?id=<?php echo $produit['id_article']; ?>" 
                                   class="btn btn-primary btn-small">
                                    Voir le produit
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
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