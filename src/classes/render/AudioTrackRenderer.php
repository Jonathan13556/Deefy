<?php

declare(strict_types=1);

namespace iutnc\deefy\render;

use iutnc\deefy\audio\tracks\AlbumTrack;
use iutnc\deefy\audio\tracks\AudioTrack;
use iutnc\deefy\audio\tracks\PodcastTrack;

/**
 * Rendu HTML d'une piste (album ou podcast). Toutes les valeurs sont échappées (XSS).
 */
class AudioTrackRenderer implements Renderer
{
    private AudioTrack $track;

    public function __construct(AudioTrack $track)
    {
        $this->track = $track;
    }

    private static function h(mixed $v): string
    {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }

    public function render(int $selector = self::COMPACT): string
    {
        $t = $this->track;
        $titre = self::h($t->titre);
        $file = self::h('audio/' . $t->filename);

        if ($selector === self::COMPACT) {
            return "<div class=\"track\"><strong>$titre</strong>"
                . "<audio controls preload=\"none\" src=\"$file\"></audio></div>";
        }

        $detail = '';
        if ($t instanceof PodcastTrack) {
            $detail = '<li>Auteur : ' . self::h($t->auteur) . '</li><li>Date : ' . self::h($t->date) . '</li>';
        } elseif ($t instanceof AlbumTrack) {
            $detail = '<li>Album : ' . self::h($t->album) . '</li><li>Artiste : ' . self::h($t->artiste)
                . '</li><li>Année : ' . self::h($t->annee) . '</li><li>Piste n° ' . self::h($t->numero) . '</li>';
        }
        return "<div class=\"track\"><h3>$titre</h3><ul><li>Genre : " . self::h($t->genre)
            . '</li><li>Durée : ' . self::h($t->duree) . " s</li>$detail</ul>"
            . "<audio controls preload=\"none\" src=\"$file\"></audio></div>";
    }
}
