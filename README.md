# Deefy — mini-projet BUT Informatique S3 (2026)

Application web PHP de diffusion de musique en ligne (playlists, pistes, authentification).

## Installation
1. Créer la base et importer : `db/deefy_db.sql`, puis (pour les comptes de test) `db/deefy_test_users.sql`.
2. Copier `config/deefy.db.ini.dist` en `config/deefy.db.ini` et renseigner les paramètres MySQL.
3. (Optionnel) `composer install` : génère `vendor/autoload.php`. Sans composer, l'autoloader PSR-4 maison
   (`src/loader/Psr4ClassLoader.php`) est utilisé automatiquement.
4. Le dossier `audio/` doit être accessible en écriture par le serveur web.
5. Ouvrir `index.php`.

## Comptes de test
| email | mot de passe | playlists |
|---|---|---|
| alice@deefy.test | Deefy-Alice-2026 | 1 et 2 |
| bob@deefy.test | Deefy-Bob-2026 | 3 |

## Tableau de bord des fonctionnalités
| # | Fonctionnalité | Action (`?action=`) | Autorisation | Réalisée |
|---|---|---|---|---|
| 1 | Mes playlists | `my-playlists` | utilisateur authentifié | oui |
| 2 | Afficher une playlist (devient la playlist courante) | `playlist&id=X` | propriétaire | oui |
| 3 | Ajouter une piste (+ upload mp3) | `add-track` | propriétaire | oui |
| 4 | Créer une playlist vide | `add-playlist` | utilisateur authentifié | oui |
| 5 | Afficher la playlist courante | `playlist` | propriétaire | oui |
| 6 | S'inscrire (rôle STANDARD) | `add-user` | public | oui |
| 7 | S'authentifier / se déconnecter | `signin` / `signout` | public | oui |

## Sécurité
- Mots de passe : `password_hash` (bcrypt, coût 12), 10 caractères minimum, `password_verify`.
- SQL : uniquement des requêtes préparées PDO (pas d'émulation).
- XSS : toutes les valeurs affichées passent par `htmlspecialchars`.
- Session : `session_regenerate_id` à la connexion et à la déconnexion.
- Autorisations : `Authz::checkPlaylistOwner` vérifié à chaque accès à une playlist (HTTP 403 sinon).
- Upload : extension `.mp3` + type annoncé + type réel (`finfo`) vérifiés ; nom aléatoire imposé par le serveur ;
  exécution de PHP désactivée dans `audio/`.

## Architecture (PSR-4 : `iutnc\deefy\` → `src/classes`)
`action/` (une classe par fonctionnalité) · `audio/tracks` · `audio/lists` · `auth/` · `dispatch/Dispatcher` ·
`exception/` · `render/` · `repository/DeefyRepository` (PDO, singleton).
