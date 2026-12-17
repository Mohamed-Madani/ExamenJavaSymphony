<?php

namespace App\Service;

class ReferenceService
{
    private const PREFIXE  = 'SB';
    private const LONGUEUR = 3;

    private int $compteur = 0;

    public function generate(): string
    {
        return sprintf('%s-%0' . self::LONGUEUR . 'd', self::PREFIXE, ++$this->compteur);
    }

    public function reset(): void
    {
        $this->compteur = 0;
    }
}