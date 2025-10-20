<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//traitement du formulaire POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //verifier que les champs sont remplies
    if (!empty($_POST['nom']) && !empty($_POST['email']) && !empty($_POST['contenu'])) {
        //ajout a la bdd
        require 'connexion_db.php';
        /** @var PDO $pdo */

        //preparation de la requete pour eviter les injections sql
        $requete = $pdo->prepare("INSERT INTO messages (nom,email,contenu) VALUES  (?, ?, ?)");

        //execution avec en params les valeurs à inserer
        $requete->execute([$_POST['nom'], $_POST['email'], $_POST['contenu']]);

        $_SESSION['flash_success'] = "Votre message a bien été envoyé !";

        //redirection vers la page du blog
        header("Location: blog.php");
        //fin du script
        exit();
    }
}

include 'header.php';
?>
<h1>
    Contact
</h1>
<form style="display: flex;flex-direction: column;gap: 10px" method="post">
    <input type="text" name="nom" placeholder="Nom" required>
    <input type="email" name="email" placeholder="Email" required>
    <textarea name="contenu" rows="10" required placeholder="Votre message"></textarea>
    <button type="submit">
        Envoyer
    </button>
</form>
<?php
include 'footer.php';
?>