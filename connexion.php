<?php
// ================================================
// PAGE DE CONNEXION
// Fichier : connexion.php
// ================================================

require_once 'config.php';

// Si l'utilisateur est déjà connecté, rediriger vers l'accueil
if (estConnecte()) {
    rediriger('index.php', 'Vous êtes déjà connecté.', 'info');
}

// Récupérer la page de redirection (si demandée)
$redirect = $_GET['redirect'] ?? 'index.php';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Ma Boutique</title>
    <link rel="stylesheet" href="style_validation.css">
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
                    <a href="connexion.php">Connexion</a>
                    <a href="inscription.php">Inscription</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="container">
        <div class="form-container">
            <div class="form-header">
                <h2>Se connecter</h2>
                <p>Accédez à votre compte pour passer commande</p>
            </div>

            <?php afficherMessage(); ?>

            <form method="POST" action="traitement.php" class="auth-form">
                
                <!-- Champ caché pour la redirection -->
                <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           required
                           placeholder="jean.dupont@email.com"
                           autofocus>
                </div>

                <!-- Mot de passe -->
                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" 
                           id="mot_de_passe" 
                           name="mot_de_passe" 
                           required
                           placeholder="Votre mot de passe">
                </div>

                <!-- Se souvenir de moi -->
                <div class="form-group checkbox-group">
                    <label>
                        <input type="checkbox" name="se_souvenir" value="1">
                        Se souvenir de moi
                    </label>
                </div>

                <!-- Bouton de connexion -->
                <button type="submit" class="btn btn-primary btn-full">
                    Se connecter
                </button>

                <!-- Lien vers inscription -->
                <div class="form-footer">
                    <p>Vous n'avez pas encore de compte ? 
                        <a href="inscription.php">Créer un compte</a>
                    </p>
                </div>
            </form>

            <!-- Compte de test -->
            <div class="test-account">
                <h4>🔑 Compte de test</h4>
                <p><strong>Email :</strong> jean.dupont@email.com</p>
                <p><strong>Mot de passe :</strong> test123</p>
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