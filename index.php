<?php

declare(strict_types=1);

if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} else {
    require_once __DIR__ . '/src/loader/Psr4ClassLoader.php';
    $loader = new \loader\Psr4ClassLoader('iutnc\\deefy\\', __DIR__ . '/src/classes');
    $loader->register();
}

use iutnc\deefy\action;
use iutnc\deefy\dispatch\Dispatcher;
use iutnc\deefy\repository\DeefyRepository;

// la session doit démarrer APRÈS l'autoloader (des objets Playlist y sont stockés)
session_start();

DeefyRepository::setConfig(__DIR__ . '/config/deefy.db.ini');

$dispatcher = new Dispatcher();
$dispatcher
    ->addRoute('default', action\DefaultAction::class)
    ->addRoute('signin', action\SigninAction::class)
    ->addRoute('signout', action\SignoutAction::class)
    ->addRoute('add-user', action\AddUserAction::class)
    ->addRoute('my-playlists', action\MyPlaylistsAction::class)
    ->addRoute('playlist', action\DisplayPlaylistAction::class)
    ->addRoute('add-playlist', action\AddPlaylistAction::class)
    ->addRoute('add-track', action\AddPodcastTrackAction::class);
$dispatcher->run();
