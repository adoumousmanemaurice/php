<?php
// ================================================
// TRAITEMENT DE L'INSCRIPTION
// Fichier : insertion.php
// ================================================

require_once 'config.php';

// Vérifier que le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('inscription.php', 'Accès non autorisé.', 'error');
}

// Récupérer et sécuriser les données du formulaire
$nom = securiser($_POST['nom'] ?? '');
$prenom = securiser($_POST['prenom'] ?? '');
$email = securiser($_POST['email'] ?? '');
$telephone = securiser($_POST['telephone'] ?? '');
$adresse = securiser($_POST['adresse'] ?? '');
$ville = securiser($_POST['ville'] ?? '');
$code_postal = securiser($_POST['code_postal'] ?? '');
$mot_de_passe = $_POST['mot_de_passe'] ?? '';
$confirmer_mdp = $_POST['confirmer_mdp'] ?? '';

// ================================================
// VALIDATION DES DONNÉES
// ================================================

$erreurs = [];

// Validation du nom
if (empty($nom) || strlen($nom) < 2) {
    $erreurs[] = "Le nom doit contenir au moins 2 caractères.";
}

// Validation du prénom
if (empty($prenom) || strlen($prenom) < 2) {
    $erreurs[] = "Le prénom doit contenir au moins 2 caractères.";
}

// Validation de l'email
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "L'adresse email n'est pas valide.";
}

// Validation du mot de passe
if (empty($mot_de_passe) || strlen($mot_de_passe) < 6) {
    $erreurs[] = "Le mot de passe doit contenir au moins 6 caractères.";
}

// Vérification de la correspondance des mots de passe
if ($mot_de_passe !== $confirmer_mdp) {
    $erreurs[] = "Les mots de passe ne correspondent pas.";
}

// Validation du téléphone (si renseigné)
if (!empty($telephone) && !preg_match('/^[0-9]{10}$/', $telephone)) {
    $erreurs[] = "Le numéro de téléphone doit contenir 10 chiffres.";
}

// S'il y a des erreurs, rediriger vers le formulaire
if (!empty($erreurs)) {
    $_SESSION['erreurs_inscription'] = $erreurs;
    rediriger('inscription.php', implode('<br>', $erreurs), 'error');
}

// ================================================
// VÉRIFIER SI L'EMAIL EXISTE DÉJÀ
// ================================================

$sql = "SELECT id_client FROM clients WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute(['email' => $email]);

if ($stmt->fetch()) {
    rediriger('inscription.php', 'Cette adresse email est déjà utilisée.', 'error');
}

// ================================================
// INSERTION DU NOUVEAU CLIENT
// ================================================

// Hacher le mot de passe de manière sécurisée
$mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

// Préparer la requête d'insertion
$sql = "INSERT INTO clients (nom, prenom, email, mot_de_passe, telephone, adresse, ville, code_postal) 
        VALUES (:nom, :prenom, :email, :mot_de_passe, :telephone, :adresse, :ville, :code_postal)";

$stmt = $pdo->prepare($sql);

try {
    // Exécuter l'insertion
    $stmt->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email,
        'mot_de_passe' => $mot_de_passe_hash,
        'telephone' => $telephone,
        'adresse' => $adresse,
        'ville' => $ville,
        'code_postal' => $code_postal
    ]);

    // Récupérer l'ID du nouveau client
    $id_client = $pdo->lastInsertId();

    // Connecter automatiquement le client après l'inscription
    $_SESSION['id_client'] = $id_client;
    $_SESSION['nom'] = $nom;
    $_SESSION['prenom'] = $prenom;
    $_SESSION['email'] = $email;

    // Rediriger vers l'accueil avec un message de succès
    rediriger('index.php', 'Votre compte a été créé avec succès ! Bienvenue ' . $prenom . ' !', 'success');

} catch (PDOException $e) {
    // En cas d'erreur d'insertion
    rediriger('inscription.php', 'Une erreur est survenue lors de la création de votre compte. Veuillez réessayer.', 'error');
}
?>