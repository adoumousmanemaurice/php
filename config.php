<?php
// ================================================
// CONFIGURATION DE LA CONNEXION À LA BASE DE DONNÉES
// Fichier : config.php
// À inclure dans toutes les pages qui accèdent à la base
// ================================================

// Démarrer la session (utile pour le panier et l'authentification)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Paramètres de connexion à la base de données
define('DB_HOST', 'localhost');      // Hôte de la base (localhost pour XAMPP)
define('DB_NAME', 'ecombd');         // Nom de la base de données
define('DB_USER', 'root');           // Utilisateur MySQL (root par défaut sur XAMPP)
define('DB_PASS', '');               // Mot de passe (vide par défaut sur XAMPP)
define('DB_CHARSET', 'utf8mb4');     // Encodage des caractères

// Options PDO pour une meilleure sécurité et gestion des erreurs
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Afficher les erreurs SQL
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Retourner les résultats en tableau associatif
    PDO::ATTR_EMULATE_PREPARES   => false,                   // Utiliser les vraies requêtes préparées
];

// Tentative de connexion à la base de données
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        $options
    );
    
    // Connexion réussie (vous pouvez décommenter la ligne suivante pour tester)
    // echo "Connexion à la base de données réussie !";
    
} catch (PDOException $e) {
    // En cas d'erreur de connexion
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// ================================================
// FONCTIONS UTILITAIRES
// ================================================

/**
 * Sécuriser les données entrées par l'utilisateur
 * @param string $data - Donnée à nettoyer
 * @return string - Donnée nettoyée
 */
function securiser($data) {
    $data = trim($data);                    // Supprimer les espaces
    $data = stripslashes($data);            // Supprimer les antislashs
    $data = htmlspecialchars($data);        // Convertir les caractères spéciaux en HTML
    return $data;
}

/**
 * Vérifier si un utilisateur est connecté
 * @return bool - True si connecté, False sinon
 */
function estConnecte() {
    return isset($_SESSION['id_client']) && !empty($_SESSION['id_client']);
}

/**
 * Rediriger vers une page avec un message
 * @param string $page - Page de destination
 * @param string $message - Message à afficher (optionnel)
 * @param string $type - Type de message : success, error, warning (optionnel)
 */
function rediriger($page, $message = '', $type = 'info') {
    if (!empty($message)) {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
    }
    header("Location: $page");
    exit();
}

/**
 * Afficher le message stocké en session puis le supprimer
 */
function afficherMessage() {
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'] ?? 'info';
        $message = htmlspecialchars($_SESSION['message']);
        
        echo "<div class='message message-$type'>$message</div>";
        
        // Supprimer le message après affichage
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

/**
 * Initialiser le panier s'il n'existe pas
 */
function initialiserPanier() {
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }
}

// Initialiser automatiquement le panier
initialiserPanier();

?>