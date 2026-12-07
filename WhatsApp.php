<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

final class WhatsApp implements Notifikasi
{
    public function __construct(
        public readonly string $nomor = '081234567890',
    ) {
    }

    public function kirim(string $pesan): string
    {
        return "[WhatsApp -> {$this->nomor}] {$pesan}";
    }
}
