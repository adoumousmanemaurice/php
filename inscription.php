<?php
// ================================================
// PAGE D'INSCRIPTION
// Fichier : inscription.php
// ================================================

require_once 'config.php';

// Si l'utilisateur est déjà connecté, rediriger vers l'accueil
if (estConnecte()) {
    rediriger('index.php', 'Vous êtes déjà connecté.', 'info');
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Ma Boutique</title>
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
                <h2>Créer un compte</h2>
                <p>Rejoignez-nous pour profiter de tous nos avantages !</p>
            </div>

            <?php afficherMessage(); ?>

            <form method="POST" action="insertion.php" class="auth-form" id="inscriptionForm">
                
                <!-- Nom et Prénom -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" 
                               id="nom" 
                               name="nom" 
                               required
                               minlength="2"
                               maxlength="100"
                               placeholder="Dupont">
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" 
                               id="prenom" 
                               name="prenom" 
                               required
                               minlength="2"
                               maxlength="100"
                               placeholder="Jean">
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           required
                           placeholder="jean.dupont@email.com">
                </div>

                <!-- Téléphone -->
                <div class="form-group">
                    <label for="telephone">Téléphone</label>
                    <input type="tel" 
                           id="telephone" 
                           name="telephone" 
                           placeholder="0612345678"
                           pattern="[0-9]{10}">
                    <small>Format : 10 chiffres sans espaces</small>
                </div>

                <!-- Adresse -->
                <div class="form-group">
                    <label for="adresse">Adresse</label>
                    <textarea id="adresse" 
                              name="adresse" 
                              rows="2"
                              placeholder="123 Rue de la Paix"></textarea>
                </div>

                <!-- Ville et Code Postal -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="ville">Ville</label>
                        <input type="text" 
                               id="ville" 
                               name="ville" 
                               maxlength="100"
                               placeholder="Paris">
                    </div>

                    <div class="form-group">
                        <label for="code_postal">Code Postal</label>
                        <input type="text" 
                               id="code_postal" 
                               name="code_postal" 
                               maxlength="10"
                               placeholder="75001">
                    </div>
                </div>

                <!-- Mot de passe -->
                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe *</label>
                    <input type="password" 
                           id="mot_de_passe" 
                           name="mot_de_passe" 
                           required
                           minlength="6"
                           placeholder="Minimum 6 caractères">
                    <small>Le mot de passe doit contenir au moins 6 caractères</small>
                </div>

                <!-- Confirmation mot de passe -->
                <div class="form-group">
                    <label for="confirmer_mdp">Confirmer le mot de passe *</label>
                    <input type="password" 
                           id="confirmer_mdp" 
                           name="confirmer_mdp" 
                           required
                           minlength="6"
                           placeholder="Retapez votre mot de passe">
                </div>

                <!-- Message d'erreur mot de passe -->
                <div id="password-error" class="password-error" style="display: none;">
                    Les mots de passe ne correspondent pas !
                </div>

                <!-- Boutons -->
                <button type="submit" class="btn btn-primary btn-full">
                    Créer mon compte
                </button>

                <div class="form-footer">
                    <p>Vous avez déjà un compte ? 
                        <a href="connexion.php">Se connecter</a>
                    </p>
                </div>
            </form>
        </div>
    </main>

    <!-- Pied de page -->
    <footer>
        <div class="container">
            <p>&copy; 2025 Ma Boutique - Projet ENASTIC</p>
        </div>
    </footer>

    <!-- Script de validation -->
    <script src="validation.js"></script>
</body>
</html>