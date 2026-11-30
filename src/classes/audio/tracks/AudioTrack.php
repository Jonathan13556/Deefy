<?php

declare(strict_types=1);

namespace iutnc\deefy\audio\tracks;

use iutnc\deefy\exception\InvalidPropertyNameException;
use iutnc\deefy\exception\InvalidPropertyValueException;

class AudioTrack
{
    protected ?int $id = null;
    protected string $titre;
    protected string $filename;
    protected int $duree = 0;
    protected string $genre = '';

    public function __construct(string $titre, string $filename)
    {
        $this->titre = $titre;
        $this->filename = $filename;
    }

    public function __get(string $name): mixed
    {
        if (!property_exists($this, $name)) {
            throw new InvalidPropertyNameException("invalid property : $name");
        }
        return $this->$name;
    }

    // titre et filename sont fixés par le constructeur : pas de setter
    public function setDuree(int $duree): void
    {
        if ($duree < 0) {
            throw new InvalidPropertyValueException("invalid value for duree : $duree");
        }
        $this->duree = $duree;
    }

    public function setGenre(string $genre): void
    {
        $this->genre = $genre;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
}
