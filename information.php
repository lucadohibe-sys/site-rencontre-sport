<?php
require 'connection.php';

// On récupère les ID passés dans l'URL
$id_p = $_GET['id_p'] ?? null;
$id_s = $_GET['id_s'] ?? null;

if (!$id_p || !$id_s) {
    header("Location: index.php");
    exit();
}

// Requête pour récupérer les détails de la personne et son sport
$sql = "SELECT p.*, s.design, pr.niveau 
        FROM personne p 
        JOIN pratique pr ON p.id_personne = pr.id_personne 
        JOIN sport s ON pr.id_sport = s.id_sport 
        WHERE p.id_personne = ? AND s.id_sport = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_p, $id_s]);
$data = $stmt->fetch();

if (!$data) {
    echo "Erreur : Informations introuvables.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation - ENASTIC</title>
    <link rel="stylesheet" href="fichier.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body>
    <header class="site-header">
        <div class="header-info">
            <h2>Ecole Nationale Supérieure des TIC</h2>
            <h3>***** ENASTIC *****</h3>
            <p>Année 2025-2026</p>
        </div>
        <table class="header-banner">
            <tr>
                <?php for($i=1; $i<=8; $i++): ?>
                <td><img src="images_sport/rugby.JPG" width="100" height="100" alt="Sport"></td>
                <?php endfor; ?>
            </tr>
        </table>
        <hr>
    </header>

    <main style="text-align: center; padding: 50px;">
        <div style="background: #d4edda; color: #155724; padding: 20px; border-radius: 10px; border: 1px solid #c3e6cb; display: inline-block;">
            <h2 style="margin-top:0;">🎉 Félicitations !</h2>
            <p>Vous êtes enregistré avec succès sur notre plateforme.</p>
        </div>

        <h3>Récapitulatif de vos informations :</h3>
        <table border="1" style="margin: 0 auto; border-collapse: collapse; width: 50%; text-align: left;">
            <tr style="background: #eee;">
                <th style="padding: 10px;">Champ</th>
                <th style="padding: 10px;">Donnée saisie</th>
            </tr>
            <tr>
                <td style="padding: 10px;"><strong>Nom & Prénom</strong></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($data['nom'] . " " . $data['prenom']); ?></td>
            </tr>
            <tr>
                <td style="padding: 10px;"><strong>Email</strong></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($data['mail']); ?></td>
            </tr>
            <tr>
                <td style="padding: 10px;"><strong>Département</strong></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($data['depart']); ?></td>
            </tr>
            <tr>
                <td style="padding: 10px;"><strong>Sport choisi</strong></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($data['design']); ?></td>
            </tr>
            <tr>
                <td style="padding: 10px;"><strong>Niveau</strong></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($data['niveau']); ?></td>
            </tr>
        </table>

        <br><br>
        <nav>
            <a href="recherche.php" style="background: #004a99; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Lancer une recherche</a>
            <a href="index.php" style="margin-left: 10px;">Retour à l'accueil</a>
        </nav>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>