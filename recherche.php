<?php
require 'connection.php';

// Vérification de l'accès (Cookie obligatoire)
if (!isset($_COOKIE['auth_user'])) {
    header("Location: ajout.php");
    exit();
}

$results = [];
if (isset($_POST['rechercher'])) {
    $sql = "SELECT p.nom, p.prenom, p.mail, p.depart, pr.niveau 
            FROM personne p 
            JOIN pratique pr ON p.id_personne = pr.id_personne 
            WHERE pr.id_sport = ? AND pr.niveau = ? AND p.depart = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['sport'], $_POST['niveau'], $_POST['depart']]);
    $results = $stmt->fetchAll();
}

$sports = $pdo->query("SELECT * FROM sport")->fetchAll();
$departs = $pdo->query("SELECT DISTINCT depart FROM personne")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head><title>Recherche de partenaires</title></head>
<link rel="stylesheet" href="fichier.css">
<link rel="stylesheet" href="footer.css">
<body>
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
    <a href="index.php">Accueil</a> | <a href="ajout.php">Inscription</a>
    
    <form method="post">
        Sport : <select name="sport">
            <?php foreach ($sports as $s): ?>
                <option value="<?php echo $s['id_sport']; ?>" <?php if(isset($_POST['sport']) && $_POST['sport'] == $s['id_sport']) echo 'selected'; ?>>
                    <?php echo $s['design']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        Niveau : <select name="niveau">
            <?php $nivs = ['débutant', 'confirmé', 'pro', 'supporter']; 
            foreach($nivs as $n): ?>
                <option <?php if(isset($_POST['niveau']) && $_POST['niveau'] == $n) echo 'selected'; ?>><?php echo $n; ?></option>
            <?php endforeach; ?>
        </select>

        Département : <select name="depart">
            <?php foreach ($departs as $d): ?>
                <option <?php if(isset($_POST['depart']) && $_POST['depart'] == $d['depart']) echo 'selected'; ?>><?php echo $d['depart']; ?></option>
            <?php endforeach; ?>
        </select>

        <input type="submit" name="rechercher" value="Trouver des partenaires">
    </form>

    <?php if ($results): ?>
        <table border="1">
            <tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Départ</th><th>Niveau</th></tr>
            <?php foreach ($results as $r): ?>
                <tr>
                    <td><?php echo $r['nom']; ?></td>
                    <td><?php echo $r['prenom']; ?></td>
                    <td><?php echo $r['mail']; ?></td>
                    <td><?php echo $r['depart']; ?></td>
                    <td><?php echo $r['niveau']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
    
     <?php include 'footer.php'; ?>
</body>
</html>