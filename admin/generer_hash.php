<?php
// ================================================
// GÉNÉRER UN HASH POUR LE MOT DE PASSE ADMIN
// Fichier : admin/generer_hash.php
// Accédez à ce fichier une fois, copiez le hash, puis supprimez ce fichier
// ================================================

$mot_de_passe = "admin123";
$hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Générer Hash</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f4f4f4;
        }
        .result {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        code {
            background: #f8f9fa;
            padding: 10px;
            display: block;
            margin: 10px 0;
            border-radius: 4px;
            word-break: break-all;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="result">
        <h1>🔐 Hash généré pour "admin123"</h1>
        
        <p><strong>Mot de passe :</strong> <?php echo $mot_de_passe; ?></p>
        
        <p><strong>Hash généré :</strong></p>
        <code><?php echo $hash; ?></code>
        
        <hr>
        
        <h2>📝 Instructions :</h2>
        <ol>
            <li>Copiez le hash ci-dessus</li>
            <li>Ouvrez le fichier <code>admin/login_admin.php</code></li>
            <li>Remplacez la ligne avec <code>$admin_password_hash</code> par :</li>
        </ol>
        
        <code>$admin_password_hash = '<?php echo $hash; ?>';</code>
        
        <div class="warning">
            ⚠️ <strong>IMPORTANT :</strong> Supprimez ce fichier (generer_hash.php) après avoir copié le hash !
        </div>
    </div>
</body>
</html>