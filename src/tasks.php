<?php
require_once 'header.php';
require_once '../config.php';

// Récupérer les projets pour la sélection
$projets = $pdo->query('SELECT id, nom FROM projets ORDER BY nom')->fetchAll();
// Récupérer les utilisateurs pour l'assignation
$users = $pdo->query("SELECT id, username FROM users ORDER BY username")->fetchAll();

// Traitement CRUD tâches
$message = '';
// CREATE
if (isset($_POST['add_task'])) {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $statut = $_POST['statut'] ?? 'a_faire';
    $assignee_id = $_POST['assignee_id'] ?? null;
    $date_echeance = $_POST['date_echeance'] ?? null;
    $projet_id = $_POST['projet_id'] ?? null;
    if ($titre && $projet_id) {
        $stmt = $pdo->prepare('INSERT INTO taches (projet_id, titre, description, statut, assignee_id, date_echeance) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$projet_id, $titre, $description, $statut, $assignee_id, $date_echeance]);
        $message = 'Tâche créée avec succès.';
    } else {
        $message = 'Le titre et le projet sont obligatoires.';
    }
}
// UPDATE
if (isset($_POST['edit_task'])) {
    $id = $_POST['id'] ?? null;
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $statut = $_POST['statut'] ?? 'a_faire';
    $assignee_id = $_POST['assignee_id'] ?? null;
    $date_echeance = $_POST['date_echeance'] ?? null;
    $projet_id = $_POST['projet_id'] ?? null;
    if ($id && $titre && $projet_id) {
        $stmt = $pdo->prepare('UPDATE taches SET projet_id=?, titre=?, description=?, statut=?, assignee_id=?, date_echeance=? WHERE id=?');
        $stmt->execute([$projet_id, $titre, $description, $statut, $assignee_id, $date_echeance, $id]);
        $message = 'Tâche modifiée avec succès.';
    }
}
// DELETE
if (isset($_POST['delete_task'])) {
    $id = $_POST['id'] ?? null;
    if ($id) {
        // Supprimer d'abord les commentaires liés à la tâche
        $stmtComments = $pdo->prepare('DELETE FROM commentaires WHERE tache_id=?');
        $stmtComments->execute([$id]);
        // Puis supprimer la tâche
        $stmt = $pdo->prepare('DELETE FROM taches WHERE id=?');
        try {
            $stmt->execute([$id]);
            $message = 'Tâche et commentaires associés supprimés.';
        } catch (PDOException $e) {
            $message = "Erreur lors de la suppression de la tâche : " . $e->getMessage();
        }
    }
}
// Ajout d'un commentaire
if (isset($_POST['add_comment']) && isset($_POST['tache_id']) && !empty(trim($_POST['contenu']))) {
    $contenu = trim($_POST['contenu']);
    $tache_id = $_POST['tache_id'];
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare('INSERT INTO commentaires (tache_id, user_id, contenu) VALUES (?, ?, ?)');
    $stmt->execute([$tache_id, $user_id, $contenu]);
    $message = 'Commentaire ajouté.';
}
// Liste des tâches (avec jointure projet et utilisateur)
$taches = $pdo->query('SELECT t.*, p.nom as projet, u.username as assignee FROM taches t LEFT JOIN projets p ON t.projet_id = p.id LEFT JOIN users u ON t.assignee_id = u.id ORDER BY t.id DESC')->fetchAll();
// Pour edit
$editTache = null;
$comments = [];
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM taches WHERE id=?');
    $stmt->execute([$id]);
    $editTache = $stmt->fetch();
    // Charger les commentaires de la tâche
    $stmt = $pdo->prepare('SELECT c.*, u.username FROM commentaires c JOIN users u ON c.user_id = u.id WHERE c.tache_id = ? ORDER BY c.created_at ASC');
    $stmt->execute([$id]);
    $comments = $stmt->fetchAll();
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
            <a href="projects.php"><span class="sidebar-icon">📁</span> Projets</a>
            <a href="tasks.php" class="active"><span class="sidebar-icon">🗒️</span> Tâches</a>
            <?php if ($_SESSION['role'] === 'admin') { echo '<a href="users.php"><span class="sidebar-icon">👤</span> Utilisateurs</a>'; } ?>
        </nav>
        <div class="sidebar-separator"></div>
        <div class="sidebar-logout">
            <a href="logout.php"><span class="sidebar-icon">🚪</span> Déconnexion</a>
        </div>
    </div>
    <div class="main-content container-fluid">
        <h1 class="mb-4">Gestion des tâches</h1>
        <?php if ($message) echo '<div class="alert alert-info">'.$message.'</div>'; ?>
        <div class="row">
            <div class="col-12">
                <div class="card mb-4 form-centered">
                    <div class="card-body">
                        <h5 class="card-title text-center"><?php echo $editTache ? 'Modifier la tâche' : 'Nouvelle tâche'; ?></h5>
                        <form method="post" class="row g-3 justify-content-center">
                            <?php if ($editTache) echo '<input type="hidden" name="id" value="'.htmlspecialchars($editTache['id']).'">'; ?>
                            <div class="col-12">
                                <label for="titre" class="form-label">Titre</label>
                                <input type="text" class="form-control" id="titre" name="titre" required value="<?php echo htmlspecialchars($editTache['titre'] ?? ''); ?>">
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description"><?php echo htmlspecialchars($editTache['description'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="date_echeance" class="form-label">Date d'échéance</label>
                                <input type="date" class="form-control" id="date_echeance" name="date_echeance" value="<?php echo htmlspecialchars($editTache['date_echeance'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="projet_id" class="form-label">Projet</label>
                                <select class="form-select" id="projet_id" name="projet_id" required>
                                    <option value="">Sélectionner...</option>
                                    <?php foreach ($projets as $projet) {
                                        $selected = ($editTache && $editTache['projet_id'] == $projet['id']) ? 'selected' : '';
                                        echo '<option value="'.$projet['id'].'" '.$selected.'>'.htmlspecialchars($projet['nom']).'</option>';
                                    } ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="assignee_id" class="form-label">Assigner à</label>
                                <select class="form-select" id="assignee_id" name="assignee_id">
                                    <option value="">Non assignée</option>
                                    <?php foreach ($users as $user) {
                                        $selected = ($editTache && $editTache['assignee_id'] == $user['id']) ? 'selected' : '';
                                        echo '<option value="'.$user['id'].'" '.$selected.'>'.htmlspecialchars($user['username']).'</option>';
                                    } ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="statut" class="form-label">Statut</label>
                                <select class="form-select" id="statut" name="statut">
                                    <option value="a_faire" <?php if (($editTache['statut'] ?? '') == 'a_faire') echo 'selected'; ?>>À faire</option>
                                    <option value="en_cours" <?php if (($editTache['statut'] ?? '') == 'en_cours') echo 'selected'; ?>>En cours</option>
                                    <option value="terminee" <?php if (($editTache['statut'] ?? '') == 'terminee') echo 'selected'; ?>>Terminée</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <?php if ($editTache) { ?>
                                    <button type="submit" name="edit_task" class="btn btn-warning">Enregistrer</button>
                                    <a href="tasks.php" class="btn btn-secondary">Annuler</a>
                                <?php } else { ?>
                                    <button type="submit" name="add_task" class="btn btn-primary">Créer</button>
                                <?php } ?>
                            </div>
                        </form>
                        <?php if ($editTache) { ?>
                            <!-- Commentaires de la tâche -->
                            <div class="card mb-3">
                                <h4>Commentaires</h4>
                                <?php if (count($comments) === 0) { ?>
                                    <p class="text-muted">Aucun commentaire pour cette tâche.</p>
                                <?php } else { ?>
                                    <ul class="list-group mb-2">
                                        <?php foreach ($comments as $c) { ?>
                                            <li class="list-group-item">
                                                <strong><?php echo htmlspecialchars($c['username']); ?></strong>
                                                <span class="text-muted" style="font-size: 0.9em;">(<?php echo date('d/m/Y H:i', strtotime($c['created_at'])); ?>)</span><br>
                                                <?php echo nl2br(htmlspecialchars($c['contenu'])); ?>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                <?php } ?>
                                <form method="post" class="mt-2">
                                    <input type="hidden" name="tache_id" value="<?php echo $editTache['id']; ?>">
                                    <div class="mb-2">
                                        <textarea name="contenu" class="form-control" rows="2" placeholder="Ajouter un commentaire..." required></textarea>
                                    </div>
                                    <button type="submit" name="add_comment" class="btn btn-sm btn-success">Ajouter</button>
                                </form>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mx-auto d-flex flex-column align-items-center" style="float:none;">
                <div class="card mb-4">
                        <div class="d-flex justify-content-center">
    <div class="table-responsive p-4" style="max-width: 900px; background: #fff; border-radius: 12px; box-shadow: 0 2px 12px #e3e6ee80;">
        <table class="table table-striped align-middle table-bordered">
        <thead class="table-light">
            <tr>
                <th scope="col">Titre</th>
                <th scope="col">Projet</th>
                <th scope="col">Assigné à</th>
                <th scope="col">Statut</th>
                <th scope="col">Échéance</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($taches as $tache) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($tache['titre']); ?></td>
                    <td><?php echo htmlspecialchars($tache['projet']); ?></td>
                    <td><?php echo htmlspecialchars($tache['assignee']); ?></td>
                    <td>
                        <span class="badge <?php if ($tache['statut'] === 'a_faire') echo 'bg-secondary'; elseif ($tache['statut'] === 'en_cours') echo 'bg-info'; else echo 'bg-success'; ?>">
                            <?php if ($tache['statut'] === 'a_faire') echo 'À faire'; elseif ($tache['statut'] === 'en_cours') echo 'En cours'; else echo 'Terminée'; ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($tache['date_echeance']); ?></td>
                    <td>
                        <a href="tasks.php?edit=<?php echo $tache['id']; ?>" class="btn btn-sm btn-outline-info me-1">Éditer</a>
                        <form method="post" action="tasks.php" style="display:inline-block;">
                            <input type="hidden" name="id" value="<?php echo $tache['id']; ?>">
                            <button type="submit" name="delete_task" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette tâche ?');">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
        </table>
    </div>
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
