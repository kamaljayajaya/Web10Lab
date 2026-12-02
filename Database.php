
<?php

class Database
{
    private mysqli $conn;

    // ==========================================
    // 1. KONSTRUKTOR DAN KONEKSI DATABASE
    // ==========================================
    public function __construct()
    {
        $config = require __DIR__ . '/../config.php';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $config['host'],
                $config['username'],
                $config['password'],
                $config['db_name']
            );

            $this->conn->set_charset('utf8mb4');

        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());

            throw new RuntimeException(
                'Koneksi database gagal. Periksa config.php dan layanan MySQL.'
            );
        }
    }

    // ==========================================
    // 2. MENJALANKAN QUERY SQL
    // ==========================================
    public function query(string $sql): mysqli_result|bool
    {
        return $this->conn->query($sql);
    }

    // ==========================================
    // 3. MENGAMBIL SEMUA DATA DARI TABEL
    // ==========================================
    public function getAll(string $table): array
    {
        // Nama tabel yang diizinkan
        $allowed = ['artikel', 'users'];

        if (!in_array($table, $allowed, true)) {
            throw new InvalidArgumentException(
                'Nama tabel tidak diizinkan.'
            );
        }

        $result = $this->conn->query(
            "SELECT * FROM `$table` ORDER BY id DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ==========================================
    // 4. MENGAMBIL DATA ARTIKEL BERDASARKAN ID
    // ==========================================
    public function getArtikel(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM artikel WHERE id = ?'
        );

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        return $row ?: null;
    }

    // ==========================================
    // 5. MENAMBAHKAN ARTIKEL
    // ==========================================
    public function insertArtikel(array $data): bool
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO artikel
            (judul, kategori, status, tag, isi)
            VALUES (?, ?, ?, ?, ?)'
        );

        $stmt->bind_param(
            'sssss',
            $data['judul'],
            $data['kategori'],
            $data['status'],
            $data['tag'],
            $data['isi']
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    // ==========================================
    // 6. MENGUBAH DATA ARTIKEL
    // ==========================================
    public function updateArtikel(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE artikel
            SET judul = ?,
                kategori = ?,
                status = ?,
                tag = ?,
                isi = ?
            WHERE id = ?'
        );

        $stmt->bind_param(
            'sssssi',
            $data['judul'],
            $data['kategori'],
            $data['status'],
            $data['tag'],
            $data['isi'],
            $id
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    // ==========================================
    // 7. MENGHAPUS ARTIKEL
    // ==========================================
    public function deleteArtikel(int $id): bool
    {
        $stmt = $this->conn->prepare(
            'DELETE FROM artikel WHERE id = ?'
        );

        $stmt->bind_param('i', $id);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    // ==========================================
    // 8. MENGAMBIL KONEKSI DATABASE
    // ==========================================
    public function getConnection(): mysqli
    {
        return $this->conn;
    }

    // ==========================================
    // 9. MENUTUP KONEKSI DATABASE
    // ==========================================
    public function close(): void
    {
        $this->conn->close();
    }
}
