<?php

declare(strict_types=1);

namespace iutnc\deefy\action;

class DefaultAction extends Action
{
    public function execute(): string
    {
        return '<h1>Bienvenue !</h1><p>Deefy, votre service de diffusion de musique en ligne.</p>';
    }
}
