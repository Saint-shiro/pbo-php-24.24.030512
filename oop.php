// 2) Versi OOP
class Buku
{
    public string $judul;
    public string $penulis;
    public int $tahun;

    public function __construct(string $judul, string $penulis, int $tahun)
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahun = $tahun;
    }

    public function info(): string
    {
        return "Judul: {$this->judul} | Tahun Terbit: {$this->tahun}";
    }
}

$koleksiBuku = [
    new Buku('Laskar Pelangi', 'Andrea Hirata', 2005),
    new Buku('Bumi', 'Tere Liye', 2014),
    new Buku('Filosofi Teras', 'Henry Manampiring', 2018),
];

echo "\n=== Versi OOP ===\n";
foreach ($koleksiBuku as $item) {
    echo $item->info() . "\n";
}

// 3) Ringkasan verifikasi spesifikasi
$contoh = $koleksiBuku[0];
$punyaJudul = str_contains($contoh->info(), $contoh->judul);
$punyaTahun = str_contains($contoh->info(), (string) $contoh->tahun);

echo "\n=== Cek Spesifikasi ===\n";
echo "Constructor menerima 3 parameter (judul, penulis, tahun)\n";
echo ($punyaJudul ? "info() memuat judul buku\n" : "info() belum memuat judul buku\n");
echo ($punyaTahun ? "info() memuat tahun terbit\n" : "info() belum memuat tahun terbit\n");
