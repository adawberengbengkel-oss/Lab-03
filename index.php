<?php

declare(strict_types=1);

require_once __DIR__ . '/Rekening.php';
require_once __DIR__ . '/Siswa.php';

/*
 * 2 Contoh akses ilegal yang ditolak PHP:
 * 1) Mengakses properti private secara langsung dari luar class:
 *    $rek->saldo = 9999999;
 *    -> Ditolak PHP dengan Fatal Error: Uncaught Error: Cannot access private property Rekening::$saldo
 *
 * 2) Memanggil method private/tidak ada atau memberi nilai di luar batas validasi setter:
 *    $siswa->setNilai(150);
 *    -> Ditolak dengan InvalidArgumentException karena nilai di luar rentang 0-100.
 */

$rekening1 = new Rekening('001', 'Rabiatul Adawiyah');
$rekening2 = new Rekening('002', 'Andi');

$rekening1->setor(100000);
$rekening1->tarik(25000);
$rekening1->transfer($rekening2, 30000);

echo "Saldo Rekening 001: " . $rekening1->getSaldo() . "\n";
echo "Saldo Rekening 002: " . $rekening2->getSaldo() . "\n";

echo "\nRiwayat Rekening 001:\n";
foreach ($rekening1->getRiwayat() as $item) {
    echo "- {$item}\n";
}

echo "\n";

$siswa = new Siswa('Rabiatul Adawiyah', 92);
echo "Siswa: {$siswa->getNama()} | Nilai: {$siswa->getNilai()}\n";
