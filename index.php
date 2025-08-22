<?php
// Point d'entrée de l'application
session_start();
require_once 'config.php';
// Redirige vers la page de connexion ou le tableau de bord selon l'état de session
if (!isset($_SESSION['user_id'])) {
    header('Location: src/login.php');
    exit();
} else {
    header('Location: src/dashboard.php');
    exit();
}
