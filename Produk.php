<?php
class Produk
{
    private string $kode;
    private string $nama;
    private float $harga;
    private int $stok;

    public function __construct(string $kode, string $nama, float $harga, int $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = max(0, $harga);
        $this->stok = max(0, $stok);
    }

    public function ubahHarga(float $harga): void
    {
        if ($harga >= 0) $this->harga = $harga;
    }

    public function tambahStok(int $jumlah): void
    {
        if ($jumlah > 0) $this->stok += $jumlah;
    }

    public function tampilkanInfo(): string
    {
        return '<strong>Kode:</strong> ' . htmlspecialchars($this->kode) .
            '<br><strong>Nama:</strong> ' . htmlspecialchars($this->nama) .
            '<br><strong>Harga:</strong> Rp ' . number_format($this->harga, 0, ',', '.') .
            '<br><strong>Stok:</strong> ' . $this->stok;
    }
}
