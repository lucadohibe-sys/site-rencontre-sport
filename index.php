<?php
require 'connection.php';
$message = "";
$user_name = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $stmt = $pdo->prepare("SELECT * FROM personne WHERE mail = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        setcookie("auth_user", $email, time() + 3600);
        $user_name = $user['prenom'] . " " . $user['nom'];
        $message = "Bienvenue, $user_name !";
    } else {
        header("Location: ajout.php?email=" . urlencode($email));
        exit();
    }
}

$sports = $pdo->query("SELECT design FROM sport")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head><title>Accueil - ENASTIC Rencontres</title></head>
<link rel="stylesheet" href="fichier.css">
<link rel="stylesheet" href="footer.css">

    <header class="site-header">
        <div class="header-info">
            <h2>Ecole Nationale Supérieure des TIC</h2>
            <h3>***** ENASTIC *****</h3>
        </div>

        <table class="header-banner">
            <tr>
                <td><img src="images_sport/rugby.JPG" width="100" height="100" alt="Sport 1"></td>
                <td><img src="images_sport/basketball.JPG" width="100" height="100" alt="Sport 2"></td>
                <td><img src="images_sport/image1.JPG" width="100" height="100" alt="Sport 3"></td>
                <td><img src="images_sport/athletisme1.JPG" width="100" height="100" alt="Sport 4"></td>
                <td><img src="images_sport/athletisme2.JPG" width="100" height="100" alt="Sport 5"></td>
                <td><img src="images_sport/rugby.JPG" width="100" height="100" alt="Sport 6"></td>
                <td><img src="images_sport/rugby1.JPG" width="100" height="100" alt="Sport 7"></td>
                <td><img src="images_sport/image2.JPG" width="100" height="100" alt="Sport 8"></td>
            </tr>
        </table>
        <hr>
    </header>
    </header>
    
       
    <h1>Bienvenue sur le Site de Rencontres Sportives LucadoMeeting</h1>
   <a href="index.php">Accueil</a>
    
    <?php if ($message): ?>
        <p><strong><?php echo $message; ?></strong></p>
        <a href="recherche.php">Aller à la recherche</a> | 
        <a href="ajout.php">S'inscrire pour un autre sport</a>
    <?php else: ?>
        <form method="post">
            Email : <input type="email" name="email" required>
            <input type="submit" name="login" value="S'identifier">
        </form>
        <p><a href="ajout.php">Pas encore inscrit ? Cliquez ici</a></p>
    <?php endif; ?>

    <h3>Nos Sports : </h3>
    <h4><p>Football,Handball,Volleyball,RUgby,Box,athletisme...</p></h4>
    <ul>
        <?php foreach ($sports as $s): ?>
            <li><?php echo $s['design']; ?></li>
        <?php endforeach; ?>
           <?php include 'footer.php'; ?>

    </ul>
</body>
</html>