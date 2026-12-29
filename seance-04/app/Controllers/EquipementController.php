<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller {

    public function liste(){
        $recherche= $this->requete->get('q');
        $equipements = Equipement::tous($recherche);
        return $this->vue('liste', ['equipements' => $equipements, 'q'=>$recherche], 'Liste des équipements');
    }

    public function detail($id){
        $equipement = Equipement::trouver($id);
        if(!$equipement){
            $this->erreur(404, 'Identifiant inexistant ou invalide');
        }
        $historiques = Pret::deEquipement($id);
        return $this->vue('detail', ['equipement' => $equipement, 'historiques'=> $historiques], "Détail de l'équipement");
    }


}