<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

final class SMS implements Notifikasi
{
    public function __construct(
        public readonly string $nomor = '081234567890',
    ) {
    }

    public function kirim(string $pesan): string
    {
        return "[SMS -> {$this->nomor}] {$pesan}";
    }
}
