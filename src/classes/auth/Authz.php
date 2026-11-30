<?php

declare(strict_types=1);

namespace iutnc\deefy\auth;

use iutnc\deefy\exception\AuthException;
use iutnc\deefy\repository\DeefyRepository;

class Authz
{
    /** Lève une AuthException si l'utilisateur connecté n'est pas propriétaire de la playlist. */
    public static function checkPlaylistOwner(int $playlistId): void
    {
        $user = AuthnProvider::getSignedInUser();
        if (!DeefyRepository::getInstance()->isPlaylistOwner($user['id'], $playlistId)) {
            throw new AuthException("Accès refusé : cette playlist ne vous appartient pas.");
        }
    }
}
