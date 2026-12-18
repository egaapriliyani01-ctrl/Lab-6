<?php

declare(strict_types=1);

require_once __DIR__ . '/BangunDatar.php';

class Lingkaran extends BangunDatar
{
    public function __construct(
        private float $jariJari,
    ) {}

    public function luas(): float
    {
        return pi() * $this->jariJari * $this->jariJari;
    }

    public function keliling(): float
    {
        return 2 * pi() * $this->jariJari;
    }
}
