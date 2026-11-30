<?php

declare(strict_types=1);

namespace iutnc\deefy\action;

use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\exception\AuthException;

class SigninAction extends Action
{
    public function execute(): string
    {
        if ($this->http_method === 'GET') {
            return $this->form();
        }
        $email = trim((string) ($_POST['email'] ?? ''));
        $pass = (string) ($_POST['passwd'] ?? '');
        try {
            AuthnProvider::signin($email, $pass);
        } catch (AuthException $e) {
            return $this->form($e->getMessage());
        }
        $mail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        return "<p>Bienvenue $mail, vous êtes connecté.</p><p><a href=\"?action=my-playlists\">Voir mes playlists</a></p>";
    }

    private function form(string $erreur = ''): string
    {
        $err = $erreur === '' ? '' : '<p class="error">' . htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') . '</p>';
        return <<<HTML
        <h1>Connexion</h1>
        $err
        <form method="post" action="?action=signin">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <label for="passwd">Mot de passe</label>
            <input type="password" id="passwd" name="passwd" required>
            <button type="submit">Se connecter</button>
        </form>
HTML;
    }
}
