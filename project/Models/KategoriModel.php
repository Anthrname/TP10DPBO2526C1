<?php
class KategoriModel {
    private PDO $db;
    private string $table = "kategori";

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(string $nama_kategori, string $deskripsi): bool {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (nama_kategori, deskripsi) VALUES (:nama_kategori, :deskripsi)");
        return $stmt->execute([
            ':nama_kategori' => $nama_kategori,
            ':deskripsi' => $deskripsi
        ]);
    }

    public function update(int $id, string $nama_kategori, string $deskripsi): bool {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET nama_kategori = :nama_kategori, deskripsi = :deskripsi WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':nama_kategori' => $nama_kategori,
            ':deskripsi' => $deskripsi
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
