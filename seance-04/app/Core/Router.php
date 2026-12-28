<?php
namespace App\Core;
use App\Core\Request;
use App\Core\Controller;

class Router
{
    private $routes;

    public function __construct(array $r){
        $this->routes = $r;
    }

    public function repartir(Request $r): void
    {
        $chemin_connu = false;
        $methode = $r->methode();
        $chemin = $r->chemin();
        $routes = $this->routes;

        $c = new Controller($r);

        foreach ($routes as [$methode_route, $motif, $action]) {
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            [$classe, $fonction] = $action;
            $controller = new $classe($r);
            
            array_shift($trouve);
            $controller->$fonction(...array_map('intval', $trouve));
            return;
        }

        if ($chemin_connu) {
            $c-> erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        
        $c->erreur(404, 'Page introuvable.');
    }
}