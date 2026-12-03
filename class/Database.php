<?php
class Database {
    private mysqli $conn;

    public function __construct() {
        $config = require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(
            $config['host'], $config['username'],
            $config['password'], $config['db_name']
        );
        $this->conn->set_charset('utf8mb4');
    }

    public function getConnection(): mysqli { return $this->conn; }

    public function getAllArticles(): array {
        $result = $this->conn->query(
            "SELECT id, judul, kategori, isi, status, created_at
             FROM artikel ORDER BY id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArticle(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertArticle(string $judul, string $kategori, string $isi, string $status): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, isi, status) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $judul, $kategori, $isi, $status);
        return $stmt->execute();
    }

    public function updateArticle(int $id, string $judul, string $kategori, string $isi, string $status): bool {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul=?, kategori=?, isi=?, status=? WHERE id=?"
        );
        $stmt->bind_param("ssssi", $judul, $kategori, $isi, $status, $id);
        return $stmt->execute();
    }

    public function deleteArticle(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close(): void { $this->conn->close(); }
}
