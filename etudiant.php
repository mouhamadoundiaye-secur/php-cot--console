<?php
require_once 'fonctions.php';

// Retourne tous les etudiants
function getAllEtudiants(): array {
    $data = lireDonnees();
    return $data['etudiants'];
}

// Retourne un etudiant par son ID
function getEtudiantById(int $id): array|null {
    $etudiants = getAllEtudiants();
    foreach ($etudiants as $e) {
        if ($e['id'] == $id) {
            return $e;
        }
    }
    return null;
}

// Retourne les etudiants d'une formation
function getEtudiantsByFormation(int $formationId): array {
    $etudiants = getAllEtudiants();
    $resultat  = [];
    foreach ($etudiants as $e) {
        if ($e['formation_id'] == $formationId) {
            $resultat[] = $e;
        }
    }
    return $resultat;
}

// Affiche un seul etudiant
function afficheUnEtudiant(array $e): void {
    echo "=================================\n";
    echo "\tID           : " . $e['id'] . "\n";
    echo "\tNom          : " . $e['nom'] . "\n";
    echo "\tPrenom       : " . $e['prenom'] . "\n";
    echo "\tEmail        : " . $e['email'] . "\n";
    echo "\tTelephone    : " . $e['telephone'] . "\n";
    echo "\tFormation ID : " . $e['formation_id'] . "\n";
    echo "=================================\n";
}

// Affiche tous les etudiants
function afficheTousLesEtudiants(array $etudiants): void {
    foreach ($etudiants as $e) {
        afficheUnEtudiant($e);
    }
}

// Saisir un etudiant et le retourner
function saisiUnEtudiant(): array {
    $nom          = readline("Nom : ");
    $prenom       = readline("Prenom : ");
    $email        = readline("Email : ");
    $telephone    = readline("Telephone : ");
    $formation_id = intval(readline("Formation ID : "));

    return [
        'nom'          => $nom,
        'prenom'       => $prenom,
        'email'        => $email,
        'telephone'    => $telephone,
        'formation_id' => $formation_id
    ];
}

// Ajouter un etudiant dans le JSON
function ajouterEtudiant(array $etudiant): void {
    $data = lireDonnees();

    // Verifier si l'email existe deja
    foreach ($data['etudiants'] as $e) {
        if ($e['email'] == $etudiant['email']) {
            echo "\nCet email est deja utilise !\n";
            return;
        }
    }

    // Generer un nouvel ID
    $nouvelId = 1;
    if (count($data['etudiants']) > 0) {
        $nouvelId = max(array_column($data['etudiants'], 'id')) + 1;
    }

    $etudiant['id']               = $nouvelId;
    $etudiant['date_inscription']  = date('Y-m-d H:i:s');

    $data['etudiants'][] = $etudiant;
    ecrireDonnees($data);

    echo "\nEtudiant '{$etudiant['prenom']} {$etudiant['nom']}' ajoute ! (ID: $nouvelId)\n";
}

// Modifier un etudiant par son ID
function modifierEtudiant(int $id): void {
    $data  = lireDonnees();
    $index = -1;

    foreach ($data['etudiants'] as $i => $e) {
        if ($e['id'] == $id) {
            $index = $i;
            break;
        }
    }

    if ($index == -1) {
        echo "\nEtudiant non trouve !\n";
        return;
    }

    $e = $data['etudiants'][$index];
    echo "\nLaissez vide pour garder la valeur actuelle.\n";

    $nom = readline("Nom actuel ({$e['nom']}) : ");
    if (!empty($nom)) $e['nom'] = $nom;

    $prenom = readline("Prenom actuel ({$e['prenom']}) : ");
    if (!empty($prenom)) $e['prenom'] = $prenom;

    $email = readline("Email actuel ({$e['email']}) : ");
    if (!empty($email)) $e['email'] = $email;

    $telephone = readline("Telephone actuel ({$e['telephone']}) : ");
    if (!empty($telephone)) $e['telephone'] = $telephone;

    $e['date_modification']       = date('Y-m-d H:i:s');
    $data['etudiants'][$index]    = $e;
    ecrireDonnees($data);

    echo "\nEtudiant modifie avec succes !\n";
}

// Supprimer un etudiant par son ID
function supprimerEtudiant(int $id): void {
    $data  = lireDonnees();
    $index = -1;

    foreach ($data['etudiants'] as $i => $e) {
        if ($e['id'] == $id) {
            $index = $i;
            break;
        }
    }

    if ($index == -1) {
        echo "\nEtudiant non trouve !\n";
        return;
    }

    $nom    = $data['etudiants'][$index]['nom'];
    $prenom = $data['etudiants'][$index]['prenom'];

    $confirmation = readline("\nSupprimer '$prenom $nom' ? (OUI pour confirmer) : ");

    if ($confirmation == 'OUI') {
        array_splice($data['etudiants'], $index, 1);
        ecrireDonnees($data);
        echo "\nEtudiant supprime !\n";
    } else {
        echo "\nSuppression annulee.\n";
    }
}

// Menu des etudiants
function menuEtudiants(): void {
    do {
        effacerEcran();
        afficherTitre("GESTION DES ETUDIANTS");
        echo "1. Lister les etudiants\n";
        echo "2. Ajouter un etudiant\n";
        echo "3. Voir les details d'un etudiant\n";
        echo "4. Voir les etudiants d'une formation\n";
        echo "5. Modifier un etudiant\n";
        echo "6. Supprimer un etudiant\n";
        echo "7. Retour\n";

        $choix = readline("\nVotre choix : ");

        switch ($choix) {
            case '1':
                afficheTousLesEtudiants(getAllEtudiants());
                attendre();
                break;
            case '2':
                $etudiant = saisiUnEtudiant();
                ajouterEtudiant($etudiant);
                attendre();
                break;
            case '3':
                $id = intval(readline("Entrez l'ID de l'etudiant : "));
                $e  = getEtudiantById($id);
                if ($e) {
                    afficheUnEtudiant($e);
                } else {
                    echo "\nEtudiant non trouve !\n";
                }
                attendre();
                break;
            case '4':
                $formationId = intval(readline("Entrez l'ID de la formation : "));
                $liste       = getEtudiantsByFormation($formationId);
                if (count($liste) == 0) {
                    echo "\nAucun etudiant dans cette formation.\n";
                } else {
                    afficheTousLesEtudiants($liste);
                }
                attendre();
                break;
            case '5':
                afficheTousLesEtudiants(getAllEtudiants());
                $id = intval(readline("Entrez l'ID a modifier : "));
                modifierEtudiant($id);
                attendre();
                break;
            case '6':
                afficheTousLesEtudiants(getAllEtudiants());
                $id = intval(readline("Entrez l'ID a supprimer : "));
                supprimerEtudiant($id);
                attendre();
                break;
            case '7':
                return;
            default:
                echo "\nChoix invalide !\n";
                attendre();
        }
    } while ($choix != '7');
}
?>
