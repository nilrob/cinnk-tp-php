<?php
require 'connexion_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['titre']) && !empty($_POST['contenu']) && !empty($_POST['id'])){
    $requete = $pdo->prepare("UPDATE articles SET titre = ?, contenu = ? WHERE id = ?");
    $requete->execute([$_POST['titre'], $_POST['contenu'], $_POST['id']]);

    header("Location: blog.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST['titre']) && empty($_POST['contenu']) && !empty($_POST['id'])){
    $requete = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $requete->execute([$_POST['id']]);
    $article = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$article){
        echo "<p>Article introuvable.</p>";
        exit();
    }
} else if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p>Aucun article sélectionné.</p>";
    exit();
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un article</title>
</head>
<body>
<h1>Modifier un article</h1>

<form style="display: flex;flex-direction: column;gap: 10px" method="post">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($article['id']) ?>">
    <input type="text" name="titre" value="<?php echo htmlspecialchars($article['titre']) ?>" required>
    <textarea name="contenu" rows="10" required><?php echo htmlspecialchars($article['contenu']) ?></textarea>
    <button type="submit">Mettre à jour</button>
</form>

</body>
</html>


