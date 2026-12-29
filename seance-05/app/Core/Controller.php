<?php
namespace App\Core;

class Controller
{
    protected $requete;

    public function __construct(Request $requete) {
        $this->requete = $requete;
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void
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

    protected function rediriger(string $chemin): void
    {
        header('Location: ' . $chemin);
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], 'Erreur');
        exit;
    }
}