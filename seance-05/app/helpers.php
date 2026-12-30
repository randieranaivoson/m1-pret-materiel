<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat($state) {
    $etats = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];
    return $etats[$state];
}

function url($chemin) {
    return $chemin;
}

function chemin(){
    $fullurl = Flight::request()->getFullUrl();

    $chemin = parse_url($fullurl, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function menu_classe_active($prefix){
    $chemin = chemin();

    if ($prefix === '/') {
        return $chemin === '/' ? 'active' : '';
    }

    if(str_starts_with($chemin, $prefix)){
        return 'active';
    }
    return '';
}


function afficher($gabarit, $donnees, $titre){
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre'=>$titre]);
}

function erreur($code, $message): void
{
    http_response_code($code);
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur');
    exit;
}


?>