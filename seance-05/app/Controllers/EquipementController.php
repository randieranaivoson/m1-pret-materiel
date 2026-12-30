<?php
namespace App\Controllers;
use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController {

    public function liste(){
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $equipements = Equipement::tous($recherche);
        afficher('liste', ['equipements' => $equipements, 'q'=>$recherche], 'Liste des équipements');
    }

    public function detail($id){
        $equipement = Equipement::trouver((int) $id);
        if(!$equipement){
            erreur(404, 'Identifiant inexistant ou invalide');
        }
        $historiques = Pret::deEquipement((int) $id);
        afficher('detail', ['equipement' => $equipement, 'historiques'=> $historiques], "Détail de l'équipement");
    }
}