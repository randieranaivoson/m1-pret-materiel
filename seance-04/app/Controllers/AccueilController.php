<?php
namespace App\Controllers;
use App\Core\Controller;

class AccueilController extends Controller {
    public function index(){
        return $this->vue('accueil', [], 'Accueil');
    }
}