<?php
session_start();
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BLOG PHP</title>
</head>
<body>
<nav>
    <a href="blog.php">Accueil</a>
    <a href="ajout_article.php">Ajouter un article</a>

    <?php if (empty($_SESSION['est_connecte'])): ?>
        <a href="connexion.php">Connexion</a>
        <a href="inscription.php">S'inscrire</a>

    <?php else: ?>
        <a href="deconnexion.php">Se deconnecter</a>
    <?php endif; ?>
</nav>