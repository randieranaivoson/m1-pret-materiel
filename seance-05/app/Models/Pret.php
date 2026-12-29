<?php
namespace App\Models;

use App\Core\Database;
use App\Models\Equipement;
use DateTimeImmutable;

class Pret
{
    public static function valider($valeurs): array{
        $errors = [];
        $emprunteur=$valeurs['emprunteur'];
        $email=$valeurs['email'];
        $eq_id=$valeurs['eq_id'];
        $date_sortie=$valeurs['date_sortie'];
        $date_retour=$valeurs['date_retour'];

        if($emprunteur === null || empty($emprunteur)){
            $errors[] = "Le nom est vide";
        } 
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errors[] = "L'email ".$email." est invalide";
        }
        if(!Equipement::estDisponible($eq_id)){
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

        $sortie = new DateTimeImmutable($date_sortie);
        $retour = new DateTimeImmutable($date_retour);
        $interval = $sortie->diff($retour);
        $nb_diff_jour = $interval->format("%a");

        if($nb_diff_jour > 14) {
            $errors[] = "Le prêt ne peut pas dépasser 14 jours";
        }

        return $errors;
    }

    public static function deEquipement($id): array {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
        $stmt->execute(['id' => $id]);
        $historiques = $stmt->fetchAll();
        return $historiques;
    }

    protected static function insertPret($pdo, $valeurs): bool {
        $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) 
        VALUES(
            :equipement_id,
            :emprunteur,
            :email,
            :date_sortie,
            :date_retour_prevue,
            :remarques
        )');

        return $stmt->execute(['equipement_id' => $valeurs['eq_id'], 'emprunteur' => $valeurs['emprunteur'], 'email' => $valeurs['email'], 'date_sortie' => $valeurs['date_sortie'], 'date_retour_prevue' => $valeurs['date_retour'], 'remarques' => $valeurs['remarques']]);
    }

    public static function enregistrer($valeurs):bool {
        try {
            $pdo=Database::connexion();
            $pdo->beginTransaction();

            $insPret = self::insertPret($pdo, $valeurs);

            $stateChange = Equipement::changeState($pdo, $valeurs['eq_id'], 'Prêté');
            
            if(!$insPret || !$stateChange){
                throw new PDOException('Echec insertion');
            }

            $pdo->commit();

            return true;
        } catch (PDOException $e) {
            $pdo->rollback();
            return false;
        }
    }

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function updateDateEffective($pdo, int $id): bool {
        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = :jour WHERE id = :id');
        return $stmt->execute(['jour' => date('Y-m-d'), 'id' => $id]);
    }

    public static function rendre(int $id): bool
    {
        $pret = self::trouver($id);
        if ($pret === false) {
            return false;
        }

        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $updateDate = self::updateDateEffective($pdo, $id);
            $updateEtat = Equipement::changeState($pdo, (int) $pret['equipement_id'], 'Disponible');

            if (!$updateDate || !$updateEtat) {
                throw new PDOException('Echec update du pret');
            }

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            return false;
        }
    }

    public static function enRetard(): array {
        $stmt = Database::connexion()->query("SELECT p.*, e.designation as eq FROM prets p JOIN equipements e ON e.id=p.equipement_id WHERE p.date_retour_effective is NULL AND p.date_retour_prevue < date('now')");
        return $stmt->fetchAll();
    }
}