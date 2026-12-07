<?php

declare(strict_types=1);

require_once __DIR__ . '/Lingkaran.php';
require_once __DIR__ . '/Persegi.php';
require_once __DIR__ . '/PersegiPanjang.php';
require_once __DIR__ . '/Segitiga.php';
require_once __DIR__ . '/Email.php';
require_once __DIR__ . '/WhatsApp.php';
require_once __DIR__ . '/SMS.php';

/**
 * @param list<Notifikasi> $notifikasi
 * @return list<string>
 */
function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];

    foreach ($notifikasi as $kanal) {
        if (!$kanal instanceof Notifikasi) {
            throw new InvalidArgumentException('Setiap elemen harus mengimplementasikan interface Notifikasi.');
        }

        $hasil[] = $kanal->kirim($pesan);
    }

    return $hasil;
}

$bangunDatarList = [
    new Lingkaran(7),
    new Persegi(5),
    new PersegiPanjang(3, 4),
    new Segitiga(6, 4, 6, 5, 5),
];

echo "=== BANGUN DATAR ===\n";
foreach ($bangunDatarList as $bd) {
    echo $bd->info() . "\n";
}

$kanalNotif = [
    new Email('valentina@example.com'),
    new WhatsApp('081234567890'),
    new SMS('081234567890'),
];

echo "\n=== KIRIM NOTIFIKASI (POLIMORFISME) ===\n";
foreach (kirimSemua($kanalNotif, 'Jadwal praktikum PBO dimulai pukul 08.00 WIB.') as $log) {
    echo $log . "\n";
}
