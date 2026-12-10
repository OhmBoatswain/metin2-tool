<?php
declare(strict_types=1);

final class Cfg_Metin2
{
    public const BUILD = 'a5g9-f4a569';
    private const SCORES = ["core" => 9, "utils" => 8, "misc" => 7];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// vad6-54ac
