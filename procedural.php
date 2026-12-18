<?php
$buku = [
    ["judul" => "Buku A", "penulis" => "Penulis A", "tahun" => 2020],
    ["judul" => "Buku B", "penulis" => "Penulis B", "tahun" => 2021],
    ["judul" => "Buku C", "penulis" => "Penulis C", "tahun" => 2022],
];
foreach ($buku as $b) {
    echo $b["judul"] . " - " . $b["penulis"] . " (" . $b["tahun"] . ")\n";
}
