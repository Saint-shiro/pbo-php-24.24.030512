<?php

$buku = [
    ["judul" => "Laskar Pelangi", "penulis" => "Andrea Hirata", "tahun" => 2005],
    ["judul" => "Bumi", "penulis" => "Tere Liye", "tahun" => 2014],
    ["judul" => "Filosofi Teras", "penulis" => "Henry Manampiring", "tahun" => 2018],
];

function tampilkanBuku($data) {
    echo $data["judul"] . " - " . $data["penulis"] . " (" . $data["tahun"] . ")\n";
}

foreach ($buku as $item) {
    tampilkanBuku($item);
}
