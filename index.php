<?php
require_once 'fonctions.php';
require_once 'formation.php';
require_once 'etudiant.php';

do {
    effacerEcran();
    afficherTitre("GESTION ECOLE");

    echo "1. Gerer les formations\n";
    echo "2. Gerer les etudiants\n";
    echo "3. Quitter\n";

    $choix = readline("\nVotre choix : ");

    switch ($choix) {
        case '1':
            menuFormations();
            break;
        case '2':
            menuEtudiants();
            break;
        case '3':
            echo "\nAu revoir !\n";
            break;
        default:
            echo "\nChoix invalide !\n";
            attendre();
    }

} while ($choix != '3');
?>
