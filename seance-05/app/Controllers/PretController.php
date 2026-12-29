<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller {
    public function formulaire(){
        $valeurs = [
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
            'errors'=> []
        ];
        $eq_id = $this->requete->get('equipement');
        $equipements = Equipement::disponibles();
        $data = $valeurs;
        $data['equipements'] = $equipements;
        $data['eq_id']=$eq_id;

        return $this->vue('formulaire', $data, 'Nouveau prêt');
    }

    public function enregistrer(){
        $valeurs = [
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'eq_id' => $this->requete->post('equipement'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques' => $this->requete->post('remarques')
        ];

        $errors = Pret::valider($valeurs);
        if(empty($errors)){
            $submit = Pret::enregistrer($valeurs);
            if(!$submit){
                $this->erreur($message="L'insertion du prêt a echoué");
            } else {
                $this->rediriger("/equipements/".$valeurs['eq_id']);
            }
        }

        $data = $valeurs;
        $equipements = Equipement::disponibles();
        $data['errors'] = $errors;
        $data['equipements'] = $equipements;

        return $this->vue('formulaire', $data, 'Nouveau prêt');
    }

    public function retour($id)
    {
        $pret = Pret::trouver($id);

        if ($pret === false) {
            $this->erreur(404, 'Prêt introuvable.');
        }

        if (!empty($pret['date_retour_effective'])) {
            $this->erreur(409, 'Ce prêt est déjà rendu.');
        }

        Pret::rendre($id);
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    public function enRetard(){
        $prets = Pret::enRetard();
        return $this->vue('retards', ['prets'=>$prets], 'Liste des prêts en retard');
    }
}