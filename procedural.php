<?php
// LAB 1 — Gaya prosedural vs OOP
// Spesifikasi: class Buku dengan constructor(string $judul, string $penulis, int $tahun)
//              dan method info(): string yang memuat judul & tahun.

// 1) Versi prosedural
$buku = [
    ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun' => 2005],
    ['judul' => 'Bumi', 'penulis' => 'Tere Liye', 'tahun' => 2014],
    ['judul' => 'Filosofi Teras', 'penulis' => 'Henry Manampiring', 'tahun' => 2018],
];

echo "=== Versi Prosedural ===\n";
foreach ($buku as $b) {
    echo "{$b['judul']} - {$b['penulis']} ({$b['tahun']})\n";
}
