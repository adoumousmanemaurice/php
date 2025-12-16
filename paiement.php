<?php
// ================================================
// PAGE DE PAIEMENT SIMULÉ
// Fichier : paiement.php
// ================================================

require_once 'config.php';

// Vérifier que l'utilisateur est connecté
if (!estConnecte()) {
    rediriger('connexion.php?redirect=paiement.php', 'Vous devez être connecté pour effectuer un paiement.', 'warning');
}

// Vérifier que le panier n'est pas vide
if (empty($_SESSION['panier'])) {
    rediriger('panier.php', 'Votre panier est vide.', 'error');
}

// Calculer le total
$total = 0;
foreach ($_SESSION['panier'] as $item) {
    $total += $item['prix'] * $item['quantite'];
}

// Récupérer l'adresse du client
$sql = "SELECT * FROM clients WHERE id_client = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $_SESSION['id_client']]);
$client = $stmt->fetch();

// ================================================
// TRAITEMENT DU PAIEMENT
// ================================================

$erreur = '';
$succes = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payer'])) {
    $numero_carte = securiser($_POST['numero_carte']);
    $nom_carte = securiser($_POST['nom_carte']);
    $expiration = securiser($_POST['expiration']);
    $cvv = securiser($_POST['cvv']);
    $adresse_livraison = securiser($_POST['adresse_livraison']);
    
    // Validation basique
    $erreurs = [];
    
    // Supprimer les espaces du numéro de carte
    $numero_carte = str_replace(' ', '', $numero_carte);
    
    if (empty($numero_carte) || strlen($numero_carte) !== 16 || !ctype_digit($numero_carte)) {
        $erreurs[] = "Numéro de carte invalide (16 chiffres requis).";
    }
    
    if (empty($nom_carte)) {
        $erreurs[] = "Nom sur la carte requis.";
    }
    
    if (empty($expiration) || !preg_match('/^(0[1-9]|1[0-2])\/[0-9]{2}$/', $expiration)) {
        $erreurs[] = "Date d'expiration invalide (format MM/AA).";
    }
    
    if (empty($cvv) || !preg_match('/^[0-9]{3,4}$/', $cvv)) {
        $erreurs[] = "CVV invalide (3 ou 4 chiffres).";
    }
    
    if (empty($adresse_livraison)) {
        $erreurs[] = "Adresse de livraison requise.";
    }
    
    // Vérifier l'expiration de la carte
    if (empty($erreurs)) {
        list($mois, $annee) = explode('/', $expiration);
        $date_expiration = "20" . $annee . "-" . $mois . "-01";
        if (strtotime($date_expiration) < time()) {
            $erreurs[] = "Carte expirée.";
        }
    }
    
    if (!empty($erreurs)) {
        $erreur = implode('<br>', $erreurs);
    } else {
        // SIMULATION : Accepter le paiement
        try {
            $pdo->beginTransaction();
            
            // Créer la commande
            $sql = "INSERT INTO commandes (id_client, montant_total, adresse_livraison, statut) 
                    VALUES (:id_client, :montant_total, :adresse_livraison, 'validee')";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'id_client' => $_SESSION['id_client'],
                'montant_total' => $total,
                'adresse_livraison' => $adresse_livraison
            ]);
            
            $id_commande = $pdo->lastInsertId();
            
            // Créer les lignes de commande et mettre à jour le stock
            foreach ($_SESSION['panier'] as $id_article => $item) {
                // Vérifier le stock
                $sql = "SELECT stock FROM articles WHERE id_article = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['id' => $id_article]);
                $article = $stmt->fetch();
                
                if (!$article || $article['stock'] < $item['quantite']) {
                    $pdo->rollBack();
                    $erreur = "Stock insuffisant pour " . $item['nom'];
                    break;
                }
                
                // Insérer ligne de commande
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
            
            if (empty($erreur)) {
                $pdo->commit();
                
                // Masquer les infos sensibles de la carte
                $carte_masquee = "****-****-****-" . substr($numero_carte, -4);
                
                // Vider le panier
                $_SESSION['panier'] = [];
                
                $succes = true;
            }
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreur = "Une erreur est survenue lors du paiement.";
        }
    }
}

$adresse_complete = '';
if ($client) {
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
    <title>Paiement sécurisé - Ma Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- En-tête du site -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="header-logo">
                    <a href="index.php">
                        <h1>🛒 Ma Boutique</h1>
                    </a>
                </div>
                
                <form method="GET" action="recherche_rapide.php" class="search-bar">
                    <input type="text" name="q" placeholder="Rechercher un produit..." required autocomplete="off">
                    <button type="submit" class="search-btn" title="Rechercher">🔍</button>
                </form>

                <nav>
                    <a href="index.php">Accueil</a>
                    <a href="panier.php">Panier</a>
                    <a href="commandes.php">Mes commandes</a>
                    <a href="deconnexion.php">Déconnexion</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="container">
        
        <?php if ($succes): ?>
            <!-- Page de confirmation -->
            <div class="payment-success">
                <div class="success-icon">✅</div>
                <h2>Paiement accepté !</h2>
                <p class="success-message">Votre commande #<?php echo $id_commande; ?> a été validée avec succès.</p>
                
                <div class="payment-details">
                    <h3>📋 Détails du paiement</h3>
                    <p><strong>Montant payé :</strong> <?php echo number_format($total, 2, ',', ' '); ?> €</p>
                    <p><strong>Carte utilisée :</strong> <?php echo $carte_masquee; ?></p>
                    <p><strong>Date :</strong> <?php echo date('d/m/Y à H:i'); ?></p>
                </div>

                <div class="success-actions">
                    <a href="commandes.php" class="btn btn-primary">Voir ma commande</a>
                    <a href="index.php" class="btn btn-secondary">Continuer mes achats</a>
                </div>
            </div>
            
        <?php else: ?>
            <!-- Formulaire de paiement -->
            <div class="payment-container">
                <div class="payment-header">
                    <h2>💳 Paiement sécurisé</h2>
                    <p>⚠️ <strong>SIMULATION :</strong> Aucun paiement réel ne sera effectué</p>
                </div>

                <?php if (!empty($erreur)): ?>
                    <div class="message message-error"><?php echo $erreur; ?></div>
                <?php endif; ?>

                <div class="payment-layout">
                    <!-- Formulaire de paiement -->
                    <div class="payment-form-section">
                        <form method="POST" action="" class="payment-form" id="paymentForm">
                            
                            <h3>💳 Informations de paiement</h3>
                            
                            <div class="form-group">
                                <label for="numero_carte">Numéro de carte *</label>
                                <input type="text" 
                                       id="numero_carte" 
                                       name="numero_carte" 
                                       placeholder="1234 5678 9012 3456"
                                       maxlength="19"
                                       required
                                       pattern="[0-9\s]{16,19}">
                                <small>16 chiffres (espaces autorisés)</small>
                            </div>

                            <div class="form-group">
                                <label for="nom_carte">Nom sur la carte *</label>
                                <input type="text" 
                                       id="nom_carte" 
                                       name="nom_carte" 
                                       placeholder="JEAN DUPONT"
                                       value="<?php echo strtoupper($client['prenom'] . ' ' . $client['nom']); ?>"
                                       required>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="expiration">Date d'expiration *</label>
                                    <input type="text" 
                                           id="expiration" 
                                           name="expiration" 
                                           placeholder="MM/AA"
                                           maxlength="5"
                                           required
                                           pattern="(0[1-9]|1[0-2])\/[0-9]{2}">
                                </div>

                                <div class="form-group">
                                    <label for="cvv">CVV *</label>
                                    <input type="text" 
                                           id="cvv" 
                                           name="cvv" 
                                           placeholder="123"
                                           maxlength="4"
                                           required
                                           pattern="[0-9]{3,4}">
                                </div>
                            </div>

                            <h3>📍 Adresse de livraison</h3>
                            
                            <div class="form-group">
                                <label for="adresse_livraison">Adresse complète *</label>
                                <textarea id="adresse_livraison" 
                                          name="adresse_livraison" 
                                          rows="3" 
                                          required><?php echo htmlspecialchars($adresse_complete); ?></textarea>
                            </div>

                            <div class="payment-test-cards">
                                <h4>🧪 Cartes de test :</h4>
                                <p><strong>N° :</strong> 4111111111111111 (Visa) | <strong>Exp :</strong> 12/25 | <strong>CVV :</strong> 123</p>
                                <p><strong>N° :</strong> 5555555555554444 (MC) | <strong>Exp :</strong> 12/25 | <strong>CVV :</strong> 456</p>
                            </div>

                            <button type="submit" name="payer" class="btn btn-success btn-full">
                                🔒 Payer <?php echo number_format($total, 2, ',', ' '); ?> €
                            </button>
                        </form>
                    </div>

                    <!-- Récapitulatif de la commande -->
                    <div class="order-summary-section">
                        <h3>📦 Récapitulatif</h3>
                        
                        <div class="summary-items">
                            <?php foreach ($_SESSION['panier'] as $item): ?>
                                <div class="summary-item">
                                    <span class="item-name"><?php echo htmlspecialchars($item['nom']); ?></span>
                                    <span class="item-qty">× <?php echo $item['quantite']; ?></span>
                                    <span class="item-price"><?php echo number_format($item['prix'] * $item['quantite'], 2, ',', ' '); ?> €</span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="summary-total">
                            <span>Total à payer</span>
                            <span class="total-amount"><?php echo number_format($total, 2, ',', ' '); ?> €</span>
                        </div>

                        <div class="security-badges">
                            <p>🔒 Paiement 100% sécurisé (simulation)</p>
                            <p>✅ Vos données sont protégées</p>
                        </div>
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

    <script src="paiement.js"></script>
</body>
</html>