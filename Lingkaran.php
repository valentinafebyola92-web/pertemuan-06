<?php

declare(strict_types=1);

require_once __DIR__ . '/BangunDatar.php';

final class Lingkaran extends BangunDatar
{
    public function __construct(
        public readonly float $r,
    ) {
    }

    public function luas(): float
    {
        return pi() * ($this->r ** 2);
    }

    public function keliling(): float
    {
        return 2 * pi() * $this->r;
    }
}
