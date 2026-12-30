<?php
namespace App\Controllers;
use Flight;

class AccueilController {
    public function index(){
        afficher('accueil', [], 'Accueil');
    }
}