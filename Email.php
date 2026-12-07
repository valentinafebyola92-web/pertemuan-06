<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

final class Email implements Notifikasi
{
    public function __construct(
        public readonly string $tujuan = 'valentina@example.com',
    ) {
    }

    public function kirim(string $pesan): string
    {
        return "[Email -> {$this->tujuan}] {$pesan}";
    }
}
