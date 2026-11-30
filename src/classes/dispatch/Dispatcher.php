<?php

declare(strict_types=1);

namespace iutnc\deefy\dispatch;

use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\exception\AuthException;

class Dispatcher
{
    private string $action;
    /** @var array<string,string> valeur du paramètre action => nom de classe */
    private array $routes = [];

    public function __construct()
    {
        $this->action = (string) ($_GET['action'] ?? 'default');
    }

    public function addRoute(string $action, string $class): self
    {
        $this->routes[$action] = $class;
        return $this;
    }

    public function run(): void
    {
        if (!isset($this->routes[$this->action])) {
            http_response_code(404);
            $this->renderPage('<h1>Page introuvable</h1><p>Cette action n\'existe pas.</p>');
            return;
        }
        $class = $this->routes[$this->action];
        try {
            $html = (new $class())->execute();
        } catch (AuthException $e) {
            http_response_code(403);
            $msg = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
            $html = "<h1>Accès refusé</h1><p class=\"error\">$msg</p>"
                . '<p><a href="?action=signin">Se connecter</a></p>';
        } catch (\Throwable $e) {
            // on ne montre jamais les détails techniques (requêtes SQL, chemins...) à l'utilisateur
            error_log($e->getMessage());
            http_response_code(500);
            $html = '<h1>Erreur</h1><p class="error">Une erreur est survenue. Réessayez plus tard.</p>';
        }
        $this->renderPage($html);
    }

    private function renderPage(string $html): void
    {
        if (AuthnProvider::isSignedIn()) {
            $email = htmlspecialchars(AuthnProvider::getSignedInUser()['email'], ENT_QUOTES, 'UTF-8');
            $menu = <<<HTML
            <a href="?action=default">Accueil</a>
            <a href="?action=my-playlists">Mes playlists</a>
            <a href="?action=playlist">Playlist courante</a>
            <a href="?action=add-playlist">Créer une playlist</a>
            <a href="?action=signout">Déconnexion ($email)</a>
HTML;
        } else {
            $menu = <<<HTML
            <a href="?action=default">Accueil</a>
            <a href="?action=add-user">S'inscrire</a>
            <a href="?action=signin">Se connecter</a>
HTML;
        }

        echo <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Deefy</title>
    <style>
        body { font-family: sans-serif; max-width: 48rem; margin: 0 auto; padding: 1rem; }
        header { border-bottom: 2px solid #444; margin-bottom: 1rem; }
        nav a { margin-right: 1rem; }
        label, input, button { display: block; margin-top: .5rem; }
        .track { margin: .5rem 0; padding: .5rem; border: 1px solid #ccc; }
        .error { color: #b00020; }
    </style>
</head>
<body>
    <header>
        <h1>Deefy</h1>
        <nav>
            $menu
        </nav>
    </header>
    <main>
        $html
    </main>
</body>
</html>
HTML;
    }
}
