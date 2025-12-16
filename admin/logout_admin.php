<?php
// ================================================
// DÉCONNEXION ADMINISTRATEUR
// Fichier : admin/logout_admin.php
// ================================================

session_start();

// Supprimer les variables admin
unset($_SESSION['admin']);
unset($_SESSION['admin_username']);

// Rediriger vers la page de connexion
header('Location: login_admin.php');
exit();
?>