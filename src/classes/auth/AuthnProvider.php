<?php

declare(strict_types=1);

namespace iutnc\deefy\auth;

use iutnc\deefy\exception\AuthException;
use iutnc\deefy\repository\DeefyRepository;

class AuthnProvider
{
    public const ROLE_STANDARD = 1;
    public const ROLE_ADMIN = 100;
    private const MIN_PASSWORD_LENGTH = 10;

    /** Vérifie les credentials et ouvre la session utilisateur. */
    public static function signin(string $email, string $password): void
    {
        $user = DeefyRepository::getInstance()->findUserByEmail($email);
        // même message dans les deux cas : on ne révèle pas si l'email existe
        if ($user === null || !password_verify($password, $user['passwd'])) {
            throw new AuthException('Email ou mot de passe incorrect.');
        }
        session_regenerate_id(true); // protège contre la fixation de session
        $_SESSION['user'] = ['id' => (int) $user['id'], 'email' => $user['email'], 'role' => (int) $user['role']];
        unset($_SESSION['playlist']);
    }

    public static function register(string $email, string $password): int
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new AuthException('Adresse email invalide.');
        }
        if (strlen($password) < self::MIN_PASSWORD_LENGTH) {
            throw new AuthException('Mot de passe trop court (' . self::MIN_PASSWORD_LENGTH . ' caractères minimum).');
        }
        $repo = DeefyRepository::getInstance();
        if ($repo->findUserByEmail($email) !== null) {
            throw new AuthException('Un compte existe déjà avec cet email.');
        }
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        return $repo->saveUser($email, $hash, self::ROLE_STANDARD);
    }

    public static function signout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function isSignedIn(): bool
    {
        return isset($_SESSION['user']);
    }

    /** @return array{id:int,email:string,role:int} */
    public static function getSignedInUser(): array
    {
        if (!self::isSignedIn()) {
            throw new AuthException('Vous devez être authentifié.');
        }
        return $_SESSION['user'];
    }
}
