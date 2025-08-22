<?php
// Génère un hash sécurisé pour un mot de passe donné
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if ($password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Générateur de hash PHP</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>Générer le hash d'un mot de passe</h2>
    <form method="post" action="hashe.php">
        <label for="password">Mot de passe :</label>
        <input type="text" id="password" name="password" required>
        <button type="submit">Générer</button>
    </form>
    <?php if (!empty($hash)) { echo "<p><strong>Hash généré :</strong><br><code>$hash</code></p>"; } ?>
</body>
</html>
