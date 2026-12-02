<?php
class Mobil
{
    private string $warna;
    private string $merk;
    private float $harga;

    public function __construct(string $warna = 'Biru', string $merk = 'BMW', float $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna(string $warnaBaru): void
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo(): string
    {
        return '<strong>Merk:</strong> ' . htmlspecialchars($this->merk) .
            '<br><strong>Warna:</strong> ' . htmlspecialchars($this->warna) .
            '<br><strong>Harga:</strong> Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
