<?php

namespace App\Services;

// Génère les références au format du tableau : SB-001, SB-002, ...
class ReferenceService
{
    public function generate(int $numero): string
    {
        return sprintf('SB-%03d', $numero);
    }
}
