<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>GSB - Accueil</title>
    <link rel="stylesheet" href="css/style.css?v=1">
</head>
<body>
    <div class="login-container">
        <header>
            <img src="images/logo-gsb.png" alt="GSB" width="150">
            <h1>Galaxy Swiss Bourdin</h1>
        </header>

        <main>
            <?php if (isset($_SESSION['vis_matricule'])): ?>
                <div class="welcome-message">
                    <h2>Bienvenue, <?php echo $_SESSION['vis_prenom'] . " " . $_SESSION['vis_nom']; ?></h2>
                    <p>Matricule : <?php echo $_SESSION['vis_matricule']; ?></p>
                    <hr>
                    <p><a href="src/rapports.php" class="btn">Saisir un rapport de visite</a></p>
                    <p><a href="src/controleurs/logout.php" style="color:red;">Se déconnecter</a></p>
                </div>
            <?php else: ?>
                <form action="src/controleurs/login.php" method="post">
                    <h2>Connexion</h2>
                    <?php if(isset($_GET['erreur'])) echo "<p style='color:red;'>Identifiant inconnu</p>"; ?>
                    
                    <div class="form-group">
                        <label>Matricule (ex: a131)</label>
                        <input type="text" name="login" required placeholder="Votre matricule">
                    </div>
                    <div class="form-group">
                        <label>Mot de passe</label>
                        <input type="password" name="mdp"> ```
                    </div>
                    <button type="submit">Se connecter</button>
                </form>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>