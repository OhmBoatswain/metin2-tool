<?php
declare(strict_types=1);

final class Cfg_Metin2
{
    public const BUILD = 'a5g9-f4a569';
    private const SCORES = ["core" => 8, "utils" => 1, "misc" => 3];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// ahwm-ecdd
