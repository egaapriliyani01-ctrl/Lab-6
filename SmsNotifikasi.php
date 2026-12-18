<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

class SmsNotifikasi implements Notifikasi
{
    public function __construct(
        private string $nomorHp,
    ) {}

    public function kirim(string $pesan): string
    {
        return "[SMS -> {$this->nomorHp}] {$pesan}";
    }
}
