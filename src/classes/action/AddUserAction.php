<?php

declare(strict_types=1);

namespace iutnc\deefy\action;

use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\exception\AuthException;

/** Inscription (rôle STANDARD). */
class AddUserAction extends Action
{
    public function execute(): string
    {
        if ($this->http_method === 'GET') {
            return $this->form();
        }
        $email = trim((string) ($_POST['email'] ?? ''));
        $pass = (string) ($_POST['passwd'] ?? '');
        $pass2 = (string) ($_POST['passwd2'] ?? '');
        if ($pass !== $pass2) {
            return $this->form('Les deux mots de passe sont différents.');
        }
        try {
            AuthnProvider::register($email, $pass);
        } catch (AuthException $e) {
            return $this->form($e->getMessage());
        }
        return '<p>Compte créé. Vous pouvez maintenant <a href="?action=signin">vous connecter</a>.</p>';
    }

    private function form(string $erreur = ''): string
    {
        $err = $erreur === '' ? '' : '<p class="error">' . htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') . '</p>';
        return <<<HTML
        <h1>Inscription</h1>
        $err
        <form method="post" action="?action=add-user">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <label for="passwd">Mot de passe (10 caractères minimum)</label>
            <input type="password" id="passwd" name="passwd" minlength="10" required>
            <label for="passwd2">Confirmer le mot de passe</label>
            <input type="password" id="passwd2" name="passwd2" minlength="10" required>
            <button type="submit">S'inscrire</button>
        </form>
HTML;
    }
}
