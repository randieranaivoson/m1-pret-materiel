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
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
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

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees);

    if (!str_ends_with($gabarit, '.php')) {
        $gabarit .= '.php';
    }

    ob_start();
    require RACINE . '/app/Views/' . $gabarit;
    $contenu = ob_get_clean();

    require RACINE . '/app/Views/layout.php';
}

function rediriger(string $chemin): void
{
    header('Location: ' . $chemin);
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur');
    exit;
}
?>