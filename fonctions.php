<?php

define('DATA_FILE', 'data.json');

// Lire toutes les donnees du fichier JSON
function lireDonnees(): array {
    $json = file_get_contents(DATA_FILE);
    return json_decode($json, true);
}

// Ecrire les donnees dans le fichier JSON
function ecrireDonnees(array $data): void {
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT));
}

// Effacer l'ecran
function effacerEcran(): void {
    echo "\033[2J\033[0;0H";
}

// Afficher un titre
function afficherTitre(string $titre): void {
    echo "\n========================================\n";
    echo "  $titre\n";
    echo "========================================\n";
}

// Attendre que l'utilisateur appuie sur Entree
function attendre(): void {
    readline("Appuyez sur Entree pour continuer...");
}
?>
