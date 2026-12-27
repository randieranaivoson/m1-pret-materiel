<?php

function action_accueil() {
    return vue("accueil.php", [], "Prêt matériels");
}

function action_liste() {
    $pdo = connecter();

    $q = isset($_GET['q']) ? $_GET['q'] : null;

    if($q) {
        $stmt = $pdo->prepare("SELECT * from equipements WHERE designation=:q");
        $stmt->execute(['q' => $q]);
        $equipements = $stmt->fetchAll();
    }
    else {
        $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    }

    $data = [
        "equipements" => $equipements,
        "active_menu" => "liste"
    ];

    return vue($gabarit="liste.php", $donnees = $data , $titre="Liste Equipements");
}


function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $stmt->execute(['id' => $id]);

    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
    $stmt->execute(['id' => $id]);

    $historiques = $stmt->fetchAll();

    vue('detail', ['equipement' => $equipement,'historiques' => $historiques], 'Détail équipement');
}


function action_formulaire() {
    $pdo = connecter();

    $get_eq_id = isset($_GET['equipement']) ? (int) $_GET['equipement'] : null;

    $sql = $pdo->query("SELECT * from equipements WHERE etat='Disponible'");
    $results = $sql->fetchAll();
    $equipements = $results;

    $data = [
        "equipements" => $equipements,
        "eq_id" => $get_eq_id,
        "active_menu" => "formulaire"
    ];

    return vue('formulaire', $data, 'Nouveau prêt');
}

function action_enregistrer() {
    $pdo = connecter();

    $get_eq_id = isset($_GET['equipement']) ? (int) $_GET['equipement'] : null;
    $errors = [];

    $emprunteur = '';
    $email = '';
    $eq_id = $get_eq_id;
    $date_sortie = '';
    $date_retour = '';
    $remarques = '';

    $emprunteur = isset($_POST['emprunteur']) ? trim($_POST['emprunteur']) : null;
    $email = isset($_POST['email']) ? trim($_POST['email']) : null;
    $eq_id = isset($_POST['equipement']) ? trim($_POST['equipement']) : null;
    $date_sortie = isset($_POST['date_sortie']) ? trim($_POST['date_sortie']) : null;
    $date_retour = isset($_POST['date_retour']) ? trim($_POST['date_retour']) : null;
    $remarques = isset($_POST['remarques']) ? trim($_POST['remarques']) : null;

    $err = validateData($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour);
    $errors = $err;

    if(empty($err)){
        $submit = submitPret($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour, $remarques);
        if(!$submit){
            erreur($message="L'insertion du prêt a echoué");
        } else {
            rediriger("/equipements/".$eq_id);
        }
    }

    $equipements = getEqAvailable($pdo);

    $data = [
        "equipements" => $equipements,
        "eq_id" => $get_eq_id,
        "active_menu" => "formulaire",
        'emprunteur' => $emprunteur, 'email' => $email,
        'date_sortie' => $date_sortie, 'date_retour' => $date_retour, 'remarques' => $remarques, 'errors' => $errors
    ];

    return vue('formulaire', $data, 'Nouveau prêt');
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $pret = $stmt->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
        return;
    }

    if (!empty($pret['date_retour_effective'])) {
        erreur(409, 'Ce prêt est déjà rendu.');
        return;
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = :jour WHERE id = :id');
        $stmt->execute(['jour' => date('Y-m-d'), 'id' => $id]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
        $stmt->execute(['id' => $pret['equipement_id']]);

        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        erreur(500, "Le retour n'a pas pu être enregistré.");
        return;
    }

    rediriger(url('/equipements/' . $pret['equipement_id']));
}




function insertPret($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour, $remarques) {
    $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) 
    VALUES(
        :equipement_id,
        :emprunteur,
        :email,
        :date_sortie,
        :date_retour_prevue,
        :remarques
    )');

    $stmt->execute(['equipement_id' => $eq_id, 'emprunteur' => $emprunteur, 'email' => $email, 'date_sortie' => $date_sortie, 'date_retour_prevue' => $date_retour, 'remarques' => $remarques]);
}

function changeEqState($pdo, $eq_id) {
    $stmt = $pdo->prepare("UPDATE equipements SET etat='Prêté' WHERE id=:eq_id");
    $stmt->execute(['eq_id'=>$eq_id]);
}

function submitPret($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour, $remarques) {
    try {
        $pdo->beginTransaction();

        $new_id = insertPret($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour, $remarques);

        changeEqState($pdo, $eq_id);

        $pdo->commit();

        return true;
    } catch (PDOException $e) {
        $pdo->rollback();
        return false;
    }
}

function getEqAvailable($pdo) {
    $sql = $pdo->query("SELECT * from equipements WHERE etat='Disponible'");
    $results = $sql->fetchAll();
    return $results;
}

function checkEqAvailable($pdo, $eq_id) {
    $stmt = $pdo->prepare("SELECT id from equipements WHERE id=:eq_id AND etat='Disponible'");
    $stmt->execute(['eq_id'=> $eq_id]);
    $result = $stmt->fetchColumn();
    return !empty($result);
}

function validateData($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour) {
    $errors = [];
    if($emprunteur === null || empty($emprunteur)){
        $errors[] = "Le nom est vide";
    } 
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "L'email ".$email." est invalide";
    }
    if(!checkEqAvailable($pdo, $eq_id)){
        $errors[] = "L'equipement n'est pas disponible";
    }
    if(empty($date_sortie)){
        $errors[] = "Date de sortie manquante";
    }
    if(empty($date_retour)){
        $errors[] = "Date de retour prévue manquante";
    }
    if(!empty($date_retour) && !empty($date_sortie) && $date_retour < $date_sortie){
        $errors[] = "La date de retour prévue ne peut pas etre antérieure à la date de sortie";
    }
    return $errors;
}