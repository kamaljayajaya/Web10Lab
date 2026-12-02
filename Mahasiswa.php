<?php
class Mahasiswa
{
    private string $nim;
    private string $nama;
    private string $programStudi;

    public function __construct(string $nim, string $nama, string $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi(string $programStudi): void
    {
        $this->programStudi = $programStudi;
    }

    public function tampilkanData(): string
    {
        return '<strong>NIM:</strong> ' . htmlspecialchars($this->nim) .
            '<br><strong>Nama:</strong> ' . htmlspecialchars($this->nama) .
            '<br><strong>Program Studi:</strong> ' . htmlspecialchars($this->programStudi);
    }
}
