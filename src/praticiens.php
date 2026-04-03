<?php
session_start();
require_once 'connexion.php';
if (!isset($_SESSION['vis_matricule'])) { header('Location: ../index.php'); exit(); }

// Récupération des praticiens depuis la table 'praticien'
$req = $pdo->query("SELECT * FROM praticien LIMIT 10"); // On en prend 10 pour tester
$praticiens = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/style.css">
    <title>GSB - Praticiens</title>
</head>
<body>
    <div class="dashboard">
        <nav class="sidebar">
            <h2>GSB - Visite</h2>
            <ul>
                <li><a href="accueil.php">Accueil</a></li>
                <li><a href="rapports.php">Rapports de visite</a></li>
                <li><a href="praticiens.php" style="text-decoration: underline;">Praticiens</a></li>
                <li><a href="medicaments.php">Médicaments</a></li>
                <li style="margin-top: 50px;"><a href="controleurs/logout.php">Déconnexion</a></li>
            </ul>
        </nav>
        <main class="content">
            <h1>Liste des Praticiens</h1>
            <table border="1" style="width:100%; border-collapse: collapse; background: white;">
                <tr style="background: #eee;">
                    <th>Nom</th>
                    <th>Ville</th>
                    <th>Notoriété</th>
                </tr>
                <?php foreach ($praticiens as $p): ?>
                <tr>
                    <td><?php echo $p['PRA_NOM'] . " " . $p['PRA_PRENOM']; ?></td>
                    <td><?php echo $p['PRA_VILLE']; ?></td>
                    <td><?php echo $p['PRA_COEFNOTORIETE']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </main>
    </div>
</body>
</html>