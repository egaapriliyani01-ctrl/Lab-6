<?php

declare(strict_types=1);

require_once __DIR__ . '/Lingkaran.php';
require_once __DIR__ . '/Persegi.php';
require_once __DIR__ . '/PersegiPanjang.php';
require_once __DIR__ . '/Segitiga.php';
require_once __DIR__ . '/EmailNotifikasi.php';
require_once __DIR__ . '/WhatsAppNotifikasi.php';
require_once __DIR__ . '/SmsNotifikasi.php';

/**
 * @param Notifikasi[] $notifikasi
 * @return string[]
 */
function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];
    foreach ($notifikasi as $kanal) {
        $hasil[] = $kanal->kirim($pesan);
    }

    return $hasil;
}

$bangunDatarList = [
    'Lingkaran(r=7)' => new Lingkaran(7),
    'Persegi(s=5)' => new Persegi(5),
    'PersegiPanjang(3,4)' => new PersegiPanjang(3, 4),
    'Segitiga(a=6,t=4,sisi=6,5,5)' => new Segitiga(6, 4, 6, 5, 5),
];

foreach ($bangunDatarList as $label => $bd) {
    echo sprintf(
        "%s -> Luas: %.2f | Keliling: %.2f\n",
        $label,
        $bd->luas(),
        $bd->keliling()
    );
}

echo str_repeat('-', 60) . "\n";

$saluran = [
    new EmailNotifikasi('ega.apriliani@example.com'),
    new WhatsAppNotifikasi('081234567890'),
    new SmsNotifikasi('081234567890'),
];

foreach (kirimSemua($saluran, 'Pengingat jadwal kuliah PBO.') as $log) {
    echo $log . "\n";
}
