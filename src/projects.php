<?php
require_once 'header.php';
require_once '../config.php';

// Traitement des actions CRUD
$message = '';
// CREATE
if (isset($_POST['add_project'])) {
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date_debut = $_POST['date_debut'] ?? null;
    $date_fin = $_POST['date_fin'] ?? null;
    if ($nom) {
        $stmt = $pdo->prepare('INSERT INTO projets (nom, description, date_debut, date_fin, created_by) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$nom, $description, $date_debut, $date_fin, $_SESSION['user_id']]);
        $message = 'Projet créé avec succès.';
    } else {
        $message = 'Le nom du projet est obligatoire.';
    }
}
// UPDATE
if (isset($_POST['edit_project'])) {
    $id = $_POST['id'] ?? null;
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date_debut = $_POST['date_debut'] ?? null;
    $date_fin = $_POST['date_fin'] ?? null;
    if ($id && $nom) {
        $stmt = $pdo->prepare('UPDATE projets SET nom=?, description=?, date_debut=?, date_fin=? WHERE id=?');
        $stmt->execute([$nom, $description, $date_debut, $date_fin, $id]);
        $message = 'Projet modifié avec succès.';
    }
}
// DELETE
if (isset($_POST['delete_project'])) {
    $id = $_POST['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM projets WHERE id=?');
        $stmt->execute([$id]);
        $message = 'Projet supprimé.';
    }
}
// Liste des projets
$projets = $pdo->query('SELECT p.*, u.username as auteur FROM projets p LEFT JOIN users u ON p.created_by = u.id ORDER BY p.id DESC')->fetchAll();
// Pour edit
$editProjet = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM projets WHERE id=?');
    $stmt->execute([$id]);
    $editProjet = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
 
    <link rel="stylesheet" href="../public/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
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
            <a href="projects.php" class="active"><span class="sidebar-icon">📁</span> Projets</a>
            <a href="tasks.php"><span class="sidebar-icon">🗒️</span> Tâches</a>
            <?php if ($_SESSION['role'] === 'admin') { echo '<a href="users.php"><span class="sidebar-icon">👤</span> Utilisateurs</a>'; } ?>
        </nav>
        <div class="sidebar-separator"></div>
        <div class="sidebar-logout">
            <a href="logout.php"><span class="sidebar-icon">🚪</span> Déconnexion</a>
        </div>
    </div>
    <div class="main-content container-fluid">
        <h1 class="mb-4">Gestion des projets</h1>
        <?php if ($message) echo '<div class="alert alert-info">'.$message.'</div>'; ?>
        <div class="row g-4">
            <div class="col-12">
                <div class="card mb-4 form-centered">
                    <div class="card-body">
                        <h5 class="card-title text-center"><?php echo $editProjet ? 'Modifier le projet' : 'Nouveau projet'; ?></h5>
                        <form method="post" class="row g-3 justify-content-center">
                            <?php if ($editProjet) echo '<input type="hidden" name="id" value="'.htmlspecialchars($editProjet['id']).'">'; ?>
                            <div class="col-12">
                                <label for="nom" class="form-label">Nom du projet</label>
                                <input type="text" class="form-control" id="nom" name="nom" required value="<?php echo htmlspecialchars($editProjet['nom'] ?? ''); ?>">
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description"><?php echo htmlspecialchars($editProjet['description'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="date_debut" class="form-label">Date de début</label>
                                <input type="date" class="form-control" id="date_debut" name="date_debut" value="<?php echo htmlspecialchars($editProjet['date_debut'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="date_fin" class="form-label">Date de fin</label>
                                <input type="date" class="form-control" id="date_fin" name="date_fin" value="<?php echo htmlspecialchars($editProjet['date_fin'] ?? ''); ?>">
                            </div>
                            <div class="col-12 text-end">
                                <?php if ($editProjet) { ?>
                                    <button type="submit" name="edit_project" class="btn btn-warning">Enregistrer</button>
                                    <a href="projects.php" class="btn btn-secondary">Annuler</a>
                                <?php } else { ?>
                                    <button type="submit" name="add_project" class="btn btn-primary">Créer</button>
                                <?php } ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Liste des projets</h5>
                        <div class="vertical-list-projects">
                            <?php foreach ($projets as $projet) { ?>
                                <div class="card project-card-vertical mb-3">
                                    <div class="card-body">
                                        <div><strong>Nom :</strong> <?php echo htmlspecialchars($projet['nom']); ?></div>
                                        <div><strong>Auteur :</strong> <?php echo htmlspecialchars($projet['auteur']); ?></div>
                                        <div><strong>Début :</strong> <?php echo htmlspecialchars($projet['date_debut']); ?></div>
                                        <div><strong>Fin :</strong> <?php echo htmlspecialchars($projet['date_fin']); ?></div>
                                        <div class="mt-2 d-flex gap-2 flex-wrap">
                                            <a href="projects.php?edit=<?php echo $projet['id']; ?>" class="btn btn-sm btn-outline-info">Éditer</a>
                                            <form method="post" action="projects.php" style="display:inline-block;">
                                                <input type="hidden" name="id" value="<?php echo $projet['id']; ?>">
                                                <button type="submit" name="delete_project" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ce projet ?');">Supprimer</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
