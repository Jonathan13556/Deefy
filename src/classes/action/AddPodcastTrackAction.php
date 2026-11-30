<?php

declare(strict_types=1);

namespace iutnc\deefy\action;

use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\audio\tracks\PodcastTrack;
use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\auth\Authz;
use iutnc\deefy\render\AudioListRenderer;
use iutnc\deefy\repository\DeefyRepository;

/** Fonctionnalité 3 : ajouter une piste (podcast + upload mp3) à la playlist courante. */
class AddPodcastTrackAction extends Action
{
    public function execute(): string
    {
        AuthnProvider::getSignedInUser();
        if (!isset($_SESSION['playlist']) || !($_SESSION['playlist'] instanceof Playlist)) {
            return '<p>Aucune playlist courante. <a href="?action=my-playlists">Choisir une playlist</a></p>';
        }
        /** @var Playlist $pl */
        $pl = $_SESSION['playlist'];
        Authz::checkPlaylistOwner((int) $pl->id);

        if ($this->http_method === 'GET') {
            return $this->form();
        }

        $titre = trim((string) ($_POST['titre'] ?? ''));
        $genre = trim((string) ($_POST['genre'] ?? ''));
        $auteur = trim((string) ($_POST['auteur'] ?? ''));
        $date = (string) ($_POST['date'] ?? '');
        $duree = filter_var($_POST['duree'] ?? '', FILTER_VALIDATE_INT);

        if ($titre === '' || $duree === false || $duree < 0) {
            return $this->form('Titre obligatoire et durée entière positive.');
        }
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        if ($d === false || $d->format('Y-m-d') !== $date) {
            return $this->form('Date invalide (format AAAA-MM-JJ).');
        }

        $filename = $this->saveUploadedFile();
        if ($filename === null) {
            return $this->form('Fichier invalide : un fichier .mp3 (audio/mpeg) est attendu.');
        }

        $track = new PodcastTrack($titre, $filename, $auteur, $date, $duree, $genre);
        $repo = DeefyRepository::getInstance();
        $repo->savePodcastTrack($track);
        $repo->addTrackToPlaylist((int) $pl->id, (int) $track->id);

        $pl->ajouterPiste($track);
        $_SESSION['playlist'] = $pl;

        return (new AudioListRenderer($pl))->render(AudioListRenderer::COMPACT)
            . '<a href="?action=add-track">Ajouter encore une piste</a>';
    }

    /** @return string|null nom du fichier enregistré dans audio/, ou null si le fichier est refusé */
    private function saveUploadedFile(): ?string
    {
        if (!isset($_FILES['userfile']) || $_FILES['userfile']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $f = $_FILES['userfile'];
        // 1) extension, 2) type annoncé par le navigateur, 3) type réel détecté sur le contenu
        if (strtolower(substr($f['name'], -4)) !== '.mp3' || $f['type'] !== 'audio/mpeg') {
            return null;
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if ($mime !== 'audio/mpeg') {
            return null;
        }
        // nom aléatoire et extension imposée par le serveur : le nom d'origine n'est jamais utilisé
        $nom = bin2hex(random_bytes(16)) . '.mp3';
        $dest = dirname(__DIR__, 3) . '/audio/' . $nom;
        if (!move_uploaded_file($f['tmp_name'], $dest)) {
            return null;
        }
        return $nom;
    }

    private function form(string $erreur = ''): string
    {
        $err = $erreur === '' ? '' : '<p class="error">' . htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') . '</p>';
        return <<<HTML
        <h1>Ajouter une piste</h1>
        $err
        <form method="post" action="?action=add-track" enctype="multipart/form-data">
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" maxlength="100" required>
            <label for="genre">Genre</label>
            <input type="text" id="genre" name="genre" maxlength="30">
            <label for="duree">Durée (secondes)</label>
            <input type="number" id="duree" name="duree" min="0" required>
            <label for="auteur">Auteur</label>
            <input type="text" id="auteur" name="auteur" maxlength="100">
            <label for="date">Date</label>
            <input type="date" id="date" name="date" required>
            <label for="userfile">Fichier audio (.mp3)</label>
            <input type="file" id="userfile" name="userfile" accept=".mp3,audio/mpeg" required>
            <button type="submit">Ajouter</button>
        </form>
HTML;
    }
}
