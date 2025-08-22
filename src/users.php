<?php
require_once 'header.php';
require_once '../config.php';
if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}
$message = '';
// CREATE
if (isset($_POST['add_user'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'member';
    if ($username && $password && in_array($role, ['admin','member'])) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
        try {
            $stmt->execute([$username, $hash, $role]);
            $message = 'Utilisateur créé avec succès.';
        } catch (PDOException $e) {
            $message = "Erreur : nom d'utilisateur déjà utilisé.";
        }
    } else {
        $message = 'Tous les champs sont obligatoires.';
    }
}
// UPDATE
if (isset($_POST['edit_user'])) {
    $id = $_POST['id'] ?? null;
    $username = trim($_POST['username'] ?? '');
    $role = $_POST['role'] ?? 'member';
    if ($id && $username && in_array($role, ['admin','member'])) {
        $stmt = $pdo->prepare('UPDATE users SET username=?, role=? WHERE id=?');
        $stmt->execute([$username, $role, $id]);
        $message = 'Utilisateur modifié.';
    }
}
// RESET PASSWORD
if (isset($_POST['reset_password'])) {
    $id = $_POST['id'] ?? null;
    $newpass = $_POST['new_password'] ?? '';
    if ($id && $newpass) {
        $hash = password_hash($newpass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET password=? WHERE id=?');
        $stmt->execute([$hash, $id]);
        $message = 'Mot de passe réinitialisé.';
    }
}
// DELETE
if (isset($_POST['delete_user'])) {
    $id = $_POST['id'] ?? null;
    if ($id && $id != $_SESSION['user_id']) {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id=?');
        $stmt->execute([$id]);
        $message = 'Utilisateur supprimé.';
    } else {
        $message = 'Vous ne pouvez pas supprimer votre propre compte.';
    }
}
// Liste des utilisateurs
$users = $pdo->query('SELECT * FROM users ORDER BY id')->fetchAll();
// Pour edit
$editUser = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id=?');
    $stmt->execute([$id]);
    $editUser = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des utilisateurs</title>
    <link rel="stylesheet" href="../public/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="mb-3">Gestion des utilisateurs</h1>
                <?php if ($message) { echo '<div class="alert alert-info">'.htmlspecialchars($message).'</div>'; } ?>
            </div>
        </div>
    <div class="sidebar">
        <div class="sidebar-logo">
            <img src="../public/logo.png" alt="Logo" onerror="this.style.display='none'">
            <span>Projets+Collab</span>
        </div>
        <nav>
            <a href="dashboard.php"><span class="sidebar-icon">🏠</span> Tableau de bord</a>
            <a href="projects.php"><span class="sidebar-icon">📁</span> Projets</a>
            <a href="tasks.php"><span class="sidebar-icon">🗒️</span> Tâches</a>
            <a href="users.php" class="active"><span class="sidebar-icon">👤</span> Utilisateurs</a>
        </nav>
        <div class="sidebar-separator"></div>
        <div class="sidebar-logout">
            <a href="logout.php"><span class="sidebar-icon">🚪</span> Déconnexion</a>
        </div>
    </div>
    <div class="main-content">
        <h1>Gestion des utilisateurs</h1>
        <?php if ($message) { echo '<div class="alert alert-info">'.$message.'</div>'; } ?>
        <!-- Formulaire création/édition -->
        <div class="card mb-4 p-3">
            <h3><?php echo $editUser ? 'Modifier' : 'Ajouter'; ?> un utilisateur</h3>
            <form method="post" class="row g-3">
                <?php if ($editUser) { ?>
                    <input type="hidden" name="id" value="<?php echo $editUser['id']; ?>">
                <?php } ?>
                <div class="col-md-4">
                    <label class="form-label">Nom d'utilisateur</label>
                    <input type="text" name="username" class="form-control" required value="<?php echo $editUser ? htmlspecialchars($editUser['username']) : ''; ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Rôle</label>
                    <select name="role" class="form-select">
                        <option value="member" <?php if ($editUser && $editUser['role']==='member') echo 'selected'; ?>>Membre</option>
                        <option value="admin" <?php if ($editUser && $editUser['role']==='admin') echo 'selected'; ?>>Admin</option>
                    </select>
                </div>
                <?php if (!$editUser) { ?>
                <div class="col-md-4">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <?php } ?>
                <div class="col-12">
                    <button type="submit" name="<?php echo $editUser ? 'edit_user' : 'add_user'; ?>" class="btn btn-primary">
                        <?php echo $editUser ? 'Enregistrer' : 'Ajouter'; ?>
                    </button>
                    <?php if ($editUser) { ?>
                        <a href="users.php" class="btn btn-secondary">Annuler</a>
                    <?php } ?>
                </div>
            </form>
            <?php if ($editUser) { ?>
            <form method="post" class="mt-3 row g-3">
                <input type="hidden" name="id" value="<?php echo $editUser['id']; ?>">
                <div class="col-md-6">
                    <label class="form-label">Nouveau mot de passe</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
                <div class="col-12">
                    <button type="submit" name="reset_password" class="btn btn-warning">Réinitialiser le mot de passe</button>
                </div>
            </form>
            <?php } ?>
        </div>
        <!-- Liste des utilisateurs -->
        <div class="card p-3">
            <h3>Utilisateurs existants</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom d'utilisateur</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u) { ?>
                    <tr>
                        <td><?php echo $u['id']; ?></td>
                        <td><?php echo htmlspecialchars($u['username']); ?></td>
                        <td><?php echo $u['role'] === 'admin' ? '<span class="badge bg-primary">Admin</span>' : '<span class="badge bg-secondary">Membre</span>'; ?></td>
                        <td>
                            <a href="users.php?edit=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-info">Éditer</a>
                            <?php if ($u['id'] != $_SESSION['user_id']) { ?>
                            <form method="post" action="users.php" style="display:inline-block;">
                                <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                                <button type="submit" name="delete_user" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cet utilisateur ?');">Supprimer</button>
                            </form>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
