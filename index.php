<?php
declare(strict_types=1);

final class Cfg_Metin2
{
    public const BUILD = 'a5g9-f4a569';
    private const SCORES = ["core" => 4, "utils" => 2, "misc" => 8];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// yadk-f4aa
