<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['est_connecte'])) {
    $_SESSION['flash_error'] = "Accès refusé. Veuillez vous connecter.";
    header("Location: connexion.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die("Action non autorisée");
}

require 'connexion_db.php';
$requete = $pdo->prepare("UPDATE messages SET lu = 1 WHERE id = ?");
$requete->execute([ (int)$_POST['id'] ]);

header('Location: admin.php');
exit();