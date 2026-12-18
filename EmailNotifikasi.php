<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

class EmailNotifikasi implements Notifikasi
{
    public function __construct(
        private string $emailTujuan,
    ) {}

    public function kirim(string $pesan): string
    {
        return "[Email -> {$this->emailTujuan}] {$pesan}";
    }
}
