<?php
namespace App\Controllers;
use Flight;
use App\Models\Equipement;
use App\Models\Pret;

class PretController {
    public function formulaire(){
        $valeurs = [
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
            'errors'=> []
        ];
        $eq_id = Flight::request()->query->equipement ? (int) Flight::request()->query->equipement : '';
        $equipements = Equipement::disponibles();
        $data = $valeurs;
        $data['equipements'] = $equipements;
        $data['eq_id']=$eq_id;

        afficher('formulaire', $data, 'Nouveau prêt');
    }

    public function enregistrer(){
        $valeurs = [
            'emprunteur' => Flight::request()->data->emprunteur ?? '',
            'email' => Flight::request()->data->email ?? '',
            'eq_id' => Flight::request()->data->equipement ? (int) Flight::request()->data->equipement : '',
            'date_sortie' => Flight::request()->data->date_sortie ?? '',
            'date_retour' => Flight::request()->data->date_retour ?? '',
            'remarques' => Flight::request()->data->remarques ?? ''
        ];

        $errors = Pret::valider($valeurs);
        if(empty($errors)){
            $submit = Pret::enregistrer($valeurs);
            if(!$submit){
                erreur(500, "L'insertion du prêt a echoué");
                return;
            } else {
                Flight::redirect("/equipements/".$valeurs['eq_id']);
                return;
            }
        }

        $data = $valeurs;
        $equipements = Equipement::disponibles();
        $data['errors'] = $errors;
        $data['equipements'] = $equipements;

        afficher('formulaire', $data, 'Nouveau prêt');
    }

    public function retour($id)
    {
        $pret = Pret::trouver((int) $id);

        if ($pret === false) {
            erreur(404, 'Prêt introuvable.');
            return;
        }

        if (!empty($pret['date_retour_effective'])) {
            erreur(409, 'Ce prêt est déjà rendu.');
            return;
        }

        Pret::rendre((int) $id);
        Flight::redirect('/equipements/' . $pret['equipement_id']);
    }

    public function enRetard(){
        $prets = Pret::enRetard();
        afficher('retards', ['prets'=>$prets], 'Liste des prêts en retard');
    }
}