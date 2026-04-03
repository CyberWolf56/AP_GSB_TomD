<?php
// src/visiteurs.php
session_start();
require_once 'connexion.php';

// Sécurité : Vérification de la session GSB
if (!isset($_SESSION['vis_matricule'])) { 
    header('Location: ../index.php'); 
    exit(); 
}

// Requête pour récupérer les médicaments et leur famille
// On utilise les noms de colonnes exacts de ton fichier SQL
$sql = "SELECT m.MED_NOMCOMMERCIAL, m.MED_COMPOSITION, m.MED_EFFETS, f.FAM_LIBELLE 
        FROM medicament m 
        JOIN famille f ON m.FAM_CODE = f.FAM_CODE 
        ORDER BY m.MED_NOMCOMMERCIAL";

$stmt = $pdo->query($sql);
$medicaments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>GSB - Médicaments</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <nav class="sidebar">
            <img src="../images/logo-gsb.png" width="100" alt="Logo GSB">
            <h2>GSB - Visite</h2>
            <ul>
                <li><a href="accueil.php">Accueil</a></li>
                <li><a href="rapports.php">Rapports de visite</a></li>
                <li><a href="praticiens.php">Praticiens</a></li>
                <li><a href="visiteurs.php" style="text-decoration: underline;">Médicaments</a></li>
                <li style="margin-top: 50px;"><a href="controleurs/logout.php" style="color: #ff9999;">Déconnexion</a></li>
            </ul>
        </nav>

        <main class="content">
            <h1>Catalogue des Médicaments</h1>
            <p>Liste des produits distribués par Galaxy Swiss Bourdin.</p>

            <table border="1" style="width:100%; border-collapse: collapse; background: white; margin-top: 20px;">
                <thead>
                    <tr style="background: #0056b3; color: white;">
                        <th style="padding: 10px;">Nom Commercial</th>
                        <th>Famille</th>
                        <th>Composition</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($medicaments as $med): ?>
                    <tr>
                        <td style="padding: 10px; font-weight: bold;"><?php echo $med['MED_NOMCOMMERCIAL']; ?></td>
                        <td><?php echo $med['FAM_LIBELLE']; ?></td>
                        <td style="font-size: 0.9em;"><?php echo $med['MED_COMPOSITION']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>