<?php
// ================================================
// TABLEAU DE BORD ADMINISTRATEUR
// Fichier : admin/admin.php
// ================================================

require_once '../config.php';

// Vérifier que l'utilisateur est admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: login_admin.php');
    exit();
}

// ================================================
// RÉCUPÉRER LES STATISTIQUES
// ================================================

// Nombre total d'articles
$sql = "SELECT COUNT(*) FROM articles";
$total_articles = $pdo->query($sql)->fetchColumn();

// Nombre d'articles en stock
$sql = "SELECT COUNT(*) FROM articles WHERE stock > 0";
$articles_en_stock = $pdo->query($sql)->fetchColumn();

// Nombre de commandes
$sql = "SELECT COUNT(*) FROM commandes";
$total_commandes = $pdo->query($sql)->fetchColumn();

// Nombre de clients
$sql = "SELECT COUNT(*) FROM clients";
$total_clients = $pdo->query($sql)->fetchColumn();

// Chiffre d'affaires total
$sql = "SELECT SUM(montant_total) FROM commandes WHERE statut != 'annulee'";
$chiffre_affaires = $pdo->query($sql)->fetchColumn();

// Commandes récentes
$sql = "SELECT c.*, cl.nom, cl.prenom 
        FROM commandes c 
        JOIN clients cl ON c.id_client = cl.id_client 
        ORDER BY c.date_commande DESC 
        LIMIT 5";
$commandes_recentes = $pdo->query($sql)->fetchAll();

// Articles avec stock faible (< 10)
$sql = "SELECT * FROM articles WHERE stock < 10 AND stock > 0 ORDER BY stock ASC LIMIT 5";
$articles_stock_faible = $pdo->query($sql)->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Ma Boutique</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body class="admin-body">
    <!-- Sidebar Admin -->
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h2>🛒 Admin</h2>
        </div>
        
        <nav class="admin-nav">
            <a href="admin.php" class="admin-nav-item active">
                📊 Tableau de bord
            </a>
            <a href="articles_gestion.php" class="admin-nav-item">
                📦 Gestion articles
            </a>
            <a href="commandes_admin.php" class="admin-nav-item">
                🛍️ Commandes
            </a>
            <a href="../index.php" class="admin-nav-item" target="_blank">
                🌐 Voir le site
            </a>
            <a href="logout_admin.php" class="admin-nav-item logout">
                🚪 Déconnexion
            </a>
        </nav>

        <div class="admin-user">
            <p>Connecté en tant que :</p>
            <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>
        </div>
    </aside>

    <!-- Contenu principal -->
    <main class="admin-content">
        <div class="admin-header">
            <h1>📊 Tableau de bord</h1>
            <p>Vue d'ensemble de votre boutique</p>
        </div>

        <!-- Statistiques en carte -->
        <div class="stats-grid">
            <div class="stat-card stat-primary">
                <div class="stat-icon">📦</div>
                <div class="stat-info">
                    <h3><?php echo $total_articles; ?></h3>
                    <p>Articles total</p>
                </div>
            </div>

            <div class="stat-card stat-success">
                <div class="stat-icon">✅</div>
                <div class="stat-info">
                    <h3><?php echo $articles_en_stock; ?></h3>
                    <p>En stock</p>
                </div>
            </div>

            <div class="stat-card stat-info">
                <div class="stat-icon">🛍️</div>
                <div class="stat-info">
                    <h3><?php echo $total_commandes; ?></h3>
                    <p>Commandes</p>
                </div>
            </div>

            <div class="stat-card stat-warning">
                <div class="stat-icon">👥</div>
                <div class="stat-info">
                    <h3><?php echo $total_clients; ?></h3>
                    <p>Clients</p>
                </div>
            </div>

            <div class="stat-card stat-revenue">
                <div class="stat-icon">💰</div>
                <div class="stat-info">
                    <h3><?php echo number_format($chiffre_affaires, 2, ',', ' '); ?> €</h3>
                    <p>Chiffre d'affaires</p>
                </div>
            </div>
        </div>

        <!-- Deux colonnes : Commandes récentes + Stock faible -->
        <div class="admin-two-cols">
            <!-- Commandes récentes -->
            <div class="admin-section">
                <h2>🛍️ Commandes récentes</h2>
                
                <?php if (count($commandes_recentes) > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Client</th>
                                <th>Montant</th>
                                <th>Date</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($commandes_recentes as $cmd): ?>
                                <tr>
                                    <td>#<?php echo $cmd['id_commande']; ?></td>
                                    <td><?php echo htmlspecialchars($cmd['prenom'] . ' ' . $cmd['nom']); ?></td>
                                    <td><?php echo number_format($cmd['montant_total'], 2, ',', ' '); ?> €</td>
                                    <td><?php echo date('d/m/Y', strtotime($cmd['date_commande'])); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $cmd['statut']; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $cmd['statut'])); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="commandes_admin.php" class="btn btn-secondary btn-small">Voir toutes les commandes</a>
                <?php else: ?>
                    <p class="empty-state">Aucune commande pour le moment.</p>
                <?php endif; ?>
            </div>

            <!-- Articles stock faible -->
            <div class="admin-section">
                <h2>⚠️ Stock faible</h2>
                
                <?php if (count($articles_stock_faible) > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Article</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articles_stock_faible as $art): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($art['nom']); ?></td>
                                    <td>
                                        <span class="stock-alert">
                                            <?php echo $art['stock']; ?> restant<?php echo $art['stock'] > 1 ? 's' : ''; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="articles_gestion.php" class="btn btn-primary btn-small">Gérer le stock</a>
                <?php else: ?>
                    <p class="empty-state">Tous les stocks sont corrects ✅</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>