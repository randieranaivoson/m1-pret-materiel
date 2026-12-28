<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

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

function vue($gabarit, $donnees = [], $titre = '') {
    extract($donnees);

    if (!str_ends_with($gabarit, '.php')){
        $gabarit = $gabarit.".php";
    }

    $contenu = $gabarit;

    ob_start();

    require RACINE . '/templates/layout.php';

    $html = ob_get_clean();

    echo $html;
}

function rediriger($chemin) {
    header('Location: ' . url($chemin));
    exit;
}

function erreur($code, $message) {
    if($code){
        http_response_code($code);
    }

    vue('erreur', [
        'message' => $message,
        'code' => $code
    ], '');

    exit;
}

function menu_classe_active($prefix){
    $chemin = chemin_courant();

    if ($prefix === '/') {
        return $chemin === '/' ? 'active' : '';
    }

    if(str_starts_with($chemin, $prefix)){
        return 'active';
    }
    return '';
}

function construire_motif($route){
    $expression = preg_replace('#{\w+}#', '(\d+)', $route);

    $motif = "#^".$expression."$#";
    return $motif;
}
?>