<?php
// ================================================
// TRAITEMENT DE LA CONNEXION
// Fichier : traitement.php
// ================================================

require_once 'config.php';

// Vérifier que le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('connexion.php', 'Accès non autorisé.', 'error');
}

// Récupérer et sécuriser les données du formulaire
$email = securiser($_POST['email'] ?? '');
$mot_de_passe = $_POST['mot_de_passe'] ?? '';
$redirect = $_POST['redirect'] ?? 'index.php';

// ================================================
// VALIDATION DES DONNÉES
// ================================================

$erreurs = [];

// Validation de l'email
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "L'adresse email n'est pas valide.";
}

// Validation du mot de passe
if (empty($mot_de_passe)) {
    $erreurs[] = "Le mot de passe est requis.";
}

// S'il y a des erreurs, rediriger vers le formulaire
if (!empty($erreurs)) {
    rediriger('connexion.php', implode('<br>', $erreurs), 'error');
}

// ================================================
// VÉRIFICATION DES IDENTIFIANTS
// ================================================

// Rechercher le client par email
$sql = "SELECT * FROM clients WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute(['email' => $email]);
$client = $stmt->fetch();

// Vérifier si le client existe et si le mot de passe est correct
if (!$client || !password_verify($mot_de_passe, $client['mot_de_passe'])) {
    rediriger('connexion.php', 'Email ou mot de passe incorrect.', 'error');
}

// ================================================
// CONNEXION RÉUSSIE
// ================================================

// Stocker les informations du client en session
$_SESSION['id_client'] = $client['id_client'];
$_SESSION['nom'] = $client['nom'];
$_SESSION['prenom'] = $client['prenom'];
$_SESSION['email'] = $client['email'];

// Régénérer l'ID de session pour plus de sécurité
session_regenerate_id(true);

// Rediriger vers la page demandée
rediriger($redirect, 'Bienvenue ' . $client['prenom'] . ' !', 'success');
?>