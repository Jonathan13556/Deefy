<?php

declare(strict_types=1);

namespace iutnc\deefy\render;

use iutnc\deefy\audio\lists\AudioList;

class AudioListRenderer implements Renderer
{
    private AudioList $list;

    public function __construct(AudioList $list)
    {
        $this->list = $list;
    }

    // le sélecteur est ignoré : même affichage pour albums et playlists
    public function render(int $selector = self::COMPACT): string
    {
        $nom = htmlspecialchars($this->list->nom, ENT_QUOTES, 'UTF-8');
        $html = "<section class=\"playlist\"><h2>$nom</h2>";
        foreach ($this->list->pistes as $piste) {
            $html .= (new AudioTrackRenderer($piste))->render(Renderer::COMPACT);
        }
        $html .= '<p>' . $this->list->nombre . ' piste(s) - durée totale : ' . $this->list->duree . ' s</p></section>';
        return $html;
    }
}
