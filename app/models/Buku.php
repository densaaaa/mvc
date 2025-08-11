<?php
require_once __DIR__ . '/../../config/config.php';

class Buku {
    private $conn;
    private $table = "buku";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllBuku($keyword = null) {
        if ($keyword) {
            $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE judul LIKE :keyword OR pengarang LIKE :keyword");
            $stmt->bindValue(':keyword', "%$keyword%");
        } else {
            $stmt = $this->conn->prepare("SELECT * FROM {$this->table}");
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tambah($data) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (judul, pengarang, tahun) VALUES (:judul, :pengarang, :tahun)");
        return $stmt->execute($data);
    }

    public function getBukuById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=:id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $data['id'] = $id;
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET judul=:judul, pengarang=:pengarang, tahun=:tahun WHERE id=:id");
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=:id");
        return $stmt->execute(['id' => $id]);
    }
}
