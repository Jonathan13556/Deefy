<?php

declare(strict_types=1);

namespace iutnc\deefy\audio\lists;

use iutnc\deefy\audio\tracks\AudioTrack;
use iutnc\deefy\exception\InvalidPropertyNameException;

class AudioList
{
    protected ?int $id = null;
    protected string $nom;
    protected int $nombre = 0;
    protected int $duree = 0;
    protected array $pistes = [];

    public function __construct(string $nom, array $pistes = [])
    {
        $this->nom = $nom;
        $this->pistes = $pistes;
        $this->recalculer();
    }

    public function __get(string $name): mixed
    {
        if (!property_exists($this, $name)) {
            throw new InvalidPropertyNameException("invalid property : $name");
        }
        return $this->$name;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    protected function recalculer(): void
    {
        $this->nombre = count($this->pistes);
        $this->duree = 0;
        foreach ($this->pistes as $piste) {
            $this->duree += $piste->duree;
        }
    }
}
