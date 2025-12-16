<?php
// ================================================
// PAGE DE VALIDATION ET HISTORIQUE DES COMMANDES
// Fichier : commandes.php
// ================================================

require_once 'config.php';

// Vérifier que l'utilisateur est connecté
if (!estConnecte()) {
    rediriger('connexion.php?redirect=commandes.php', 'Vous devez être connecté pour accéder à cette page.', 'warning');
}

// ================================================
// TRAITEMENT DE LA VALIDATION DE COMMANDE
// ================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider_commande'])) {
    
    // Vérifier que le panier n'est pas vide
    if (empty($_SESSION['panier'])) {
        rediriger('panier.php', 'Votre panier est vide.', 'error');
    }
    
    // Récupérer l'adresse de livraison
    $adresse_livraison = securiser($_POST['adresse_livraison'] ?? '');
    
    if (empty($adresse_livraison)) {
        $erreur_commande = "L'adresse de livraison est obligatoire.";
    } else {
        
        try {
            // Démarrer une transaction pour assurer la cohérence des données
            $pdo->beginTransaction();
            
            // Calculer le montant total
            $montant_total = 0;
            foreach ($_SESSION['panier'] as $item) {
                $montant_total += $item['prix'] * $item['quantite'];
            }
            
            // Insérer la commande principale
            $sql = "INSERT INTO commandes (id_client, montant_total, adresse_livraison, statut) 
                    VALUES (:id_client, :montant_total, :adresse_livraison, 'en_attente')";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'id_client' => $_SESSION['id_client'],
                'montant_total' => $montant_total,
                'adresse_livraison' => $adresse_livraison
            ]);
            
            // Récupérer l'ID de la commande créée
            $id_commande = $pdo->lastInsertId();
            
            // Insérer les lignes de commande et mettre à jour le stock
            foreach ($_SESSION['panier'] as $id_article => $item) {
                
                // Vérifier le stock disponible
                $sql = "SELECT stock FROM articles WHERE id_article = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['id' => $id_article]);
                $article = $stmt->fetch();
                
                if (!$article || $article['stock'] < $item['quantite']) {
                    // Annuler la transaction si stock insuffisant
                    $pdo->rollBack();
                    $erreur_commande = "Stock insuffisant pour " . $item['nom'];
                    break;
                }
                
                // Insérer la ligne de commande
                $sql = "INSERT INTO lignecommandes (id_commande, id_article, quantite, prix_unitaire) 
                        VALUES (:id_commande, :id_article, :quantite, :prix_unitaire)";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'id_commande' => $id_commande,
                    'id_article' => $id_article,
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix']
                ]);
                
                // Mettre à jour le stock
                $sql = "UPDATE articles SET stock = stock - :quantite WHERE id_article = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'quantite' => $item['quantite'],
                    'id' => $id_article
                ]);
            }
            
            // Si tout s'est bien passé, valider la transaction
            if (!isset($erreur_commande)) {
                $pdo->commit();
                
                // Vider le panier
                $_SESSION['panier'] = [];
                
                // Rediriger avec message de succès
                rediriger('commandes.php', 'Votre commande n°' . $id_commande . ' a été validée avec succès !', 'success');
            }
            
        } catch (PDOException $e) {
            // En cas d'erreur, annuler la transaction
            $pdo->rollBack();
            $erreur_commande = "Une erreur est survenue lors de la validation de votre commande.";
        }
    }
}

// ================================================
// RÉCUPÉRATION DE L'HISTORIQUE DES COMMANDES
// ================================================

$sql = "SELECT * FROM commandes WHERE id_client = :id_client ORDER BY date_commande DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id_client' => $_SESSION['id_client']]);
$commandes = $stmt->fetchAll();

// Récupérer l'adresse du client pour pré-remplir le formulaire
$sql = "SELECT adresse, ville, code_postal FROM clients WHERE id_client = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $_SESSION['id_client']]);
$client = $stmt->fetch();

$adresse_complete = '';
if ($client && !empty($client['adresse'])) {
    $adresse_complete = $client['adresse'];
    if (!empty($client['ville'])) {
        $adresse_complete .= ', ' . $client['ville'];
    }
    if (!empty($client['code_postal'])) {
        $adresse_complete .= ' ' . $client['code_postal'];
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Commandes - Ma Boutique</title>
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
                    <a href="commandes.php">Mes commandes</a>
                    <a href="deconnexion.php">Déconnexion</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="container">
        <h2>Mes Commandes</h2>

        <?php afficherMessage(); ?>
        
        <?php if (isset($erreur_commande)): ?>
            <div class="message message-error"><?php echo $erreur_commande; ?></div>
        <?php endif; ?>

        <!-- Section : Valider le panier -->
        <?php if (!empty($_SESSION['panier'])): ?>
            <div class="order-validation">
                <h3>🛍️ Valider ma commande</h3>
                
                <!-- Récapitulatif du panier -->
                <div class="order-summary-box">
                    <h4>Récapitulatif de votre panier</h4>
                    <table class="mini-cart-table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Prix</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total = 0;
                            foreach ($_SESSION['panier'] as $item): 
                                $total += $item['prix'] * $item['quantite'];
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['nom']); ?></td>
                                    <td><?php echo $item['quantite']; ?></td>
                                    <td><?php echo number_format($item['prix'] * $item['quantite'], 2, ',', ' '); ?> €</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="2"><strong>Total</strong></td>
                                <td><strong><?php echo number_format($total, 2, ',', ' '); ?> €</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Formulaire de validation -->
                <form method="POST" action="" class="order-form">
                    <div class="form-group">
                        <label for="adresse_livraison">Adresse de livraison *</label>
                        <textarea id="adresse_livraison" 
                                  name="adresse_livraison" 
                                  rows="3" 
                                  required
                                  placeholder="Entrez votre adresse complète de livraison"><?php echo htmlspecialchars($adresse_complete); ?></textarea>
                        <small>Indiquez l'adresse complète (rue, ville, code postal)</small>
                    </div>

                    <div class="form-actions">
                        <a href="panier.php" class="btn btn-secondary">← Modifier le panier</a>
                        <button type="submit" name="valider_commande" class="btn btn-success">
                            Confirmer la commande
                        </button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="no-order-validation">
                <p>Votre panier est vide. Ajoutez des articles pour passer commande.</p>
                <a href="index.php" class="btn btn-primary">Découvrir nos produits</a>
            </div>
        <?php endif; ?>

        <!-- Section : Historique des commandes -->
        <div class="order-history">
            <h3>📋 Historique de mes commandes</h3>

            <?php if (count($commandes) > 0): ?>
                <?php foreach ($commandes as $commande): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-info">
                                <h4>Commande n°<?php echo $commande['id_commande']; ?></h4>
                                <p class="order-date">
                                    <?php 
                                    $date = new DateTime($commande['date_commande']);
                                    echo $date->format('d/m/Y à H:i');
                                    ?>
                                </p>
                            </div>
                            <div class="order-status">
                                <?php
                                $statut_class = '';
                                $statut_texte = '';
                                
                                switch($commande['statut']) {
                                    case 'en_attente':
                                        $statut_class = 'status-pending';
                                        $statut_texte = 'En attente';
                                        break;
                                    case 'validee':
                                        $statut_class = 'status-validated';
                                        $statut_texte = 'Validée';
                                        break;
                                    case 'expediee':
                                        $statut_class = 'status-shipped';
                                        $statut_texte = 'Expédiée';
                                        break;
                                    case 'livree':
                                        $statut_class = 'status-delivered';
                                        $statut_texte = 'Livrée';
                                        break;
                                    case 'annulee':
                                        $statut_class = 'status-cancelled';
                                        $statut_texte = 'Annulée';
                                        break;
                                }
                                ?>
                                <span class="status-badge <?php echo $statut_class; ?>">
                                    <?php echo $statut_texte; ?>
                                </span>
                            </div>
                        </div>

                        <div class="order-details">
                            <p><strong>Montant total :</strong> <?php echo number_format($commande['montant_total'], 2, ',', ' '); ?> €</p>
                            <p><strong>Adresse de livraison :</strong> <?php echo nl2br(htmlspecialchars($commande['adresse_livraison'])); ?></p>
                        </div>

                        <!-- Détails des articles -->
                        <div class="order-items">
                            <h5>Articles commandés :</h5>
                            <?php
                            // Récupérer les lignes de la commande
                            $sql = "SELECT lc.*, a.nom, a.image 
                                    FROM lignecommandes lc 
                                    JOIN articles a ON lc.id_article = a.id_article 
                                    WHERE lc.id_commande = :id_commande";
                            $stmt = $pdo->prepare($sql);
                            $stmt->execute(['id_commande' => $commande['id_commande']]);
                            $lignes = $stmt->fetchAll();
                            ?>

                            <ul class="order-items-list">
                                <?php foreach ($lignes as $ligne): ?>
                                    <li>
                                        <div class="order-item">
                                            <?php if (!empty($ligne['image']) && file_exists($ligne['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($ligne['image']); ?>" alt="<?php echo htmlspecialchars($ligne['nom']); ?>">
                                            <?php else: ?>
                                                <img src="images/placeholder.jpg" alt="Image">
                                            <?php endif; ?>
                                            <div class="order-item-info">
                                                <strong><?php echo htmlspecialchars($ligne['nom']); ?></strong>
                                                <span>Quantité : <?php echo $ligne['quantite']; ?> × <?php echo number_format($ligne['prix_unitaire'], 2, ',', ' '); ?> €</span>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-orders">
                    <p>Vous n'avez pas encore passé de commande.</p>
                    <a href="index.php" class="btn btn-primary">Commencer mes achats</a>
                </div>
            <?php endif; ?>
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