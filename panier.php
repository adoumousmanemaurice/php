<?php
// ================================================
// PAGE DE GESTION DU PANIER
// Fichier : panier.php
// ================================================

require_once 'config.php';

// ================================================
// TRAITEMENT DES ACTIONS SUR LE PANIER
// ================================================

// Action : Supprimer un article du panier
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    if (isset($_SESSION['panier'][$id])) {
        unset($_SESSION['panier'][$id]);
        rediriger('panier.php', 'Article supprimé du panier.', 'success');
    }
}

// Action : Vider tout le panier
if (isset($_GET['action']) && $_GET['action'] === 'vider') {
    $_SESSION['panier'] = [];
    rediriger('panier.php', 'Votre panier a été vidé.', 'success');
}

// Action : Mettre à jour les quantités
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_panier'])) {
    $erreurs = [];
    
    foreach ($_POST['quantite'] as $id => $qte) {
        $id = (int)$id;
        $qte = (int)$qte;
        
        // Vérifier que l'article existe dans le panier
        if (!isset($_SESSION['panier'][$id])) {
            continue;
        }
        
        // Vérifier la quantité
        if ($qte <= 0) {
            // Supprimer si quantité = 0
            unset($_SESSION['panier'][$id]);
        } else {
            // Vérifier le stock disponible
            $sql = "SELECT stock FROM articles WHERE id_article = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id]);
            $article = $stmt->fetch();
            
            if ($article && $qte <= $article['stock']) {
                $_SESSION['panier'][$id]['quantite'] = $qte;
            } else {
                $erreurs[] = "Stock insuffisant pour " . $_SESSION['panier'][$id]['nom'];
            }
        }
    }
    
    if (empty($erreurs)) {
        rediriger('panier.php', 'Panier mis à jour avec succès.', 'success');
    } else {
        $message_erreur = implode('<br>', $erreurs);
    }
}

// Calculer le total du panier
$total = 0;
foreach ($_SESSION['panier'] as $item) {
    $total += $item['prix'] * $item['quantite'];
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - Ma Boutique</title>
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
        <h2>Mon Panier</h2>

        <!-- Messages -->
        <?php afficherMessage(); ?>
        
        <?php if (isset($message_erreur)): ?>
            <div class="message message-error"><?php echo $message_erreur; ?></div>
        <?php endif; ?>

        <?php if (empty($_SESSION['panier'])): ?>
            <!-- Panier vide -->
            <div class="empty-cart">
                <img src="images/empty-cart.svg" alt="Panier vide" style="width: 200px; opacity: 0.5;">
                <h3>Votre panier est vide</h3>
                <p>Découvrez nos produits et ajoutez-les à votre panier !</p>
                <a href="index.php" class="btn btn-primary">Découvrir nos produits</a>
            </div>
        <?php else: ?>
            <!-- Tableau du panier -->
            <form method="POST" action="">
                <div class="cart-table-container">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['panier'] as $id => $item): ?>
                                <tr>
                                    <!-- Image et nom du produit -->
                                    <td class="cart-product">
                                        <div class="cart-product-info">
                                            <?php if (!empty($item['image']) && file_exists($item['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                                     alt="<?php echo htmlspecialchars($item['nom']); ?>">
                                            <?php else: ?>
                                                <img src="images/placeholder.jpg" alt="Image">
                                            <?php endif; ?>
                                            <div>
                                                <strong><?php echo htmlspecialchars($item['nom']); ?></strong>
                                                <br>
                                                <a href="catalogue.php?id=<?php echo $item['id']; ?>" class="view-product">
                                                    Voir le produit
                                                </a>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Prix unitaire -->
                                    <td class="cart-price">
                                        <?php echo number_format($item['prix'], 2, ',', ' '); ?> €
                                    </td>

                                    <!-- Quantité -->
                                    <td class="cart-quantity">
                                        <input type="number" 
                                               name="quantite[<?php echo $id; ?>]" 
                                               value="<?php echo $item['quantite']; ?>" 
                                               min="0" 
                                               class="quantity-input">
                                    </td>

                                    <!-- Total ligne -->
                                    <td class="cart-total">
                                        <strong>
                                            <?php echo number_format($item['prix'] * $item['quantite'], 2, ',', ' '); ?> €
                                        </strong>
                                    </td>

                                    <!-- Supprimer -->
                                    <td class="cart-action">
                                        <a href="panier.php?action=supprimer&id=<?php echo $id; ?>" 
                                           class="btn-delete"
                                           onclick="return confirm('Voulez-vous vraiment supprimer cet article ?');">
                                            🗑️
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Actions du panier -->
                <div class="cart-actions">
                    <div class="cart-actions-left">
                        <button type="submit" name="update_panier" class="btn btn-secondary">
                            Mettre à jour le panier
                        </button>
                        <a href="panier.php?action=vider" 
                           class="btn btn-danger"
                           onclick="return confirm('Voulez-vous vraiment vider votre panier ?');">
                            Vider le panier
                        </a>
                    </div>
                    
                    <div class="cart-actions-right">
                        <a href="index.php" class="btn btn-secondary">
                            ← Continuer mes achats
                        </a>
                    </div>
                </div>

                <!-- Total et validation -->
                <div class="cart-summary">
                    <h3>Résumé de la commande</h3>
                    
                    <div class="summary-line">
                        <span>Sous-total</span>
                        <span><?php echo number_format($total, 2, ',', ' '); ?> €</span>
                    </div>
                    
                    <div class="summary-line">
                        <span>Frais de livraison</span>
                        <span>Gratuit</span>
                    </div>
                    
                    <div class="summary-line summary-total">
                        <span>Total</span>
                        <span><?php echo number_format($total, 2, ',', ' '); ?> €</span>
                    </div>

                    <?php if (estConnecte()): ?>
                        <a href="paiement.php" class="btn btn-success btn-checkout">
                            Procéder au paiement →
                        </a>
                    <?php else: ?>
                        <div class="login-notice">
                            <p>Vous devez être connecté pour passer commande</p>
                            <a href="connexion.php?redirect=paiement.php" class="btn btn-primary">
                                Se connecter
                            </a>
                            <a href="inscription.php" class="btn btn-secondary">
                                Créer un compte
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </form>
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