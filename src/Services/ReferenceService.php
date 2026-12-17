<?php

namespace App\Services;

class ReferenceService
{
    public function generate(int $numero): string
    {
        return sprintf('SB-%03d', $numero);
    }
}
