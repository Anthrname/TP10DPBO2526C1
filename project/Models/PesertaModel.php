<?php
class PesertaModel {
    private PDO $db;
    private string $table = "peserta";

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

    public function create(string $nama_peserta, string $email, string $no_telepon): bool {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (nama_peserta, email, no_telepon) VALUES (:nama_peserta, :email, :no_telepon)");
        return $stmt->execute([
            ':nama_peserta' => $nama_peserta,
            ':email' => $email,
            ':no_telepon' => $no_telepon
        ]);
    }

    public function update(int $id, string $nama_peserta, string $email, string $no_telepon): bool {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET nama_peserta = :nama_peserta, email = :email, no_telepon = :no_telepon WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':nama_peserta' => $nama_peserta,
            ':email' => $email,
            ':no_telepon' => $no_telepon
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
