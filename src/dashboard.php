<?php
session_start();
require_once '../config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
// Statistiques dynamiques
$nbProjets = $pdo->query('SELECT COUNT(*) FROM projets')->fetchColumn();
$nbTaches = $pdo->query('SELECT COUNT(*) FROM taches')->fetchColumn();
$nbUtilisateurs = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$nbAFaire = $pdo->query("SELECT COUNT(*) FROM taches WHERE statut = 'a_faire'")->fetchColumn();
$nbEnCours = $pdo->query("SELECT COUNT(*) FROM taches WHERE statut = 'en_cours'")->fetchColumn();
$nbTerminees = $pdo->query("SELECT COUNT(*) FROM taches WHERE statut = 'terminee'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="../public/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">
            <img src="../public/logo.png" alt="Logo" onerror="this.style.display='none'">
            <span>Projets+Collab</span>
        </div>
        <nav>
            <a href="dashboard.php" class="active"><span class="sidebar-icon">🏠</span> Tableau de bord</a>
            <a href="projects.php"><span class="sidebar-icon">📁</span> Projets</a>
            <a href="tasks.php"><span class="sidebar-icon">🗒️</span> Tâches</a>
            <?php if ($_SESSION['role'] === 'admin') { echo '<a href="users.php"><span class="sidebar-icon">👤</span> Utilisateurs</a>'; } ?>
        </nav>
        <div class="sidebar-separator"></div>
        <div class="sidebar-logout">
            <a href="logout.php"><span class="sidebar-icon">🚪</span> Déconnexion</a>
        </div>
    </div>
    <div class="main-content">
        <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['username']); ?> !</h1>
        <div class="d-flex gap-4 flex-wrap mb-4">
            <div class="card text-center stat-card shadow-sm p-3 flex-fill" style="min-width:210px;max-width:260px;">
                <div class="stat-icon mb-2" style="font-size:2.2rem;color:#1a7c7c;">👤</div>
                <div class="stat-label">Utilisateurs</div>
                <div class="stat-value fs-2 fw-bold"><?php echo $nbUtilisateurs; ?></div>
            </div>
            <div class="card text-center stat-card shadow-sm p-3 flex-fill" style="min-width:210px;max-width:260px;">
                <div class="stat-icon mb-2" style="font-size:2.2rem;color:#2b4e72;">📁</div>
                <div class="stat-label">Projets</div>
                <div class="stat-value fs-2 fw-bold"><?php echo $nbProjets; ?></div>
            </div>
            <div class="card text-center stat-card shadow-sm p-3 flex-fill" style="min-width:210px;max-width:260px;">
                <div class="stat-icon mb-2" style="font-size:2.2rem;color:#eebd89;">🗒️</div>
                <div class="stat-label">Tâches</div>
                <div class="stat-value fs-2 fw-bold"><?php echo $nbTaches; ?></div>
            </div>
        </div>
        <div class="card">
            <h2>Statistiques du projet</h2>
            <div style="display: flex; gap: 32px; flex-wrap: wrap;">
                <div>
                    <canvas id="chartTaches" width="220" height="220"></canvas>
                </div>
                <div>
                    <ul>
                        <li><strong>Projets actifs :</strong> <span id="nbProjets"><?php echo $nbProjets; ?></span></li>
                        <li><strong>Tâches à faire :</strong> <span id="nbAFaire"><?php echo $nbAFaire; ?></span></li>
                        <li><strong>Tâches en cours :</strong> <span id="nbEnCours"><?php echo $nbEnCours; ?></span></li>
                        <li><strong>Tâches terminées :</strong> <span id="nbTerminees"><?php echo $nbTerminees; ?></span></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card">
            <h2>Bienvenue sur votre espace de gestion collaborative !</h2>
            <p>Utilisez le menu à gauche pour gérer vos projets, tâches et utilisateurs.</p>
        </div>
    </div>
    <script>
        // Données dynamiques PHP -> JS
        const nbAFaire = <?php echo $nbAFaire; ?>;
        const nbEnCours = <?php echo $nbEnCours; ?>;
        const nbTerminees = <?php echo $nbTerminees; ?>;
        const ctx = document.getElementById('chartTaches').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['À faire', 'En cours', 'Terminées'],
                datasets: [{
                    data: [nbAFaire, nbEnCours, nbTerminees],
                    backgroundColor: ['#eebd89', '#ffd803', '#43b97f'],
                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
</body>
</html>
