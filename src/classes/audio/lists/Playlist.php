<?php

declare(strict_types=1);

namespace iutnc\deefy\audio\lists;

use iutnc\deefy\audio\tracks\AudioTrack;

class Playlist extends AudioList
{
    public function ajouterPiste(AudioTrack $piste): void
    {
        $this->pistes[] = $piste;
        $this->recalculer();
    }

    public function supprimerPiste(int $indice): void
    {
        if (isset($this->pistes[$indice])) {
            unset($this->pistes[$indice]);
            $this->pistes = array_values($this->pistes); // réindexation
            $this->recalculer();
        }
    }

    /**
     * Ajoute plusieurs pistes ; une piste déjà présente (même titre + même fichier) est ignorée.
     */
    public function ajouterListePistes(array $pistes): void
    {
        $presentes = [];
        foreach ($this->pistes as $p) {
            $presentes[$p->titre . '|' . $p->filename] = true;
        }
        foreach ($pistes as $p) {
            $cle = $p->titre . '|' . $p->filename;
            if (!isset($presentes[$cle])) {
                $presentes[$cle] = true;
                $this->pistes[] = $p;
            }
        }
        $this->recalculer();
    }
}
