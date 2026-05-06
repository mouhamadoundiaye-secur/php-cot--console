<?php
require_once 'fonctions.php';

// Retourne toutes les formations
function getAllFormations(): array {
    $data = lireDonnees();
    return $data['formations'];
}

// Retourne une formation par son ID
function getFormationById(int $id): array|null {
    $formations = getAllFormations();
    foreach ($formations as $f) {
        if ($f['id'] == $id) {
            return $f;
        }
    }
    return null;
}

// Affiche une seule formation
function afficheUneFormation(array $f): void {
    echo "=================================\n";
    echo "\tID          : " . $f['id'] . "\n";
    echo "\tTitre       : " . $f['titre'] . "\n";
    echo "\tDescription : " . $f['description'] . "\n";
    echo "\tDuree       : " . $f['duree'] . "\n";
    echo "\tPlaces      : " . $f['places'] . "\n";
    echo "=================================\n";
}

// Affiche toutes les formations
function afficheToutesLesFormations(array $formations): void {
    foreach ($formations as $f) {
        afficheUneFormation($f);
    }
}

// Saisir une formation et la retourner
function saisiUneFormation(): array {
    $titre       = readline("Titre : ");
    $description = readline("Description : ");
    $duree       = readline("Duree (ex: 3 ans) : ");
    $places      = readline("Nombre de places : ");

    return [
        'titre'       => $titre,
        'description' => $description,
        'duree'       => $duree,
        'places'      => $places
    ];
}

// Ajouter une formation dans le JSON
function ajouterFormation(array $formation): void {
    $data = lireDonnees();

    // Generer un nouvel ID
    $nouvelId = 1;
    if (count($data['formations']) > 0) {
        $nouvelId = max(array_column($data['formations'], 'id')) + 1;
    }

    $formation['id']           = $nouvelId;
    $formation['date_creation'] = date('Y-m-d H:i:s');

    $data['formations'][] = $formation;
    ecrireDonnees($data);

    echo "\nFormation '{$formation['titre']}' ajoutee ! (ID: $nouvelId)\n";
}

// Modifier une formation par son ID
function modifierFormation(int $id): void {
    $data  = lireDonnees();
    $index = -1;

    foreach ($data['formations'] as $i => $f) {
        if ($f['id'] == $id) {
            $index = $i;
            break;
        }
    }

    if ($index == -1) {
        echo "\nFormation non trouvee !\n";
        return;
    }

    $f = $data['formations'][$index];
    echo "\nLaissez vide pour garder la valeur actuelle.\n";

    $titre = readline("Titre actuel ({$f['titre']}) : ");
    if (!empty($titre)) $f['titre'] = $titre;

    $description = readline("Description actuelle ({$f['description']}) : ");
    if (!empty($description)) $f['description'] = $description;

    $duree = readline("Duree actuelle ({$f['duree']}) : ");
    if (!empty($duree)) $f['duree'] = $duree;

    $places = readline("Places actuelles ({$f['places']}) : ");
    if (!empty($places)) $f['places'] = $places;

    $f['date_modification']        = date('Y-m-d H:i:s');
    $data['formations'][$index]    = $f;
    ecrireDonnees($data);

    echo "\nFormation modifiee avec succes !\n";
}

// Supprimer une formation par son ID
function supprimerFormation(int $id): void {
    $data  = lireDonnees();
    $index = -1;

    foreach ($data['formations'] as $i => $f) {
        if ($f['id'] == $id) {
            $index = $i;
            break;
        }
    }

    if ($index == -1) {
        echo "\nFormation non trouvee !\n";
        return;
    }

    $titre = $data['formations'][$index]['titre'];
    $confirmation = readline("\nSupprimer '$titre' ? (OUI pour confirmer) : ");

    if ($confirmation == 'OUI') {
        array_splice($data['formations'], $index, 1);
        ecrireDonnees($data);
        echo "\nFormation supprimee !\n";
    } else {
        echo "\nSuppression annulee.\n";
    }
}

// Menu des formations
function menuFormations(): void {
    do {
        effacerEcran();
        afficherTitre("GESTION DES FORMATIONS");
        echo "1. Lister les formations\n";
        echo "2. Ajouter une formation\n";
        echo "3. Voir les details d'une formation\n";
        echo "4. Modifier une formation\n";
        echo "5. Supprimer une formation\n";
        echo "6. Retour\n";

        $choix = readline("\nVotre choix : ");

        switch ($choix) {
            case '1':
                afficheToutesLesFormations(getAllFormations());
                attendre();
                break;
            case '2':
                $formation = saisiUneFormation();
                ajouterFormation($formation);
                attendre();
                break;
            case '3':
                $id = intval(readline("Entrez l'ID de la formation : "));
                $f  = getFormationById($id);
                if ($f) {
                    afficheUneFormation($f);
                } else {
                    echo "\nFormation non trouvee !\n";
                }
                attendre();
                break;
            case '4':
                afficheToutesLesFormations(getAllFormations());
                $id = intval(readline("Entrez l'ID a modifier : "));
                modifierFormation($id);
                attendre();
                break;
            case '5':
                afficheToutesLesFormations(getAllFormations());
                $id = intval(readline("Entrez l'ID a supprimer : "));
                supprimerFormation($id);
                attendre();
                break;
            case '6':
                return;
            default:
                echo "\nChoix invalide !\n";
                attendre();
        }
    } while ($choix != '6');
}
?>
