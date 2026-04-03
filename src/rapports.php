<?php
// src/rapports.php
session_start();
require_once 'connexion.php';

// Sécurité : si pas connecté, retour à l'index
if (!isset($_SESSION['vis_matricule'])) {
    header('Location: ../index.php');
    exit();
}

$matricule = $_SESSION['vis_matricule'];

// On récupère les rapports du visiteur avec le nom du praticien
$sql = "SELECT r.*, p.PRA_NOM, p.PRA_PRENOM 
        FROM rapport_visite r 
        JOIN praticien p ON r.PRA_NUM = p.PRA_NUM 
        WHERE r.VIS_MATRICULE = :mat 
        ORDER BY r.RAP_DATE DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute(['mat' => $matricule]);
$rapports = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Rapports - GSB</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Mes rapports de visite</h1>
        <p>Visiteur : <?php echo $_SESSION['vis_prenom'] . " " . $_SESSION['vis_nom']; ?></p>
        
        <table border="1">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Praticien</th>
                    <th>Motif</th>
                    <th>Bilan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rapports as $r): ?>
                <tr>
                    <td><?php echo date('d/m/Y', strtotime($r['RAP_DATE'])); ?></td>
                    <td><?php echo $r['PRA_NOM'] . " " . $r['PRA_PRENOM']; ?></td>
                    <td><?php echo $r['RAP_MOTIF']; ?></td>
                    <td><?php echo $r['RAP_BILAN']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <br>
        <a href="accueil.php">Retour au tableau de bord</a>
    </div>
</body>
</html>