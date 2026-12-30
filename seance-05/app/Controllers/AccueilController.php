<?php
namespace App\Controllers;

class AccueilController {
    public function index(){
        return vue('accueil', [], 'Accueil');
    }
}