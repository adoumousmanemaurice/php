<?php
// ================================================
// PAGE DE CONNEXION ADMINISTRATEUR
// Fichier : admin/login_admin.php
// ================================================

require_once '../config.php';

// Rediriger si déjà connecté en tant qu'admin
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header('Location: admin.php');
    exit();
}

// ================================================
// TRAITEMENT DE LA CONNEXION ADMIN
// ================================================

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = securiser($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Identifiants admin en dur (pour un projet simple)
    // Dans un vrai projet, ces données seraient en base de données
    $admin_username = 'admin';
    // REMPLACEZ LE HASH CI-DESSOUS PAR CELUI GÉNÉRÉ PAR generer_hash.php
    $admin_password_hash = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Vérification des identifiants
    if ($username === $admin_username && password_verify($password, $admin_password_hash)) {
        // Connexion réussie
        $_SESSION['admin'] = true;
        $_SESSION['admin_username'] = $username;
        session_regenerate_id(true);
        
        header('Location: admin.php');
        exit();
    } else {
        $erreur = "Identifiants incorrects.";
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - Ma Boutique</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="admin-login-container">
        <div class="admin-login-card">
            <div class="admin-login-header">
                <h1>🔐 Administration</h1>
                <p>Connexion à l'espace administrateur</p>
            </div>

            <?php if (!empty($erreur)): ?>
                <div class="message message-error"><?php echo $erreur; ?></div>
            <?php endif; ?>

            <form method="POST" action="" class="admin-login-form">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur</label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           required
                           autofocus
                           placeholder="admin">
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required
                           placeholder="Votre mot de passe">
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Se connecter
                </button>
            </form>

            <div class="admin-login-footer">
                <div class="admin-credentials">
                    <h4>🔑 Identifiants de test :</h4>
                    <p><strong>Utilisateur :</strong> admin</p>
                    <p><strong>Mot de passe :</strong> admin123</p>
                </div>
                <a href="../index.php" class="back-to-site">← Retour au site</a>
            </div>
        </div>
    </div>

    <style>
        .admin-login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2rem;
        }

        .admin-login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 450px;
            width: 100%;
            padding: 3rem;
        }

        .admin-login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .admin-login-header h1 {
            color: #333;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .admin-login-header p {
            color: #666;
            font-size: 1rem;
        }

        .admin-login-form {
            margin-bottom: 2rem;
        }

        .admin-login-footer {
            border-top: 1px solid #e9ecef;
            padding-top: 2rem;
        }

        .admin-credentials {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #667eea;
        }

        .admin-credentials h4 {
            color: #333;
            font-size: 1rem;
            margin-bottom: 0.8rem;
        }

        .admin-credentials p {
            color: #555;
            margin: 0.3rem 0;
            font-size: 0.95rem;
        }

        .back-to-site {
            display: inline-block;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.3s;
        }

        .back-to-site:hover {
            opacity: 0.7;
        }
    </style>
</body>
</html>