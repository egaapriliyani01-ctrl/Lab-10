<?php

declare(strict_types=1);

require_once __DIR__ . '/Siswa.php';
require_once __DIR__ . '/Kelas.php';

$kelas = new Kelas('XII RPL 1');
$kelas->tambahSiswa(new Siswa('24001', 'Andi'));
$kelas->tambahSiswa(new Siswa('24002', 'Ega Apriliani'));

echo "Kelas: {$kelas->getNama()}\n";
echo "Jumlah Siswa: {$kelas->jumlahSiswa()}\n";
echo "Daftar Nama: " . implode(', ', $kelas->daftarNama()) . "\n";
