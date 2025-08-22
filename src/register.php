<?php
// Page d'inscription utilisateur
require_once '../config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'membre';
    if ($username && $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
        try {
            $stmt->execute([$username, $hash, $role]);
            $message = 'Inscription réussie, connectez-vous.';
        } catch (PDOException $e) {
            $message = "Erreur : nom d'utilisateur déjà utilisé.";
        }
    } else {
        $message = 'Veuillez remplir tous les champs.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <h2>Inscription</h2>
    <?php if ($message) echo '<p>'.$message.'</p>'; ?>
    <form method="post" action="register.php">
        <label for="username">Nom d'utilisateur :</label>
        <input type="text" id="username" name="username" required><br>
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required><br>
        <label for="role">Rôle :</label>
        <select id="role" name="role">
            <option value="membre">Membre</option>
            <option value="admin">Admin</option>
        </select><br>
        <button type="submit">S'inscrire</button>
    </form>
    <p><a href="login.php">Déjà inscrit ? Se connecter</a></p>
</body>
</html>
