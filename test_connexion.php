<?php
require_once 'config.php';

echo "<h1>Test de connexion</h1>";

// Tester la récupération des articles
$sql = "SELECT * FROM articles LIMIT 3";
$stmt = $pdo->query($sql);
$articles = $stmt->fetchAll();

echo "<h2>Articles en base :</h2><ul>";
foreach ($articles as $article) {
    echo "<li>{$article['nom']} - {$article['prix']}€</li>";
}
echo "</ul>";

echo "<p style='color: green;'>✅ Connexion réussie !</p>";
?>