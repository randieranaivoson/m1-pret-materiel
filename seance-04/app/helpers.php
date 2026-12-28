<?php
use App\Core\Request;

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

function menu_classe_active($prefix){
    $request = new Request();
    $chemin = $request->chemin();

    if ($prefix === '/') {
        return $chemin === '/' ? 'active' : '';
    }

    if(str_starts_with($chemin, $prefix)){
        return 'active';
    }
    return '';
}
?>