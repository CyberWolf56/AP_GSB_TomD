<?php
session_start();
if (!isset($_SESSION['vis_matricule'])) { header('Location: ../index.php'); exit(); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/style.css">
    <title>GSB - Tableau de bord</title>
</head>
<body>
    <div class="dashboard">
        <nav class="sidebar">
            <img src="../images/logo-gsb.png" width="100" alt="Logo GSB">
            <h2>GSB - Visite</h2>
            <ul>
                <li><a href="rapports.php">Rapports de visite</a></li>
                <li><a href="praticiens.php">Praticiens</a></li>
                <li><a href="medicaments.php">Médicaments</a></li>
                <li style="margin-top: 50px;"><a href="controleurs/logout.php" style="color: #ff9999;">Déconnexion</a></li>
            </ul>
        </nav>

        <main class="content">
            <h1>Bienvenue, <?php echo $_SESSION['vis_prenom'] . " " . $_SESSION['vis_nom']; ?></h1>
            <p>Vous êtes rattaché au secteur : <?php echo $_SESSION['vis_matricule']; ?></p>
            <div class="info-card">
                <h3>Résumé de l'activité</h3>
                <p>Utilisez le menu à gauche pour gérer vos rapports ou consulter les données du laboratoire.</p>
            </div>
        </main>
    </div>
</body>
</html>