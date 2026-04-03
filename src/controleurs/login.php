<?php
// src/controleurs/login.php
session_start();
require_once '../connexion.php'; 

if (isset($_POST['login'])) {
    // Le login correspond au matricule (ex: a131)
    $matricule = $_POST['login'];

    // On cherche si le visiteur existe dans la base gsb
    $sql = "SELECT * FROM visiteur WHERE VIS_MATRICULE = :mat";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['mat' => $matricule]);
    $visiteur = $stmt->fetch();

    if ($visiteur) {
        // Succès : On enregistre les infos en session
        $_SESSION['vis_matricule'] = $visiteur['VIS_MATRICULE'];
        $_SESSION['vis_nom'] = $visiteur['VIS_NOM'];
        // Attention : ta base écrit "Vis_PRENOM" avec un V majuscule
        $_SESSION['vis_prenom'] = $visiteur['Vis_PRENOM']; 
        
        header('Location: ../accueil.php');
    } else {
        // Échec : Matricule inconnu
        header('Location: ../../index.php?erreur=1');
    }
}
exit();