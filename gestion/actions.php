<?php

$fichier = __DIR__ . "/taches.json";

echo "Beatz";

// Formulaire soumis
if (isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    if (
        empty($_POST['titre']) ||
        empty($_POST['description']) ||
        empty($_POST['responsable'])
    ) {
        exit("Ajout refusé : champs vides");
    } else {
        extract($_POST);
        $taches = file_get_contents($fichier); //Lit tout le contenu du fichier taches.json
        $taches = json_decode($taches, true); //Transforme le JSON en tableau PHP et le true le convertit en tableau
        $id = empty($taches) ? 1 : max(array_column($taches, 'id')) + 1;
        $NouvelleTaches = [
            "id" => $id,
            "titre" => $titre,
            "description" => $description,
            "priorite" => $priorite,
            "statut" => "a faire",
            "date_creation" => date("Y-m-d"),
            "date_limite" => $date_limite,
            "responsable" => $responsable
        ];
        //Ajout des elemnts du tableau 
        $taches[] = $NouvelleTaches;
        //Reconvertion du tableau en json
        file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT));
        header("Location: ../index.php");
        exit;
    }
}

//Fournir les taches pour l'afficher
if (file_exists($fichier)) {
    $contenu = file_get_contents($fichier);
    $taches = json_decode($contenu, true);

    if (!is_array($taches)) {
        $taches = [];
    }
} else {
    $taches = [];
}

//Changement de statut
if (isset($_POST['id']) && isset($_POST['statut'])) {
    $id = $_POST['id'];
    $nouvellestatut = $_POST['statut'];
    $taches = json_decode(file_get_contents($fichier), true);
    foreach ($taches as &$t) {
        if ($t['id'] == $id) {

            //Interdire la modification si  le statut est déjà terminée
            if ($t['statut'] != 'termine') {
                $t['statut'] = $nouvellestatut;
            }
            break;
        }
    }
    file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT));
    header("Location: ../index.php");
    exit;
}

//SUPPRESSION
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $taches = json_decode(file_get_contents($fichier), true);
    foreach ($taches as $key => $t) {
        if ($t['id'] == $id) {
            unset($taches[$key]); //Permet la suppression
            break;
        }
    }
    $taches = array_values($taches); //Reindexation eviter des espace vide apres la suppression dans le tableau
    file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT));
    header("Location: ../index.php");
    exit;
}

//Recuperer pour modifier
$tache_a_modifier = null;
if (isset($_GET['modifier'])) {
    foreach ($taches as $t) {
        if ($t['id'] == $_GET['modifier']) {
            $tache_a_modifier = $t;
            break;
        }
    }
}

//Modification 
if (isset($_POST['action']) && $_POST['action'] === 'modifier') {
    extract($_POST);
    $taches = json_decode(file_get_contents($fichier), true);
    foreach ($taches as &$t) {
        if ($t['id'] == $id) {
            //Modifier si la tâche n'est pas terminée
            if ($t['statut'] != "termine") {
                $t['titre'] = $titre;
                $t['description'] = $description;
                $t['priorite'] = $priorite;
                $t['date_limite'] = $date_limite;
                $t['responsable'] = $responsable;
            }
            break;
        }
    }
    file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT));
    header("Location: ../index.php");
    exit;
}
