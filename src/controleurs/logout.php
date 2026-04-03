<?php
// src/controleurs/logout.php
session_start();
session_destroy(); // On détruit la session
header('Location: ../../index.php'); // On retourne à l'accueil
exit();