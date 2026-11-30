<?php

declare(strict_types=1);

namespace iutnc\deefy\action;

use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\auth\Authz;
use iutnc\deefy\render\AudioListRenderer;
use iutnc\deefy\repository\DeefyRepository;

/**
 * Fonctionnalités 2 et 5 : avec ?id=X charge la playlist en BD et la place en session
 * (playlist courante) ; sans id affiche la playlist courante.
 */
class DisplayPlaylistAction extends Action
{
    public function execute(): string
    {
        AuthnProvider::getSignedInUser();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id !== null && $id !== false) {
            Authz::checkPlaylistOwner($id);
            $pl = DeefyRepository::getInstance()->findPlaylistById($id);
            if ($pl === null) {
                return '<p>Playlist introuvable.</p>';
            }
            $_SESSION['playlist'] = $pl;
        } else {
            if (!isset($_SESSION['playlist']) || !($_SESSION['playlist'] instanceof Playlist)) {
                return '<p>Aucune playlist courante. <a href="?action=my-playlists">Choisir une playlist</a></p>';
            }
            $pl = $_SESSION['playlist'];
            Authz::checkPlaylistOwner((int) $pl->id);
        }
        return (new AudioListRenderer($pl))->render(AudioListRenderer::COMPACT)
            . '<p><a href="?action=add-track">Ajouter une piste</a></p>';
    }
}
