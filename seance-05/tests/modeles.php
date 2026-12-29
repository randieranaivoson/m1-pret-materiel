<?php
const DB_FILE = __DIR__ . '/data_temp/pret.sqlite';

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

require RACINE . '/app/Core/Database.php';
use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

$pdo = Database::connexion();
$pdo->exec(file_get_contents(RACINE . '/schema.sql'));
$nb_echec = 0;

function verifier(bool $condition, string $message):void {
    echo $message. ": ";
    if($condition) {
        echo "OK".PHP_EOL;
        return;
    } 
    global $nb_echec;
    $nb_echec++;
    echo "ÉCHEC".PHP_EOL ;
}

$tous_sans_recherche = Equipement::tous();
verifier(count($tous_sans_recherche)===4, 'Verification tous sans recherche');

$recherche = 'Caméra';
$tous_avec_recherche = Equipement::tous($recherche);
verifier(count($tous_avec_recherche)===1, 'Verification tous avec recherche');

$trouver_id_exst = Equipement::trouver(1);
verifier($trouver_id_exst !== false && (int) $trouver_id_exst['id'] === 1, "Trouver d'un identifiant existant");

$trouver_id_inexst = Equipement::trouver(1999);
verifier($trouver_id_inexst === false, "Trouver d'un identifiant inexistant");

$dispo = Equipement::disponibles();
$cond_dispo = true;
foreach($dispo as $d) {
    if($d['etat'] !== 'Disponible') {
        $cond_dispo = false;
    }
}
verifier($cond_dispo, "Verification disponibles()");


$valeurs_valide = [
    'emprunteur' => 'test',
    'email' => 'test@gmail.com',
    'date_sortie' => '2026-12-28',
    'date_retour' => '2027-01-10',
    'eq_id' => 3,
    'remarques' => ''
];
$valider_valide = Pret::valider($valeurs_valide);
verifier(empty($valider_valide), 'Verification valider valide');

$valeurs_email_invalide = [
    'emprunteur' => 'test',
    'email' => 'testemail',
    'date_sortie' => '2026-12-28',
    'date_retour' => '2027-01-10',
    'eq_id' => 3,
    'remarques' => ''
];
$valider_email_invalide = Pret::valider($valeurs_email_invalide);
verifier(count($valider_email_invalide)===1, 'Verification valider avec email invalide');

$valeurs_eq_non_dispo = [
    'emprunteur' => 'test',
    'email' => 'test@gmail.com',
    'date_sortie' => '2026-12-28',
    'date_retour' => '2027-01-10',
    'eq_id' => 2,
    'remarques' => ''
];
$valider_eq_non_dispo = Pret::valider($valeurs_eq_non_dispo);
verifier(count($valider_eq_non_dispo)===1, 'Verification valider avec equipement deja prêté');


$valeurs_pret_sup_14j = [
    'emprunteur' => 'test',
    'email' => 'test@gmail.com',
    'date_sortie' => '2026-12-28',
    'date_retour' => '2027-02-10',
    'eq_id' => 3,
    'remarques' => ''
];
$valider_pret_sup14j = Pret::valider($valeurs_pret_sup_14j);
verifier(count($valider_pret_sup14j)===1, 'Verification prêt ne peut pas dépasser 14j');


$enregistrer = Pret::enregistrer($valeurs_valide);
$eq_change_state = Equipement::trouver($valeurs_valide['eq_id']);
verifier($enregistrer && $eq_change_state['etat']==='Prêté', 'Verification enregistrer');


$pretId = (int) Database::connexion()->lastInsertId();
$rendu = Pret::rendre($pretId);
$equipement = Equipement::trouver($valeurs_valide['eq_id']);
verifier($rendu && $equipement['etat'] === 'Disponible', 'Vérification rendre');


if (file_exists(DB_FILE)) {
    unlink(DB_FILE);
}

if($nb_echec>0){
    exit(1);
} else {
    exit(0);
}