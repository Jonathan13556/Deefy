<?php

declare(strict_types=1);

namespace iutnc\deefy\action;

use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\render\AudioListRenderer;
use iutnc\deefy\repository\DeefyRepository;

/** Fonctionnalité 4 : créer une playlist vide (BD + session). */
class AddPlaylistAction extends Action
{
    public function execute(): string
    {
        $user = AuthnProvider::getSignedInUser();

        if ($this->http_method === 'GET') {
            return <<<HTML
            <h1>Créer une playlist</h1>
            <form method="post" action="?action=add-playlist">
                <label for="nom">Nom de la playlist</label>
                <input type="text" id="nom" name="nom" maxlength="100" required>
                <button type="submit">Créer</button>
            </form>
HTML;
        }

        $nom = trim((string) ($_POST['nom'] ?? ''));
        if ($nom === '' || strlen($nom) > 100) {
            return '<p class="error">Le nom de la playlist est obligatoire (100 octets maximum).</p><p><a href="?action=add-playlist">Retour</a></p>';
        }

        $repo = DeefyRepository::getInstance();
        $pl = $repo->saveEmptyPlaylist(new Playlist($nom));
        $repo->linkPlaylistToUser($user['id'], (int) $pl->id);
        $_SESSION['playlist'] = $pl;

        return (new AudioListRenderer($pl))->render(AudioListRenderer::COMPACT)
            . '<a href="?action=add-track">Ajouter une piste</a>';
    }
}
