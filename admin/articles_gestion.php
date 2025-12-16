<?php
// ================================================
// GESTION DES ARTICLES
// Fichier : admin/articles_gestion.php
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

// ACTION : SUPPRIMER UN ARTICLE
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    try {
        $sql = "DELETE FROM articles WHERE id_article = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        $message = "Article supprimé avec succès !";
        $message_type = "success";
    } catch (PDOException $e) {
        $message = "Erreur lors de la suppression : cet article est peut-être dans des commandes.";
        $message_type = "error";
    }
}

// ACTION : AJOUTER UN ARTICLE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_article'])) {
    $nom = securiser($_POST['nom']);
    $description = securiser($_POST['description']);
    $prix = (float)$_POST['prix'];
    $stock = (int)$_POST['stock'];
    $type = securiser($_POST['type']);
    $image = 'images/placeholder.jpg'; // Par défaut
    
    $sql = "INSERT INTO articles (nom, description, prix, stock, type, image, vues) 
            VALUES (:nom, :description, :prix, :stock, :type, :image, 0)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'nom' => $nom,
        'description' => $description,
        'prix' => $prix,
        'stock' => $stock,
        'type' => $type,
        'image' => $image
    ]);
    
    $message = "Article ajouté avec succès !";
    $message_type = "success";
}

// ACTION : MODIFIER UN ARTICLE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier_article'])) {
    $id = (int)$_POST['id_article'];
    $nom = securiser($_POST['nom']);
    $description = securiser($_POST['description']);
    $prix = (float)$_POST['prix'];
    $stock = (int)$_POST['stock'];
    $type = securiser($_POST['type']);
    
    $sql = "UPDATE articles 
            SET nom = :nom, description = :description, prix = :prix, stock = :stock, type = :type 
            WHERE id_article = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'nom' => $nom,
        'description' => $description,
        'prix' => $prix,
        'stock' => $stock,
        'type' => $type,
        'id' => $id
    ]);
    
    $message = "Article modifié avec succès !";
    $message_type = "success";
}

// ================================================
// RÉCUPÉRER LA LISTE DES ARTICLES
// ================================================

$recherche = isset($_GET['recherche']) ? securiser($_GET['recherche']) : '';
$filtre_type = isset($_GET['type']) ? securiser($_GET['type']) : '';

$sql = "SELECT * FROM articles WHERE 1=1";
$params = [];

if (!empty($recherche)) {
    $sql .= " AND nom LIKE :recherche";
    $params['recherche'] = "%$recherche%";
}

if (!empty($filtre_type)) {
    $sql .= " AND type = :type";
    $params['type'] = $filtre_type;
}

$sql .= " ORDER BY id_article DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();

// Récupérer les types uniques pour le filtre
$sql_types = "SELECT DISTINCT type FROM articles ORDER BY type";
$types = $pdo->query($sql_types)->fetchAll(PDO::FETCH_COLUMN);

// Récupérer l'article à modifier si demandé
$article_a_modifier = null;
if (isset($_GET['modifier']) && !empty($_GET['modifier'])) {
    $id_modifier = (int)$_GET['modifier'];
    $sql = "SELECT * FROM articles WHERE id_article = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id_modifier]);
    $article_a_modifier = $stmt->fetch();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Articles - Admin</title>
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
            <a href="articles_gestion.php" class="admin-nav-item active">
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
            <h1>📦 Gestion des articles</h1>
            <p>Ajouter, modifier ou supprimer des articles du catalogue</p>
        </div>

        <!-- Messages -->
        <?php if (!empty($message)): ?>
            <div class="message message-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Formulaire d'ajout/modification -->
        <div class="admin-section">
            <h2><?php echo $article_a_modifier ? '✏️ Modifier l\'article' : '➕ Ajouter un article'; ?></h2>
            
            <form method="POST" action="articles_gestion.php" class="admin-form">
                <?php if ($article_a_modifier): ?>
                    <input type="hidden" name="id_article" value="<?php echo $article_a_modifier['id_article']; ?>">
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom de l'article *</label>
                        <input type="text" 
                               id="nom" 
                               name="nom" 
                               required
                               value="<?php echo $article_a_modifier ? htmlspecialchars($article_a_modifier['nom']) : ''; ?>"
                               placeholder="Ex: Laptop HP 15 pouces">
                    </div>

                    <div class="form-group">
                        <label for="type">Catégorie *</label>
                        <input type="text" 
                               id="type" 
                               name="type" 
                               required
                               value="<?php echo $article_a_modifier ? htmlspecialchars($article_a_modifier['type']) : ''; ?>"
                               placeholder="Ex: Informatique"
                               list="types-list">
                        <datalist id="types-list">
                            <?php foreach ($types as $t): ?>
                                <option value="<?php echo htmlspecialchars($t); ?>">
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" 
                              name="description" 
                              rows="4" 
                              required
                              placeholder="Description détaillée du produit..."><?php echo $article_a_modifier ? htmlspecialchars($article_a_modifier['description']) : ''; ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="prix">Prix (€) *</label>
                        <input type="number" 
                               id="prix" 
                               name="prix" 
                               step="0.01" 
                               min="0" 
                               required
                               value="<?php echo $article_a_modifier ? $article_a_modifier['prix'] : ''; ?>"
                               placeholder="99.99">
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock *</label>
                        <input type="number" 
                               id="stock" 
                               name="stock" 
                               min="0" 
                               required
                               value="<?php echo $article_a_modifier ? $article_a_modifier['stock'] : ''; ?>"
                               placeholder="50">
                    </div>
                </div>

                <div class="form-actions">
                    <?php if ($article_a_modifier): ?>
                        <button type="submit" name="modifier_article" class="btn btn-primary">
                            ✏️ Modifier l'article
                        </button>
                        <a href="articles_gestion.php" class="btn btn-secondary">Annuler</a>
                    <?php else: ?>
                        <button type="submit" name="ajouter_article" class="btn btn-success">
                            ➕ Ajouter l'article
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Recherche et filtres -->
        <div class="admin-section">
            <h2>🔍 Rechercher et filtrer</h2>
            
            <form method="GET" action="" class="search-filter-form">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" 
                               name="recherche" 
                               placeholder="Rechercher un article..."
                               value="<?php echo htmlspecialchars($recherche); ?>">
                    </div>

                    <div class="form-group">
                        <select name="type">
                            <option value="">Toutes les catégories</option>
                            <?php foreach ($types as $t): ?>
                                <option value="<?php echo htmlspecialchars($t); ?>" 
                                        <?php echo $filtre_type === $t ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($t); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Filtrer</button>
                    <a href="articles_gestion.php" class="btn btn-secondary">Réinitialiser</a>
                </div>
            </form>
        </div>

        <!-- Liste des articles -->
        <div class="admin-section">
            <h2>📋 Liste des articles (<?php echo count($articles); ?>)</h2>
            
            <?php if (count($articles) > 0): ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Catégorie</th>
                                <th>Prix</th>
                                <th>Stock</th>
                                <th>Vues</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articles as $art): ?>
                                <tr>
                                    <td>#<?php echo $art['id_article']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($art['nom']); ?></strong>
                                        <br>
                                        <small><?php echo substr(htmlspecialchars($art['description']), 0, 50); ?>...</small>
                                    </td>
                                    <td>
                                        <span class="badge-type"><?php echo htmlspecialchars($art['type']); ?></span>
                                    </td>
                                    <td><?php echo number_format($art['prix'], 2, ',', ' '); ?> €</td>
                                    <td>
                                        <span class="stock-badge <?php echo $art['stock'] < 10 ? 'stock-low' : ''; ?>">
                                            <?php echo $art['stock']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($art['vues'], 0, ',', ' '); ?></td>
                                    <td class="actions-cell">
                                        <a href="articles_gestion.php?modifier=<?php echo $art['id_article']; ?>" 
                                           class="btn-action btn-edit" 
                                           title="Modifier">
                                            ✏️
                                        </a>
                                        <a href="articles_gestion.php?action=supprimer&id=<?php echo $art['id_article']; ?>" 
                                           class="btn-action btn-delete" 
                                           title="Supprimer"
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
                                            🗑️
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty-state">Aucun article trouvé.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>