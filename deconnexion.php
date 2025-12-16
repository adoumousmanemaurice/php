<?php
// ================================================
// DÉCONNEXION DE L'UTILISATEUR
// Fichier : deconnexion.php
// ================================================

require_once 'config.php';

// Détruire toutes les variables de session
session_unset();

// Détruire la session
session_destroy();

// Rediriger vers la page d'accueil avec un message
session_start(); // Redémarrer pour afficher le message
rediriger('index.php', 'Vous avez été déconnecté avec succès.', 'success');
?>