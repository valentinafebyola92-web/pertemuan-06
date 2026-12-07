<?php

declare(strict_types=1);

require_once __DIR__ . '/BangunDatar.php';

final class Segitiga extends BangunDatar
{
    public function __construct(
        public readonly float $alas,
        public readonly float $tinggi,
        public readonly float $sisiA,
        public readonly float $sisiB,
        public readonly float $sisiC,
    ) {
    }

    public function luas(): float
    {
        return 0.5 * $this->alas * $this->tinggi;
    }

    public function keliling(): float
    {
        return $this->sisiA + $this->sisiB + $this->sisiC;
    }
}
