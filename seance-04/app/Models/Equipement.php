<?php
namespace App\___;

use App\Core\Database;
use PDO;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche=''): array|false 
    {
        if($recherche) {
            $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference');
            $stmt->execute([':recherche' => "%".$recherche."%"]);
        } else {
            $stmt = Database::connexion()->query('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference');
        }
        return $stmt->fetchAll();
    }

    public static function disponibles(): array|false {
        $stmt = Database::connexion()->query("SELECT * FROM equipements WHERE etat='Disponible'");
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool {
        $equipement = self::trouver($id);
        return $equipement !== false && $equipement['etat'] === 'Disponible';
    }

    public static function decompte(): array {
        $stmt = Database::connexion()->query("SELECT temp.column1 as etat, COUNT(id) as nb from equipements e RIGHT JOIN(VALUES('Disponible'), ('En panne'), ('Prêté')) AS temp ON temp.column1=e.etat GROUP BY temp.column1");
        $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}