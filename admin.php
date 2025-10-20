<!-- CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  contenu TEXT NOT NULL,
  lu TINYINT(1) NOT NULL DEFAULT 0,
  date_reception DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) -->


<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php include 'header.php';?>

<?php if (isset($_SESSION['est_connecte']) &&  $_SESSION['est_connecte']):
    echo "<h1>Panneau d'administration</h1>"; ?><hr>
<?php else:
        $_SESSION['flash_success'] = "Veuillez vous connecter";
        header("Location: connexion.php");
        exit();?>
<?php endif; ?>

<?php
require 'connexion_db.php';
$requete = $pdo->query("SELECT * FROM messages ORDER BY date_reception DESC");
?>

<?php while ($messages = $requete->fetch(PDO::FETCH_ASSOC)): ?>
<article style="background-color: <?= $messages['lu'] ? '#fff' : '#f0f0f0' ?>; font-weight: <?= $messages['lu'] ? 'normal' : 'bold' ?>; padding: 10px; border-radius: 8px; margin-bottom: 10px;">
        <h2><?= htmlspecialchars($messages['nom']) ?></h2>
        <p><?= htmlspecialchars($messages['email']) ?></p>


        <div>
            <?php
                echo nl2br(htmlspecialchars($messages['contenu']));
            ?>
            
            <p>
                <em>
                    Reçu le <?php echo date("d/m/Y H:i", strtotime($messages['date_reception'])); ?>
                </em>
            </p>
        </div>

        <div style="display:flex;gap:10px">
            <?php if (!$messages['lu']): ?>
                <form action="marquer_lu.php" method="post">
                    <input type="hidden" name="id" value="<?= (int)$messages['id'] ?>">
                    <button type="submit" style="font-weight:bold; color:green">
                        Marquer comme lu
                    </button>
                </form>
            <?php endif; ?>


            <form action="supprimer_message.php" method="post">
                <input type="hidden" name="id" value="<?php echo $messages['id'] ?>">
                <button type="submit" style="font-weight: bold;color: red">
                    Supprimer le message
                </button>
            </form>

        </div>
    </article>
    <hr>
<?php endwhile; ?>

<?php
include 'footer.php';
?>