<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['est_connecte'])) {
    $_SESSION['flash_success'] = "Veuillez vous connecter";
    header("Location: connexion.php");
    exit();
}


if($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id']) || !is_numeric($_POST['id']))
{
    die("Action non autorisé");
}

require 'connexion_db.php';

$requete = $pdo->prepare("DELETE FROM messages WHERE id = ?");
$requete->execute([$_POST['id']]);

header('Location: admin.php');