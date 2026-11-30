<?php

declare(strict_types=1);

namespace iutnc\deefy\repository;

use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\audio\tracks\AlbumTrack;
use iutnc\deefy\audio\tracks\AudioTrack;
use iutnc\deefy\audio\tracks\PodcastTrack;
use PDO;

class DeefyRepository
{
    private PDO $pdo;
    private static ?DeefyRepository $instance = null;
    private static array $config = [];

    private function __construct(array $conf)
    {
        $dsn = sprintf('%s:host=%s;dbname=%s;charset=utf8', $conf['driver'], $conf['host'], $conf['database']);
        $this->pdo = new PDO($dsn, $conf['username'], $conf['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public static function setConfig(string $file): void
    {
        $conf = parse_ini_file($file);
        if ($conf === false) {
            throw new \Exception("Erreur de lecture du fichier de configuration : $file");
        }
        self::$config = $conf;
    }

    public static function getInstance(): DeefyRepository
    {
        if (self::$instance === null) {
            self::$instance = new DeefyRepository(self::$config);
        }
        return self::$instance;
    }

    // ---------- playlists ----------

    /** @return Playlist[] playlists sans leurs pistes */
    public function findAllPlaylists(): array
    {
        $rows = $this->pdo->query('SELECT id, nom FROM playlist ORDER BY id')->fetchAll();
        return array_map([$this, 'rowToEmptyPlaylist'], $rows);
    }

    /** @return Playlist[] playlists d'un utilisateur, sans pistes */
    public function findPlaylistsByUser(int $userId): array
    {
        $st = $this->pdo->prepare(
            'SELECT p.id, p.nom FROM playlist p
             INNER JOIN user2playlist u ON u.id_pl = p.id
             WHERE u.id_user = ? ORDER BY p.id'
        );
        $st->execute([$userId]);
        return array_map([$this, 'rowToEmptyPlaylist'], $st->fetchAll());
    }

    /** Playlist avec ses pistes dans l'ordre, ou null si elle n'existe pas */
    public function findPlaylistById(int $id): ?Playlist
    {
        $st = $this->pdo->prepare('SELECT id, nom FROM playlist WHERE id = ?');
        $st->execute([$id]);
        $row = $st->fetch();
        if ($row === false) {
            return null;
        }
        $pl = $this->rowToEmptyPlaylist($row);

        $st = $this->pdo->prepare(
            'SELECT t.* FROM track t
             INNER JOIN playlist2track pt ON pt.id_track = t.id
             WHERE pt.id_pl = ? ORDER BY pt.no_piste_dans_liste'
        );
        $st->execute([$id]);
        foreach ($st->fetchAll() as $t) {
            $pl->ajouterPiste($this->rowToTrack($t));
        }
        return $pl;
    }

    public function saveEmptyPlaylist(Playlist $pl): Playlist
    {
        $st = $this->pdo->prepare('INSERT INTO playlist (nom) VALUES (?)');
        $st->execute([$pl->nom]);
        $pl->setId((int) $this->pdo->lastInsertId());
        return $pl;
    }

    public function linkPlaylistToUser(int $userId, int $playlistId): void
    {
        $st = $this->pdo->prepare('INSERT INTO user2playlist (id_user, id_pl) VALUES (?, ?)');
        $st->execute([$userId, $playlistId]);
    }

    public function isPlaylistOwner(int $userId, int $playlistId): bool
    {
        $st = $this->pdo->prepare('SELECT COUNT(*) FROM user2playlist WHERE id_user = ? AND id_pl = ?');
        $st->execute([$userId, $playlistId]);
        return (int) $st->fetchColumn() > 0;
    }

    // ---------- pistes ----------

    public function savePodcastTrack(PodcastTrack $track): PodcastTrack
    {
        $st = $this->pdo->prepare(
            'INSERT INTO track (titre, genre, duree, filename, type, auteur_podcast, date_posdcast)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $date = $track->date === '' ? null : $track->date;
        $st->execute([$track->titre, $track->genre, $track->duree, $track->filename, 'P', $track->auteur, $date]);
        $track->setId((int) $this->pdo->lastInsertId());
        return $track;
    }

    public function addTrackToPlaylist(int $playlistId, int $trackId): void
    {
        $st = $this->pdo->prepare('SELECT COALESCE(MAX(no_piste_dans_liste), 0) + 1 FROM playlist2track WHERE id_pl = ?');
        $st->execute([$playlistId]);
        $no = (int) $st->fetchColumn();

        $st = $this->pdo->prepare('INSERT INTO playlist2track (id_pl, id_track, no_piste_dans_liste) VALUES (?, ?, ?)');
        $st->execute([$playlistId, $trackId, $no]);
    }

    // ---------- utilisateurs ----------

    public function findUserByEmail(string $email): ?array
    {
        $st = $this->pdo->prepare('SELECT id, email, passwd, role FROM `User` WHERE email = ?');
        $st->execute([$email]);
        $row = $st->fetch();
        return $row === false ? null : $row;
    }

    public function saveUser(string $email, string $hash, int $role = 1): int
    {
        $st = $this->pdo->prepare('INSERT INTO `User` (email, passwd, role) VALUES (?, ?, ?)');
        $st->execute([$email, $hash, $role]);
        return (int) $this->pdo->lastInsertId();
    }

    // ---------- conversions ligne -> objet ----------

    private function rowToEmptyPlaylist(array $row): Playlist
    {
        $pl = new Playlist($row['nom']);
        $pl->setId((int) $row['id']);
        return $pl;
    }

    private function rowToTrack(array $t): AudioTrack
    {
        if ($t['type'] === 'P') {
            $track = new PodcastTrack($t['titre'], $t['filename'], (string) $t['auteur_podcast'], (string) $t['date_posdcast']);
        } else {
            $track = new AlbumTrack($t['titre'], $t['filename'], (string) $t['titre_album'], (int) $t['numero_album']);
            $track->setArtiste((string) $t['artiste_album']);
            $track->setAnnee((int) $t['annee_album']);
        }
        $track->setDuree((int) $t['duree']);
        $track->setGenre((string) $t['genre']);
        $track->setId((int) $t['id']);
        return $track;
    }
}
