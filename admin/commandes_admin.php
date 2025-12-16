<?php
// ================================================
// GESTION DES COMMANDES
// Fichier : admin/commandes_admin.php
// ================================================

require_once '../config.php';

// Vérifier que l'utilisateur est admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: login_admin.php');
    exit();
}

// ================================================
// TRAITEMENT DES ACTIONS
// ================================================

$message = '';
$message_type = '';

// ACTION : CHANGER LE STATUT D'UNE COMMANDE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['changer_statut'])) {
    $id_commande = (int)$_POST['id_commande'];
    $nouveau_statut = $_POST['statut'];
    
    $statuts_valides = ['en_attente', 'validee', 'expediee', 'livree', 'annulee'];
    
    if (in_array($nouveau_statut, $statuts_valides)) {
        $sql = "UPDATE commandes SET statut = :statut WHERE id_commande = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'statut' => $nouveau_statut,
            'id' => $id_commande
        ]);
        
        $message = "Statut de la commande mis à jour avec succès !";
        $message_type = "success";
    }
}

// ACTION : SUPPRIMER UNE COMMANDE
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    try {
        // Supprimer d'abord les lignes de commande
        $sql = "DELETE FROM lignecommandes WHERE id_commande = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        // Puis supprimer la commande
        $sql = "DELETE FROM commandes WHERE id_commande = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        $message = "Commande supprimée avec succès !";
        $message_type = "success";
    } catch (PDOException $e) {
        $message = "Erreur lors de la suppression.";
        $message_type = "error";
    }
}

// ================================================
// FILTRES ET RECHERCHE
// ================================================

$filtre_statut = isset($_GET['statut']) ? $_GET['statut'] : '';
$recherche_client = isset($_GET['client']) ? securiser($_GET['client']) : '';

// ================================================
// RÉCUPÉRER LES COMMANDES
// ================================================

$sql = "SELECT c.*, cl.nom, cl.prenom, cl.email 
        FROM commandes c 
        JOIN clients cl ON c.id_client = cl.id_client 
        WHERE 1=1";

$params = [];

if (!empty($filtre_statut)) {
    $sql .= " AND c.statut = :statut";
    $params['statut'] = $filtre_statut;
}

if (!empty($recherche_client)) {
    $sql .= " AND (cl.nom LIKE :client OR cl.prenom LIKE :client OR cl.email LIKE :client)";
    $params['client'] = "%$recherche_client%";
}

$sql .= " ORDER BY c.date_commande DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$commandes = $stmt->fetchAll();

// Statistiques rapides
$sql_stats = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
    SUM(CASE WHEN statut = 'validee' THEN 1 ELSE 0 END) as validees,
    SUM(CASE WHEN statut = 'expediee' THEN 1 ELSE 0 END) as expediees,
    SUM(CASE WHEN statut = 'livree' THEN 1 ELSE 0 END) as livrees,
    SUM(montant_total) as total_ca
FROM commandes";
$stats = $pdo->query($sql_stats)->fetch();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Commandes - Admin</title>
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
            <a href="admin.php" class="admin-nav-item">
                📊 Tableau de bord
            </a>
            <a href="articles_gestion.php" class="admin-nav-item">
                📦 Gestion articles
            </a>
            <a href="commandes_admin.php" class="admin-nav-item active">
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
            <h1>🛍️ Gestion des commandes</h1>
            <p>Consulter et gérer toutes les commandes</p>
        </div>

        <!-- Messages -->
        <?php if (!empty($message)): ?>
            <div class="message message-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Statistiques rapides -->
        <div class="stats-grid stats-compact">
            <div class="stat-card stat-info">
                <div class="stat-icon">📋</div>
                <div class="stat-info">
                    <h3><?php echo $stats['total']; ?></h3>
                    <p>Total commandes</p>
                </div>
            </div>

            <div class="stat-card stat-warning">
                <div class="stat-icon">⏳</div>
                <div class="stat-info">
                    <h3><?php echo $stats['en_attente']; ?></h3>
                    <p>En attente</p>
                </div>
            </div>

            <div class="stat-card stat-primary">
                <div class="stat-icon">✅</div>
                <div class="stat-info">
                    <h3><?php echo $stats['validees']; ?></h3>
                    <p>Validées</p>
                </div>
            </div>

            <div class="stat-card stat-success">
                <div class="stat-icon">📦</div>
                <div class="stat-info">
                    <h3><?php echo $stats['expediees']; ?></h3>
                    <p>Expédiées</p>
                </div>
            </div>

            <div class="stat-card stat-revenue">
                <div class="stat-icon">💰</div>
                <div class="stat-info">
                    <h3><?php echo number_format($stats['total_ca'], 0, ',', ' '); ?> €</h3>
                    <p>Chiffre d'affaires</p>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="admin-section">
            <h2>🔍 Filtres</h2>
            
            <form method="GET" action="" class="search-filter-form">
                <div class="form-row form-row-auto">
                    <div class="form-group">
                        <input type="text" 
                               name="client" 
                               placeholder="Rechercher un client..."
                               value="<?php echo htmlspecialchars($recherche_client); ?>">
                    </div>

                    <div class="form-group">
                        <select name="statut">
                            <option value="">Tous les statuts</option>
                            <option value="en_attente" <?php echo $filtre_statut === 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                            <option value="validee" <?php echo $filtre_statut === 'validee' ? 'selected' : ''; ?>>Validée</option>
                            <option value="expediee" <?php echo $filtre_statut === 'expediee' ? 'selected' : ''; ?>>Expédiée</option>
                            <option value="livree" <?php echo $filtre_statut === 'livree' ? 'selected' : ''; ?>>Livrée</option>
                            <option value="annulee" <?php echo $filtre_statut === 'annulee' ? 'selected' : ''; ?>>Annulée</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Filtrer</button>
                    <a href="commandes_admin.php" class="btn btn-secondary">Réinitialiser</a>
                </div>
            </form>
        </div>

        <!-- Liste des commandes -->
        <div class="admin-section">
            <h2>📋 Liste des commandes (<?php echo count($commandes); ?>)</h2>
            
            <?php if (count($commandes) > 0): ?>
                <?php foreach ($commandes as $cmd): ?>
                    <div class="commande-card">
                        <div class="commande-header">
                            <div class="commande-info">
                                <h3>Commande #<?php echo $cmd['id_commande']; ?></h3>
                                <p class="commande-date">
                                    <?php 
                                    $date = new DateTime($cmd['date_commande']);
                                    echo $date->format('d/m/Y à H:i');
                                    ?>
                                </p>
                            </div>

                            <div class="commande-client">
                                <p><strong>Client :</strong></p>
                                <p><?php echo htmlspecialchars($cmd['prenom'] . ' ' . $cmd['nom']); ?></p>
                                <p class="client-email"><?php echo htmlspecialchars($cmd['email']); ?></p>
                            </div>

                            <div class="commande-montant">
                                <p class="montant-label">Montant</p>
                                <p class="montant-value"><?php echo number_format($cmd['montant_total'], 2, ',', ' '); ?> €</p>
                            </div>
                        </div>

                        <div class="commande-body">
                            <div class="commande-details">
                                <p><strong>Adresse de livraison :</strong></p>
                                <p><?php echo nl2br(htmlspecialchars($cmd['adresse_livraison'])); ?></p>
                            </div>

                            <!-- Articles de la commande -->
                            <div class="commande-articles">
                                <p><strong>Articles commandés :</strong></p>
                                <?php
                                $sql_lignes = "SELECT lc.*, a.nom, a.image 
                                               FROM lignecommandes lc 
                                               JOIN articles a ON lc.id_article = a.id_article 
                                               WHERE lc.id_commande = :id";
                                $stmt_lignes = $pdo->prepare($sql_lignes);
                                $stmt_lignes->execute(['id' => $cmd['id_commande']]);
                                $lignes = $stmt_lignes->fetchAll();
                                ?>
                                <ul class="articles-list">
                                    <?php foreach ($lignes as $ligne): ?>
                                        <li>
                                            <strong><?php echo htmlspecialchars($ligne['nom']); ?></strong>
                                            - Quantité : <?php echo $ligne['quantite']; ?>
                                            - <?php echo number_format($ligne['prix_unitaire'], 2, ',', ' '); ?> €
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <div class="commande-footer">
                            <!-- Changer le statut -->
                            <form method="POST" action="" class="statut-form">
                                <input type="hidden" name="id_commande" value="<?php echo $cmd['id_commande']; ?>">
                                
                                <label>Statut :</label>
                                <select name="statut">
                                    <option value="en_attente" <?php echo $cmd['statut'] === 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                                    <option value="validee" <?php echo $cmd['statut'] === 'validee' ? 'selected' : ''; ?>>Validée</option>
                                    <option value="expediee" <?php echo $cmd['statut'] === 'expediee' ? 'selected' : ''; ?>>Expédiée</option>
                                    <option value="livree" <?php echo $cmd['statut'] === 'livree' ? 'selected' : ''; ?>>Livrée</option>
                                    <option value="annulee" <?php echo $cmd['statut'] === 'annulee' ? 'selected' : ''; ?>>Annulée</option>
                                </select>
                                
                                <button type="submit" name="changer_statut" class="btn btn-primary btn-small">
                                    Mettre à jour
                                </button>
                            </form>

                            <a href="commandes_admin.php?action=supprimer&id=<?php echo $cmd['id_commande']; ?>" 
                               class="btn btn-danger btn-small"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?');">
                                🗑️ Supprimer
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">Aucune commande trouvée.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>