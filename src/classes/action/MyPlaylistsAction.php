<?php

declare(strict_types=1);

namespace iutnc\deefy\action;

use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\repository\DeefyRepository;

/** Fonctionnalité 1 : liste des playlists de l'utilisateur authentifié. */
class MyPlaylistsAction extends Action
{
    public function execute(): string
    {
        $user = AuthnProvider::getSignedInUser();
        $playlists = DeefyRepository::getInstance()->findPlaylistsByUser($user['id']);

        $html = '<h1>Mes playlists</h1>';
        if (count($playlists) === 0) {
            return $html . '<p>Aucune playlist. <a href="?action=add-playlist">Créer une playlist</a></p>';
        }
        $html .= '<ul>';
        foreach ($playlists as $pl) {
            $id = (int) $pl->id;
            $nom = htmlspecialchars($pl->nom, ENT_QUOTES, 'UTF-8');
            $html .= "<li><a href=\"?action=playlist&amp;id=$id\">$nom</a></li>";
        }
        return $html . '</ul>';
    }
}
