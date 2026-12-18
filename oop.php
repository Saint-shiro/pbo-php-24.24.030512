<?php

class Buku {
    public string $judul;
    public string $penulis;
    public int $tahun;

    public function __construct(string $judul, string $penulis, int $tahun) {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahun = $tahun;
    }

    public function info(): string {
        return "{$this->judul} - {$this->penulis} ({$this->tahun})";
    }
}

$daftarBuku = [
    new Buku("Laskar Pelangi", "Andrea Hirata", 2005),
    new Buku("Bumi", "Tere Liye", 2014),
    new Buku("Filosofi Teras", "Henry Manampiring", 2018),
];

foreach ($daftarBuku as $buku) {
    echo $buku->info() . "\n";
}
