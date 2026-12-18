<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

class WhatsAppNotifikasi implements Notifikasi
{
    public function __construct(
        private string $nomorWa,
    ) {}

    public function kirim(string $pesan): string
    {
        return "[WhatsApp -> {$this->nomorWa}] {$pesan}";
    }
}
