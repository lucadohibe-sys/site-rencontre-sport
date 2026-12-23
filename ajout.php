<?php
require 'connection.php';

// Pré-remplissage si déjà identifié (via cookie ou URL)
$email_val = $_COOKIE['auth_user'] ?? ($_GET['email'] ?? '');
$nom = $prenom = $depart = "";

if ($email_val) {
    $stmt = $pdo->prepare("SELECT * FROM personne WHERE mail = ?");
    $stmt->execute([$email_val]);
    $p = $stmt->fetch();
    if ($p) {
        $nom = $p['nom']; $prenom = $p['prenom']; $depart = $p['depart'];
    }
}

// Ajouter un nouveau sport
if (isset($_POST['add_sport'])) {
    $nouveau_sport = $_POST['nouveau_sport'];
    $ins = $pdo->prepare("INSERT INTO sport (design) VALUES (?)");
    $ins->execute([$nouveau_sport]);
    header("Location: ajout.php");
}

// Enregistrement final
if (isset($_POST['inscrire'])) {
    // 1. Gérer la personne (INSERT ou UPDATE)
    $stmt = $pdo->prepare("INSERT INTO personne (nom, prenom, depart, mail) 
                           VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE id_personne=LAST_INSERT_ID(id_personne)");
    $stmt->execute([$_POST['nom'], $_POST['prenom'], $_POST['depart'], $_POST['mail']]);
    $id_p = $pdo->lastInsertId();

    // 2. Enregistrer la pratique
    $stmt = $pdo->prepare("REPLACE INTO pratique (id_personne, id_sport, niveau) VALUES (?, ?, ?)");
    $stmt->execute([$id_p, $_POST['id_sport'], $_POST['niveau']]);
    
    echo "Inscription réussie ! Votre ID est : " . $id_p;
}

$sports_list = $pdo->query("SELECT * FROM sport")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head><title>Inscription</title></head>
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
                <td><img src="images_sport/image2.JPG" width="100" height="100" alt="Sport 8"></td>S
            </tr>
        </table>
        <hr>
    </header>
    </header>
    <h1>Bienvenue sur le Site de Rencontres Sportives LucadoMeeting</h1>
<body>
    <a href="index.php">Accueil</a>
    <a href="recherche.php">Recherche</a>
    <form method="post">
        Nom : <input type="text" name="nom" value="<?php echo $nom; ?>" required><br>
        Prénom : <input type="text" name="prenom" value="<?php echo $prenom; ?>" required><br>
        Département : <input type="text" name="depart" value="<?php echo $depart; ?>" required><br>
        Email : <input type="email" name="mail" value="<?php echo $email_val; ?>" required><br>
        
        Sport : 
        <select name="id_sport">
            <?php foreach ($sports_list as $s): ?>
                <option value="<?php echo $s['id_sport']; ?>"><?php echo $s['design']; ?></option>
            <?php endforeach; ?>
        </select><br>

        Niveau : 
        <select name="niveau">
            <option>débutant</option><option>confirmé</option><option>pro</option><option>supporter</option>
        </select><br>

        <input type="submit" name="inscrire" value="S'enregistrer">
    </form>

    <hr>
    <h4>Ajouter un sport inexistant :</h4>
    <form method="post">
        Nom du sport : <input type="text" name="nouveau_sport" required>
        <input type="submit" name="add_sport" value="Ajouter le sport">
        <?php include 'footer.php'; ?>
    </form>
</body>
</html>