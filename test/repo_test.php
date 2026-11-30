<?php

// Autoloader composer s'il est installé, sinon l'autoloader PSR-4 maison
if (is_file(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    require_once __DIR__ . '/../src/loader/Psr4ClassLoader.php';
    (new \loader\Psr4ClassLoader('iutnc\\deefy\\', __DIR__ . '/../src/classes'))->register();
}

\iutnc\deefy\repository\DeefyRepository::setConfig(__DIR__ . '/../config/deefy.db.ini');

$repo = \iutnc\deefy\repository\DeefyRepository::getInstance();

$playlists = $repo->findAllPlaylists();
foreach ($playlists as $pl) {
    print "playlist  : " . $pl->nom . ":" . $pl->id . "\n";
}

$pl = new \iutnc\deefy\audio\lists\PlayList('test');
$pl = $repo->saveEmptyPlaylist($pl);
print "playlist  : " . $pl->nom . ":" . $pl->id . "\n";

$track = new \iutnc\deefy\audio\tracks\PodcastTrack('test', 'test.mp3', 'auteur', '2021-01-01', 10, 'genre');
$track = $repo->savePodcastTrack($track);
print "track 2 : " . $track->titre . ":" . get_class($track) . "\n";
$repo->addTrackToPlaylist($pl->id, $track->id);
